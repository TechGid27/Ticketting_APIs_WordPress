<div id="tm-notices" style="position:fixed!important;bottom:20px!important;left:180px!important;z-index:9999;max-width:400px;">
    <?php if ($message): ?>
        <?php echo $message; ?>
    <?php endif; ?>
</div>
<div class="wrap tm-wrap">

    <div class="tm-page-header">
        <h1>
            <?php esc_html_e('Ticket #', 'ticket-management'); ?><?php echo esc_html($id); ?>
        </h1>
        <div class="tm-page-actions">
            <a href="?page=<?php echo esc_attr($backPage); ?>" class="button">&larr; <?php esc_html_e('Back', 'ticket-management'); ?></a>
            <?php if (!empty($ticket)): ?>
                <a href="?page=tm-tickets&action=edit&id=<?php echo (int) $id; ?>" class="button button-secondary">
                    <?php esc_html_e('Edit', 'ticket-management'); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($ticket)): ?>
        <div class="notice notice-error"><p><?php esc_html_e('Ticket not found.', 'ticket-management'); ?></p></div>
        </div>
        <?php return; ?>
    <?php endif; ?>

    <div class="tm-detail-grid" style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start;">

        <!-- Main Details -->
        <div class="tm-card">
            <div class="tm-card-header"><h2><?php esc_html_e('Details', 'ticket-management'); ?></h2></div>
            <div class="tm-card-body">
                <table class="form-table">
                    <tr>
                        <th style="width:140px;"><?php esc_html_e('Title', 'ticket-management'); ?></th>
                        <td><strong><?php echo esc_html($ticket->title); ?></strong></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Description', 'ticket-management'); ?></th>
                        <td style="white-space:pre-wrap;"><?php echo esc_html($ticket->description); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Created by', 'ticket-management'); ?></th>
                        <td><?php echo esc_html($ticket->customer_name ?? '—'); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Created at', 'ticket-management'); ?></th>
                        <td><?php echo esc_html($ticket->created_at ?? '—'); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Updated at', 'ticket-management'); ?></th>
                        <td><?php echo esc_html($ticket->updated_at ?? '—'); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Meta Sidebar -->
        <div class="tm-card">
            <div class="tm-card-header"><h2><?php esc_html_e('Meta', 'ticket-management'); ?></h2></div>
            <div class="tm-card-body">
                <table class="form-table">
                    <tr>
                        <th><?php esc_html_e('Status', 'ticket-management'); ?></th>
                        <td>
                            <span class="tm-badge tm-status-<?php echo esc_attr($ticket->post_status ?? 'new'); ?>">
                                <?php echo esc_html($statuses[$ticket->post_status]['label'] ?? $ticket->post_status); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Priority', 'ticket-management'); ?></th>
                        <td>
                            <span class="tm-badge tm-priority-<?php echo esc_attr($ticket->priority ?? 'medium'); ?>">
                                <?php echo esc_html(ucfirst($ticket->priority ?? 'medium')); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Category', 'ticket-management'); ?></th>
                        <td><?php echo esc_html($catName ?? '—'); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Department', 'ticket-management'); ?></th>
                        <td><?php echo esc_html($deptName ?? '—'); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Assigned To', 'ticket-management'); ?></th>
                        <td>
                            <?php if ($assignedUser): ?>
                                <span class="tm-badge tm-badge-assigned">
                                    <?php echo get_avatar($assignedUser->ID, 20, '', '', ['class' => 'avatar-claim']); ?>
                                    <?php echo esc_html($assignedUser->display_name); ?>
                                </span>
                            <?php else: ?>
                                <span style="color:var(--tm-gray-400);"><?php esc_html_e('Unassigned', 'ticket-management'); ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <!-- Workflow Actions -->
                <div style="margin-top:20px;display:flex;flex-direction:column;gap:8px;">
                    <?php
                    $currentStatus = $ticket->post_status ?? 'new';
                    ?>

                    <?php if ($currentStatus === 'new' && !$assignedTo && !$isAdmin): ?>
                        <form method="POST">
                            <?php wp_nonce_field('tm_get_ticket'); ?>
                            <button type="submit" name="tm_get_ticket" value="1" class="button button-primary" style="width:100%;text-align:center;">
                                <?php esc_html_e('Get Ticket', 'ticket-management'); ?>
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if ($currentStatus === 'in_progress' && $isAdmin): ?>
                        <form method="POST">
                            <?php wp_nonce_field('tm_accept'); ?>
                            <button type="submit" name="tm_accept" value="1" class="button button-primary" style="width:100%;text-align:center;">
                                <?php esc_html_e('Accept', 'ticket-management'); ?>
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if ($currentStatus === 'on_hold' && $isAssignedAgent): ?>
                        <form method="POST">
                            <?php wp_nonce_field('tm_resolve'); ?>
                            <button type="submit" name="tm_resolve" value="1" class="button" style="width:100%;text-align:center;background:var(--tm-success);color:#fff;border-color:var(--tm-success);">
                                <?php esc_html_e('Mark Resolved', 'ticket-management'); ?>
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if ($currentStatus === 'resolved' && $isAdmin): ?>
                        <form method="POST">
                            <?php wp_nonce_field('tm_close'); ?>
                            <button type="submit" name="tm_close" value="1" class="button" style="width:100%;text-align:center;background:var(--tm-gray-600);color:#fff;border-color:var(--tm-gray-600);">
                                <?php esc_html_e('Close Ticket', 'ticket-management'); ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>
