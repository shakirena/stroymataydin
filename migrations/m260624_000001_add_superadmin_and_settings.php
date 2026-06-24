<?php

use yii\db\Migration;

class m260624_000001_add_superadmin_and_settings extends Migration
{
    public function up()
    {
        $this->execute("ALTER TABLE `users` ADD COLUMN `is_superadmin` TINYINT(1) NOT NULL DEFAULT 0");

        $this->execute("CREATE TABLE `settings` (
            `key` VARCHAR(64) NOT NULL,
            `value` TEXT,
            PRIMARY KEY (`key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        $this->insert('settings', ['key' => 'financial_coefficient', 'value' => '1.00']);
    }

    public function down()
    {
        $this->execute("ALTER TABLE `users` DROP COLUMN `is_superadmin`");
        $this->dropTable('settings');
    }
}
