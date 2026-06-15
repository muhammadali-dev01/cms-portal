<?php

namespace App\Services\Installer;

use InvalidArgumentException;
use PDO;
use PDOException;
use RuntimeException;

class DatabaseVerifier
{
    /**
     * @param array<string, mixed> $data
     */
    public function verify(array $data): void
    {
        $driver = (string) ($data['db_connection'] ?? '');

        if (! in_array($driver, config('installer.database.drivers', ['mysql', 'mariadb']), true)) {
            throw new InvalidArgumentException('Unsupported database driver selected.');
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;charset=utf8mb4',
            $data['db_host'],
            $data['db_port']
        );

        try {
            $pdo = new PDO($dsn, (string) $data['db_username'], (string) ($data['db_password'] ?? ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            $database = str_replace('`', '``', (string) $data['db_database']);

            if (! empty($data['create_database'])) {
                $this->createDatabase($pdo, $database);
            }

            try {
                $pdo->exec("USE `{$database}`");
            } catch (PDOException $exception) {
                if ((int) $exception->getCode() === 1049) {
                    $this->createDatabase($pdo, $database);
                    $pdo->exec("USE `{$database}`");
                } else {
                    throw $exception;
                }
            }

            $pdo->query('SELECT 1');
        } catch (PDOException $exception) {
            throw new RuntimeException('Unable to connect to the selected database server.', 0, $exception);
        }
    }

    private function createDatabase(PDO $pdo, string $database): void
    {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
}
