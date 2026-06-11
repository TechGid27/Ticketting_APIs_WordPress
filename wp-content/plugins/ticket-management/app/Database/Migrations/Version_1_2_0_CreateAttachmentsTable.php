<?php

namespace TicketManagement\Database\Migrations;

use TicketManagement\Database\Migration;

class Version_1_2_0_CreateAttachmentsTable extends Migration
{
    public function getVersion(): string
    {
        return '1.2.0';
    }

    public function up()
    {
        $tableName = $this->table('tm_attachments');

        if ($this->wpdb->get_var("SHOW TABLES LIKE '{$tableName}'") === $tableName) {
            return;
        }

        $sql = "CREATE TABLE {$tableName} (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            ticket_id BIGINT UNSIGNED NOT NULL,
            file_name VARCHAR(255) NOT NULL,
            file_path VARCHAR(500) NOT NULL,
            file_size BIGINT UNSIGNED DEFAULT 0,
            mime_type VARCHAR(100) DEFAULT '',
            uploaded_by BIGINT UNSIGNED NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_ticket_id (ticket_id),
            INDEX idx_uploaded_by (uploaded_by)
        ) {$this->charsetCollate};";

        $this->runSql($sql);
    }

    public function down()
    {
        $tableName = $this->table('tm_attachments');
        $this->wpdb->query("DROP TABLE IF EXISTS {$tableName}");
    }
}
