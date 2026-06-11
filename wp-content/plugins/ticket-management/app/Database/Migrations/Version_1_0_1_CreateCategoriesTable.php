<?php

namespace TicketManagement\Database\Migrations;

use TicketManagement\Database\Migration;

class Version_1_0_1_CreateCategoriesTable extends Migration
{
    public function getVersion(): string
    {
        return '1.0.1';
    }

    public function up()
    {
        $tableName = $this->table('tm_categories');

        if ($this->wpdb->get_var("SHOW TABLES LIKE '{$tableName}'") === $tableName) {
            return;
        }

        $sql = "CREATE TABLE {$tableName} (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            term_id BIGINT UNSIGNED NOT NULL,
            department_id BIGINT UNSIGNED DEFAULT NULL,
            color VARCHAR(7) DEFAULT '#3b82f6',
            icon VARCHAR(50) DEFAULT '',
            sort_order INT UNSIGNED DEFAULT 0,
            is_active TINYINT(1) DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_term_id (term_id),
            INDEX idx_department_id (department_id),
            INDEX idx_sort_order (sort_order),
            INDEX idx_is_active (is_active)
        ) {$this->charsetCollate};";

        $this->runSql($sql);
    }

    public function down()
    {
        $tableName = $this->table('tm_categories');
        $this->wpdb->query("DROP TABLE IF EXISTS {$tableName}");
    }
}
