<?php

namespace sociolog\acceptance;

use humhub\modules\sociolog\models\Entry;
use humhub\modules\sociolog\models\PurgeForm;
use humhub\modules\sociolog\models\InfoBoard;
use humhub\modules\file\models\File;
use PHPUnit\Framework\Assert;
use sociolog\AcceptanceTester;
use Yii;

class SetupAndPurgeCest
{
    private function clickVisible(AcceptanceTester $I, string $selector): void
    {
        $s = json_encode($selector);
        $I->executeJS('document.documentElement.style.scrollBehavior="auto";document.body.style.scrollBehavior="auto";document.querySelector(' . $s . ').scrollIntoView({block:"center",behavior:"instant"});');
        $I->waitForJS('var e=document.querySelector(' . $s . '),r=e.getBoundingClientRect(),h=document.elementFromPoint(r.left+r.width/2,r.top+r.height/2);return !!h && (h===e || e.contains(h));', 10);
        $I->click($selector);
    }
    public function inspectSetupAndRejectUnconfirmedAndCsrfFreeDeletion(AcceptanceTester $I): void
    {
        $before = (int)Entry::find()->count();
        $I->amAdmin();
        $I->amOnPage('/sociolog/admin/setup');
        $I->waitForElementVisible('#sociolog-setup-checks', 15);
        foreach (['archive', 'managers', 'readers', 'cron'] as $key) {
            $I->seeElement('#sociolog-setup-checks [data-check="' . $key . '"]');
        }
        $I->makeScreenshot('sociolog-setup-checks');
        $this->clickVisible($I, '#sociolog-purge-link');
        $I->waitForElementVisible('#sociolog-purge-form', 15);
        $I->executeJS('document.querySelector("#purgeform-confirmation").focus();');
        $I->pressKey('#purgeform-confirmation', \Facebook\WebDriver\WebDriverKeys::TAB);
        Assert::assertSame('purgeform-backupconfirmed', $I->executeJS('return document.activeElement.id;'));
        // Actual authenticated HTTP POST with both confirmations but no CSRF token.
        $I->executeJS('window.sociologPurgeHttpStatus=null; var body=new URLSearchParams(); body.set("PurgeForm[confirmation]",' . json_encode(PurgeForm::CONFIRMATION) . '); body.set("PurgeForm[backupConfirmed]","1"); fetch(document.querySelector("#sociolog-purge-form").action,{method:"POST",credentials:"same-origin",headers:{"Content-Type":"application/x-www-form-urlencoded"},body:body.toString()}).then(r=>window.sociologPurgeHttpStatus=r.status);');
        $I->waitForJS('return window.sociologPurgeHttpStatus !== null;', 15);
        Assert::assertSame(400, $I->executeJS('return window.sociologPurgeHttpStatus;'));
        $I->fillField('#purgeform-confirmation', 'not confirmed');
        $I->checkOption('#purgeform-backupconfirmed');
        $this->clickVisible($I, '#sociolog-purge-form button[type=submit]');
        $I->waitForElementVisible('#sociolog-purge-form .has-error', 10);
        Assert::assertSame($before, (int)Entry::find()->count());
        $I->makeScreenshot('sociolog-purge-confirmation-required');
        // Prove valid client-side confirmation reaches beforeSubmit, without
        // deleting data in this browser case (the native purge has a unit test).
        $I->executeJS('window.sociologValidConfirmation=false;jQuery("#sociolog-purge-form").on("beforeSubmit.sociologTest",function(){window.sociologValidConfirmation=true;return false;});');
        $I->fillField('#purgeform-confirmation', PurgeForm::CONFIRMATION);
        $this->clickVisible($I, '#sociolog-purge-form button[type=submit]');
        $I->waitForJS('return window.sociologValidConfirmation===true;', 15);
        Assert::assertSame($before, (int)Entry::find()->count());
    }

    public function pauseAndReactivateWithRetainedBoardImage(AcceptanceTester $I): void
    {
        $module = Yii::$app->getModule('sociolog');
        $s = $module->settings;
        $s->set('infoPageEnabled', true);
        $s->set('infoPageLayout', 'board');
        $s->set('infoBoardText', 'Synthetic retained pause image');
        $board = InfoBoard::current();
        $file = new File(['object_model' => InfoBoard::getObjectModel(), 'object_id' => $board->id,
            'file_name' => 'retained-pause.png', 'mime_type' => 'image/png', 'public' => 0, 'created_by' => 1, 'updated_by' => 1]);
        Assert::assertTrue($file->save());
        $file->setStoredFileContent(file_get_contents(codecept_data_dir() . 'info-board.png'));
        $text = 'Retained pause image ![Test](file-guid:' . $file->guid . ' "image")';
        $s->set('infoBoardText', $text);
        $I->amAdmin();
        $I->amOnPage('/sociolog/admin/setup');
        $I->waitForElementVisible('#sociolog-pause-form', 15);
        try {
            $this->clickVisible($I, '#sociolog-pause-form button[type=submit]');
            $I->waitForJS('return !document.querySelector("#sociolog-pause-form");', 15);
            Assert::assertFalse((new \yii\db\Query())->from('module_enabled')->where(['module_id' => 'sociolog'])->exists());
            Assert::assertNotNull(File::findOne($file->id));
            Assert::assertSame($text, $module->settings->getUncached('infoBoardText'));
        } finally {
            Assert::assertNotFalse($module->enable());
        }
        $I->amOnPage('/sociolog/info/index');
        $I->waitForElementVisible('.sociolog-info-board', 15);
        $I->see('Retained pause image');
        $I->waitForJS('var i=document.querySelector(".sociolog-info-board img");return !!i && i.complete && i.naturalWidth>0;', 15);
        $I->makeScreenshot('sociolog-reactivated-board-image');
        File::findOne($file->id)->delete();
    }
}
