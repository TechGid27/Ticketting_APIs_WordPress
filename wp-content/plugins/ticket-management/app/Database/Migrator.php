<?php

namespace TicketManagement\Database;

class Migrator
{
    private $migrations = [];
    private $migrationNamespace = 'TicketManagement\\Database\\Migrations\\';

    public function __construct()
    {
        $this->loadMigrations();
    }

    private function loadMigrations()
    {
        $files = glob(TM_PLUGIN_DIR . 'app/Database/Migrations/Version_*.php');
        sort($files);

        foreach ($files as $file) {
            $className = pathinfo($file, PATHINFO_FILENAME);
            $fullClass = $this->migrationNamespace . $className;

            if (!class_exists($fullClass)) {
                require_once $file;
            }

            $this->migrations[] = new $fullClass();
        }
    }

    public function runAll()
    {
        $ran = 0;
        foreach ($this->migrations as $migration) {
            try {
                $migration->up();
                $ran++;
            } catch (\Exception $e) {
                error_log('Ticket Management Migration Error (' . $migration->getVersion() . '): ' . $e->getMessage());
            }
        }
        return $ran;
    }

    public function rollbackAll()
    {
        $rolledBack = 0;
        $reversed = array_reverse($this->migrations);

        foreach ($reversed as $migration) {
            try {
                $migration->down();
                $rolledBack++;
            } catch (\Exception $e) {
                error_log('Ticket Management Rollback Error (' . $migration->getVersion() . '): ' . $e->getMessage());
            }
        }
        return $rolledBack;
    }

    public function getMigrations()
    {
        return $this->migrations;
    }
}
