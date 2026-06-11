<?php

namespace TicketManagement\Controllers\Frontend;

use TicketManagement\Services\TicketService;
use TicketManagement\Services\CategoryService;
use TicketManagement\Services\DepartmentService;
use TicketManagement\Services\WorkflowService;

class TicketController
{
    private $ticketService;
    private $categoryService;
    private $departmentService;
    private $workflowService;

    public function __construct()
    {
        $this->ticketService = new TicketService();
        $this->categoryService = new CategoryService();
        $this->departmentService = new DepartmentService();
        $this->workflowService = new WorkflowService();
    }

    public function submitForm($atts = [])
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tm_submit_ticket'])) {
            return $this->handleSubmission();
        }

        $categories = $this->categoryService->getFlat();
        $departments = $this->departmentService->getAll();
        $priorities = $this->workflowService->getPriorities();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/frontend/tickets/submit.php';
        return ob_get_clean();
    }

    private function handleSubmission()
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_submit_ticket')) {
            return '<div class="tm-error">' . __('Security check failed.', 'ticket-management') . '</div>';
        }

        if (!is_user_logged_in()) {
            return '<div class="tm-error">' . __('You must be logged in to submit a ticket.', 'ticket-management') . '</div>';
        }

        try {
            $ticket = $this->ticketService->create([
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'priority' => $_POST['priority'] ?? 'medium',
                'category_id' => !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null,
                'department_id' => !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null,
            ], get_current_user_id());

            return '<div class="tm-success">' .
                sprintf(__('Ticket created! Your reference: %s', 'ticket-management'), $ticket->ticket_key) .
                '</div>';
        } catch (\Exception $e) {
            return '<div class="tm-error">' . esc_html($e->getMessage()) . '</div>';
        }
    }

    public function myTickets($atts = [])
    {
        if (!is_user_logged_in()) {
            return '<p>' . __('Please log in to view your tickets.', 'ticket-management') . '</p>';
        }

        $page = isset($_GET['tm_page']) ? max(1, (int) $_GET['tm_page']) : 1;
        $perPage = 10;
        $status = $_GET['status'] ?? '';

        $args = [
            'customer_id' => get_current_user_id(),
            'status' => $status,
            'limit' => $perPage,
            'offset' => ($page - 1) * $perPage,
        ];

        $tickets = $this->ticketService->search('', 1, -1); // will need proper customer filtering
        $statuses = $this->workflowService->getAllStatuses();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/frontend/tickets/list.php';
        return ob_get_clean();
    }

    public function ticketDetail($atts = [])
    {
        if (!is_user_logged_in()) {
            return '<p>' . __('Please log in.', 'ticket-management') . '</p>';
        }

        $key = $_GET['ticket_key'] ?? '';

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/frontend/tickets/detail.php';
        return ob_get_clean();
    }

    public function stats($atts = [])
    {
        $stats = is_user_logged_in()
            ? $this->ticketService->getCustomerStats(get_current_user_id())
            : null;

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/frontend/tickets/stats.php';
        return ob_get_clean();
    }
}
