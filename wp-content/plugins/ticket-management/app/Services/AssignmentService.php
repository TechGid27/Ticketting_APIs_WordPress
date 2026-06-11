<?php

namespace TicketManagement\Services;

use TicketManagement\Repositories\DepartmentRepository;
use TicketManagement\Repositories\TicketRepository;
use TicketManagement\Repositories\WorklogRepository;

class AssignmentService
{
    private $departmentRepository;
    private $ticketRepository;
    private $worklogRepository;

    public function __construct()
    {
        $this->departmentRepository = new DepartmentRepository();
        $this->ticketRepository = new TicketRepository();
        $this->worklogRepository = new WorklogRepository();
    }

    public function autoAssign($ticketId, $departmentId)
    {
        $department = $this->departmentRepository->findById($departmentId);
        if (!$department) {
            return false;
        }

        if (!$department->auto_assign) {
            return false;
        }

        $agent = null;

        switch ($department->assign_strategy) {
            case 'round_robin':
                $agent = $this->departmentRepository->getNextAgentRoundRobin($departmentId);
                break;

            case 'least_busy':
                $agent = $this->getLeastBusyAgent($departmentId);
                break;

            case 'random':
            default:
                $agent = $this->getRandomAgent($departmentId);
                break;
        }

        if ($agent) {
            $this->assign($ticketId, $agent->ID);
            return $agent;
        }

        return false;
    }

    public function assign($ticketId, $agentId)
    {
        $ticket = $this->ticketRepository->findById($ticketId);
        if (!$ticket) {
            return false;
        }

        update_post_meta($ticket->post_id, 'tm_assigned_to', $agentId);

        $this->worklogRepository->log(
            $ticketId,
            get_current_user_id(),
            'assigned',
            sprintf(__('Assigned to user #%d', 'ticket-management'), $agentId),
            ['agent_id' => $agentId]
        );

        return true;
    }

    public function unassign($ticketId)
    {
        $ticket = $this->ticketRepository->findById($ticketId);
        if (!$ticket) {
            return false;
        }

        delete_post_meta($ticket->post_id, 'tm_assigned_to');

        $this->worklogRepository->log(
            $ticketId,
            get_current_user_id(),
            'unassigned',
            __('Ticket unassigned', 'ticket-management')
        );

        return true;
    }

    public function getAssignedAgent($ticketId)
    {
        $ticket = $this->ticketRepository->findById($ticketId);
        if (!$ticket) {
            return null;
        }

        $agentId = get_post_meta($ticket->post_id, 'tm_assigned_to', true);
        if (!$agentId) {
            return null;
        }

        $user = get_userdata((int) $agentId);
        return $user ? $user : null;
    }

    private function getLeastBusyAgent($departmentId)
    {
        $agents = $this->departmentRepository->getAgents($departmentId);
        if (empty($agents)) {
            return null;
        }

        $leastBusy = null;
        $minTickets = PHP_INT_MAX;

        foreach ($agents as $agent) {
            $count = $this->countOpenTickets($agent->ID);
            if ($count < $minTickets) {
                $minTickets = $count;
                $leastBusy = $agent;
            }
        }

        return $leastBusy;
    }

    private function getRandomAgent($departmentId)
    {
        $agents = $this->departmentRepository->getAgents($departmentId);
        if (empty($agents)) {
            return null;
        }

        return $agents[array_rand($agents)];
    }

    private function countOpenTickets($userId)
    {
        global $wpdb;

        return (int) $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->postmeta} pm
                 INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
                 WHERE pm.meta_key = 'tm_assigned_to'
                 AND pm.meta_value = %d
                 AND p.post_status NOT IN ('resolved', 'closed')",
                $userId
            )
        );
    }
}
