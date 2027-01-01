<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) 2023 HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 */

namespace sociolog;

use humhub\modules\activity\services\ActivityManager;
use humhub\modules\content\models\Content;
use humhub\modules\content\services\ContentSearchService;
use humhub\modules\space\modules\manage\jobs\ChangeContentVisibilityJob;

/** Test-only snapshot of PR #9041, aa8aef9e6eb93dd97b607027f5376c6a5dd399e1. */
class ProposedChangeContentVisibilityJob extends ChangeContentVisibilityJob
{
    public function run()
    {
        /** @var Content[] $contents */
        $contents = Content::find()
            ->where(['contentcontainer_id' => $this->contentContainerId])
            ->each();

        foreach ($contents as $content) {
            // Don't use `save()` here: it would mark each content as updated
            // and move it to the top of a stream sorted by last update
            if ($content->updateAttributes(['visibility' => $this->visibility])) {
                ActivityManager::afterContentChange($content);
                (new ContentSearchService($content))->update();
            }
        }
    }
}
