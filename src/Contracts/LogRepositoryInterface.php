<?php
declare(strict_types=1);


namespace OneClickFormSync\Contracts;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Logging\LogEntry;

/**
 * Interface for LogRepository.
 */
interface LogRepositoryInterface
{
    /**
     * Save a log entry.
     *
     * @param LogEntry $entry
     * @return bool True on success.
     */
    public function save(LogEntry $entry): bool;

    /**
     * Retrieve all log entries with pagination.
     *
     * @param int $limit
     * @param int $offset
     * @return LogEntry[]
     */
    public function findAll(int $limit = 50, int $offset = 0): array;

    /**
     * Count total log entries.
     *
     * @return int
     */
    public function countAll(): int;

    /**
     * Clear log entries older than the retention budget.
     *
     * @param int $daysRetention Number of days of logs to preserve.
     * @return int Number of rows deleted.
     */
    public function clearOldLogs(int $daysRetention): int;

    /**
     * Clear all log entries.
     *
     * @return bool
     */
    public function clearAll(): bool;
}
