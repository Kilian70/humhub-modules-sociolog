<?php

namespace humhub\modules\sociolog\models;

use Yii;
use yii\base\Model;
use humhub\modules\user\models\Group;
use humhub\modules\user\models\User;

class SettingsForm extends Model
{
    public const INFO_LAYOUT_CARDS = 'cards';
    public const INFO_LAYOUT_BOARD = 'board';

    public const NOTIFICATION_MODE_NONE = 'none';
    public const NOTIFICATION_MODE_GROUPS = 'groups';
    public const NOTIFICATION_MODE_SPACE = 'space';
    public const NOTIFICATION_MODE_ALL = 'all';

    /* ============================================================
     * Allgemeine Einstellungen
     * ============================================================ */

    public $moduleTitle;
    public $mainMenuSortOrder;
    public $latestEntriesLimit;
    public $widgetSortOrder;

    public $organs;
    public $organLinks;
    public $organColors;
    public $globalOrgans;

    public $defaultEffectiveDays;
    public $effectiveDateAddExtraDay;
    public $showObjectionDeadline;
	public $showReviewInCalendar;
	
	public $decisionWorkflowEnabled;

    /* ============================================================
     * Optionale Informationsseite
     * ============================================================ */

    public $infoPageEnabled;
    public $infoPageLayout = self::INFO_LAYOUT_CARDS;
    public $infoBoardText = '';
    public $infoPageTitle;
    public $infoIntroText;
    public $infoDocumentUrl;
    public $infoProcessText;
    public $infoPermissionsText;
    public $infoStatusText;
    public $infoObjectionText;
    public $infoReviewText;
    public $infoDocumentsText;
    public $infoGuidelineText;
    public $infoExamplesText;

    /* ============================================================
     * Optionale Formularvorgaben
     * ============================================================ */

    public $autoPublicationDate;
    public $fixedDecisionTypeId;
    public $hiddenDecisionTypeIds = [];
    public $showDecisionTypeHeader;
    public $reviewDateRequiredForNewEntries;
    public $limitedReviewMaintenanceEnabled;
    public $decisionDateLabel;
    public $topicOwnerLabel;
    public $topicOwnerPlaceholder;
    public $protocolsLabel;
    public $pendingStatusLabel;


    /* ============================================================
     * Rechte
     * ============================================================ */

    public $readerMode = \humhub\modules\sociolog\services\ReadAccess::ALL;
    public $readerUsers = [];
    public $readerGroups = [];

    public $writerUsers = [];
    public $deleterUsers = [];

    public $writerGroups = [];
    public $deleterGroups = [];
    public $managerUsers = [];
    public $managerGroups = [];

    public $notifyGroups = [];
    public $notificationRecipientMode;
    public $lockPublishedEntries;
    public $statusManagersOnly;
    public $extendedStatusesEnabled;
    public $preserveEntriesOnUserDelete;
    public $archiveUserId;


    /* ============================================================
     * Validation
     * ============================================================ */

