<?php
/**
 * Setup Guide View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<div class="oneclickformsync-card" style="margin-bottom: 24px;">
    <h3 style="font-size: 18px; font-weight: 700;"><?php esc_html_e('Complete Setup Guide', '1-click-form-sync'); ?></h3>
    <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6;">
        <?php esc_html_e('Follow these steps to connect Elementor Pro Forms with Google Sheets safely and reliably using your own custom credentials.', '1-click-form-sync'); ?>
    </p>
</div>

<div class="oneclickformsync-card">
    <!-- Step 1 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">1</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Create a Google Cloud Project', '1-click-form-sync'); ?></h4>
            <p>
                <?php echo esc_html__('Go to the', '1-click-form-sync') . ' <a href="https://console.cloud.google.com/" target="_blank">' . esc_html__('Google Cloud Console', '1-click-form-sync') . '</a>. ' . esc_html__('Sign in with your Google account, click the project dropdown at the top, and select "New Project". Give your project a name (e.g. "1 Click Form Sync Connector") and click "Create".', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 2 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">2</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Enable the Google Sheets API', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('From the project dashboard, search for "Google Sheets API" in the search bar. Click on the Sheets API result, and then click the blue "Enable" button.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 3 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">3</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Configure the OAuth Consent Screen', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Go to "APIs & Services" -> "OAuth consent screen". Select User Type "External" and click "Create". Fill in the App Name (e.g. "WP Sheets Sync"), User Support Email, and Developer Contact Email. Click "Save and Continue". Under "Scopes", add the spreadsheets scope (https://www.googleapis.com/auth/spreadsheets). Under "Test users", add the Google email address you plan to connect, and save.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 4 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">4</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Create OAuth Web Credentials', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Navigate to "APIs & Services" -> "Credentials". Click "+ Create Credentials" and select "OAuth client ID". Choose application type "Web application". Under "Authorized redirect URIs", add the exact redirect URI displayed below:', '1-click-form-sync'); ?>
                <code style="display: block; background-color: #f3f4f6; padding: 8px; border: 1px solid var(--border-color); border-radius: 4px; margin-top: 6px; font-size: 11px; word-break: break-all;"><?php echo esc_html($redirectUrl); ?></code>
            </p>
        </div>
    </div>

    <!-- Step 5 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">5</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Copy Credentials to 1 Click Form Sync', '1-click-form-sync'); ?></h4>
            <p>
                <?php echo esc_html__('Google will display your new Client ID and Client Secret. Copy them, navigate to the', '1-click-form-sync') . ' <a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-settings')) . '">' . esc_html__('Settings', '1-click-form-sync') . '</a> ' . esc_html__('tab of this plugin, paste them into the settings form, and save.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 6 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">6</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Connect a Google Account', '1-click-form-sync'); ?></h4>
            <p>
                <?php echo esc_html__('Go to the', '1-click-form-sync') . ' <a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-connections')) . '">' . esc_html__('Connections', '1-click-form-sync') . '</a> ' . esc_html__('tab, enter a descriptive Connection Name (e.g. "Sales Account"), and click "Connect Google Account". Follow the Google authorization prompt, select your account, bypass any warning (click Advanced -> Go to ... (unsafe) since you are using your own app credentials), and grant spreadsheet write access. Google will redirect you back with a success badge.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 7 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">7</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Configure Elementor Form Submit Action', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Open the page containing your Elementor Pro Form in the Elementor builder. Click on the Form widget. In the left panel, expand "Actions After Submit", click the "+" field, and select "Google Sheets" from the options list.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 8 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">8</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Map Form Fields and worksheet', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('An option block named "Google Sheets" will appear in your form settings panel. Select your google connection, input your target Google Spreadsheet ID (or paste the spreadsheet URL directly), and write the worksheet name (e.g. "Sheet1"). Under "Mapping Mode", choose Automatic or Custom. In Custom Mode, you can manually type column header names and pair them with form field IDs.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 9 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">9</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Submit Form & Test Sync', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Publish your page and make a test submission on your form. Open the Google Sheet to verify that a new row has been added. If the sheet does not update, check the "Activity Log" page in WordPress for error codes and diagnostics.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>
</div>

</div> <!-- .oneclickformsync-admin-wrap -->
