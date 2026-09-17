<?php
declare(strict_types=1);


namespace OneClickFormSync\Contracts;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Queue\QueueItem;

/**
 * Interface for QueueRepository.
 */
interface QueueRepositoryInterface
{
    /**
     * Find a queue item by its database ID.
     *
     * @param int $id
     * @return QueueItem|null
     */
    public function find(int $id): ?QueueItem;

    /**
     * Find pending items that are ready for a retry attempt.
     *
     * @param int $limit Max number of items to load.
     * @return QueueItem[]
     */
    public function findPending(int $limit = 10): array;

    /**
     * Save (insert or update) a queue item.
     *
     * @param QueueItem $item
     * @return bool True on success.
     */
    public function save(QueueItem $item): bool;

    /**
     * Delete a queue item.
     *
     * @param int $id
     * @return bool True on success.
     */
    public function delete(int $id): bool;
}
