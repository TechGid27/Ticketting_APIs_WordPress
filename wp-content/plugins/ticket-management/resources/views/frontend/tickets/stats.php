<div class="tm-ticket-stats">
    <h2><?php esc_html_e('Ticket Stats', 'ticket-management'); ?></h2>
    <?php if ($stats): ?>
        <p><strong><?php esc_html_e('Total Tickets:', 'ticket-management'); ?></strong> <?php echo esc_html($stats['total'] ?? 0); ?></p>
    <?php else: ?>
        <p><?php esc_html_e('Please log in to see your stats.', 'ticket-management'); ?></p>
    <?php endif; ?>
</div>
