<?php
/**
 * Setup Wizard View Template (Full Screen Onboarding).
 */
if (!defined('ABSPATH')) {
    exit;
}

$connections = isset($connections) ? $connections : [];
$clientId     = isset($clientId) ? $clientId : '';
$clientSecret = isset($clientSecret) ? $clientSecret : '';
$redirectUrl  = isset($redirectUrl) ? $redirectUrl : '';
$enabledFormProviders = isset($enabledFormProviders) && is_array($enabledFormProviders) ? $enabledFormProviders : ['elementor', 'wpforms', 'forminator'];
$elementorProActive = class_exists('ElementorPro\Plugin');
$wpformsActive      = class_exists('WPForms\WPForms') || class_exists('WPForms_Lite') || function_exists('wpforms');
$forminatorActive   = class_exists('Forminator') || class_exists('Forminator_API') || function_exists('forminator');
?>
<script src="<?php echo esc_url(plugins_url('assets/js/tailwind.js', dirname(__DIR__) . '/1-click-form-sync.php')); ?>"></script>

<style>
/* Full Screen Onboarding Wizard Layout Overrides */
html.wp-toolbar {
  padding-top: 0 !important;
}
#adminmenumain, #adminmenuwrap, #wpadminbar, #wpfooter {
  display: none !important;
}
#wpcontent, #wpbody-content {
  margin-left: 0 !important;
  padding: 0 !important;
}
#wpbody {
  padding-top: 0 !important;
}
body.admin-color-fresh, body {
  background-color: #f8fafc !important;
}
.oneclickformsync-fullscreen-bg {
  min-height: 100vh;
  background-color: #f8fafc;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 2.5rem 1rem;
}
.oneclickformsync-btn-dashboard {
  background-color: #4f46e5 !important;
  color: #ffffff !important;
  text-decoration: none !important;
}
.oneclickformsync-btn-dashboard:hover, .oneclickformsync-btn-dashboard:focus, .oneclickformsync-btn-dashboard:active {
  background-color: #4338ca !important;
  color: #ffffff !important;
  text-decoration: none !important;
}
.oneclickformsync-btn-connections {
  background-color: #ffffff !important;
  color: #334155 !important;
  border: 1px solid #cbd5e1 !important;
  text-decoration: none !important;
}
.oneclickformsync-btn-connections:hover, .oneclickformsync-btn-connections:focus, .oneclickformsync-btn-connections:active {
  background-color: #f8fafc !important;
  color: #0f172a !important;
  text-decoration: none !important;
}

/* Step Nodes & Circle Custom Styling (Prevents WP Admin & CDN Tailwind JS state loss) */
.oneclickformsync-step-node {
  position: relative !important;
  z-index: 10 !important;
}
.oneclickformsync-step-node .step-number {
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 2.25rem !important; /* 36px */
  height: 2.25rem !important; /* 36px */
  border-radius: 9999px !important;
  font-weight: 700 !important;
  font-size: 0.75rem !important;
  margin-left: auto !important;
  margin-right: auto !important;
  margin-bottom: 0.5rem !important;
  border-width: 2px !important;
  border-style: solid !important;
  transition: all 0.3s ease !important;
  position: relative !important;
  z-index: 10 !important;
}

/* Active Step Circle Style */
.oneclickformsync-step-node.active .step-number {
  background-color: #4f46e5 !important; /* indigo-600 */
  border-color: #4f46e5 !important;
  color: #ffffff !important;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1) !important;
}

/* Completed Step Circle Style - Solid Blue Fill */
.oneclickformsync-step-node.completed .step-number {
  background-color: #4f46e5 !important; /* indigo-600 */
  border-color: #4f46e5 !important;
  color: #ffffff !important;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1) !important;
}

/* Pending / Inactive Step Circle Style */
.oneclickformsync-step-node.pending .step-number,
.oneclickformsync-step-node:not(.active):not(.completed) .step-number {
  background-color: #ffffff !important;
  border-color: #cbd5e1 !important; /* slate-300 */
  color: #64748b !important; /* slate-500 */
  box-shadow: none !important;
}
</style>

