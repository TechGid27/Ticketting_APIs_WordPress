<?php

namespace TicketManagement\Providers;

use TicketManagement\Database\Migrator;

class PluginServiceProvider
{
    private static $instance = null;
    private static $migrator = null;

    public static function init()
    {
        if (self::$instance !== null) {
            return;
        }

        self::$instance = new self();
        self::$migrator = new Migrator();

        self::loadTextDomain();
        self::registerCapabilities();
        self::registerAdminMenus();
        self::registerApiRoutes();
        self::registerShortcodes();
        self::registerAdminActions();
        self::registerAjaxHandlers();
        self::registerAssets();

        add_action('init', function () {
            self::registerPostTypes();
            self::registerTaxonomies();
        });

        self::runMigrations();
    }

    public static function activate()
    {
        self::registerCapabilities();
        self::registerPostTypes();
        self::registerTaxonomies();
        flush_rewrite_rules();

        $migrator = new Migrator();
        $migrator->runAll();
    }

    public static function deactivate()
    {
        flush_rewrite_rules();
    }

    private static function loadTextDomain()
    {
        load_plugin_textdomain(
            'ticket-management',
            false,
            dirname(TM_PLUGIN_BASENAME) . '/resources/languages'
        );
    }

    private static function registerPostTypes()
    {
        $config = include TM_PLUGIN_DIR . 'config/app.php';

        register_post_type($config['post_types']['ticket'], [
            'labels' => [
                'name' => __('Tickets', 'ticket-management'),
                'singular_name' => __('Ticket', 'ticket-management'),
                'add_new' => __('Add New Ticket', 'ticket-management'),
                'add_new_item' => __('Add New Ticket', 'ticket-management'),
                'edit_item' => __('Edit Ticket', 'ticket-management'),
                'view_item' => __('View Ticket', 'ticket-management'),
                'search_items' => __('Search Tickets', 'ticket-management'),
                'not_found' => __('No tickets found', 'ticket-management'),
                'not_found_in_trash' => __('No tickets found in trash', 'ticket-management'),
            ],
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => false,
            'show_in_rest' => true,
            'rest_base' => 'tm-tickets',
            'supports' => ['title', 'editor', 'author', 'comments', 'custom-fields'],
            'capabilities' => [
                'read_post' => 'tm_read_ticket',
                'edit_post' => 'tm_edit_ticket',
                'delete_post' => 'tm_delete_ticket',
                'create_posts' => 'tm_submit_ticket',
                'publish_posts' => 'tm_edit_ticket',
                'edit_others_posts' => 'tm_manage_tickets',
                'delete_others_posts' => 'tm_manage_tickets',
                'read_private_posts' => 'tm_read_ticket',
                'edit_published_posts' => 'tm_edit_ticket',
                'delete_published_posts' => 'tm_delete_ticket',
            ],
            'rewrite' => ['slug' => 'tickets'],
        ]);

        register_post_type($config['post_types']['kb_article'], [
            'labels' => [
                'name' => __('Knowledgebase', 'ticket-management'),
                'singular_name' => __('Article', 'ticket-management'),
                'add_new' => __('Add New Article', 'ticket-management'),
                'add_new_item' => __('Add New Article', 'ticket-management'),
                'edit_item' => __('Edit Article', 'ticket-management'),
                'view_item' => __('View Article', 'ticket-management'),
                'search_items' => __('Search Articles', 'ticket-management'),
                'not_found' => __('No articles found', 'ticket-management'),
            ],
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => false,
            'show_in_rest' => true,
            'rest_base' => 'tm-knowledgebase',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
            'rewrite' => ['slug' => 'knowledgebase'],
        ]);
    }

