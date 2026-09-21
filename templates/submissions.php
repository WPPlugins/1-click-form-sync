<?php
/**
 * Submissions View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Admin\SubmissionHelper;

include __DIR__ . '/header.php';
?>

<!-- Card Container -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <!-- Card Header -->
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900 margin-0"><?php esc_html_e('Form Submissions', '1-click-form-sync'); ?></h3>
                <p class="text-xs text-slate-500 margin-0"><?php esc_html_e('Captured form entry payloads and real-time sync states', '1-click-form-sync'); ?></p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" onclick="window.location.reload();" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition cursor-pointer border-0" title="<?php esc_attr_e('Live Refresh Submissions', '1-click-form-sync'); ?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
            </button>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
                <?php printf(esc_html__('%d Recorded', '1-click-form-sync'), count($submissions)); ?>
            </span>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-100">
                    <th class="py-3 px-4 w-10 text-center">
                        <input type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" onclick="var css = document.querySelectorAll('.oneclickformsync-row-checkbox'); for(var i=0; i<css.length; i++) css[i].checked = this.checked;">
                    </th>
                    <th class="py-3 px-6"><?php esc_html_e('Main Field / Entry', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Status', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Form Provider', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Page Source', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Submission ID', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6"><?php esc_html_e('Date Captured', '1-click-form-sync'); ?></th>
                    <th class="py-3 px-6 text-right"><?php esc_html_e('Actions', '1-click-form-sync'); ?></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                <?php if (empty($submissions)) : ?>
                    <tr>
                        <td colspan="8" class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700 mb-1"><?php esc_html_e('No form submissions recorded yet.', '1-click-form-sync'); ?></p>
                            <p class="text-xs text-slate-400 max-w-sm mx-auto"><?php esc_html_e('Submissions from your active form builders will appear here automatically.', '1-click-form-sync'); ?></p>
                        </td>
                    </tr>
                <?php else : 
                    $hasQueuedOnScreen = false;
                ?>
                    <?php foreach ($submissions as $sub) : ?>
                        <?php 
                            if ($sub->getStatus() === 'queued') {
                                $hasQueuedOnScreen = true;
                            }
                            $payload = $sub->getPayload() ?: [];
                            $mainValue = SubmissionHelper::getMainFieldValue($payload);
                            $pageTitle = isset($payload['page_url']) ? SubmissionHelper::getPageTitleByUrl((string)$payload['page_url']) : '—';
                            $formName = !empty($payload['form_name']) ? $payload['form_name'] : $sub->getFormId();
                            $formId = !empty($payload['form_id']) ? $payload['form_id'] : '';
                            $formDisplay = $formName . ($formId ? ' (' . $formId . ')' : '');
                            
                            $timestamp = strtotime($sub->getCreatedAt());
                            $formattedDate = $timestamp ? date_i18n('M j, Y g:i a', $timestamp) : $sub->getCreatedAt();
                        ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-4 text-center">
                                <input type="checkbox" class="oneclickformsync-row-checkbox rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" value="<?php echo esc_attr($sub->getId()); ?>">
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <a href="#" class="font-bold text-slate-900 hover:text-indigo-600 transition" onclick="oneclickformsyncShowSubmissionModal('<?php echo esc_js($sub->getId()); ?>'); return false;">
                                    <?php echo esc_html($mainValue); ?>
                                </a>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <?php if ($sub->getStatus() === 'success') : ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <?php esc_html_e('Success', '1-click-form-sync'); ?>
                                    </span>
                                <?php elseif ($sub->getStatus() === 'queued') : ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        <?php esc_html_e('Queued', '1-click-form-sync'); ?>
                                    </span>
                                <?php else : ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/60" title="<?php echo esc_attr($sub->getErrorMessage()); ?>">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        <?php esc_html_e('Failed', '1-click-form-sync'); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap font-medium text-slate-800">
                                <?php echo esc_html($formDisplay); ?>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-slate-500">
                                <?php echo esc_html($pageTitle); ?>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap font-mono text-[11px] text-slate-500">
                                <?php echo esc_html($sub->getId()); ?>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-slate-500">
                                <?php echo esc_html($formattedDate); ?>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition cursor-pointer border-0 inline-flex items-center justify-center" onclick="oneclickformsyncShowSubmissionModal('<?php echo esc_js($sub->getId()); ?>');" title="<?php esc_attr_e('View Payload', '1-click-form-sync'); ?>">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($hasQueuedOnScreen)) : ?>
<script>
// Auto-refresh the submissions table in real-time when queued items are pending
setTimeout(function() {
    window.location.reload();
}, 3500);
</script>
<?php endif; ?>

<!-- Submission Payload Details Modal Overlays -->
<?php if (!empty($submissions)) : ?>
    <?php foreach ($submissions as $sub) : ?>
        <?php $payload = $sub->getPayload() ?: []; ?>
        <?php if (!empty($payload)) : ?>
            <div id="oneclickformsync-sub-modal-<?php echo esc_attr($sub->getId()); ?>" class="oneclickformsync-modal-overlay fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100000] flex items-center justify-center p-4" style="display: none;">
                <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full border border-slate-200/90 overflow-hidden relative text-left flex flex-col max-h-[85vh]">
                    <!-- Modal Header -->
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/80">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 margin-0"><?php esc_html_e('Submission Details', '1-click-form-sync'); ?></h3>
                                <p class="text-[11px] text-slate-400 margin-0">ID: <?php echo esc_html($sub->getSubmissionId() ?: $sub->getId()); ?></p>
                            </div>
                        </div>
                        <button type="button" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition flex items-center justify-center cursor-pointer border-0" onclick="oneclickformsyncHideSubmissionModal('<?php echo esc_js($sub->getId()); ?>')">
                            &times;
                        </button>
                    </div>
                    
                    <!-- Modal Body -->
                    <div class="p-6 overflow-y-auto space-y-5 text-xs">
                        <!-- Key Metadata Cards -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1"><?php esc_html_e('Submission ID', '1-click-form-sync'); ?></div>
                                <div class="font-mono text-xs font-semibold text-slate-800 truncate"><?php echo esc_html($sub->getSubmissionId() ?: $sub->getId()); ?></div>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1"><?php esc_html_e('Timestamp', '1-click-form-sync'); ?></div>
                                <div class="text-xs font-semibold text-slate-800"><?php echo esc_html($sub->getCreatedAt()); ?></div>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1"><?php esc_html_e('Form', '1-click-form-sync'); ?></div>
                                <div class="text-xs font-semibold text-slate-800 truncate"><?php echo esc_html($sub->getFormId()); ?></div>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1"><?php esc_html_e('Status', '1-click-form-sync'); ?></div>
                                <?php if ($sub->getStatus() === 'success') : ?>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> <?php esc_html_e('Synced', '1-click-form-sync'); ?>
                                    </span>
                                <?php else : ?>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> <?php esc_html_e('Failed', '1-click-form-sync'); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Failure Error Details Banner -->
                        <?php if ($sub->getStatus() === 'failed' || !empty($sub->getErrorMessage())) : ?>
                            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 space-y-1">
                                <div class="flex items-center gap-2 font-bold text-xs text-rose-900">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-rose-600"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                    <span><?php esc_html_e('Sync Failure Reason:', '1-click-form-sync'); ?> <?php echo esc_html($sub->getErrorCode() ? '(' . $sub->getErrorCode() . ')' : ''); ?></span>
                                </div>
                                <div class="text-xs font-mono font-semibold text-rose-700 bg-white/70 p-2 rounded border border-rose-200/60 mt-1">
                                    <?php echo esc_html($sub->getErrorMessage() ?: __('Unknown Google API error occurred.', '1-click-form-sync')); ?>
                                </div>
                                <?php if (str_contains(strtolower((string)$sub->getErrorMessage()), 'permission') || str_contains(strtolower((string)$sub->getErrorCode()), '403')) : ?>
                                    <p class="text-[11px] text-rose-600 margin-0 pt-1">
                                        💡 <strong>Fix:</strong> The connected Google Account does not have Edit access to this Google Sheet. Please open your Google Spreadsheet, click <strong>Share</strong>, and give Editor access to your connected Google email, or select the correct Google Account in Forminator Google Sheet settings.
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Submitted Form Fields -->
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 mb-2.5"><?php esc_html_e('Submitted Form Fields', '1-click-form-sync'); ?></h4>
                            <div class="border border-slate-200/80 rounded-xl overflow-hidden">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-100">
                                            <th class="py-2.5 px-4"><?php esc_html_e('Field Label', '1-click-form-sync'); ?></th>
                                            <th class="py-2.5 px-4"><?php esc_html_e('Field ID / Key', '1-click-form-sync'); ?></th>
                                            <th class="py-2.5 px-4"><?php esc_html_e('Value', '1-click-form-sync'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-slate-700">
                                        <?php 
                                            $fields = isset($payload['fields']) ? $payload['fields'] : [];
                                            if (empty($fields) && isset($payload['row']) && is_array($payload['row'])) {
                                                foreach ($payload['row'] as $key => $val) {
                                                    $fields[] = [
                                                        'label' => $key,
                                                        'id'    => sanitize_title($key),
                                                        'value' => $val,
                                                    ];
                                                }
                                            }
                                            foreach ($fields as $field) : 
                                        ?>
                                            <tr class="hover:bg-slate-50/50">
                                                <td class="py-2.5 px-4 font-bold text-slate-900"><?php echo esc_html($field['label']); ?></td>
                                                <td class="py-2.5 px-4 font-mono text-[11px] text-slate-400"><?php echo esc_html($field['id']); ?></td>
                                                <td class="py-2.5 px-4 text-slate-800 font-medium">
                                                    <?php 
                                                        if (is_array($field['value'])) {
                                                            echo esc_html(implode(', ', $field['value']));
                                                        } else {
                                                            echo esc_html($field['value']);
                                                        }
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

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
                                <pre class="margin-0 whitespace-pre-wrap leading-relaxed"><?php echo esc_html(json_encode($payload, JSON_PRETTY_PRINT)); ?></pre>
                            </div>
                        </details>
                    </div>

                    <!-- Modal Footer -->
                    <div class="px-6 py-3 border-t border-slate-100 bg-slate-50/50 text-right">
                        <button type="button" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition cursor-pointer border-0" onclick="oneclickformsyncHideSubmissionModal('<?php echo esc_js($sub->getId()); ?>')">
                            <?php esc_html_e('Close', '1-click-form-sync'); ?>
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

</div> <!-- .oneclickformsync-admin-wrap -->
