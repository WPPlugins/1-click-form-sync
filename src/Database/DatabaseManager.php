<?php
declare(strict_types=1);


namespace OneClickFormSync\Database;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Coordinate database operations, schema creation, and migrations.
 */
class DatabaseManager
{
    /**
     * @var SchemaManager
     */
    private SchemaManager $schemaManager;

    /**
     * @var MigrationManager
     */
    private MigrationManager $migrationManager;

    /**
     * DatabaseManager constructor.
     *
     * @param SchemaManager|null $schemaManager
     * @param MigrationManager|null $migrationManager
     */
    public function __construct(?SchemaManager $schemaManager = null, ?MigrationManager $migrationManager = null)
    {
        $this->schemaManager = $schemaManager ?? new SchemaManager();
        $this->migrationManager = $migrationManager ?? new MigrationManager();
    }

    /**
     * Run table installation/migration procedures.
     *
     * @return void
     */
    public function install(): void
    {
        if ($this->migrationManager->needsMigration()) {
            $this->migrationManager->migrate($this->schemaManager);
        }
    }
}
