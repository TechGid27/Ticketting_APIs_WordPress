<?php

namespace TicketManagement\Controllers\Admin;

class SettingsController
{
    public function __construct()
    {
        add_action('admin_post_tm_save_settings', [$this, 'save']);
    }

    public function index()
    {
        $settings = [
            'auto_assign' => get_option('tm_auto_assign', true),
            'default_priority' => get_option('tm_default_priority', 'medium'),
            'notify_customer' => get_option('tm_notify_customer', true),
            'notify_agent' => get_option('tm_notify_agent', true),
            'tickets_per_page' => get_option('tm_tickets_per_page', 20),
            'allow_attachments' => get_option('tm_allow_attachments', true),
            'max_file_size' => get_option('tm_max_file_size', 5),
        ];

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/settings/index.php';
        return ob_get_clean();
    }

    public function save()
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_settings_action')) {
            wp_die(__('Security check failed.', 'ticket-management'));
        }

        if (!current_user_can('tm_manage_settings')) {
            wp_die(__('You do not have permission.', 'ticket-management'));
        }

        $settings = [
            'tm_auto_assign' => (int) ($_POST['auto_assign'] ?? 0),
            'tm_default_priority' => sanitize_text_field($_POST['default_priority'] ?? 'medium'),
            'tm_notify_customer' => (int) ($_POST['notify_customer'] ?? 0),
            'tm_notify_agent' => (int) ($_POST['notify_agent'] ?? 0),
            'tm_tickets_per_page' => (int) ($_POST['tickets_per_page'] ?? 20),
            'tm_allow_attachments' => (int) ($_POST['allow_attachments'] ?? 0),
            'tm_max_file_size' => (int) ($_POST['max_file_size'] ?? 5),
        ];

        foreach ($settings as $key => $value) {
            update_option($key, $value);
        }

        wp_redirect(add_query_arg('message', 'saved', wp_get_referer()));
        exit;
    }
}
