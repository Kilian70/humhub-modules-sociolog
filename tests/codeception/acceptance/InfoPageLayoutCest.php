<?php

namespace sociolog\acceptance;

use humhub\modules\sociolog\models\SettingsForm;
use humhub\modules\sociolog\models\InfoBoard;
use humhub\modules\file\models\File;
use humhub\modules\user\models\User;
use PHPUnit\Framework\Assert;
use sociolog\AcceptanceTester;
use Yii;

class InfoPageLayoutCest
{
    public function uploadSpecialNamesAndEditDescriptionsWithoutLosingImages(AcceptanceTester $I): void
    {
        $s = Yii::$app->getModule('sociolog')->settings;
        $s->set('infoPageEnabled', true);
        $s->set('infoPageLayout', 'board');
        $s->set('infoBoardText', 'Special filename regression');
        $s->set('showReviewInCalendar', false);
        $s->set('preserveEntriesOnUserDelete', false);
        $s->set('notificationRecipientMode', SettingsForm::NOTIFICATION_MODE_ALL);
        $I->amAdmin();
        $this->openSettings($I);
        $I->selectOption('#settingsform-infopagelayout', 'board');
        $I->waitForElementVisible('#sociolog-info-board .ProseMirror', 15);
        $files = [];
        $storedNames = [];
        foreach (['Plan [1].png' => 'Plan _1_.png', 'Überprüfung äöü ß.png' => 'Überprüfung äöü ß.png', 'Plan & Raum + #1 (neu).png' => 'Plan & Raum + #1 (neu).png'] as $name => $storedName) {
            $this->scrollToClickable($I, '#sociolog-info-board .ProseMirror');
            $I->click('#sociolog-info-board .ProseMirror');
            $I->pressKey('#sociolog-info-board .ProseMirror', ' Image ');
            $I->executeJS(<<<'JS'
window.sociologSpecialUpload = null;
var input = jQuery('#sociolog-info-board-file-upload');
humhub.require('ui.widget.Widget').instance(input).on('uploadEnd.sociologSpecial', function(e, data) {
    window.sociologSpecialUpload = {status: data.jqXHR ? data.jqXHR.status : 0, result: data.result};
});
JS
            );
            $I->click('#sociolog-info-board .ProseMirror-menu-insert-dropdown');
            $I->waitForElementVisible('#sociolog-info-board .ProseMirror-menu-uploadFile', 5);
            $I->click('#sociolog-info-board .ProseMirror-menu-uploadFile');
            // Use the same native selection as the existing upload test, including
            // Selenium's remote file transfer when the browser is in a container.
            $I->attachFile('#sociolog-info-board-file-upload', $name);
            $I->waitForJS('return window.sociologSpecialUpload !== null;', 20);
            $upload = $I->executeJS('return window.sociologSpecialUpload;');
            Assert::assertSame(200, $upload['status']);
            Assert::assertEmpty($upload['result']['files'][0]['error'] ?? null);
            $file = File::findOne(['guid' => $upload['result']['files'][0]['guid']]);
            Assert::assertNotNull($file);
            Assert::assertSame($storedName, \Normalizer::normalize($file->file_name, \Normalizer::FORM_C));
            $storedNames[$file->guid] = $file->file_name;
            $files[] = $file;
            // Chrome also inserts a ProseMirror-separator IMG for the caret;
            // count only uploaded images with a native file reference.
            $I->waitForJS('return document.querySelectorAll("#sociolog-info-board .ProseMirror img[data-file-guid]").length===' . count($files) . ';', 15);
            // Develop asks for an accessible description immediately after upload.
            if ($I->grabMultiple('image-alt-text-modal, [data-vue-component="ImageAltTextModal"]')) {
                $I->waitForElementVisible('#imagealttext-alt', 10);
                $I->fillField('#imagealttext-alt', 'Upload description ' . count($files));
                $I->click('.modal.show .modal-footer .btn-primary');
                $I->waitForElementNotVisible('.modal.show', 10);
            }
            // Close any remaining upload menu through its native toggle before
            // clicking the editor again.
            if ($I->executeJS('var e=document.querySelector("#sociolog-info-board .ProseMirror-menu-uploadFile");return !!e && e.getClientRects().length>0;')) {
                $this->scrollToClickable($I, '#sociolog-info-board .ProseMirror-menu-insert-dropdown');
                $I->click('#sociolog-info-board .ProseMirror-menu-insert-dropdown');
                $I->waitForElementNotVisible('#sociolog-info-board .ProseMirror-menu-uploadFile', 5);
            }
        }
        $this->editSpecialDescriptions($I, $files, 'Vor Speichern');
        $this->save($I);
        $this->assertStoredDescriptions($I, $files, 'Vor Speichern');
        foreach ($files as $file) {
            $file->refresh();
            Assert::assertTrue($file->isAssignedTo(InfoBoard::current()), $file->file_name);
            Assert::assertTrue($file->canView(User::findOne(2)));
        }
        $I->amOnPage('/sociolog/info/index');
        $this->waitForSpecialImages($I);
        $I->makeScreenshot('info-board-special-names-saved');
        $this->openSettings($I);
        $this->editSpecialDescriptions($I, $files, 'Geändert');
        $this->save($I);
        $this->assertStoredDescriptions($I, $files, 'Geändert');
        foreach ($files as $file) {
            Assert::assertTrue($file->refresh());
            Assert::assertTrue($file->isAssignedTo(InfoBoard::current()));
            Assert::assertSame($storedNames[$file->guid], $file->file_name);
            $bytes = method_exists($file->store, 'getContent') ? $file->store->getContent() : file_get_contents($file->store->get());
            Assert::assertSame(file_get_contents(codecept_data_dir() . 'info-board.png'), $bytes);
        }
        $I->amOnPage('/sociolog/info/index');
        $this->waitForSpecialImages($I);
        foreach ($files as $index => $file) {
            $selector = '.sociolog-info-board img[data-file-guid="' . $file->guid . '"]';
            $I->seeElement($selector);
            // Older native renderers omit brackets in HTML alt text. The stored
            // Markdown above must still preserve the exact description and UUID.
            Assert::assertMatchesRegularExpression('/^Geändert \[?aktuell\]? – Räume & Pläne ' . $index . '$/u', $I->grabAttributeFrom($selector, 'alt'));
        }
        $I->makeScreenshot('info-board-special-descriptions-edited');
        foreach (['cards', 'board'] as $layout) {
            $this->openSettings($I);
            $I->selectOption('#settingsform-infopagelayout', $layout);
            $this->save($I);
        }
        $I->amOnPage('/sociolog/info/index');
        $this->waitForSpecialImages($I);
        $I->makeScreenshot('info-board-special-images-after-layout-switch');
    }

