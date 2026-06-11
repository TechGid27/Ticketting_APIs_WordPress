<?php

namespace TicketManagement\Services;

use TicketManagement\Repositories\DepartmentRepository;

class DepartmentService
{
    private $repository;

    public function __construct()
    {
        $this->repository = new DepartmentRepository();
    }

    public function getAll($activeOnly = true)
    {
        return $this->repository->findAll($activeOnly);
    }

    public function getById($id)
    {
        $dept = $this->repository->findById($id);
        if (!$dept) {
            throw new \TicketManagement\Exceptions\TicketNotFoundException(
                sprintf(__('Department #%d not found.', 'ticket-management'), $id)
            );
        }
        return $dept;
    }

    public function create($data)
    {
        if (empty($data['name'])) {
            throw new \InvalidArgumentException(__('Department name is required.', 'ticket-management'));
        }

        $id = $this->repository->create($data);
        if (!$id) {
            throw new \RuntimeException(__('Failed to create department.', 'ticket-management'));
        }

        return $this->repository->findById($id);
    }

    public function update($id, $data)
    {
        $this->getById($id);
        $this->repository->update($id, $data);
        return $this->repository->findById($id);
    }

    public function delete($id)
    {
        $dept = $this->getById($id);
        if ($dept->ticket_count > 0) {
            throw new \RuntimeException(
                sprintf(
                    __('Cannot delete "%s". It has %d tickets.', 'ticket-management'),
                    $dept->name,
                    $dept->ticket_count
                )
            );
        }

        return $this->repository->delete($id);
    }

    public function assignAgent($departmentId, $userId)
    {
        $this->getById($departmentId);
        return $this->repository->addAgent($departmentId, $userId);
    }

    public function removeAgent($departmentId, $userId)
    {
        return $this->repository->removeAgent($departmentId, $userId);
    }

    public function getAgentDepartments($userId)
    {
        return $this->repository->getAgentDepartments($userId);
    }

    public function getNextAgentRoundRobin($departmentId)
    {
        return $this->repository->getNextAgentRoundRobin($departmentId);
    }

    public function validateDepartment($id)
    {
        return $this->getById($id);
    }
}
