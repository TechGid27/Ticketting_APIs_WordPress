<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tm_create_ticket'])) {
    if (!wp_verify_nonce($_POST['_wpnonce'], 'tm_create_ticket')) {
        echo '<div class="notice notice-error"><p>' . esc_html__('Security check failed.', 'ticket-management') . '</p></div>';
    } elseif (!current_user_can('tm_manage_tickets')) {
        echo '<div class="notice notice-error"><p>' . esc_html__('Permission denied.', 'ticket-management') . '</p></div>';
    } else {
        $ticketService = new \TicketManagement\Services\TicketService();
        try {
            $ticket = $ticketService->create([
                'title' => $_POST['title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'priority' => $_POST['priority'] ?? 'medium',
                'category_id' => $_POST['category_id'] ?? '',
                'department_id' => $_POST['department_id'] ?? '',
                'source' => 'admin',
            ], get_current_user_id());

            echo '<div class="notice notice-success is-dismissible"><p>' .
                sprintf(__('Ticket #%s created successfully.', 'ticket-management'), esc_html($ticket->ticket_key ?? $ticket->id)) .
                ' <a href="?page=tm-tickets&action=show&id=' . esc_attr($ticket->id) . '">' . __('View Ticket', 'ticket-management') . '</a>' .
                '</p></div>';
        } catch (\Throwable $e) {
            echo '<div class="notice notice-error"><p>' . esc_html($e->getMessage()) . '</p></div>';
        }
    }
}
?>
<div class="wrap tm-wrap">
    <div class="tm-page-header">
        <h1><?php esc_html_e('Create New Ticket', 'ticket-management'); ?></h1>
        <div class="tm-page-actions">
            <a href="?page=tm-tickets" class="button">&larr; <?php esc_html_e('Back', 'ticket-management'); ?></a>
        </div>
    </div>

    <div class="tm-card">
        <div class="tm-card-header">
            <h2><?php esc_html_e('Ticket Details', 'ticket-management'); ?></h2>
        </div>
        <div class="tm-card-body">
            <form method="post" class="tm-form">
                <?php wp_nonce_field('tm_create_ticket'); ?>
                <input type="hidden" name="tm_create_ticket" value="1">

                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="title"><?php esc_html_e('Title *', 'ticket-management'); ?></label></th>
                        <td><input type="text" name="title" id="title" class="regular-text" required style="width:100%;max-width:560px;"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="description"><?php esc_html_e('Description *', 'ticket-management'); ?></label></th>
                        <td><textarea name="description" id="description" rows="8" class="large-text" required></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="category_id"><?php esc_html_e('Category', 'ticket-management'); ?></label></th>
                        <td>
                            <select name="category_id" id="category_id">
                                <option value=""><?php esc_html_e('Select Category', 'ticket-management'); ?></option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo esc_attr($cat->term_id); ?>"><?php echo esc_html($cat->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="department_id"><?php esc_html_e('Department', 'ticket-management'); ?></label></th>
                        <td>
                            <select name="department_id" id="department_id">
                                <option value=""><?php esc_html_e('Select Department', 'ticket-management'); ?></option>
                                <?php
                                $deptService = new \TicketManagement\Services\DepartmentService();
                                $departments = $deptService->getAll();
                                ?>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo esc_attr($dept->term_id); ?>"><?php echo esc_html($dept->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="priority"><?php esc_html_e('Priority', 'ticket-management'); ?></label></th>
                        <td>
                            <select name="priority" id="priority">
                                <?php foreach ($priorities as $key => $priority): ?>
                                    <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($priority['label']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary"><?php esc_html_e('Create Ticket', 'ticket-management'); ?></button>
                    <a href="?page=tm-tickets" class="button"><?php esc_html_e('Cancel', 'ticket-management'); ?></a>
                </p>
            </form>
        </div>
    </div>
</div>
