<?php

namespace humhub\modules\sociolog\tests\codeception\unit;

use humhub\modules\file\models\File;
use humhub\modules\sociolog\models\InfoBoard;
use humhub\modules\sociolog\models\SettingsForm;
use humhub\modules\user\models\User;
use sociolog\SociologTestCase;
use Yii;

class InfoBoardFileReferencesTest extends SociologTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->becomeUser('Admin');
        $s = Yii::$app->getModule('sociolog')->settings;
        $s->set('infoPageEnabled', true);
        $s->set('showReviewInCalendar', false);
        $s->set('preserveEntriesOnUserDelete', false);
        $s->set('notificationRecipientMode', SettingsForm::NOTIFICATION_MODE_ALL);
    }

    private function file(string $name, int $author = 1): File
    {
        $file = new File(['file_name' => $name, 'mime_type' => 'image/png',
            'public' => 0, 'created_by' => $author, 'updated_by' => $author]);
        $this->assertTrue($file->save());
        $file->setStoredFileContent(file_get_contents(codecept_data_dir() . 'info-board.png'));
        return $file;
    }

    private function saveBoard(string $text, string $layout = 'board'): void
    {
        $form = new SettingsForm();
        $form->loadSettings();
        $form->infoPageLayout = $layout;
        $form->infoBoardText = $text;
        $this->assertTrue($form->save(), json_encode($form->errors));
    }

    private function bytes(File $file): string
    {
        return method_exists($file->store, 'getContent')
            ? $file->store->getContent() : file_get_contents($file->store->get());
    }

    public static function names(): array
    {
        return [
            ['Photo [1].png', 'Photo \\[1\\].png'],
            ['Überprüfung äöü ß.png', 'Überprüfung äöü ß.png'],
            ['Plan & Raum + #1 (neu).png', 'Plan & Raum + #1 (neu).png'],
            ['Plan [Änderung] & Räume.png', 'Plan \\[Änderung\\] & Räume.png'],
        ];
    }

    /** @dataProvider names */
    public function testUploadAndDescriptionEditsKeepBytesAndAssignment(string $name, string $label): void
    {
        $file = $this->file($name);
        $bytes = $this->bytes($file);
        $this->saveBoard('![' . $label . '](file-guid:' . $file->guid . ' "' . $name . '")');
        $file->refresh();
        $this->assertTrue($file->isAssignedTo(InfoBoard::current()), 'Upload must be permanently assigned: ' . $name);
        $this->assertTrue($file->canView(User::findOne(2)));
        foreach (['Neue Beschreibung \\[aktuell\\] – Räume & Pläne', 'a \\] b', 'Änderung [neu]'] as $description) {
            foreach (['board', 'cards', 'board'] as $layout) {
                $this->saveBoard('Text ![' . $description . '](file-guid:' . $file->guid . ')', $layout);
                $file = File::findOne($file->id);
                $this->assertNotNull($file);
                $this->assertTrue($file->isAssignedTo(InfoBoard::current()));
                $this->assertSame($bytes, $this->bytes($file));
                $this->assertSame($name, $file->file_name);
            }
        }
        $file->delete();
    }

    public function testEditingOrClearingBoardDoesNotDeleteExistingAttachments(): void
    {
        $file = $this->file('Existing [alt].png');
        $this->saveBoard('![Existing](file-guid:' . $file->guid . ')');
        foreach (['![Updated \\[neu\\]](file-guid:' . $file->guid . ')', 'Unrelated changed text', ''] as $text) {
            $this->saveBoard($text);
            $file->refresh();
            $this->assertTrue($file->isAssignedTo(InfoBoard::current()));
            $this->assertSame(file_get_contents(codecept_data_dir() . 'info-board.png'), $this->bytes($file));
        }
        $file->delete();
    }

    public function testFallbackDoesNotTakeOtherUsersAssignedOrStandaloneFiles(): void
    {
        $this->saveBoard('Seed board');
        $board = InfoBoard::current();
        $foreign = $this->file('Foreign [1].png');
        $foreign->updateAttributes(['created_by' => 2]);
        $assigned = $this->file('Assigned [1].png');
        $assigned->updateAttributes(['object_model' => User::class, 'object_id' => 1]);
        $standalone = $this->file('Standalone [1].png');
        $standalone->updateAttributes(['standalone' => 1]);
        $this->saveBoard(implode(' ', array_map(fn($file) => '![Plan \\[neu\\]](file-guid:' . $file->guid . ')', [$foreign, $assigned, $standalone])));
        foreach ([$foreign, $assigned, $standalone] as $file) {
            $file->refresh();
            $this->assertFalse($file->isAssignedTo($board));
        }
        $this->assertFalse($foreign->isAssigned());
        $this->assertTrue($assigned->isAssignedTo(User::findOne(1)));
        $own = $this->file('Own [1].png');
        $this->becomeUser('User1');
        $board->attachReferencedUploads('![Own \\[1\\]](file-guid:' . $own->guid . ')');
        $own->refresh();
        $this->assertFalse($own->isAssigned());
        $this->becomeUser('Admin');
        foreach ([$foreign, $assigned, $standalone, $own] as $file) {
            $file->delete();
        }
    }
}
