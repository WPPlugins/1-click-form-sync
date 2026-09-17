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
?>

<!-- Alerts Handling -->
<?php if (isset($_GET['oneclickformsync_updated'])) : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-success">
        <p><strong><?php esc_html_e('Settings Saved!', '1-click-form-sync'); ?></strong> <?php esc_html_e('Custom Google credentials updated successfully.', '1-click-form-sync'); ?></p>
    </div>
<?php endif; ?>

<div class="oneclickformsync-wizard-container" style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-top: 20px;">
    
    <!-- Wizard Progress Bar -->
    <div class="oneclickformsync-wizard-progress" style="display: flex; justify-content: space-between; margin-bottom: 30px; position: relative;">
        <div style="position: absolute; top: 15px; left: 10%; right: 10%; height: 2px; background: #e2e8f0; z-index: 1;"></div>
        <div id="oneclickformsync-progress-line" style="position: absolute; top: 15px; left: 10%; width: 0%; height: 2px; background: var(--primary); z-index: 1; transition: width 0.3s ease;"></div>
        
        <div class="oneclickformsync-step-node active" id="oneclickformsync-node-1" style="z-index: 2; text-align: center; width: 25%;">
            <span class="step-number" style="display: inline-block; width: 32px; height: 32px; line-height: 32px; border-radius: 50%; background: var(--primary); color: #fff; font-weight: bold; margin-bottom: 8px; border: 2px solid var(--primary); transition: all 0.3s;">1</span>
            <div style="font-size: 13px; font-weight: 600;"><?php esc_html_e('Connect Account', '1-click-form-sync'); ?></div>
        </div>
        
        <div class="oneclickformsync-step-node" id="oneclickformsync-node-2" style="z-index: 2; text-align: center; width: 25%;">
            <span class="step-number" style="display: inline-block; width: 32px; height: 32px; line-height: 32px; border-radius: 50%; background: #fff; color: #718096; font-weight: bold; margin-bottom: 8px; border: 2px solid #cbd5e0; transition: all 0.3s;">2</span>
            <div style="font-size: 13px; font-weight: 600;"><?php esc_html_e('Configure Form', '1-click-form-sync'); ?></div>
        </div>
        
        <div class="oneclickformsync-step-node" id="oneclickformsync-node-3" style="z-index: 2; text-align: center; width: 25%;">
            <span class="step-number" style="display: inline-block; width: 32px; height: 32px; line-height: 32px; border-radius: 50%; background: #fff; color: #718096; font-weight: bold; margin-bottom: 8px; border: 2px solid #cbd5e0; transition: all 0.3s;">3</span>
            <div style="font-size: 13px; font-weight: 600;"><?php esc_html_e('Verify Sync', '1-click-form-sync'); ?></div>
        </div>
    </div>

    <!-- Step 1 Content: Connect Account -->
    <div class="oneclickformsync-wizard-step-content" id="oneclickformsync-step-content-1">
        <h3 style="margin-top: 0; margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Step 1: Connect your Google Sheets Account', '1-click-form-sync'); ?></h3>
        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px; line-height: 1.5;">
            <?php esc_html_e('Link a Google Account to start sending form entries to your spreadsheets. We recommend One-Click Connection for a 10-second setup.', '1-click-form-sync'); ?>
        </p>

        <?php if (!empty($connections)) : ?>
            <div class="oneclickformsync-alert oneclickformsync-alert-success" style="margin-bottom: 24px; border-left: 4px solid var(--success); background: #f0fdf4;">
                <h4 style="margin: 0 0 6px 0; color: var(--success); font-weight: 600;"><?php esc_html_e('Google Account Linked Successfully!', '1-click-form-sync'); ?></h4>
                <p style="margin: 0; font-size: 13px; color: #166534;">
                    <?php 
                        $firstConn = $connections[0];
                        echo esc_html__('Connected to', '1-click-form-sync') . ' <strong>' . esc_html($firstConn->getName()) . '</strong> (' . esc_html($firstConn->getEmail()) . '). ' . esc_html__('You can now proceed to Step 2.', '1-click-form-sync');
                    ?>
                </p>
            </div>
        <?php endif; ?>

        <div class="oneclickformsync-grid" style="grid-template-columns: 3fr 2fr; gap: 30px;">
            <!-- One Click Primary Flow -->
            <div class="oneclickformsync-card" style="border: 2px solid var(--primary); padding: 24px; border-radius: 8px;">
                <h4 style="margin-top: 0; margin-bottom: 8px; font-weight: 700; color: var(--primary); font-size: 16px;"><?php esc_html_e('One-Click Connect (Recommended)', '1-click-form-sync'); ?></h4>
                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 20px; line-height: 1.5;">
                    <?php esc_html_e('Authorizes access instantly. Safe, secure, and doesn\'t require setting up developer credentials.', '1-click-form-sync'); ?>
                </p>
                <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="oneclickformsync-card-form">
                    <?php wp_nonce_field('oneclickformsync_add_connection_action'); ?>
                    <input type="hidden" name="oneclickformsync_connect_proxy" value="1">
                    
                    <label for="connection_name_wizard" style="font-weight: 600; font-size: 12px; display: block; margin-bottom: 6px;"><?php esc_html_e('Name this connection', '1-click-form-sync'); ?></label>
                    <input type="text" name="connection_name" id="connection_name_wizard" class="oneclickformsync-input" placeholder="e.g. Work Gmail" required>
                    
                    <div style="margin-top: 12px; display: flex; align-items: flex-start; gap: 8px;">
                        <input type="checkbox" id="oneclickformsync_wizard_consent" required style="margin-top: 3px;">
                        <label for="oneclickformsync_wizard_consent" style="font-size: 11px; color: var(--text-muted); line-height: 1.3; cursor: pointer;">
                            <?php esc_html_e('I consent to connecting to Google Sheets API and the Fecto Digital authorization redirect proxy server for authentication and synchronization.', '1-click-form-sync'); ?>
                        </label>
                    </div>

                    <button type="submit" name="oneclickformsync_add_connection" class="oneclickformsync-btn oneclickformsync-btn-primary" style="width: 100%; margin-top: 15px; padding: 10px; font-weight: 600;">
                        <?php esc_html_e('Connect Google Account', '1-click-form-sync'); ?>
                    </button>
                </form>
            </div>

            <!-- Custom GCP Credentials Collapse Panel -->
            <div class="oneclickformsync-card" style="background: #fafafa; border: 1px dashed var(--border-color); padding: 20px;">
                <h4 style="margin-top: 0; margin-bottom: 8px; font-weight: 600; font-size: 14px; cursor: pointer;" onclick="document.getElementById('oneclickformsync-wizard-gcp-creds').style.display = document.getElementById('oneclickformsync-wizard-gcp-creds').style.display === 'none' ? 'block' : 'none';">
                    <?php esc_html_e('Advanced: Custom GCP App ▾', '1-click-form-sync'); ?>
                </h4>
                <div id="oneclickformsync-wizard-gcp-creds" style="display: none; margin-top: 15px; border-top: 1px dashed var(--border-color); padding-top: 12px;">
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <?php wp_nonce_field('oneclickformsync_save_settings_action'); ?>
                        <input type="hidden" name="oneclickformsync_save_settings" value="1">
                        
                        <label for="client_id_wizard" style="font-weight: 500; font-size: 12px; display: block; margin-bottom: 4px;"><?php esc_html_e('Client ID', '1-click-form-sync'); ?></label>
                        <input type="text" name="client_id" id="client_id_wizard" class="oneclickformsync-input" value="<?php echo esc_attr($clientId); ?>" placeholder="Enter Client ID" required>
                        
                        <label for="client_secret_wizard" style="font-weight: 500; font-size: 12px; display: block; margin-top: 10px; margin-bottom: 4px;"><?php esc_html_e('Client Secret', '1-click-form-sync'); ?></label>
                        <input type="text" name="client_secret" id="client_secret_wizard" class="oneclickformsync-input" value="<?php echo esc_attr($clientSecret); ?>" placeholder="Enter Client Secret" required>
                        
                        <label style="font-weight: 500; font-size: 12px; display: block; margin-top: 10px; margin-bottom: 4px;"><?php esc_html_e('Authorized Redirect URI', '1-click-form-sync'); ?></label>
                        <input type="text" class="oneclickformsync-input" value="<?php echo esc_attr($redirectUrl); ?>" readonly style="background-color: #f1f5f9; cursor: copy;" onclick="this.select(); document.execCommand('copy'); alert('Copied to clipboard!');">
                        
                        <button type="submit" class="oneclickformsync-btn oneclickformsync-btn-secondary" style="width: 100%; margin-top: 15px; font-size: 12px;">
                            <?php esc_html_e('Save Credentials', '1-click-form-sync'); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 2 Content: Configure Form -->
    <div class="oneclickformsync-wizard-step-content" id="oneclickformsync-step-content-2" style="display: none;">
        <h3 style="margin-top: 0; margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Step 2: Add Google Sheets Action to Elementor Forms', '1-click-form-sync'); ?></h3>
        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px; line-height: 1.5;">
            <?php esc_html_e('Configure your Elementor Pro Form to send its submissions to your Google Sheets connection.', '1-click-form-sync'); ?>
        </p>

        <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 24px;">
            <ol style="margin: 0; padding-left: 20px; line-height: 1.8; font-size: 13px; color: var(--text);">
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
    <div class="oneclickformsync-wizard-step-content" id="oneclickformsync-step-content-3" style="display: none;">
        <h3 style="margin-top: 0; margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Step 3: Test and Verify Integration', '1-click-form-sync'); ?></h3>
        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px; line-height: 1.5;">
            <?php esc_html_e('Your form is ready! Submit a test entry to confirm that the connection works perfectly.', '1-click-form-sync'); ?>
        </p>

        <div class="oneclickformsync-grid" style="grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
            <div style="border: 1px solid var(--border-color); padding: 15px; border-radius: 6px;">
                <h5 style="margin-top: 0; margin-bottom: 6px; font-weight: 600;"><?php esc_html_e('1. Test Form Submission', '1-click-form-sync'); ?></h5>
                <p style="color: var(--text-muted); font-size: 12px; margin: 0; line-height: 1.4;">
                    <?php esc_html_e('Go to your site front-end page containing the form, fill out the form fields, and click Submit.', '1-click-form-sync'); ?>
                </p>
            </div>
            
            <div style="border: 1px solid var(--border-color); padding: 15px; border-radius: 6px;">
                <h5 style="margin-top: 0; margin-bottom: 6px; font-weight: 600;"><?php esc_html_e('2. Check Activity Log', '1-click-form-sync'); ?></h5>
                <p style="color: var(--text-muted); font-size: 12px; margin: 0; line-height: 1.4;">
                    <?php 
                        echo esc_html__('Check the', '1-click-form-sync') . ' <a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-logs')) . '" target="_blank">' . esc_html__('Activity Log', '1-click-form-sync') . '</a> ' . esc_html__('tab to view background sync runs, retry statuses, and confirmation records.', '1-click-form-sync');
                    ?>
                </p>
            </div>
        </div>

        <div class="oneclickformsync-alert oneclickformsync-alert-info" style="background: #f0f9ff; border-left: 4px solid var(--primary); padding: 15px;">
            <p style="margin: 0; font-size: 13px; color: #0369a1; line-height: 1.5;">
                <strong><?php esc_html_e('Pro Tip:', '1-click-form-sync'); ?></strong> <?php esc_html_e('Submissions run in the background to keep page loads fast. The first sync attempt takes place 20 seconds after submission.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="oneclickformsync-wizard-nav" style="display: flex; justify-content: space-between; margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 20px;">
        <button type="button" class="oneclickformsync-btn oneclickformsync-btn-secondary" id="oneclickformsync-btn-wizard-prev" style="visibility: hidden; font-weight: 600;" onclick="oneclickformsyncMoveWizard(-1)">
            &larr; <?php esc_html_e('Previous', '1-click-form-sync'); ?>
        </button>
        <button type="button" class="oneclickformsync-btn oneclickformsync-btn-primary" id="oneclickformsync-btn-wizard-next" style="font-weight: 600;" onclick="oneclickformsyncMoveWizard(1)">
            <?php esc_html_e('Next Step', '1-click-form-sync'); ?> &rarr;
        </button>
    </div>

</div>



</div> <!-- .oneclickformsync-admin-wrap -->
