<?php

namespace humhub\modules\sociolog\controllers;

use Yii;
use humhub\modules\admin\components\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\Response;
use yii\helpers\Html;
use yii\filters\VerbFilter;

use humhub\modules\sociolog\models\SettingsForm;
use humhub\modules\sociolog\models\PurgeForm;
use humhub\modules\sociolog\services\SetupCheckService;
use humhub\modules\sociolog\services\LogbookPurgeService;
use humhub\modules\sociolog\models\Entry;
use humhub\modules\sociolog\models\SpaceConfig;
use humhub\modules\sociolog\models\Organ;
use humhub\modules\space\models\Space;
use humhub\modules\sociolog\services\SociologStatusService;

use humhub\modules\user\models\User;

/**
 * ============================================================
 * 🔹 AdminController – Verwaltung des Sociolog-Moduls
 * ------------------------------------------------------------
 * Verantwortlich für:
 * - Modul-Einstellungen
 * - Benutzer:innen-Rechteprüfung (AJAX)
 * - Manuelles Auslösen der automatischen Statusprüfung
 * ============================================================
 */
class AdminController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['verbs'] = [
            'class' => VerbFilter::class,
            'actions' => [
                'run-status-check' => ['POST'],
                'check-user' => ['POST'],
                'delete-organ' => ['POST'],
                'setup' => ['GET'],
                'pause' => ['POST'],
                'purge' => ['GET', 'POST'],
            ],
        ];

        return $behaviors;
    }

    private function requireSystemAdministrator(): void
    {
        $user = Yii::$app->user->identity;
        if (!$user instanceof User || (int)$user->status !== User::STATUS_ENABLED || !$user->isSystemAdmin(false)
            || (method_exists(Yii::$app->user, 'getImpersonation') && Yii::$app->user->getImpersonation()->isActive())) {
            throw new ForbiddenHttpException(Yii::t('SociologModule.base', 'Nur die Systemadministration darf diese Aktion ausführen.'));
        }
    }

    public function actionSetup()
    {
        $this->requireSystemAdministrator();
        return $this->render('setup', ['checks' => SetupCheckService::run()]);
    }

    public function actionPause()
    {
        $this->requireSystemAdministrator();
        if (!Yii::$app->request->isPost) {
            throw new \yii\web\MethodNotAllowedHttpException();
        }
        $this->module->disable();
        Yii::$app->session->setFlash('success', Yii::t('SociologModule.base', 'Das Logbuch ist abgeschaltet. Beschlüsse, Bilder und Einstellungen bleiben erhalten. Erneutes Aktivieren ist über die Modulverwaltung möglich.'));
        return $this->redirect(['/admin/module/list']);
    }

    public function actionPurge()
    {
        $this->requireSystemAdministrator();
        $model = new PurgeForm();
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                if ($this->module->getMigrationService()->uninstall() === false) {
                    throw new \RuntimeException('Logbook uninstall failed.');
                }
                Yii::$app->session->setFlash('success', Yii::t('SociologModule.base', 'Die Logbuchdaten wurden endgültig gelöscht und das Modul wurde deaktiviert.'));
                return $this->redirect(['/admin/module/list']);
            } catch (\DomainException $error) {
                $model->addError('confirmation', $error->getMessage());
            } catch (\Throwable $error) {
                Yii::error(['message' => 'Logbook purge failed; inspect backups and database state.', 'type' => get_class($error)], 'sociolog');
                throw new \yii\web\ServerErrorHttpException(Yii::t('SociologModule.base', 'Die Löschung konnte nicht vollständig abgeschlossen werden. Datenbestand und Sicherung prüfen, bevor das Logbuch wieder aktiviert wird.'), 0, $error);
            }
        }
        return $this->render('purge', ['model' => $model, 'counts' => LogbookPurgeService::inventory()]);
    }

    /**
     * ============================================================
     * ⚙️ Modul-Einstellungen
     * ------------------------------------------------------------
     * - Anzeige und Speicherung der Modul-Konfiguration
     * - Nur für Administrator:innen
     * ============================================================
     */
