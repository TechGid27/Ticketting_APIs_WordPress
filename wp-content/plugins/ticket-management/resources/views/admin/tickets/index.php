<div class="wrap tm-wrap">
    <div class="tm-page-header">
        <h1><?php esc_html_e('All Tickets', 'ticket-management'); ?></h1>
        <div class="tm-page-actions">
            <?php if (current_user_can('tm_manage_tickets')): ?>
                <a href="?page=tm-tickets&action=create" class="page-title-action"><?php esc_html_e('Add New', 'ticket-management'); ?></a>
            <?php endif; ?>
        </div>
    </div>

    <div class="tm-filters">
        <form method="get" style="display:contents">
            <input type="hidden" name="page" value="tm-tickets">
            <select name="status">
                <option value=""><?php esc_html_e('All Statuses', 'ticket-management'); ?></option>
                <?php foreach ($statuses as $key => $status): ?>
                    <option value="<?php echo esc_attr($key); ?>" <?php selected($_GET['status'] ?? '', $key); ?>>
                        <?php echo esc_html($status['label']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="department_id">
                <option value=""><?php esc_html_e('All Departments', 'ticket-management'); ?></option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo esc_attr($dept->term_id); ?>" <?php selected($_GET['department_id'] ?? '', $dept->term_id); ?>>
                        <?php echo esc_html($dept->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="priority">
                <option value=""><?php esc_html_e('All Priorities', 'ticket-management'); ?></option>
                <?php foreach ($priorities as $key => $priority): ?>
                    <option value="<?php echo esc_attr($key); ?>" <?php selected($_GET['priority'] ?? '', $key); ?>>
                        <?php echo esc_html($priority['label']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="button"><?php esc_html_e('Filter', 'ticket-management'); ?></button>
        </form>
    </div>

    <div class="tm-table-wrap">
        <table class="tm-table">
            <thead>
                <tr>
                    <th><?php esc_html_e('ID', 'ticket-management'); ?></th>
                    <th><?php esc_html_e('Title', 'ticket-management'); ?></th>
                    <th><?php esc_html_e('Status', 'ticket-management'); ?></th>
                    <th><?php esc_html_e('Priority', 'ticket-management'); ?></th>
                    <th><?php esc_html_e('Department', 'ticket-management'); ?></th>
                    <th><?php esc_html_e('Created By', 'ticket-management'); ?></th>
                    <th><?php esc_html_e('Date', 'ticket-management'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tickets)): ?>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td>#<?php echo esc_html($ticket->ticket_key ?? $ticket->id); ?></td>
                            <td class="tm-cell-link">
                                <a href="?page=tm-tickets&action=show&id=<?php echo esc_attr($ticket->id); ?>">
                                    <?php echo esc_html($ticket->post_title); ?>
                                </a>
                            </td>
                            <td>
                                <span class="tm-status tm-status-<?php echo esc_attr($ticket->post_status); ?>">
                                    <?php echo esc_html($statuses[$ticket->post_status]['label'] ?? $ticket->post_status); ?>
                                </span>
                            </td>
                            <td>
                                <span class="tm-priority tm-priority-<?php echo esc_attr($ticket->priority); ?>">
                                    <?php echo esc_html($priorities[$ticket->priority]['label'] ?? $ticket->priority); ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $deptTerms = wp_get_object_terms($ticket->post_id, 'tm_ticket_department');
                                if (!empty($deptTerms) && !is_wp_error($deptTerms)):
                                    echo '<span class="tm-agent-badge">' . esc_html($deptTerms[0]->name) . '</span>';
                                else:
                                    echo '<em style="color:var(--tm-gray-400)">—</em>';
                                endif;
                                ?>
                            </td>
                            <td><?php echo esc_html(get_the_author_meta('display_name', $ticket->post_author)); ?></td>
                            <td><?php echo esc_html(date_i18n(get_option('date_format'), strtotime($ticket->date_created))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">
                            <div class="tm-empty">
                                <span class="dashicons dashicons-tickets-alt"></span>
                                <p><?php esc_html_e('No tickets found.', 'ticket-management'); ?></p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
