<?php
declare(strict_types=1);


namespace OneClickFormSync\Google;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Core\ServiceProvider;
use OneClickFormSync\Google\OAuth\OAuthManager;
use OneClickFormSync\Google\OAuth\OAuthStateManager;
use OneClickFormSync\Google\OAuth\OAuthCallbackController;
use OneClickFormSync\Google\Sheets\GoogleSheetsClient;
use OneClickFormSync\Contracts\SheetsClientInterface;
use OneClickFormSync\Contracts\ConnectionRepositoryInterface;

/**
 * Service provider for Google API and OAuth handlers.
 */
class GoogleServiceProvider extends ServiceProvider
{
    /**
     * @inheritDoc
     */
    public function register(): void
    {
        $this->container->set(OAuthStateManager::class, function () {
            return new OAuthStateManager();
        });

        $this->container->set(OAuthManager::class, function ($c) {
            return new OAuthManager($c->get(ConnectionRepositoryInterface::class));
        });

        $this->container->set(OAuthCallbackController::class, function ($c) {
            return new OAuthCallbackController(
                $c->get(OAuthManager::class),
                $c->get(OAuthStateManager::class),
                $c->get(ConnectionRepositoryInterface::class)
            );
        });

        $this->container->set(SheetsClientInterface::class, function ($c) {
            return new GoogleSheetsClient(
                $c->get(OAuthManager::class),
                $c->get(ConnectionRepositoryInterface::class)
            );
        });
    }

    /**
     * @inheritDoc
     */
    public function boot(): void
    {
        // Hook OAuth Callback endpoint.
        add_action('admin_post_oneclickformsync_oauth_callback', function () {
            $this->container->get(OAuthCallbackController::class)->handleCallback();
        });
    }
}
