<?php

namespace humhub\modules\sociolog\services;

use humhub\modules\content\components\ContentContainerPermissionManager;
use humhub\modules\sociolog\models\SpaceConfig;
use humhub\modules\sociolog\permissions\CreateEntry;
use humhub\modules\space\models\Membership;
use humhub\modules\user\models\GroupUser;
use humhub\modules\user\models\User;
use Yii;

/** Read-only configuration diagnostics, never an automatic permission change. */
class SetupCheckService
{
    public static function run(): array
    {
        $settings = Yii::$app->getModule('sociolog')->settings;
        $checks = [];
        $add = static function (string $key, string $title, string $status, string $detail, array $url) use (&$checks): void {
            $checks[] = compact('key', 'title', 'status', 'detail', 'url');
        };
        $archive = User::findOne((int)$settings->getUncached('archiveUserId', 0));
        $enabled = (bool)$settings->getUncached('preserveEntriesOnUserDelete', false);
        $validArchive = $enabled && $archive && (int)$archive->status === User::STATUS_ENABLED;
        $add('archive', Yii::t('SociologModule.base', 'Archivschutz'), $validArchive ? 'ok' : 'warning',
            $validArchive ? Yii::t('SociologModule.base', 'Der Schutz ist aktiv und das Archivkonto ist verfügbar.')
                : Yii::t('SociologModule.base', 'Archivschutz aktivieren und ein dauerhaftes, aktives Archivkonto auswählen.'),
            ['/sociolog/admin/index', '#' => 'sociolog-archive-settings']);

        $managers = self::activeSelection('managerUsers', 'managerGroups');
        $add('managers', Yii::t('SociologModule.base', 'Betrieb des Logbuches'), $managers ? 'ok' : 'warning',
            $managers ? Yii::t('SociologModule.base', 'Aktive zuständige Personen oder Gruppen sind ausgewählt.')
                : Yii::t('SociologModule.base', 'Noch keine aktiven Betriebsverantwortlichen ausgewählt. Die Systemadministration behält ihre Rechte.'),
            ['/sociolog/admin/index']);

        $configs = SpaceConfig::find()->with('space')->where(['enabled' => 1])->orderBy('space_id')->all();
        if (!$configs) {
            $add('spaces', Yii::t('SociologModule.base', 'Kreiszuständigkeiten'), 'warning',
                Yii::t('SociologModule.base', 'Noch kein Space für das Logbuch aktiviert.'), ['/sociolog/admin/spaces']);
        }
        foreach ($configs as $config) {
            $space = $config->space;
            $canWrite = false;
            if ($space) {
                $members = User::find()->where(['status' => User::STATUS_ENABLED])->andWhere(['in', 'id',
                    Membership::find()->select('user_id')->where(['space_id' => $space->id, 'status' => Membership::STATUS_MEMBER]),
                ]);
                if ($config->writer_mode === SpaceConfig::WRITER_MODE_SELECTED) {
                    $members->andWhere(['guid' => $config->getWriterUserGuids()]);
                }
                foreach ($members->each(100) as $user) {
                    if ($config->writer_mode === SpaceConfig::WRITER_MODE_SELECTED) {
                        $canWrite = $config->allowsSelectedWriter($user);
                    } else {
                        $permission = new ContentContainerPermissionManager(['subject' => $user, 'contentContainer' => $space]);
                        $canWrite = $permission->can(new CreateEntry());
                    }
                    if ($canWrite) {
                        break;
                    }
                }
            }
            $add('space-' . $config->space_id,
                Yii::t('SociologModule.base', 'Kreiszuständigkeit: {space}', ['space' => $space?->name ?? '#' . $config->space_id]),
                $canWrite ? 'ok' : 'warning',
                $canWrite ? Yii::t('SociologModule.base', 'Mindestens eine aktive zuständige Person mit Schreibrecht ist vorhanden.')
                    : Yii::t('SociologModule.base', 'Space und Zuständigkeiten prüfen: Keine aktive zuständige Person mit Schreibrecht gefunden.'),
                ['/sociolog/operations/space-permission', 'id' => $config->space_id]);
        }

        $mode = ReadAccess::mode();
        $readerStatus = 'ok';
        if ($mode === ReadAccess::ALL) {
            $readerStatus = 'info';
            $readerText = Yii::t('SociologModule.base', 'Alle aktiven angemeldeten Personen dürfen lesen. Diese breite Freigabe bewusst prüfen.');
        } elseif ($mode === ReadAccess::SPACE) {
            $readerText = Yii::t('SociologModule.base', 'Leserechte richten sich nach der Mitgliedschaft im ursprünglichen Space.');
        } elseif ($mode === ReadAccess::SELECTED && self::activeSelection('readerUsers', 'readerGroups')) {
            $readerText = Yii::t('SociologModule.base', 'Aktive Lesende sind ausgewählt. Administration und Autor:innen können zusätzliche Rechte haben.');
        } else {
            $readerStatus = 'warning';
            $readerText = Yii::t('SociologModule.base', 'Lesemodus und aktive ausgewählte Lesende prüfen. Administration und Autor:innen können zusätzliche Rechte haben.');
        }
        $add('readers', Yii::t('SociologModule.base', 'Leserechte'), $readerStatus, $readerText, ['/sociolog/admin/index']);

        $raw = (string)$settings->getUncached('lastAutomaticStatusRun', '');
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $raw);
        $validDate = $date && $date->format('Y-m-d H:i:s') === $raw;
        $fresh = $validDate && $date->getTimestamp() >= time() - 36 * 3600 && $date->getTimestamp() <= time() + 300;
        $healthy = $fresh && (bool)$settings->getUncached('lastAutomaticStatusRunSuccess', false);
        $add('cron', Yii::t('SociologModule.base', 'Tägliche Statusprüfung'), $healthy ? 'ok' : 'warning',
            $healthy ? Yii::t('SociologModule.base', 'Ein erfolgreicher automatischer Lauf innerhalb der letzten 36 Stunden ist nachgewiesen.')
                : Yii::t('SociologModule.base', 'Kein aktueller erfolgreicher automatischer Lauf nachgewiesen. HumHub-Cron prüfen; ein manueller Statuslauf genügt nicht als Nachweis.'),
            ['/sociolog/admin/index', '#' => 'sociolog-maintenance']);
        return $checks;
    }

    private static function activeSelection(string $usersKey, string $groupsKey): bool
    {
        $settings = Yii::$app->getModule('sociolog')->settings;
        $users = (array)($settings->getSerialized($usersKey) ?? []);
        $groups = array_values(array_filter(array_map('intval', (array)($settings->getSerialized($groupsKey) ?? []))));
        return User::find()->where(['status' => User::STATUS_ENABLED])->andWhere(['or', ['guid' => $users],
            ['in', 'id', GroupUser::find()->select('user_id')->where(['group_id' => $groups])],
        ])->exists();
    }
}
