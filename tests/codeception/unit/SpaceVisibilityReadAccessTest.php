<?php

namespace humhub\modules\sociolog\tests\codeception\unit;

use humhub\modules\comment\controllers\CommentController;
use humhub\modules\comment\models\Comment;
use humhub\modules\content\models\Content;
use humhub\modules\file\actions\DownloadAction;
use humhub\modules\file\controllers\FileController;
use humhub\modules\file\models\File;
use humhub\modules\post\models\Post;
use humhub\modules\sociolog\controllers\EntryController;
use humhub\modules\sociolog\models\Entry;
use humhub\modules\sociolog\models\ReadScope;
use humhub\modules\sociolog\services\ReadAccess;
use humhub\modules\space\models\Space;
use humhub\modules\space\modules\manage\jobs\ChangeContentVisibilityJob;
use humhub\modules\user\models\User;
use sociolog\ProposedChangeContentVisibilityJob;
use sociolog\SociologTestCase;
use Yii;
use yii\queue\sync\Queue;
use yii\web\ForbiddenHttpException;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/** Actual queue execution, synthetic data only; the shared Core is not patched. */
class SpaceVisibilityReadAccessTest extends SociologTestCase
{
    private const OLD_DATE = '2020-02-18 10:00:00';

    public static function variants(): array
    {
        $cases = [];
        foreach ([ChangeContentVisibilityJob::class, ProposedChangeContentVisibilityJob::class] as $job) {
            foreach (['all', 'space', 'selected'] as $mode) {
                $cases[] = [$job, $mode];
            }
        }
        return $cases;
    }

    /** @dataProvider variants */
    public function testPrivateSpaceKeepsConfiguredReadersAndDates(string $jobClass, string $mode): void
    {
        Yii::$app->request->setUrl('/index.php?r=sociolog%2Fentry%2Fview');
        $this->disableNotifications();
        Yii::$app->getModule('user')->settings->set('auth.allowGuestAccess', true);
        $this->becomeUser('Admin');
        $settings = Yii::$app->getModule('sociolog')->settings;
        $settings->set('readerMode', $mode);
        $settings->setSerialized('readerUsers', [User::findOne(3)->guid]);
        $space = Space::findOne(2);
        $space->visibility = Space::VISIBILITY_REGISTERED_ONLY;
        $this->assertTrue($space->save());
        $this->assertTrue($space->isMember(User::findOne(2)));
        $this->assertFalse($space->isMember(User::findOne(3)));
        $space->addMember(4);
        $this->assertTrue($space->isMember(User::findOne(4)));
        $this->becomeUser('User1');
        $entry = $this->createEntry($space, 'Synthetic visibility regression');
        $comment = new Comment(['content_id' => $entry->content->id, 'message' => 'Synthetic retained comment']);
        $this->assertTrue($comment->save());
        $files = [$this->file($entry), $this->file($comment)];
        $post = new Post($space, Content::VISIBILITY_PUBLIC);
        $post->message = 'Unrelated native post';
        $this->assertTrue($post->save());
        $entry->content->updateAttributes(['updated_at' => self::OLD_DATE, 'stream_sort_date' => self::OLD_DATE]);
        $beforeEntry = $entry->getAttributes();
        $beforeDates = $this->dates($entry);
        $fileState = array_map(fn(File $file) => $this->fileRow($file), $files);

        $this->assertReaders($entry, $files, $mode);
        $this->becomeUser('Admin');
        $space = Space::findOne($space->id);
        $space->visibility = Space::VISIBILITY_NONE;
        $this->assertTrue($space->save());
        $this->logout(); // A worker has no logged-in author or administrator.
        $queue = new Queue();
        $queue->on(Queue::EVENT_AFTER_ERROR, static function ($event): void { throw $event->error; });
        $id = $queue->push(new $jobClass(['contentContainerId' => (int)$space->contentcontainer_id,
            'visibility' => Content::VISIBILITY_PRIVATE]));
        $queue->run();
        $this->assertTrue($queue->isDone($id));
        $this->assertSame(Content::VISIBILITY_PRIVATE, (int)Content::findOne($post->content->id)->visibility);
        $this->assertReaders($entry, $files, $mode);
        $this->assertSame($beforeEntry, Entry::findOne($entry->id)->getAttributes());
        $this->assertSame($beforeDates, $this->dates($entry), 'A Space privacy change must not mark the decision as edited.');
        $this->assertSame((int)$space->contentcontainer_id, ReadAccess::originalContainerId(Entry::findOne($entry->id)));
        // Retried/delayed jobs must not reset either dates or the original association.
        $queue->push(new $jobClass(['contentContainerId' => (int)$space->contentcontainer_id,
            'visibility' => Content::VISIBILITY_PRIVATE]));
        $queue->run();
        $this->assertSame($beforeDates, $this->dates($entry));

        $this->becomeUser('User1');
        $entry = Entry::findOne($entry->id);
        $entry->description = 'A real later edit';
        $this->assertTrue($entry->save());
        $this->assertNotSame(self::OLD_DATE, Content::findOne($entry->content->id)->updated_at);
        $this->assertReaders($entry, $files, $mode);
        foreach ($files as $i => $file) {
            $file->refresh();
            $this->assertSame($fileState[$i], $this->fileRow($file));
            $this->assertSame(file_get_contents(codecept_data_dir() . 'info-board.png'), $file->store->getContent());
        }
    }

