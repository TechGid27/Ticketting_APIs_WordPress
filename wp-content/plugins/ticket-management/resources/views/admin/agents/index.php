<div class="wrap tm-wrap">
    <div class="tm-page-header">
        <h1><?php esc_html_e('Agents', 'ticket-management'); ?></h1>
    </div>

    <?php if ($message) echo $message; ?>

    <div class="tm-split-layout">
        <div class="tm-card">
            <div class="tm-card-header">
                <h2><?php esc_html_e('Assign Agent to Department', 'ticket-management'); ?></h2>
            </div>
            <div class="tm-card-body">
                <form method="post" class="tm-form">
                    <?php wp_nonce_field('tm_agent_action'); ?>
                    <input type="hidden" name="tm_assign_agent" value="1">

                    <table class="form-table">
                        <tr>
                            <th><label for="user_id"><?php esc_html_e('User', 'ticket-management'); ?></label></th>
                            <td>
                                <select name="user_id" id="user_id" required>
                                    <option value=""><?php esc_html_e('Select user...', 'ticket-management'); ?></option>
                                    <?php foreach ($agents as $agent): ?>
                                        <option value="<?php echo esc_attr($agent->ID); ?>">
                                            <?php echo esc_html($agent->display_name); ?> (<?php echo esc_html($agent->user_email); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="department_id"><?php esc_html_e('Department', 'ticket-management'); ?></label></th>
                            <td>
                                <select name="department_id" id="department_id" required>
                                    <option value=""><?php esc_html_e('Select department...', 'ticket-management'); ?></option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?php echo esc_attr($dept->id); ?>"><?php echo esc_html($dept->name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                    </table>

                    <p class="submit">
                        <button type="submit" class="button button-primary"><?php esc_html_e('Assign', 'ticket-management'); ?></button>
                    </p>
                </form>
            </div>
        </div>

        <div class="tm-card">
            <div class="tm-card-header">
                <h2><?php esc_html_e('All Agents', 'ticket-management'); ?></h2>
            </div>
            <div class="tm-card-body">
                <?php if (empty($agents)): ?>
                    <div class="tm-empty">
                        <span class="dashicons dashicons-groups"></span>
                        <p><?php esc_html_e('No agents found.', 'ticket-management'); ?></p>
                    </div>
                <?php else: ?>
                    <div class="tm-table-wrap" style="box-shadow:none;border:none;margin:0;">
                        <table class="tm-table">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e('Name', 'ticket-management'); ?></th>
                                    <th><?php esc_html_e('Email', 'ticket-management'); ?></th>
                                    <th><?php esc_html_e('Departments', 'ticket-management'); ?></th>
                                    <th><?php esc_html_e('Actions', 'ticket-management'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($agents as $agent): ?>
                                    <tr>
                                        <td><strong><?php echo esc_html($agent->display_name); ?></strong></td>
                                        <td><?php echo esc_html($agent->user_email); ?></td>
                                        <td>
                                            <?php if (!empty($agent->departments)): ?>
                                                <?php foreach ($agent->departments as $dept): ?>
                                                    <span class="tm-agent-badge">
                                                        <?php echo esc_html($dept->name); ?>
                                                        <form method="post" style="display:inline">
                                                            <?php wp_nonce_field('tm_agent_action'); ?>
                                                            <input type="hidden" name="tm_remove_agent" value="1">
                                                            <input type="hidden" name="user_id" value="<?php echo esc_attr($agent->ID); ?>">
                                                            <input type="hidden" name="department_id" value="<?php echo esc_attr($dept->id); ?>">
                                                            <button type="submit" style="background:none;border:none;color:#ef4444;cursor:pointer;font-size:12px;padding:0 2px;" title="<?php esc_attr_e('Remove', 'ticket-management'); ?>">&times;</button>
                                                        </form>
                                                    </span>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <em style="color:var(--tm-gray-400)"><?php esc_html_e('None', 'ticket-management'); ?></em>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <form method="post" style="display:inline">
                                                <?php wp_nonce_field('tm_agent_action'); ?>
                                                <input type="hidden" name="tm_remove_agent" value="1">
                                                <input type="hidden" name="user_id" value="<?php echo esc_attr($agent->ID); ?>">
                                                <?php if (!empty($agent->departments)): ?>
                                                    <select name="department_id" onchange="this.form.submit()" style="font-size:12px;">
                                                        <option value=""><?php esc_html_e('Remove from...', 'ticket-management'); ?></option>
                                                        <?php foreach ($agent->departments as $dept): ?>
                                                            <option value="<?php echo esc_attr($dept->id); ?>"><?php echo esc_html($dept->name); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                <?php endif; ?>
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
