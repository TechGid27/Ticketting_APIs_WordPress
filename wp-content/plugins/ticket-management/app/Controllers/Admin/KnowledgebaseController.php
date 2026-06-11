<?php

namespace TicketManagement\Controllers\Admin;

use TicketManagement\Services\KnowledgebaseService;

class KnowledgebaseController
{
    private $kbService;
    private $config;

    public function __construct()
    {
        $this->kbService = new KnowledgebaseService();
        $this->config = include TM_PLUGIN_DIR . 'config/app.php';
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $articles = get_posts([
            'post_type' => $this->config['post_types']['kb_article'],
            'post_status' => 'any',
            'posts_per_page' => -1,
        ]);

        $categories = get_terms([
            'taxonomy' => $this->config['taxonomies']['kb_category'],
            'hide_empty' => false,
        ]);

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/knowledgebase/index.php';
        return ob_get_clean();
    }

    private function handlePost()
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_kb_action')) {
            wp_die(__('Security check failed.', 'ticket-management'));
        }

        $action = $_POST['tm_action'] ?? '';

        try {
            switch ($action) {
                case 'create':
                case 'update':
                    $data = [
                        'title' => $_POST['title'],
                        'content' => $_POST['content'],
                        'excerpt' => $_POST['excerpt'] ?? '',
                        'status' => $_POST['status'] ?? 'draft',
                        'category_ids' => $_POST['category_ids'] ?? [],
                    ];

                    if ($action === 'create') {
                        $this->kbService->create($data, get_current_user_id());
                    } else {
                        $this->kbService->update((int) $_POST['id'], $data);
                    }

                    wp_redirect(add_query_arg('message', 'saved', wp_get_referer()));
                    exit;

                case 'delete':
                    $this->kbService->delete((int) $_POST['id']);
                    wp_redirect(add_query_arg('message', 'deleted', wp_get_referer()));
                    exit;
            }
        } catch (\Exception $e) {
            wp_die($e->getMessage());
        }
    }
}
