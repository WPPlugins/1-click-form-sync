<?php
declare(strict_types=1);


namespace OneClickFormSync\Contracts;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Interface for synchronization locking.
 */
interface LockInterface
{
    /**
     * Attempt to acquire a lock.
     *
     * @param string $key Unique identifier for the lock.
     * @param int $ttlSeconds Time-to-live in seconds.
     * @return bool True if lock acquired, false otherwise.
     */
    public function acquire(string $key, int $ttlSeconds = 30): bool;

    /**
     * Release a lock.
     *
     * @param string $key
     * @return void
     */
    public function release(string $key): void;
}
