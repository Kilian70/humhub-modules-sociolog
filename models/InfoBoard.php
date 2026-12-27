<?php

namespace humhub\modules\sociolog\models;

use humhub\components\ActiveRecord;
use humhub\interfaces\ViewableInterface;
use humhub\models\Setting;
use humhub\modules\file\models\File;
use humhub\modules\user\helpers\UserHelper;
use humhub\modules\user\models\User;
use Yii;

/**
 * The board's existing module-setting row also owns its native rich-text uploads.
 * No second copy of the text and no additional database table are needed.
 */
class InfoBoard extends ActiveRecord implements ViewableInterface
{
    public static function tableName()
    {
        return Setting::tableName();
    }

    public static function current(): ?self
    {
        return static::findOne(['module_id' => 'sociolog', 'name' => 'infoBoardText']);
    }

    private function isBoardSetting(): bool
    {
        return !$this->isNewRecord && $this->module_id === 'sociolog' && $this->name === 'infoBoardText';
    }

    public function canView($user = null): bool
    {
        $user = UserHelper::getUserByParam($user);
        if (!$this->isBoardSetting() || !$user || (int)$user->status !== User::STATUS_ENABLED) {
            return false;
        }
        $module = Yii::$app->getModule('sociolog');
        return $module !== null && ($user->isSystemAdmin(false) || (bool)$module->settings->get('infoPageEnabled', false));
    }

    public function canEdit($user = null): bool
    {
        $user = UserHelper::getUserByParam($user);
        return $this->isBoardSetting() && $user !== null
            && (int)$user->status === User::STATUS_ENABLED && $user->isSystemAdmin(false);
    }

    /**
     * Complete lazy upload mapping on older cores whose rich-text scanner misses
     * brackets in labels (HumHub 8faebb1996c7707ac8f94d9e6283fe2f589d36a4).
     * Read only the UUID target, never rewrite labels or detach existing files.
     */
    public function attachReferencedUploads(string $text): void
    {
        if (!$this->canEdit()) {
            return;
        }
        preg_match_all('/\]\(file-guid:([a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12})(?=[\s)])/i', $text, $matches);
        foreach (array_unique($matches[1]) as $guid) {
            $file = File::findOne(['guid' => $guid]);
            if (!$file || $file->isAssigned()
                || ($file->hasAttribute('standalone') && $file->standalone)
                || (int)$file->created_by !== (int)Yii::$app->user->id) {
                continue;
            }
            // Keep HumHub's ownership/standalone guards; never use $steal.
            $this->fileManager->attach($file);
        }
    }
}