	public function rules()
	{
		return [
            [['infoPageLayout'], 'required'],
            [['infoPageLayout'], 'in', 'range' => [self::INFO_LAYOUT_CARDS, self::INFO_LAYOUT_BOARD]],
            [['infoBoardText'], 'string', 'max' => 15000],
            [['readerMode'], 'in', 'range' => ['all', 'space', 'selected']],
            [['readerUsers', 'readerGroups'], 'validateReaders', 'skipOnEmpty' => false],
            [['readerMode'], 'validateReaderIntegrations'],

			[[
				'moduleTitle',
				'infoPageTitle',
				'infoDocumentUrl',
				'decisionDateLabel',
				'topicOwnerLabel',
				'topicOwnerPlaceholder',
				'protocolsLabel',
				'pendingStatusLabel'
			], 'trim'],
			[['moduleTitle'], 'required'],
			[['moduleTitle'], 'string', 'max' => 100],
			[['infoPageTitle'], 'string', 'max' => 150],
			[['infoDocumentUrl'], 'string', 'max' => 1000],
			[['infoDocumentUrl'], 'validateInfoDocumentUrl'],
			[['notificationRecipientMode'], 'in', 'range' => [
				self::NOTIFICATION_MODE_NONE,
				self::NOTIFICATION_MODE_GROUPS,
				self::NOTIFICATION_MODE_SPACE,
				self::NOTIFICATION_MODE_ALL,
			]],
			[['notifyGroups'], 'validateNotificationGroups'],
			[[
				'decisionDateLabel',
				'topicOwnerLabel',
				'protocolsLabel',
				'pendingStatusLabel'
			], 'required'],
			[[
				'decisionDateLabel',
				'topicOwnerLabel',
				'topicOwnerPlaceholder',
				'protocolsLabel',
				'pendingStatusLabel'
			], 'string', 'max' => 100],
			[[
				'infoIntroText',
				'infoProcessText',
				'infoPermissionsText',
				'infoStatusText',
				'infoObjectionText',
				'infoReviewText',
				'infoDocumentsText',
				'infoGuidelineText',
				'infoExamplesText'
			], 'string', 'max' => 5000],

			[
				[
					'organs',
					'organLinks',
					'organColors',
					'globalOrgans'
				],
				'string'
			],
	
			[
				[
					'latestEntriesLimit',
					'mainMenuSortOrder',
					'widgetSortOrder',
					'defaultEffectiveDays',
					'fixedDecisionTypeId',
					'archiveUserId'
				],
				'integer'
			],

			[['latestEntriesLimit'], 'integer', 'min' => 1, 'max' => 50],
			[['mainMenuSortOrder'], 'integer', 'min' => 0, 'max' => 1000],
			[['widgetSortOrder'], 'integer', 'min' => 0],
			[['defaultEffectiveDays'], 'integer', 'min' => 0],
			[['fixedDecisionTypeId'], 'integer', 'min' => 0],
			[['archiveUserId'], 'integer', 'min' => 0],
			[['fixedDecisionTypeId'], 'validateFixedDecisionType'],
			[['archiveUserId'], 'validateArchiveUser'],
	
			[
				[
					'writerUsers',
					'deleterUsers',
					'writerGroups',
					'deleterGroups',
					'managerUsers',
					'managerGroups',
					'notifyGroups',
					'hiddenDecisionTypeIds'
				],
				'safe'
			],
	
			[
				[
					'showReviewInCalendar',
					'decisionWorkflowEnabled',
					'infoPageEnabled',
					'autoPublicationDate',
					'showDecisionTypeHeader',
					'reviewDateRequiredForNewEntries',
					'limitedReviewMaintenanceEnabled',
					'lockPublishedEntries',
					'statusManagersOnly',
					'extendedStatusesEnabled',
					'effectiveDateAddExtraDay',
                    'showObjectionDeadline',
					'preserveEntriesOnUserDelete'
				],
				'boolean'
			],
	
		];
	}

    public function validateNotificationGroups(string $attribute): void
    {
        if ($this->notificationRecipientMode === self::NOTIFICATION_MODE_GROUPS
            && array_values(array_filter((array)$this->$attribute)) === []) {
            $this->addError(
                $attribute,
                Yii::t('SociologModule.base', 'Bitte mindestens eine Benachrichtigungsgruppe auswählen.')
            );
        }
    }

    public function validateArchiveUser(string $attribute): void
    {
        if (!(bool)$this->preserveEntriesOnUserDelete) {
            return;
        }

        $user = User::findOne((int)$this->$attribute);
        if (!$user || (int)$user->status !== User::STATUS_ENABLED) {
            $this->addError(
                $attribute,
                Yii::t('SociologModule.base', 'Bitte ein aktives, dauerhaftes Archivkonto auswählen.')
            );
        }
    }

    public function validateInfoDocumentUrl(string $attribute): void
    {
        $value = trim((string)$this->$attribute);

        if ($value === '') {
            return;
        }

        $isInternal = str_starts_with($value, '/') && !str_starts_with($value, '//');
        $scheme = strtolower((string)parse_url($value, PHP_URL_SCHEME));
        $isExternal = in_array($scheme, ['http', 'https'], true)
            && filter_var($value, FILTER_VALIDATE_URL) !== false;

        if (!$isInternal && !$isExternal) {
            $this->addError(
                $attribute,
                Yii::t(
                    'SociologModule.base',
                    'Bitte eine interne URL oder eine vollständige HTTP-/HTTPS-Adresse eingeben.'
                )
            );
        }
    }

