<?php

define('COMMERCE_CREATOR_NAME', 'Gideon');
define('COMMERCE_CREATOR_ROLE', 'Entry Level Developer & Systems Architect');
define('COMMERCE_TAGLINE', 'Enterprise Ticket & Commerce Infrastructure');
define('COMMERCE_PURPOSE', 'Built to bridge WordPress with modern API-driven ticketing, commerce, and business automation systems. Designed for enterprises that need reliable data flow, scalable architecture, and a professional user experience.');

function commerce_get_creator_avatar()
{
    return get_avatar_url(0, array(
        'size' => 120,
        'default' => 'identicon',
    ));
}

function commerce_get_creator()
{
    return apply_filters('commerce_creator_name', COMMERCE_CREATOR_NAME);
}

function commerce_get_creator_role()
{
    return apply_filters('commerce_creator_role', COMMERCE_CREATOR_ROLE);
}

function commerce_get_purpose()
{
    return apply_filters('commerce_purpose', COMMERCE_PURPOSE);
}

function commerce_get_tagline()
{
    return apply_filters('commerce_tagline', COMMERCE_TAGLINE);
}

function commerce_is_tm_active()
{
    return class_exists('TicketManagement\\Services\\TicketService');
}

function commerce_get_ticket_stats()
{
    $cached = get_transient('commerce_fe_ticket_stats');
    if (false !== $cached) {
        return $cached;
    }

    $data = array(
        'total'  => 0,
        'by_status' => array(),
        'by_priority' => array(),
        'categories' => 0,
        'departments' => 0,
        'agents' => 0,
    );

    if (commerce_is_tm_active()) {
        try {
            $ticketService = new TicketManagement\Services\TicketService();
            $stats = $ticketService->getStats();
            $data['total'] = (int) $stats['total'];
            $data['by_status'] = $stats['by_status'];
            $data['by_priority'] = $stats['by_priority'];

            $catService = new TicketManagement\Services\CategoryService();
            $cats = $catService->getFlat(null);
            $data['categories'] = count($cats);

            $deptService = new TicketManagement\Services\DepartmentService();
            $depts = $deptService->getAll(true);
            $data['departments'] = count($depts);

            $agentRepo = new TicketManagement\Repositories\AgentRepository();
            $agents = $agentRepo->findAll();
            $data['agents'] = count($agents);
        } catch (\Exception $e) {
        }
    }

    set_transient('commerce_fe_ticket_stats', $data, 300);
    return $data;
}

function commerce_get_categories()
{
    $cached = get_transient('commerce_fe_categories');
    if (false !== $cached) {
        return $cached;
    }

    $data = array();

    if (commerce_is_tm_active()) {
        try {
            $service = new TicketManagement\Services\CategoryService();
            $data = $service->getFlat(null);
            set_transient('commerce_fe_categories', $data, 300);
        } catch (\Exception $e) {
        }
    }

    return $data;
}

function commerce_get_departments()
{
    $cached = get_transient('commerce_fe_departments');
    if (false !== $cached) {
        return $cached;
    }

    $data = array();

    if (commerce_is_tm_active()) {
        try {
            $service = new TicketManagement\Services\DepartmentService();
            $data = $service->getAll(true);
            set_transient('commerce_fe_departments', $data, 300);
        } catch (\Exception $e) {
        }
    }

    return $data;
}

