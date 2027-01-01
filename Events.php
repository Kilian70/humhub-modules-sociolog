<?php

namespace humhub\modules\sociolog;

use Yii;
use humhub\modules\ui\menu\MenuLink;
use humhub\modules\sociolog\models\Entry;
use humhub\modules\sociolog\models\SettingsForm;
use humhub\modules\sociolog\notifications\EntryCreated;
use humhub\modules\sociolog\notifications\EntryUpdated;
use humhub\modules\user\models\User;
use humhub\modules\space\models\Membership;
use humhub\modules\dashboard\widgets\Sidebar;
use humhub\modules\sociolog\widgets\LatestEntries;
use humhub\modules\sociolog\services\SociologUserDeletionService;

/**
 * ============================================================
 * 🔹 Sociolog – Events
 * ------------------------------------------------------------
 * - Registriert Menüeintrag im TopMenu
 * - Fügt Dashboard-Widget hinzu
 * - Sendet Benachrichtigungen an definierte Gruppen
 * - Führt stündlichen Cron-Statuslauf aus
 * ============================================================
 */
class Events
{
    public static function onDigestBootstrap($event): void
    {
        \humhub\modules\sociolog\components\LogbookMailSummary::register();
    }
    /** Keep Sociolog ACLs independent of Core jobs which update visibility without save events. */
    public static function onSpaceVisibilityJobExecute($event): void
    {
        $job = $event->job;
        if (!$event->handled
            && $job instanceof \humhub\modules\space\modules\manage\jobs\ChangeContentVisibilityJob
            && $job->visibility === \humhub\modules\content\models\Content::VISIBILITY_PRIVATE) {
            \humhub\modules\sociolog\services\ReadAccess::protectBeforeSpacePrivacyJob($job->contentContainerId);
        }
    }

    public static function onContentBeforeSave($event): void
    {
        $content = $event->sender;
        if ($content->object_model !== Entry::class) {
            return;
        }
        $entry = Entry::findOne((int)$content->object_id);
        if ($entry) {
            $entry->populateRelation('content', $content);
            \humhub\modules\sociolog\services\ReadAccess::apply($entry);
        }
    }

    public static function onStreamAfterFilter($event): void
    {
        $stream = $event->sender;
        $entries = new \yii\db\Query();
        $entries->select(Entry::tableName() . '.id')->from(Entry::tableName());
        \humhub\modules\sociolog\services\ReadAccess::filterQuery($entries, Entry::tableName(), $stream->user);
        $stream->query()->andWhere(['or',
            ['!=', 'content.object_model', Entry::class],
            ['in', 'content.object_id', $entries],
        ]);
    }

    /**
     * Überträgt institutionelle Logbuchdaten vor einer vollständigen
     * Benutzerlöschung auf das konfigurierte Archivkonto.
     */
    public static function onUserDelete($event): void
    {
        if ($event->sender instanceof User) {
            SociologUserDeletionService::preserveEntriesForUser($event->sender);
        }
    }

    public static function onUserSoftDelete($event): void
    {
        SociologUserDeletionService::preserveEntriesForUser($event->user);
    }

    /** Validation finishes before native forms change accounts or Space ownership. */
    public static function onUserDeletionFormValidated($event): void
    {
        $form = $event->sender;
        if ($form->hasErrors() || !$form->user instanceof User) {
            return;
        }
        try {
            $transfer = $form instanceof \humhub\modules\admin\models\forms\UserDeleteForm
                && !$form->deleteSpaces;
            SociologUserDeletionService::assertDeletionAllowed($form->user, $transfer);
        } catch (\RuntimeException $error) {
            $attribute = $form instanceof \humhub\modules\admin\models\forms\UserDeleteForm
                ? (count($form->getOwningSpaces()) > 0 ? 'deleteSpaces' : 'deleteContributions')
                : 'currentPassword';
            $form->addError($attribute, $error->getMessage());
        }
    }