    private function waitForSpecialImages(AcceptanceTester $I): void
    {
        $I->waitForJS('var a=Array.from(document.querySelectorAll(".sociolog-info-board img"));return a.length===3 && a.every(i=>i.complete && i.naturalWidth>0);', 20);
    }

    private function editSpecialDescriptions(AcceptanceTester $I, array $files, string $prefix): void
    {
        foreach ($files as $index => $file) {
            $image = '#sociolog-info-board .ProseMirror img[data-file-guid="' . $file->guid . '"]';
            // Move the real pointer away first. The native image plugin opens
            // its floating menu on mouseenter; Develop's prompt can restore
            // focus/hover near the next small image as it closes.
            // The fixed top bar is visible even immediately after reopening
            // settings; an editor toolbar may still be outside the viewport.
            $I->waitForElementVisible('#topbar-first', 10);
            $I->moveMouseOver('#topbar-first');
            // Clear a remaining menu only after moving away so it cannot cover
            // the next image's centre during the WebDriver hit-target check.
            $I->executeJS('document.querySelectorAll(".humhub-richtext-inline-menu").forEach(e=>e.remove());');
            $I->waitForElementVisible($image, 15);
            $this->scrollToClickable($I, $image);
            $I->moveMouseOver($image);
            $I->waitForElementVisible('.humhub-richtext-image-edit button', 10);
            $I->click('.humhub-richtext-image-edit button');
            $I->waitForElementVisible('.ProseMirror-prompt', 10);
            // Develop uses labelled modal-body fields with stable ID suffixes;
            // 1.19 keeps the legacy direct form children without those IDs.
            $sourceField = '.ProseMirror-prompt input[id$="-src"], .ProseMirror-prompt form > div:nth-of-type(1) input';
            $altField = '.ProseMirror-prompt input[id$="-alt"], .ProseMirror-prompt form > div:nth-of-type(3) input';
            Assert::assertStringContainsString($file->guid, $I->grabValueFrom($sourceField));
            $I->fillField($altField, $prefix . ' [aktuell] – Räume & Pläne ' . $index);
            $I->click('.ProseMirror-prompt-submit');
            $I->waitForElementNotVisible('.ProseMirror-prompt', 10);
            $I->waitForJS('return document.querySelector(' . json_encode($image) . ').getAttribute("alt")===' . json_encode($prefix . ' [aktuell] – Räume & Pläne ' . $index) . ';', 10);
        }
    }

