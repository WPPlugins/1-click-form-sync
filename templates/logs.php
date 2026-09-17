<?php
/**
 * Logs View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<?php if (isset($_GET['oneclickformsync_logs_cleared'])) : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-success">
        <p><?php esc_html_e('All activity logs have been cleared successfully.', '1-click-form-sync'); ?></p>
    </div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <h3 style="margin: 0; font-weight: 700;"><?php esc_html_e('Activity Log', '1-click-form-sync'); ?></h3>
    <?php 
        $clearLogsUrl = wp_nonce_url(
            add_query_arg('oneclickformsync_clear_logs', '1', admin_url('admin.php?page=1-click-form-sync-logs')),
            'oneclickformsync_clear_logs_action'
        );
    ?>
    <a href="<?php echo esc_url($clearLogsUrl); ?>" class="oneclickformsync-btn oneclickformsync-btn-danger" style="font-size: 13px;" onclick="return confirm('<?php esc_attr_e('Are you sure you want to delete all activity logs permanently?', '1-click-form-sync'); ?>');">
        <?php esc_html_e('Clear All Logs', '1-click-form-sync'); ?>
    </a>
</div>

<div class="oneclickformsync-table-wrap">
    <table class="oneclickformsync-table">
        <thead>
            <tr>
                <th><?php esc_html_e('Timestamp', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Submission ID', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Form details', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Spreadsheet & Worksheet', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Status', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Details / Messages', '1-click-form-sync'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($logs)) : ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 24px;">
                        <?php esc_html_e('No entries in activity logs.', '1-click-form-sync'); ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($logs as $log) : ?>
                    <tr>
                        <td><?php echo esc_html($log->getCreatedAt()); ?></td>
                        <td><span style="font-family: monospace; font-size: 11px;"><?php echo esc_html($log->getSubmissionId()); ?></span></td>
                        <td>
                            <strong><?php echo esc_html($log->getFormId()); ?></strong><br>
                            <span style="font-size: 11px; color: var(--text-muted);"><?php esc_html_e('Provider:', '1-click-form-sync'); ?> <?php echo esc_html($log->getProviderId()); ?></span>
                        </td>
                        <td>
                            <span style="font-family: monospace; font-size: 12px;"><?php echo esc_html($log->getSpreadsheetIdMasked()); ?></span><br>
                            <span style="font-size: 11px; color: var(--text-muted);"><?php esc_html_e('Worksheet:', '1-click-form-sync'); ?> <?php echo esc_html($log->getWorksheetName()); ?></span>
                        </td>
                        <td>
                            <?php if ($log->getStatus() === 'success') : ?>
                                <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Success', '1-click-form-sync'); ?></span>
                            <?php elseif ($log->getStatus() === 'queued') : ?>
                                <span class="oneclickformsync-badge oneclickformsync-badge-warning"><?php esc_html_e('Queued', '1-click-form-sync'); ?></span>
                            <?php else : ?>
                                <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Failed', '1-click-form-sync'); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($log->getErrorCode()) : ?>
                                <span class="oneclickformsync-badge oneclickformsync-badge-error" style="font-size: 9px; padding: 2px 6px; margin-bottom: 4px;"><?php echo esc_html($log->getErrorCode()); ?></span><br>
                            <?php endif; ?>
                            <span style="font-size: 11px; color: var(--text-muted); display: block; max-width: 250px; overflow-wrap: break-word;">
                                <?php echo esc_html($log->getErrorMessage() ?: ''); ?>
                            </span>
                            <?php 
                                $logPayload = $log->getPayload();
                                if (!empty($logPayload)) : 
                            ?>
                                <details class="oneclickformsync-payload-details" style="margin-top: 6px;">
                                    <summary class="oneclickformsync-payload-summary" style="padding: 4px 8px; font-size: 11px;">
                                        <span style="display: flex; align-items: center; gap: 4px;">
                                            <span class="dashicons dashicons-arrow-right-alt2 oneclickformsync-payload-arrow" style="font-size: 14px; width: 14px; height: 14px;"></span>
                                            <strong><?php esc_html_e('Raw Payload Data (JSON)', '1-click-form-sync'); ?></strong>
                                        </span>
                                        <span class="oneclickformsync-payload-hint" style="font-size: 10px; color: var(--text-muted); font-weight: normal;"><?php esc_html_e('Click to expand', '1-click-form-sync'); ?></span>
                                    </summary>
                                    <div class="oneclickformsync-payload-content" style="padding: 8px; font-size: 10px; max-height: 160px; overflow-y: auto;">
                                        <pre style="margin: 0; white-space: pre-wrap; font-family: monospace; line-height: 1.3; color: var(--text-main);"><?php 
                                            echo esc_html(json_encode($logPayload, JSON_PRETTY_PRINT)); 
                                        ?></pre>
                                    </div>
                                </details>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1) : ?>
    <div style="margin-top: 20px; display: flex; align-items: center; justify-content: space-between;">
            <?php
            /* translators: 1: current page number, 2: total pages, 3: total log entries */
            printf(esc_html__('Showing page %1$d of %2$d (%3$d total entries)', '1-click-form-sync'), (int)$page, (int)$totalPages, (int)$totalLogs);
            ?>
        <div style="display: flex; gap: 8px;">
            <?php if ($page > 1) : ?>
                <a href="<?php echo esc_url(add_query_arg('paged', $page - 1)); ?>" class="button button-secondary">
                    &larr; <?php esc_html_e('Previous', '1-click-form-sync'); ?>
                </a>
            <?php endif; ?>
            
            <?php if ($page < $totalPages) : ?>
                <a href="<?php echo esc_url(add_query_arg('paged', $page + 1)); ?>" class="button button-secondary">
                    <?php esc_html_e('Next', '1-click-form-sync'); ?> &rarr;
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

</div> <!-- .oneclickformsync-admin-wrap -->
