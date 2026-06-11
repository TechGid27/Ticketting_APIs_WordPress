<?php

namespace TicketManagement\Repositories;

class CategoryRepository
{
    private $wpdb;
    private $table;
    private $taxonomy;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $config = include TM_PLUGIN_DIR . 'config/app.php';
        $this->table = $this->wpdb->prefix . $config['tables']['categories'];
        $this->taxonomy = $config['taxonomies']['ticket_category'];
    }

    public function findById($id)
    {
        $category = $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT c.*, t.name, t.slug, tt.description, tt.parent
                 FROM {$this->table} c
                 INNER JOIN {$this->wpdb->terms} t ON c.term_id = t.term_id
                 INNER JOIN {$this->wpdb->term_taxonomy} tt ON t.term_id = tt.term_id AND tt.taxonomy = %s
                 WHERE c.id = %d",
                $this->taxonomy,
                $id
            )
        );

        if ($category) {
            $category->ticket_count = $this->getTicketCount($category->term_id);
        }

        return $category;
    }

    public function findByTermId($termId)
    {
        return $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT c.*, t.name, t.slug, tt.description, tt.parent
                 FROM {$this->table} c
                 INNER JOIN {$this->wpdb->terms} t ON c.term_id = t.term_id
                 INNER JOIN {$this->wpdb->term_taxonomy} tt ON t.term_id = tt.term_id AND tt.taxonomy = %s
                 WHERE c.term_id = %d",
                $this->taxonomy,
                $termId
            )
        );
    }

    public function findAll($args = [])
    {
        $defaults = [
            'department_id' => null,
            'active_only' => true,
            'orderby' => 'c.sort_order',
            'order' => 'ASC',
        ];
        $args = wp_parse_args($args, $defaults);

        $where = ['1=1'];
        $params = [];

        if ($args['department_id'] !== null) {
            $where[] = 'c.department_id = %d';
            $params[] = (int) $args['department_id'];
        }

        if ($args['active_only']) {
            $where[] = 'c.is_active = 1';
        }

        $sql = "SELECT c.*, t.name, t.slug, tt.description, tt.parent
                FROM {$this->table} c
                INNER JOIN {$this->wpdb->terms} t ON c.term_id = t.term_id
                INNER JOIN {$this->wpdb->term_taxonomy} tt ON t.term_id = tt.term_id AND tt.taxonomy = '{$this->taxonomy}'
                WHERE " . implode(' AND ', $where) . "
                ORDER BY {$args['orderby']} {$args['order']}";

        if (!empty($params)) {
            $sql = $this->wpdb->prepare($sql, $params);
        }

        $categories = $this->wpdb->get_results($sql);

        foreach ($categories as $category) {
            $category->ticket_count = $this->getTicketCount($category->term_id);
        }

        return $categories;
    }

    public function getTree($departmentId = null)
    {
        $categories = $this->findAll(['department_id' => $departmentId]);
        return $this->buildTree($categories);
    }

    private function buildTree($categories, $parentId = 0)
    {
        $tree = [];

        foreach ($categories as $category) {
            if ((int) $category->parent === $parentId) {
                $children = $this->buildTree($categories, $category->term_id);
                if (!empty($children)) {
                    $category->children = $children;
                }
                $tree[] = $category;
            }
        }

        return $tree;
    }

    public function create($data)
    {
        $term = wp_insert_term(
            $data['name'],
            $this->taxonomy,
            [
                'slug' => $data['slug'] ?? '',
                'description' => $data['description'] ?? '',
                'parent' => $data['parent'] ?? 0,
            ]
        );

        if (is_wp_error($term)) {
            return false;
        }

        $inserted = $this->wpdb->insert($this->table, [
            'term_id' => $term['term_id'],
            'department_id' => !empty($data['department_id']) ? (int) $data['department_id'] : null,
            'color' => $data['color'] ?? '#3b82f6',
            'icon' => $data['icon'] ?? '',
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => (int) ($data['is_active'] ?? 1),
        ]);

        if ($inserted === false) {
            return false;
        }

        return $this->wpdb->insert_id;
    }

    public function update($id, $data)
    {
        $category = $this->findById($id);
        if (!$category) {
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
        if (isset($data['parent'])) {
            $termData['parent'] = $data['parent'];
        }

        if (!empty($termData)) {
            wp_update_term($category->term_id, $this->taxonomy, $termData);
        }

        $customData = [];
        if (isset($data['department_id'])) {
            $customData['department_id'] = $data['department_id'];
        }
        if (isset($data['color'])) {
            $customData['color'] = $data['color'];
        }
        if (isset($data['icon'])) {
            $customData['icon'] = $data['icon'];
        }
        if (isset($data['sort_order'])) {
            $customData['sort_order'] = (int) $data['sort_order'];
        }
        if (isset($data['is_active'])) {
            $customData['is_active'] = (int) $data['is_active'];
        }

        if (!empty($customData)) {
            $this->wpdb->update($this->table, $customData, ['id' => $id]);
        }

        return true;
    }

    public function delete($id)
    {
        $category = $this->findById($id);
        if (!$category) {
            return false;
        }

        $this->wpdb->delete($this->table, ['id' => $id]);
        wp_delete_term($category->term_id, $this->taxonomy);

        return true;
    }

    public function getTicketCount($termId)
    {
        $counts = $this->wpdb->get_var(
            $this->wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->wpdb->term_relationships} tr
                 INNER JOIN {$this->wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                 WHERE tt.term_id = %d",
                $termId
            )
        );

        return (int) $counts;
    }

    public function getByDepartment($departmentId)
    {
        return $this->findAll(['department_id' => $departmentId]);
    }

    public function reorder($categoryIds)
    {
        foreach ($categoryIds as $index => $id) {
            $this->wpdb->update(
                $this->table,
                ['sort_order' => $index],
                ['id' => (int) $id]
            );
        }
        return true;
    }
}
