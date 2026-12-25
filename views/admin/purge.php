<?php

use humhub\modules\sociolog\models\PurgeForm;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = Yii::t('SociologModule.base', 'Logbuch endgültig löschen');
$labels = [
    'sociolog_entry' => Yii::t('SociologModule.base', 'Beschlüsse'),
    'sociolog_entry_review' => Yii::t('SociologModule.base', 'Überprüfungen'),
    'sociolog_protocol' => Yii::t('SociologModule.base', 'Protokoll-Verknüpfungen'),
    'sociolog_entry_flow' => Yii::t('SociologModule.base', 'Verlaufseinträge'),
    'sociolog_upgrade_archive' => Yii::t('SociologModule.base', 'Historische Archivdatensätze'),
    'boardFiles' => Yii::t('SociologModule.base', 'Infotafel-Dateien'),
];
?>
<div class="panel panel-default card"><div class="panel-body card-body">
  <h1 class="h4"><?= Html::encode($this->title) ?></h1>
  <div class="alert sociolog-purge-warning">
    <h2 class="h5"><?= Yii::t('SociologModule.base', 'Dauerhafte Datenlöschung') ?></h2>
    <p><?= Yii::t('SociologModule.base', 'Dieser Vorgang löscht alle Logbuchbeschlüsse einschließlich Papierkorb, Überprüfungen, Verlauf, direkt zugeordnete Dateien und Dateiversionen, Infotafel, Einstellungen und Logbuchtabellen. Das Modul wird dabei deaktiviert.') ?></p>
    <p><?= Yii::t('SociologModule.base', 'Die Löschung lässt sich nur aus einer vollständigen Sicherung wiederherstellen. Währenddessen darf niemand am Logbuch arbeiten. Datenbank- und Dateilöschung können nicht gemeinsam zurückgerollt werden.') ?></p>
  </div>
  <p><?= Yii::t('SociologModule.base', 'Benutzerkonten, Spaces, fremde Inhalte, Sicherungen und nur verlinkte Dokumente bleiben erhalten. Zum vorübergehenden Abschalten genügt Deaktivieren in der HumHub-Modulverwaltung.') ?></p>
  <dl>
    <?php foreach ($labels as $key => $label): ?>
      <dt><?= Html::encode($label) ?></dt><dd><?= (int)$counts[$key] ?></dd>
    <?php endforeach; ?>
  </dl>
  <?php $form = ActiveForm::begin(['id' => 'sociolog-purge-form']); ?>
  <?= $form->errorSummary($model) ?>
  <p><?= Yii::t('SociologModule.base', 'Zur Bestätigung genau diese Wortfolge eingeben:') ?> <strong><?= Html::encode(PurgeForm::CONFIRMATION) ?></strong></p>
  <?= $form->field($model, 'confirmation')->textInput(['autocomplete' => 'off', 'maxlength' => 80]) ?>
  <?= $form->field($model, 'backupConfirmed')->checkbox() ?>
  <?= Html::submitButton(Yii::t('SociologModule.base', 'Alle Logbuchdaten endgültig löschen'), ['class' => 'btn btn-danger sociolog-purge-button']) ?>
  <?= Html::a(Yii::t('SociologModule.base', 'Abbrechen'), ['/sociolog/admin/setup'], ['class' => 'btn btn-default']) ?>
  <?php ActiveForm::end(); ?>
</div></div>
