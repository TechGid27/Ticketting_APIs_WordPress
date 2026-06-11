<?php

namespace TicketManagement\Controllers\Admin;

use TicketManagement\Services\TicketService;
use TicketManagement\Services\WorkflowService;
use TicketManagement\Services\CategoryService;
use TicketManagement\Services\DepartmentService;
use TicketManagement\Services\AssignmentService;
use TicketManagement\Repositories\WorklogRepository;

class TicketController
{
    private $ticketService;
    private $workflowService;
    private $categoryService;
    private $departmentService;
    private $assignmentService;
    private $worklogRepository;

    public function __construct()
    {
        $this->ticketService = new TicketService();
        $this->workflowService = new WorkflowService();
        $this->categoryService = new CategoryService();
        $this->departmentService = new DepartmentService();
        $this->assignmentService = new AssignmentService();
        $this->worklogRepository = new WorklogRepository();
    }

    public function index()
    {
        $page = isset($_GET['paged']) ? max(1, (int) $_GET['paged']) : 1;
        $perPage = 20;
        $status = $_GET['status'] ?? '';
        $priority = $_GET['priority'] ?? '';
        $departmentId = $_GET['department_id'] ?? '';

        $tickets = $this->ticketService->search('', $page, $perPage, $departmentId, $status, $priority);
        $statuses = $this->workflowService->getAllStatuses();
        $priorities = $this->workflowService->getPriorities();
        $categories = $this->categoryService->getFlat();
        $departments = $this->departmentService->getAll();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/tickets/index.php';
        return ob_get_clean();
    }

    public function myTickets()
    {
        $userId = get_current_user_id();
        $page = isset($_GET['paged']) ? max(1, (int) $_GET['paged']) : 1;
        $perPage = 20;
        $status = $_GET['status'] ?? '';
        $priority = $_GET['priority'] ?? '';
        $departmentId = $_GET['department_id'] ?? '';

        $tickets = $this->ticketService->search('', $page, $perPage, $departmentId, $status, $priority, $userId);
        $statuses = $this->workflowService->getAllStatuses();
        $priorities = $this->workflowService->getPriorities();
        $departments = $this->departmentService->getAll();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/tickets/my-tickets.php';
        return ob_get_clean();
    }

    public function acceptRequests()
    {
        $message = '';
        $departmentId = $_GET['department_id'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ticketId = (int) ($_POST['ticket_id'] ?? 0);
            if ($ticketId && isset($_POST['tm_accept_ticket'])) {
                $message = $this->handleTransition($ticketId, 'on_hold', 'accept');
            } elseif ($ticketId && isset($_POST['tm_deny_ticket'])) {
                $message = $this->handleDeny($ticketId);
            } elseif ($ticketId && isset($_POST['tm_close_ticket'])) {
                $message = $this->handleTransition($ticketId, 'closed', 'close');
            }
        }

        $pendingTickets = $this->ticketService->search('', 1, 999, $departmentId, 'in_progress', '');
        $resolvedTickets = $this->ticketService->search('', 1, 999, $departmentId, 'resolved', '');
        $statuses = $this->workflowService->getAllStatuses();
        $priorities = $this->workflowService->getPriorities();
        $departments = $this->departmentService->getAll();

        $pendingMeta = $this->buildTicketMeta($pendingTickets);
        $resolvedMeta = $this->buildTicketMeta($resolvedTickets);
        $pendingCount = count($pendingTickets);
        $resolvedCount = count($resolvedTickets);

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/tickets/accept-requests.php';
        return ob_get_clean();
    }

    private function buildTicketMeta($tickets)
    {
        $meta = [];
        foreach ($tickets as $ticket) {
            $assignedTo = get_post_meta($ticket->post_id, 'tm_assigned_to', true);
            $agentName = $assignedTo ? get_the_author_meta('display_name', $assignedTo) : '—';

            $deptTerms = wp_get_object_terms($ticket->post_id, 'tm_ticket_department');
            if (!empty($deptTerms) && !is_wp_error($deptTerms)) {
                $deptName = $deptTerms[0]->name;
            } elseif ($assignedTo) {
                $agentDepts = $this->departmentService->getAgentDepartments($assignedTo);
                $deptName = !empty($agentDepts) ? $agentDepts[0]->name : '—';
            } else {
                $deptName = '—';
            }

            $meta[$ticket->id] = [
                'agent_name' => $agentName,
                'dept_name' => $deptName,
                'assigned_to' => $assignedTo,
            ];
        }
        return $meta;
    }

