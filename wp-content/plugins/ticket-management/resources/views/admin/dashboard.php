<div class="wrap tm-wrap">
    <div class="tm-page-header">
        <h1><?php esc_html_e('Dashboard', 'ticket-management'); ?></h1>
    </div>

    <div class="tm-stats-grid">
        <div class="tm-stat-card">
            <span class="tm-stat-label"><?php esc_html_e('Total Tickets', 'ticket-management'); ?></span>
            <span class="tm-stat-value"><?php echo esc_html($stats['total'] ?? 0); ?></span>
        </div>
        <?php if (!empty($stats['by_status'])): ?>
            <?php foreach ($stats['by_status'] as $status): ?>
                <div class="tm-stat-card tm-stat-<?php echo esc_attr($status->status); ?>">
                    <span class="tm-stat-label"><?php echo esc_html(ucfirst(str_replace('_', ' ', $status->status))); ?></span>
                    <span class="tm-stat-value"><?php echo esc_html($status->count); ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="tm-card">
        <div class="tm-card-header">
            <h2><?php esc_html_e('Recent Tickets', 'ticket-management'); ?></h2>
            <a href="?page=tm-tickets" class="button"><?php esc_html_e('View All', 'ticket-management'); ?></a>
        </div>
        <div class="tm-card-body" style="padding:0;">
            <?php if (!empty($recentTickets)): ?>
                <table class="tm-table" style="border:none;">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('ID', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Title', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Status', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Priority', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Date', 'ticket-management'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentTickets as $ticket): ?>
                            <tr>
                                <td>#<?php echo esc_html($ticket->ticket_key ?? $ticket->id); ?></td>
                                <td class="tm-cell-link">
                                    <a href="?page=tm-tickets&action=show&id=<?php echo esc_attr($ticket->id); ?>">
                                        <?php echo esc_html($ticket->post_title); ?>
                                    </a>
                                </td>
                                <td><span class="tm-status tm-status-<?php echo esc_attr($ticket->post_status); ?>"><?php echo esc_html($ticket->post_status); ?></span></td>
                                <td><span class="tm-priority tm-priority-<?php echo esc_attr($ticket->priority); ?>"><?php echo esc_html($ticket->priority); ?></span></td>
                                <td><?php echo esc_html(date_i18n(get_option('date_format'), strtotime($ticket->date_created))); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="tm-empty" style="padding:24px;">
                    <p><?php esc_html_e('No tickets yet.', 'ticket-management'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
