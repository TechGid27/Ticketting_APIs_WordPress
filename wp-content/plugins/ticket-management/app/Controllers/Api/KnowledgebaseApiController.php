<?php

namespace TicketManagement\Controllers\Api;

use WP_REST_Request;
use WP_REST_Response;
use WP_Error;
use TicketManagement\Services\KnowledgebaseService;

class KnowledgebaseApiController
{
    private $kbService;

    public function __construct()
    {
        $this->kbService = new KnowledgebaseService();
    }

    public function index(WP_REST_Request $request)
    {
        $categoryId = $request->get_param('category_id');
        $page = (int) ($request->get_param('page') ?? 1);
        $search = $request->get_param('search');

        if ($search) {
            $query = $this->kbService->search($search, $categoryId, $page);
        } elseif ($categoryId) {
            $query = $this->kbService->getByCategory($categoryId, $page);
        } else {
            $query = new \WP_Query([
                'post_type' => 'tm_kb_article',
                'post_status' => 'publish',
                'posts_per_page' => 10,
                'paged' => $page,
            ]);
        }

        return new WP_REST_Response([
            'data' => $query->posts,
            'total' => $query->found_posts,
            'page' => $page,
        ], 200);
    }

    public function suggest(WP_REST_Request $request)
    {
        $search = $request->get_param('q');
        if (strlen($search) < 2) {
            return new WP_REST_Response(['data' => []], 200);
        }

        $query = $this->kbService->search($search, null, 1, 5);
        $results = [];

        foreach ($query->posts as $post) {
            $excerpt = !empty($post->post_excerpt)
                ? $post->post_excerpt
                : wp_trim_words(strip_shortcodes($post->post_content), 30);

            $results[] = [
                'id' => $post->ID,
                'title' => $post->post_title,
                'excerpt' => $excerpt,
                'url' => get_permalink($post->ID),
            ];
        }

        return new WP_REST_Response([
            'data' => $results,
            'total' => $query->found_posts,
        ], 200);
    }

    public function show(WP_REST_Request $request)
    {
        $id = (int) $request->get_param('id');
        $post = get_post($id);

        if (!$post || $post->post_type !== 'tm_kb_article') {
            return new WP_Error('not_found', __('Article not found.', 'ticket-management'), ['status' => 404]);
        }

        $this->kbService->recordView($id);

        $post->categories = wp_get_object_terms($id, 'tm_kb_category');
        $post->meta = [
            'views' => (int) get_post_meta($id, 'tm_kb_views', true),
        ];

        return new WP_REST_Response($post, 200);
    }

    public function store(WP_REST_Request $request)
    {
        if (!current_user_can('tm_manage_knowledgebase')) {
            return new WP_Error('forbidden', __('Cannot manage knowledgebase.', 'ticket-management'), ['status' => 403]);
        }

        try {
            $article = $this->kbService->create([
                'title' => $request->get_param('title'),
                'content' => $request->get_param('content'),
                'excerpt' => $request->get_param('excerpt'),
                'status' => $request->get_param('status') ?? 'draft',
                'category_ids' => $request->get_param('category_ids') ?? [],
            ], get_current_user_id());

            return new WP_REST_Response($article, 201);
        } catch (\Exception $e) {
            return new WP_Error('creation_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function update(WP_REST_Request $request)
    {
        if (!current_user_can('tm_manage_knowledgebase')) {
            return new WP_Error('forbidden', __('Cannot manage knowledgebase.', 'ticket-management'), ['status' => 403]);
        }

        $id = (int) $request->get_param('id');

        try {
            $article = $this->kbService->update($id, [
                'title' => $request->get_param('title'),
                'content' => $request->get_param('content'),
                'excerpt' => $request->get_param('excerpt'),
                'status' => $request->get_param('status'),
                'category_ids' => $request->get_param('category_ids'),
            ]);

            return new WP_REST_Response($article, 200);
        } catch (\Exception $e) {
            return new WP_Error('update_failed', $e->getMessage(), ['status' => 400]);
        }
    }

    public function destroy(WP_REST_Request $request)
    {
        if (!current_user_can('tm_manage_knowledgebase')) {
            return new WP_Error('forbidden', __('Cannot manage knowledgebase.', 'ticket-management'), ['status' => 403]);
        }

        $id = (int) $request->get_param('id');

        if ($this->kbService->delete($id)) {
            return new WP_REST_Response(['deleted' => true], 200);
        }

        return new WP_Error('delete_failed', __('Failed to delete article.', 'ticket-management'), ['status' => 400]);
    }
}