    /** Self-deletion and UserSource may first save a deleted/deactivated status. */
    public static function onUserBeforeUpdate($event): void
    {
        $user = $event->sender;
        if (SociologUserDeletionService::isProtectedArchive($user)
            && $user->isAttributeChanged('status')
            && (int)$user->status !== User::STATUS_ENABLED) {
            $user->addError('status', 'Sociolog: Bitte zuerst ein anderes aktives Archivkonto auswählen.');
            $event->isValid = false;
        }
    }

    public static function onUserDeletionJobPush($event): void
    {
        if (!$event->handled && self::isCoreUserDeletionJob($event->job)) {
            $user = User::findOne((int)$event->job->user_id);
            if ($user !== null) {
                SociologUserDeletionService::assertDeletionAllowed($user);
            }
        }
    }

    /** Also protects jobs that were queued before this module update. */
    public static function onUserDeletionJobExecute($event): void
    {
        if (!$event->handled && !$event->error && self::isCoreUserDeletionJob($event->job)) {
            $event->job = new \humhub\modules\sociolog\jobs\GuardedUserDeletion([
                'originalJob' => $event->job,
            ]);
        }
    }

    private static function isCoreUserDeletionJob($job): bool
    {
        // Do not replace unrelated or custom jobs with different semantics.
        return is_object($job) && in_array(get_class($job), [
            \humhub\modules\user\jobs\DeleteUser::class,
            \humhub\modules\user\jobs\SoftDeleteUser::class,
        ], true);
    }

    /** 🔹 Menüeintrag im TopMenu hinzufügen (HumHub 1.18+) */
    public static function onTopMenuInit($event)
    {
        if (!Yii::$app->hasModule('sociolog') || Yii::$app->user->isGuest) {
            return;
        }

        // getEntryById() ist in HumHub 1.18 und 1.19 verfügbar.
        if ($event->sender->getEntryById('topmenu-sociolog') !== null) {
            return;
        }

        $module = Yii::$app->getModule('sociolog');
        $title = $module?->settings->get('moduleTitle', 'Logbuch') ?? 'Logbuch';
        $sortOrder = (int)($module?->settings->get('mainMenuSortOrder', 350) ?? 350);

        $event->sender->addEntry(new MenuLink([
            'id' => 'topmenu-sociolog',
            'label' => $title,
            'url' => ['/sociolog/entry/index'],
            'icon' => 'fa-book',
            'sortOrder' => $sortOrder,
            'isActive' => Yii::$app->controller?->module?->id === 'sociolog',
        ]));

        Yii::info('Sociolog: TopMenu-Eintrag hinzugefügt', 'sociolog');
    }

    /** 🔹 Dashboard-Widget (nur global) */
    public static function onDashboardSidebarInit($event)
    {
        $controller = Yii::$app->controller;
        if (!$controller || $controller->module->id !== 'dashboard') {
            return;
        }

        // Doppelte Registrierung verhindern
        foreach ($event->sender->widgets ?? [] as $widget) {
            if (($widget['class'] ?? '') === LatestEntries::class) {
                return;
            }
        }

        $settings  = Yii::$app->getModule('sociolog', false)?->settings;
        $sortOrder = (int)($settings?->get('widgetSortOrder', 100) ?? 100);

        $event->sender->addWidget(LatestEntries::class, [], ['sortOrder' => $sortOrder]);
        Yii::info('Sociolog: Dashboard-Widget LatestEntries hinzugefügt', 'sociolog');
    }

    /** 🔹 Notifications bei neuen/geänderten Einträgen */
    private static array $processedEntries = [];

