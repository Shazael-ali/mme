<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M250131124303DataFormEdit extends Migration
{
    public function safeUp()
    {
        $this->addColumn('form_data', 'content_id', $this->foreignKey('form_data.content_id', 'content.id', onDelete: 'SET NULL'));

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M250131124303DataFormEdit cannot be reverted.\n";

        return false;
    }
}