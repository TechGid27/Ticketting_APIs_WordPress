<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tm_action'])) {
    if (!wp_verify_nonce($_POST['_wpnonce'], 'tm_department_action')) {
        echo '<div class="notice notice-error"><p>' . esc_html__('Security check failed.', 'ticket-management') . '</p></div>';
    } elseif (isset($_POST['tm_action'])) {
        $service = new \TicketManagement\Services\DepartmentService();
        try {
            if ($_POST['tm_action'] === 'create') {
                $service->create([
                    'name' => $_POST['name'] ?? '',
                    'email' => $_POST['email'] ?? '',
                    'color' => $_POST['color'] ?? '#6b7280',
                    'description' => $_POST['description'] ?? '',
                    'auto_assign' => (int) ($_POST['auto_assign'] ?? 0),
                    'assign_strategy' => $_POST['assign_strategy'] ?? 'round_robin',
                ]);
                echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Department created.', 'ticket-management') . '</p></div>';
            } elseif ($_POST['tm_action'] === 'delete' && !empty($_POST['id'])) {
                $service->delete((int) $_POST['id']);
                echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Department deleted.', 'ticket-management') . '</p></div>';
            }
        } catch (\Throwable $e) {
            echo '<div class="notice notice-error"><p>' . esc_html($e->getMessage()) . '</p></div>';
        }
    }
}
?>
<div class="wrap tm-wrap">
    <div class="tm-page-header">
        <h1><?php esc_html_e('Departments', 'ticket-management'); ?></h1>
    </div>

    <div class="tm-split-layout">
        <div class="tm-card">
            <div class="tm-card-header">
                <h2><?php esc_html_e('Add New Department', 'ticket-management'); ?></h2>
            </div>
            <div class="tm-card-body">
                <form method="post" class="tm-form">
                    <?php wp_nonce_field('tm_department_action'); ?>
                    <input type="hidden" name="tm_action" value="create">

                    <table class="form-table">
                        <tr>
                            <th><label for="dept-name"><?php esc_html_e('Name', 'ticket-management'); ?></label></th>
                            <td><input type="text" name="name" id="dept-name" class="regular-text" required></td>
                        </tr>
                        <tr>
                            <th><label for="dept-email"><?php esc_html_e('Email', 'ticket-management'); ?></label></th>
                            <td><input type="email" name="email" id="dept-email" class="regular-text" placeholder="support@example.com"></td>
                        </tr>
                        <tr>
                            <th><label for="dept-color"><?php esc_html_e('Color', 'ticket-management'); ?></label></th>
                            <td><input type="color" name="color" id="dept-color" value="#6b7280"></td>
                        </tr>
                        <tr>
                            <th><label for="dept-auto"><?php esc_html_e('Auto Assign', 'ticket-management'); ?></label></th>
                            <td>
                                <input type="checkbox" name="auto_assign" id="dept-auto" value="1" checked>
                                <p class="description"><?php esc_html_e('Automatically assign incoming tickets to agents.', 'ticket-management'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="dept-strategy"><?php esc_html_e('Strategy', 'ticket-management'); ?></label></th>
                            <td>
                                <select name="assign_strategy" id="dept-strategy">
                                    <option value="round_robin"><?php esc_html_e('Round Robin', 'ticket-management'); ?></option>
                                    <option value="least_busy"><?php esc_html_e('Least Busy', 'ticket-management'); ?></option>
                                    <option value="random"><?php esc_html_e('Random', 'ticket-management'); ?></option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="dept-desc"><?php esc_html_e('Description', 'ticket-management'); ?></label></th>
                            <td><textarea name="description" id="dept-desc" rows="3" class="large-text"></textarea></td>
                        </tr>
                    </table>

                    <p class="submit">
                        <button type="submit" class="button button-primary"><?php esc_html_e('Add Department', 'ticket-management'); ?></button>
                    </p>
                </form>
            </div>
        </div>

        <div class="tm-card">
            <div class="tm-card-header">
                <h2><?php esc_html_e('All Departments', 'ticket-management'); ?></h2>
            </div>
            <div class="tm-card-body">
                <?php if (empty($departments)): ?>
                    <div class="tm-empty">
                        <span class="dashicons dashicons-networking"></span>
                        <p><?php esc_html_e('No departments yet.', 'ticket-management'); ?></p>
                    </div>
                <?php else: ?>
                    <div class="tm-table-wrap" style="box-shadow:none;border:none;margin:0;">
                        <table class="tm-table">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e('Name', 'ticket-management'); ?></th>
                                    <th><?php esc_html_e('Agents', 'ticket-management'); ?></th>
                                    <th><?php esc_html_e('Tickets', 'ticket-management'); ?></th>
                                    <th><?php esc_html_e('Strategy', 'ticket-management'); ?></th>
                                    <th><?php esc_html_e('Actions', 'ticket-management'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departments as $dept): ?>
                                    <tr>
                                        <td>
                                            <span class="tm-color-dot" style="background:<?php echo esc_attr($dept->color ?? '#6b7280'); ?>"></span>
                                            <?php echo esc_html($dept->name); ?>
                                        </td>
                                        <td><?php echo esc_html($dept->agent_count ?? 0); ?></td>
                                        <td><?php echo esc_html($dept->ticket_count ?? 0); ?></td>
                                        <td><span class="tm-priority tm-priority-medium" style="text-transform:capitalize"><?php echo esc_html(str_replace('_', ' ', $dept->assign_strategy ?? 'round_robin')); ?></span></td>
                                        <td>
                                            <form method="post" style="display:inline">
                                                <?php wp_nonce_field('tm_department_action'); ?>
                                                <input type="hidden" name="tm_action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo esc_attr($dept->id); ?>">
                                                <button type="submit" class="button-link-delete"
                                                    onclick="return confirm('<?php esc_attr_e('Delete this department?', 'ticket-management'); ?>')">
                                                    <?php esc_html_e('Delete', 'ticket-management'); ?>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
