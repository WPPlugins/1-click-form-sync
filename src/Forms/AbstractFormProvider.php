<?php
declare(strict_types=1);


namespace OneClickFormSync\Forms;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Contracts\FormProviderInterface;

/**
 * Base abstract class for form providers.
 */
abstract class AbstractFormProvider implements FormProviderInterface
{
    /**
     * @inheritDoc
     */
    abstract public function getId(): string;

    /**
     * @inheritDoc
     */
    abstract public function getName(): string;

    /**
     * @inheritDoc
     */
    abstract public function isAvailable(): bool;

    /**
     * @inheritDoc
     */
    abstract public function register(): void;
}
