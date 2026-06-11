<?php

namespace TicketManagement\Repositories;

class DepartmentRepository
{
    private $wpdb;
    private $table;
    private $taxonomy;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $config = include TM_PLUGIN_DIR . 'config/app.php';
        $this->table = $this->wpdb->prefix . $config['tables']['departments'];
        $this->taxonomy = $config['taxonomies']['ticket_department'];
    }

    public function findById($id)
    {
        $dept = $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT d.*, t.name, t.slug, tt.description
                 FROM {$this->table} d
                 INNER JOIN {$this->wpdb->terms} t ON d.term_id = t.term_id
                 INNER JOIN {$this->wpdb->term_taxonomy} tt ON t.term_id = tt.term_id AND tt.taxonomy = %s
                 WHERE d.id = %d",
                $this->taxonomy,
                $id
            )
        );

        if ($dept) {
            $dept->agents = $this->getAgents($dept->id);
            $dept->ticket_count = $this->getTicketCount($dept->term_id);
        }

        return $dept;
    }

    public function findByTermId($termId)
    {
        return $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT d.*, t.name, t.slug, tt.description
                 FROM {$this->table} d
                 INNER JOIN {$this->wpdb->terms} t ON d.term_id = t.term_id
                 INNER JOIN {$this->wpdb->term_taxonomy} tt ON t.term_id = tt.term_id AND tt.taxonomy = %s
                 WHERE d.term_id = %d",
                $this->taxonomy,
                $termId
            )
        );
    }

    public function findAll($activeOnly = true)
    {
        $where = $activeOnly ? 'AND d.is_active = 1' : '';

        $sql = "SELECT d.*, t.name, t.slug, tt.description
                FROM {$this->table} d
                INNER JOIN {$this->wpdb->terms} t ON d.term_id = t.term_id
                INNER JOIN {$this->wpdb->term_taxonomy} tt ON t.term_id = tt.term_id AND tt.taxonomy = '{$this->taxonomy}'
                WHERE 1=1 {$where}
                ORDER BY t.name ASC";

        $departments = $this->wpdb->get_results($sql);

        foreach ($departments as $dept) {
            $dept->agents = $this->getAgents($dept->id);
            $dept->agent_count = count($dept->agents);
            $dept->ticket_count = $this->getTicketCount($dept->term_id);
        }

        return $departments;
    }

    public function create($data)
    {
        $term = wp_insert_term(
            $data['name'],
            $this->taxonomy,
            [
                'slug' => $data['slug'] ?? '',
                'description' => $data['description'] ?? '',
            ]
        );

        if (is_wp_error($term)) {
            return false;
        }

        $inserted = $this->wpdb->insert($this->table, [
            'term_id' => $term['term_id'],
            'email' => $data['email'] ?? '',
            'color' => $data['color'] ?? '#6b7280',
            'is_active' => (int) ($data['is_active'] ?? 1),
            'auto_assign' => (int) ($data['auto_assign'] ?? 1),
            'assign_strategy' => $data['assign_strategy'] ?? 'round_robin',
        ]);

        if ($inserted === false) {
            return false;
        }

        $deptId = $this->wpdb->insert_id;

        if (!empty($data['agent_ids'])) {
            foreach ($data['agent_ids'] as $agentId) {
                $this->addAgent($deptId, $agentId);
            }
        }

        return $deptId;
    }

    public function update($id, $data)
    {
        $dept = $this->findById($id);
        if (!$dept) {
            return false;
        }

        $termData = [];
        if (isset($data['name'])) {
            $termData['name'] = $data['name'];
        }
        if (isset($data['slug'])) {
            $termData['slug'] = $data['slug'];
        }
        if (isset($data['description'])) {
            $termData['description'] = $data['description'];
        }

        if (!empty($termData)) {
            wp_update_term($dept->term_id, $this->taxonomy, $termData);
        }

        $customData = [];
        if (isset($data['email'])) {
            $customData['email'] = $data['email'];
        }
        if (isset($data['color'])) {
            $customData['color'] = $data['color'];
        }
        if (isset($data['is_active'])) {
            $customData['is_active'] = (int) $data['is_active'];
        }
        if (isset($data['auto_assign'])) {
            $customData['auto_assign'] = (int) $data['auto_assign'];
        }
        if (isset($data['assign_strategy'])) {
            $customData['assign_strategy'] = $data['assign_strategy'];
        }

        if (!empty($customData)) {
            $this->wpdb->update($this->table, $customData, ['id' => $id]);
        }

        if (isset($data['agent_ids'])) {
            $this->wpdb->delete($this->wpdb->prefix . 'tm_department_agents', ['department_id' => $id]);
            foreach ($data['agent_ids'] as $agentId) {
                $this->addAgent($id, $agentId);
            }
        }

        return true;
    }

    public function delete($id)
    {
        $dept = $this->findById($id);
        if (!$dept) {
            return false;
        }

        $this->wpdb->delete($this->wpdb->prefix . 'tm_department_agents', ['department_id' => $id]);
        $this->wpdb->delete($this->table, ['id' => $id]);
        wp_delete_term($dept->term_id, $this->taxonomy);

        return true;
    }

    public function addAgent($departmentId, $userId)
    {
        $table = $this->wpdb->prefix . 'tm_department_agents';

        $existing = $this->wpdb->get_var(
            $this->wpdb->prepare(
                "SELECT COUNT(*) FROM {$table} WHERE department_id = %d AND user_id = %d",
                $departmentId,
                $userId
            )
        );

        if ($existing > 0) {
            return true;
        }

        return $this->wpdb->insert($table, [
            'department_id' => $departmentId,
            'user_id' => $userId,
        ]);
    }

    public function removeAgent($departmentId, $userId)
    {
        $table = $this->wpdb->prefix . 'tm_department_agents';
        return $this->wpdb->delete($table, [
            'department_id' => $departmentId,
            'user_id' => $userId,
        ]);
    }

    public function getAgents($departmentId)
    {
        $table = $this->wpdb->prefix . 'tm_department_agents';

        return $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT u.ID, u.display_name, u.user_email, u.user_registered
                 FROM {$table} da
                 INNER JOIN {$this->wpdb->users} u ON da.user_id = u.ID
                 WHERE da.department_id = %d
                 ORDER BY u.display_name ASC",
                $departmentId
            )
        );
    }

    public function getAgentDepartments($userId)
    {
        $table = $this->wpdb->prefix . 'tm_department_agents';

        return $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT d.*, t.name
                 FROM {$table} da
                 INNER JOIN {$this->wpdb->prefix}tm_departments d ON da.department_id = d.id
                 INNER JOIN {$this->wpdb->terms} t ON d.term_id = t.term_id
                 WHERE da.user_id = %d",
                $userId
            )
        );
    }

    public function getTicketCount($termId)
    {
        return (int) $this->wpdb->get_var(
            $this->wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->wpdb->term_relationships} tr
                 INNER JOIN {$this->wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                 WHERE tt.term_id = %d",
                $termId
            )
        );
    }

    public function getNextAgentRoundRobin($departmentId)
    {
        $agents = $this->getAgents($departmentId);
        if (empty($agents)) {
            return null;
        }

        $lastAssigned = (int) get_option("tm_last_assigned_dept_{$departmentId}", 0);
        $nextIndex = $lastAssigned % count($agents);
        update_option("tm_last_assigned_dept_{$departmentId}", $nextIndex + 1);

        return $agents[$nextIndex];
    }
}
