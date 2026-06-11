<?php

namespace TicketManagement\Controllers\Api;

use WP_REST_Request;
use WP_REST_Response;
use WP_Error;
use TicketManagement\Services\CategoryService;

class CategoryApiController
{
    private $categoryService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
    }

    public function index(WP_REST_Request $request)
    {
        $departmentId = $request->get_param('department_id');
        $categories = $this->categoryService->getFlat($departmentId);
        return new WP_REST_Response($categories, 200);
    }

    public function show(WP_REST_Request $request)
    {
        $id = (int) $request->get_param('id');

        try {
            $category = $this->categoryService->validateCategory($id);
            return new WP_REST_Response($category, 200);
        } catch (\Exception $e) {
            return new WP_Error('not_found', $e->getMessage(), ['status' => 404]);
        }
    }

    public function tree(WP_REST_Request $request)
    {
        $departmentId = $request->get_param('department_id');
        $tree = $this->categoryService->getTree($departmentId);
        return new WP_REST_Response($tree, 200);
    }

    public function store(WP_REST_Request $request)
    {
        if (!current_user_can('tm_manage_categories')) {
            return new WP_Error('forbidden', __('You cannot manage categories.', 'ticket-management'), ['status' => 403]);
        }

        try {
            $category = $this->categoryService->create([
                'name' => $request->get_param('name'),
                'slug' => $request->get_param('slug'),
                'description' => $request->get_param('description'),
                'parent' => (int) $request->get_param('parent'),
                'department_id' => $request->get_param('department_id'),
                'color' => $request->get_param('color'),
            ]);

            return new WP_REST_Response($category, 201);
        } catch (\Exception $e) {
            return new WP_Error('creation_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function update(WP_REST_Request $request)
    {
        if (!current_user_can('tm_manage_categories')) {
            return new WP_Error('forbidden', __('You cannot manage categories.', 'ticket-management'), ['status' => 403]);
        }

        $id = (int) $request->get_param('id');

        try {
            $category = $this->categoryService->update($id, [
                'name' => $request->get_param('name'),
                'slug' => $request->get_param('slug'),
                'description' => $request->get_param('description'),
                'parent' => (int) $request->get_param('parent'),
                'department_id' => $request->get_param('department_id'),
                'color' => $request->get_param('color'),
            ]);

            return new WP_REST_Response($category, 200);
        } catch (\Exception $e) {
            return new WP_Error('update_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function destroy(WP_REST_Request $request)
    {
        if (!current_user_can('tm_manage_categories')) {
            return new WP_Error('forbidden', __('You cannot manage categories.', 'ticket-management'), ['status' => 403]);
        }

        $id = (int) $request->get_param('id');

        try {
            $this->categoryService->delete($id);
            return new WP_REST_Response(['deleted' => true], 200);
        } catch (\Exception $e) {
            return new WP_Error('delete_failed', $e->getMessage(), ['status' => 400]);
        }
    }
}
