<?php
/**
 * Settings View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<!-- Success Alert -->
<?php if (isset($_GET['oneclickformsync_updated'])) : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-success" style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 24px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="10" cy="10" r="10" fill="#10B981" fill-opacity="0.2"/>
                <path d="M6 10L9 13L14 7" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span style="font-weight: 600; font-size: 14px;"><?php esc_html_e('Settings saved successfully.', '1-click-form-sync'); ?></span>
        </div>
        <button type="button" onclick="this.parentElement.remove();" style="background: none; border: none; cursor: pointer; color: #065f46; font-size: 18px; line-height: 1;">&times;</button>
    </div>
<?php endif; ?>

<div class="oneclickformsync-grid" style="grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
    <!-- Main Settings Form Column -->
    <div>
        <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-settings')); ?>" class="oneclickformsync-card-form">
            <?php wp_nonce_field('oneclickformsync_save_settings_action'); ?>
            <input type="hidden" name="enabled_providers_submitted" value="1">

            <!-- Card 1: Allowed Form Integrations -->
            <div class="oneclickformsync-card" style="margin-bottom: 24px;">
                <h3 class="oneclickformsync-settings-section-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" y1="21" x2="4" y2="14"></line>
                        <line x1="4" y1="10" x2="4" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12" y2="3"></line>
                        <line x1="20" y1="21" x2="20" y2="16"></line>
                        <line x1="20" y1="12" x2="20" y2="3"></line>
                        <line x1="1" y1="14" x2="7" y2="14"></line>
                        <line x1="9" y1="8" x2="15" y2="8"></line>
                        <line x1="17" y1="16" x2="23" y2="16"></line>
                    </svg>
                    <?php esc_html_e('Allowed Form Integrations', '1-click-form-sync'); ?>
                </h3>
                
                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 18px;">
                    <?php esc_html_e('Select which active form builders are permitted to sync entry data to Google Sheets:', '1-click-form-sync'); ?>
                </p>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php if ($elementorProActive) : 
                        $isElementorChecked = in_array('elementor', $enabledFormProviders, true);
                    ?>
                        <label class="oneclickformsync-provider-card <?php echo $isElementorChecked ? 'is-checked' : ''; ?>">
                            <span class="oneclickformsync-provider-title"><?php esc_html_e('Elementor Pro Forms', '1-click-form-sync'); ?></span>
                            <div class="oneclickformsync-provider-actions" style="display: flex; align-items: center; gap: 12px;">
                                <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-guide&provider=elementor')); ?>" onclick="event.stopPropagation();" class="fs-btn-secondary" style="padding: 5px 12px; font-size: 11px; text-decoration: none; border-radius: 8px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;" title="<?php esc_attr_e('View setup guide for Elementor Pro Forms', '1-click-form-sync'); ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                    <?php esc_html_e('Guide', '1-click-form-sync'); ?>
                                </a>
                                <div class="oneclickformsync-switch">
                                    <input type="checkbox" name="enabled_providers[]" value="elementor" <?php checked($isElementorChecked); ?> onchange="if(window.oneclickformsyncToggleProvider){ window.oneclickformsyncToggleProvider(this, 'elementor'); } else { this.closest('.oneclickformsync-provider-card').classList.toggle('is-checked', this.checked); }">
                                    <span class="oneclickformsync-slider"></span>
                                </div>
                            </div>
                        </label>
                    <?php endif; ?>

                    <?php if ($wpformsActive) : 
                        $isWpformsChecked = in_array('wpforms', $enabledFormProviders, true);
                    ?>
                        <label class="oneclickformsync-provider-card <?php echo $isWpformsChecked ? 'is-checked' : ''; ?>">
                            <span class="oneclickformsync-provider-title"><?php esc_html_e('WPForms', '1-click-form-sync'); ?></span>
                            <div class="oneclickformsync-provider-actions" style="display: flex; align-items: center; gap: 12px;">
                                <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-guide&provider=wpforms')); ?>" onclick="event.stopPropagation();" class="fs-btn-secondary" style="padding: 5px 12px; font-size: 11px; text-decoration: none; border-radius: 8px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;" title="<?php esc_attr_e('View setup guide for WPForms', '1-click-form-sync'); ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                    <?php esc_html_e('Guide', '1-click-form-sync'); ?>
                                </a>
                                <div class="oneclickformsync-switch">
                                    <input type="checkbox" name="enabled_providers[]" value="wpforms" <?php checked($isWpformsChecked); ?> onchange="if(window.oneclickformsyncToggleProvider){ window.oneclickformsyncToggleProvider(this, 'wpforms'); } else { this.closest('.oneclickformsync-provider-card').classList.toggle('is-checked', this.checked); }">
                                    <span class="oneclickformsync-slider"></span>
                                </div>
                            </div>
                        </label>
                    <?php endif; ?>

                    <?php if ($forminatorActive) : 
                        $isForminatorChecked = in_array('forminator', $enabledFormProviders, true);
                    ?>
                        <label class="oneclickformsync-provider-card <?php echo $isForminatorChecked ? 'is-checked' : ''; ?>">
                            <span class="oneclickformsync-provider-title"><?php esc_html_e('Forminator', '1-click-form-sync'); ?></span>
                            <div class="oneclickformsync-provider-actions" style="display: flex; align-items: center; gap: 12px;">
                                <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-guide&provider=forminator')); ?>" onclick="event.stopPropagation();" class="fs-btn-secondary" style="padding: 5px 12px; font-size: 11px; text-decoration: none; border-radius: 8px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;" title="<?php esc_attr_e('View setup guide for Forminator', '1-click-form-sync'); ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                    <?php esc_html_e('Guide', '1-click-form-sync'); ?>
                                </a>
                                <div class="oneclickformsync-switch">
                                    <input type="checkbox" name="enabled_providers[]" value="forminator" <?php checked($isForminatorChecked); ?> onchange="if(window.oneclickformsyncToggleProvider){ window.oneclickformsyncToggleProvider(this, 'forminator'); } else { this.closest('.oneclickformsync-provider-card').classList.toggle('is-checked', this.checked); }">
                                    <span class="oneclickformsync-slider"></span>
                                </div>
                            </div>
                        </label>
                    <?php endif; ?>

                    <?php if (!$elementorProActive && !$wpformsActive && !$forminatorActive) : ?>
                        <div style="padding: 16px; background: #f8fafc; border: 1px dashed var(--border-color); border-radius: var(--radius); color: var(--text-muted); font-size: 13px; text-align: center;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 8px; display: block; color: #94a3b8;">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <?php esc_html_e('No supported form builder plugins (such as Elementor Pro, WPForms, or Forminator) are currently installed or active on this site.', '1-click-form-sync'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Card: Error Alerts -->
            <?php
                $oneclickformsyncAlertEmails  = (string)get_option(\OneClickFormSync\Alerts\AlertNotifier::EMAILS_OPTION, '');
                $oneclickformsyncAlertsOn     = \OneClickFormSync\Alerts\AlertNotifier::isEnabled();
            ?>
            <div class="oneclickformsync-card">
                <h3 class="oneclickformsync-settings-section-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <?php esc_html_e('Error Alerts', '1-click-form-sync'); ?>
                </h3>

                <?php if (isset($_GET['oneclickformsync_test_alert'])) : ?>
                    <div style="margin-bottom: 16px; padding: 10px 14px; border-radius: 10px; font-size: 13px; <?php echo $_GET['oneclickformsync_test_alert'] === 'sent' ? 'background:#ecfdf5;color:#065f46;' : 'background:#fff1f2;color:#9f1239;'; ?>">
                        <?php echo $_GET['oneclickformsync_test_alert'] === 'sent'
                            ? esc_html__('Test alert sent. Check the inbox (and spam folder).', '1-click-form-sync')
                            : esc_html__('Test alert could not be sent. Check the email addresses and that this site can send email.', '1-click-form-sync'); ?>
                    </div>
                <?php endif; ?>

                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 20px;">
                    <?php esc_html_e('Get an email when a Google connection stops working (expired or revoked token) or a submission fails to sync after all retries. At most one email per problem per hour.', '1-click-form-sync'); ?>
                </p>

                <input type="hidden" name="alert_settings_submitted" value="1">

                <div class="oneclickformsync-field-group">
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="alerts_enabled" value="1" <?php checked($oneclickformsyncAlertsOn); ?>>
                        <?php esc_html_e('Send error alerts by email', '1-click-form-sync'); ?>
                    </label>
                </div>

                <div class="oneclickformsync-field-group">
                    <label for="alert_emails"><?php esc_html_e('Send alerts to', '1-click-form-sync'); ?></label>
                    <input type="text" name="alert_emails" id="alert_emails" class="oneclickformsync-input" value="<?php echo esc_attr($oneclickformsyncAlertEmails); ?>" placeholder="<?php echo esc_attr(get_option('admin_email')); ?>, team@example.com">
                    <div class="oneclickformsync-field-hint"><?php esc_html_e('One or more emails, separated by commas. Leave empty to use the site admin email.', '1-click-form-sync'); ?></div>
                </div>

                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" name="oneclickformsync_test_alert" class="oneclickformsync-btn" style="padding: 8px 18px; font-size: 13px;">
                        <?php esc_html_e('Save & Send Test Alert', '1-click-form-sync'); ?>
                    </button>
                </div>
            </div>

            <!-- Card 2: Google API Credentials -->
            <div class="oneclickformsync-card">
                <h3 class="oneclickformsync-settings-section-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <?php esc_html_e('Google API Configuration (Custom GCP App)', '1-click-form-sync'); ?>
                </h3>

                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 20px;">
                    <?php esc_html_e('Optional: Use your own Google Cloud Platform OAuth 2.0 Client credentials if you prefer custom branding during OAuth login.', '1-click-form-sync'); ?>
                </p>

                <div class="oneclickformsync-field-group">
                    <label for="client_id"><?php esc_html_e('Google Client ID', '1-click-form-sync'); ?></label>
                    <input type="text" name="client_id" id="client_id" class="oneclickformsync-input" value="<?php echo esc_attr($clientId); ?>" placeholder="e.g. 123456789-abc123xyz.apps.googleusercontent.com">
                    <div class="oneclickformsync-field-hint"><?php esc_html_e('Generated under GCP Console -> APIs & Services -> Credentials', '1-click-form-sync'); ?></div>
                </div>

                <div class="oneclickformsync-field-group">
                    <label for="client_secret"><?php esc_html_e('Google Client Secret', '1-click-form-sync'); ?></label>
                    <div class="oneclickformsync-input-wrapper">
                        <input type="password" name="client_secret" id="client_secret" class="oneclickformsync-input" value="<?php echo esc_attr($clientSecret); ?>" placeholder="e.g. GOCSPX-abc123xyz">
                        <button type="button" class="oneclickformsync-toggle-secret" onclick="oneclickformsyncToggleSecretVisibility()" title="<?php esc_attr_e('Toggle secret visibility', '1-click-form-sync'); ?>">
                            <svg id="oneclickformsync-eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <div class="oneclickformsync-field-hint"><?php esc_html_e('Your OAuth 2.0 client secret. Stored securely.', '1-click-form-sync'); ?></div>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 20px; margin-top: 24px; display: flex; justify-content: flex-end;">
                    <button type="submit" name="oneclickformsync_save_settings" class="oneclickformsync-btn oneclickformsync-btn-primary" style="padding: 10px 24px; font-size: 14px; gap: 8px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        <?php esc_html_e('Save Settings', '1-click-form-sync'); ?>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Sidebar Column: Redirect URI Card -->
    <div>
        <div class="oneclickformsync-card" style="position: sticky; top: 32px;">
            <h3 class="oneclickformsync-settings-section-title">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                </svg>
                <?php esc_html_e('Authorized Redirect URI', '1-click-form-sync'); ?>
            </h3>

            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">
                <?php esc_html_e('Whitelist this exact callback URL in your Google Cloud Console under APIs & Services -> Credentials -> Authorized redirect URIs:', '1-click-form-sync'); ?>
            </p>

            <div class="oneclickformsync-copy-box">
                <span id="oneclickformsync-redirect-uri" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo esc_html($redirectUrl); ?></span>
                <button type="button" class="oneclickformsync-copy-btn" id="oneclickformsync-copy-uri-btn" onclick="oneclickformsyncCopyUri()">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                    </svg>
                    <span id="oneclickformsync-copy-label"><?php esc_html_e('Copy', '1-click-form-sync'); ?></span>
                </button>
            </div>

            <div style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 16px;">
                <strong style="font-size: 12px; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.5px;"><?php esc_html_e('Quick Setup Steps:', '1-click-form-sync'); ?></strong>
                <ol class="oneclickformsync-steps-list">
                    <li><?php esc_html_e('Go to Google Cloud Console Credentials page.', '1-click-form-sync'); ?></li>
                    <li><?php esc_html_e('Edit your Web Application OAuth 2.0 Client ID.', '1-click-form-sync'); ?></li>
                    <li><?php esc_html_e('Paste this Redirect URI into Authorized redirect URIs.', '1-click-form-sync'); ?></li>
                    <li><?php esc_html_e('Click Save and copy Client ID & Secret here.', '1-click-form-sync'); ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script>
function oneclickformsyncToggleSecretVisibility() {
    const input = document.getElementById('client_secret');
    const eyeIcon = document.getElementById('oneclickformsync-eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
    } else {
        input.type = 'password';
        eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
    }
}

function oneclickformsyncCopyUri() {
    const uriText = document.getElementById('oneclickformsync-redirect-uri').innerText;
    navigator.clipboard.writeText(uriText).then(() => {
        const btn = document.getElementById('oneclickformsync-copy-uri-btn');
        const label = document.getElementById('oneclickformsync-copy-label');
        btn.classList.add('copied');
        label.innerText = '<?php echo esc_js(__('Copied!', '1-click-form-sync')); ?>';
        setTimeout(() => {
            btn.classList.remove('copied');
            label.innerText = '<?php echo esc_js(__('Copy', '1-click-form-sync')); ?>';
        }, 2000);
    }).catch(err => {
        alert('Could not copy automatically: ' + uriText);
    });
}
</script>

</div> <!-- .oneclickformsync-admin-wrap -->
