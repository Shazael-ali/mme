<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M250131092905DataForm extends Migration
{
    public function safeUp()
    {
        $this->createTable('form_data', [
            'id' => $this->primaryKey(),
            'target' => $this->string(),
            'read' => $this->boolean(),
            'date' => $this->dateTime(),
            'attrs' => $this->json(),
        ]);

        $this->safeOperation(function () {
            $this->createIndex('form_data_target_idx', 'form_data', 'target');
        });

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M250131092905DataForm cannot be reverted.\n";

        return false;
    }
}