    public function validateFixedDecisionType(string $attribute): void
    {
        $id = (int)$this->$attribute;

        if ($id > 0 && !DecisionType::find()->where(['id' => $id])->exists()) {
            $this->addError(
                $attribute,
                Yii::t('SociologModule.base', 'Der ausgewählte Entscheid-Typ existiert nicht mehr.')
            );
        }
    }

    /* ============================================================
     * Labels
     * ============================================================ */

    public function attributeLabels()
    {
        return [

            'moduleTitle' =>
                Yii::t('SociologModule.base', 'Modulname'),

            'latestEntriesLimit' =>
                Yii::t('SociologModule.base', 'Einträge im Dashboard'),

            'mainMenuSortOrder' =>
                Yii::t('SociologModule.base', 'Position im Hauptmenü'),

            'widgetSortOrder' =>
                Yii::t('SociologModule.base', 'Widget-Position'),

            'organs' =>
                Yii::t('SociologModule.base', 'Organe'),

            'organLinks' =>
                Yii::t('SociologModule.base', 'Organ-Links'),

            'organColors' =>
                Yii::t('SociologModule.base', 'Organfarben'),

            'globalOrgans' =>
                Yii::t('SociologModule.base', 'Globale Organe'),

            'defaultEffectiveDays' =>
                Yii::t('SociologModule.base', 'Inkrafttreten nach (Tagen)'),

            'effectiveDateAddExtraDay' =>
                Yii::t('SociologModule.base', 'Inkrafttreten erst am Folgetag der vollständigen Frist'),

            'showObjectionDeadline' =>
                Yii::t('SociologModule.base', 'Einwandsfrist anzeigen'),

            'showReviewInCalendar' =>
                Yii::t('SociologModule.base', 'Überprüfungsdaten im Kalender anzeigen'),

            'readerMode' => Yii::t('SociologModule.base', 'Wer darf Einträge lesen?'),
            'readerUsers' => Yii::t('SociologModule.base', 'Benutzer mit Leserecht'),
            'readerGroups' => Yii::t('SociologModule.base', 'Gruppen mit Leserecht'),

            'writerUsers' =>
                Yii::t('SociologModule.base', 'Benutzer mit Schreibrecht'),

            'deleterUsers' =>
                Yii::t('SociologModule.base', 'Benutzer mit Löschrecht'),

            'writerGroups' =>
                Yii::t('SociologModule.base', 'Gruppen mit Schreibrecht'),

            'deleterGroups' =>
                Yii::t('SociologModule.base', 'Gruppen mit Löschrecht'),

            'notifyGroups' =>
                Yii::t('SociologModule.base', 'Benachrichtigungsgruppen'),

            'notificationRecipientMode' =>
                Yii::t('SociologModule.base', 'Empfänger der Benachrichtigungen'),

            'managerUsers' =>
                Yii::t('SociologModule.base', 'Betrieb des Logbuches'),

            'managerGroups' =>
                Yii::t('SociologModule.base', 'Gruppen für den Betrieb des Logbuches'),

            'lockPublishedEntries' =>
                Yii::t('SociologModule.base', 'Veröffentlichte Einträge für Erfasser:innen sperren'),

            'statusManagersOnly' =>
                Yii::t('SociologModule.base', 'Manuelle Statusänderung nur für den Betrieb des Logbuches'),

            'extendedStatusesEnabled' =>
                Yii::t('SociologModule.base', 'Zusätzliche Status „Schwerwiegender Einwand“ und „Ersetzt“ aktivieren'),

            'infoPageEnabled' =>
                Yii::t('SociologModule.base', 'Informationsseite aktivieren'),

            'infoPageLayout' => Yii::t('SociologModule.base', 'Darstellung der Informationsseite'),
            'infoBoardText' => Yii::t('SociologModule.base', 'Inhalt der Infotafel'),

            'infoPageTitle' =>
                Yii::t('SociologModule.base', 'Titel der Informationsseite'),

            'infoIntroText' =>
                Yii::t('SociologModule.base', 'Einleitung'),

            'infoDocumentUrl' =>
                Yii::t('SociologModule.base', 'Link zum Einleitungsdokument'),

            'infoProcessText' =>
                Yii::t('SociologModule.base', 'So entsteht ein Eintrag'),

            'infoPermissionsText' =>
                Yii::t('SociologModule.base', 'Berechtigungen'),

            'infoStatusText' =>
                Yii::t('SociologModule.base', 'Status und Fristen'),

            'infoObjectionText' =>
                Yii::t('SociologModule.base', 'Einsprache und Einwand'),

            'infoReviewText' =>
                Yii::t('SociologModule.base', 'Überprüfung'),

            'infoDocumentsText' =>
                Yii::t('SociologModule.base', 'Protokolle und Dokumente'),

            'infoGuidelineText' =>
                Yii::t('SociologModule.base', 'Was ist ein Grundsatzentscheid?'),

            'infoExamplesText' =>
                Yii::t('SociologModule.base', 'Beispiele'),

            'autoPublicationDate' =>
                Yii::t('SociologModule.base', 'Veröffentlichungsdatum bei neuen Einträgen automatisch setzen'),

            'fixedDecisionTypeId' =>
                Yii::t('SociologModule.base', 'Feste Entscheidungsart für neue Einträge'),

            'hiddenDecisionTypeIds' =>
                Yii::t('SociologModule.base', 'Ausgeblendete Entscheidungstypen'),

            'showDecisionTypeHeader' =>
                Yii::t('SociologModule.base', 'Entscheidungstyp in Karten, Dashboard und Detailansicht anzeigen'),

            'reviewDateRequiredForNewEntries' =>
                Yii::t('SociologModule.base', 'Überprüfungsdatum bei neuen Einträgen verlangen'),

            'limitedReviewMaintenanceEnabled' =>
                Yii::t('SociologModule.base', 'Eingeschränkte Pflege nach einer Überprüfung erlauben'),

            'decisionDateLabel' =>
                Yii::t('SociologModule.base', 'Bezeichnung des Entscheidungsdatums'),

            'topicOwnerLabel' =>
                Yii::t('SociologModule.base', 'Bezeichnung der Ausführungsverantwortung'),

            'topicOwnerPlaceholder' =>
                Yii::t('SociologModule.base', 'Platzhalter der Ausführungsverantwortung'),

            'protocolsLabel' =>
                Yii::t('SociologModule.base', 'Bezeichnung für Protokolle und Dokumente'),

            'pendingStatusLabel' =>
                Yii::t('SociologModule.base', 'Bezeichnung des ersten Status'),

            'preserveEntriesOnUserDelete' =>
                Yii::t('SociologModule.base', 'Logbucheinträge bei vollständiger Benutzerlöschung erhalten'),

            'archiveUserId' =>
                Yii::t('SociologModule.base', 'Archiv-Benutzerkonto'),

        ];
    }


