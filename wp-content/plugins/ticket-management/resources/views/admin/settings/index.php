<div class="wrap tm-wrap">
    <div class="tm-page-header">
        <h1><?php esc_html_e('Settings', 'ticket-management'); ?></h1>
    </div>

    <?php if (isset($_GET['message']) && $_GET['message'] === 'saved'): ?>
        <div class="notice notice-success is-dismissible">
            <p><?php esc_html_e('Settings saved.', 'ticket-management'); ?></p>
        </div>
    <?php endif; ?>

    <div class="tm-card">
        <div class="tm-card-header">
            <h2><?php esc_html_e('General Settings', 'ticket-management'); ?></h2>
        </div>
        <div class="tm-card-body">
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="tm-form">
                <input type="hidden" name="action" value="tm_save_settings">
                <?php wp_nonce_field('tm_settings_action'); ?>

                <table class="form-table">
                    <tr>
                        <th><label for="auto_assign"><?php esc_html_e('Auto Assign Tickets', 'ticket-management'); ?></label></th>
                        <td>
                            <label>
                                <input type="checkbox" name="auto_assign" id="auto_assign" value="1" <?php checked($settings['auto_assign']); ?>>
                                <?php esc_html_e('Automatically assign tickets to agents', 'ticket-management'); ?>
                            </label>
                            <p class="description"><?php esc_html_e('When enabled, tickets are assigned based on the department\'s strategy.', 'ticket-management'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="default_priority"><?php esc_html_e('Default Priority', 'ticket-management'); ?></label></th>
                        <td>
                            <select name="default_priority" id="default_priority">
                                <option value="low" <?php selected($settings['default_priority'], 'low'); ?>><?php esc_html_e('Low', 'ticket-management'); ?></option>
                                <option value="medium" <?php selected($settings['default_priority'], 'medium'); ?>><?php esc_html_e('Medium', 'ticket-management'); ?></option>
                                <option value="high" <?php selected($settings['default_priority'], 'high'); ?>><?php esc_html_e('High', 'ticket-management'); ?></option>
                                <option value="critical" <?php selected($settings['default_priority'], 'critical'); ?>><?php esc_html_e('Critical', 'ticket-management'); ?></option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label><?php esc_html_e('Notifications', 'ticket-management'); ?></label></th>
                        <td>
                            <label style="display:block;margin-bottom:8px;">
                                <input type="checkbox" name="notify_customer" value="1" <?php checked($settings['notify_customer']); ?>>
                                <?php esc_html_e('Notify customer on ticket updates', 'ticket-management'); ?>
                            </label>
                            <label>
                                <input type="checkbox" name="notify_agent" value="1" <?php checked($settings['notify_agent']); ?>>
                                <?php esc_html_e('Notify agent on new assignments', 'ticket-management'); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="tickets_per_page"><?php esc_html_e('Tickets Per Page', 'ticket-management'); ?></label></th>
                        <td>
                            <input type="number" name="tickets_per_page" id="tickets_per_page"
                                value="<?php echo esc_attr($settings['tickets_per_page']); ?>" min="5" max="100" step="5">
                            <p class="description"><?php esc_html_e('Number of tickets to display per page.', 'ticket-management'); ?></p>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary"><?php esc_html_e('Save Settings', 'ticket-management'); ?></button>
                </p>
            </form>
        </div>
    </div>
</div>
