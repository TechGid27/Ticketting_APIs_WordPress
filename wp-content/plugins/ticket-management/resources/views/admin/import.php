<div class="wrap tm-wrap">
    <div class="tm-page-header">
        <h1><?php esc_html_e('Import Tickets', 'ticket-management'); ?></h1>
    </div>

    <div class="tm-import-notice">
        <p style="margin:0 0 12px;"><?php esc_html_e('Upload a CSV or Excel file to bulk import tickets. The file should have headers in the first row. We will auto-map common column names.', 'ticket-management'); ?></p>
        <a href="?page=tm-import&action=download-sample" class="button button-primary">
            <?php esc_html_e('Download Sample XLSX', 'ticket-management'); ?>
        </a>
    </div>

    <?php if (!empty($result['error'])): ?>
        <div class="notice notice-error">
            <p><?php echo esc_html($result['error']); ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($result['preview'])): ?>
        <?php $preview = $result['preview']; ?>
        <div class="tm-import-preview">
            <div class="tm-card-header">
                <h2><?php esc_html_e('Preview', 'ticket-management'); ?></h2>
                <span style="font-size:13px;color:var(--tm-gray-500);">
                    <?php printf(__('%d rows — %d valid, %d invalid', 'ticket-management'), $preview['total'], $preview['analysis']['valid'], $preview['analysis']['invalid']); ?>
                </span>
            </div>

            <?php if (!empty($preview['analysis']['errors'])): ?>
                <div class="notice notice-warning">
                    <h3 style="margin:0 0 8px;"><?php esc_html_e('Warnings', 'ticket-management'); ?></h3>
                    <ul style="margin:0;">
                        <?php foreach ($preview['analysis']['errors'] as $err): ?>
                            <li><?php echo esc_html($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($preview['analysis']['detected_categories']) || !empty($preview['analysis']['priorities'])): ?>
                <div style="display:flex;gap:24px;flex-wrap:wrap;margin-bottom:20px;">
                    <?php if (!empty($preview['analysis']['detected_categories'])): ?>
                        <div>
                            <strong style="font-size:13px;color:var(--tm-gray-600);"><?php esc_html_e('Detected Categories:', 'ticket-management'); ?></strong>
                            <div style="margin-top:4px;display:flex;gap:4px;flex-wrap:wrap;">
                                <?php foreach ($preview['analysis']['detected_categories'] as $cat): ?>
                                    <span class="tm-agent-badge"><?php echo esc_html($cat); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($preview['analysis']['priorities'])): ?>
                        <div>
                            <strong style="font-size:13px;color:var(--tm-gray-600);"><?php esc_html_e('Priority Distribution:', 'ticket-management'); ?></strong>
                            <div style="margin-top:4px;display:flex;gap:4px;flex-wrap:wrap;">
                                <?php foreach ($preview['analysis']['priorities'] as $p => $c): ?>
                                    <span class="tm-priority tm-priority-<?php echo esc_attr($p); ?>"><?php echo esc_html(ucfirst($p)); ?>: <?php echo esc_html($c); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <h3 style="font-size:14px;font-weight:600;color:var(--tm-gray-700);margin:0 0 8px;"><?php esc_html_e('Column Mapping', 'ticket-management'); ?></h3>
            <div class="tm-table-wrap" style="box-shadow:none;border:1px solid var(--tm-gray-200);margin-bottom:20px;">
                <table class="tm-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('File Column', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Mapped To', 'ticket-management'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($preview['headers'] as $i => $header): ?>
                            <tr>
                                <td><?php echo esc_html($header); ?></td>
                                <td>
                                    <?php
                                    $mapped = array_search($i, $preview['column_map']);
                                    echo $mapped ? '<span class="tm-agent-badge" style="background:#eef2ff;color:#4f46e5;">' . esc_html(ucfirst(str_replace('_', ' ', $mapped))) . '</span>' : '<em style="color:var(--tm-gray-400)">' . __('Not mapped', 'ticket-management') . '</em>';
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <h3 style="font-size:14px;font-weight:600;color:var(--tm-gray-700);margin:0 0 8px;"><?php esc_html_e('Sample (First 5)', 'ticket-management'); ?></h3>
            <div class="tm-table-wrap" style="box-shadow:none;border:1px solid var(--tm-gray-200);margin-bottom:20px;">
                <table class="tm-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Title', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Priority', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Category', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Department', 'ticket-management'); ?></th>
                            <th><?php esc_html_e('Customer', 'ticket-management'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($preview['sample'] as $row): ?>
                            <tr>
                                <td><?php echo esc_html($row['title']); ?></td>
                                <td><span class="tm-priority tm-priority-<?php echo esc_attr($row['priority']); ?>"><?php echo esc_html($row['priority']); ?></span></td>
                                <td><?php echo esc_html($row['category_name'] ?: '-'); ?></td>
                                <td><?php echo esc_html($row['department_name'] ?: '-'); ?></td>
                                <td><?php echo esc_html($row['customer_email'] ?: '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="tm-card" style="margin-bottom:0;">
                <div class="tm-card-header">
                    <h3 style="margin:0;"><?php esc_html_e('Defaults (optional)', 'ticket-management'); ?></h3>
                </div>
                <div class="tm-card-body">
                    <form method="post" enctype="multipart/form-data" class="tm-form">
                        <?php wp_nonce_field('tm_import'); ?>
                        <input type="hidden" name="confirm" value="1">
                        <input type="hidden" name="import_file" value="<?php echo esc_attr($result['file']); ?>">
                        <input type="hidden" name="MAX_FILE_SIZE" value="10485760">

                        <table class="form-table">
                            <tr>
                                <th><label for="default_category"><?php esc_html_e('Default Category', 'ticket-management'); ?></label></th>
                                <td>
                                    <select name="default_category" id="default_category">
                                        <option value=""><?php esc_html_e('Use detected', 'ticket-management'); ?></option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo esc_attr($cat->term_id); ?>"><?php echo esc_html($cat->name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="default_department"><?php esc_html_e('Default Department', 'ticket-management'); ?></label></th>
                                <td>
                                    <select name="default_department" id="default_department">
                                        <option value=""><?php esc_html_e('Use detected', 'ticket-management'); ?></option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?php echo esc_attr($dept->id); ?>"><?php echo esc_html($dept->name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="default_status"><?php esc_html_e('Default Status', 'ticket-management'); ?></label></th>
                                <td>
                                    <select name="default_status" id="default_status">
                                        <option value=""><?php esc_html_e('Use workflow default', 'ticket-management'); ?></option>
                                        <?php foreach ($statuses as $key => $status): ?>
                                            <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($status['label']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                        </table>

                        <p class="submit">
                            <button type="submit" class="button button-primary"><?php esc_html_e('Confirm Import', 'ticket-management'); ?></button>
                            <a href="?page=tm-import" class="button"><?php esc_html_e('Cancel', 'ticket-management'); ?></a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    <?php elseif (!empty($result['imported'])): ?>
        <div class="notice notice-success">
            <p><?php printf(__('Import complete! %d imported, %d failed out of %d.', 'ticket-management'), $result['imported'], $result['failed'], $result['total']); ?></p>
            <?php if (!empty($result['errors'])): ?>
                <ul style="margin:8px 0 0;">
                    <?php foreach ($result['errors'] as $err): ?>
                        <li><?php echo esc_html($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        <a href="?page=tm-tickets" class="button button-primary"><?php esc_html_e('View Tickets', 'ticket-management'); ?></a>
    <?php endif; ?>

    <div class="tm-card">
        <div class="tm-card-header">
            <h2><?php esc_html_e('Upload File', 'ticket-management'); ?></h2>
        </div>
        <div class="tm-card-body">
            <form method="post" enctype="multipart/form-data" class="tm-form">
                <?php wp_nonce_field('tm_import'); ?>
                <input type="hidden" name="MAX_FILE_SIZE" value="10485760">

                <table class="form-table">
                    <tr>
                        <th><label for="import_file"><?php esc_html_e('Choose File', 'ticket-management'); ?></label></th>
                        <td>
                            <input type="file" name="import_file" id="import_file" accept=".csv,.xlsx,.xls" required>
                            <p class="description"><?php esc_html_e('Max 10MB. Supported: .csv, .xlsx, .xls', 'ticket-management'); ?></p>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary"><?php esc_html_e('Upload & Preview', 'ticket-management'); ?></button>
                </p>
            </form>
        </div>
    </div>
</div>
