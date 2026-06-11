<div class="wrap tm-wrap">
    <div id="tm-notices">
        <?php if ($message): ?>
            <?php echo $message; ?>
        <?php endif; ?>
    </div>

    <div class="tm-page-header">
        <h1><?php esc_html_e('Review Requests', 'ticket-management'); ?></h1>
        <div class="tm-page-actions">
            <span class="tm-badge" style="background:var(--tm-warning);color:#fff;font-size:14px;padding:4px 14px;">
                <?php echo (int) $pendingCount; ?> <?php esc_html_e('pending', 'ticket-management'); ?>
            </span>
            <span class="tm-badge" style="background:var(--tm-success);color:#fff;font-size:14px;padding:4px 14px;">
                <?php echo (int) $resolvedCount; ?> <?php esc_html_e('resolved', 'ticket-management'); ?>
            </span>
        </div>
    </div>

    <div class="tm-filters">
        <form method="get" style="display:contents">
            <input type="hidden" name="page" value="tm-accept-requests">
            <select name="department_id">
                <option value=""><?php esc_html_e('All Departments', 'ticket-management'); ?></option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo esc_attr($dept->term_id); ?>" <?php selected($_GET['department_id'] ?? '', $dept->term_id); ?>>
                        <?php echo esc_html($dept->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="button"><?php esc_html_e('Filter', 'ticket-management'); ?></button>
        </form>
    </div>

    <!-- Pending (Accept) Section -->
    <div class="tm-card" style="margin-top:20px;">
        <div class="tm-card-header">
            <h2><?php esc_html_e('Pending Acceptance', 'ticket-management'); ?></h2>
        </div>
        <div class="tm-card-body" style="padding:0;">
            <?php if (empty($pendingTickets)): ?>
                <p style="text-align:center;padding:30px;color:var(--tm-gray-400);margin:0;">
                    <?php esc_html_e('No tickets pending acceptance.', 'ticket-management'); ?>
                </p>
            <?php else: ?>
                <table class="tm-table" style="border:none;">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('ID', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Title', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Agent', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Department', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Priority', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Date', 'ticket-management'); ?></th>
                            <th style="width:160px;"><?php esc_html_e('Action', 'ticket-management'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingTickets as $ticket):
                            $meta = $pendingMeta[$ticket->id] ?? [];
                        ?>
                            <tr>
                                <td>#<?php echo esc_html($ticket->ticket_key ?? $ticket->id); ?></td>
                                <td class="tm-cell-link">
                                    <a href="?page=tm-tickets&action=show&id=<?php echo esc_attr($ticket->id); ?>">
                                        <?php echo esc_html($ticket->post_title); ?>
                                    </a>
                                </td>
                                <td><strong><?php echo esc_html($meta['agent_name'] ?? '—'); ?></strong></td>
                                <td><span class="tm-agent-badge"><?php echo esc_html($meta['dept_name'] ?? '—'); ?></span></td>
                                <td>
                                    <span class="tm-badge tm-priority-<?php echo esc_attr($ticket->priority); ?>">
                                        <?php echo esc_html($priorities[$ticket->priority]['label'] ?? $ticket->priority); ?>
                                    </span>
                                </td>
                                <td><?php echo esc_html(date_i18n(get_option('date_format'), strtotime($ticket->date_created))); ?></td>
                                <td>
                                    <div style="display:flex;gap:4px;">
                                        <form method="POST" onsubmit="return confirm('<?php esc_attr_e('Accept this ticket?', 'ticket-management'); ?>');" style="flex:1;">
                                            <?php wp_nonce_field('tm_accept'); ?>
                                            <input type="hidden" name="ticket_id" value="<?php echo (int) $ticket->id; ?>">
                                            <button type="submit" name="tm_accept_ticket" value="1" class="button button-primary" style="width:100%;">
                                                <?php esc_html_e('Accept', 'ticket-management'); ?>
                                            </button>
                                        </form>
                                        <form method="POST" onsubmit="return confirm('<?php esc_attr_e('Deny this request?', 'ticket-management'); ?>');" style="flex:1;">
                                            <?php wp_nonce_field('tm_deny'); ?>
                                            <input type="hidden" name="ticket_id" value="<?php echo (int) $ticket->id; ?>">
                                            <button type="submit" name="tm_deny_ticket" value="1" class="button" style="width:100%;background:var(--tm-danger);color:#fff;border-color:var(--tm-danger);">
                                                <?php esc_html_e('Deny', 'ticket-management'); ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Resolved (Close) Section -->
    <div class="tm-card" style="margin-top:20px;">
        <div class="tm-card-header">
            <h2><?php esc_html_e('Pending Closure', 'ticket-management'); ?></h2>
        </div>
        <div class="tm-card-body" style="padding:0;">
            <?php if (empty($resolvedTickets)): ?>
                <p style="text-align:center;padding:30px;color:var(--tm-gray-400);margin:0;">
                    <?php esc_html_e('No resolved tickets pending closure.', 'ticket-management'); ?>
                </p>
            <?php else: ?>
                <table class="tm-table" style="border:none;">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('ID', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Title', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Agent', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Department', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Priority', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Date', 'ticket-management'); ?></th>
                            <th style="width:100px;"><?php esc_html_e('Action', 'ticket-management'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resolvedTickets as $ticket):
                            $meta = $resolvedMeta[$ticket->id] ?? [];
                        ?>
                            <tr>
                                <td>#<?php echo esc_html($ticket->ticket_key ?? $ticket->id); ?></td>
                                <td class="tm-cell-link">
                                    <a href="?page=tm-tickets&action=show&id=<?php echo esc_attr($ticket->id); ?>">
                                        <?php echo esc_html($ticket->post_title); ?>
                                    </a>
                                </td>
                                <td><strong><?php echo esc_html($meta['agent_name'] ?? '—'); ?></strong></td>
                                <td><span class="tm-agent-badge"><?php echo esc_html($meta['dept_name'] ?? '—'); ?></span></td>
                                <td>
                                    <span class="tm-badge tm-priority-<?php echo esc_attr($ticket->priority); ?>">
                                        <?php echo esc_html($priorities[$ticket->priority]['label'] ?? $ticket->priority); ?>
                                    </span>
                                </td>
                                <td><?php echo esc_html(date_i18n(get_option('date_format'), strtotime($ticket->date_created))); ?></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('<?php esc_attr_e('Close this ticket?', 'ticket-management'); ?>');">
                                        <?php wp_nonce_field('tm_close'); ?>
                                        <input type="hidden" name="ticket_id" value="<?php echo (int) $ticket->id; ?>">
                                        <button type="submit" name="tm_close_ticket" value="1" class="button" style="width:100%;background:var(--tm-gray-600);color:#fff;border-color:var(--tm-gray-600);">
                                            <?php esc_html_e('Close', 'ticket-management'); ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
