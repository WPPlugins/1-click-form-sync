<?php
declare(strict_types=1);


namespace OneClickFormSync\Contracts;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Forms\DTO\NormalizedSubmission;

/**
 * Interface that all form providers must implement.
 */
interface FormProviderInterface
{
    /**
     * Get unique form provider ID (e.g. 'elementor').
     *
     * @return string
     */
    public function getId(): string;

    /**
     * Get human-readable name of the form provider.
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Check if the form provider plugin is active and available.
     *
     * @return bool
     */
    public function isAvailable(): bool;

    /**
     * Register hook listeners for the form plugin's submission events.
     *
     * @return void
     */
    public function register(): void;

    /**
     * Normalize a raw form submission into a unified NormalizedSubmission DTO.
     *
     * @param mixed $submission Raw form record or data.
     * @param array $settings Mapped configuration settings.
     * @return NormalizedSubmission
     */
    public function normalizeSubmission(
        mixed $submission,
        array $settings
    ): NormalizedSubmission;
}
