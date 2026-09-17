<?php
declare(strict_types=1);


namespace OneClickFormSync\Mapping;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Forms\DTO\NormalizedSubmission;

/**
 * Interface that all mapping strategy classes must implement.
 */
interface MappingInterface
{
    /**
     * Map a normalized submission into an associative array of spreadsheet columns.
     *
     * @param NormalizedSubmission $submission
     * @param array $mappingSettings Form mapping configuration.
     * @return array Map of Column Name => Sanitized Cell Value.
     */
    public function map(NormalizedSubmission $submission, array $mappingSettings): array;
}
