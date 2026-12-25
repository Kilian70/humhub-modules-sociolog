<?php

namespace humhub\modules\sociolog\tests\codeception\unit;

use humhub\models\Setting;
use humhub\modules\sociolog\Events;
use humhub\modules\sociolog\models\SpaceConfig;
use humhub\modules\sociolog\services\ReadAccess;
use humhub\modules\sociolog\services\SetupCheckService;
use humhub\modules\sociolog\services\SociologStatusService;
use humhub\modules\space\models\Membership;
use humhub\modules\space\models\Space;
use humhub\modules\user\models\User;
use sociolog\SociologTestCase;
use Yii;

class SetupCheckTest extends SociologTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->becomeUser('Admin');
        $this->disableNotifications();
        $s = Yii::$app->getModule('sociolog')->settings;
        $s->set('showReviewInCalendar', false);
        $s->set('preserveEntriesOnUserDelete', false);
        $s->set('archiveUserId', 0);
        $s->set('readerMode', ReadAccess::SELECTED);
        foreach (['readerUsers', 'readerGroups', 'managerUsers', 'managerGroups'] as $key) {
            $s->setSerialized($key, []);
        }
        foreach (['lastAutomaticStatusRun', 'lastAutomaticStatusAttempt', 'lastAutomaticStatusRunSuccess'] as $key) {
            $s->delete($key);
        }
        SpaceConfig::updateAll(['enabled' => 0]);
    }

    private function checks(): array
    {
        return array_column(SetupCheckService::run(), null, 'key');
    }

    public function testMissingConfigurationIsReportedWithoutWritingAnything(): void
    {
        $before = Setting::find()->orderBy('id')->asArray()->all();
        $checks = $this->checks();
        foreach (['archive', 'managers', 'spaces', 'readers', 'cron'] as $key) {
            $this->assertSame('warning', $checks[$key]['status']);
        }
        $this->assertSame($before, Setting::find()->orderBy('id')->asArray()->all());
    }

    public function testArchiveAndSelectedPeopleMustBeActive(): void
    {
        $s = Yii::$app->getModule('sociolog')->settings;
        $s->set('preserveEntriesOnUserDelete', true);
        $s->set('archiveUserId', 5);
        $s->setSerialized('managerUsers', [User::findOne(5)->guid]);
        $s->setSerialized('readerUsers', [User::findOne(5)->guid]);
        foreach (['archive', 'managers', 'readers'] as $key) {
            $this->assertSame('warning', $this->checks()[$key]['status']);
        }
        $s->set('archiveUserId', 1);
        $s->setSerialized('managerUsers', [User::findOne(2)->guid]);
        $s->setSerialized('readerUsers', [User::findOne(2)->guid]);
        foreach (['archive', 'managers', 'readers'] as $key) {
            $this->assertSame('ok', $this->checks()[$key]['status']);
        }
        $s->set('preserveEntriesOnUserDelete', false);
    }

    public function testSelectedCircleWriterNeedsCurrentMembership(): void
    {
        $space = Space::findOne(4);
        $user = User::findOne(2);
        $space->addMember($user->id);
        $config = SpaceConfig::findOne(['space_id' => $space->id]) ?? new SpaceConfig(['space_id' => $space->id]);
        $config->enabled = 1;
        $config->writer_mode = SpaceConfig::WRITER_MODE_SELECTED;
        $config->setWriterUserGuids([$user->guid]);
        $this->assertTrue($config->save(false));
        $this->assertSame('ok', $this->checks()['space-4']['status']);
        Membership::deleteAll(['space_id' => $space->id, 'user_id' => $user->id]);
        $this->assertSame('warning', $this->checks()['space-4']['status']);
    }

    public function testManualStatusRunDoesNotProveAutomaticCronHealth(): void
    {
        SociologStatusService::run();
        $this->assertSame('warning', $this->checks()['cron']['status']);
        Events::onCronRun();
        $this->assertSame('ok', $this->checks()['cron']['status']);
        $s = Yii::$app->getModule('sociolog')->settings;
        $s->set('lastAutomaticStatusRun', '2000-01-01 00:00:00');
        $this->assertSame('warning', $this->checks()['cron']['status']);
        $s->set('lastAutomaticStatusRun', date('Y-m-d H:i:s', time() + 86400));
        $this->assertSame('warning', $this->checks()['cron']['status']);
        $s->set('lastAutomaticStatusRun', date('Y-m-d H:i:s'));
        $s->set('lastAutomaticStatusRunSuccess', false);
        $this->assertSame('warning', $this->checks()['cron']['status']);
    }

    public function testBroadReaderModeIsAnExplicitNoticeNotASecurityCertificate(): void
    {
        Yii::$app->getModule('sociolog')->settings->set('readerMode', ReadAccess::ALL);
        $this->assertSame('info', $this->checks()['readers']['status']);
    }
}
