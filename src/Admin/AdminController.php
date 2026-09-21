<?php
declare(strict_types=1);


namespace OneClickFormSync\Admin;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Contracts\ConnectionRepositoryInterface;
use OneClickFormSync\Contracts\QueueRepositoryInterface;
use OneClickFormSync\Contracts\LogRepositoryInterface;
use OneClickFormSync\Core\RequirementsChecker;

/**
 * Main administrator interface controller.
 */
class AdminController
{
    private ConnectionRepositoryInterface $connectionRepository;
    private QueueRepositoryInterface $queueRepository;
    private LogRepositoryInterface $logRepository;
    private SettingsController $settingsController;
    private ConnectionController $connectionController;
    private QueueController $queueController;

    /**
     * AdminController constructor.
     */
    public function __construct(
        ConnectionRepositoryInterface $connectionRepository,
        QueueRepositoryInterface $queueRepository,
        LogRepositoryInterface $logRepository,
        SettingsController $settingsController,
        ConnectionController $connectionController,
        QueueController $queueController
    ) {
        $this->connectionRepository = $connectionRepository;
        $this->queueRepository      = $queueRepository;
        $this->logRepository         = $logRepository;
        $this->settingsController   = $settingsController;
        $this->connectionController = $connectionController;
        $this->queueController      = $queueController;
    }

    /**
     * Route and handle admin requests.
     */
    public function handleAdminActions(): void
    {
        // Process activation redirect to Setup Wizard (only once upon plugin activation).
        if (get_option('oneclickformsync_show_wizard_on_activation') === '1') {
            delete_option('oneclickformsync_show_wizard_on_activation');
            if (!wp_doing_ajax() && !wp_doing_cron() && current_user_can('manage_options')) {
                wp_safe_redirect(admin_url('admin.php?page=1-click-form-sync-wizard'));
                exit;
            }
        }

        $isOneClickFormSyncAction = isset($_POST['oneclickformsync_save_settings']) 
            || isset($_POST['oneclickformsync_add_connection']) 
            || isset($_GET['oneclickformsync_delete_connection']) 
            || isset($_GET['oneclickformsync_retry_item']) 
            || isset($_GET['oneclickformsync_delete_item'])
            || isset($_GET['oneclickformsync_clear_logs']);

        if ($isOneClickFormSyncAction) {
            $this->checkPermissions();
        }

        // Process developer mode logs clear.
        if (isset($_GET['oneclickformsync_clear_logs'])) {
            $nonce = isset($_GET['_wpnonce']) ? sanitize_text_field($_GET['_wpnonce']) : '';
            if (wp_verify_nonce($nonce, 'oneclickformsync_clear_logs_action')) {
                $this->logRepository->clearAll();
                wp_safe_redirect(
                    add_query_arg(
                        ['oneclickformsync_logs_cleared' => '1'],
                        admin_url('admin.php?page=1-click-form-sync-logs')
                    )
                );
                exit;
            }
        }

        $this->settingsController->handleSaveSettings();
        $this->connectionController->handleAddConnection();
        $this->connectionController->handleDeleteConnection();
        $this->queueController->handleRetryItem();
        $this->queueController->handleDeleteItem();
    }

