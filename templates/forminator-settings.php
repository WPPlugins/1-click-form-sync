<?php
/**
 * Forminator Submenu Settings Template (Per-Form Settings & Forminator SUI Design System).
 */
if (!defined('ABSPATH')) {
    exit;
}

$connections     = isset($connections) && is_array($connections) ? $connections : [];
$forminatorForms = isset($forminatorForms) && is_array($forminatorForms) ? $forminatorForms : [];
?>

<style>
/* Forminator SUI Custom Design System Styling */
.sui-wrap-forminator {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
    color: #333333;
    max-width: 1200px;
    margin: 20px 20px 0 0;
}
.sui-wrap-forminator select,
.sui-wrap-forminator select.oneclickformsync-input,
.oneclickformsync-admin-wrap select {
    border: 1.5px solid #94a3b8 !important;
    border-radius: 6px !important;
    background-color: #ffffff !important;
    color: #0f172a !important;
    padding: 8px 12px !important;
    font-size: 13px !important;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
}
.sui-wrap-forminator select:focus,
.oneclickformsync-admin-wrap select:focus {
    border-color: #17a8e3 !important;
    box-shadow: 0 0 0 3px rgba(23, 168, 227, 0.2) !important;
    outline: none !important;
}
.oneclickformsync-switch {
    position: relative;
    display: inline-block;
    width: 46px;
    height: 24px;
    flex-shrink: 0;
    vertical-align: middle;
}
.oneclickformsync-switch input {
    opacity: 0;
    width: 0;
    height: 0;
    margin: 0 !important;
    position: absolute;
}
.oneclickformsync-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #94a3b8 !important;
    border: 1px solid #64748b !important;
    transition: .25s ease;
    border-radius: 24px;
    box-sizing: border-box;
}
.oneclickformsync-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 2px;
    bottom: 2px;
    background-color: #ffffff !important;
    transition: .25s ease;
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0,0,0,0.3) !important;
}
.oneclickformsync-switch input:checked + .oneclickformsync-slider {
    background-color: #17a8e3 !important;
    border-color: #0284c7 !important;
}
.oneclickformsync-switch input:checked + .oneclickformsync-slider:before {
    transform: translateX(20px);
}
.sui-box-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px;
    background: #ffffff;
    border: 1px solid #e6e6e6;
    border-radius: 8px;
    margin-bottom: 12px;
    cursor: pointer;
    user-select: none;
    transition: all 0.2s ease;
}
.sui-box-header:hover {
    border-color: #17a8e3;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
}
.sui-box-title {
    font-size: 15px;
    font-weight: 700;
    color: #333333;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.sui-box-body {
    padding: 24px;
    background: #ffffff;
    border: 1px solid #e6e6e6;
    border-top: none;
    border-radius: 0 0 8px 8px;
    margin-top: -12px;
    margin-bottom: 16px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.02);
}
.sui-button-forminator {
    background-color: #17a8e3 !important;
    color: #ffffff !important;
    border: none !important;
    padding: 10px 24px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    border-radius: 6px !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    text-decoration: none !important;
    transition: background-color 0.2s ease !important;
}
.sui-button-forminator:hover {
    background-color: #0085ba !important;
    color: #ffffff !important;
}
.forminator-badge-id {
    background: #e0f2fe;
    color: #0369a1;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 4px;
}
.forminator-mapping-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
.forminator-mapping-table th {
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: #555555;
    padding: 8px 10px;
    background: #f8fafc;
    border-bottom: 1px solid #e6e6e6;
}
.forminator-mapping-table td {
    padding: 8px 10px;
    border-bottom: 1px solid #f1f5f9;
}
</style>

