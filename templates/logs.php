<?php
/**
 * Logs View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<!-- Modal JS Helper for Logs -->
<script>
function oneclickformsyncShowLogPayloadModal(id) {
    var modal = document.getElementById('oneclickformsync-log-modal-' + id);
    if (modal) {
        modal.style.display = 'flex';
    }
}
function oneclickformsyncHideLogPayloadModal(id) {
    var modal = document.getElementById('oneclickformsync-log-modal-' + id);
    if (modal) {
        modal.style.display = 'none';
    }
}
</script>

<!-- Alerts Handling -->
<?php if (isset($_GET['oneclickformsync_logs_cleared'])) : ?>
    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-medium flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <span><?php esc_html_e('All activity logs have been cleared successfully.', '1-click-form-sync'); ?></span>
        </div>
    </div>
<?php endif; ?>

<!-- Summary Stat Strip -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1"><?php esc_html_e('Total Logged Events', '1-click-form-sync'); ?></span>
            <span class="text-2xl font-extrabold text-slate-900"><?php echo esc_html($totalLogs); ?></span>
        </div>
        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1"><?php esc_html_e('Current Page', '1-click-form-sync'); ?></span>
            <span class="text-2xl font-extrabold text-indigo-600"><?php printf(esc_html__('%1$d / %2$d', '1-click-form-sync'), (int)$page, max(1, (int)$totalPages)); ?></span>
        </div>
        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1"><?php esc_html_e('Log Retention', '1-click-form-sync'); ?></span>
            <span class="text-sm font-bold text-slate-700"><?php esc_html_e('Unlimited (Auto-purged)', '1-click-form-sync'); ?></span>
        </div>
        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
        </div>
    </div>
</div>

<!-- Main Card Container -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <!-- Card Header with Clear Action Button -->
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900 margin-0"><?php esc_html_e('Activity Log', '1-click-form-sync'); ?></h3>
                <p class="text-xs text-slate-500 margin-0"><?php esc_html_e('Detailed audit trail of form submissions and Google Sheet sync operations', '1-click-form-sync'); ?></p>
            </div>
        </div>
        
        <?php 
            $clearLogsUrl = wp_nonce_url(
                add_query_arg('oneclickformsync_clear_logs', '1', admin_url('admin.php?page=1-click-form-sync-logs')),
                'oneclickformsync_clear_logs_action'
            );
        ?>
        <a href="<?php echo esc_url($clearLogsUrl); ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200/60 transition cursor-pointer" onclick="return confirm('<?php esc_attr_e('Are you sure you want to delete all activity logs permanently?', '1-click-form-sync'); ?>');">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path></svg>
            <?php esc_html_e('Clear All Logs', '1-click-form-sync'); ?>
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-100">
                    <th class="py-3 px-6"><?php esc_html_e('Timestamp', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Submission ID', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Form Details', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Target Sheet & Worksheet', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Status', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Details / Messages', '1-click-form-sync'); ?></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                <?php if (empty($logs)) : ?>
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700 mb-1"><?php esc_html_e('No entries in activity logs', '1-click-form-sync'); ?></p>
                            <p class="text-xs text-slate-400 max-w-sm mx-auto"><?php esc_html_e('Activity logs will be recorded automatically as form submissions are processed.', '1-click-form-sync'); ?></p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($logs as $log) : ?>
                        <?php 
                            $logKey = $log->getId() ?: $log->getSubmissionId(); 
                            $logPayload = $log->getPayload();
                        ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-6 whitespace-nowrap text-slate-500 font-medium">
                                <?php echo esc_html($log->getCreatedAt()); ?>
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <span class="font-mono text-[11px] text-slate-600 bg-slate-100 px-2 py-0.5 rounded border border-slate-200/60">
                                    <?php echo esc_html($log->getSubmissionId()); ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <div class="font-bold text-slate-900"><?php echo esc_html($log->getFormId()); ?></div>
                                <div class="text-[11px] text-slate-400 capitalize"><?php echo esc_html($log->getProviderId()); ?></div>
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <div class="font-mono text-slate-800 text-[11px]"><?php echo esc_html($log->getSpreadsheetIdMasked()); ?></div>
                                <div class="text-[11px] text-indigo-600 font-medium"><?php echo esc_html($log->getWorksheetName()); ?></div>
                            </td>
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <?php if ($log->getStatus() === 'success') : ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <?php esc_html_e('Success', '1-click-form-sync'); ?>
                                    </span>
                                <?php elseif ($log->getStatus() === 'queued') : ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        <?php esc_html_e('Queued', '1-click-form-sync'); ?>
                                    </span>
                                <?php else : ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        <?php esc_html_e('Failed', '1-click-form-sync'); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-6">
                                <?php if ($log->getErrorCode()) : ?>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-rose-100 text-rose-800 inline-block mb-1">
                                        <?php echo esc_html($log->getErrorCode()); ?>
                                    </span>
                                <?php endif; ?>
                                <span class="text-slate-600 block max-w-xs truncate" title="<?php echo esc_attr($log->getErrorMessage() ?: ''); ?>">
                                    <?php echo esc_html($log->getErrorMessage() ?: '—'); ?>
                                </span>
                                <?php if (!empty($logPayload)) : ?>
                                    <div class="mt-2">
                                        <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition cursor-pointer border-0" onclick="oneclickformsyncShowLogPayloadModal('<?php echo esc_js($logKey); ?>');">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                            <?php esc_html_e('View Payload', '1-click-form-sync'); ?>
                                        </button>
                                    </div>

                                    <!-- Modal Popup Overlay for Payload Details -->
                                    <div id="oneclickformsync-log-modal-<?php echo esc_attr($logKey); ?>" class="oneclickformsync-modal-overlay fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100000] flex items-center justify-center p-4" style="display: none;">
                                        <div class="bg-white rounded-2xl shadow-xl max-w-xl w-full border border-slate-200/90 overflow-hidden relative text-left flex flex-col max-h-[85vh]">
                                            <!-- Modal Header -->
                                            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/80">
                                                <div class="flex items-center gap-2.5">
                                                    <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                                    </div>
                                                    <div>
                                                        <h3 class="text-sm font-bold text-slate-900 margin-0"><?php esc_html_e('Log Payload Details', '1-click-form-sync'); ?></h3>
                                                        <p class="text-[11px] text-slate-400 margin-0">Submission ID: <?php echo esc_html($log->getSubmissionId()); ?></p>
                                                    </div>
                                                </div>
                                                <button type="button" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition flex items-center justify-center cursor-pointer border-0" onclick="oneclickformsyncHideLogPayloadModal('<?php echo esc_js($logKey); ?>')">
                                                    &times;
                                                </button>
                                            </div>

                                            <!-- Modal Body -->
                                            <div class="p-6 overflow-y-auto space-y-4 text-xs">
                                                <!-- Metadata Summary Grid -->
                                                <div class="grid grid-cols-2 gap-3">
                                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1"><?php esc_html_e('Timestamp', '1-click-form-sync'); ?></div>
                                                        <div class="text-xs font-semibold text-slate-800"><?php echo esc_html($log->getCreatedAt()); ?></div>
                                                    </div>
                                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1"><?php esc_html_e('Form & Provider', '1-click-form-sync'); ?></div>
                                                        <div class="text-xs font-semibold text-slate-800"><?php echo esc_html($log->getFormId()); ?> (<?php echo esc_html($log->getProviderId()); ?>)</div>
                                                    </div>
                                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1"><?php esc_html_e('Target Sheet', '1-click-form-sync'); ?></div>
                                                        <div class="font-mono text-xs font-semibold text-slate-800"><?php echo esc_html($log->getSpreadsheetIdMasked()); ?> (<?php echo esc_html($log->getWorksheetName()); ?>)</div>
                                                    </div>
                                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1"><?php esc_html_e('Sync Status', '1-click-form-sync'); ?></div>
                                                        <?php if ($log->getStatus() === 'success') : ?>
                                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600">
                                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> <?php esc_html_e('Success', '1-click-form-sync'); ?>
                                                            </span>
                                                        <?php else : ?>
                                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600">
                                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> <?php esc_html_e('Failed / Queued', '1-click-form-sync'); ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <!-- Raw JSON Payload Container -->
                                                <div>
                                                    <h4 class="text-xs font-bold text-slate-900 mb-2"><?php esc_html_e('Raw JSON Payload Data', '1-click-form-sync'); ?></h4>
                                                    <div class="p-4 bg-slate-900 text-slate-100 font-mono text-[11px] rounded-xl overflow-x-auto border border-slate-800 max-h-72">
                                                        <pre class="margin-0 whitespace-pre-wrap leading-relaxed"><?php echo esc_html(json_encode($logPayload, JSON_PRETTY_PRINT)); ?></pre>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal Footer -->
                                            <div class="px-6 py-3 border-t border-slate-100 bg-slate-50/50 text-right">
                                                <button type="button" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition cursor-pointer border-0" onclick="oneclickformsyncHideLogPayloadModal('<?php echo esc_js($logKey); ?>')">
                                                    <?php esc_html_e('Close', '1-click-form-sync'); ?>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <?php if ($totalPages > 1) : ?>
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-xs text-slate-500">
            <div>
                <?php
                /* translators: 1: current page number, 2: total pages, 3: total log entries */
                printf(esc_html__('Showing page %1$d of %2$d (%3$d total entries)', '1-click-form-sync'), (int)$page, (int)$totalPages, (int)$totalLogs);
                ?>
            </div>
            <div class="flex items-center gap-2">
                <?php if ($page > 1) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged', $page - 1)); ?>" class="px-3.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 transition shadow-sm">
                        &larr; <?php esc_html_e('Previous', '1-click-form-sync'); ?>
                    </a>
                <?php endif; ?>
                
                <?php if ($page < $totalPages) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged', $page + 1)); ?>" class="px-3.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 transition shadow-sm">
                        <?php esc_html_e('Next', '1-click-form-sync'); ?> &rarr;
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</div> <!-- .oneclickformsync-admin-wrap -->
