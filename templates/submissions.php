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

<h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Form Submissions', '1-click-form-sync'); ?></h3>

<div class="oneclickformsync-table-wrap">
    <table class="oneclickformsync-table" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border-color);">
                <th style="width: 40px; text-align: left; padding: 12px 8px;">
                    <input type="checkbox" onclick="var css = document.querySelectorAll('.oneclickformsync-row-checkbox'); for(var i=0; i<css.length; i++) css[i].checked = this.checked;">
                </th>
                <th style="text-align: left; padding: 12px 8px; font-weight: 600; color: #4a5568;"><?php esc_html_e('Main', '1-click-form-sync'); ?></th>
                <th style="text-align: left; padding: 12px 8px; font-weight: 600; color: #4a5568;"><?php esc_html_e('Actions Status', '1-click-form-sync'); ?></th>
                <th style="text-align: left; padding: 12px 8px; font-weight: 600; color: #4a5568;"><?php esc_html_e('Form', '1-click-form-sync'); ?></th>
                <th style="text-align: left; padding: 12px 8px; font-weight: 600; color: #4a5568;"><?php esc_html_e('Page', '1-click-form-sync'); ?></th>
                <th style="text-align: left; padding: 12px 8px; font-weight: 600; color: #4a5568;"><?php esc_html_e('ID', '1-click-form-sync'); ?></th>
                <th style="text-align: left; padding: 12px 8px; font-weight: 600; color: #4a5568;"><?php esc_html_e('Date', '1-click-form-sync'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($submissions)) : ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 24px;">
                        <?php esc_html_e('No form submissions recorded yet.', '1-click-form-sync'); ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($submissions as $sub) : ?>
                    <?php 
                        $payload = $sub->getPayload() ?: [];
                        $mainValue = SubmissionHelper::getMainFieldValue($payload);
                        $pageTitle = isset($payload['page_url']) ? SubmissionHelper::getPageTitleByUrl((string)$payload['page_url']) : '—';
                        $formName = !empty($payload['form_name']) ? $payload['form_name'] : $sub->getFormId();
                        $formId = !empty($payload['form_id']) ? $payload['form_id'] : '';
                        $formDisplay = $formName . ($formId ? ' (' . $formId . ')' : '');
                        
                        $timestamp = strtotime($sub->getCreatedAt());
                        $formattedDate = $timestamp ? date_i18n('F j, Y g:i a', $timestamp) : $sub->getCreatedAt();
                    ?>
                    <tr style="border-bottom: 1px solid var(--border-color); vertical-align: middle;">
                        <td style="padding: 12px 8px;">
                            <input type="checkbox" class="oneclickformsync-row-checkbox" value="<?php echo esc_attr($sub->getId()); ?>">
                        </td>
                        <td style="padding: 12px 8px; font-weight: 600; color: var(--text);">
                            <a href="#" style="color: var(--text); text-decoration: none;" onclick="oneclickformsyncShowSubmissionModal('<?php echo esc_js($sub->getId()); ?>'); return false;">
                                <?php echo esc_html($mainValue); ?>
                            </a>
                        </td>
                        <td style="padding: 12px 8px;">
                            <?php if ($sub->getStatus() === 'success') : ?>
                                <span class="dashicons dashicons-yes-alt" style="color: #4caf50; font-size: 20px; width: 20px; height: 20px; line-height: 1;" title="<?php esc_attr_e('Success', '1-click-form-sync'); ?>"></span>
                            <?php elseif ($sub->getStatus() === 'queued') : ?>
                                <span class="dashicons dashicons-clock" style="color: #ff9800; font-size: 20px; width: 20px; height: 20px; line-height: 1;" title="<?php esc_attr_e('Queued / Retrying', '1-click-form-sync'); ?>"></span>
                            <?php else : ?>
                                <span class="dashicons dashicons-dismiss" style="color: #f44336; font-size: 20px; width: 20px; height: 20px; line-height: 1;" title="<?php echo esc_attr__('Failed', '1-click-form-sync') . ': ' . esc_attr($sub->getErrorMessage()); ?>"></span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 12px 8px; font-weight: 600; color: var(--text);"><?php echo esc_html($formDisplay); ?></td>
                        <td style="padding: 12px 8px; font-weight: 600; color: var(--text);"><?php echo esc_html($pageTitle); ?></td>
                        <td style="padding: 12px 8px; font-weight: 600; color: var(--text);"><?php echo esc_html($sub->getId()); ?></td>
                        <td style="padding: 12px 8px; font-weight: 600; color: var(--text);"><?php echo esc_html($formattedDate); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Details Modal Overlays -->
