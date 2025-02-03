<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M250203100241AddJobname extends Migration
{
    public function safeUp()
    {
        $this->addColumn('form_data', 'job_name', 'string');

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M250203100241AddJobname cannot be reverted.\n";

        return false;
    }
}