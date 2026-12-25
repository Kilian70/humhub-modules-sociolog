<?php

use yii\helpers\Html;

$this->title = Yii::t('SociologModule.base', 'Einrichtungsprüfung');
$statuses = [
    'ok' => ['label' => Yii::t('SociologModule.base', 'In Ordnung'), 'class' => 'success'],
    'info' => ['label' => Yii::t('SociologModule.base', 'Hinweis'), 'class' => 'info'],
    'warning' => ['label' => Yii::t('SociologModule.base', 'Bitte prüfen'), 'class' => 'warning'],
];
?>
<div class="panel panel-default card">
  <div class="panel-body card-body">
    <h1 class="h4"><?= Html::encode($this->title) ?></h1>
    <p><?= Yii::t('SociologModule.base', 'Diese Übersicht prüft die gespeicherten Einstellungen. Sie verändert keine Rechte und ersetzt keinen Zugriffstest mit den beteiligten Konten.') ?></p>
    <div class="table-responsive">
      <table class="table" id="sociolog-setup-checks">
        <caption><?= Yii::t('SociologModule.base', 'Archiv, Zuständigkeiten, Leserechte und täglicher Statuslauf') ?></caption>
        <thead><tr>
          <th scope="col"><?= Yii::t('SociologModule.base', 'Prüfpunkt') ?></th>
          <th scope="col"><?= Yii::t('SociologModule.base', 'Status') ?></th>
          <th scope="col"><?= Yii::t('SociologModule.base', 'Ergebnis und nächster Schritt') ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ($checks as $check): $status = $statuses[$check['status']]; ?>
          <tr data-check="<?= Html::encode($check['key']) ?>" data-status="<?= Html::encode($check['status']) ?>">
            <th scope="row"><?= Html::encode($check['title']) ?></th>
            <td><span class="badge sociolog-setup-status sociolog-setup-status--<?= Html::encode($check['status']) ?>"><?= Html::encode($status['label']) ?></span></td>
            <td><p><?= Html::encode($check['detail']) ?></p>
              <?= Html::a(Yii::t('SociologModule.base', 'Einstellungen öffnen'), $check['url'], ['aria-label' => $check['title'] . ': ' . Yii::t('SociologModule.base', 'Einstellungen öffnen')]) ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p><?= Html::a(Yii::t('SociologModule.base', 'Zurück zu den Moduleinstellungen'), ['/sociolog/admin/index'], ['class' => 'btn btn-default']) ?></p>
    <hr>
    <h2 class="h5"><?= Yii::t('SociologModule.base', 'Abschalten und Datenlöschung') ?></h2>
    <p><?= Yii::t('SociologModule.base', 'Normales Deaktivieren in der HumHub-Modulverwaltung erhält Beschlüsse, Bilder und Einstellungen. Nach erneutem Aktivieren stehen sie wieder zur Verfügung.') ?></p>
    <p><?= Yii::t('SociologModule.base', 'Im abgeschalteten Zustand laufen keine Logbuchprüfungen. Benutzerkonten mit Logbuchinhalten erst nach Wiederaktivierung und Prüfung des Archivschutzes löschen.') ?></p>
    <?= Html::beginForm(['/sociolog/admin/pause'], 'post', ['id' => 'sociolog-pause-form']) ?>
      <?= Html::submitButton(Yii::t('SociologModule.base', 'Logbuch vorübergehend abschalten'), ['class' => 'btn btn-warning']) ?>
    <?= Html::endForm() ?>
    <p><?= Yii::t('SociologModule.base', 'Das endgültige Löschen aller Logbuchdaten ist ein eigener Vorgang mit ausdrücklicher Bestätigung und vollständiger Sicherung.') ?></p>
    <?= Html::a(Yii::t('SociologModule.base', 'Endgültige Datenlöschung vorbereiten'), ['/sociolog/admin/purge'], ['class' => 'btn btn-danger sociolog-purge-button', 'id' => 'sociolog-purge-link']) ?>
  </div>
</div>
