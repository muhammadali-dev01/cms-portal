<?php

namespace App\Services\Installer;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class DatabaseInstaller
{
    /**
     * @param array<string, mixed> $data
     */
    public function configure(array $data): string
    {
        $connection = (string) $data['db_connection'];

        config([
            'database.default' => $connection,
            "database.connections.{$connection}.host" => $data['db_host'],
            "database.connections.{$connection}.port" => (string) $data['db_port'],
            "database.connections.{$connection}.database" => $data['db_database'],
            "database.connections.{$connection}.username" => $data['db_username'],
            "database.connections.{$connection}.password" => $data['db_password'] ?? '',
        ]);

        DB::purge($connection);
        DB::reconnect($connection);

        return $connection;
    }

    public function migrate(string $connection): void
    {
        Artisan::call('migrate', [
            '--database' => $connection,
            '--force' => true,
        ]);
    }

    public function assertRequiredTables(string $connection): void
    {
        $requiredTables = (array) config('installer.database.required_tables', []);
        $schema = Schema::connection($connection);
        $missingTables = [];

        foreach ($requiredTables as $table) {
            if (! $schema->hasTable($table)) {
                $missingTables[] = $table;
            }
        }

        if ($missingTables !== []) {
            throw new RuntimeException('The installer could not find the expected tables after migration: '.implode(', ', $missingTables).'.');
        }
    }
}
