<?php
declare(strict_types=1);


namespace OneClickFormSync\Admin;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Connections\Connection;
use OneClickFormSync\Contracts\ConnectionRepositoryInterface;
use OneClickFormSync\Google\OAuth\OAuthManager;
use OneClickFormSync\Google\OAuth\OAuthStateManager;
use OneClickFormSync\Contracts\SheetsClientInterface;

/**
 * Manages Connection flows: adding new, routing to OAuth consent screen, and deletion.
 */
class ConnectionController
{
    /**
     * @var ConnectionRepositoryInterface
     */
    private ConnectionRepositoryInterface $repository;

    /**
     * @var OAuthManager
     */
    private OAuthManager $oauthManager;

    /**
     * @var OAuthStateManager
     */
    private OAuthStateManager $stateManager;

    /**
     * @var SheetsClientInterface
     */
    private SheetsClientInterface $sheetsClient;

    /**
     * ConnectionController constructor.
     *
     * @param ConnectionRepositoryInterface $repository
     * @param OAuthManager $oauthManager
     * @param OAuthStateManager $stateManager
     * @param SheetsClientInterface $sheetsClient
     */
    public function __construct(
        ConnectionRepositoryInterface $repository,
        OAuthManager $oauthManager,
        OAuthStateManager $stateManager,
        SheetsClientInterface $sheetsClient
    ) {
        $this->repository     = $repository;
        $this->oauthManager   = $oauthManager;
        $this->stateManager   = $stateManager;
        $this->sheetsClient   = $sheetsClient;
    }

    /**
     * Process adding a new named connection, redirecting to Google Consent.
     *
     * @return void
     */
    public function handleAddConnection(): void
    {
        if (!isset($_POST['oneclickformsync_add_connection'])) {
            return;
        }

        // Verify CSRF.
        check_admin_referer('oneclickformsync_add_connection_action');

        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to perform this action.', '1-click-form-sync'), 403);
        }

        $name = sanitize_text_field($_POST['connection_name'] ?? '');
        if ($name === '') {
            $name = __('Google Connection', '1-click-form-sync');
        }

        $isProxy = !empty($_POST['oneclickformsync_connect_proxy']);

        if (!$isProxy) {
            $clientId     = get_option(SettingsController::CLIENT_ID_OPTION);
            $clientSecret = get_option(SettingsController::CLIENT_SECRET_OPTION);

            if (!$clientId || !$clientSecret) {
                wp_safe_redirect(
                    add_query_arg(
                        ['oneclickformsync_error' => 'missing_credentials'],
                        menu_page_url('1-click-form-sync-connections', false)
                    )
                );
                exit;
            }
        } else {
            $clientId     = '';
            $clientSecret = '';
        }

        $connectionId = function_exists('wp_generate_uuid4') ? wp_generate_uuid4() : uniqid('ocfs_', true);

        // Setup temporary connection entity.
        $connection = new Connection([
            'id'            => $connectionId,
            'name'          => $name,
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'owner_id'      => get_current_user_id(),
            'status'        => 'pending_auth',
        ]);

        $this->repository->save($connection);

        // Generate state token and forward to Google OAuth or Proxy.
        $state   = $this->stateManager->generateState($connectionId);
        
        if ($isProxy) {
            $authUrl = $this->oauthManager->getProxyAuthorizationUrl($state);
        } else {
            $authUrl = $this->oauthManager->getAuthorizationUrl($clientId, $state);
        }

        wp_redirect($authUrl);
        exit;
    }

    /**
     * Handle connection deletion / revocation.
     *
     * @return void
     */
    public function handleDeleteConnection(): void
    {
        if (!isset($_GET['oneclickformsync_delete_connection'])) {
            return;
        }

        $id = sanitize_text_field($_GET['oneclickformsync_delete_connection']);
        check_admin_referer('oneclickformsync_delete_connection_action_' . $id);

        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to perform this action.', '1-click-form-sync'), 403);
        }

        // Clear transient cache for this token.
        delete_transient('oneclickformsync_access_token_' . $id);

        // Delete from database.
        $this->repository->delete($id);

        wp_safe_redirect(
            add_query_arg(
                ['oneclickformsync_deleted' => '1'],
                menu_page_url('1-click-form-sync-connections', false)
            )
        );
        exit;
    }

    /**
     * Re-authorize an existing connection (same ID, so every form mapping keeps working).
     *
     * @return void
     */
    public function handleReconnect(): void
    {
        if (!isset($_GET['oneclickformsync_reconnect'])) {
            return;
        }

        $id = sanitize_text_field($_GET['oneclickformsync_reconnect']);
        check_admin_referer('oneclickformsync_reconnect_action_' . $id);

        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to perform this action.', '1-click-form-sync'), 403);
        }

        $connection = $this->repository->find($id);
        if (!$connection) {
            $this->redirectToConnections(['oneclickformsync_oauth_error' => 'connection_not_found']);
        }

        delete_transient('oneclickformsync_access_token_' . $id);
        $state = $this->stateManager->generateState($id);

        if ($connection->getClientId()) {
            // Custom credentials: use the current saved ones in case they were rotated.
            $clientId     = (string)get_option(SettingsController::CLIENT_ID_OPTION) ?: $connection->getClientId();
            $clientSecret = (string)get_option(SettingsController::CLIENT_SECRET_OPTION) ?: $connection->getClientSecret();
            $connection->setClientId($clientId);
            $connection->setClientSecret($clientSecret);
            $this->repository->save($connection);
            $authUrl = $this->oauthManager->getAuthorizationUrl($clientId, $state);
        } else {
            $authUrl = $this->oauthManager->getProxyAuthorizationUrl($state);
        }

        wp_redirect($authUrl);
        exit;
    }

    /**
     * Try to get a fresh access token with the stored refresh token, without leaving the page.
     *
     * @return void
     */
    public function handleRefreshToken(): void
    {
        if (!isset($_GET['oneclickformsync_refresh_connection'])) {
            return;
        }

        $id = sanitize_text_field($_GET['oneclickformsync_refresh_connection']);
        check_admin_referer('oneclickformsync_refresh_connection_action_' . $id);

        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to perform this action.', '1-click-form-sync'), 403);
        }

        $connection = $this->repository->find($id);
        if (!$connection) {
            $this->redirectToConnections(['oneclickformsync_oauth_error' => 'connection_not_found']);
        }

        delete_transient('oneclickformsync_access_token_' . $id);

        try {
            $this->oauthManager->refreshAccessToken($connection);
            $this->redirectToConnections(['oneclickformsync_refreshed' => '1']);
        } catch (\Exception $e) {
            $this->redirectToConnections([
                'oneclickformsync_refresh_failed' => '1',
                'oneclickformsync_oauth_msg'      => rawurlencode(substr($e->getMessage(), 0, 200)),
            ]);
        }
    }

    /**
     * @param array $args
     * @return never
     */
    private function redirectToConnections(array $args): void
    {
        wp_safe_redirect(add_query_arg($args, admin_url('admin.php?page=1-click-form-sync-connections')));
        exit;
    }

    /**
     * Test connection credentials.
     *
     * @param string $connectionId
     * @return bool
     */
    public function testConnection(string $connectionId): bool
    {
        return $this->sheetsClient->testConnection($connectionId);
    }
}
