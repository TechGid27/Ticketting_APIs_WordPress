<?php

namespace TicketManagement\Repositories;

class AgentRepository
{
    private $wpdb;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
    }

    public function findAll($args = [])
    {
        $defaults = [
            'role' => '',
            'search' => '',
            'limit' => 50,
            'offset' => 0,
        ];
        $args = wp_parse_args($args, $defaults);

        $roles = ['ticket_agent', 'ticket_manager', 'administrator'];
        if (!empty($args['role']) && in_array($args['role'], $roles)) {
            $roles = [$args['role']];
        }

        $userQuery = [
            'role__in' => $roles,
            'number' => $args['limit'],
            'offset' => $args['offset'],
            'orderby' => 'display_name',
            'order' => 'ASC',
        ];

        if (!empty($args['search'])) {
            $userQuery['search'] = '*' . $args['search'] . '*';
        }

        $userQuery = new \WP_User_Query($userQuery);
        $users = $userQuery->get_results();

        $agents = [];
        foreach ($users as $user) {
            $agent = new \stdClass();
            $agent->ID = $user->ID;
            $agent->display_name = $user->display_name;
            $agent->user_email = $user->user_email;
            $agent->roles = $user->roles;
            $agent->ticket_count = $this->getAssignedTicketCount($user->ID);
            $agent->departments = $this->getDepartments($user->ID);
            $agents[] = $agent;
        }

        return $agents;
    }

    public function findById($userId)
    {
        $user = get_userdata($userId);
        if (!$user) {
            return null;
        }

        $agent = new \stdClass();
        $agent->ID = $user->ID;
        $agent->display_name = $user->display_name;
        $agent->user_email = $user->user_email;
        $agent->roles = $user->roles;
        $agent->ticket_count = $this->getAssignedTicketCount($user->ID);
        $agent->departments = $this->getDepartments($user->ID);

        return $agent;
    }

    public function getAssignedTicketCount($userId)
    {
        return (int) $this->wpdb->get_var(
            $this->wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->wpdb->postmeta} pm
                 INNER JOIN {$this->wpdb->posts} p ON pm.post_id = p.ID
                 WHERE pm.meta_key = 'tm_assigned_to'
                 AND pm.meta_value = %d
                 AND p.post_status NOT IN ('closed', 'resolved')",
                $userId
            )
        );
    }

    public function getOpenTickets($userId, $limit = 20)
    {
        $postIds = $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT pm.post_id FROM {$this->wpdb->postmeta} pm
                 INNER JOIN {$this->wpdb->posts} p ON pm.post_id = p.ID
                 WHERE pm.meta_key = 'tm_assigned_to'
                 AND pm.meta_value = %d
                 AND p.post_status NOT IN ('closed', 'resolved')
                 ORDER BY p.post_date DESC
                 LIMIT %d",
                $userId,
                $limit
            )
        );

        if (empty($postIds)) {
            return [];
        }

        $ids = wp_list_pluck($postIds, 'post_id');
        return get_posts([
            'post_type' => 'tm_ticket',
            'post__in' => $ids,
            'orderby' => 'post_date',
            'order' => 'DESC',
        ]);
    }

    private function getDepartments($userId)
    {
        $table = $this->wpdb->prefix . 'tm_department_agents';

        return $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT d.id, t.name
                 FROM {$table} da
                 INNER JOIN {$this->wpdb->prefix}tm_departments d ON da.department_id = d.id
                 INNER JOIN {$this->wpdb->terms} t ON d.term_id = t.term_id
                 WHERE da.user_id = %d",
                $userId
            )
        );
    }
}
