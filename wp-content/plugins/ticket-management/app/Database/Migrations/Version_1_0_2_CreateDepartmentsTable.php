<?php

namespace TicketManagement\Database\Migrations;

use TicketManagement\Database\Migration;

class Version_1_0_2_CreateDepartmentsTable extends Migration
{
    public function getVersion(): string
    {
        return '1.0.2';
    }

    public function up()
    {
        $tableName = $this->table('tm_departments');
        $pivotTable = $this->table('tm_department_agents');

        if ($this->wpdb->get_var("SHOW TABLES LIKE '{$tableName}'") !== $tableName) {
            $sql = "CREATE TABLE {$tableName} (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                term_id BIGINT UNSIGNED NOT NULL,
                email VARCHAR(255) DEFAULT '',
                color VARCHAR(7) DEFAULT '#6b7280',
                is_active TINYINT(1) DEFAULT 1,
                auto_assign TINYINT(1) DEFAULT 1,
                assign_strategy VARCHAR(20) DEFAULT 'round_robin',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_term_id (term_id),
                INDEX idx_is_active (is_active)
            ) {$this->charsetCollate};";

            $this->runSql($sql);
        }

        if ($this->wpdb->get_var("SHOW TABLES LIKE '{$pivotTable}'") !== $pivotTable) {
            $pivotSql = "CREATE TABLE {$pivotTable} (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                department_id BIGINT UNSIGNED NOT NULL,
                user_id BIGINT UNSIGNED NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uk_dept_user (department_id, user_id),
                INDEX idx_department_id (department_id),
                INDEX idx_user_id (user_id)
            ) {$this->charsetCollate};";

            $this->runSql($pivotSql);
        }
    }

    public function down()
    {
        $this->wpdb->query("DROP TABLE IF EXISTS {$this->table('tm_department_agents')}");
        $this->wpdb->query("DROP TABLE IF EXISTS {$this->table('tm_departments')}");
    }
}
