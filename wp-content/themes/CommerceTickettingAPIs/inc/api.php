<?php

define('COMMERCE_API_NAMESPACE', 'commerce-ticketing/v1');
define('COMMERCE_API_CACHE_TTL', 300);

function commerce_is_tm_plugin_active()
{
    return class_exists('TicketManagement\\Services\\TicketService');
}

add_action('rest_api_init', 'commerce_api_register_routes');
function commerce_api_register_routes()
{
    register_rest_route(COMMERCE_API_NAMESPACE, '/status', array(
        'methods'             => 'GET',
        'callback'            => 'commerce_api_status',
        'permission_callback' => '__return_true',
    ));

    register_rest_route(COMMERCE_API_NAMESPACE, '/tickets/stats', array(
        'methods'             => 'GET',
        'callback'            => 'commerce_api_ticket_stats',
        'permission_callback' => '__return_true',
    ));

    register_rest_route(COMMERCE_API_NAMESPACE, '/system/health', array(
        'methods'             => 'GET',
        'callback'            => 'commerce_api_system_health',
        'permission_callback' => '__return_true',
    ));

    register_rest_route(COMMERCE_API_NAMESPACE, '/categories', array(
        'methods'             => 'GET',
        'callback'            => 'commerce_api_categories',
        'permission_callback' => '__return_true',
    ));

    register_rest_route(COMMERCE_API_NAMESPACE, '/departments', array(
        'methods'             => 'GET',
        'callback'            => 'commerce_api_departments',
        'permission_callback' => '__return_true',
    ));

    register_rest_route(COMMERCE_API_NAMESPACE, '/knowledgebase', array(
        'methods'             => 'GET',
        'callback'            => 'commerce_api_knowledgebase',
        'permission_callback' => '__return_true',
    ));

    register_rest_route(COMMERCE_API_NAMESPACE, '/tickets', array(
        'methods'             => 'POST',
        'callback'            => 'commerce_api_create_ticket',
        'permission_callback' => function () { return is_user_logged_in(); },
    ));
}

function commerce_api_status()
{
    $active = commerce_is_tm_plugin_active();
    $resp = array(
        'status'    => 'operational',
        'version'   => COMMERCE_TICKETTING_VERSION,
        'timestamp' => current_time('c'),
        'plugins'   => array(
            'ticket_management' => $active ? 'active' : 'inactive',
        ),
        'environment' => array(
            'php'     => PHP_VERSION,
            'wp'      => get_bloginfo('version'),
            'theme'   => 'CommerceTickettingAPIs',
            'creator' => 'Gideon',
        ),
    );

    if ($active) {
        try {
            $wf = new TicketManagement\Services\WorkflowService();
            $resp['workflows'] = array(
                'statuses'        => $wf->getAllStatuses(),
                'priorities'      => $wf->getPriorities(),
                'default_status'  => $wf->getDefaultStatus(),
                'default_priority' => $wf->getDefaultPriority(),
            );
        } catch (\Exception $e) {
            $resp['workflows'] = null;
        }
    }

    return new WP_REST_Response($resp, 200);
}

function commerce_api_ticket_stats()
{
    $cached = get_transient('commerce_api_ticket_stats');
    if (false !== $cached) {
        return new WP_REST_Response($cached, 200);
    }

    $data = null;

    if (commerce_is_tm_plugin_active()) {
        try {
            $service = new TicketManagement\Services\TicketService();
            $stats = $service->getStats();
            $data = array(
                'total'       => (int) $stats['total'],
                'by_status'   => $stats['by_status'],
                'by_priority' => $stats['by_priority'],
                'updated'     => current_time('c'),
            );
        } catch (\Exception $e) {
            $data = null;
        }
    }

    if (!$data) {
        $counts = wp_count_posts('tm_ticket');
        $data = array(
            'total'       => $counts ? array_sum((array) $counts) : 0,
            'by_status'   => $counts ? (array) $counts : array(),
            'by_priority' => array(),
            'updated'     => current_time('c'),
        );
    }

    set_transient('commerce_api_ticket_stats', $data, COMMERCE_API_CACHE_TTL);
    return new WP_REST_Response($data, 200);
}

function commerce_api_categories()
{
    $cached = get_transient('commerce_api_categories');
    if (false !== $cached) {
        return new WP_REST_Response($cached, 200);
    }

    $data = array('data' => array(), 'total' => 0);

    if (commerce_is_tm_plugin_active()) {
        try {
            $service = new TicketManagement\Services\CategoryService();
            $cats = $service->getFlat(null);
            $data = array(
                'data'  => $cats,
                'total' => count($cats),
            );
            set_transient('commerce_api_categories', $data, COMMERCE_API_CACHE_TTL);
        } catch (\Exception $e) {
            $data = array('data' => array(), 'total' => 0);
        }
    }

    return new WP_REST_Response($data, 200);
}

