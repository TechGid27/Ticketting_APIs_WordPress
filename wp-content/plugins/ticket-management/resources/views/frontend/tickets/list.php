<div class="tm-my-tickets">
    <h2><?php esc_html_e('My Tickets', 'ticket-management'); ?></h2>

    <div class="tm-status-filters">
        <a href="?tm_page=<?php echo esc_attr($page); ?>" class="tm-filter-link <?php echo empty($status) ? 'active' : ''; ?>">
            <?php esc_html_e('All', 'ticket-management'); ?>
        </a>
        <?php foreach ($statuses as $key => $s): ?>
            <a href="?status=<?php echo esc_attr($key); ?>&tm_page=<?php echo esc_attr($page); ?>"
               class="tm-filter-link <?php echo $status === $key ? 'active' : ''; ?>">
                <?php echo esc_html($s['label']); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($tickets)): ?>
        <div class="tm-ticket-list">
            <?php foreach ($tickets as $ticket): ?>
                <div class="tm-ticket-card">
                    <div class="tm-ticket-header">
                        <span class="tm-ticket-key">#<?php echo esc_html($ticket->ticket_key ?? $ticket->id); ?></span>
                        <span class="tm-status-badge tm-status-<?php echo esc_attr($ticket->post_status); ?>">
                            <?php echo esc_html($statuses[$ticket->post_status]['label'] ?? $ticket->post_status); ?>
                        </span>
                        <span class="tm-priority-badge tm-priority-<?php echo esc_attr($ticket->priority); ?>">
                            <?php echo esc_html($ticket->priority); ?>
                        </span>
                    </div>
                    <h3 class="tm-ticket-title"><?php echo esc_html($ticket->post_title); ?></h3>
                    <div class="tm-ticket-meta">
                        <span><?php echo esc_html(date_i18n(get_option('date_format'), strtotime($ticket->date_created))); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p><?php esc_html_e('No tickets found.', 'ticket-management'); ?></p>
    <?php endif; ?>
</div>