<div class="oneclickformsync-admin-wrap sui-wrap-forminator">

    <!-- Top Header Banner (Forminator SUI Cyan Accent) -->
    <div style="background: #ffffff; border: 1px solid #e6e6e6; border-left: 4px solid #17a8e3; border-radius: 8px; padding: 20px 24px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 42px; height: 42px; border-radius: 10px; background: #17a8e3; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800;">
                F
            </div>
            <div>
                <h1 style="margin: 0; font-size: 18px; font-weight: 700; color: #333333; line-height: 1.3;">
                    <?php esc_html_e('Forminator Google Sheet Integration', '1-click-form-sync'); ?>
                </h1>
                <p style="margin: 3px 0 0 0; font-size: 13px; color: #666666;">
                    <?php esc_html_e('Configure unique Google Spreadsheet connections, worksheet tabs, and custom field mappings per Forminator form.', '1-click-form-sync'); ?>
                </p>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
            <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-guide&provider=forminator')); ?>" class="fs-btn-secondary" style="font-size: 12px; padding: 7px 14px; border-radius: 6px; text-decoration: none;">
                <?php esc_html_e('View Guide', '1-click-form-sync'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="fs-btn-secondary" style="font-size: 12px; padding: 7px 14px; border-radius: 6px; text-decoration: none;">
                <?php esc_html_e('Manage Connections', '1-click-form-sync'); ?>
            </a>
        </div>
    </div>

    <!-- Success Alert -->
    <?php if (isset($_GET['oneclickformsync_updated'])) : ?>
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 14px 18px; margin-bottom: 24px; color: #065f46; display: flex; align-items: center; justify-content: space-between; font-size: 13px; font-weight: 600;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="#10b981"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <?php esc_html_e('Forminator form configurations saved successfully.', '1-click-form-sync'); ?>
            </div>
            <button type="button" onclick="this.parentElement.remove();" style="background: none; border: none; cursor: pointer; color: #065f46; font-size: 18px;">&times;</button>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-forminator')); ?>">
        <?php wp_nonce_field('oneclickformsync_save_forminator_settings_action'); ?>

        <?php if (empty($forminatorForms)) : ?>
            <div style="padding: 32px; text-align: center; background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 8px; color: #64748b; font-size: 14px;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 10px; display: block;">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
                <?php esc_html_e('No Forminator forms found on this WordPress site. Create a form in Forminator to configure Google Sheets sync.', '1-click-form-sync'); ?>
            </div>
        <?php else : ?>
            <?php foreach ($forminatorForms as $index => $form) : 
                $fId        = $form['id'];
                $fTitle     = $form['title'];
                $fSettings  = $form['settings'];
                $fFields    = $form['fields'];
                
                $fEnabled    = isset($fSettings['enabled']) ? (bool)$fSettings['enabled'] : true;
                $fConnId     = $fSettings['connection_id'] ?? '';
                $fSheetId    = $fSettings['spreadsheet_id'] ?? '';
                $fTabName    = $fSettings['worksheet_name'] ?? 'Sheet1';
                $fMapMode    = $fSettings['mapping_mode'] ?? 'auto';
                $fCustomMap  = $fSettings['custom_mapping'] ?? [];
                $fUtmParams  = $fSettings['custom_utm_params'] ?? '';
            ?>
                <!-- Collapsible Form Card Header -->
                <div class="sui-box-header" onclick="document.getElementById('form-body-<?php echo $fId; ?>').classList.toggle('hidden'); document.getElementById('form-chevron-<?php echo $fId; ?>').classList.toggle('rotate-180');">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <svg id="form-chevron-<?php echo $fId; ?>" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#17a8e3" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.2s ease;"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        <strong style="font-size: 15px; color: #333333;"><?php echo esc_html($fTitle); ?></strong>
                        <span class="forminator-badge-id">ID: <?php echo esc_html($fId); ?></span>
                        <?php if (!empty($fSheetId)) : ?>
                            <span style="font-size: 11px; background: #ecfdf5; color: #047857; padding: 2px 8px; border-radius: 4px; font-weight: 700; border: 1px solid #a7f3d0;"><?php esc_html_e('Configured', '1-click-form-sync'); ?></span>
                        <?php endif; ?>
                    </div>

                    <div style="display: flex; align-items: center; gap: 14px;" onclick="event.stopPropagation();">
                        <a href="<?php echo esc_url(admin_url('admin.php?page=forminator-cform-wizard&id=' . $fId)); ?>" target="_blank" rel="noopener noreferrer" style="font-size: 11px; padding: 6px 10px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; color: #0284c7; background: #f0f9ff; border: 1px solid #bae6fd; transition: all 0.2s ease;" title="<?php esc_attr_e('Preview / Test Form', '1-click-form-sync'); ?>">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </a>

                        <label for="form_enabled_<?php echo $fId; ?>" style="font-size: 12px; font-weight: 600; color: #555; cursor: pointer;"><?php esc_html_e('Enable Sync:', '1-click-form-sync'); ?></label>
                        <label class="oneclickformsync-switch" for="form_enabled_<?php echo $fId; ?>" style="cursor: pointer;">
                            <input type="checkbox" name="forminator_form_settings[<?php echo $fId; ?>][enabled]" id="form_enabled_<?php echo $fId; ?>" value="1" <?php checked($fEnabled); ?>>
                            <span class="oneclickformsync-slider"></span>
                        </label>
                    </div>
                </div>

                <!-- Collapsible Form Body (Open first card by default) -->
                <div id="form-body-<?php echo $fId; ?>" class="sui-box-body <?php echo $index === 0 ? '' : 'hidden'; ?>">
                    
                    <!-- Shortcode & Quick Preview Info Bar -->
                    <div style="background: #f0f9ff; border: 1px solid #e0f2fe; border-radius: 6px; padding: 10px 14px; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; font-size: 12px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-weight: 700; color: #0369a1;"><?php esc_html_e('Form Shortcode:', '1-click-form-sync'); ?></span>
                            <code style="background: #ffffff; padding: 2px 8px; border-radius: 4px; border: 1px solid #cbd5e1; font-family: monospace; font-size: 12px; color: #0f172a;">[forminator_form id="<?php echo $fId; ?>"]</code>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <a href="<?php echo esc_url(admin_url('admin.php?page=forminator-cform-wizard&id=' . $fId)); ?>" target="_blank" rel="noopener noreferrer" style="color: #0284c7; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                <?php esc_html_e('Open Forminator Editor & Previewer', '1-click-form-sync'); ?> &rarr;
                            </a>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 20px;">
                        <!-- Connection Selector -->
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #333; margin-bottom: 6px;"><?php esc_html_e('Google Account Connection', '1-click-form-sync'); ?></label>
                            <select name="forminator_form_settings[<?php echo $fId; ?>][connection_id]" class="oneclickformsync-input" style="width: 100%;">
                                <?php if (empty($connections)) : ?>
                                    <option value=""><?php esc_html_e('-- No Google Connections Found --', '1-click-form-sync'); ?></option>
                                <?php else : ?>
                                    <?php foreach ($connections as $conn) : ?>
                                        <option value="<?php echo esc_attr($conn->getId()); ?>" <?php selected($fConnId, $conn->getId()); ?>>
                                            <?php echo esc_html($conn->getName()) . ' (' . esc_html($conn->getEmail()) . ')'; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Google Sheet URL / ID -->
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #333; margin-bottom: 6px;"><?php esc_html_e('Google Spreadsheet URL or ID', '1-click-form-sync'); ?></label>
                            <input type="text" name="forminator_form_settings[<?php echo $fId; ?>][spreadsheet_id]" value="<?php echo esc_attr($fSheetId); ?>" placeholder="e.g. https://docs.google.com/spreadsheets/d/1abcXYZ..." class="oneclickformsync-input" required>
                        </div>

                        <!-- Worksheet Tab Name -->
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #333; margin-bottom: 6px;"><?php esc_html_e('Worksheet Tab Name', '1-click-form-sync'); ?></label>
                            <input type="text" name="forminator_form_settings[<?php echo $fId; ?>][worksheet_name]" value="<?php echo esc_attr($fTabName); ?>" placeholder="Sheet1" class="oneclickformsync-input" required>
                        </div>
                    </div>

                    <?php 
                    $fCreateHeaders = isset($fSettings['create_headers']) ? (bool)$fSettings['create_headers'] : true;
                    $fIncDate       = isset($fSettings['include_submission_date']) ? (bool)$fSettings['include_submission_date'] : true;
                    $fIncPageUrl    = isset($fSettings['include_page_url']) ? (bool)$fSettings['include_page_url'] : true;
                    $fIncTime       = isset($fSettings['include_submission_time']) ? (bool)$fSettings['include_submission_time'] : false;
                    $fIncSubId      = isset($fSettings['include_submission_id']) ? (bool)$fSettings['include_submission_id'] : false;
                    ?>

                    <!-- Field Mapping Mode Selector -->
                    <div style="background: #f8fafc; border: 1px solid #e6e6e6; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
                        <label style="display: block; font-size: 13px; font-weight: 700; color: #333; margin-bottom: 8px;"><?php esc_html_e('Field Mapping Mode', '1-click-form-sync'); ?></label>
                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                <input type="radio" name="forminator_form_settings[<?php echo $fId; ?>][mapping_mode]" value="auto" <?php checked($fMapMode !== 'custom'); ?> onchange="document.getElementById('custom-map-wrap-<?php echo $fId; ?>').style.display = 'none'; document.getElementById('auto-meta-wrap-<?php echo $fId; ?>').style.display = 'block';">
                                <?php esc_html_e('Automatic Mapping (Recommended)', '1-click-form-sync'); ?>
                            </label>
                            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                <input type="radio" name="forminator_form_settings[<?php echo $fId; ?>][mapping_mode]" value="custom" <?php checked($fMapMode === 'custom'); ?> onchange="document.getElementById('custom-map-wrap-<?php echo $fId; ?>').style.display = 'block'; document.getElementById('auto-meta-wrap-<?php echo $fId; ?>').style.display = 'none';">
                                <?php esc_html_e('Custom Field Mapping', '1-click-form-sync'); ?>
                            </label>
                        </div>

                        <!-- Automatic Options Checkboxes (Visible under Automatic Mapping) -->
                        <div id="auto-meta-wrap-<?php echo $fId; ?>" style="display: <?php echo $fMapMode !== 'custom' ? 'block' : 'none'; ?>; margin-top: 14px; border-top: 1px dashed #cbd5e1; padding-top: 12px;">
                            <span style="display: block; font-size: 12px; font-weight: 700; color: #333; margin-bottom: 8px;"><?php esc_html_e('Column Headers & System Metadata Options:', '1-click-form-sync'); ?></span>
                            <div style="display: flex; flex-wrap: wrap; gap: 18px;">
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #0284c7; cursor: pointer; font-weight: 600; background: #e0f2fe; padding: 4px 10px; border-radius: 6px; border: 1px solid #bae6fd;">
                                    <input type="checkbox" name="forminator_form_settings[<?php echo $fId; ?>][create_headers]" value="1" <?php checked($fCreateHeaders); ?>>
                                    <?php esc_html_e('Auto-Create Sheet Headers in Row 1', '1-click-form-sync'); ?>
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #334155; cursor: pointer; font-weight: 500;">
                                    <input type="checkbox" name="forminator_form_settings[<?php echo $fId; ?>][include_submission_date]" value="1" <?php checked($fIncDate); ?>>
                                    <strong><?php esc_html_e('Capture Date', '1-click-form-sync'); ?></strong> (Column: Date)
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #334155; cursor: pointer; font-weight: 500;">
                                    <input type="checkbox" name="forminator_form_settings[<?php echo $fId; ?>][include_page_url]" value="1" <?php checked($fIncPageUrl); ?>>
                                    <strong><?php esc_html_e('Capture Page URL', '1-click-form-sync'); ?></strong> (Column: Page URL)
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #334155; cursor: pointer; font-weight: 500;">
                                    <input type="checkbox" name="forminator_form_settings[<?php echo $fId; ?>][include_submission_time]" value="1" <?php checked($fIncTime); ?>>
                                    <strong><?php esc_html_e('Capture Submission Time', '1-click-form-sync'); ?></strong> (Column: Submission Time)
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #334155; cursor: pointer; font-weight: 500;">
                                    <input type="checkbox" name="forminator_form_settings[<?php echo $fId; ?>][include_submission_id]" value="1" <?php checked($fIncSubId); ?>>
                                    <strong><?php esc_html_e('Capture Submission ID', '1-click-form-sync'); ?></strong> (Column: Submission ID)
                                </label>
                            </div>
                        </div>

                        <!-- Custom Field Mapping Table -->
                        <div id="custom-map-wrap-<?php echo $fId; ?>" style="display: <?php echo $fMapMode === 'custom' ? 'block' : 'none'; ?>; margin-top: 16px; border-top: 1px solid #e6e6e6; padding-top: 14px;">
                            <p style="font-size: 12px; color: #666; margin-bottom: 10px;">
                                <?php esc_html_e('Map custom Google Sheet column headers to specific Forminator form field IDs:', '1-click-form-sync'); ?>
                            </p>

                            <table class="forminator-mapping-table" id="mapping-table-<?php echo $fId; ?>">
                                <thead>
                                    <tr>
                                        <th style="width: 45%;"><?php esc_html_e('Google Sheet Column Header', '1-click-form-sync'); ?></th>
                                        <th style="width: 45%;"><?php esc_html_e('Forminator Field ID', '1-click-form-sync'); ?></th>
                                        <th style="width: 10%; text-align: center;"><?php esc_html_e('Action', '1-click-form-sync'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $mapRows = !empty($fCustomMap) ? $fCustomMap : [['header' => '', 'field_id' => '']];
                                    foreach ($mapRows as $rIndex => $row) : 
                                    ?>
                                        <tr>
                                            <td>
                                                <input type="text" name="forminator_form_settings[<?php echo $fId; ?>][custom_mapping][<?php echo $rIndex; ?>][header]" value="<?php echo esc_attr($row['header'] ?? ''); ?>" placeholder="e.g. Full Name" class="oneclickformsync-input" style="font-size: 12px; padding: 6px 10px;">
                                            </td>
                                            <td>
                                                <select name="forminator_form_settings[<?php echo $fId; ?>][custom_mapping][<?php echo $rIndex; ?>][field_id]" class="oneclickformsync-input" style="font-size: 12px; padding: 6px 10px; width: 100%;">
                                                    <option value=""><?php esc_html_e('-- Select Form Field --', '1-click-form-sync'); ?></option>
                                                    <?php foreach ($fFields as $field) : ?>
                                                        <option value="<?php echo esc_attr($field['id']); ?>" <?php selected($row['field_id'] ?? '', $field['id']); ?>>
                                                            <?php echo esc_html($field['label']) . ' ({' . esc_html($field['id']) . '})'; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                    <!-- Special Metadata Tags -->
                                                    <optgroup label="<?php esc_attr_e('Submission Metadata & System Tags', '1-click-form-sync'); ?>">
                                                        <option value="submission_date" <?php selected($row['field_id'] ?? '', 'submission_date'); ?>><?php esc_html_e('Date / Submission Date ({submission_date})', '1-click-form-sync'); ?></option>
                                                        <option value="page_url" <?php selected($row['field_id'] ?? '', 'page_url'); ?>><?php esc_html_e('Page URL ({page_url})', '1-click-form-sync'); ?></option>
                                                        <option value="submission_time" <?php selected($row['field_id'] ?? '', 'submission_time'); ?>><?php esc_html_e('Submission Time ({submission_time})', '1-click-form-sync'); ?></option>
                                                        <option value="submission_id" <?php selected($row['field_id'] ?? '', 'submission_id'); ?>><?php esc_html_e('Submission ID ({submission_id})', '1-click-form-sync'); ?></option>
                                                        <option value="user_ip" <?php selected($row['field_id'] ?? '', 'user_ip'); ?>><?php esc_html_e('User IP Address ({user_ip})', '1-click-form-sync'); ?></option>
                                                    </optgroup>
                                                </select>
                                            </td>
                                            <td style="text-align: center;">
                                                <button type="button" onclick="this.closest('tr').remove();" style="background: none; border: none; color: #ef4444; font-size: 16px; cursor: pointer;">&times;</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <button type="button" onclick="addForminatorMappingRow('<?php echo $fId; ?>')" class="fs-btn-secondary" style="font-size: 11px; padding: 5px 12px; margin-top: 10px; border-radius: 6px;">
                                + <?php esc_html_e('Add Field Mapping Row', '1-click-form-sync'); ?>
                            </button>
                        </div>
                    </div>

                    <!-- Custom UTM Parameters Tracking -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #333; margin-bottom: 4px;"><?php esc_html_e('Custom UTM / URL Tracking Parameters', '1-click-form-sync'); ?></label>
                        <input type="text" name="forminator_form_settings[<?php echo $fId; ?>][custom_utm_params]" value="<?php echo esc_attr($fUtmParams); ?>" placeholder="e.g. utm_source, utm_medium, utm_campaign, gclid" class="oneclickformsync-input" style="font-size: 12px;">
                        <div class="oneclickformsync-field-hint" style="font-size: 11px; color: #666; margin-top: 4px;"><?php esc_html_e('Comma-separated list of URL query parameters to extract and map to spreadsheet columns.', '1-click-form-sync'); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div style="margin-top: 24px; display: flex; justify-content: flex-end;">
                <button type="submit" name="oneclickformsync_save_forminator_settings" class="sui-button-forminator">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><line x1="7 3 7 8 15 8"></polyline></svg>
                    <?php esc_html_e('Save Forminator Form Settings', '1-click-form-sync'); ?>
                </button>
            </div>
        <?php endif; ?>
    </form>

</div>

<script>
function addForminatorMappingRow(formId) {
    const tableBody = document.querySelector('#mapping-table-' + formId + ' tbody');
    if (!tableBody) return;
    const rowIndex = tableBody.children.length;
    const firstRowSelect = tableBody.querySelector('select');
    const optionsHtml = firstRowSelect ? firstRowSelect.innerHTML : '<option value="">-- Select Form Field --</option>';
    
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <input type="text" name="forminator_form_settings[\${formId}][custom_mapping][\${rowIndex}][header]" placeholder="e.g. Full Name" class="oneclickformsync-input" style="font-size: 12px; padding: 6px 10px;">
        </td>
        <td>
            <select name="forminator_form_settings[\${formId}][custom_mapping][\${rowIndex}][field_id]" class="oneclickformsync-input" style="font-size: 12px; padding: 6px 10px; width: 100%;">
                \${optionsHtml}
            </select>
        </td>
        <td style="text-align: center;">
            <button type="button" onclick="this.closest('tr').remove();" style="background: none; border: none; color: #ef4444; font-size: 16px; cursor: pointer;">&times;</button>
        </td>
    `;
    tableBody.appendChild(tr);
}
</script>
