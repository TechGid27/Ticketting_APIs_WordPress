<?php

namespace TicketManagement\Controllers\Api;

use WP_REST_Request;
use WP_REST_Response;
use WP_Error;
use TicketManagement\Services\DepartmentService;

class DepartmentApiController
{
    private $departmentService;

    public function __construct()
    {
        $this->departmentService = new DepartmentService();
    }

    public function index(WP_REST_Request $request)
    {
        $activeOnly = $request->get_param('active_only') !== '0';
        $departments = $this->departmentService->getAll($activeOnly);
        return new WP_REST_Response($departments, 200);
    }

    public function show(WP_REST_Request $request)
    {
        $id = (int) $request->get_param('id');

        try {
            $department = $this->departmentService->getById($id);
            return new WP_REST_Response($department, 200);
        } catch (\Exception $e) {
            return new WP_Error('not_found', $e->getMessage(), ['status' => 404]);
        }
    }

    public function store(WP_REST_Request $request)
    {
        if (!current_user_can('tm_manage_departments')) {
            return new WP_Error('forbidden', __('Cannot manage departments.', 'ticket-management'), ['status' => 403]);
        }

        try {
            $department = $this->departmentService->create([
                'name' => $request->get_param('name'),
                'slug' => $request->get_param('slug'),
                'description' => $request->get_param('description'),
                'email' => $request->get_param('email'),
                'color' => $request->get_param('color'),
                'auto_assign' => $request->get_param('auto_assign'),
                'assign_strategy' => $request->get_param('assign_strategy'),
            ]);

            return new WP_REST_Response($department, 201);
        } catch (\Exception $e) {
            return new WP_Error('creation_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function update(WP_REST_Request $request)
    {
        if (!current_user_can('tm_manage_departments')) {
            return new WP_Error('forbidden', __('Cannot manage departments.', 'ticket-management'), ['status' => 403]);
        }

        $id = (int) $request->get_param('id');

        try {
            $department = $this->departmentService->update($id, [
                'name' => $request->get_param('name'),
                'description' => $request->get_param('description'),
                'email' => $request->get_param('email'),
                'color' => $request->get_param('color'),
                'auto_assign' => $request->get_param('auto_assign'),
                'assign_strategy' => $request->get_param('assign_strategy'),
            ]);

            return new WP_REST_Response($department, 200);
        } catch (\Exception $e) {
            return new WP_Error('update_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function destroy(WP_REST_Request $request)
    {
        if (!current_user_can('tm_manage_departments')) {
            return new WP_Error('forbidden', __('Cannot manage departments.', 'ticket-management'), ['status' => 403]);
        }

        $id = (int) $request->get_param('id');

        try {
            $this->departmentService->delete($id);
            return new WP_REST_Response(['deleted' => true], 200);
        } catch (\Exception $e) {
            return new WP_Error('delete_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function assignAgent(WP_REST_Request $request)
    {
        $departmentId = (int) $request->get_param('id');
        $userId = (int) $request->get_param('user_id');

        try {
            $this->departmentService->assignAgent($departmentId, $userId);
            return new WP_REST_Response(['assigned' => true], 200);
        } catch (\Exception $e) {
            return new WP_Error('assign_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function removeAgent(WP_REST_Request $request)
    {
        $departmentId = (int) $request->get_param('id');
        $userId = (int) $request->get_param('user_id');

        try {
            $this->departmentService->removeAgent($departmentId, $userId);
            return new WP_REST_Response(['removed' => true], 200);
        } catch (\Exception $e) {
            return new WP_Error('remove_failed', $e->getMessage(), ['status' => 400]);
        }
    }
}
