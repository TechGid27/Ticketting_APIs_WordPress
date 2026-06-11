<?php

namespace TicketManagement\Database\Migrations;

use TicketManagement\Database\Migration;

class Version_1_0_0_CreateTicketsTable extends Migration
{
    public function getVersion(): string
    {
        return '1.0.0';
    }

    public function up()
    {
        $tableName = $this->table('tm_tickets');

        if ($this->wpdb->get_var("SHOW TABLES LIKE '{$tableName}'") === $tableName) {
            return;
        }

        $sql = "CREATE TABLE {$tableName} (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            post_id BIGINT UNSIGNED NOT NULL,
            ticket_key VARCHAR(32) NOT NULL UNIQUE,
            priority VARCHAR(20) NOT NULL DEFAULT 'medium',
            source VARCHAR(50) DEFAULT 'web',
            ip_address VARCHAR(45) DEFAULT '',
            user_agent TEXT DEFAULT '',
            resolution_time INT UNSIGNED DEFAULT 0,
            first_response_time INT UNSIGNED DEFAULT 0,
            reopened_count INT UNSIGNED DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_post_id (post_id),
            INDEX idx_priority (priority),
            INDEX idx_created_at (created_at)
        ) {$this->charsetCollate};";

        $this->runSql($sql);
    }

    public function down()
    {
        $tableName = $this->table('tm_tickets');
        $this->wpdb->query("DROP TABLE IF EXISTS {$tableName}");
    }
}