public function actionIndex()
{
    if (!Yii::$app->user->isAdmin()) {
        throw new ForbiddenHttpException(
            'Nur Administrator:innen dürfen diese Einstellungen anpassen.'
        );
    }

    $this->view->title = 'Sociolog – Einstellungen';

    $model = new SettingsForm();

    // bestehende Werte laden
    $model->loadSettings();

    // POST speichern
    if ($model->load(Yii::$app->request->post())) {
        if ($model->save()) {
            Yii::$app->session->setFlash(
                'success',
                '<i class="fa fa-check-circle me-1"></i> Einstellungen wurden gespeichert.'
            );

            return $this->redirect(['index']);
        }

        Yii::$app->session->setFlash(
            'danger',
            Yii::t('SociologModule.base', 'Die Einstellungen konnten nicht gespeichert werden. Bitte prüfe die markierten Felder.')
        );
    }

    // 🔹 Globale Spaces laden
    $globaleSpaces = \humhub\modules\space\models\Space::find()
        ->alias('s')
        ->innerJoin(SpaceConfig::tableName() . ' cfg', 'cfg.space_id = s.id')
        ->where(['cfg.global_write' => 1])
        ->orderBy(['s.name' => SORT_ASC])
        ->all();

    return $this->render('index', [
        'model' => $model,
        'globaleSpaces' => $globaleSpaces,
    ]);
}

    /**
     * ============================================================
     * 🔄 Manuelle Statusprüfung (Admin-Button)
     * ------------------------------------------------------------
     * - Löst dieselbe Logik aus wie der Cron (run.php)
     * - Enthält KEINE eigene Fachlogik
     * - Dient ausschliesslich zu Debug- und Kontrollzwecken
     * ============================================================
     */
    public function actionRunStatusCheck()
    {
        // 🔒 Zugriff nur für Administrator:innen
        if (!Yii::$app->user->isAdmin()) {
            throw new ForbiddenHttpException(
                'Nur Administrator:innen dürfen diese Aktion ausführen.'
            );
        }

        // 👉 EINZIGER Fachaufruf
        // Gleiche Logik wie im Cron (kein Duplikat!)
        SociologStatusService::run();

        Yii::$app->session->setFlash(
            'success',
            '<i class="fa fa-check-circle me-1"></i> Statusprüfung wurde erfolgreich ausgeführt.'
        );

        // Zurück zur Admin-Seite
        return $this->redirect(['index']);
    }

    /**
     * ============================================================
     * 🔍 AJAX-Aktion: Rechteprüfung für ausgewählte Benutzer:innen
     * ------------------------------------------------------------
     * - Wird im Adminbereich per AJAX aufgerufen
     * - Zeigt Schreib- und Löschrechte an
     * ============================================================
     */
    public function actionCheckUser()
    {
        Yii::$app->response->format = Response::FORMAT_HTML;

        // 🔒 Zugriff nur für Administrator:innen
        if (!Yii::$app->user->isAdmin()) {
            return '<div class="text-danger">Keine Berechtigung.</div>';
        }

        $userId = Yii::$app->request->post('user_id');
        $user   = User::findOne($userId);

        if (!$user) {
            return '<div class="text-danger">Benutzer:in nicht gefunden.</div>';
        }

        $writable  = Entry::getWritableOrgansForUser($user);
        $canDelete = (new Entry())->canDelete($user);
        $groups    = array_map(fn($g) => $g->name, $user->groups ?? []);

        ob_start();
        ?>
        <div>
            <strong><?= Html::encode($user->displayName) ?></strong><br>
            <small class="text-muted">
                Gruppen:
                <?= $groups
                    ? Html::encode(implode(', ', $groups))
                    : 'Keine Gruppen'
                ?>
            </small>
        </div>

        <div class="mt-2">
            <i class="fa fa-pencil-square-o text-primary me-1"></i>
            Schreibrechte:
            <?php if (!empty($writable)): ?>
                <span class="badge bg-success">
                    <?= implode(
                        '</span> <span class="badge bg-success">',
                        array_map('htmlspecialchars', $writable)
                    ) ?>
                </span>
            <?php else: ?>
                <span class="text-muted">Keine Schreibrechte erkannt</span>
            <?php endif; ?>
        </div>

        <div class="mt-1">
            <i class="fa fa-trash text-danger me-1"></i>
            Löschrecht:
            <?= $canDelete
                ? '<span class="badge bg-danger">Ja</span>'
                : '<span class="badge bg-secondary">Nein</span>'
            ?>
        </div>
        <?php
        return ob_get_clean();
    }
    