    /**
     * Enforce strict administrative capabilities validation.
     *
     * @return void
     */
    private function checkPermissions(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to perform this action.', '1-click-form-sync'), 403);
        }
    }

    /**
     * Enqueue styles in admin area.
     */
    public function enqueueAssets(): void
    {
        wp_enqueue_script(
            'oneclickformsync-tailwind-js',
            plugins_url('assets/js/tailwind.js', dirname(__DIR__, 1)),
            [],
            '3.4.1',
            false
        );

        wp_enqueue_style(
            'oneclickformsync-admin-style',
            plugins_url('assets/css/admin.css', dirname(__DIR__, 1)),
            [],
            '1.0.0'
        );

        // Register a client-side script that triggers queue processing and instant provider toggling.
        wp_register_script('oneclickformsync-admin-js', false, ['jquery']);
        wp_enqueue_script('oneclickformsync-admin-js');
        
        $queueNonce  = wp_create_nonce('oneclickformsync_process_queue_ajax_nonce');
        $toggleNonce = wp_create_nonce('oneclickformsync_toggle_provider_ajax_nonce');
        $inlineJs = "
            jQuery(document).ready(function($) {
                function triggerQueue() {
                    $.post(ajaxurl, {
                        action: 'oneclickformsync_process_queue_ajax',
                        nonce: '{$queueNonce}'
                    }, function(response) {
                        if (response.success && response.data && response.data.processed > 0) {
                            window.location.reload();
                        }
                    });
                }
                triggerQueue();
                setTimeout(triggerQueue, 22000);

                window.oneclickformsyncToggleProvider = function(input, provider) {
                    var \$card = $(input).closest('.oneclickformsync-provider-card');
                    var isChecked = input.checked;
                    \$card.toggleClass('is-checked', isChecked);
                    
                    $.post(ajaxurl, {
                        action: 'oneclickformsync_toggle_provider_ajax',
                        nonce: '{$toggleNonce}',
                        provider: provider,
                        enabled: isChecked ? 'true' : 'false'
                    });
                };
            });
        ";
        wp_add_inline_script('oneclickformsync-admin-js', $inlineJs);

        // Conditionally load scripts for specific pages
        $page = isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '';
        if ($page === '1-click-form-sync-queue') {
            wp_enqueue_script(
                'oneclickformsync-queue-js',
                plugins_url('assets/js/queue.js', dirname(__DIR__, 1)),
                ['jquery'],
                '1.0.0',
                true
            );
        } elseif ($page === '1-click-form-sync-submissions') {
            wp_enqueue_script(
                'oneclickformsync-submissions-js',
                plugins_url('assets/js/submissions.js', dirname(__DIR__, 1)),
                ['jquery'],
                '1.0.0',
                true
            );
        } elseif ($page === '1-click-form-sync-wizard') {
            wp_enqueue_script(
                'oneclickformsync-wizard-js',
                plugins_url('assets/js/wizard.js', dirname(__DIR__, 1)),
                ['jquery'],
                '1.0.0',
                true
            );
            wp_localize_script('oneclickformsync-wizard-js', 'oneclickformsyncWizardParams', [
                'dashboardUrl' => admin_url('admin.php?page=1-click-form-sync'),
                'finishText'   => esc_html__('Finish Setup', '1-click-form-sync'),
                'nextText'     => esc_html__('Next Step', '1-click-form-sync'),
            ]);
        }
    }

    /**
     * Render Dashboard View.
     */
    public function renderDashboard(): void
    {
        $this->checkPermissions();
        $connections = $this->connectionRepository->findAll();
        $queueCount  = count($this->queueRepository->findPending(100));

        // Get logs statistics.
        $logs = $this->logRepository->findAll(5, 0);

        // Count stats from database tables directly.
        global $wpdb;
        $logsTable = $wpdb->prefix . 'oneclickformsync_logs';
        $queueTable = $wpdb->prefix . 'oneclickformsync_queue';

        $totalSuccess = (int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$logsTable} WHERE status = %s", 'success'));
        $totalFailed  = (int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$logsTable} WHERE status = %s", 'failed'));
        $totalQueued  = (int)$wpdb->get_var("SELECT COUNT(*) FROM {$queueTable} WHERE status = 'pending'");

        $elementorActive   = class_exists('Elementor\Plugin');
        $elementorProActive = class_exists('ElementorPro\Plugin');
        $wpformsActive      = class_exists('WPForms\WPForms') || class_exists('WPForms_Lite') || function_exists('wpforms');

        include dirname(__DIR__, 2) . '/templates/dashboard.php';
    }

    /**
     * Render Connections View.
     */
    public function renderConnections(): void
    {
        $this->checkPermissions();
        $connections = $this->connectionRepository->findAll();
        $clientId     = $this->settingsController->getClientId();
        $clientSecret = $this->settingsController->getClientSecret();
        $redirectUrl  = $this->oauthManagerRedirectUriHelper();

        include dirname(__DIR__, 2) . '/templates/connections.php';
    }

    /**
     * Render Activity Logs View.
     */
    public function renderLogs(): void
    {
        $this->checkPermissions();
        $page    = isset($_GET['paged']) ? max(1, (int)$_GET['paged']) : 1;
        $limit   = 20;
        $offset  = ($page - 1) * $limit;
        
        $logs       = $this->logRepository->findAll($limit, $offset);
        $totalLogs  = $this->logRepository->countAll();
        $totalPages = (int)ceil($totalLogs / $limit);

        include dirname(__DIR__, 2) . '/templates/logs.php';
    }

    /**
     * Render Retry Queue View.
     */
    public function renderQueue(): void
    {
        $this->checkPermissions();
        global $wpdb;
        $queueTable = $wpdb->prefix . 'oneclickformsync_queue';
        $rows = $wpdb->get_results("SELECT * FROM {$queueTable} ORDER BY next_attempt_at ASC", ARRAY_A);
        
        $queueItems = [];
        $submissionIds = [];
        foreach ($rows as $row) {
            $item = new \OneClickFormSync\Queue\QueueItem($row);
            $queueItems[] = $item;
            $payload = $item->getPayload();
            if (isset($payload['submission_id'])) {
                $submissionIds[] = $payload['submission_id'];
            }
        }

        $relatedLogs = [];
        if (!empty($submissionIds)) {
            $logsTable = $wpdb->prefix . 'oneclickformsync_logs';
            $placeholders = implode(',', array_fill(0, count($submissionIds), '%s'));
            $logRows = $wpdb->get_results(
                $wpdb->prepare("SELECT * FROM {$logsTable} WHERE submission_id IN ($placeholders) ORDER BY created_at DESC", ...$submissionIds),
                ARRAY_A
            );
            foreach ($logRows as $logRow) {
                $relatedLogs[$logRow['submission_id']][] = $logRow;
            }
        }

        include dirname(__DIR__, 2) . '/templates/queue.php';
    }

    /**
     * Render Settings View.
     */
    public function renderSettings(): void
    {
        $this->checkPermissions();
        $clientId             = $this->settingsController->getClientId();
        $clientSecret         = $this->settingsController->getClientSecret();
        $enabledFormProviders = $this->settingsController->getEnabledFormProviders();
        $redirectUrl          = $this->oauthManagerRedirectUriHelper();

        $elementorProActive = class_exists('ElementorPro\Plugin') || defined('ELEMENTOR_PRO_VERSION');
        $wpformsActive      = class_exists('WPForms\WPForms') || class_exists('WPForms_Lite') || function_exists('wpforms');
        $forminatorActive   = class_exists('Forminator') || class_exists('Forminator_API') || function_exists('forminator');

        include dirname(__DIR__, 2) . '/templates/settings.php';
    }

    /**
     * Render Setup Guide View.
     */
    public function renderGuide(): void
    {
        $this->checkPermissions();
        $redirectUrl = $this->oauthManagerRedirectUriHelper();
        include dirname(__DIR__, 2) . '/templates/guide.php';
    }

    /**
     * Render System Status View.
     */
    public function renderStatus(): void
    {
        $this->checkPermissions();
        $checker = new RequirementsChecker();
        $checker->check();
        $errors = $checker->getErrors();

        $phpVersion = PHP_VERSION;
        global $wp_version;
        $wpVersion = $wp_version;
        $opensslActive = extension_loaded('openssl');
        $sodiumActive  = extension_loaded('sodium');
        $elementorActive = class_exists('Elementor\Plugin');
        $elementorProActive = class_exists('ElementorPro\Plugin');

        include dirname(__DIR__, 2) . '/templates/status.php';
    }

    /**
     * Render Setup Wizard View.
     */
    public function renderWizard(): void
    {
        $this->checkPermissions();
        $connections          = $this->connectionRepository->findAll();
        $clientId             = $this->settingsController->getClientId();
        $clientSecret         = $this->settingsController->getClientSecret();
        $enabledFormProviders = $this->settingsController->getEnabledFormProviders();
        $redirectUrl          = $this->oauthManagerRedirectUriHelper();

        $elementorProActive = class_exists('ElementorPro\Plugin') || defined('ELEMENTOR_PRO_VERSION');
        $wpformsActive      = class_exists('WPForms\WPForms') || class_exists('WPForms_Lite') || function_exists('wpforms');

        include dirname(__DIR__, 2) . '/templates/wizard.php';
    }

    /**
     * Render Submissions View.
     */
    public function renderSubmissions(): void
    {
        $this->checkPermissions();
        global $wpdb;
        $logsTable = $wpdb->prefix . 'oneclickformsync_logs';
        
        $rows = $wpdb->get_results(
            "SELECT l1.* FROM {$logsTable} l1 
             INNER JOIN (
                 SELECT MAX(id) as max_id 
                 FROM {$logsTable} 
                 GROUP BY submission_id
             ) l2 ON l1.id = l2.max_id 
             ORDER BY l1.id DESC 
             LIMIT 50",
            ARRAY_A
        );

        $submissions = [];
        foreach ($rows as $row) {
            $submissions[] = new \OneClickFormSync\Logging\LogEntry($row);
        }

        include dirname(__DIR__, 2) . '/templates/submissions.php';
    }

    /**
     * Helper to get redirect URL.
     */
    private function oauthManagerRedirectUriHelper(): string
    {
        return admin_url('admin-post.php?action=oneclickformsync_oauth_callback');
    }

    /**
     * AJAX handler to toggle form provider on/off in real-time.
     *
     * @return void
     */
    public function handleToggleProviderAjax(): void
    {
        $nonce = sanitize_text_field($_POST['nonce'] ?? '');
        if (!wp_verify_nonce($nonce, 'oneclickformsync_toggle_provider_ajax_nonce')) {
            wp_send_json_error(['message' => 'Invalid nonce']);
        }

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Permission denied']);
        }

        $provider = sanitize_text_field($_POST['provider'] ?? '');
        $enabled  = isset($_POST['enabled']) && ($_POST['enabled'] === 'true' || $_POST['enabled'] === '1');

        if (empty($provider)) {
            wp_send_json_error(['message' => 'Invalid provider']);
        }

        $currentEnabled = $this->settingsController->getEnabledFormProviders();

        if ($enabled) {
            if (!in_array($provider, $currentEnabled, true)) {
                $currentEnabled[] = $provider;
            }
        } else {
            $currentEnabled = array_values(array_filter($currentEnabled, function ($p) use ($provider) {
                return $p !== $provider;
            }));
        }

        update_option(SettingsController::ENABLED_PROVIDERS_OPTION, $currentEnabled);

        wp_send_json_success(['enabled_providers' => $currentEnabled]);
    }
}
