<?php

use humhub\components\Migration;
use humhub\modules\sociolog\services\LogbookPurgeService;

/** Explicit uninstall only: ordinary deactivation preserves all data. */
class uninstall extends Migration
{
    public function up()
    {
        LogbookPurgeService::run();
    }
}