    public function testNewPrivateSpaceEntriesAndOtherSpacesStayProtected(): void
    {
        $this->disableNotifications();
        $this->becomeUser('User1');
        Yii::$app->getModule('sociolog')->settings->set('readerMode', ReadAccess::ALL);
        $private = Space::findOne(2);
        $private->updateAttributes(['visibility' => Space::VISIBILITY_NONE]);
        $entry = $this->createEntry($private);
        $this->assertInstanceOf(ReadScope::class, $entry->content->getContainer());
        $this->becomeUser('User2');
        $this->assertFalse($private->isMember(User::findOne(3)));
        $this->assertTrue(Entry::findOne($entry->id)->canView());
        $this->logout();
        $this->assertFalse(Content::findOne($entry->content->id)->canView());

        $this->becomeUser('User1');
        $otherSpace = Space::findOne(3);
        $otherSpace->updateAttributes(['visibility' => Space::VISIBILITY_REGISTERED_ONLY]);
        $other = $this->createEntry($otherSpace);
        $before = Content::findOne($other->content->id)->getAttributes();
        ReadAccess::protectBeforeSpacePrivacyJob((int)$private->contentcontainer_id);
        $this->assertSame($before, Content::findOne($other->content->id)->getAttributes());
    }

    public function testFailureRollsBackAndStopsThePrivacyJob(): void
    {
        $this->disableNotifications();
        $this->becomeUser('User1');
        Yii::$app->getModule('sociolog')->settings->set('readerMode', ReadAccess::ALL);
        $space = Space::findOne(2);
        $space->updateAttributes(['visibility' => Space::VISIBILITY_REGISTERED_ONLY]);
        $entry = $this->createEntry($space);
        $entry->content->updateAttributes(['updated_at' => self::OLD_DATE, 'stream_sort_date' => self::OLD_DATE]);
        $before = Content::findOne($entry->content->id)->getAttributes();
        $space->updateAttributes(['visibility' => Space::VISIBILITY_NONE]);
        $fail = static function (): void { throw new \RuntimeException('Synthetic ACL failure'); };
        \yii\base\Event::on(ReadScope::class, ReadScope::EVENT_BEFORE_INSERT, $fail);
        try {
            $queue = new Queue();
            $queue->on(Queue::EVENT_AFTER_ERROR, static function ($event): void { throw $event->error; });
            $queue->push(new ProposedChangeContentVisibilityJob([
                'contentContainerId' => (int)$space->contentcontainer_id, 'visibility' => Content::VISIBILITY_PRIVATE]));
            $queue->run();
            $this->fail('Failed ACL preservation must stop the job.');
        } catch (\RuntimeException $error) {
            $this->assertSame('Synthetic ACL failure', $error->getMessage());
        } finally { \yii\base\Event::off(ReadScope::class, ReadScope::EVENT_BEFORE_INSERT, $fail); }
        $this->assertSame($before, Content::findOne($entry->content->id)->getAttributes());
        $this->assertFalse(ReadScope::find()->where(['entry_id' => $entry->id])->exists());
    }