<div class="oneclickformsync-fullscreen-bg">

    <!-- Top Logo Branding -->
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shadow-md">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
        </div>
        <div>
            <h1 class="text-base font-bold text-slate-900 margin-0 leading-none">1 Click Form Sync</h1>
            <span class="text-[11px] font-medium text-slate-400">Onboarding Setup Wizard</span>
        </div>
    </div>

    <!-- Wizard Main Card Container -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl p-6 sm:p-8 max-w-6xl w-full mx-auto relative overflow-hidden">
        
        <!-- Wizard Progress Steps -->
        <div class="oneclickformsync-wizard-progress relative flex items-center justify-between mb-8 pb-4 max-w-2xl mx-auto">
            <!-- Connecting Line Track (Spans exactly from Node 1 Center to Node 3 Center) -->
            <div class="absolute top-[18px] left-[16.66%] right-[16.66%] h-0.5 bg-slate-200 z-[1] -translate-y-1/2 overflow-hidden">
                <!-- Progress Line Active Fill -->
                <div id="oneclickformsync-progress-line" class="h-full bg-indigo-600 transition-all duration-300" style="width: 0%;"></div>
            </div>
            
            <!-- Step 1 Node -->
            <div class="oneclickformsync-step-node active relative z-[10] text-center w-1/3" id="oneclickformsync-node-1">
                <span class="step-number">1</span>
                <div class="text-xs font-bold text-slate-800"><?php esc_html_e('Connect Account', '1-click-form-sync'); ?></div>
            </div>
            
            <!-- Step 2 Node -->
            <div class="oneclickformsync-step-node pending relative z-[10] text-center w-1/3" id="oneclickformsync-node-2">
                <span class="step-number">2</span>
                <div class="text-xs font-bold text-slate-800"><?php esc_html_e('Configure Forms', '1-click-form-sync'); ?></div>
            </div>
            
            <!-- Step 3 Node -->
            <div class="oneclickformsync-step-node pending relative z-[10] text-center w-1/3" id="oneclickformsync-node-3">
                <span class="step-number">3</span>
                <div class="text-xs font-bold text-slate-800"><?php esc_html_e('Complete Setup', '1-click-form-sync'); ?></div>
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                <!-- One Click Primary Flow (50% col) -->
                <div class="bg-white rounded-2xl border border-indigo-100 shadow-sm p-6 relative overflow-hidden">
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

                        <button type="submit" name="oneclickformsync_add_connection" class="w-full fs-btn-primary py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold text-xs shadow-sm hover:from-indigo-700 hover:to-indigo-800 transition flex items-center justify-center gap-2 cursor-pointer border-0">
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

                    <div id="oneclickformsync-wizard-gcp-creds" class="hidden mt-4 pt-4 border-t border-slate-100 space-y-3">
                        <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-wizard')); ?>">
                            <?php wp_nonce_field('oneclickformsync_save_settings_action'); ?>
                            <input type="hidden" name="oneclickformsync_save_settings" value="1">
                            
                            <div>
                                <label for="client_id_wizard" class="block text-[11px] font-semibold text-slate-600 mb-1"><?php esc_html_e('Client ID', '1-click-form-sync'); ?></label>
                                <input type="text" name="google_client_id" id="client_id_wizard" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none" value="<?php echo esc_attr($clientId); ?>">
                            </div>
                            
                            <div>
                                <label for="client_secret_wizard" class="block text-[11px] font-semibold text-slate-600 mb-1"><?php esc_html_e('Client Secret', '1-click-form-sync'); ?></label>
                                <input type="password" name="google_client_secret" id="client_secret_wizard" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none" value="<?php echo esc_attr($clientSecret); ?>">
                            </div>
                            
                            <div class="pt-1">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1"><?php esc_html_e('Authorized Redirect URI', '1-click-form-sync'); ?></label>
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

        <!-- Step 2 Content: Configure Forms -->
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
                                    <input type="checkbox" name="enabled_providers[]" value="elementor" <?php checked($isElementorChecked); ?> onchange="if(window.oneclickformsyncToggleProvider){ window.oneclickformsyncToggleProvider(this, 'elementor'); } else { this.closest('.oneclickformsync-provider-card').classList.toggle('is-checked', this.checked); }">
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
                                    <input type="checkbox" name="enabled_providers[]" value="wpforms" <?php checked($isWpformsChecked); ?> onchange="if(window.oneclickformsyncToggleProvider){ window.oneclickformsyncToggleProvider(this, 'wpforms'); } else { this.closest('.oneclickformsync-provider-card').classList.toggle('is-checked', this.checked); }">
                                    <span class="oneclickformsync-slider"></span>
                                </div>
                            </label>
                        <?php endif; ?>

                        <?php if ($forminatorActive) : 
                            $isForminatorChecked = in_array('forminator', $enabledFormProviders, true);
                        ?>
                            <label class="oneclickformsync-provider-card <?php echo $isForminatorChecked ? 'is-checked' : ''; ?> p-4 rounded-xl border border-slate-200/80 flex items-center justify-between hover:bg-slate-50 cursor-pointer transition">
                                <span class="text-xs font-bold text-slate-900"><?php esc_html_e('Forminator', '1-click-form-sync'); ?></span>
                                <div class="oneclickformsync-switch">
                                    <input type="checkbox" name="enabled_providers[]" value="forminator" <?php checked($isForminatorChecked); ?> onchange="if(window.oneclickformsyncToggleProvider){ window.oneclickformsyncToggleProvider(this, 'forminator'); } else { this.closest('.oneclickformsync-provider-card').classList.toggle('is-checked', this.checked); }">
                                    <span class="oneclickformsync-slider"></span>
                                </div>
                            </label>
                        <?php endif; ?>

                        <?php if (!$elementorProActive && !$wpformsActive && !$forminatorActive) : ?>
                            <div class="p-4 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-slate-500 text-xs text-center">
                                <?php esc_html_e('No supported form builder plugins (such as Elementor Pro, WPForms, or Forminator) are currently installed or active on this site.', '1-click-form-sync'); ?>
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

        <!-- Step 3 Content: Completion Screen (Formidable Forms Style) -->
        <div class="oneclickformsync-wizard-step-content text-center py-6 space-y-6" id="oneclickformsync-step-content-3" style="display: none;">
            <div class="w-16 h-16 rounded-3xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto shadow-inner">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>

            <div>
                <h3 class="text-xl font-extrabold text-slate-900 margin-0 mb-2"><?php esc_html_e("You're All Set!", '1-click-form-sync'); ?></h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed margin-0">
                    <?php esc_html_e('Congratulations on completing the onboarding process! Your WordPress forms are ready to automatically sync entries to Google Sheets.', '1-click-form-sync'); ?>
                </p>
            </div>

            <div class="flex items-center justify-center gap-3 pt-2">
                <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync')); ?>" class="oneclickformsync-btn-dashboard px-6 py-3 rounded-xl font-bold text-xs shadow-md transition flex items-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    <?php esc_html_e('Go to Dashboard', '1-click-form-sync'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="oneclickformsync-btn-connections px-5 py-3 rounded-xl font-semibold text-xs shadow-sm transition flex items-center gap-2">
                    <?php esc_html_e('Manage Connections', '1-click-form-sync'); ?>
                </a>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="oneclickformsync-wizard-nav flex items-center justify-between mt-8 pt-6 border-t border-slate-100">
            <button type="button" class="px-5 py-2.5 rounded-xl font-semibold text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 transition cursor-pointer border-0" id="oneclickformsync-btn-wizard-prev" style="visibility: hidden;" onclick="oneclickformsyncMoveWizard(-1)">
                &larr; <?php esc_html_e('Previous', '1-click-form-sync'); ?>
            </button>
            <button type="button" class="px-5 py-2.5 rounded-xl font-semibold text-xs bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition cursor-pointer border-0" id="oneclickformsync-btn-wizard-next" onclick="oneclickformsyncMoveWizard(1)">
                <?php esc_html_e('Next Step', '1-click-form-sync'); ?> &rarr;
            </button>
        </div>

    </div>

