<?php

declare(strict_types=1);

namespace App\Core\Database;

use App\Core\Support\Config;
use App\Core\Support\SetupException;
use PDO;
use PDOException;

final class Connection
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $database = Config::get('database', []);
        $host = (string) ($database['host'] ?? '127.0.0.1');
        $port = (int) ($database['port'] ?? 3306);
        $name = (string) ($database['database'] ?? '');
        $user = (string) ($database['user'] ?? '');
        $password = (string) ($database['password'] ?? '');
        $charset = (string) ($database['charset'] ?? 'utf8mb4');

        if ($name === '' || $user === '') {
            throw new SetupException('Database settings are incomplete. Check config/database.php.');
        }

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $name, $charset);

        try {
            self::$pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_STRINGIFY_FETCHES => false,
            ]);
            self::$pdo->exec("SET time_zone = '+00:00'");
        } catch (PDOException $exception) {
            // The full technical message goes to storage/logs only. The visitor
            // sees the friendly setup page instead of connection details.
            error_log('Database connection failed: ' . $exception->getMessage());
            throw new SetupException(
                'Could not connect to the database. Start MySQL in XAMPP and import the SQL files in database/.',
                0,
                $exception
            );
        }

        return self::$pdo;
    }

    public static function reset(): void
    {
        self::$pdo = null;
    }
}