    private static function registerTaxonomies()
    {
        $config = include TM_PLUGIN_DIR . 'config/app.php';

        register_taxonomy($config['taxonomies']['ticket_category'], $config['post_types']['ticket'], [
            'labels' => [
                'name' => __('Ticket Categories', 'ticket-management'),
                'singular_name' => __('Ticket Category', 'ticket-management'),
                'search_items' => __('Search Categories', 'ticket-management'),
                'all_items' => __('All Categories', 'ticket-management'),
                'edit_item' => __('Edit Category', 'ticket-management'),
                'add_new_item' => __('Add New Category', 'ticket-management'),
                'parent_item' => __('Parent Category', 'ticket-management'),
                'parent_item_colon' => __('Parent Category:', 'ticket-management'),
            ],
            'hierarchical' => true,
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => false,
            'show_in_rest' => true,
            'rewrite' => ['slug' => 'ticket-category'],
        ]);

        register_taxonomy($config['taxonomies']['ticket_department'], $config['post_types']['ticket'], [
            'labels' => [
                'name' => __('Departments', 'ticket-management'),
                'singular_name' => __('Department', 'ticket-management'),
                'search_items' => __('Search Departments', 'ticket-management'),
                'all_items' => __('All Departments', 'ticket-management'),
                'edit_item' => __('Edit Department', 'ticket-management'),
                'add_new_item' => __('Add New Department', 'ticket-management'),
                'parent_item' => __('Parent Department', 'ticket-management'),
                'parent_item_colon' => __('Parent Department:', 'ticket-management'),
            ],
            'hierarchical' => true,
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => false,
            'show_in_rest' => true,
            'rewrite' => ['slug' => 'department'],
        ]);

        register_taxonomy($config['taxonomies']['kb_category'], $config['post_types']['kb_article'], [
            'labels' => [
                'name' => __('KB Categories', 'ticket-management'),
                'singular_name' => __('KB Category', 'ticket-management'),
                'search_items' => __('Search KB Categories', 'ticket-management'),
                'all_items' => __('All KB Categories', 'ticket-management'),
                'edit_item' => __('Edit KB Category', 'ticket-management'),
                'add_new_item' => __('Add New KB Category', 'ticket-management'),
                'parent_item' => __('Parent KB Category', 'ticket-management'),
                'parent_item_colon' => __('Parent KB Category:', 'ticket-management'),
            ],
            'hierarchical' => true,
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => false,
            'show_in_rest' => true,
            'rewrite' => ['slug' => 'kb-category'],
        ]);
    }

    private static function registerCapabilities()
    {
        $capabilities = include TM_PLUGIN_DIR . 'config/capabilities.php';

        foreach ($capabilities as $roleName => $caps) {
            $role = get_role($roleName);
            if (!$role) {
                add_role($roleName, ucwords(str_replace('_', ' ', $roleName)), $caps);
            } else {
                foreach ($caps as $cap => $grant) {
                    $role->add_cap($cap, $grant);
                }
            }
        }

        $admin = get_role('administrator');
        if ($admin) {
            $allCaps = [
                'tm_read_ticket', 'tm_edit_ticket', 'tm_reply_ticket',
                'tm_assign_ticket', 'tm_delete_ticket', 'tm_read_own_ticket',
                'tm_submit_ticket', 'tm_reply_own_ticket',
                'tm_manage_tickets', 'tm_manage_categories', 'tm_manage_departments',
                'tm_manage_settings', 'tm_manage_knowledgebase',
                'tm_export_tickets', 'tm_read_knowledgebase',
            ];
            foreach ($allCaps as $cap) {
                $admin->add_cap($cap, true);
            }
        }
    }

    private static function registerAdminMenus()
    {
        add_action('admin_menu', function () {
            $menu = include TM_PLUGIN_DIR . 'config/menus.php';

            if (current_user_can('tm_manage_tickets')) {
                $menu['submenus'] = array_values(array_filter($menu['submenus'], function ($sub) {
                    return $sub['menu_slug'] !== 'tm-my-tickets';
                }));
            }

            add_menu_page(
                $menu['main']['page_title'],
                $menu['main']['menu_title'],
                $menu['main']['capability'],
                $menu['main']['menu_slug'],
                [self::class, 'renderAdminPage'],
                $menu['main']['icon'],
                $menu['main']['position']
            );

            foreach ($menu['submenus'] as $submenu) {
                add_submenu_page(
                    $menu['main']['menu_slug'],
                    $submenu['page_title'],
                    $submenu['menu_title'],
                    $submenu['capability'],
                    $submenu['menu_slug'],
                    [self::class, 'renderAdminPage']
                );
            }
        });
    }

