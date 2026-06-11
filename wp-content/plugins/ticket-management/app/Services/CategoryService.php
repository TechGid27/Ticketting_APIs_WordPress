<?php

namespace TicketManagement\Services;

use TicketManagement\Repositories\CategoryRepository;

class CategoryService
{
    private $repository;

    public function __construct()
    {
        $this->repository = new CategoryRepository();
    }

    public function getTree($departmentId = null)
    {
        return $this->repository->getTree($departmentId);
    }

    public function getFlat($departmentId = null)
    {
        return $this->repository->findAll(['department_id' => $departmentId]);
    }

    public function getByDepartment($departmentId)
    {
        return $this->repository->getByDepartment($departmentId);
    }

    public function getChildren($parentId)
    {
        $all = $this->repository->findAll();
        return array_filter($all, function ($cat) use ($parentId) {
            return (int) $cat->parent === (int) $parentId;
        });
    }

    public function create($data)
    {
        if (empty($data['name'])) {
            throw new \InvalidArgumentException(__('Category name is required.', 'ticket-management'));
        }

        $id = $this->repository->create($data);
        if (!$id) {
            throw new \RuntimeException(__('Failed to create category.', 'ticket-management'));
        }

        return $this->repository->findById($id);
    }

    public function update($id, $data)
    {
        $result = $this->repository->update($id, $data);
        if (!$result) {
            throw new \RuntimeException(__('Failed to update category.', 'ticket-management'));
        }

        return $this->repository->findById($id);
    }

    public function delete($id)
    {
        $category = $this->repository->findById($id);
        if (!$category) {
            throw new \TicketManagement\Exceptions\TicketNotFoundException(__('Category not found.', 'ticket-management'));
        }

        if ($category->ticket_count > 0) {
            throw new \RuntimeException(
                sprintf(
                    __('Cannot delete "%s". It has %d tickets assigned.', 'ticket-management'),
                    $category->name,
                    $category->ticket_count
                )
            );
        }

        return $this->repository->delete($id);
    }

    public function validateCategory($id)
    {
        $category = $this->repository->findById($id);
        if (!$category) {
            $category = $this->repository->findByTermId($id);
        }
        if (!$category) {
            throw new \TicketManagement\Exceptions\TicketNotFoundException(
                sprintf(__('Category #%d not found.', 'ticket-management'), $id)
            );
        }
        return $category;
    }

    public function reorder($categoryIds)
    {
        return $this->repository->reorder($categoryIds);
    }

    public function getTicketCounts()
    {
        $categories = $this->repository->findAll();
        $counts = [];

        foreach ($categories as $cat) {
            $counts[$cat->term_id] = $cat->ticket_count;
        }

        return $counts;
    }

    public function getActiveCategories()
    {
        $all = $this->repository->findAll();
        return array_filter($all, function ($cat) {
            return $cat->is_active && $cat->ticket_count > 0;
        });
    }
}