    private function handleDeny($ticketId)
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_deny')) {
            return '<div class="notice notice-error"><p>' . esc_html__('Security check failed.', 'ticket-management') . '</p></div>';
        }

        if (!current_user_can('tm_manage_tickets')) {
            return '<div class="notice notice-error"><p>' . esc_html__('Permission denied.', 'ticket-management') . '</p></div>';
        }

        $ticket = $this->ticketService->findById($ticketId);
        if (!$ticket) {
            return '<div class="notice notice-error"><p>' . esc_html__('Ticket not found.', 'ticket-management') . '</p></div>';
        }

        wp_update_post(['ID' => $ticket->post_id, 'post_status' => 'new']);
        delete_post_meta($ticket->post_id, 'tm_assigned_to');
        $this->worklogRepository->log(
            $ticketId, get_current_user_id(), 'status_change',
            'Request denied — returned to New'
        );

        return '<div class="notice notice-success is-dismissible"><p>' .
            esc_html__('Ticket denied and returned to New status.', 'ticket-management') .
            '</p></div>';
    }

    public function create()
    {
        if (!current_user_can('tm_manage_tickets')) {
            return '<div class="wrap tm-wrap"><div class="notice notice-error"><p>' .
                esc_html__('Permission denied.', 'ticket-management') . '</p></div></div>';
        }

        $categories = $this->categoryService->getFlat();
        $priorities = $this->workflowService->getPriorities();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/tickets/create.php';
        return ob_get_clean();
    }

    public function edit()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $ticket = $this->ticketService->findById($id);
        $statuses = $this->workflowService->getAllStatuses();
        $priorities = $this->workflowService->getPriorities();
        $categories = $this->categoryService->getFlat();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/tickets/edit.php';
        return ob_get_clean();
    }

    public function show()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $message = '';
        $backPage = $_GET['back'] ?? 'tm-tickets';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['tm_get_ticket'])) {
                $message = $this->handleGetTicket($id);
            } elseif (isset($_POST['tm_accept'])) {
                $message = $this->handleTransition($id, 'on_hold', 'accept');
            } elseif (isset($_POST['tm_resolve'])) {
                $message = $this->handleTransition($id, 'resolved', 'resolve');
            } elseif (isset($_POST['tm_close'])) {
                $message = $this->handleTransition($id, 'closed', 'close');
            }
        }

        try {
            $ticket = $this->ticketService->findById($id);
        } catch (\Throwable $e) {
            $ticket = null;
            $message = '<div class="notice notice-error"><p>' . esc_html($e->getMessage()) . '</p></div>';
        }

        $assignedTo = $ticket ? get_post_meta($ticket->post_id, 'tm_assigned_to', true) : null;
        $assignedUser = $assignedTo ? get_userdata($assignedTo) : null;
        $statuses = $this->workflowService->getAllStatuses();
        $priorities = $this->workflowService->getPriorities();

        $deptTerms = $ticket ? wp_get_object_terms($ticket->post_id, 'tm_ticket_department') : [];
        $deptName = !empty($deptTerms) ? $deptTerms[0]->name : null;

        $catTerms = $ticket ? wp_get_object_terms($ticket->post_id, 'tm_ticket_category') : [];
        $catName = !empty($catTerms) ? $catTerms[0]->name : null;

        $isAdmin = current_user_can('tm_manage_tickets');
        $isAssignedAgent = $assignedTo && (int) $assignedTo === get_current_user_id();

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/tickets/show.php';
        return ob_get_clean();
    }

    private function userInTicketDepartment($ticket, $userId)
    {
        $deptTerms = wp_get_object_terms($ticket->post_id, 'tm_ticket_department');
        if (empty($deptTerms)) {
            return true;
        }

        $deptTermId = $deptTerms[0]->term_id;
        $dept = $this->departmentService->getAll(false);
        foreach ($dept as $d) {
            if ((int) $d->term_id === (int) $deptTermId) {
                $agentDepts = $this->departmentService->getAgentDepartments($userId);
                foreach ($agentDepts as $ad) {
                    if ((int) $ad->id === (int) $d->id) {
                        return true;
                    }
                }
                break;
            }
        }
        return false;
    }

    private function handleGetTicket($ticketId)
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_get_ticket')) {
            return '<div class="notice notice-error"><p>' . esc_html__('Security check failed.', 'ticket-management') . '</p></div>';
        }

        $userId = get_current_user_id();
        if (!$userId) {
            return '<div class="notice notice-error"><p>' . esc_html__('You must be logged in.', 'ticket-management') . '</p></div>';
        }

        $ticket = $this->ticketService->findById($ticketId);
        if (!$ticket) {
            return '<div class="notice notice-error"><p>' . esc_html__('Ticket not found.', 'ticket-management') . '</p></div>';
        }

        if (!$this->userInTicketDepartment($ticket, $userId)) {
            return '<div class="notice notice-error"><p>' .
                esc_html__('You are not assigned to this ticket\'s department.', 'ticket-management') .
                '</p></div>';
        }

        $alreadyAssigned = get_post_meta($ticket->post_id, 'tm_assigned_to', true);
        if (!empty($alreadyAssigned)) {
            return '<div class="notice notice-warning"><p>' . esc_html__('This ticket is already taken.', 'ticket-management') . '</p></div>';
        }

        $this->assignmentService->assign($ticketId, $userId);
        wp_update_post(['ID' => $ticket->post_id, 'post_status' => 'in_progress']);
        $this->worklogRepository->log($ticketId, $userId, 'status_change', 'Ticket picked up — In Progress');

        return '<div class="notice notice-success is-dismissible"><p>' .
            esc_html__('Ticket picked up! Status set to In Progress.', 'ticket-management') .
            '</p></div>';
    }

    private function handleTransition($ticketId, $targetStatus, $action)
    {
        $nonceAction = 'tm_' . $action;
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', $nonceAction)) {
            return '<div class="notice notice-error"><p>' . esc_html__('Security check failed.', 'ticket-management') . '</p></div>';
        }

        $userId = get_current_user_id();
        if (!$userId) {
            return '<div class="notice notice-error"><p>' . esc_html__('You must be logged in.', 'ticket-management') . '</p></div>';
        }

        $ticket = $this->ticketService->findById($ticketId);
        if (!$ticket) {
            return '<div class="notice notice-error"><p>' . esc_html__('Ticket not found.', 'ticket-management') . '</p></div>';
        }

        $currentStatus = $ticket->post_status;
        if (!$this->workflowService->canTransition($currentStatus, $targetStatus)) {
            return '<div class="notice notice-error"><p>' .
                sprintf(
                    esc_html__('Cannot move from "%s" to "%s".', 'ticket-management'),
                    $this->workflowService->getStatusLabel($currentStatus),
                    $this->workflowService->getStatusLabel($targetStatus)
                ) .
                '</p></div>';
        }

        $isAdmin = current_user_can('tm_manage_tickets');
        $assignedTo = (int) get_post_meta($ticket->post_id, 'tm_assigned_to', true);

        if ($action === 'resolve') {
            if (!$assignedTo) {
                return '<div class="notice notice-error"><p>' .
                    esc_html__('No agent assigned to this ticket.', 'ticket-management') .
                    '</p></div>';
            }
            if ($userId !== $assignedTo) {
                return '<div class="notice notice-error"><p>' .
                    esc_html__('Only the assigned agent can resolve this ticket.', 'ticket-management') .
                    '</p></div>';
            }
        }

        if (($action === 'accept' || $action === 'close') && !$isAdmin) {
            return '<div class="notice notice-error"><p>' .
                esc_html__('Only admins can perform this action.', 'ticket-management') .
                '</p></div>';
        }

        wp_update_post(['ID' => $ticket->post_id, 'post_status' => $targetStatus]);
        $this->worklogRepository->log(
            $ticketId, $userId, 'status_change',
            sprintf('Status changed to %s', $this->workflowService->getStatusLabel($targetStatus))
        );

        $labels = [
            'on_hold' => __('Ticket accepted and placed On Hold.', 'ticket-management'),
            'resolved' => __('Ticket marked as Resolved.', 'ticket-management'),
            'closed' => __('Ticket Closed.', 'ticket-management'),
        ];

        return '<div class="notice notice-success is-dismissible"><p>' .
            ($labels[$targetStatus] ?? esc_html__('Status updated.', 'ticket-management')) .
            '</p></div>';
    }
}
