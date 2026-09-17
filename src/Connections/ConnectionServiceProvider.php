<?php
declare(strict_types=1);


namespace OneClickFormSync\Connections;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Core\ServiceProvider;
use OneClickFormSync\Contracts\EncryptionInterface;
use OneClickFormSync\Security\CredentialEncryption;
use OneClickFormSync\Contracts\ConnectionRepositoryInterface;

/**
 * Registers connection infrastructure.
 */
class ConnectionServiceProvider extends ServiceProvider
{
    /**
     * @inheritDoc
     */
    public function register(): void
    {
        $this->container->set(EncryptionInterface::class, function () {
            return new CredentialEncryption();
        });

        $this->container->set(ConnectionRepositoryInterface::class, function ($c) {
            return new ConnectionRepository($c->get(EncryptionInterface::class));
        });
    }

    /**
     * @inheritDoc
     */
    public function boot(): void
    {
        // Connection module does not hook into WordPress lifecycle on boot.
    }
}