    /* ============================================================
     * Load Settings
     * FINAL — GroupPicker benötigt IDs, nicht Namen
     * ============================================================ */

		public function loadSettings()
	{
	
		$settings = Yii::$app->getModule('sociolog')->settings;
	
	
        $this->readerMode = $settings->get('readerMode', 'all');
        $this->readerUsers = (array)$settings->getSerialized('readerUsers');
        $this->readerGroups = (array)$settings->getSerialized('readerGroups');

		/* normale Werte */
	
		$this->moduleTitle =
			$settings->get('moduleTitle', 'Logbuch');
	
		$this->latestEntriesLimit =
			$settings->get('latestEntriesLimit', 5);

        $this->mainMenuSortOrder =
            (int)$settings->get('mainMenuSortOrder', 350);
	
		$this->widgetSortOrder =
			$settings->get('widgetSortOrder', 100);
	
		$this->organs =
			$settings->get('organs', '');
	
		$this->organLinks =
			$settings->get('organLinks', '');
	
		$this->organColors =
			$settings->get('organColors', '');
	
		$this->globalOrgans =
			$settings->get('globalOrgans', '');
	
		$this->defaultEffectiveDays =
			$settings->get('defaultEffectiveDays', 10);

        $this->showObjectionDeadline =
            (bool)$settings->get('showObjectionDeadline', false);

        $this->effectiveDateAddExtraDay =
            (bool)$settings->get('effectiveDateAddExtraDay', true);
	
		$this->showReviewInCalendar =
			$settings->get('showReviewInCalendar', false);
	
		$this->decisionWorkflowEnabled =
			$settings->get('decisionWorkflowEnabled', true);

        $this->infoPageEnabled =
            (bool)$settings->get('infoPageEnabled', false);

        $layout = $settings->get('infoPageLayout', self::INFO_LAYOUT_CARDS);
        $this->infoPageLayout = $layout === self::INFO_LAYOUT_BOARD ? self::INFO_LAYOUT_BOARD : self::INFO_LAYOUT_CARDS;
        $this->infoBoardText = (string)$settings->get('infoBoardText', '');

        $this->infoPageTitle =
            $settings->get('infoPageTitle', Yii::t('SociologModule.base', 'So funktioniert das Logbuch'));

        $this->infoIntroText =
            $settings->get('infoIntroText', '');

        $this->infoDocumentUrl =
            $settings->get('infoDocumentUrl', '');

        $this->infoProcessText =
            $settings->get('infoProcessText', '');

        $this->infoPermissionsText =
            $settings->get('infoPermissionsText', '');

        $this->infoStatusText =
            $settings->get('infoStatusText', '');

        $this->infoObjectionText =
            $settings->get('infoObjectionText', '');

        $this->infoReviewText =
            $settings->get('infoReviewText', '');

        $this->infoDocumentsText =
            $settings->get('infoDocumentsText', '');

        $this->infoGuidelineText =
            $settings->get('infoGuidelineText', '');

        $this->infoExamplesText =
            $settings->get('infoExamplesText', '');

        $this->autoPublicationDate =
            (bool)$settings->get('autoPublicationDate', false);

        $this->fixedDecisionTypeId =
            (int)$settings->get('fixedDecisionTypeId', 0);

        $this->hiddenDecisionTypeIds =
            $settings->getSerialized('hiddenDecisionTypeIds') ?? [];

        $this->showDecisionTypeHeader =
            (bool)$settings->get('showDecisionTypeHeader', true);

        $this->reviewDateRequiredForNewEntries =
            (bool)$settings->get('reviewDateRequiredForNewEntries', false);

        $this->limitedReviewMaintenanceEnabled =
            (bool)$settings->get('limitedReviewMaintenanceEnabled', false);

        $this->decisionDateLabel =
            $settings->get('decisionDateLabel', 'Beschlussdatum');

        $this->topicOwnerLabel =
            $settings->get('topicOwnerLabel', 'Themenhüter:in');

        $this->topicOwnerPlaceholder =
            $settings->get('topicOwnerPlaceholder', '');

        $this->protocolsLabel =
            $settings->get('protocolsLabel', 'Protokolle');

        $this->pendingStatusLabel =
            $settings->get('pendingStatusLabel', 'Nicht in Kraft');
	
	
	
		/* Benutzer */
	
		$this->writerUsers =
			$settings->getSerialized('writerUsers') ?? [];
	
		$this->deleterUsers =
			$settings->getSerialized('deleterUsers') ?? [];
	
	
	
		/* Gruppen — DIREKT ALS IDs LADEN (FINAL FIX) */
	
		$this->writerGroups =
			$settings->getSerialized('writerGroups') ?? [];
	
		$this->deleterGroups =
			$settings->getSerialized('deleterGroups') ?? [];

        $this->managerUsers =
            $settings->getSerialized('managerUsers') ?? [];

        $this->managerGroups =
            $settings->getSerialized('managerGroups') ?? [];

        $this->lockPublishedEntries =
            (bool)$settings->get('lockPublishedEntries', false);

        $this->statusManagersOnly =
            (bool)$settings->get('statusManagersOnly', false);

        $this->extendedStatusesEnabled =
            (bool)$settings->get('extendedStatusesEnabled', false);

        $this->preserveEntriesOnUserDelete =
            (bool)$settings->get('preserveEntriesOnUserDelete', false);

        $this->archiveUserId =
            (int)$settings->get('archiveUserId', 0);
	
	
	
		/* Notify Groups */
	
		$this->notifyGroups =
			$settings->getSerialized('notifyGroups') ?? [];

        $this->notificationRecipientMode = (string)$settings->get(
            'notificationRecipientMode',
            self::NOTIFICATION_MODE_ALL
        );
	
	}