function commerce_api_departments()
{
    $cached = get_transient('commerce_api_departments');
    if (false !== $cached) {
        return new WP_REST_Response($cached, 200);
    }

    $data = array('data' => array(), 'total' => 0);

    if (commerce_is_tm_plugin_active()) {
        try {
            $service = new TicketManagement\Services\DepartmentService();
            $depts = $service->getAll(true);
            $data = array(
                'data'  => $depts,
                'total' => count($depts),
            );
            set_transient('commerce_api_departments', $data, COMMERCE_API_CACHE_TTL);
        } catch (\Exception $e) {
            $data = array('data' => array(), 'total' => 0);
        }
    }

    return new WP_REST_Response($data, 200);
}

function commerce_api_knowledgebase()
{
    $cached = get_transient('commerce_api_knowledgebase');
    if (false !== $cached) {
        return new WP_REST_Response($cached, 200);
    }

    $query = new WP_Query(array(
        'post_type'      => 'tm_kb_article',
        'post_status'    => 'publish',
        'posts_per_page' => 10,
    ));

    $articles = array();
    foreach ($query->posts as $post) {
        $articles[] = array(
            'id'         => $post->ID,
            'title'      => $post->post_title,
            'excerpt'    => $post->post_excerpt,
            'permalink'  => get_permalink($post->ID),
            'views'      => (int) get_post_meta($post->ID, 'tm_kb_views', true),
            'categories' => wp_get_object_terms($post->ID, 'tm_kb_category', array('fields' => 'names')),
        );
    }

    $data = array(
        'data'  => $articles,
        'total' => $query->found_posts,
    );

    set_transient('commerce_api_knowledgebase', $data, COMMERCE_API_CACHE_TTL);
    return new WP_REST_Response($data, 200);
}

function commerce_api_create_ticket(WP_REST_Request $request)
{
    if (!is_user_logged_in()) {
        return new WP_Error('unauthorized', __('You must be logged in.', 'commercetickettingapis'), array('status' => 401));
    }

    if (!commerce_is_tm_plugin_active()) {
        return new WP_Error('plugin_inactive', __('Ticket Management plugin is not active.', 'commercetickettingapis'), array('status' => 503));
    }

    try {
        $service = new TicketManagement\Services\TicketService();
        $ticket = $service->create(array(
            'title'         => sanitize_text_field($request->get_param('title')),
            'description'   => wp_kses_post($request->get_param('description')),
            'priority'      => in_array($request->get_param('priority'), array('low', 'medium', 'high', 'critical')) ? $request->get_param('priority') : 'medium',
            'category_id'   => (int) $request->get_param('category_id'),
            'department_id' => (int) $request->get_param('department_id'),
            'source'        => 'web',
        ), get_current_user_id());

        return new WP_REST_Response($ticket, 201);
    } catch (\Exception $e) {
        return new WP_Error('creation_failed', $e->getMessage(), array('status' => 400));
    }
}

function commerce_api_system_health()
{
    return new WP_REST_Response(array(
        'wordpress' => get_bloginfo('version'),
        'php'       => PHP_VERSION,
        'memory'    => array(
            'limit' => WP_MEMORY_LIMIT,
            'usage' => size_format(memory_get_usage(true)),
        ),
        'uploads'   => wp_upload_dir()['basedir'],
        'debug'     => defined('WP_DEBUG') && WP_DEBUG,
        'timestamp' => current_time('c'),
    ), 200);
}

add_action('wp_enqueue_scripts', 'commerce_api_frontend_vars');
function commerce_api_frontend_vars()
{
    $ns = COMMERCE_API_NAMESPACE;
    wp_localize_script('commerce-ticketing-main', 'COMMERCE_API', array(
        'root'  => esc_url_raw(rest_url($ns)),
        'nonce' => wp_create_nonce('wp_rest'),
        'url'   => array(
            'status'      => rest_url("$ns/status"),
            'stats'       => rest_url("$ns/tickets/stats"),
            'health'      => rest_url("$ns/system/health"),
            'categories'  => rest_url("$ns/categories"),
            'departments' => rest_url("$ns/departments"),
            'knowledgebase' => rest_url("$ns/knowledgebase"),
        ),
        'plugin_active' => commerce_is_tm_plugin_active(),
    ));
}
