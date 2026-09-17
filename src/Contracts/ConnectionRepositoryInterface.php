<?php
declare(strict_types=1);


namespace OneClickFormSync\Contracts;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Connections\Connection;

/**
 * Interface for ConnectionRepository.
 */
interface ConnectionRepositoryInterface
{
    /**
     * Find a connection by its ID.
     *
     * @param string $id Connection ID.
     * @return Connection|null The Connection object, or null if not found.
     */
    public function find(string $id): ?Connection;

    /**
     * Get all connections.
     *
     * @return Connection[] Array of Connection objects.
     */
    public function findAll(): array;

    /**
     * Save (insert or update) a connection.
     *
     * @param Connection $connection
     * @return bool True on success, false on failure.
     */
    public function save(Connection $connection): bool;

    /**
     * Delete a connection by its ID.
     *
     * @param string $id
     * @return bool True on success, false on failure.
     */
    public function delete(string $id): bool;
}