<?php if (!empty($submissions)) : ?>
    <?php foreach ($submissions as $sub) : ?>
        <?php $payload = $sub->getPayload() ?: []; ?>
        <?php if (!empty($payload)) : ?>
            <div id="oneclickformsync-sub-modal-<?php echo esc_attr($sub->getId()); ?>" class="oneclickformsync-modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 100000; justify-content: center; align-items: center;">
                <div class="oneclickformsync-modal-content" style="background: #fff; padding: 24px; border-radius: 8px; max-width: 650px; width: 90%; max-height: 85vh; overflow-y: auto; position: relative; box-shadow: 0 4px 12px rgba(0,0,0,0.15); text-align: left;">
                    <button type="button" class="oneclickformsync-modal-close" style="position: absolute; top: 12px; right: 12px; border: none; background: none; font-size: 24px; cursor: pointer; color: var(--text-muted); line-height: 1;" onclick="oneclickformsyncHideSubmissionModal('<?php echo esc_js($sub->getId()); ?>')">&times;</button>
                    
                    <h3 style="margin-top: 0; margin-bottom: 15px; font-weight: 700; font-size: 18px; color: var(--text); border-bottom: 1px solid var(--border-color); padding-bottom: 10px;"><?php esc_html_e('Submission Details', '1-click-form-sync'); ?></h3>
                    
                    <div class="oneclickformsync-grid" style="grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: bold; text-transform: uppercase;"><?php esc_html_e('Submission ID', '1-click-form-sync'); ?></div>
                            <div style="font-size: 13px; font-weight: 600; font-family: monospace;"><?php echo esc_html($sub->getSubmissionId()); ?></div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: bold; text-transform: uppercase;"><?php esc_html_e('Timestamp', '1-click-form-sync'); ?></div>
                            <div style="font-size: 13px; font-weight: 600;"><?php echo esc_html($sub->getCreatedAt()); ?></div>
                        </div>
                    </div>

                    <h4 style="margin-bottom: 8px; font-weight: 600; font-size: 13px; color: var(--text);"><?php esc_html_e('Submitted Fields', '1-click-form-sync'); ?></h4>
                    <div class="oneclickformsync-table-wrap" style="margin-bottom: 20px; border: 1px solid var(--border-color); border-radius: 4px;">
                        <table class="oneclickformsync-table" style="font-size: 12px; margin-bottom: 0;">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e('Field Label', '1-click-form-sync'); ?></th>
                                    <th><?php esc_html_e('Field Key/ID', '1-click-form-sync'); ?></th>
                                    <th><?php esc_html_e('Value', '1-click-form-sync'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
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
                                    <tr>
                                        <td><strong><?php echo esc_html($field['label']); ?></strong></td>
                                        <td style="font-family: monospace; font-size: 11px;"><?php echo esc_html($field['id']); ?></td>
                                        <td>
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

                    <details class="oneclickformsync-payload-details" style="margin-top: 15px;">
                        <summary class="oneclickformsync-payload-summary" style="padding: 10px 14px;">
                            <span style="display: flex; align-items: center; gap: 8px;">
                                <span class="dashicons dashicons-arrow-right-alt2 oneclickformsync-payload-arrow" style="font-size: 16px; width: 16px; height: 16px;"></span>
                                <strong><?php esc_html_e('Raw Payload Data (JSON)', '1-click-form-sync'); ?></strong>
                            </span>
                            <span class="oneclickformsync-payload-hint" style="font-size: 11px; color: var(--text-muted); font-weight: normal;"><?php esc_html_e('Click to expand', '1-click-form-sync'); ?></span>
                        </summary>
                        <div class="oneclickformsync-payload-content" style="padding: 12px; border-top: 1px solid var(--border-color); font-size: 11px;">
                            <pre style="margin: 0; white-space: pre-wrap; font-family: monospace; line-height: 1.4; color: var(--text-main);"><?php 
                                echo esc_html(json_encode($payload, JSON_PRETTY_PRINT)); 
                            ?></pre>
                        </div>
                    </details>
                    
                    <div style="text-align: right; margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 15px;">
                        <button type="button" class="oneclickformsync-btn oneclickformsync-btn-secondary" onclick="oneclickformsyncHideSubmissionModal('<?php echo esc_js($sub->getId()); ?>')">
                            <?php esc_html_e('Close', '1-click-form-sync'); ?>
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

</div> <!-- .oneclickformsync-admin-wrap -->
