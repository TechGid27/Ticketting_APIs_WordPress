<?php

namespace TicketManagement\Services;

class KnowledgebaseService
{
    private $postType;

    public function __construct()
    {
        $config = include TM_PLUGIN_DIR . 'config/app.php';
        $this->postType = $config['post_types']['kb_article'];
    }

    public function create($data, $userId)
    {
        $postId = wp_insert_post([
            'post_title' => sanitize_text_field($data['title']),
            'post_content' => wp_kses_post($data['content']),
            'post_excerpt' => sanitize_text_field($data['excerpt'] ?? ''),
            'post_status' => $data['status'] ?? 'draft',
            'post_type' => $this->postType,
            'post_author' => $userId,
        ]);

        if (is_wp_error($postId)) {
            throw new \RuntimeException($postId->get_error_message());
        }

        if (!empty($data['category_ids'])) {
            $config = include TM_PLUGIN_DIR . 'config/app.php';
            wp_set_object_terms($postId, $data['category_ids'], $config['taxonomies']['kb_category']);
        }

        return get_post($postId);
    }

    public function update($id, $data)
    {
        $post = get_post($id);
        if (!$post || $post->post_type !== $this->postType) {
            throw new \TicketManagement\Exceptions\TicketNotFoundException(__('Article not found.', 'ticket-management'));
        }

        $postData = ['ID' => $id];
        if (isset($data['title'])) {
            $postData['post_title'] = sanitize_text_field($data['title']);
        }
        if (isset($data['content'])) {
            $postData['post_content'] = wp_kses_post($data['content']);
        }
        if (isset($data['excerpt'])) {
            $postData['post_excerpt'] = sanitize_text_field($data['excerpt']);
        }
        if (isset($data['status'])) {
            $postData['post_status'] = $data['status'];
        }

        wp_update_post($postData);

        if (isset($data['category_ids'])) {
            $config = include TM_PLUGIN_DIR . 'config/app.php';
            wp_set_object_terms($id, $data['category_ids'], $config['taxonomies']['kb_category']);
        }

        return get_post($id);
    }

    public function delete($id)
    {
        return wp_delete_post($id, true);
    }

    public function search($query, $categoryId = null, $page = 1, $perPage = 10)
    {
        $args = [
            'post_type' => $this->postType,
            'post_status' => 'publish',
            's' => $query,
            'posts_per_page' => $perPage,
            'paged' => $page,
        ];

        if ($categoryId) {
            $config = include TM_PLUGIN_DIR . 'config/app.php';
            $args['tax_query'] = [
                [
                    'taxonomy' => $config['taxonomies']['kb_category'],
                    'field' => 'term_id',
                    'terms' => (int) $categoryId,
                ],
            ];
        }

        return new \WP_Query($args);
    }

    public function getByCategory($categoryId, $page = 1, $perPage = 10)
    {
        $config = include TM_PLUGIN_DIR . 'config/app.php';

        return new \WP_Query([
            'post_type' => $this->postType,
            'post_status' => 'publish',
            'posts_per_page' => $perPage,
            'paged' => $page,
            'tax_query' => [
                [
                    'taxonomy' => $config['taxonomies']['kb_category'],
                    'field' => 'term_id',
                    'terms' => (int) $categoryId,
                ],
            ],
        ]);
    }

    public function getPopular($limit = 5)
    {
        return get_posts([
            'post_type' => $this->postType,
            'post_status' => 'publish',
            'posts_per_page' => $limit,
            'meta_key' => 'tm_kb_views',
            'orderby' => 'meta_value_num',
            'order' => 'DESC',
        ]);
    }

    public function recordView($postId)
    {
        $views = (int) get_post_meta($postId, 'tm_kb_views', true);
        update_post_meta($postId, 'tm_kb_views', $views + 1);
    }
}