    /* ============================================================
     * Save Settings
     * FINAL — GroupPicker liefert IDs direkt
     * ============================================================ */


    public function validateReaders(string $attribute): void
    {
        $values = $this->$attribute;
        if ($values === '' || $values === null) {
            $this->$attribute = [];
            return;
        }
        if (!is_array($values)) {
            $this->addError($attribute, 'Bitte Benutzer oder Gruppen aus der Auswahl verwenden.');
            return;
        }
        $normalized = [];
        foreach ($values as $value) {
            if ($attribute === 'readerUsers') {
                $valid = is_string($value) && User::find()->where(['guid' => $value, 'status' => User::STATUS_ENABLED])->exists();
            } else {
                $valid = (is_int($value) || (is_string($value) && ctype_digit($value))) && Group::findOne((int)$value) !== null;
                $value = $valid ? (int)$value : $value;
            }
            if (!$valid) {
                $this->addError($attribute, 'Die Auswahl enthält einen ungültigen oder deaktivierten Benutzer bzw. eine ungültige Gruppe.');
                return;
            }
            $normalized[] = $value;
        }
        $this->$attribute = array_values(array_unique($normalized));
    }

    public function validateReaderIntegrations(string $attribute): void
    {
        if ($this->readerMode === 'all') {
            return;
        }
        if ($this->showReviewInCalendar) {
            $this->addError($attribute, 'Bitte die automatische Anzeige von Überprüfungsterminen im Space-Kalender ausschalten, bevor das Leserecht eingeschränkt wird.');
        }
        $calendar = '\humhub\modules\calendar\models\CalendarEntry';
        if (class_exists($calendar) && Yii::$app->db->schema->getTableSchema($calendar::tableName()) !== null
            && $calendar::find()->where(['like', 'uid', 'sociolog-entry-%', false])->exists()) {
            $this->addError($attribute, 'Bitte vorhandene automatisch erzeugte Logbuch-Kalendererinnerungen zuerst entfernen. Sie enthalten Eintragstitel und haben eigene Space-Leserechte.');
        }
    }

