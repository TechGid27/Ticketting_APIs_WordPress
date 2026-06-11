<?php

namespace TicketManagement\Controllers\Admin;

use TicketManagement\Services\DepartmentService;

class DepartmentController
{
    private $departmentService;

    public function __construct()
    {
        $this->departmentService = new DepartmentService();
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $departments = $this->departmentService->getAll(false);

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/departments/index.php';
        return ob_get_clean();
    }

    private function handlePost()
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_department_action')) {
            wp_die(__('Security check failed.', 'ticket-management'));
        }

        $action = $_POST['tm_action'] ?? '';

        try {
            switch ($action) {
                case 'create':
                    $this->departmentService->create([
                        'name' => $_POST['name'],
                        'slug' => $_POST['slug'] ?? '',
                        'description' => $_POST['description'] ?? '',
                        'email' => $_POST['email'] ?? '',
                        'color' => $_POST['color'] ?? '#6b7280',
                        'auto_assign' => (int) ($_POST['auto_assign'] ?? 1),
                        'assign_strategy' => $_POST['assign_strategy'] ?? 'round_robin',
                        'agent_ids' => $_POST['agent_ids'] ?? [],
                    ]);
                    wp_redirect(add_query_arg('message', 'created', wp_get_referer()));
                    exit;

                case 'update':
                    $this->departmentService->update((int) $_POST['id'], [
                        'name' => $_POST['name'],
                        'description' => $_POST['description'] ?? '',
                        'email' => $_POST['email'] ?? '',
                        'color' => $_POST['color'] ?? '#6b7280',
                        'auto_assign' => (int) ($_POST['auto_assign'] ?? 1),
                        'assign_strategy' => $_POST['assign_strategy'] ?? 'round_robin',
                        'agent_ids' => $_POST['agent_ids'] ?? [],
                    ]);
                    wp_redirect(add_query_arg('message', 'updated', wp_get_referer()));
                    exit;

                case 'delete':
                    $this->departmentService->delete((int) $_POST['id']);
                    wp_redirect(add_query_arg('message', 'deleted', wp_get_referer()));
                    exit;
            }
        } catch (\Exception $e) {
            wp_die($e->getMessage());
        }
    }
}