    public static function onAfterSave($event)
    {
        /** @var Entry $entry */
        $entry = $event->sender;

        if (!$entry || !$entry->id) {
            Yii::warning('Sociolog: Kein Entry oder ID fehlt', 'sociolog');
            return;
        }

        if ($entry->historicalImport) {
            return;
        }

        $entryKey = (int)$entry->id;
        if (isset(self::$processedEntries[$entryKey])) {
            // Pro Request höchstens eine Benachrichtigungsrunde je Eintrag –
            // auch wenn derselbe Datensatz über mehrere Modellinstanzen gespeichert wird.
            return;
        }
        self::$processedEntries[$entryKey] = true;

        $settings = Yii::$app->getModule('sociolog')->settings;
        if (!$settings->get('notificationsEnabled', true)) {
            Yii::info('Sociolog: Benachrichtigungen deaktiviert', 'sociolog');
            return;
        }

		// Ereignistyp bestimmen
		$notificationClass = match ($event->name) {
			Entry::EVENT_AFTER_INSERT => EntryCreated::class,
			Entry::EVENT_AFTER_UPDATE => EntryUpdated::class,
			default => null,
		};
		
		if (!$notificationClass) {
			return;
		}

        $actor = Yii::$app->user->identity ?? null;
        if (!$actor instanceof User) {
            Yii::warning(
                "Sociolog: Benachrichtigung für Entry #{$entry->id} ohne handelnden Benutzer übersprungen.",
                'sociolog'
            );
            return;
        }
		
        // ============================================================
        // 🎯 Empfänger entsprechend dem ausdrücklich gewählten Modus bestimmen
        // ============================================================
        $module   = Yii::$app->getModule('sociolog');
        $groupIds = array_filter(array_map(
            'intval',
            (array)($module->settings->getSerialized('notifyGroups') ?? [])
        ));
        $recipientMode = (string)$module->settings->get(
            'notificationRecipientMode',
            SettingsForm::NOTIFICATION_MODE_ALL
        );

        if ($recipientMode === SettingsForm::NOTIFICATION_MODE_NONE) {
            Yii::info('Sociolog: Benachrichtigungsempfänger deaktiviert.', 'sociolog');
            return;
        }

        $userQuery = User::find()
            ->alias('user')
            ->where(['user.status' => User::STATUS_ENABLED])
            ->andWhere(['<>', 'user.id', (int)$actor->id]);

        if ($recipientMode === SettingsForm::NOTIFICATION_MODE_GROUPS) {
            $userQuery
                ->joinWith('groupUsers')
                ->andWhere(['group_user.group_id' => $groupIds])
                ->distinct();
            $sourceDescription = $groupIds === []
                ? 'keinen ausgewählten Benachrichtigungsgruppen'
                : 'notifyGroups (' . implode(',', $groupIds) . ')';
        } elseif ($recipientMode === SettingsForm::NOTIFICATION_MODE_SPACE) {
            $spaceId = (int)$entry->getDecisionOrgan();
            if ($spaceId <= 0) {
                Yii::warning(
                    "Sociolog: Entry #{$entry->id} hat keinen zuständigen Space; keine Benachrichtigung versendet.",
                    'sociolog'
                );
                return;
            }

            $userQuery
                ->innerJoin(
                    ['notification_membership' => Membership::tableName()],
                    'notification_membership.user_id = user.id'
                )
                ->andWhere([
                    'notification_membership.space_id' => $spaceId,
                    'notification_membership.status' => Membership::STATUS_MEMBER,
                ])
                ->distinct();
            $sourceDescription = "dem zuständigen Space #{$spaceId}";
        } else {
            $sourceDescription = 'allen aktiven Benutzern';
        }

        $recipientCount = (int)(clone $userQuery)->count();
        Yii::info(
            "Sociolog: {$recipientCount} Empfänger aus {$sourceDescription}; handelnder Benutzer #{$actor->id} ausgeschlossen.",
            'sociolog'
        );

        // ============================================================
        // ✉️ Benachrichtigung an Empfänger senden
        // ============================================================
        $sent = 0;

		foreach ($userQuery->each(200) as $user) {

            if (!\humhub\modules\sociolog\services\ReadAccess::canRead($entry, $user)) {
                continue;
            }
			try {
		
				\humhub\modules\sociolog\notifications\NotificationCompatibility::send(
                    $notificationClass,
                    $entry,
                    $actor,
                    $user
                );
		
				$sent++;
		
			} catch (\Throwable $e) {
		
				Yii::error(
					"Sociolog: Notification an User {$user->id} fehlgeschlagen – " . $e->getMessage(),
					'sociolog'
				);
			}
		}
		
        Yii::info("Sociolog: $sent Benachrichtigungen für Entry #{$entry->id} versendet", 'sociolog');
    }
    
    public static function onCronRun()
{
    \humhub\modules\sociolog\services\SociologStatusService::run(true);
}
}