	public function save()
	{
		if (!$this->validate()) {
			return false;
		}

		$settings = Yii::$app->getModule('sociolog')->settings;
	
	
	
        $transaction = Yii::$app->db->beginTransaction();
        try {
        $settings->set('readerMode', $this->readerMode);
        $settings->setSerialized('readerUsers', array_values($this->readerUsers));
        $settings->setSerialized('readerGroups', array_values($this->readerGroups));

		/* normale Werte */
	
		$settings->set('moduleTitle', $this->moduleTitle);
	
		$settings->set('latestEntriesLimit', $this->latestEntriesLimit);

        $settings->set('mainMenuSortOrder', (int)$this->mainMenuSortOrder);
	
		$settings->set('widgetSortOrder', $this->widgetSortOrder);
	
		$settings->set('organs', $this->organs);
	
		$settings->set('organLinks', $this->organLinks);
	
		$settings->set('organColors', $this->organColors);
	
		$settings->set('globalOrgans', $this->globalOrgans);
	
		$settings->set('defaultEffectiveDays', $this->defaultEffectiveDays);
        $settings->set('effectiveDateAddExtraDay', (bool)$this->effectiveDateAddExtraDay);
        $settings->set('showObjectionDeadline', (bool)$this->showObjectionDeadline);
	
		$settings->set('showReviewInCalendar', $this->showReviewInCalendar);
	
		$settings->set('decisionWorkflowEnabled', $this->decisionWorkflowEnabled);

        $settings->set('infoPageEnabled', (bool)$this->infoPageEnabled);
        $settings->set('infoPageLayout', $this->infoPageLayout);
        $settings->set('infoBoardText', trim((string)$this->infoBoardText));
        // Keep native uploads assigned to a persistent, permission-aware setting record.
        // Both modes retain their text and attached files when changing the layout.
        $board = InfoBoard::current();
        if ($board !== null) {
            $processedBoard = \humhub\modules\content\widgets\richtext\RichText::postProcess(
                trim((string)$this->infoBoardText), $board, 'value'
            );
            $this->infoBoardText = (string)$processedBoard['text'];
            $board->attachReferencedUploads($this->infoBoardText);
            $settings->set('infoBoardText', $this->infoBoardText);
        }
        $settings->set('infoPageTitle', trim((string)$this->infoPageTitle));
        $settings->set('infoIntroText', trim((string)$this->infoIntroText));
        $settings->set('infoDocumentUrl', trim((string)$this->infoDocumentUrl));
        $settings->set('infoProcessText', trim((string)$this->infoProcessText));
        $settings->set('infoPermissionsText', trim((string)$this->infoPermissionsText));
        $settings->set('infoStatusText', trim((string)$this->infoStatusText));
        $settings->set('infoObjectionText', trim((string)$this->infoObjectionText));
        $settings->set('infoReviewText', trim((string)$this->infoReviewText));
        $settings->set('infoDocumentsText', trim((string)$this->infoDocumentsText));
        $settings->set('infoGuidelineText', trim((string)$this->infoGuidelineText));
        $settings->set('infoExamplesText', trim((string)$this->infoExamplesText));
        $settings->set('autoPublicationDate', (bool)$this->autoPublicationDate);
        $hiddenDecisionTypeIds = array_values(array_unique(array_filter(array_map(
            'intval',
            (array)$this->hiddenDecisionTypeIds
        ))));
        $fixedDecisionTypeId = (int)$this->fixedDecisionTypeId;
        if (in_array($fixedDecisionTypeId, $hiddenDecisionTypeIds, true)) {
            $fixedDecisionTypeId = 0;
        }
        $settings->set('fixedDecisionTypeId', $fixedDecisionTypeId);
        $settings->setSerialized(
            'hiddenDecisionTypeIds',
            $hiddenDecisionTypeIds
        );
        $settings->set('showDecisionTypeHeader', (bool)$this->showDecisionTypeHeader);
        $settings->set(
            'reviewDateRequiredForNewEntries',
            (bool)$this->reviewDateRequiredForNewEntries
        );
        $settings->set(
            'limitedReviewMaintenanceEnabled',
            (bool)$this->limitedReviewMaintenanceEnabled
        );
        $settings->set('decisionDateLabel', trim((string)$this->decisionDateLabel));
        $settings->set('topicOwnerLabel', trim((string)$this->topicOwnerLabel));
        $settings->set('topicOwnerPlaceholder', trim((string)$this->topicOwnerPlaceholder));
        $settings->set('protocolsLabel', trim((string)$this->protocolsLabel));
        $settings->set('pendingStatusLabel', trim((string)$this->pendingStatusLabel));
	
	
	
		/* Benutzer */
	
		$settings->setSerialized(
			'writerUsers',
			array_values(array_filter((array)$this->writerUsers))
		);
	
		$settings->setSerialized(
			'deleterUsers',
			array_values(array_filter((array)$this->deleterUsers))
		);
	
	
	
		/* Gruppen — DIREKT IDs SPEICHERN (FINAL FIX) */
	
		$settings->setSerialized(
			'writerGroups',
			array_values(array_filter((array)$this->writerGroups))
		);
	
		$settings->setSerialized(
			'deleterGroups',
			array_values(array_filter((array)$this->deleterGroups))
		);

        $settings->setSerialized(
            'managerUsers',
            array_values(array_filter((array)$this->managerUsers))
        );

        $settings->setSerialized(
            'managerGroups',
            array_values(array_filter((array)$this->managerGroups))
        );

        $settings->set('lockPublishedEntries', (bool)$this->lockPublishedEntries);
        $settings->set('statusManagersOnly', (bool)$this->statusManagersOnly);
        $settings->set('extendedStatusesEnabled', (bool)$this->extendedStatusesEnabled);
        $settings->set(
            'preserveEntriesOnUserDelete',
            (bool)$this->preserveEntriesOnUserDelete
        );
        $settings->set('archiveUserId', (int)$this->archiveUserId);
	
	
	
		/* Notify Groups */
	
		$settings->setSerialized(
			'notifyGroups',
			array_values(array_filter((array)$this->notifyGroups))
		);

        $settings->set(
            'notificationRecipientMode',
            (string)$this->notificationRecipientMode
        );
	
	
        if ($settings->getUncached('readerMode') !== $this->readerMode
            || $settings->getUncached('readerUsers') !== \yii\helpers\Json::encode(array_values($this->readerUsers))
            || $settings->getUncached('readerGroups') !== \yii\helpers\Json::encode(array_values($this->readerGroups))) {
            throw new \RuntimeException('Read policy could not be persisted.');
        }
        \humhub\modules\sociolog\services\ReadAccess::synchronize();
        $transaction->commit();
        $settings->reload();
        } catch (\Throwable $error) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            $settings->reload();
            Yii::error('Sociolog read settings could not be saved: ' . $error->getMessage(), 'sociolog');
            $this->addError('readerMode', Yii::t('SociologModule.base', 'Die Leseberechtigung konnte nicht vollständig gespeichert werden. Die bisherigen Einstellungen gelten weiterhin.'));
            return false;
        }
		return true;
	
	}

}
