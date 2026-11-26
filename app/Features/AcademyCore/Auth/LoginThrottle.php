<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Auth;

use App\Core\Support\Config;
use PDO;

final class LoginThrottle
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function isBlocked(string $email, string $ipHash): bool
    {
        $window = max(1, (int) Config::get('security.login_window_minutes', 15));
        $maxAttempts = max(1, (int) Config::get('security.login_max_attempts', 5));
        $cutoff = gmdate('Y-m-d H:i:s', time() - ($window * 60));

        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM login_attempts
             WHERE succeeded = 0 AND attempted_at >= :cutoff AND (email = :email OR ip_hash = :ip_hash)'
        );
        $statement->execute([
            'cutoff' => $cutoff,
            'email' => $email,
            'ip_hash' => $ipHash,
        ]);

        return (int) $statement->fetchColumn() >= $maxAttempts;
    }

    public function record(string $email, string $ipHash, bool $succeeded): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO login_attempts (email, ip_hash, succeeded) VALUES (:email, :ip_hash, :succeeded)'
        );
        $statement->execute([
            'email' => mb_substr($email, 0, 190, 'UTF-8'),
            'ip_hash' => $ipHash,
            'succeeded' => $succeeded ? 1 : 0,
        ]);

        if ($succeeded) {
            $clear = $this->pdo->prepare(
                'DELETE FROM login_attempts WHERE succeeded = 0 AND (email = :email OR ip_hash = :ip_hash)'
            );
            $clear->execute(['email' => $email, 'ip_hash' => $ipHash]);
        }

        if (random_int(1, 100) === 1) {
            $this->pdo->exec('DELETE FROM login_attempts WHERE attempted_at < (UTC_TIMESTAMP() - INTERVAL 2 DAY)');
        }
    }
}
