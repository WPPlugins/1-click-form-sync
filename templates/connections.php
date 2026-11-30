<?php
/**
 * Connections View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<!-- Alerts & Feedback Handling -->
<?php if (isset($_GET['oneclickformsync_oauth_success'])) : ?>
    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-medium flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <div>
                <strong class="font-bold text-emerald-900"><?php esc_html_e('Success!', '1-click-form-sync'); ?></strong>
                <span><?php esc_html_e('Google Account connected successfully.', '1-click-form-sync'); ?></span>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_oauth_error'])) : ?>
    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 text-xs font-medium flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            </div>
            <div>
                <strong class="font-bold text-rose-900"><?php esc_html_e('Connection Failed!', '1-click-form-sync'); ?></strong>
                <span>
                    <?php 
                        $errType = sanitize_text_field($_GET['oneclickformsync_oauth_error']);
                        $errMsg = isset($_GET['oneclickformsync_oauth_msg']) ? sanitize_text_field(urldecode($_GET['oneclickformsync_oauth_msg'])) : '';
                        printf(
                            '%s (%s)',
                            esc_html__('Google authentication failed. Please make sure your credentials and redirect URIs match.', '1-click-form-sync'),
                            esc_html($errType . ($errMsg ? ': ' . $errMsg : ''))
                        );
                    ?>
                </span>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_refreshed'])) : ?>
    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-medium shadow-sm">
        <strong class="font-bold text-emerald-900"><?php esc_html_e('Token refreshed!', '1-click-form-sync'); ?></strong>
        <span><?php esc_html_e('The connection is working again. Failed submissions can be retried from the Retry Queue.', '1-click-form-sync'); ?></span>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_refresh_failed'])) : ?>
    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 text-xs font-medium shadow-sm">
        <strong class="font-bold text-rose-900"><?php esc_html_e('Refresh failed.', '1-click-form-sync'); ?></strong>
        <span>
            <?php echo esc_html(isset($_GET['oneclickformsync_oauth_msg']) ? sanitize_text_field(rawurldecode($_GET['oneclickformsync_oauth_msg'])) : ''); ?>
            <?php esc_html_e('Click "Reconnect" to sign in to Google again — your form mappings are kept.', '1-click-form-sync'); ?>
        </span>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_deleted'])) : ?>
    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-medium flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <span><?php esc_html_e('Google connection removed successfully.', '1-click-form-sync'); ?></span>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_error']) && $_GET['oneclickformsync_error'] === 'missing_credentials') : ?>
    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 text-xs font-medium flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            </div>
            <div>
                <strong class="font-bold text-rose-900"><?php esc_html_e('Credentials Missing!', '1-click-form-sync'); ?></strong>
                <span>
                    <?php 
                        printf(
                            '%s <a href="%s" class="underline font-bold hover:text-rose-950">%s</a>.',
                            esc_html__('Please enter your Google OAuth Client ID and Client Secret in the', '1-click-form-sync'),
                            esc_url(admin_url('admin.php?page=1-click-form-sync-settings')),
                            esc_html__('Settings page', '1-click-form-sync')
                        );
                    ?>
                </span>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Grid Container -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    
    <!-- Left Column: Active Connections Table (2 cols width) -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <!-- Table Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 margin-0"><?php esc_html_e('Connected Accounts', '1-click-form-sync'); ?></h3>
                        <p class="text-xs text-slate-500 margin-0"><?php esc_html_e('Authorized Google drives & account tokens', '1-click-form-sync'); ?></p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
                    <?php printf(esc_html__('%d Linked', '1-click-form-sync'), count($connections)); ?>
                </span>
            </div>

            <!-- Connections Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-100">
                            <th class="py-3 px-6"><?php esc_html_e('Connection Name', '1-click-form-sync'); ?></th>
                            <th class="py-3 px-6"><?php esc_html_e('Email Address', '1-click-form-sync'); ?></th>
                            <th class="py-3 px-6"><?php esc_html_e('Status', '1-click-form-sync'); ?></th>
                            <th class="py-3 px-6"><?php esc_html_e('Last Success', '1-click-form-sync'); ?></th>
                            <th class="py-3 px-6 text-right"><?php esc_html_e('Actions', '1-click-form-sync'); ?></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php if (empty($connections)) : ?>
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-700 mb-1"><?php esc_html_e('No Google accounts connected yet', '1-click-form-sync'); ?></p>
                                    <p class="text-xs text-slate-400 max-w-sm mx-auto mb-4"><?php esc_html_e('Use the panel on the right to authorize your Google account using 1-Click Proxy or Custom OAuth.', '1-click-form-sync'); ?></p>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($connections as $conn) : ?>
                                <?php
                                    $reconnectUrl = wp_nonce_url(
                                        add_query_arg('oneclickformsync_reconnect', $conn->getId(), admin_url('admin.php?page=1-click-form-sync-connections')),
                                        'oneclickformsync_reconnect_action_' . $conn->getId()
                                    );
                                    $refreshUrl = wp_nonce_url(
                                        add_query_arg('oneclickformsync_refresh_connection', $conn->getId(), admin_url('admin.php?page=1-click-form-sync-connections')),
                                        'oneclickformsync_refresh_connection_action_' . $conn->getId()
                                    );
                                    $needsFix = $conn->getStatus() !== 'active';
                                ?>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="font-bold text-slate-900 text-xs"><?php echo esc_html($conn->getName()); ?></div>
                                        <div class="font-mono text-[10px] text-slate-400">ID: <?php echo esc_html(substr($conn->getId(), 0, 16)); ?>...</div>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap text-slate-700 font-medium">
                                        <div class="flex items-center gap-2">
                                            <div class="w-5 h-5 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[10px] font-bold">
                                                <?php echo esc_html(strtoupper(substr($conn->getEmail() ?: 'G', 0, 1))); ?>
                                            </div>
                                            <span><?php echo esc_html($conn->getEmail() ?: __('Unknown Account', '1-click-form-sync')); ?></span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <?php if ($conn->getStatus() === 'active') : ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                <?php esc_html_e('Connected', '1-click-form-sync'); ?>
                                            </span>
                                        <?php elseif ($conn->getStatus() === 'revoked') : ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/60" title="<?php echo esc_attr($conn->getLastError() ?: ''); ?>">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                <?php esc_html_e('Revoked', '1-click-form-sync'); ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60" title="<?php echo esc_attr($conn->getLastError() ?: ''); ?>">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                <?php esc_html_e('Error', '1-click-form-sync'); ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($conn->getStatus() !== 'active' && $conn->getLastError()) : ?>
                                            <div class="mt-1 text-[10px] text-rose-600 max-w-[220px] whitespace-normal leading-snug"><?php echo esc_html($conn->getLastError()); ?></div>
                                        <?php endif; ?>
                                        <?php if ($needsFix) : ?>
                                            <a href="<?php echo esc_url($reconnectUrl); ?>" class="mt-2 inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600 text-white hover:bg-indigo-700 hover:text-white transition">
                                                <?php esc_html_e('Reconnect', '1-click-form-sync'); ?>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap text-slate-500 text-xs">
                                        <?php echo esc_html($conn->getLastSuccessAt() ?: __('Never synced', '1-click-form-sync')); ?>
                                    </td>
                                    <td class="py-4 px-6 text-right align-top">
                                        <?php 
                                            $deleteUrl = wp_nonce_url(
                                                add_query_arg('oneclickformsync_delete_connection', $conn->getId(), admin_url('admin.php?page=1-click-form-sync-connections')),
                                                'oneclickformsync_delete_connection_action_' . $conn->getId()
                                            );
                                        ?>
                                        <div class="flex flex-col items-end gap-2">
                                        <a href="<?php echo esc_url($refreshUrl); ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200 transition" title="<?php esc_attr_e('Get a new access token with the saved refresh token', '1-click-form-sync'); ?>">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                                            <?php esc_html_e('Refresh Token', '1-click-form-sync'); ?>
                                        </a>
                                        <a href="<?php echo esc_url($reconnectUrl); ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold transition <?php echo $needsFix ? 'bg-indigo-600 text-white hover:bg-indigo-700 border border-indigo-600' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200/60'; ?>" title="<?php esc_attr_e('Sign in to Google again. Form mappings stay the same.', '1-click-form-sync'); ?>">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                                            <?php esc_html_e('Reconnect', '1-click-form-sync'); ?>
                                        </a>
                                        <a href="<?php echo esc_url($deleteUrl); ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200/60 transition" onclick="return confirm('<?php esc_attr_e('Are you sure you want to disconnect this account?', '1-click-form-sync'); ?>');">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path></svg>
                                            <?php esc_html_e('Disconnect', '1-click-form-sync'); ?>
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
    </div>

    <!-- Right Column: Add New Connection Panels (1 col width) -->
    <div class="space-y-6">
        
        <!-- One-Click Connect Card (Recommended) -->
        <div class="bg-white rounded-2xl border border-indigo-100 shadow-sm p-6 relative overflow-hidden">
            <!-- Top Gradient Highlight Line -->
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-indigo-500 via-indigo-600 to-indigo-700"></div>

            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 margin-0"><?php esc_html_e('One-Click Connect', '1-click-form-sync'); ?></h3>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-100 text-indigo-700 uppercase tracking-wider">
                    <?php esc_html_e('Recommended', '1-click-form-sync'); ?>
                </span>
            </div>

            <p class="text-xs text-slate-500 mb-4 leading-relaxed">
                <?php esc_html_e('Instantly authorize your Google account. No Client IDs or GCP project setup required.', '1-click-form-sync'); ?>
            </p>

            <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="space-y-4">
                <?php wp_nonce_field('oneclickformsync_add_connection_action'); ?>
                <input type="hidden" name="oneclickformsync_connect_proxy" value="1">
                
                <div>
                    <label for="connection_name_proxy" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        <?php esc_html_e('Connection Label / Name', '1-click-form-sync'); ?>
                    </label>
                    <input type="text" name="connection_name" id="connection_name_proxy" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" placeholder="<?php esc_attr_e('e.g. Primary Marketing Account', '1-click-form-sync'); ?>" required>
                </div>
                
                <div class="flex items-start gap-2.5 pt-1">
                    <input type="checkbox" id="oneclickformsync_proxy_consent" required class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <label for="oneclickformsync_proxy_consent" class="text-[11px] text-slate-500 leading-snug cursor-pointer select-none">
                        <?php esc_html_e('I consent to connecting to Google Sheets API and the Fecto Digital authorization redirect proxy server for authentication and synchronization.', '1-click-form-sync'); ?>
                    </label>
                </div>

                <button type="submit" name="oneclickformsync_add_connection" class="w-full fs-btn-primary py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold text-xs shadow-sm hover:from-indigo-700 hover:to-indigo-800 transition flex items-center justify-center gap-2 cursor-pointer">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                    <?php esc_html_e('Connect Google Account', '1-click-form-sync'); ?>
                </button>
            </form>
        </div>

        <!-- Custom Developer Credentials Card (Accordion) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <button type="button" class="w-full flex items-center justify-between text-left focus:outline-none cursor-pointer bg-transparent border-0 p-0 shadow-none" onclick="document.getElementById('oneclickformsync-custom-creds-block').classList.toggle('hidden'); document.getElementById('custom-creds-chevron').classList.toggle('rotate-180');">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-slate-800"><?php esc_html_e('Advanced: Custom Credentials', '1-click-form-sync'); ?></span>
                </div>
                <svg id="custom-creds-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400 transition-transform duration-200"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>

            <div id="oneclickformsync-custom-creds-block" class="hidden mt-4 pt-4 border-t border-slate-100">
                <?php if (empty($clientId) || empty($clientSecret)) : ?>
                    <p class="text-xs text-slate-500 mb-3 leading-relaxed">
                        <?php esc_html_e('To use your own Google Cloud Console Client ID and Client Secret, configure them in plugin settings first.', '1-click-form-sync'); ?>
                    </p>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-settings')); ?>" class="w-full py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold text-xs hover:bg-slate-200 transition flex items-center justify-center gap-1.5">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                        <?php esc_html_e('Configure Custom Credentials', '1-click-form-sync'); ?>
                    </a>
                <?php else : ?>
                    <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="space-y-4">
                        <?php wp_nonce_field('oneclickformsync_add_connection_action'); ?>
                        
                        <div>
                            <label for="connection_name_custom" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                <?php esc_html_e('Connection Label / Name', '1-click-form-sync'); ?>
                            </label>
                            <input type="text" name="connection_name" id="connection_name_custom" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" placeholder="<?php esc_attr_e('e.g. Custom GCP Project', '1-click-form-sync'); ?>" required>
                        </div>
                        
                        <div class="flex items-start gap-2.5 pt-1">
                            <input type="checkbox" id="oneclickformsync_custom_consent" required class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <label for="oneclickformsync_custom_consent" class="text-[11px] text-slate-500 leading-snug cursor-pointer select-none">
                                <?php esc_html_e('I consent to connecting to Google Sheets API for authentication and synchronization.', '1-click-form-sync'); ?>
                            </label>
                        </div>

                        <button type="submit" name="oneclickformsync_add_connection" class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs shadow-sm transition flex items-center justify-center gap-2 cursor-pointer">
                            <?php esc_html_e('Connect with Custom Credentials', '1-click-form-sync'); ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

</div> <!-- .oneclickformsync-admin-wrap -->
