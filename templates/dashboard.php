<?php
/**
 * Dashboard View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<!-- 4 Key Metrics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <!-- Card 1: Connections -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider"><?php esc_html_e('Google Connections', '1-click-form-sync'); ?></span>
            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </div>
        </div>
        <div class="flex items-baseline justify-between">
            <span class="text-3xl font-extrabold text-slate-900"><?php echo count($connections); ?></span>
            <span class="text-xs font-medium text-slate-500"><?php esc_html_e('Linked Accounts', '1-click-form-sync'); ?></span>
        </div>
    </div>

    <!-- Card 2: Successes -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider"><?php esc_html_e('Successful Syncs', '1-click-form-sync'); ?></span>
            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
        </div>
        <div class="flex items-baseline justify-between">
            <span class="text-3xl font-extrabold text-emerald-600"><?php echo esc_html($totalSuccess); ?></span>
            <span class="text-xs font-medium text-emerald-600/80"><?php esc_html_e('Entries Synced', '1-click-form-sync'); ?></span>
        </div>
    </div>

    <!-- Card 3: Failed -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider"><?php esc_html_e('Failed Submissions', '1-click-form-sync'); ?></span>
            <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            </div>
        </div>
        <div class="flex items-baseline justify-between">
            <span class="text-3xl font-extrabold text-rose-600"><?php echo esc_html($totalFailed); ?></span>
            <span class="text-xs font-medium text-rose-600/80"><?php esc_html_e('Terminal Errors', '1-click-form-sync'); ?></span>
        </div>
    </div>

    <!-- Card 4: Retries -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider"><?php esc_html_e('Pending Retries', '1-click-form-sync'); ?></span>
            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
        </div>
        <div class="flex items-baseline justify-between">
            <span class="text-3xl font-extrabold text-amber-600"><?php echo esc_html($totalQueued); ?></span>
            <span class="text-xs font-medium text-amber-600/80"><?php esc_html_e('In Retry Queue', '1-click-form-sync'); ?></span>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <!-- Left Column: Recent Activity (2 Cols width on large screens) -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 margin-0"><?php esc_html_e('Recent Activity Log', '1-click-form-sync'); ?></h3>
                        <p class="text-xs text-slate-500 margin-0"><?php esc_html_e('Showing last 5 sync entries', '1-click-form-sync'); ?></p>
                    </div>
                </div>
                <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-logs')); ?>" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition">
                    <?php esc_html_e('View All Logs', '1-click-form-sync'); ?> &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-100">
                            <th class="py-3 px-6"><?php esc_html_e('Timestamp', '1-click-form-sync'); ?></th>
                            <th class="py-3 px-6"><?php esc_html_e('Form Provider', '1-click-form-sync'); ?></th>
                            <th class="py-3 px-6"><?php esc_html_e('Target Sheet', '1-click-form-sync'); ?></th>
                            <th class="py-3 px-6"><?php esc_html_e('Status', '1-click-form-sync'); ?></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php if (empty($logs)) : ?>
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mx-auto mb-2 text-slate-300"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    <?php esc_html_e('No recent submissions logged.', '1-click-form-sync'); ?>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($logs as $log) : ?>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3.5 px-6 whitespace-nowrap text-slate-500 font-medium">
                                        <?php echo esc_html($log->getCreatedAt()); ?>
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
                                                <?php esc_html_e('Retrying', '1-click-form-sync'); ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/60">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                <?php esc_html_e('Failed', '1-click-form-sync'); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Active Google Accounts & Sync Engine Status -->
    <div class="space-y-6">
        <!-- Connected Google Accounts Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2 margin-0">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-indigo-600"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <?php esc_html_e('Google Connections', '1-click-form-sync'); ?>
                </h3>
                <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 transition">
                    + <?php esc_html_e('Add New', '1-click-form-sync'); ?>
                </a>
            </div>

            <?php if (empty($connections)) : ?>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-center">
                    <p class="text-xs text-slate-500 mb-3"><?php esc_html_e('No Google accounts linked yet.', '1-click-form-sync'); ?></p>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition">
                        <?php esc_html_e('Connect Google Account', '1-click-form-sync'); ?>
                    </a>
                </div>
            <?php else : ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($connections as $conn) : ?>
                        <div class="py-3 flex items-center justify-between">
                            <div class="truncate max-w-[180px]">
                                <div class="text-xs font-bold text-slate-900 truncate">
                                    <?php echo esc_html($conn->getEmail() ?: $conn->getName() ?: __('Google Account', '1-click-form-sync')); ?>
                                </div>
                                <div class="text-[10px] text-slate-400">
                                    <?php esc_html_e('ID:', '1-click-form-sync'); ?> <?php echo esc_html(substr($conn->getId(), 0, 12)); ?>...
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <?php esc_html_e('Active', '1-click-form-sync'); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sync Engine & System Health Status Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-indigo-600"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                <?php esc_html_e('Sync Engine & Configuration', '1-click-form-sync'); ?>
            </h3>

            <div class="divide-y divide-slate-100 text-xs">
                <div class="py-3 flex items-center justify-between">
                    <span class="font-medium text-slate-700"><?php esc_html_e('OAuth Mode', '1-click-form-sync'); ?></span>
                    <?php if (get_option('oneclickformsync_google_client_id') && get_option('oneclickformsync_google_client_secret')) : ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"><?php esc_html_e('Custom GCP App', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-800"><?php esc_html_e('1-Click Proxy', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>

                <div class="py-3 flex items-center justify-between">
                    <span class="font-medium text-slate-700"><?php esc_html_e('Background Queue', '1-click-form-sync'); ?></span>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-600">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <?php esc_html_e('Operational', '1-click-form-sync'); ?>
                    </span>
                </div>

                <div class="py-3 flex items-center justify-between">
                    <span class="font-medium text-slate-700"><?php esc_html_e('Elementor Integration', '1-click-form-sync'); ?></span>
                    <?php if ($elementorProActive) : ?>
                        <span class="text-[11px] font-semibold text-emerald-600"><?php esc_html_e('Active', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="text-[11px] font-semibold text-slate-400"><?php esc_html_e('Ready', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-settings')); ?>" class="font-semibold text-indigo-600 hover:text-indigo-800 transition">
                    <?php esc_html_e('OAuth Settings', '1-click-form-sync'); ?> &rarr;
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-logs')); ?>" class="font-semibold text-slate-500 hover:text-slate-800 transition">
                    <?php esc_html_e('View Logs', '1-click-form-sync'); ?> &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

</div> <!-- .oneclickformsync-admin-wrap -->