/**
 * ============================================================
 * 🔹 Spaces & Bereiche verwalten
 * ------------------------------------------------------------
 * Funktionen:
 * - ordnet Spaces einem Logbuch-Bereich zu
 * - definiert globale Schreibrechte
 * - definiert Löschenhrechte
 *
 * Tabelle:
 * sociolog_space_config
 * ============================================================
 */
public function actionSpaces()
{
    /* --------------------------------------------------------
     * Zugriff nur für Administrator:innen
     * -------------------------------------------------------- */

    if (!Yii::$app->user->isAdmin()) {
        throw new ForbiddenHttpException(
            'Nur Administrator:innen dürfen diese Einstellungen anpassen.'
        );
    }


    /* --------------------------------------------------------
     * Seitentitel
     * -------------------------------------------------------- */

    $this->view->title = Yii::t('SociologModule.base', 'Organe, Bereiche und Spaces verwalten');


/* --------------------------------------------------------
 * POST: Einstellungen speichern
 * -------------------------------------------------------- */

if (Yii::$app->request->isPost) {

		$organs      = Yii::$app->request->post('organ_id', []);
		$globalWrite = Yii::$app->request->post('global_write', []);
		$canDelete   = Yii::$app->request->post('can_delete', []);
		$enabled     = Yii::$app->request->post('enabled', []);
		$linkMode    = Yii::$app->request->post('link_mode', []);
		$link        = Yii::$app->request->post('link', []);
		$isOrganSpace = Yii::$app->request->post('is_organ_space', []);
		$startedRows = Yii::$app->request->post('space_rows', []);
		$completedRows = Yii::$app->request->post('space_rows_complete', []);

    // Nur vollstaendig uebertragene Zeilen verarbeiten. Die Verwaltungsseite
    // kann bei Installationen mit vielen Spaces sonst an max_input_vars
    // stossen. Unvollstaendig abgeschnittene Zeilen duerfen niemals bestehende
    // Einstellungen mit vermeintlich leeren Checkboxen ueberschreiben.
    $submittedSpaceIds = array_values(array_unique(array_filter(array_map(
        'intval',
        array_intersect(array_keys((array)$startedRows), array_keys((array)$completedRows))
    ))));

    if ($submittedSpaceIds === []) {
        Yii::$app->session->setFlash(
            'warning',
            Yii::t('SociologModule.base', 'Es wurden keine vollständigen Space-Änderungen übermittelt. Bitte lade die Seite neu und versuche es erneut.')
        );

        return $this->redirect(['spaces']);
    }

    $spaces = Space::find()
        ->andWhere(['id' => $submittedSpaceIds])
        ->orderBy(['name' => SORT_ASC])
        ->all();

    $transaction = Yii::$app->db->beginTransaction();

    try {
    foreach ($spaces as $space) {

        $spaceId = (int)$space->id;
        $organId = $organs[$spaceId] ?? null;

        $config = SpaceConfig::findOne([
            'space_id' => $spaceId
        ]);

        $global = isset($globalWrite[$spaceId]);
        $delete = isset($canDelete[$spaceId]);
        $show   = isset($enabled[$spaceId]);
        $organSpaceSelected = isset($isOrganSpace[$spaceId]);
        $mode   = $linkMode[$spaceId] ?? 'about';
        $url    = trim($link[$spaceId] ?? '');

        if ($organSpaceSelected && empty($organId)) {
            throw new \RuntimeException(
                Yii::t('SociologModule.base', 'Ein Organ-Space muss einem Organ zugeordnet sein.')
            );
        }

        if ($organSpaceSelected && !$show) {
            throw new \RuntimeException(
                Yii::t('SociologModule.base', 'Ein Organ-Space muss im Logbuch sichtbar sein.')
            );
        }

        if (empty($organId) && !$global && !$delete && !$show && $mode === 'about' && $url === '') {

            if ($config) {
                if ($config->delete() === false) {
                    throw new \RuntimeException('Space configuration could not be deleted.');
                }
            }

            continue;
        }

        if (!$config) {
            $config = new SpaceConfig();
            $config->space_id = $spaceId;
        }

        $config->organ_id     = $organId ?: null;
		$config->global_write = $global;
		$config->can_delete   = $delete;
		$config->enabled      = $show;
		$config->link_mode    = $mode;
		$config->link         = ($mode === 'custom') ? $url : null;
		
		$config->is_organ_space = $organSpaceSelected ? 1 : 0;

        if (!$config->save()) {
            throw new \RuntimeException(json_encode($config->getErrors()));
        }
    }

    $transaction->commit();
    } catch (\Throwable $e) {
        if ($transaction->isActive) {
            $transaction->rollBack();
        }

        Yii::error([
            'message' => 'Sociolog Space-Konfiguration konnte nicht gespeichert werden.',
            'exception' => $e->getMessage(),
        ], 'sociolog.settings');

        Yii::$app->session->setFlash(
            'danger',
            Yii::t('SociologModule.base', 'Die Space-Konfiguration konnte nicht gespeichert werden. Bitte prüfe die Eingaben.')
        );

        return $this->redirect(['spaces']);
    }

    Yii::$app->session->setFlash(
        'success',
        '<i class="fa fa-check-circle me-1"></i> Einstellungen wurden gespeichert.'
    );

    return $this->redirect(['spaces']);
}
/* --------------------------------------------------------
 * Alle Spaces laden
 * -------------------------------------------------------- */

$spaces = Space::find()
    ->orderBy(['name' => SORT_ASC])
    ->all();


/* --------------------------------------------------------
 * gespeicherte Konfiguration laden
 * -------------------------------------------------------- */

$configs = SpaceConfig::find()
    ->indexBy('space_id')
    ->all();


/* --------------------------------------------------------
 * Organe laden
 * -------------------------------------------------------- */

$organe = Organ::find()
    ->orderBy(['sort_order' => SORT_ASC])
    ->all();


/* --------------------------------------------------------
 * View anzeigen
 * -------------------------------------------------------- */

return $this->render('spaces', [
    'spaces'  => $spaces,
    'configs' => $configs,
    'organe'  => $organe,
]);

}