    private function assertStoredDescriptions(AcceptanceTester $I, array $files, string $prefix): void
    {
        $text = $I->grabValueFrom('SettingsForm[infoBoardText]');
        foreach ($files as $index => $file) {
            Assert::assertStringContainsString('![' . $prefix . ' \\[aktuell\\] – Räume & Pläne ' . $index . '](file-guid:' . $file->guid, $text);
        }
    }

    private function openSettings(AcceptanceTester $I): void
    {
        $I->amOnPage('/sociolog/admin/index');
        $I->waitForElementVisible('#settingsform-infopagelayout', 20);
        Assert::assertCount(1, $I->grabMultiple('#settingsform-infopagelayout'));
    }

    private function scrollToClickable(AcceptanceTester $I, string $selector): void
    {
        // Native WebDriver clicks must wait until scrolling has actually finished.
        $target = json_encode($selector);
        $I->executeJS('document.documentElement.style.scrollBehavior="auto"; document.body.style.scrollBehavior="auto"; document.querySelector(' . $target . ').scrollIntoView({block:"center",behavior:"instant"});');
        $I->waitForJS('var e=document.querySelector(' . $target . '), r=e.getBoundingClientRect(), x=r.left+r.width/2, y=r.top+r.height/2, hit=document.elementFromPoint(x,y); return y>100 && y<innerHeight && !!hit && (hit===e || e.contains(hit));', 10);
    }

    private function save(AcceptanceTester $I): void
    {
        $I->executeJS('document.querySelector("#settingsform-infopagelayout").dataset.sociologBeforeSave="1";');
        $I->executeJS('document.querySelector("#settingsform-infopagelayout").closest("form").querySelector("button[type=submit]").setAttribute("data-sociolog-test-save","1");');
        $this->scrollToClickable($I, '[data-sociolog-test-save]');
        $I->click('[data-sociolog-test-save]');
        $I->waitForJS('var s=document.querySelector("#settingsform-infopagelayout"); return !!s && !s.dataset.sociologBeforeSave;', 20);
        $I->dontSeeElement("form .has-error");
        $I->waitForElementVisible('#settingsform-infopagelayout', 10);
    }

