<?php

namespace humhub\modules\sociolog\services;

use humhub\models\Setting;
use humhub\modules\content\models\Content;
use humhub\modules\content\models\ContentContainer;
use humhub\modules\content\models\ContentContainerSetting;
use humhub\modules\content\models\ContentContainerPermission;
use humhub\modules\file\models\File;
use humhub\modules\sociolog\models\Entry;
use humhub\modules\sociolog\models\InfoBoard;
use humhub\modules\sociolog\models\ReadScope;
use humhub\modules\user\models\GroupPermission;
use Yii;
use yii\db\Query;

/** Explicit irreversible uninstall. Never called by Module::disable(). */
class LogbookPurgeService
{
    // Dependency order; never use wildcard table names or disable foreign keys.
    public const TABLES = [
        'sociolog_entry_review', 'sociolog_protocol', 'sociolog_entry_flow',
        'sociolog_space_config', 'sociolog_entry', 'sociolog_organ',
        'sociolog_decision_type', 'sociolog_read_scope', 'sociolog_upgrade_archive',
    ];

    public static function inventory(): array
    {
        $counts = [];
        foreach (self::TABLES as $table) {
            $counts[$table] = self::hasTable($table) ? (int)(new Query())->from($table)->count() : 0;
        }
        $board = InfoBoard::current();
        $counts['boardFiles'] = $board ? (int)File::find()->where([
            'object_model' => InfoBoard::getObjectModel(), 'object_id' => $board->id,
        ])->count() : 0;
        return $counts;
    }

    /** Reject inconsistent ownership before changing any data or module state. */
    public static function assertSafe(): void
    {
        SociologMigrationService::assertSupportedDatabase();
        if (!self::hasTable('sociolog_entry') || !self::hasTable('sociolog_read_scope')) {
            throw new \DomainException(Yii::t('SociologModule.base', 'Das Logbuchschema ist unvollständig. Zuerst den Datenbestand prüfen.'));
        }
        if (Content::find()->where(['object_model' => Entry::getObjectModel()])
            ->andWhere(['not in', 'object_id', Entry::find()->select('id')])->exists()) {
            throw new \DomainException(Yii::t('SociologModule.base', 'Verwaiste Logbuch-Verknüpfungen gefunden. Zuerst die HumHub-Integritätsprüfung durchführen.'));
        }
        foreach (ReadScope::find()->each(100) as $scope) {
            $container = $scope->contentcontainer_id ? ContentContainer::findOne($scope->contentcontainer_id) : null;
            if (!$container) {
                continue;
            }
            $owned = $container->class === ReadScope::class && (int)$container->pk === (int)$scope->id
                && $container->guid === $scope->guid
                && (int)ReadScope::find()->where(['contentcontainer_id' => $container->id])->count() === 1;
            $foreign = Content::find()->where(['contentcontainer_id' => $container->id])
                ->andWhere(['or', ['<>', 'object_model', Entry::getObjectModel()], ['object_model' => null]])->exists();
            if (!$owned || $foreign) {
                throw new \DomainException(Yii::t('SociologModule.base', 'Ein Logbuch-Lesecontainer wird von anderen Daten verwendet. Die Löschung wurde vor Änderungen abgebrochen.'));
            }
        }
        foreach (Yii::$app->db->schema->getTableSchemas() as $schema) {
            if (in_array($schema->name, self::TABLES, true)) {
                continue;
            }
            foreach ($schema->foreignKeys as $key) {
                if (in_array($key[0], self::TABLES, true)) {
                    throw new \DomainException(Yii::t('SociologModule.base', 'Andere Datenbanktabellen verweisen auf das Logbuch. Die Löschung wurde vor Änderungen abgebrochen.'));
                }
            }
        }
    }

    public static function run(): void
    {
        $db = Yii::$app->db;
        if ($db->driverName !== 'mysql') {
            throw new \DomainException(Yii::t('SociologModule.base', 'Die vollständige Datenlöschung benötigt MySQL oder MariaDB.'));
        }
        $lock = 'sociolog-purge-' . substr(hash('sha256', $db->dsn), 0, 32);
        if ((int)$db->createCommand('SELECT GET_LOCK(:name, 0)', [':name' => $lock])->queryScalar() !== 1) {
            throw new \DomainException(Yii::t('SociologModule.base', 'Eine Logbuch-Löschung läuft bereits. Bitte später erneut prüfen.'));
        }
        $paused = false;
        try {
            self::assertSafe();
            $module = Yii::$app->getModule('sociolog');
            if (!$module) {
                throw new \DomainException(Yii::t('SociologModule.base', 'Das Logbuch muss für die bestätigte Löschung aktiviert sein.'));
            }
            // Prevent new logbook requests; keep this instance for native cleanup.
            $module->disable();
            $paused = true;
            // Native deletion callbacks still need their module context in this
            // request. The persistent enabled record is already gone, so new
            // requests cannot start logbook actions while cleanup is running.
            Yii::$app->setModule('sociolog', $module);
            SociologCalendarService::purgeLogbookEntries();
            foreach (Entry::find()->each(100) as $entry) {
                if (!$entry->hardDelete()) {
                    throw new \RuntimeException('Could not permanently delete a logbook entry.');
                }
            }
            foreach (ReadScope::find()->each(100) as $scope) {
                if (!ReadScopeCleanupService::deleteForEntry((int)$scope->entry_id)) {
                    throw new \RuntimeException('Could not safely remove a logbook read scope.');
                }
            }
            $board = InfoBoard::current();
            if ($board) {
                foreach (File::find()->where(['object_model' => InfoBoard::getObjectModel(), 'object_id' => $board->id])->each(100) as $file) {
                    if ($file->delete() === false) {
                        throw new \RuntimeException('Could not delete an information board file.');
                    }
                }
            }
            ContentContainerSetting::deleteAll(['module_id' => 'sociolog']);
            ContentContainerPermission::deleteAll(['module_id' => 'sociolog']);
            GroupPermission::deleteAll(['module_id' => 'sociolog']);
            Setting::deleteAll(['module_id' => 'sociolog']);
            $module->settings->reload();
            $module->settings->flushContentContainer();
            // DDL and file deletion are not transactionally reversible on MySQL.
            // The confirmation form therefore requires a complete prior backup.
            foreach (self::TABLES as $table) {
                if (self::hasTable($table)) {
                    $db->createCommand()->dropTable($table)->execute();
                }
            }
            $db->schema->refresh();
            Entry::resetRuntimeCaches();
        } finally {
            if ($paused) {
                Yii::$app->setModule('sociolog', null);
            }
            $db->createCommand('SELECT RELEASE_LOCK(:name)', [':name' => $lock])->queryScalar();
        }
    }

    private static function hasTable(string $name): bool
    {
        return Yii::$app->db->schema->getTableSchema($name, true) !== null;
    }
}
