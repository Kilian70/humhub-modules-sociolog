<?php

namespace humhub\modules\sociolog\tests\codeception\unit;

use humhub\models\Setting;
use humhub\modules\admin\jobs\DisableModuleJob;
use humhub\modules\content\models\Content;
use humhub\modules\content\models\ContentContainer;
use humhub\modules\content\models\ContentContainerPermission;
use humhub\modules\content\models\ContentContainerSetting;
use humhub\modules\file\models\File;
use humhub\modules\file\models\FileHistory;
use humhub\modules\post\models\Post;
use humhub\modules\sociolog\controllers\AdminController;
use humhub\modules\sociolog\models\Entry;
use humhub\modules\sociolog\models\InfoBoard;
use humhub\modules\sociolog\models\Protocol;
use humhub\modules\sociolog\models\PurgeForm;
use humhub\modules\sociolog\models\ReadScope;
use humhub\modules\sociolog\services\LogbookPurgeService;
use humhub\modules\sociolog\services\ReadAccess;
use humhub\modules\space\models\Space;
use humhub\modules\user\models\User;
use humhub\modules\user\models\GroupPermission;
use sociolog\SociologTestCase;
use Yii;
use yii\db\Query;
use yii\web\ForbiddenHttpException;

class LogbookLifecycleTest extends SociologTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->becomeUser('Admin');
        $this->disableNotifications();
        $s = Yii::$app->getModule('sociolog')->settings;
        $s->set('showReviewInCalendar', false);
        $s->set('preserveEntriesOnUserDelete', false);
        $s->set('readerMode', ReadAccess::SELECTED);
        $s->setSerialized('readerUsers', [User::findOne(2)->guid]);
    }

    private function file($owner): File
    {
        $f = new File(['object_model' => $owner::getObjectModel(), 'object_id' => $owner->id,
            'file_name' => 'synthetic-lifecycle.png', 'mime_type' => 'image/png', 'public' => 0]);
        $this->assertTrue($f->save());
        $f->setStoredFileContent(file_get_contents(codecept_data_dir() . 'info-board.png'));
        $f = File::findOne($f->id);
        $this->assertTrue(FileHistory::createEntryForFile($f));
        return $f;
    }

    private function board(): InfoBoard
    {
        Yii::$app->getModule('sociolog')->settings->set('infoBoardText', 'Synthetic retained board');
        return InfoBoard::current();
    }

    private function snapshot(): array
    {
        $data = [];
        foreach (LogbookPurgeService::TABLES as $table) {
            $data[$table] = (new Query())->from($table)->orderBy('id')->all();
        }
        $data['settings'] = Setting::find()->where(['module_id' => 'sociolog'])->orderBy('id')->asArray()->all();
        $data['containerSettings'] = ContentContainerSetting::find()->where(['module_id' => 'sociolog'])->orderBy('id')->asArray()->all();
        $data['groupPermissions'] = GroupPermission::find()->where(['module_id' => 'sociolog'])->asArray()->all();
        $data['containerPermissions'] = ContentContainerPermission::find()->where(['module_id' => 'sociolog'])->asArray()->all();
        return $data;
    }

    private function permission(string $module): GroupPermission
    {
        $p = new GroupPermission(['module_id' => $module, 'permission_id' => 'synthetic-lifecycle-' . $module, 'group_id' => 1, 'state' => 1]);
        $this->assertTrue($p->save(false));
        return $p;
    }

    public function testNativeDisableAndReenablePreserveDataFilesAndReaderRights(): void
    {
        $module = Yii::$app->getModule('sociolog');
        $entry = $this->createEntry(Space::findOne(4));
        $protocol = new Protocol(['entry_id' => $entry->id, 'title' => 'Synthetic protocol', 'url' => 'https://example.invalid/protocol']);
        $this->assertTrue($protocol->save());
        $file = $this->file($this->board());
        $attachment = $this->file($entry);
        $this->permission('sociolog');
        $cs = new ContentContainerSetting(['module_id' => 'sociolog', 'contentcontainer_id' => Space::findOne(4)->contentcontainer_id,
            'name' => 'synthetic-pause', 'value' => 'Retain this setting']);
        $this->assertTrue($cs->save(false));
        $fileBefore = (new Query())->from(File::tableName())->where(['id' => $file->id])->one();
        $history = FileHistory::find()->where(['file_id' => [$file->id, $attachment->id]])->orderBy('id')->asArray()->all();
        $before = $this->snapshot();
        $contentBefore = $entry->content->attributes;
        $this->assertTrue(ReadAccess::canRead($entry, User::findOne(2)));
        try {
            (new DisableModuleJob(['moduleId' => 'sociolog']))->run();
            $this->assertNull(Yii::$app->getModule('sociolog'));
            $this->assertSame($before, $this->snapshot());
            $this->assertSame($contentBefore, Content::findOne($entry->content->id)->attributes);
            $this->assertSame($fileBefore, (new Query())->from(File::tableName())->where(['id' => $file->id])->one());
            $this->assertSame($history, FileHistory::find()->where(['file_id' => [$file->id, $attachment->id]])->orderBy('id')->asArray()->all());
            $this->assertFalse(ReadAccess::canRead($entry, User::findOne(2)));
            $this->assertFalse(Entry::find()->publishedOrLegacy()->exists());
            $this->assertFalse(File::findOne($file->id)->canView(User::findOne(2)));
        } finally {
            $this->assertNotFalse($module->enable());
        }
        $this->assertSame($before, $this->snapshot());
        $this->assertTrue(ReadAccess::canRead(Entry::findOne($entry->id), User::findOne(2)));
        $this->assertFalse(ReadAccess::canRead(Entry::findOne($entry->id), User::findOne(3)));
        $store = File::findOne($file->id)->store;
        $this->assertSame(file_get_contents(codecept_data_dir() . 'info-board.png'),
            method_exists($store, 'getContent') ? $store->getContent() : file_get_contents($store->get()));
        $file->delete();
        $attachment->delete();
    }

    private function controller(): AdminController
    {
        return new class('admin', Yii::$app->getModule('sociolog')) extends AdminController {
            public function render($view, $params = []) { return $params; }
        };
    }

    public function testDeletionConfirmationRejectsMissingOrForgedValues(): void
    {
        foreach ([[], ['confirmation' => [PurgeForm::CONFIRMATION], 'backupConfirmed' => 1],
            ['confirmation' => PurgeForm::CONFIRMATION, 'backupConfirmed' => 0],
            ['confirmation' => 'wrong', 'backupConfirmed' => 1]] as $values) {
            $this->assertFalse((new PurgeForm($values))->validate());
        }
        $this->assertTrue((new PurgeForm(['confirmation' => PurgeForm::CONFIRMATION, 'backupConfirmed' => 1]))->validate());
    }

    public function testGetAndIncompleteConfirmationNeverDeleteData(): void
    {
        $this->createEntry(Space::findOne(4));
        $before = $this->snapshot();
        $request = Yii::$app->request;
        $oldMethod = $_SERVER['REQUEST_METHOD'] ?? null;
        $oldBody = $request->getBodyParams();
        try {
            foreach ([['GET', PurgeForm::CONFIRMATION, 1], ['POST', 'wrong', 1], ['POST', PurgeForm::CONFIRMATION, 0]] as [$method, $text, $backup]) {
                $_SERVER['REQUEST_METHOD'] = $method;
                $request->setBodyParams(['PurgeForm' => ['confirmation' => $text, 'backupConfirmed' => $backup]]);
                $result = $this->controller()->actionPurge();
                $this->assertArrayHasKey('model', $result);
                $this->assertSame($before, $this->snapshot());
                $this->assertNotNull(Yii::$app->getModule('sociolog'));
            }
        } finally {
            if ($oldMethod === null) unset($_SERVER['REQUEST_METHOD']);
            else $_SERVER['REQUEST_METHOD'] = $oldMethod;
            $request->setBodyParams($oldBody);
        }
    }

    public function testGuestsMembersAndLogbookManagersCannotUseAdministrativePages(): void
    {
        $controller = $this->controller();
        Yii::$app->getModule('sociolog')->settings->setSerialized('managerUsers', [User::findOne(2)->guid]);
        foreach ([null, User::findOne(2), User::findOne(3)] as $user) {
            Yii::$app->user->setIdentity($user);
            foreach (['actionSetup', 'actionPause', 'actionPurge'] as $action) {
                try {
                    $controller->$action();
                    $this->fail('Only system administrators may reach this action.');
                } catch (ForbiddenHttpException $error) {
                    $this->assertSame(403, $error->statusCode);
                }
            }
        }
        $this->becomeUser('Admin');
    }

    public function testForeignContentBlocksPurgeBeforeAnyChanges(): void
    {
        $entry = $this->createEntry(Space::findOne(4));
        $scope = ReadScope::findOne(['entry_id' => $entry->id]);
        $post = new Post(['message' => 'Unrelated synthetic post']);
        $post->content->setContainer(Space::findOne(4));
        $this->assertTrue($post->save());
        $original = $post->content->contentcontainer_id;
        Content::updateAll(['contentcontainer_id' => $scope->contentcontainer_id], ['id' => $post->content->id]);
        $before = $this->snapshot();
        try {
            LogbookPurgeService::run();
            $this->fail('Foreign content must block cleanup.');
        } catch (\DomainException $error) {
            $this->assertSame($before, $this->snapshot());
            $this->assertNotNull(Yii::$app->getModule('sociolog'));
            $this->assertNotNull(Post::findOne($post->id));
        } finally {
            Content::updateAll(['contentcontainer_id' => $original], ['id' => $post->content->id]);
        }
    }

    public function testConfirmedUninstallRemovesOwnDataAndCanBeInstalledAgain(): void
    {
        $this->assertTrue(YII_ENV_TEST);
        $module = Yii::$app->getModule('sociolog');
        $entry = $this->createEntry(Space::findOne(4));
        $trash = $this->createEntry(Space::findOne(4));
        $this->assertTrue($trash->softDelete());
        $file = $this->file($entry);
        $boardFile = $this->file($this->board());
        $historyIds = FileHistory::find()->select('id')->where(['file_id' => [$file->id, $boardFile->id]])->column();
        $post = new Post(['message' => 'Unrelated retained post']);
        $post->content->setContainer(Space::findOne(4));
        $this->assertTrue($post->save());
        $outside = $this->file($post);
        $this->permission('sociolog');
        $foreignPermission = $this->permission('synthetic-other');
        $cp = new ContentContainerPermission(['module_id' => 'sociolog', 'permission_id' => 'synthetic-lifecycle',
            'contentcontainer_id' => Space::findOne(4)->contentcontainer_id, 'group_id' => 'admin',
            'class' => ContentContainerPermission::class, 'state' => 1]);
        $this->assertTrue($cp->save(false));
        $users = User::find()->select('id')->orderBy('id')->column();
        $spaces = Space::find()->select('id')->orderBy('id')->column();
        $oldMethod = $_SERVER['REQUEST_METHOD'] ?? null;
        $oldBody = Yii::$app->request->getBodyParams();
        try {
            $_SERVER['REQUEST_METHOD'] = 'POST';
            Yii::$app->request->setBodyParams(['PurgeForm' => ['confirmation' => PurgeForm::CONFIRMATION, 'backupConfirmed' => 1]]);
            $response = $this->controller()->actionPurge();
            $this->assertSame(302, $response->statusCode);
            $this->assertNull(Yii::$app->getModule('sociolog'));
            foreach (LogbookPurgeService::TABLES as $table) {
                $this->assertNull(Yii::$app->db->schema->getTableSchema($table, true));
            }
            $this->assertFalse(Setting::find()->where(['module_id' => 'sociolog'])->exists());
            // The native module overview instantiates disabled modules too.
            Yii::$app->moduleManager->getModule('sociolog')->getName();
            $this->assertFalse(Setting::find()->where(['module_id' => 'sociolog'])->exists());
            $this->assertFalse(GroupPermission::find()->where(['module_id' => 'sociolog'])->exists());
            $this->assertFalse(ContentContainerPermission::find()->where(['module_id' => 'sociolog'])->exists());
            $this->assertTrue(GroupPermission::find()->where(['module_id' => 'synthetic-other', 'permission_id' => $foreignPermission->permission_id])->exists());
            $this->assertFalse(Content::find()->where(['object_model' => Entry::getObjectModel()])->exists());
            $this->assertFalse(ContentContainer::find()->where(['class' => ReadScope::class])->exists());
            $this->assertNull(File::findOne($file->id));
            $this->assertNull(File::findOne($boardFile->id));
            if (method_exists($file->store, 'has')) {
                $this->assertFalse($file->store->has());
                $this->assertFalse($boardFile->store->has());
            }
            $this->assertFalse(FileHistory::find()->where(['id' => $historyIds])->exists());
            $this->assertNotNull(Post::findOne($post->id));
            $this->assertNotNull(File::findOne($outside->id));
            $this->assertSame($users, User::find()->select('id')->orderBy('id')->column());
            $this->assertSame($spaces, Space::find()->select('id')->orderBy('id')->column());
        } finally {
            if ($oldMethod === null) unset($_SERVER['REQUEST_METHOD']);
            else $_SERVER['REQUEST_METHOD'] = $oldMethod;
            Yii::$app->request->setBodyParams($oldBody);
            // Restore only this disposable test module even after a failed DDL assertion.
            $missing = array_filter(LogbookPurgeService::TABLES, fn($table) => Yii::$app->db->schema->getTableSchema($table, true) === null);
            if ($missing) {
                foreach (LogbookPurgeService::TABLES as $table) {
                    if (Yii::$app->db->schema->getTableSchema($table, true)) {
                        Yii::$app->db->createCommand()->dropTable($table)->execute();
                    }
                }
                $versions = array_map(fn($name) => basename($name, '.php'), glob(Yii::getAlias('@sociolog/migrations/m*.php')));
                Yii::$app->db->createCommand()->delete('migration', ['version' => $versions])->execute();
                Yii::$app->db->schema->refresh();
            }
            $this->assertNotFalse($module->enable());
        }
        $this->assertNotNull(Yii::$app->db->schema->getTableSchema('sociolog_entry', true));
        $this->assertSame(0, (int)Entry::find()->count());
        $outside->delete();
        $foreignPermission->delete();
    }
}
