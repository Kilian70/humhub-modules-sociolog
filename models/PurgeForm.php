<?php

namespace humhub\modules\sociolog\models;

use Yii;
use yii\base\Model;

class PurgeForm extends Model
{
    public const CONFIRMATION = 'LOGBUCH LÖSCHEN';

    public $confirmation;
    public $backupConfirmed = false;

    public function rules(): array
    {
        return [
            [['confirmation'], 'trim', 'skipOnArray' => true],
            [['confirmation'], 'required'],
            [['confirmation'], 'string', 'max' => 80],
            [['confirmation'], 'compare', 'compareValue' => self::CONFIRMATION, 'operator' => '===',
                'message' => Yii::t('SociologModule.base', 'Bitte die angezeigte Bestätigung vollständig eingeben.')],
            [['backupConfirmed'], 'boolean'],
            [['backupConfirmed'], 'compare', 'compareValue' => 1, 'operator' => '==',
                'message' => Yii::t('SociologModule.base', 'Bitte die vollständige Sicherung bestätigen.')],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'confirmation' => Yii::t('SociologModule.base', 'Bestätigung'),
            'backupConfirmed' => Yii::t('SociologModule.base', 'Ich habe Datenbank und Uploads vollständig gesichert.'),
        ];
    }
}
