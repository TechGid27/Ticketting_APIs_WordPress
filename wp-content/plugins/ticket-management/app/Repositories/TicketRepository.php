<?php

namespace TicketManagement\Repositories;

class TicketRepository
{
    private $wpdb;
    private $table;
    private $postType;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $config = include TM_PLUGIN_DIR . 'config/app.php';
        $this->table = $this->wpdb->prefix . $config['tables']['tickets'];
        $this->postType = $config['post_types']['ticket'];
    }

    public function findById($id)
    {
        return $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE id = %d",
                $id
            )
        );
    }

    public function findByPostId($postId)
    {
        return $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE post_id = %d",
                $postId
            )
        );
    }

    public function findByKey($key)
    {
        return $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE ticket_key = %s",
                $key
            )
        );
    }

    public function findAll($args = [])
    {
        $defaults = [
            'status' => '',
            'priority' => '',
            'department_id' => '',
            'category_id' => '',
            'assigned_to' => '',
            'customer_id' => '',
            'search' => '',
            'orderby' => 'created_at',
            'order' => 'DESC',
            'limit' => 20,
            'offset' => 0,
        ];

        $args = wp_parse_args($args, $defaults);
        $where = [];
        $params = [];

        $sql = "SELECT t.*, p.post_title, p.post_status, p.post_author,
                p.post_date as date_created
                FROM {$this->table} t
                INNER JOIN {$this->wpdb->posts} p ON t.post_id = p.ID
                WHERE p.post_type = %s";
        $params[] = $this->postType;

        if (!empty($args['status'])) {
            $where[] = 'p.post_status = %s';
            $params[] = $args['status'];
        }

        if (!empty($args['priority'])) {
            $where[] = 't.priority = %s';
            $params[] = $args['priority'];
        }

        if (!empty($args['search'])) {
            $where[] = '(p.post_title LIKE %s OR p.ID LIKE %s)';
            $params[] = '%' . $this->wpdb->esc_like($args['search']) . '%';
            $params[] = '%' . $this->wpdb->esc_like($args['search']) . '%';
        }

        if (!empty($args['customer_id'])) {
            $where[] = 'p.post_author = %d';
            $params[] = (int) $args['customer_id'];
        }

        if (!empty($args['assigned_to'])) {
            $metaKey = 'tm_assigned_to';
            $sql .= " AND EXISTS (
                SELECT 1 FROM {$this->wpdb->postmeta} pm
                WHERE pm.post_id = p.ID
                AND pm.meta_key = '{$metaKey}'
                AND pm.meta_value = %s
            )";
            $params[] = $args['assigned_to'];
        }

        if (!empty($args['category_id'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM {$this->wpdb->term_relationships} tr
                INNER JOIN {$this->wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                WHERE tr.object_id = p.ID
                AND tt.term_id = %d
            )";
            $params[] = (int) $args['category_id'];
        }

        if (!empty($args['department_id'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM {$this->wpdb->term_relationships} tr
                INNER JOIN {$this->wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                WHERE tr.object_id = p.ID
                AND tt.taxonomy = 'tm_ticket_department'
                AND tt.term_id = %d
            )";
            $params[] = (int) $args['department_id'];
        }

        if (!empty($where)) {
            $sql .= ' AND ' . implode(' AND ', $where);
        }

        $allowedOrder = ['created_at', 'updated_at', 'priority', 'p.post_title', 'p.post_date'];
        $orderby = in_array($args['orderby'], $allowedOrder) ? $args['orderby'] : 't.created_at';
        $order = strtoupper($args['order']) === 'ASC' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY {$orderby} {$order}";

        $sql .= " LIMIT %d OFFSET %d";
        $params[] = (int) $args['limit'];
        $params[] = (int) $args['offset'];

        return $this->wpdb->get_results(
            $this->wpdb->prepare($sql, $params)
        );
    }

    public function countAll($args = [])
    {
        $defaults = [
            'status' => '',
            'priority' => '',
            'customer_id' => '',
            'department_id' => '',
        ];
        $args = wp_parse_args($args, $defaults);

        $sql = "SELECT COUNT(*) FROM {$this->table} t
                INNER JOIN {$this->wpdb->posts} p ON t.post_id = p.ID
                WHERE p.post_type = %s";
        $params = [$this->postType];

        if (!empty($args['status'])) {
            $where[] = 'p.post_status = %s';
            $params[] = $args['status'];
        }

        if (!empty($args['priority'])) {
            $where[] = 't.priority = %s';
            $params[] = $args['priority'];
        }

        if (!empty($args['customer_id'])) {
            $where[] = 'p.post_author = %d';
            $params[] = (int) $args['customer_id'];
        }

        if (!empty($args['department_id'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM {$this->wpdb->term_relationships} tr
                INNER JOIN {$this->wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                WHERE tr.object_id = p.ID
                AND tt.taxonomy = 'tm_ticket_department'
                AND tt.term_id = %d
            )";
            $params[] = (int) $args['department_id'];
        }

        if (!empty($where)) {
            $sql .= ' AND ' . implode(' AND ', $where);
        }

        return (int) $this->wpdb->get_var(
            $this->wpdb->prepare($sql, $params)
        );
    }

    public function create($data)
    {
        $result = $this->wpdb->insert($this->table, [
            'post_id' => $data['post_id'],
            'ticket_key' => $data['ticket_key'],
            'priority' => $data['priority'] ?? 'medium',
            'source' => $data['source'] ?? 'web',
            'ip_address' => $data['ip_address'] ?? '',
            'user_agent' => $data['user_agent'] ?? '',
        ]);

        if ($result) {
            return $this->wpdb->insert_id;
        }

        return false;
    }

    public function update($id, $data)
    {
        return $this->wpdb->update($this->table, $data, ['id' => $id]);
    }

    public function delete($id)
    {
        return $this->wpdb->delete($this->table, ['id' => $id]);
    }

    public function getStatusCounts($customerId = null)
    {
        $where = 'p.post_type = %s';
        $params = [$this->postType];

        if ($customerId) {
            $where .= ' AND p.post_author = %d';
            $params[] = (int) $customerId;
        }

        $sql = "SELECT p.post_status as status, COUNT(*) as count
                FROM {$this->table} t
                INNER JOIN {$this->wpdb->posts} p ON t.post_id = p.ID
                WHERE {$where}
                GROUP BY p.post_status";

        return $this->wpdb->get_results(
            $this->wpdb->prepare($sql, $params)
        );
    }

    public function getPriorityCounts($customerId = null)
    {
        $where = '1=1';
        $params = [];

        if ($customerId) {
            $where = 'p.post_author = %d';
            $params[] = (int) $customerId;
        }

        $sql = "SELECT t.priority, COUNT(*) as count
                FROM {$this->table} t
                INNER JOIN {$this->wpdb->posts} p ON t.post_id = p.ID
                WHERE p.post_type = %s AND {$where}
                GROUP BY t.priority";
        array_unshift($params, $this->postType);

        return $this->wpdb->get_results(
            $this->wpdb->prepare($sql, $params)
        );
    }
}