    public function switchLayoutsRetainingUploadedImageAndExistingCards(AcceptanceTester $I): void
    {
        $s = Yii::$app->getModule('sociolog')->settings;
        $s->set('infoPageEnabled', true);
        $s->set('infoPageLayout', SettingsForm::INFO_LAYOUT_CARDS);
        $s->set('infoBoardText', '');
        $s->set('infoProcessText', 'Existing card content remains intact');
        $s->set('notificationRecipientMode', SettingsForm::NOTIFICATION_MODE_ALL);
        $s->set('showReviewInCalendar', false);
        $s->set('preserveEntriesOnUserDelete', false);
        $I->amAdmin();
        $this->openSettings($I);
        Assert::assertSame('cards', $I->grabValueFrom('#settingsform-infopagelayout'));
        $I->dontSeeElement('[data-sociolog-info-layout="board"]');
        $I->selectOption('#settingsform-infopagelayout', 'board');
        $I->waitForElementVisible('#sociolog-info-board .ProseMirror', 10);
        $this->scrollToClickable($I, '#sociolog-info-board .ProseMirror');
        $I->click('#sociolog-info-board .ProseMirror');
        $I->pressKey('#sociolog-info-board .ProseMirror', 'Board text with an image and https://example.org/infoboard ');
        // Listen on the widget: Stable replaces the input, Develop replaces the transport.
        $I->executeJS(<<<'JS'
window.sociologUploadResult = null;
var input = jQuery('#sociolog-info-board-file-upload');
var capture = function (e, data) {
    window.sociologUploadResult = {
        status: data.jqXHR ? data.jqXHR.status : 0,
        result: data.result || (data.jqXHR ? data.jqXHR.responseText : null)
    };
};
humhub.require('ui.widget.Widget').instance(input).on('uploadEnd.sociologTest', capture);
input.on('fileuploadfail.sociologTest', capture);
JS
        );
        // Follow the editor's insert menu so its upload handler inserts the returned file.
        $I->click('#sociolog-info-board .ProseMirror-menu-insert-dropdown');
        $I->waitForElementVisible('#sociolog-info-board .ProseMirror-menu-uploadFile', 5);
        $I->click('#sociolog-info-board .ProseMirror-menu-uploadFile');
        $I->attachFile('#sociolog-info-board-file-upload', 'info-board.png');
        $I->waitForJS('return window.sociologUploadResult !== null;', 20);
        $upload = $I->executeJS('return window.sociologUploadResult;');
        Assert::assertSame(200, $upload['status'], json_encode($upload));
        Assert::assertEmpty($upload['result']['files'][0]['error'] ?? null, json_encode($upload));
        $I->waitForJS('return !!document.querySelector("#sociolog-info-board .ProseMirror img");', 20);
        // Support both the legacy Vue mount and the current custom-element image dialog.
        if ($I->grabMultiple('image-alt-text-modal, [data-vue-component="ImageAltTextModal"]')) {
            $I->waitForElementVisible('#imagealttext-alt', 10);
            $I->fillField('#imagealttext-alt', 'Teal image used to verify retained uploads');
            $I->click('.modal.show .modal-footer .btn-primary');
            $I->waitForElementNotVisible('.modal.show', 10);
        }
        $I->makeScreenshot('info-board-editor-with-image');
        $this->save($I);
        $board = $I->grabValueFrom('SettingsForm[infoBoardText]');
        Assert::assertStringContainsString('Board text with an image', $board);
        Assert::assertStringContainsString('file-guid:', $board);
        $I->amOnPage('/sociolog/info/index');
        $I->waitForElementVisible('.sociolog-info-board', 15);
        $I->see('Board text with an image', '.sociolog-info-board');
        $I->waitForJS('var i=document.querySelector(".sociolog-info-board img"); return !!i && i.complete && i.naturalWidth > 0;', 20);
        $I->makeScreenshot('info-board-saved');
        $this->openSettings($I);
        $I->selectOption('#settingsform-infopagelayout', 'cards');
        $I->waitForElementVisible('[data-sociolog-info-layout="cards"]', 10);
        Assert::assertSame('Existing card content remains intact', $I->grabValueFrom('SettingsForm[infoProcessText]'));
        Assert::assertSame($board, $I->grabValueFrom('SettingsForm[infoBoardText]'));
        $this->save($I);
        $I->amOnPage('/sociolog/info/index');
        $I->waitForElementVisible('.sociolog-info-grid', 15);
        $I->see('Existing card content remains intact');
        $I->dontSeeElement('.sociolog-info-board');
        $I->makeScreenshot('info-cards-preserved');
        $this->openSettings($I);
        $I->selectOption('#settingsform-infopagelayout', 'board');
        $I->waitForElementVisible('[data-sociolog-info-layout="board"]', 10);
        Assert::assertSame($board, $I->grabValueFrom('SettingsForm[infoBoardText]'));
        $this->save($I);
        $I->amOnPage('/sociolog/info/index');
        $I->waitForElementVisible('.sociolog-info-board', 15);
        $I->waitForJS('var i=document.querySelector(".sociolog-info-board img"); return !!i && i.complete && i.naturalWidth > 0;', 20);
        $I->see('Board text with an image');
        $I->makeScreenshot('info-board-restored-with-image');
    }
}
