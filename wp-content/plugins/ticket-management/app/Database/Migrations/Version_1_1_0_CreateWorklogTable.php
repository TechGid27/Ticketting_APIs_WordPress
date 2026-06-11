<?php

namespace TicketManagement\Database\Migrations;

use TicketManagement\Database\Migration;

class Version_1_1_0_CreateWorklogTable extends Migration
{
    public function getVersion(): string
    {
        return '1.1.0';
    }

    public function up()
    {
        $tableName = $this->table('tm_worklog');

        if ($this->wpdb->get_var("SHOW TABLES LIKE '{$tableName}'") === $tableName) {
            return;
        }

        $sql = "CREATE TABLE {$tableName} (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            ticket_id BIGINT UNSIGNED NOT NULL,
            user_id BIGINT UNSIGNED NOT NULL,
            action VARCHAR(50) NOT NULL,
            description TEXT DEFAULT '',
            meta LONGTEXT DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_ticket_id (ticket_id),
            INDEX idx_user_id (user_id),
            INDEX idx_action (action),
            INDEX idx_created_at (created_at)
        ) {$this->charsetCollate};";

        $this->runSql($sql);
    }

    public function down()
    {
        $tableName = $this->table('tm_worklog');
        $this->wpdb->query("DROP TABLE IF EXISTS {$tableName}");
    }
}
