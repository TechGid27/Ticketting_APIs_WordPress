<?php

namespace TicketManagement\Database;

abstract class Migration
{
    protected $wpdb;
    protected $charsetCollate;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->charsetCollate = $wpdb->get_charset_collate();
    }

    abstract public function up();

    abstract public function down();

    abstract public function getVersion(): string;

    protected function table($name)
    {
        return $this->wpdb->prefix . $name;
    }

    protected function runSql($sql)
    {
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    protected function createTable($tableName, $columns, $options = '')
    {
        $sql = "CREATE TABLE {$tableName} (
            {$columns}
        ) {$this->charsetCollate} {$options};";

        $this->runSql($sql);
    }
}
