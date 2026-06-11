<?php

namespace TicketManagement\Controllers\Frontend;

use TicketManagement\Services\KnowledgebaseService;

class KnowledgebaseController
{
    private $kbService;

    public function __construct()
    {
        $this->kbService = new KnowledgebaseService();
    }

    public function index($atts = [])
    {
        $categoryId = isset($_GET['kb_category']) ? (int) $_GET['kb_category'] : null;
        $page = isset($_GET['kb_page']) ? max(1, (int) $_GET['kb_page']) : 1;

        $query = $categoryId
            ? $this->kbService->getByCategory($categoryId, $page)
            : new \WP_Query([
                'post_type' => 'tm_kb_article',
                'post_status' => 'publish',
                'posts_per_page' => 10,
                'paged' => $page,
            ]);

        $config = include TM_PLUGIN_DIR . 'config/app.php';
        $categories = get_terms([
            'taxonomy' => $config['taxonomies']['kb_category'],
            'hide_empty' => true,
        ]);

        $popular = $this->kbService->getPopular();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/frontend/knowledgebase/index.php';
        return ob_get_clean();
    }

    public function search($atts = [])
    {
        $query = $_GET['kb_search'] ?? '';
        $categoryId = isset($_GET['kb_category']) ? (int) $_GET['kb_category'] : null;
        $page = isset($_GET['kb_page']) ? max(1, (int) $_GET['kb_page']) : 1;

        $results = !empty($query)
            ? $this->kbService->search($query, $categoryId, $page)
            : new \WP_Query(['post_type' => 'tm_kb_article', 'post_status' => 'publish', 'posts_per_page' => 0]);

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/frontend/knowledgebase/search.php';
        return ob_get_clean();
    }
}