/* --------------------------------------------------------
 * Organe
 * -------------------------------------------------------- */

public function actionOrgans()
{
    $this->requireSystemAdmin();

    // Bestehende Links bleiben gültig. Die Verwaltung von Organen und Spaces
    // befindet sich neu bewusst auf einer gemeinsamen Seite.
    return $this->redirect(['spaces']);
}


/* --------------------------------------------------------
 * Organ erstellen
 * -------------------------------------------------------- */

public function actionCreateOrgan()
{
    $this->requireSystemAdmin();

    $model = new Organ();

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        return $this->redirect(['spaces']);
    }

    return $this->render('organ_form', [
        'model' => $model
    ]);
}


/* --------------------------------------------------------
 * Organ bearbeiten
 * -------------------------------------------------------- */

public function actionUpdateOrgan($id)
{
    $this->requireSystemAdmin();

    $model = Organ::findOne($id);

    if (!$model) {
        throw new \yii\web\NotFoundHttpException('Organ nicht gefunden.');
    }

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        return $this->redirect(['spaces']);
    }

    return $this->render('organ_form', [
        'model' => $model
    ]);
}


/* --------------------------------------------------------
 * Organ löschen
 * -------------------------------------------------------- */

public function actionDeleteOrgan($id)
{
    $this->requireSystemAdmin();

    $model = Organ::findOne($id);

    if ($model) {
        $model->delete();
    }

    return $this->redirect(['spaces']);
}

private function requireSystemAdmin(): void
{
    if (!Yii::$app->user->isAdmin()) {
        throw new ForbiddenHttpException(
            Yii::t('SociologModule.base', 'Nur Administrator:innen dürfen die Logbuch-Organe verwalten.')
        );
    }
}
}
