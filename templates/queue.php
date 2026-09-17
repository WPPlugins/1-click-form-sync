<?php
/**
 * Queue View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<!-- Alerts Handling -->
<?php if (isset($_GET['oneclickformsync_retried'])) : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-success">
        <p><?php esc_html_e('Queue item retried and successfully appended to Google Sheet.', '1-click-form-sync'); ?></p>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_deleted'])) : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-success">
        <p><?php esc_html_e('Queue item deleted successfully.', '1-click-form-sync'); ?></p>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_error']) && $_GET['oneclickformsync_error'] === 'retry_failed') : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-error">
        <p>
            <strong><?php esc_html_e('Retry Failed!', '1-click-form-sync'); ?></strong> 
            <?php 
                $msg = isset($_GET['oneclickformsync_msg']) ? sanitize_text_field(urldecode($_GET['oneclickformsync_msg'])) : '';
                printf(
                    '%s: "%s"',
                    esc_html__('The manual sync attempt failed with the following error', '1-click-form-sync'),
                    esc_html($msg)
                );
            ?>
        </p>
    </div>
<?php endif; ?>

<h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Retry Queue', '1-click-form-sync'); ?></h3>

<div class="oneclickformsync-table-wrap">
    <table class="oneclickformsync-table">
        <thead>
            <tr>
                <th><?php esc_html_e('ID', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Spreadsheet & Worksheet', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Attempts', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Payload Data', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Last Error Message', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Next Scheduled Run', '1-click-form-sync'); ?></th>
                <th><?php esc_html_e('Actions', '1-click-form-sync'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($queueItems)) : ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 24px;">
                        <?php esc_html_e('The retry queue is currently empty.', '1-click-form-sync'); ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($queueItems as $item) : ?>
                    <tr>
                        <td><strong>#<?php echo esc_html($item->getId()); ?></strong></td>
                        <td>
                            <span style="font-family: monospace; font-size: 11px;"><?php echo esc_html($item->getSpreadsheetId()); ?></span><br>
                            <span style="font-size: 11px; color: var(--text-muted);"><?php esc_html_e('Worksheet:', '1-click-form-sync'); ?> <?php echo esc_html($item->getWorksheetName()); ?></span>
                        </td>
                        <td>
                            <span class="oneclickformsync-badge oneclickformsync-badge-warning" style="font-family: monospace;">
                                <?php echo esc_html($item->getAttempts()); ?> / 5
                            </span>
                        </td>
                        <td>
                            <?php 
                                $payloadData = $item->getPayload();
                                $rowDisplay  = isset($payloadData['row']) ? $payloadData['row'] : $payloadData;
                            ?>
                             <button type="button" class="oneclickformsync-btn oneclickformsync-btn-secondary" style="font-size: 11px; padding: 4px 8px; width: 100%; box-sizing: border-box; text-align: center;" onclick="oneclickformsyncShowPayloadModal('<?php echo esc_js($item->getId()); ?>')">
                                <?php esc_html_e('View Details', '1-click-form-sync'); ?>
                            </button>

                            <!-- Modal Popup for Details -->
                            <div id="oneclickformsync-modal-<?php echo esc_attr($item->getId()); ?>" class="oneclickformsync-modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 100000; justify-content: center; align-items: center;">
                                <div class="oneclickformsync-modal-content" style="background: #fff; padding: 24px; border-radius: 8px; max-width: 600px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative; box-shadow: 0 4px 12px rgba(0,0,0,0.15); text-align: left;">
                                    <button type="button" class="oneclickformsync-modal-close" style="position: absolute; top: 12px; right: 12px; border: none; background: none; font-size: 24px; cursor: pointer; color: var(--text-muted); line-height: 1;" onclick="oneclickformsyncHidePayloadModal('<?php echo esc_js($item->getId()); ?>')">&times;</button>
                                    
                                    <h3 style="margin-top: 0; margin-bottom: 15px; font-weight: 700; font-size: 18px; color: var(--text); border-bottom: 1px solid var(--border-color); padding-bottom: 10px;"><?php esc_html_e('Queue Item Details', '1-click-form-sync'); ?></h3>
                                    
                                    <details class="oneclickformsync-payload-details" style="margin-bottom: 20px;">
                                        <summary class="oneclickformsync-payload-summary" style="padding: 10px 14px;">
                                            <span style="display: flex; align-items: center; gap: 8px;">
                                                <span class="dashicons dashicons-arrow-right-alt2 oneclickformsync-payload-arrow" style="font-size: 16px; width: 16px; height: 16px;"></span>
                                                <strong><?php esc_html_e('Raw Payload Data (JSON)', '1-click-form-sync'); ?></strong>
                                            </span>
                                            <span class="oneclickformsync-payload-hint" style="font-size: 11px; color: var(--text-muted); font-weight: normal;"><?php esc_html_e('Click to expand', '1-click-form-sync'); ?></span>
                                        </summary>
                                        <div class="oneclickformsync-payload-content" style="padding: 12px; border-top: 1px solid var(--border-color); font-size: 11px;">
                                            <pre style="margin: 0; white-space: pre-wrap; font-family: monospace; line-height: 1.4; color: var(--text-main);"><?php 
                                                echo esc_html(json_encode($rowDisplay, JSON_PRETTY_PRINT)); 
                                            ?></pre>
                                        </div>
                                    </details>
                                    
                                    <h4 style="margin-bottom: 8px; font-weight: 600; font-size: 13px; color: var(--text);"><?php esc_html_e('Activity History Logs', '1-click-form-sync'); ?></h4>
                                    <?php 
                                        $subId = isset($payloadData['submission_id']) ? $payloadData['submission_id'] : '';
                                        $itemLogs = isset($relatedLogs[$subId]) ? $relatedLogs[$subId] : [];
                                    ?>
                                    <?php if (empty($itemLogs)) : ?>
                                        <p style="color: var(--text-muted); font-size: 12px;"><?php esc_html_e('No activity logs found for this submission.', '1-click-form-sync'); ?></p>
                                    <?php else : ?>
                                        <div class="oneclickformsync-table-wrap" style="max-height: 200px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 4px;">
                                            <table class="oneclickformsync-table" style="font-size: 11px; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th><?php esc_html_e('Timestamp', '1-click-form-sync'); ?></th>
                                                        <th><?php esc_html_e('Status', '1-click-form-sync'); ?></th>
                                                        <th><?php esc_html_e('Details', '1-click-form-sync'); ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($itemLogs as $log) : ?>
                                                        <tr>
                                                            <td style="white-space: nowrap;"><?php echo esc_html($log['created_at']); ?></td>
                                                            <td>
                                                                <?php if ($log['status'] === 'success') : ?>
                                                                    <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Success', '1-click-form-sync'); ?></span>
                                                                <?php elseif ($log['status'] === 'failed') : ?>
                                                                    <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Failed', '1-click-form-sync'); ?></span>
                                                                <?php else : ?>
                                                                    <span class="oneclickformsync-badge oneclickformsync-badge-warning"><?php esc_html_e('Queued', '1-click-form-sync'); ?></span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td style="max-width: 250px; overflow-wrap: break-word;"><?php echo esc_html($log['error_message'] ?: ($log['error_code'] ?: '—')); ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div style="text-align: right; margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 15px;">
                                        <button type="button" class="oneclickformsync-btn oneclickformsync-btn-secondary" onclick="oneclickformsyncHidePayloadModal('<?php echo esc_js($item->getId()); ?>')">
                                            <?php esc_html_e('Close', '1-click-form-sync'); ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-size: 11px; color: var(--danger); max-width: 200px; display: block; overflow-wrap: break-word;">
                                <?php echo esc_html($item->getErrorMessage() ?: ''); ?>
                            </span>
                        </td>
                        <td>
                            <span style="font-size: 11px; color: var(--text-muted);">
                                <?php echo esc_html($item->getNextAttemptAt() ?: __('As soon as possible', '1-click-form-sync')); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                                $retryUrl = wp_nonce_url(
                                    add_query_arg('oneclickformsync_retry_item', $item->getId(), admin_url('admin.php?page=1-click-form-sync-queue')),
                                    'oneclickformsync_retry_item_action_' . $item->getId()
                                );
                                $deleteUrl = wp_nonce_url(
                                    add_query_arg('oneclickformsync_delete_item', $item->getId(), admin_url('admin.php?page=1-click-form-sync-queue')),
                                    'oneclickformsync_delete_item_action_' . $item->getId()
                                );
                            ?>
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <a href="<?php echo esc_url($retryUrl); ?>" class="oneclickformsync-btn oneclickformsync-btn-primary" style="padding: 4px 8px; font-size: 11px; text-align: center;">
                                    <?php esc_html_e('Retry Now', '1-click-form-sync'); ?>
                                </a>
                                <a href="<?php echo esc_url($deleteUrl); ?>" class="oneclickformsync-btn oneclickformsync-btn-secondary" style="padding: 4px 8px; font-size: 11px; text-align: center;" onclick="return confirm('<?php esc_attr_e('Are you sure you want to delete this queue item?', '1-click-form-sync'); ?>');">
                                    <?php esc_html_e('Delete', '1-click-form-sync'); ?>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>



</div> <!-- .oneclickformsync-admin-wrap -->
