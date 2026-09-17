<?php
/**
 * Dashboard View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<div class="oneclickformsync-grid">
    <div class="oneclickformsync-card">
        <h3><?php esc_html_e('Google Connections', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-stat-val"><?php echo count($connections); ?></div>
        <div class="oneclickformsync-stat-lbl"><?php esc_html_e('Linked Google Accounts', '1-click-form-sync'); ?></div>
    </div>
    
    <div class="oneclickformsync-card">
        <h3><?php esc_html_e('Successful Submissions', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-stat-val" style="color: var(--success);"><?php echo esc_html($totalSuccess); ?></div>
        <div class="oneclickformsync-stat-lbl"><?php esc_html_e('Successfully written to Google Sheets', '1-click-form-sync'); ?></div>
    </div>
    
    <div class="oneclickformsync-card">
        <h3><?php esc_html_e('Failed Submissions', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-stat-val" style="color: var(--danger);"><?php echo esc_html($totalFailed); ?></div>
        <div class="oneclickformsync-stat-lbl"><?php esc_html_e('Permanent terminal failures', '1-click-form-sync'); ?></div>
    </div>
    
    <div class="oneclickformsync-card">
        <h3><?php esc_html_e('Pending Retries', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-stat-val" style="color: var(--warning);"><?php echo esc_html($totalQueued); ?></div>
        <div class="oneclickformsync-stat-lbl"><?php esc_html_e('Submissions temporarily deferred', '1-click-form-sync'); ?></div>
    </div>
</div>

<div class="oneclickformsync-grid" style="grid-template-columns: 2fr 1fr;">
    <div>
        <h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Recent Activity Log', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-table-wrap">
            <table class="oneclickformsync-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Time', '1-click-form-sync'); ?></th>
                        <th><?php esc_html_e('Form', '1-click-form-sync'); ?></th>
                        <th><?php esc_html_e('Worksheet', '1-click-form-sync'); ?></th>
                        <th><?php esc_html_e('Status', '1-click-form-sync'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)) : ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted);">
                                <?php esc_html_e('No recent submissions logged.', '1-click-form-sync'); ?>
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($logs as $log) : ?>
                            <tr>
                                <td><?php echo esc_html($log->getCreatedAt()); ?></td>
                                <td>
                                    <strong><?php echo esc_html($log->getFormId()); ?></strong><br>
                                    <span style="font-size: 11px; color: var(--text-muted);"><?php echo esc_html($log->getProviderId()); ?></span>
                                </td>
                                <td>
                                    <span style="font-family: monospace; font-size: 12px;"><?php echo esc_html($log->getSpreadsheetIdMasked()); ?></span><br>
                                    <span style="font-size: 11px; color: var(--text-muted);"><?php echo esc_html($log->getWorksheetName()); ?></span>
                                </td>
                                <td>
                                    <?php if ($log->getStatus() === 'success') : ?>
                                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Success', '1-click-form-sync'); ?></span>
                                    <?php elseif ($log->getStatus() === 'queued') : ?>
                                        <span class="oneclickformsync-badge oneclickformsync-badge-warning"><?php esc_html_e('Retrying', '1-click-form-sync'); ?></span>
                                    <?php else : ?>
                                        <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Failed', '1-click-form-sync'); ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top: 10px;">
            <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-logs')); ?>" class="button button-secondary">
                <?php esc_html_e('View All Logs', '1-click-form-sync'); ?>
            </a>
        </p>
    </div>
    
    <div>
        <h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Form Integrations', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-card" style="padding: 18px;">
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label" style="font-weight: 600;"><?php esc_html_e('Elementor Pro Forms', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Active', '1-click-form-sync'); ?></span>
                </div>
            </div>
            
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label" style="color: var(--text-muted);"><?php esc_html_e('Gravity Forms', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <span class="oneclickformsync-badge oneclickformsync-badge-secondary" style="background-color: #e2e8f0; color: #4a5568; font-weight: 600;"><?php esc_html_e('Coming Soon', '1-click-form-sync'); ?></span>
                </div>
            </div>

            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label" style="<?php echo $wpformsActive ? '' : 'color: var(--text-muted);'; ?>"><?php esc_html_e('WPForms', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <?php if ($wpformsActive) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Active', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-secondary" style="background-color: #e2e8f0; color: #4a5568; font-weight: 600;"><?php esc_html_e('Coming Soon', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label" style="color: var(--text-muted);"><?php esc_html_e('Contact Form 7', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <span class="oneclickformsync-badge oneclickformsync-badge-secondary" style="background-color: #e2e8f0; color: #4a5568; font-weight: 600;"><?php esc_html_e('Coming Soon', '1-click-form-sync'); ?></span>
                </div>
            </div>

            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label" style="color: var(--text-muted);"><?php esc_html_e('Fluent Forms', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <span class="oneclickformsync-badge oneclickformsync-badge-secondary" style="background-color: #e2e8f0; color: #4a5568; font-weight: 600;"><?php esc_html_e('Coming Soon', '1-click-form-sync'); ?></span>
                </div>
            </div>

            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label" style="color: var(--text-muted);"><?php esc_html_e('Formidable Forms', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <span class="oneclickformsync-badge oneclickformsync-badge-secondary" style="background-color: #e2e8f0; color: #4a5568; font-weight: 600;"><?php esc_html_e('Coming Soon', '1-click-form-sync'); ?></span>
                </div>
            </div>
        </div>

        <h3 style="margin-top: 20px; margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Plugin Status', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-card" style="padding: 18px;">
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label"><?php esc_html_e('Elementor Core', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <?php if ($elementorActive) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Active', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Inactive', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label"><?php esc_html_e('Elementor Pro', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <?php if ($elementorProActive) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Active', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Inactive', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label"><?php esc_html_e('WPForms', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <?php if ($wpformsActive) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Active', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Inactive', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label"><?php esc_html_e('OAuth Credentials', '1-click-form-sync'); ?></span>
                </div>
                <div>
                    <?php if (get_option('oneclickformsync_google_client_id') && get_option('oneclickformsync_google_client_secret')) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Saved', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-warning"><?php esc_html_e('Missing', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</div> <!-- .oneclickformsync-admin-wrap -->
