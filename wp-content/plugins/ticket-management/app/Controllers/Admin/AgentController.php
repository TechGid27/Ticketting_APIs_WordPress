<?php

namespace TicketManagement\Controllers\Admin;

use TicketManagement\Repositories\AgentRepository;
use TicketManagement\Services\DepartmentService;

class AgentController
{
    private $agentRepository;
    private $departmentService;

    public function __construct()
    {
        $this->agentRepository = new AgentRepository();
        $this->departmentService = new DepartmentService();
    }

    public function index()
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tm_assign_agent'])) {
            $message = $this->handleAssign();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tm_remove_agent'])) {
            $message = $this->handleRemove();
        }

        $agents = $this->agentRepository->findAll();
        $departments = $this->departmentService->getAll();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/agents/index.php';
        return ob_get_clean();
    }

    private function handleAssign()
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_agent_action')) {
            return '<div class="notice notice-error"><p>' . esc_html__('Security check failed.', 'ticket-management') . '</p></div>';
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $departmentId = (int) ($_POST['department_id'] ?? 0);

        if (!$userId || !$departmentId) {
            return '<div class="notice notice-error"><p>' . esc_html__('Select both user and department.', 'ticket-management') . '</p></div>';
        }

        $user = get_userdata($userId);
        $dept = $this->departmentService->getById($departmentId);

        try {
            $this->departmentService->assignAgent($departmentId, $userId);
            return '<div class="notice notice-success is-dismissible"><p>' .
                sprintf(__('%s assigned to %s.', 'ticket-management'), $user->display_name, $dept->name) .
                '</p></div>';
        } catch (\Throwable $e) {
            return '<div class="notice notice-error"><p>' . esc_html($e->getMessage()) . '</p></div>';
        }
    }

    private function handleRemove()
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_agent_action')) {
            return '<div class="notice notice-error"><p>' . esc_html__('Security check failed.', 'ticket-management') . '</p></div>';
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $departmentId = (int) ($_POST['department_id'] ?? 0);

        if (!$userId || !$departmentId) {
            return '<div class="notice notice-error"><p>' . esc_html__('Invalid request.', 'ticket-management') . '</p></div>';
        }

        $this->departmentService->removeAgent($departmentId, $userId);
        return '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Agent removed from department.', 'ticket-management') . '</p></div>';
    }
}
