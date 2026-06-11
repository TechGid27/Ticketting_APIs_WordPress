<?php

namespace TicketManagement\Repositories;

class WorklogRepository
{
    private $wpdb;
    private $table;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $config = include TM_PLUGIN_DIR . 'config/app.php';
        $this->table = $this->wpdb->prefix . $config['tables']['worklog'];
    }

    public function findByTicket($ticketId, $limit = 50)
    {
        return $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT w.*, u.display_name as user_name
                 FROM {$this->table} w
                 LEFT JOIN {$this->wpdb->users} u ON w.user_id = u.ID
                 WHERE w.ticket_id = %d
                 ORDER BY w.created_at DESC
                 LIMIT %d",
                $ticketId,
                $limit
            )
        );
    }

    public function log($ticketId, $userId, $action, $description = '', $meta = null)
    {
        return $this->wpdb->insert($this->table, [
            'ticket_id' => $ticketId,
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'meta' => $meta ? maybe_serialize($meta) : null,
        ]);
    }

    public function getRecentActivity($limit = 20)
    {
        return $this->wpdb->get_results(
            "SELECT w.*, u.display_name as user_name
             FROM {$this->table} w
             LEFT JOIN {$this->wpdb->users} u ON w.user_id = u.ID
             ORDER BY w.created_at DESC
             LIMIT {$limit}"
        );
    }

    public function deleteByTicket($ticketId)
    {
        return $this->wpdb->delete($this->table, ['ticket_id' => $ticketId]);
    }
}
