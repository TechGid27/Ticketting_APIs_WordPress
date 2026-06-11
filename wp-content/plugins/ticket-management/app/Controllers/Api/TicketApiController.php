<?php

namespace TicketManagement\Controllers\Api;

use WP_REST_Request;
use WP_REST_Response;
use WP_Error;
use TicketManagement\Services\TicketService;
use TicketManagement\Services\WorkflowService;
use TicketManagement\Services\AssignmentService;

class TicketApiController
{
    private $ticketService;
    private $workflowService;
    private $assignmentService;

    public function __construct()
    {
        $this->ticketService = new TicketService();
        $this->workflowService = new WorkflowService();
        $this->assignmentService = new AssignmentService();
    }

    public function index(WP_REST_Request $request)
    {
        $params = $request->get_params();
        $page = (int) ($params['page'] ?? 1);
        $perPage = (int) ($params['per_page'] ?? 20);

        $repo = new \TicketManagement\Repositories\TicketRepository();
        $tickets = $repo->findAll([
            'status' => $params['status'] ?? '',
            'priority' => $params['priority'] ?? '',
            'search' => $params['search'] ?? '',
            'customer_id' => $params['customer_id'] ?? '',
            'assigned_to' => $params['assigned_to'] ?? '',
            'category_id' => $params['category_id'] ?? '',
            'limit' => $perPage,
            'offset' => ($page - 1) * $perPage,
        ]);

        $total = $repo->countAll([
            'status' => $params['status'] ?? '',
            'priority' => $params['priority'] ?? '',
        ]);

        return new WP_REST_Response([
            'data' => $tickets,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
        ], 200);
    }

    public function show(WP_REST_Request $request)
    {
        $id = (int) $request->get_param('id');
        $repo = new \TicketManagement\Repositories\TicketRepository();
        $ticket = $repo->findById($id);

        if (!$ticket) {
            return new WP_Error('not_found', __('Ticket not found.', 'ticket-management'), ['status' => 404]);
        }

        $ticket->meta = get_post_meta($ticket->post_id);
        $agentId = get_post_meta($ticket->post_id, 'tm_assigned_to', true);
        $ticket->assigned_to = $agentId ? get_userdata((int) $agentId) : null;

        return new WP_REST_Response($ticket, 200);
    }

    public function store(WP_REST_Request $request)
    {
        if (!is_user_logged_in()) {
            return new WP_Error('unauthorized', __('You must be logged in.', 'ticket-management'), ['status' => 401]);
        }

        try {
            $ticket = $this->ticketService->create([
                'title' => $request->get_param('title'),
                'description' => $request->get_param('description'),
                'priority' => $request->get_param('priority') ?? 'medium',
                'category_id' => $request->get_param('category_id'),
                'department_id' => $request->get_param('department_id'),
                'source' => 'api',
            ], get_current_user_id());

            return new WP_REST_Response($ticket, 201);
        } catch (\Exception $e) {
            return new WP_Error('creation_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function update(WP_REST_Request $request)
    {
        $id = (int) $request->get_param('id');

        try {
            $ticket = $this->ticketService->update($id, [
                'title' => $request->get_param('title'),
                'description' => $request->get_param('description'),
                'priority' => $request->get_param('priority'),
            ], get_current_user_id());

            return new WP_REST_Response($ticket, 200);
        } catch (\Exception $e) {
            return new WP_Error('update_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function destroy(WP_REST_Request $request)
    {
        $id = (int) $request->get_param('id');

        try {
            $this->ticketService->delete($id, get_current_user_id());
            return new WP_REST_Response(['deleted' => true], 200);
        } catch (\Exception $e) {
            return new WP_Error('delete_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function reply(WP_REST_Request $request)
    {
        $id = (int) $request->get_param('id');

        try {
            $commentId = $this->ticketService->reply(
                $id,
                get_current_user_id(),
                $request->get_param('message')
            );

            return new WP_REST_Response(['comment_id' => $commentId], 201);
        } catch (\Exception $e) {
            return new WP_Error('reply_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function updateStatus(WP_REST_Request $request)
    {
        $id = (int) $request->get_param('id');
        $newStatus = $request->get_param('status');

        $repo = new \TicketManagement\Repositories\TicketRepository();
        $ticket = $repo->findById($id);

        if (!$ticket) {
            return new WP_Error('not_found', __('Ticket not found.', 'ticket-management'), ['status' => 404]);
        }

        $post = get_post($ticket->post_id);
        $currentStatus = $post->post_status;

        try {
            $nextStatus = $this->workflowService->transition($currentStatus, $newStatus);
            wp_update_post(['ID' => $ticket->post_id, 'post_status' => $nextStatus]);

            $worklogRepo = new \TicketManagement\Repositories\WorklogRepository();
            $worklogRepo->log($id, get_current_user_id(), 'status_change',
                sprintf('Status changed from %s to %s', $currentStatus, $nextStatus),
                ['old' => $currentStatus, 'new' => $nextStatus]
            );

            return new WP_REST_Response(['status' => $nextStatus], 200);
        } catch (\Exception $e) {
            return new WP_Error('invalid_transition', $e->getMessage(), ['status' => 400]);
        }
    }

    public function assign(WP_REST_Request $request)
    {
        $id = (int) $request->get_param('id');
        $agentId = (int) $request->get_param('agent_id');

        try {
            $this->assignmentService->assign($id, $agentId);
            return new WP_REST_Response(['assigned' => true, 'agent_id' => $agentId], 200);
        } catch (\Exception $e) {
            return new WP_Error('assign_failed', $e->getMessage(), ['status' => 400]);
        }
    }
}
