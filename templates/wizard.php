<?php
/**
 * Setup Wizard View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';

$connections = isset($connections) ? $connections : [];
$clientId     = isset($clientId) ? $clientId : '';
$clientSecret = isset($clientSecret) ? $clientSecret : '';
$redirectUrl  = isset($redirectUrl) ? $redirectUrl : '';
$enabledFormProviders = isset($enabledFormProviders) && is_array($enabledFormProviders) ? $enabledFormProviders : ['elementor', 'wpforms'];
$elementorProActive = class_exists('ElementorPro\Plugin');
$wpformsActive      = class_exists('WPForms\WPForms') || class_exists('WPForms_Lite') || function_exists('wpforms');
?>

<!-- Alerts Handling -->
<?php if (isset($_GET['oneclickformsync_updated'])) : ?>
    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-medium flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <span><strong><?php esc_html_e('Settings Saved!', '1-click-form-sync'); ?></strong> <?php esc_html_e('Custom Google credentials updated successfully.', '1-click-form-sync'); ?></span>
        </div>
    </div>
<?php endif; ?>

<!-- Wizard Main Container -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 max-w-4xl mx-auto">
    
    <!-- Wizard Progress Bar -->
    <div class="oneclickformsync-wizard-progress relative flex items-center justify-between mb-8 pb-4">
        <!-- Connecting Line Background -->
        <div class="absolute top-4 left-[15%] right-[15%] h-0.5 bg-slate-200 z-[1]"></div>
        <!-- Progress Line Active Fill -->
        <div id="oneclickformsync-progress-line" class="absolute top-4 left-[15%] h-0.5 bg-indigo-600 z-[1] transition-all duration-300" style="width: 0%;"></div>
        
        <!-- Step 1 Node -->
        <div class="oneclickformsync-step-node active relative z-[2] text-center w-1/3" id="oneclickformsync-node-1">
            <span class="step-number w-9 h-9 rounded-full bg-indigo-600 text-white font-bold text-xs flex items-center justify-center mx-auto mb-2 border-2 border-indigo-600 shadow-sm transition-all duration-300">1</span>
            <div class="text-xs font-bold text-slate-800"><?php esc_html_e('Connect Account', '1-click-form-sync'); ?></div>
        </div>
        
        <!-- Step 2 Node -->
        <div class="oneclickformsync-step-node relative z-[2] text-center w-1/3" id="oneclickformsync-node-2">
            <span class="step-number w-9 h-9 rounded-full bg-white text-slate-500 font-bold text-xs flex items-center justify-center mx-auto mb-2 border-2 border-slate-300 transition-all duration-300">2</span>
            <div class="text-xs font-bold text-slate-800"><?php esc_html_e('Configure Form', '1-click-form-sync'); ?></div>
        </div>
        
        <!-- Step 3 Node -->
        <div class="oneclickformsync-step-node relative z-[2] text-center w-1/3" id="oneclickformsync-node-3">
            <span class="step-number w-9 h-9 rounded-full bg-white text-slate-500 font-bold text-xs flex items-center justify-center mx-auto mb-2 border-2 border-slate-300 transition-all duration-300">3</span>
            <div class="text-xs font-bold text-slate-800"><?php esc_html_e('Verify Sync', '1-click-form-sync'); ?></div>
        </div>
    </div>

    <!-- Step 1 Content: Connect Account -->
    <div class="oneclickformsync-wizard-step-content space-y-6" id="oneclickformsync-step-content-1">
        <div>
            <h3 class="text-lg font-bold text-slate-900 margin-0 mb-1"><?php esc_html_e('Step 1: Connect your Google Sheets Account', '1-click-form-sync'); ?></h3>
            <p class="text-xs text-slate-500 leading-relaxed margin-0">
                <?php esc_html_e('Link a Google Account to start sending form entries to your spreadsheets. We recommend One-Click Connection for a 10-second setup.', '1-click-form-sync'); ?>
            </p>
        </div>

        <?php if (!empty($connections)) : ?>
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs flex items-start gap-3">
                <div class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
                <div>
                    <h4 class="font-bold text-emerald-900 text-xs margin-0 mb-0.5"><?php esc_html_e('Google Account Linked Successfully!', '1-click-form-sync'); ?></h4>
                    <p class="margin-0 leading-relaxed">
                        <?php 
                            $firstConn = $connections[0];
                            echo esc_html__('Connected to', '1-click-form-sync') . ' <strong>' . esc_html($firstConn->getName()) . '</strong> (' . esc_html($firstConn->getEmail()) . '). ' . esc_html__('You can now proceed to Step 2.', '1-click-form-sync');
                        ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            <!-- One Click Primary Flow (2 cols) -->
            <div class="md:col-span-2 bg-white rounded-2xl border border-indigo-100 shadow-sm p-6 relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-indigo-500 via-indigo-600 to-indigo-700"></div>
                
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900 margin-0"><?php esc_html_e('One-Click Connect', '1-click-form-sync'); ?></h4>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-100 text-indigo-700 uppercase tracking-wider">
                        <?php esc_html_e('Recommended', '1-click-form-sync'); ?>
                    </span>
                </div>

                <p class="text-xs text-slate-500 mb-4 leading-relaxed">
                    <?php esc_html_e('Authorizes access instantly. Safe, secure, and doesn\'t require setting up developer credentials.', '1-click-form-sync'); ?>
                </p>

                <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="space-y-4">
                    <?php wp_nonce_field('oneclickformsync_add_connection_action'); ?>
                    <input type="hidden" name="oneclickformsync_connect_proxy" value="1">
                    
                    <div>
                        <label for="connection_name_wizard" class="block text-xs font-semibold text-slate-700 mb-1.5"><?php esc_html_e('Name this connection', '1-click-form-sync'); ?></label>
                        <input type="text" name="connection_name" id="connection_name_wizard" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none transition" placeholder="<?php esc_attr_e('e.g. Work Gmail Account', '1-click-form-sync'); ?>" required>
                    </div>
                    
                    <div class="flex items-start gap-2.5 pt-1">
                        <input type="checkbox" id="oneclickformsync_wizard_consent" required class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <label for="oneclickformsync_wizard_consent" class="text-[11px] text-slate-500 leading-snug cursor-pointer select-none">
                            <?php esc_html_e('I consent to connecting to Google Sheets API and the Fecto Digital authorization redirect proxy server for authentication and synchronization.', '1-click-form-sync'); ?>
                        </label>
                    </div>

                    <button type="submit" name="oneclickformsync_add_connection" class="w-full fs-btn-primary py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold text-xs shadow-sm hover:from-indigo-700 hover:to-indigo-800 transition flex items-center justify-center gap-2 cursor-pointer">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                        <?php esc_html_e('Connect Google Account', '1-click-form-sync'); ?>
                    </button>
                </form>
            </div>

            <!-- Custom GCP Credentials Accordion Panel (1 col) -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <button type="button" class="w-full flex items-center justify-between text-left focus:outline-none cursor-pointer bg-transparent border-0 p-0 shadow-none" onclick="document.getElementById('oneclickformsync-wizard-gcp-creds').classList.toggle('hidden'); document.getElementById('wizard-gcp-chevron').classList.toggle('rotate-180');">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-slate-800"><?php esc_html_e('Advanced: Custom GCP App', '1-click-form-sync'); ?></span>
                    </div>
                    <svg id="wizard-gcp-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400 transition-transform duration-200"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>

                <div id="oneclickformsync-wizard-gcp-creds" class="hidden mt-4 pt-4 border-t border-slate-100">
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="space-y-3">
                        <?php wp_nonce_field('oneclickformsync_save_settings_action'); ?>
                        <input type="hidden" name="oneclickformsync_save_settings" value="1">
                        
                        <div>
                            <label for="client_id_wizard" class="block text-xs font-semibold text-slate-700 mb-1"><?php esc_html_e('Client ID', '1-click-form-sync'); ?></label>
                            <input type="text" name="client_id" id="client_id_wizard" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none" value="<?php echo esc_attr($clientId); ?>" placeholder="Enter Client ID" required>
                        </div>
                        
                        <div>
                            <label for="client_secret_wizard" class="block text-xs font-semibold text-slate-700 mb-1"><?php esc_html_e('Client Secret', '1-click-form-sync'); ?></label>
                            <input type="text" name="client_secret" id="client_secret_wizard" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none" value="<?php echo esc_attr($clientSecret); ?>" placeholder="Enter Client Secret" required>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1"><?php esc_html_e('Authorized Redirect URI', '1-click-form-sync'); ?></label>
                            <input type="text" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-slate-50 text-slate-600 font-mono cursor-pointer" value="<?php echo esc_attr($redirectUrl); ?>" readonly onclick="this.select(); document.execCommand('copy'); alert('Copied to clipboard!');">
                        </div>
                        
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs shadow-sm transition flex items-center justify-center gap-2 cursor-pointer border-0 mt-2">
                            <?php esc_html_e('Save Credentials', '1-click-form-sync'); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 2 Content: Configure Form -->
    <div class="oneclickformsync-wizard-step-content space-y-6" id="oneclickformsync-step-content-2" style="display: none;">
        <div>
            <h3 class="text-lg font-bold text-slate-900 margin-0 mb-1"><?php esc_html_e('Step 2: Configure Form Integrations & Settings', '1-click-form-sync'); ?></h3>
            <p class="text-xs text-slate-500 leading-relaxed margin-0">
                <?php esc_html_e('Choose which form plugins are allowed to sync submissions to Google Sheets:', '1-click-form-sync'); ?>
            </p>
        </div>

        <!-- Allowed Form Providers Panel -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-wizard')); ?>">
                <?php wp_nonce_field('oneclickformsync_save_settings_action'); ?>
                <input type="hidden" name="oneclickformsync_save_settings" value="1">
                <input type="hidden" name="enabled_providers_submitted" value="1">

                <h4 class="text-sm font-bold text-slate-900 mb-4"><?php esc_html_e('Allowed Form Builders', '1-click-form-sync'); ?></h4>
                <div class="space-y-3 mb-6">
                    <?php if ($elementorProActive) : 
                        $isElementorChecked = in_array('elementor', $enabledFormProviders, true);
                    ?>
                        <label class="oneclickformsync-provider-card <?php echo $isElementorChecked ? 'is-checked' : ''; ?> p-4 rounded-xl border border-slate-200/80 flex items-center justify-between hover:bg-slate-50 cursor-pointer transition">
                            <span class="text-xs font-bold text-slate-900"><?php esc_html_e('Elementor Pro Forms', '1-click-form-sync'); ?></span>
                            <div class="oneclickformsync-switch">
                                <input type="checkbox" name="enabled_providers[]" value="elementor" <?php checked($isElementorChecked); ?> onchange="this.closest('.oneclickformsync-provider-card').classList.toggle('is-checked', this.checked);">
                                <span class="oneclickformsync-slider"></span>
                            </div>
                        </label>
                    <?php endif; ?>

                    <?php if ($wpformsActive) : 
                        $isWpformsChecked = in_array('wpforms', $enabledFormProviders, true);
                    ?>
                        <label class="oneclickformsync-provider-card <?php echo $isWpformsChecked ? 'is-checked' : ''; ?> p-4 rounded-xl border border-slate-200/80 flex items-center justify-between hover:bg-slate-50 cursor-pointer transition">
                            <span class="text-xs font-bold text-slate-900"><?php esc_html_e('WPForms', '1-click-form-sync'); ?></span>
                            <div class="oneclickformsync-switch">
                                <input type="checkbox" name="enabled_providers[]" value="wpforms" <?php checked($isWpformsChecked); ?> onchange="this.closest('.oneclickformsync-provider-card').classList.toggle('is-checked', this.checked);">
                                <span class="oneclickformsync-slider"></span>
                            </div>
                        </label>
                    <?php endif; ?>

                    <?php if (!$elementorProActive && !$wpformsActive) : ?>
                        <div class="p-4 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-slate-500 text-xs text-center">
                            <?php esc_html_e('No supported form builder plugins (such as Elementor Pro or WPForms) are currently installed or active on this site.', '1-click-form-sync'); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs shadow-sm transition flex items-center justify-center gap-2 cursor-pointer border-0">
                    <?php esc_html_e('Save Integration Preferences', '1-click-form-sync'); ?>
                </button>
            </form>
        </div>

        <div class="bg-slate-50/80 p-6 rounded-2xl border border-slate-200/80 text-xs">
            <h5 class="font-bold text-slate-900 mb-3 text-xs"><?php esc_html_e('How to connect Elementor Forms:', '1-click-form-sync'); ?></h5>
            <ol class="list-decimal pl-5 space-y-2 text-slate-600 leading-relaxed">
                <li><?php esc_html_e('Open your page in the Elementor Editor.', '1-click-form-sync'); ?></li>
                <li><?php esc_html_e('Click on your Form widget to edit settings.', '1-click-form-sync'); ?></li>
                <li><?php esc_html_e('Under the Form settings panel, expand the "Actions After Submit" section.', '1-click-form-sync'); ?></li>
                <li><?php esc_html_e('Add "Google Sheets" to the actions list.', '1-click-form-sync'); ?></li>
                <li><?php esc_html_e('Expand the new "Google Sheets" settings section that appears below.', '1-click-form-sync'); ?></li>
                <li><?php esc_html_e('Select your Google Connection from the dropdown, paste your Google Sheet URL, and enter your Worksheet tab name (e.g. Sheet1).', '1-click-form-sync'); ?></li>
                <li><?php esc_html_e('Update/Save the page.', '1-click-form-sync'); ?></li>
            </ol>
        </div>
    </div>

    <!-- Step 3 Content: Verify Sync -->
    <div class="oneclickformsync-wizard-step-content space-y-6" id="oneclickformsync-step-content-3" style="display: none;">
        <div>
            <h3 class="text-lg font-bold text-slate-900 margin-0 mb-1"><?php esc_html_e('Step 3: Test and Verify Integration', '1-click-form-sync'); ?></h3>
            <p class="text-xs text-slate-500 leading-relaxed margin-0">
                <?php esc_html_e('Your form is ready! Submit a test entry to confirm that the connection works perfectly.', '1-click-form-sync'); ?>
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
            <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                <h5 class="font-bold text-slate-900 mb-1.5 text-xs"><?php esc_html_e('1. Test Form Submission', '1-click-form-sync'); ?></h5>
                <p class="text-slate-500 leading-relaxed margin-0">
                    <?php esc_html_e('Go to your site front-end page containing the form, fill out the form fields, and click Submit.', '1-click-form-sync'); ?>
                </p>
            </div>
            
            <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                <h5 class="font-bold text-slate-900 mb-1.5 text-xs"><?php esc_html_e('2. Check Activity Log', '1-click-form-sync'); ?></h5>
                <p class="text-slate-500 leading-relaxed margin-0">
                    <?php 
                        echo esc_html__('Check the', '1-click-form-sync') . ' <a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-logs')) . '" target="_blank" class="font-bold text-indigo-600 hover:text-indigo-800 underline">' . esc_html__('Activity Log', '1-click-form-sync') . '</a> ' . esc_html__('tab to view background sync runs, retry statuses, and confirmation records.', '1-click-form-sync');
                    ?>
                </p>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200/80 text-indigo-900 text-xs flex items-start gap-3">
            <div class="w-7 h-7 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            </div>
            <p class="margin-0 leading-relaxed">
                <strong><?php esc_html_e('Pro Tip:', '1-click-form-sync'); ?></strong> <?php esc_html_e('Submissions run in the background to keep page loads fast. The first sync attempt takes place 20 seconds after submission.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="oneclickformsync-wizard-nav flex items-center justify-between mt-8 pt-6 border-t border-slate-100">
        <button type="button" class="fs-btn-secondary px-5 py-2.5 rounded-xl font-semibold text-xs cursor-pointer border-0" id="oneclickformsync-btn-wizard-prev" style="visibility: hidden;" onclick="oneclickformsyncMoveWizard(-1)">
            &larr; <?php esc_html_e('Previous', '1-click-form-sync'); ?>
        </button>
        <button type="button" class="fs-btn-primary px-5 py-2.5 rounded-xl font-semibold text-xs cursor-pointer border-0" id="oneclickformsync-btn-wizard-next" onclick="oneclickformsyncMoveWizard(1)">
            <?php esc_html_e('Next Step', '1-click-form-sync'); ?> &rarr;
        </button>
    </div>

</div>

</div> <!-- .oneclickformsync-admin-wrap -->
