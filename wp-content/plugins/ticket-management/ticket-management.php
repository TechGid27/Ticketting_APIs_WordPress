<?php

/**
 * Plugin Name: Ticket Management
 * Plugin URI:  https://example.com/ticket-management
 * Description: Enterprise-grade ticket management system with categories, departments, and knowledgebase.
 * Version:     1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author:      Gideon Ayao
 * Author URI:  https://example.com
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ticket-management
 * Domain Path: /resources/languages
 */

defined('ABSPATH') || exit;

define('TM_VERSION', '1.0.0');
define('TM_PLUGIN_FILE', __FILE__);
define('TM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('TM_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TM_PLUGIN_BASENAME', plugin_basename(__FILE__));

if (file_exists(TM_PLUGIN_DIR . 'vendor/autoload.php')) {
    require_once TM_PLUGIN_DIR . 'vendor/autoload.php';
} else {
    spl_autoload_register(function ($class) {
        $prefix = 'TicketManagement\\';
        $base_dir = TM_PLUGIN_DIR . 'app/';

        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }

        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

        if (file_exists($file)) {
            require $file;
        }
    });
}

register_activation_hook(__FILE__, ['TicketManagement\\Providers\\PluginServiceProvider', 'activate']);
register_deactivation_hook(__FILE__, ['TicketManagement\\Providers\\PluginServiceProvider', 'deactivate']);

add_action('plugins_loaded', ['TicketManagement\\Providers\\PluginServiceProvider', 'init']);
