<?php

namespace TicketManagement\Services;

class WorkflowService
{
    private $config;
    private $statuses;
    private $transitions;
    private $priorities;

    public function __construct()
    {
        $this->config = include TM_PLUGIN_DIR . 'config/workflows.php';
        $this->statuses = $this->config['statuses'];
        $this->transitions = $this->config['transitions'];
        $this->priorities = $this->config['priorities'];
    }

    public function getDefaultStatus()
    {
        return $this->config['default_status'];
    }

    public function getDefaultPriority()
    {
        return $this->config['default_priority'];
    }

    public function getAllStatuses()
    {
        return $this->statuses;
    }

    public function getStatus($status)
    {
        return $this->statuses[$status] ?? null;
    }

    public function getStatusLabel($status)
    {
        return isset($this->statuses[$status]) ? $this->statuses[$status]['label'] : ucfirst($status);
    }

    public function getStatusColor($status)
    {
        return $this->statuses[$status]['color'] ?? '#6b7280';
    }

    public function getPriorities()
    {
        return $this->priorities;
    }

    public function getPriority($priority)
    {
        return $this->priorities[$priority] ?? null;
    }

    public function getPriorityLabel($priority)
    {
        return $this->priorities[$priority]['label'] ?? ucfirst($priority);
    }

    public function getPriorityColor($priority)
    {
        return $this->priorities[$priority]['color'] ?? '#6b7280';
    }

    public function getAllowedTransitions($currentStatus)
    {
        return $this->transitions[$currentStatus] ?? [];
    }

    public function canTransition($currentStatus, $nextStatus)
    {
        $allowed = $this->getAllowedTransitions($currentStatus);
        return in_array($nextStatus, $allowed, true);
    }

    public function transition($currentStatus, $nextStatus)
    {
        if (!$this->canTransition($currentStatus, $nextStatus)) {
            throw new \TicketManagement\Exceptions\InvalidTransitionException(
                sprintf(
                    __('Cannot transition from "%s" to "%s".', 'ticket-management'),
                    $this->getStatusLabel($currentStatus),
                    $this->getStatusLabel($nextStatus)
                )
            );
        }

        return $nextStatus;
    }

    public function isClosed($status)
    {
        return in_array($status, ['closed', 'resolved'], true);
    }

    public function needsAgent($status)
    {
        return in_array($status, ['open', 'in_progress'], true);
    }
}