    public static function renderAdminPage()
    {
        $screen = get_current_screen();
        $menu = include TM_PLUGIN_DIR . 'config/menus.php';
        $parentSlug = $menu['main']['menu_slug'];
        $route = '';
        $action = $_GET['action'] ?? '';

        if ($screen) {
            $parts = explode('_page_', $screen->id);
            $route = end($parts);

            if (strpos($screen->id, 'toplevel_page_') !== false) {
                $route = str_replace('toplevel_page_', '', $screen->id);
            }
        }

        if (empty($route)) {
            $route = $parentSlug;
        }

        if ($route === $parentSlug) {
            $dashboardClass = 'TicketManagement\\Controllers\\Admin\\DashboardController';
            if (class_exists($dashboardClass)) {
                $controller = new $dashboardClass();
                echo $controller->index();
            }
            return;
        }

        $routes = include TM_PLUGIN_DIR . 'routes/admin.php';
        $routeKey = preg_replace('/^tm-/', '', $route);

        if (!empty($action) && isset($routes[$routeKey][$action])) {
            $config = $routes[$routeKey][$action];
            $controllerClass = 'TicketManagement\\Controllers\\' . $config['controller'];
            if (class_exists($controllerClass)) {
                $controller = new $controllerClass();
                $method = $config['method'];
                if (method_exists($controller, $method)) {
                    echo $controller->$method();
                }
            }
            return;
        }

        foreach ($menu['submenus'] as $submenu) {
            if ($submenu['menu_slug'] === $route) {
                $parts = explode('@', $submenu['controller']);
                $controllerClass = 'TicketManagement\\Controllers\\' . $parts[0];
                $method = $parts[1] ?? 'index';

                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    if (method_exists($controller, $method)) {
                        echo $controller->$method();
                    }
                }
                return;
            }
        }
    }

    private static function registerApiRoutes()
    {
        add_action('rest_api_init', function () {
            $api = include TM_PLUGIN_DIR . 'routes/api.php';
            $namespace = $api['namespace'];

            foreach ($api['routes'] as $route => $methods) {
                $args = [];
                foreach ($methods as $method => $handler) {
                    $args[] = [
                        'methods' => $method,
                        'callback' => function ($request) use ($handler) {
                            $controller = new $handler[0]();
                            return call_user_func([$controller, $handler[1]], $request);
                        },
                        'permission_callback' => '__return_true',
                    ];
                }
                register_rest_route($namespace, '/' . $route, $args);
            }
        });
    }

    private static function registerShortcodes()
    {
        $shortcodes = include TM_PLUGIN_DIR . 'routes/web.php';

        foreach ($shortcodes['shortcodes'] as $tag => $config) {
            add_shortcode($tag, function ($atts, $content = null) use ($config) {
                $controllerClass = 'TicketManagement\\Controllers\\' . $config['controller'];
                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    $method = $config['method'];
                    if (method_exists($controller, $method)) {
                        return $controller->$method($atts, $content);
                    }
                }
                return '<p>' . __('Shortcode not available.', 'ticket-management') . '</p>';
            });
        }
    }

    private static function registerAdminActions()
    {
        add_action('admin_init', function () {
            $page = $_GET['page'] ?? '';
            $action = $_GET['action'] ?? '';

            if ($page !== 'tm-import' || $action !== 'download-sample') {
                return;
            }

            if (!current_user_can('tm_manage_tickets')) {
                wp_die(__('Permission denied.', 'ticket-management'));
            }

            $controller = new \TicketManagement\Controllers\Admin\ImportController();
            $controller->downloadSample();
        });
    }

    private static function registerAjaxHandlers()
    {
        add_action('wp_ajax_tm_reorder_categories', function () {
            if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'wp_rest')) {
                wp_send_json_error('Security check failed.');
            }

            if (!current_user_can('tm_manage_categories')) {
                wp_send_json_error('Permission denied.');
            }

            $service = new \TicketManagement\Services\CategoryService();
            $service->reorder($_POST['category_ids'] ?? []);
            wp_send_json_success();
        });
    }

    private static function registerAssets()
    {
        add_action('admin_enqueue_scripts', function () {
            wp_enqueue_style('tm-admin', TM_PLUGIN_URL . 'resources/assets/css/admin.css', [], TM_VERSION);
            wp_enqueue_script('tm-admin', TM_PLUGIN_URL . 'resources/assets/js/admin.js', ['jquery'], TM_VERSION, true);
            wp_localize_script('tm-admin', 'TM_ADMIN', [
                'ajax_url' => admin_url('admin-ajax.php'),
                'rest_url' => rest_url('tm/v1/'),
                'nonce' => wp_create_nonce('wp_rest'),
            ]);
        });

        add_action('wp_enqueue_scripts', function () {
            wp_enqueue_style('tm-frontend', TM_PLUGIN_URL . 'resources/assets/css/frontend.css', [], TM_VERSION);
            wp_enqueue_script('tm-frontend', TM_PLUGIN_URL . 'resources/assets/js/frontend.js', ['jquery'], TM_VERSION, true);
            wp_localize_script('tm-frontend', 'TM_FRONTEND', [
                'ajax_url' => admin_url('admin-ajax.php'),
                'rest_url' => rest_url('tm/v1/'),
                'nonce' => wp_create_nonce('wp_rest'),
                'loading_text' => __('Loading...', 'ticket-management'),
                'select_category' => __('Select Category', 'ticket-management'),
                'required_fields' => __('Please fill in all required fields.', 'ticket-management'),
                'solved_title' => __('Great, your issue is solved!', 'ticket-management'),
                'solved_message' => __('We are glad the knowledgebase article helped you. No need to submit a ticket.', 'ticket-management'),
            ]);
        });
    }

    private static function runMigrations()
    {
        $dbVersion = get_option('tm_db_version', 0);
        $configVersion = include TM_PLUGIN_DIR . 'config/app.php';
        $targetVersion = $configVersion['db_version'];

        if ((int) $dbVersion < $targetVersion) {
            self::$migrator->runAll();
            update_option('tm_db_version', $targetVersion);
        }
    }
}