    private function fileRow(File $file): array
    {
        return (new \yii\db\Query())->from(File::tableName())->where(['id' => $file->id])->one();
    }

    private function dates(Entry $entry): array
    {
        return Content::findOne($entry->content->id)->getAttributes(['updated_at', 'updated_by', 'stream_sort_date']);
    }

    private function file($owner): File
    {
        $file = new File(['object_model' => $owner::getObjectModel(), 'object_id' => $owner->id,
            'file_name' => 'synthetic-space.png', 'mime_type' => 'image/png', 'public' => 0]);
        $this->assertTrue($file->save());
        $file->setStoredFileContent(file_get_contents(codecept_data_dir() . 'info-board.png'));
        $file->refresh();
        return $file;
    }

    private function assertReaders(Entry $entry, array $files, string $mode): void
    {
        foreach (['User1' => true, 'User2' => $mode !== ReadAccess::SPACE,
            'User3' => $mode !== ReadAccess::SELECTED, '' => false] as $name => $allowed) {
            if ($name === '') { $this->logout(); } else { $this->becomeUser($name); }
            $entry = Entry::findOne($entry->id);
            $this->assertSame($allowed, $entry->canView(), 'Entry access for ' . ($name ?: 'guest'));
            $this->assertSame($allowed, Content::findOne($entry->content->id)->canView());
            $this->assertSame($allowed, Entry::find()->publishedOrLegacy()->andWhere(['sociolog_entry.id' => $entry->id])->exists());
            foreach ($files as $file) {
                $this->assertSame($allowed, File::findOne($file->id)->canView());
                $this->assertDownload($file, $allowed);
            }
            $this->assertComments($entry, $allowed);
            $this->assertDetail($entry, $allowed);
        }
    }

    private function assertDetail(Entry $entry, bool $allowed): void
    {
        $controllerBefore = Yii::$app->controller;
        try {
            $controller = new EntryController('entry', Yii::$app->getModule('sociolog'));
            Yii::$app->controller = $controller;
            $html = $controller->actionView($entry->id);
            $this->assertTrue($allowed, 'The detail route must deny this reader.');
            $this->assertStringContainsString($entry->title, $html);
        } catch (NotFoundHttpException $error) {
            $this->assertFalse($allowed, $error->getMessage());
        } finally { Yii::$app->controller = $controllerBefore; }
    }

    private function assertDownload(File $file, bool $allowed): void
    {
        $params = Yii::$app->request->getQueryParams();
        Yii::$app->request->setQueryParams(['guid' => $file->guid]);
        try {
            new DownloadAction('download', new FileController('file', Yii::$app->getModule('file')));
            $this->assertTrue($allowed, 'Download must be denied.');
        } catch (HttpException $error) {
            $this->assertFalse($allowed, $error->getMessage());
            $this->assertSame(401, $error->statusCode);
        } finally { Yii::$app->request->setQueryParams($params); }
    }

    private function assertComments(Entry $entry, bool $allowed): void
    {
        $params = Yii::$app->request->getQueryParams();
        $controllerBefore = Yii::$app->controller;
        Yii::$app->request->setQueryParams(['contentId' => $entry->content->id]);
        try {
            if (class_exists(\humhub\modules\comment\controllers\api\CommentController::class)) {
                $controller = new \humhub\modules\comment\controllers\api\CommentController('comment', Yii::$app->getModule('comment'));
                Yii::$app->controller = $controller;
                $controller->action = $controller->createAction('content-comments');
                $output = json_encode($controller->actionContentComments((int)$entry->content->id));
            } else {
                $controller = new CommentController('comment', Yii::$app->getModule('comment'));
                Yii::$app->controller = $controller;
                $controller->action = $controller->createAction('show');
                if (!$controller->beforeAction($controller->action)) {
                    $this->assertFalse($allowed, 'An allowed reader must reach the comment action.');
                    return;
                }
                $output = $controller->actionShow();
            }
            $this->assertTrue($allowed, 'Comments must be denied.');
            $this->assertStringContainsString('Synthetic retained comment', $output);
        } catch (ForbiddenHttpException $error) {
            $this->assertFalse($allowed, $error->getMessage());
        } finally {
            Yii::$app->request->setQueryParams($params);
            Yii::$app->controller = $controllerBefore;
        }
    }
}
