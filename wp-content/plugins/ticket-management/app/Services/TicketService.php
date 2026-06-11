<?php

namespace TicketManagement\Services;

use TicketManagement\Repositories\TicketRepository;
use TicketManagement\Repositories\WorklogRepository;

class TicketService
{
    private $ticketRepository;
    private $worklogRepository;
    private $categoryService;
    private $assignmentService;
    private $workflowService;
    private $notificationService;

    public function __construct()
    {
        $this->ticketRepository = new TicketRepository();
        $this->worklogRepository = new WorklogRepository();
        $this->categoryService = new CategoryService();
        $this->assignmentService = new AssignmentService();
        $this->workflowService = new WorkflowService();
        $this->notificationService = new NotificationService();
    }

    public function create($data, $userId)
    {
        $config = include TM_PLUGIN_DIR . 'config/app.php';

        $postId = wp_insert_post([
            'post_title' => sanitize_text_field($data['title']),
            'post_content' => wp_kses_post($data['description'] ?? ''),
            'post_status' => $this->workflowService->getDefaultStatus(),
            'post_type' => $config['post_types']['ticket'],
            'post_author' => $userId,
        ]);

        if (is_wp_error($postId)) {
            throw new \RuntimeException($postId->get_error_message());
        }

        $ticketKey = $this->generateTicketKey($postId);

        if (!empty($data['category_id'])) {
            $this->categoryService->validateCategory($data['category_id']);
            wp_set_object_terms($postId, (int) $data['category_id'], $config['taxonomies']['ticket_category']);
        }

        if (!empty($data['department_id'])) {
            wp_set_object_terms($postId, (int) $data['department_id'], $config['taxonomies']['ticket_department']);
        }

        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

        $ticketId = $this->ticketRepository->create([
            'post_id' => $postId,
            'ticket_key' => $ticketKey,
            'priority' => $data['priority'] ?? 'medium',
            'source' => $data['source'] ?? 'web',
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        update_post_meta($postId, 'tm_ticket_id', $ticketId);
        update_post_meta($postId, 'tm_ticket_key', $ticketKey);

        $this->worklogRepository->log($ticketId, $userId, 'created', 'Ticket created');

        $ticket = $this->ticketRepository->findById($ticketId);
        $this->notificationService->notifyTicketCreated($ticket);

        return $ticket;
    }

    public function findById($id)
    {
        $ticket = $this->ticketRepository->findById($id);
        if (!$ticket) {
            throw new \TicketManagement\Exceptions\TicketNotFoundException("Ticket #{$id} not found");
        }
        if ($ticket->post_id) {
            $post = get_post($ticket->post_id);
            if ($post) {
                $ticket->post_title = $post->post_title;
                $ticket->post_status = $post->post_status;
                $ticket->post_author = $post->post_author;
                $ticket->date_created = $post->post_date;
                $ticket->title = $post->post_title;
                $ticket->description = $post->post_content;
                $ticket->customer_name = get_the_author_meta('display_name', $post->post_author);
            }
        }
        return $ticket;
    }

    public function update($id, $data, $userId)
    {
        $ticket = $this->ticketRepository->findById($id);
        if (!$ticket) {
            throw new \TicketManagement\Exceptions\TicketNotFoundException("Ticket #{$id} not found");
        }

        $postData = [];
        if (isset($data['title'])) {
            $postData['post_title'] = sanitize_text_field($data['title']);
        }
        if (isset($data['description'])) {
            $postData['post_content'] = wp_kses_post($data['description']);
        }

        if (!empty($postData)) {
            wp_update_post(array_merge(['ID' => $ticket->post_id], $postData));
        }

        $ticketData = [];
        if (isset($data['priority'])) {
            $ticketData['priority'] = sanitize_text_field($data['priority']);
        }

        if (!empty($ticketData)) {
            $this->ticketRepository->update($id, $ticketData);
        }

        if (isset($data['category_id'])) {
            $config = include TM_PLUGIN_DIR . 'config/app.php';
            wp_set_object_terms($ticket->post_id, (int) $data['category_id'], $config['taxonomies']['ticket_category']);
        }

        $this->worklogRepository->log($id, $userId, 'updated', 'Ticket updated');

        return $this->ticketRepository->findById($id);
    }

    public function delete($id, $userId)
    {
        $ticket = $this->ticketRepository->findById($id);
        if (!$ticket) {
            throw new \TicketManagement\Exceptions\TicketNotFoundException("Ticket #{$id} not found");
        }

        $this->worklogRepository->deleteByTicket($id);
        $this->ticketRepository->delete($id);
        wp_delete_post($ticket->post_id, true);

        return true;
    }

    public function reply($id, $userId, $message)
    {
        $ticket = $this->ticketRepository->findById($id);
        if (!$ticket) {
            throw new \TicketManagement\Exceptions\TicketNotFoundException("Ticket #{$id} not found");
        }

        $commentId = wp_insert_comment([
            'comment_post_ID' => $ticket->post_id,
            'user_id' => $userId,
            'comment_content' => wp_kses_post($message),
            'comment_type' => 'ticket_reply',
            'comment_approved' => 1,
        ]);

        $this->worklogRepository->log($id, $userId, 'replied', 'Reply added to ticket');

        $user = get_userdata($userId);
        $ticket->recent_reply = [
            'id' => $commentId,
            'user' => $user ? $user->display_name : 'Unknown',
            'content' => $message,
        ];

        $this->notificationService->notifyTicketReply($ticket, $userId);

        return $commentId;
    }

    public function search($query, $page = 1, $perPage = 20, $departmentId = null, $status = '', $priority = '', $assignedTo = null)
    {
        $args = [
            'search' => $query,
            'limit' => $perPage,
            'offset' => ($page - 1) * $perPage,
        ];

        if ($departmentId) {
            $args['department_id'] = $departmentId;
        }
        if ($status) {
            $args['status'] = $status;
        }
        if ($priority) {
            $args['priority'] = $priority;
        }
        if ($assignedTo) {
            $args['assigned_to'] = $assignedTo;
        }

        return $this->ticketRepository->findAll($args);
    }

    private function generateTicketKey($postId)
    {
        $prefix = 'TICKET-';
        $timestamp = strtoupper(dechex(time()));
        $random = substr(strtoupper(md5(wp_generate_uuid4())), 0, 6);
        return $prefix . $timestamp . '-' . $random . '-' . str_pad($postId, 6, '0', STR_PAD_LEFT);
    }

    public function getStats()
    {
        return [
            'total' => $this->ticketRepository->countAll(),
            'by_status' => $this->ticketRepository->getStatusCounts(),
            'by_priority' => $this->ticketRepository->getPriorityCounts(),
        ];
    }

    public function getCustomerStats($customerId)
    {
        return [
            'total' => $this->ticketRepository->countAll(['customer_id' => $customerId]),
            'by_status' => $this->ticketRepository->getStatusCounts($customerId),
            'by_priority' => $this->ticketRepository->getPriorityCounts($customerId),
        ];
    }
}
