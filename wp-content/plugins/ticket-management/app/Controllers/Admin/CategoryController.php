<?php

namespace TicketManagement\Controllers\Admin;

use TicketManagement\Services\CategoryService;
use TicketManagement\Services\DepartmentService;

class CategoryController
{
    private $categoryService;
    private $departmentService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
        $this->departmentService = new DepartmentService();
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $categories = $this->categoryService->getTree();
        $departments = $this->departmentService->getAll();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/categories/index.php';
        return ob_get_clean();
    }

    private function handlePost()
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_category_action')) {
            wp_die(__('Security check failed.', 'ticket-management'));
        }

        $action = $_POST['tm_action'] ?? '';

        try {
            switch ($action) {
                case 'create':
                    $this->categoryService->create([
                        'name' => $_POST['name'],
                        'slug' => $_POST['slug'] ?? '',
                        'description' => $_POST['description'] ?? '',
                        'parent' => (int) ($_POST['parent'] ?? 0),
                        'department_id' => !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null,
                        'color' => $_POST['color'] ?? '#3b82f6',
                    ]);
                    wp_redirect(add_query_arg('message', 'created', wp_get_referer()));
                    exit;

                case 'update':
                    $this->categoryService->update((int) $_POST['id'], [
                        'name' => $_POST['name'],
                        'slug' => $_POST['slug'] ?? '',
                        'description' => $_POST['description'] ?? '',
                        'parent' => (int) ($_POST['parent'] ?? 0),
                        'department_id' => !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null,
                        'color' => $_POST['color'] ?? '#3b82f6',
                    ]);
                    wp_redirect(add_query_arg('message', 'updated', wp_get_referer()));
                    exit;

                case 'delete':
                    $this->categoryService->delete((int) $_POST['id']);
                    wp_redirect(add_query_arg('message', 'deleted', wp_get_referer()));
                    exit;

                case 'reorder':
                    $this->categoryService->reorder($_POST['category_ids'] ?? []);
                    wp_send_json_success();
                    break;
            }
        } catch (\Exception $e) {
            wp_die($e->getMessage());
        }
    }
}
