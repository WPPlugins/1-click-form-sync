<?php
declare(strict_types=1);


namespace OneClickFormSync\Core;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Base ServiceProvider class that all modules extend to register and boot their services.
 */
abstract class ServiceProvider
{
    /**
     * @var Container The service container instance.
     */
    protected Container $container;

    /**
     * ServiceProvider constructor.
     *
     * @param Container $container
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * Register services, repositories, and bindings in the container.
     *
     * @return void
     */
    abstract public function register(): void;

    /**
     * Boot features, setup actions, hooks, and loaders.
     *
     * @return void
     */
    abstract public function boot(): void;
}
