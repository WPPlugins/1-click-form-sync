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
    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-medium flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <span><?php esc_html_e('Queue item retried and successfully appended to Google Sheet.', '1-click-form-sync'); ?></span>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_deleted'])) : ?>
    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-medium flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <span><?php esc_html_e('Queue item deleted successfully.', '1-click-form-sync'); ?></span>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_error']) && $_GET['oneclickformsync_error'] === 'retry_failed') : ?>
    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 text-xs font-medium flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            </div>
            <div>
                <strong class="font-bold text-rose-900"><?php esc_html_e('Retry Failed!', '1-click-form-sync'); ?></strong>
                <span>
                    <?php 
                        $msg = isset($_GET['oneclickformsync_msg']) ? sanitize_text_field(urldecode($_GET['oneclickformsync_msg'])) : '';
                        printf(
                            '%s: "%s"',
                            esc_html__('The manual sync attempt failed with the following error', '1-click-form-sync'),
                            esc_html($msg)
                        );
                    ?>
                </span>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Card Container -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <!-- Card Header -->
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900 margin-0"><?php esc_html_e('Retry Queue', '1-click-form-sync'); ?></h3>
                <p class="text-xs text-slate-500 margin-0"><?php esc_html_e('Submissions waiting for background exponential retry', '1-click-form-sync'); ?></p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
            <?php printf(esc_html__('%d Pending', '1-click-form-sync'), count($queueItems)); ?>
        </span>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-100">
                    <th class="py-3 px-6"><?php esc_html_e('ID', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Spreadsheet & Worksheet', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Attempts', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Payload Data', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Last Error Message', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Next Scheduled Run', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6 text-right"><?php esc_html_e('Actions', '1-click-form-sync'); ?></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                <?php if (empty($queueItems)) : ?>
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700 mb-1"><?php esc_html_e('The retry queue is currently empty', '1-click-form-sync'); ?></p>
                            <p class="text-xs text-slate-400 max-w-sm mx-auto"><?php esc_html_e('All form submissions have been processed successfully.', '1-click-form-sync'); ?></p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($queueItems as $item) : ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 whitespace-nowrap font-bold text-slate-900">
                                #<?php echo esc_html($item->getId()); ?>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="font-mono text-[11px] text-slate-800"><?php echo esc_html($item->getSpreadsheetId()); ?></div>
                                <div class="text-[11px] text-indigo-600 font-medium"><?php esc_html_e('Sheet:', '1-click-form-sync'); ?> <?php echo esc_html($item->getWorksheetName()); ?></div>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60 font-mono">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <?php echo esc_html($item->getAttempts()); ?> / 5
                                </span>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <?php 
                                    $payloadData = $item->getPayload();
                                    $rowDisplay  = isset($payloadData['row']) ? $payloadData['row'] : $payloadData;
                                ?>
                                <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition cursor-pointer border-0" onclick="oneclickformsyncShowPayloadModal('<?php echo esc_js($item->getId()); ?>')">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    <?php esc_html_e('View Payload', '1-click-form-sync'); ?>
                                </button>

                                <!-- Details Modal Overlay -->
                                <div id="oneclickformsync-modal-<?php echo esc_attr($item->getId()); ?>" class="oneclickformsync-modal-overlay fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100000] flex items-center justify-center p-4" style="display: none;">
                                    <div class="bg-white rounded-2xl shadow-xl max-w-xl w-full border border-slate-200/90 overflow-hidden relative text-left flex flex-col max-h-[85vh]">
                                        <!-- Modal Header -->
                                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/80">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-sm font-bold text-slate-900 margin-0"><?php esc_html_e('Queue Item Details', '1-click-form-sync'); ?></h3>
                                                    <p class="text-[11px] text-slate-400 margin-0">Queue ID #<?php echo esc_html($item->getId()); ?></p>
                                                </div>
                                            </div>
                                            <button type="button" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition flex items-center justify-center cursor-pointer border-0" onclick="oneclickformsyncHidePayloadModal('<?php echo esc_js($item->getId()); ?>')">
                                                &times;
                                            </button>
                                        </div>
                                        
                                        <!-- Modal Body -->
                                        <div class="p-6 overflow-y-auto space-y-5 text-xs">
                                            <!-- Raw JSON Payload Disclosure -->
                                            <details class="oneclickformsync-payload-details border border-slate-200 rounded-xl overflow-hidden">
                                                <summary class="oneclickformsync-payload-summary px-4 py-3 bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer flex items-center justify-between">
                                                    <span class="flex items-center gap-2">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="oneclickformsync-payload-arrow text-slate-400"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                                        <span><?php esc_html_e('Raw Payload Data (JSON)', '1-click-form-sync'); ?></span>
                                                    </span>
                                                    <span class="oneclickformsync-payload-hint text-[11px] text-slate-400 font-normal"><?php esc_html_e('Click to expand', '1-click-form-sync'); ?></span>
                                                </summary>
                                                <div class="oneclickformsync-payload-content p-4 bg-slate-900 text-slate-100 font-mono text-[11px] overflow-x-auto border-t border-slate-200">
                                                    <pre class="margin-0 whitespace-pre-wrap leading-relaxed"><?php echo esc_html(json_encode($rowDisplay, JSON_PRETTY_PRINT)); ?></pre>
                                                </div>
                                            </details>
                                            
                                            <!-- Activity History Logs -->
                                            <div>
                                                <h4 class="text-xs font-bold text-slate-900 mb-2.5"><?php esc_html_e('Activity History Logs', '1-click-form-sync'); ?></h4>
                                                <?php 
                                                    $subId = isset($payloadData['submission_id']) ? $payloadData['submission_id'] : '';
                                                    $itemLogs = isset($relatedLogs[$subId]) ? $relatedLogs[$subId] : [];
                                                ?>
                                                <?php if (empty($itemLogs)) : ?>
                                                    <p class="text-xs text-slate-400 p-3 rounded-xl bg-slate-50 text-center border border-slate-100"><?php esc_html_e('No activity logs recorded for this submission.', '1-click-form-sync'); ?></p>
                                                <?php else : ?>
                                                    <div class="border border-slate-200/80 rounded-xl overflow-hidden max-h-48 overflow-y-auto">
                                                        <table class="w-full text-left border-collapse text-xs">
                                                            <thead>
                                                                <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-100">
                                                                    <th class="py-2.5 px-4"><?php esc_html_e('Timestamp', '1-click-form-sync'); ?></th>
                                                                    <th class="py-2.5 px-4"><?php esc_html_e('Status', '1-click-form-sync'); ?></th>
                                                                    <th class="py-2.5 px-4"><?php esc_html_e('Details', '1-click-form-sync'); ?></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                                                <?php foreach ($itemLogs as $log) : ?>
                                                                    <tr class="hover:bg-slate-50/50">
                                                                        <td class="py-2.5 px-4 whitespace-nowrap text-slate-500"><?php echo esc_html($log['created_at']); ?></td>
                                                                        <td class="py-2.5 px-4 whitespace-nowrap">
                                                                            <?php if ($log['status'] === 'success') : ?>
                                                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> <?php esc_html_e('Success', '1-click-form-sync'); ?></span>
                                                                            <?php elseif ($log['status'] === 'failed') : ?>
                                                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-rose-600"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> <?php esc_html_e('Failed', '1-click-form-sync'); ?></span>
                                                                            <?php else : ?>
                                                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-600"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> <?php esc_html_e('Queued', '1-click-form-sync'); ?></span>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td class="py-2.5 px-4 text-slate-600 max-w-xs truncate"><?php echo esc_html($log['error_message'] ?: ($log['error_code'] ?: '—')); ?></td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <!-- Modal Footer -->
                                        <div class="px-6 py-3 border-t border-slate-100 bg-slate-50/50 text-right">
                                            <button type="button" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition cursor-pointer border-0" onclick="oneclickformsyncHidePayloadModal('<?php echo esc_js($item->getId()); ?>')">
                                                <?php esc_html_e('Close', '1-click-form-sync'); ?>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-rose-600 max-w-xs truncate" title="<?php echo esc_attr($item->getErrorMessage() ?: ''); ?>">
                                <?php echo esc_html($item->getErrorMessage() ?: '—'); ?>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-slate-500">
                                <?php echo esc_html($item->getNextAttemptAt() ?: __('As soon as possible', '1-click-form-sync')); ?>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-right">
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
                                <div class="inline-flex items-center gap-2">
                                    <a href="<?php echo esc_url($retryUrl); ?>" class="p-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white transition inline-flex items-center justify-center border-0" title="<?php esc_attr_e('Retry Now', '1-click-form-sync'); ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                                    </a>
                                    <a href="<?php echo esc_url($deleteUrl); ?>" class="p-2 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200/60 transition inline-flex items-center justify-center" onclick="return confirm('<?php esc_attr_e('Are you sure you want to delete this queue item?', '1-click-form-sync'); ?>');" title="<?php esc_attr_e('Delete Queue Item', '1-click-form-sync'); ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div> <!-- .oneclickformsync-admin-wrap -->