function commerce_get_api_endpoints()
{
    $endpoints = array();

    if (commerce_is_tm_active()) {
        $cats = commerce_get_categories();
        foreach ($cats as $cat) {
            $endpoints['cat_' . $cat->id] = array(
                'label'       => $cat->name,
                'description' => $cat->description ?: __('Support tickets in this category.', 'commercetickettingapis'),
                'icon'        => 'tag',
                'color'       => $cat->color ?? '#2563eb',
                'routes'      => (int) ($cat->ticket_count ?? 0),
            );
        }

        $depts = commerce_get_departments();
        foreach ($depts as $dept) {
            $endpoints['dept_' . $dept->id] = array(
                'label'       => $dept->name,
                'description' => $dept->description ?: __('Department handling tickets.', 'commercetickettingapis'),
                'icon'        => 'briefcase',
                'color'       => $dept->color ?? '#6b7280',
                'routes'      => (int) ($dept->ticket_count ?? 0) + (int) ($dept->agent_count ?? 0),
            );
        }
    }

    if (empty($endpoints)) {
        $endpoints = array(
            'ticketing' => array(
                'label'       => __('Ticketing API', 'commercetickettingapis'),
                'description' => __('Create, update, and resolve support tickets with full audit trails.', 'commercetickettingapis'),
                'icon'        => 'ticket',
                'color'       => '#2563eb',
                'routes'      => 8,
            ),
            'commerce' => array(
                'label'       => __('Commerce API', 'commercetickettingapis'),
                'description' => __('Manage products, orders, payments, and inventory across channels.', 'commercetickettingapis'),
                'icon'        => 'dollar',
                'color'       => '#059669',
                'routes'      => 14,
            ),
            'analytics' => array(
                'label'       => __('Analytics API', 'commercetickettingapis'),
                'description' => __('Dashboards, reporting, and business intelligence insights.', 'commercetickettingapis'),
                'icon'        => 'chart',
                'color'       => '#dc2626',
                'routes'      => 6,
            ),
            'identity' => array(
                'label'       => __('Identity API', 'commercetickettingapis'),
                'description' => __('Authentication, authorization, and user management at scale.', 'commercetickettingapis'),
                'icon'        => 'users',
                'color'       => '#7c3aed',
                'routes'      => 10,
            ),
            'webhook' => array(
                'label'       => __('Webhook Gateway', 'commercetickettingapis'),
                'description' => __('Event-driven webhook mesh connecting third-party services.', 'commercetickettingapis'),
                'icon'        => 'zap',
                'color'       => '#ea580c',
                'routes'      => 4,
            ),
            'search' => array(
                'label'       => __('Search API', 'commercetickettingapis'),
                'description' => __('Full-text and vector search across all data entities.', 'commercetickettingapis'),
                'icon'        => 'search',
                'color'       => '#6b7280',
                'routes'      => 5,
            ),
        );
    }

    return apply_filters('commerce_api_endpoints', $endpoints);
}

function commerce_get_features()
{
    $features = array();

    if (commerce_is_tm_active()) {
        $features['ticketing'] = array(
            'title'       => __('Full Ticket Lifecycle', 'commercetickettingapis'),
            'description' => __('Create, assign, prioritize, and resolve tickets with a complete status workflow. Audit log tracks every change.', 'commercetickettingapis'),
            'icon'        => 'ticket',
        );
        $features['departments'] = array(
            'title'       => __('Department Routing', 'commercetickettingapis'),
            'description' => __('Route tickets to the right department automatically. Round-robin and least-busy agent assignment built in.', 'commercetickettingapis'),
            'icon'        => 'briefcase',
        );
        $features['knowledgebase'] = array(
            'title'       => __('Knowledgebase', 'commercetickettingapis'),
            'description' => __('Built-in knowledgebase with categorized articles, view tracking, and full-text search for self-service.', 'commercetickettingapis'),
            'icon'        => 'folder',
        );
        $features['workflows'] = array(
            'title'       => __('Configurable Workflows', 'commercetickettingapis'),
            'description' => __('Custom status transitions, priority levels, and automation rules to match your business processes.', 'commercetickettingapis'),
            'icon'        => 'gear',
        );
    } else {
        $features = array(
            'realtime' => array(
                'title'       => __('Real-Time Sync', 'commercetickettingapis'),
                'description' => __('WebSocket-powered live updates across all connected clients with sub-100ms latency.', 'commercetickettingapis'),
                'icon'        => 'globe',
            ),
            'security' => array(
                'title'       => __('Enterprise Security', 'commercetickettingapis'),
                'description' => __('End-to-end encryption, OAuth 2.0, JWT, and SOC 2 compliance built-in.', 'commercetickettingapis'),
                'icon'        => 'shield-check',
            ),
            'scalable' => array(
                'title'       => __('Auto-Scaling Infrastructure', 'commercetickettingapis'),
                'description' => __('Horizontal scaling across cloud regions with zero-downtime deployments.', 'commercetickettingapis'),
                'icon'        => 'chart',
            ),
            'integration' => array(
                'title'       => __('200+ Integrations', 'commercetickettingapis'),
                'description' => __('Pre-built connectors for CRMs, ERPs, payment gateways, and more.', 'commercetickettingapis'),
                'icon'        => 'briefcase',
            ),
        );
    }

    return apply_filters('commerce_features', $features);
}
