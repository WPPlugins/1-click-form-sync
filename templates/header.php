<?php
/**
 * Admin Header sub-template.
 */
if (!defined('ABSPATH')) {
    exit;
}

$activeTab = isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '1-click-form-sync';
$pluginVersion = defined('ONECLICKFORMSYNC_VERSION') ? ONECLICKFORMSYNC_VERSION : '1.0.6';
?>
<script src="<?php echo esc_url(plugins_url('assets/js/tailwind.js', dirname(__DIR__) . '/1-click-form-sync.php')); ?>"></script>
<script>
  if (typeof tailwind !== 'undefined') {
    tailwind.config = {
      corePlugins: {
        preflight: false,
      },
      theme: {
        extend: {
          colors: {
            brand: {
              50: '#f5f3ff',
              100: '#e0e7ff',
              200: '#c7d2fe',
              500: '#6366f1',
              600: '#4f46e5',
              700: '#4338ca',
              900: '#312e81',
            },
            surface: {
              card: '#ffffff',
              subtle: '#f8fafc',
              border: '#e2e8f0',
              muted: '#64748b',
              heading: '#0f172a',
            },
            status: {
              success: '#10b981',
              'success-bg': '#ecfdf5',
              'success-text': '#047857',
              warning: '#f59e0b',
              'warning-bg': '#fffbeb',
              'warning-text': '#b45309',
              danger: '#ef4444',
              'danger-bg': '#fef2f2',
              'danger-text': '#b91c1c',
            }
          },
          boxShadow: {
            'card': '0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.03)',
            'card-hover': '0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04)',
            'indigo': '0 4px 14px 0 rgba(79, 70, 229, 0.25)',
          },
          borderRadius: {
            'xl': '12px',
            '2xl': '16px',
          }
        }
      }
    };
  }
</script>

<div class="oneclickformsync-admin-wrap">
    <!-- Top Header Banner -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white rounded-xl px-5 py-3.5 mb-5 shadow-sm flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-base md:text-lg font-bold text-white tracking-tight margin-0 p-0 inline-block leading-tight"><?php esc_html_e('1 Click Form Sync for Elementor Forms, WPForms & Others', '1-click-form-sync'); ?></h1>
                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-white/20 text-white border border-white/20 backdrop-blur-sm">v<?php echo esc_html($pluginVersion); ?></span>
            </div>
            <p class="text-indigo-100 text-xs margin-0 mt-0.5 opacity-90"><?php esc_html_e('Send form submissions directly to Google Sheets with real-time reliability and security.', '1-click-form-sync'); ?></p>
        </div>
    </div>

    <div class="oneclickformsync-nav-container">
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync' ? 'active' : ''; ?>">
            <?php esc_html_e('Dashboard', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-connections' ? 'active' : ''; ?>">
            <?php esc_html_e('Connections', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-settings')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-settings' ? 'active' : ''; ?>">
            <?php esc_html_e('Settings', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-submissions')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-submissions' ? 'active' : ''; ?>">
            <?php esc_html_e('Submissions', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-logs')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-logs' ? 'active' : ''; ?>">
            <?php esc_html_e('Activity Log', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-queue')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-queue' ? 'active' : ''; ?>">
            <?php esc_html_e('Retry Queue', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-status')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-status' ? 'active' : ''; ?>">
            <?php esc_html_e('System Status', '1-click-form-sync'); ?>
        </a>
    </div>