</div>

<script>
var oneclickformsyncCurrentStep = 1;

function oneclickformsyncShowWizardStep(step) {
    if (step < 1) step = 1;
    if (step > 3) step = 3;
    oneclickformsyncCurrentStep = step;

    for (var i = 1; i <= 3; i++) {
        var content = document.getElementById('oneclickformsync-step-content-' + i);
        var node = document.getElementById('oneclickformsync-node-' + i);
        
        if (content) {
            content.style.display = (i === step) ? 'block' : 'none';
        }
        
        if (node) {
            var numberSpan = node.querySelector('.step-number');
            if (i < step) {
                node.className = 'oneclickformsync-step-node completed relative z-[10] text-center w-1/3';
                if (numberSpan) {
                    numberSpan.innerHTML = '&#10003;';
                }
            } else if (i === step) {
                node.className = 'oneclickformsync-step-node active relative z-[10] text-center w-1/3';
                if (numberSpan) {
                    numberSpan.innerHTML = i;
                }
            } else {
                node.className = 'oneclickformsync-step-node pending relative z-[10] text-center w-1/3';
                if (numberSpan) {
                    numberSpan.innerHTML = i;
                }
            }
        }
    }

    // Update Progress Line Fill Percentage
    var progressLine = document.getElementById('oneclickformsync-progress-line');
    if (progressLine) {
        if (step === 1) progressLine.style.width = '0%';
        if (step === 2) progressLine.style.width = '50%';
        if (step === 3) progressLine.style.width = '100%';
    }

    // Update Navigation Buttons Visibility & Text
    var prevBtn = document.getElementById('oneclickformsync-btn-wizard-prev');
    var nextBtn = document.getElementById('oneclickformsync-btn-wizard-next');

    if (prevBtn) {
        prevBtn.style.visibility = (step === 1) ? 'hidden' : 'visible';
    }

    if (nextBtn) {
        if (step === 3) {
            nextBtn.style.display = 'none';
        } else {
            nextBtn.style.display = 'inline-block';
            nextBtn.innerHTML = '<?php esc_html_e('Next Step', '1-click-form-sync'); ?> &rarr;';
        }
    }
}

function oneclickformsyncMoveWizard(delta) {
    oneclickformsyncShowWizardStep(oneclickformsyncCurrentStep + delta);
}

document.addEventListener('DOMContentLoaded', function() {
    oneclickformsyncShowWizardStep(1);
});
</script>
