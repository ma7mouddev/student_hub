<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Database\Connection;
use App\Core\Support\Config;

final class AuditLogger
{
    public static function ipHash(): string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $pepper = (string) Config::get('security.ip_pepper', '');

        return hash('sha256', $ip . '|' . $pepper);
    }

    public static function log(?int $adminId, string $action, ?string $subject = null): void
    {
        try {
            $statement = Connection::get()->prepare(
                'INSERT INTO activity_logs (admin_id, action, subject, ip_hash)
                 VALUES (:admin_id, :action, :subject, :ip_hash)'
            );
            $statement->execute([
                'admin_id' => $adminId,
                'action' => mb_substr($action, 0, 60, 'UTF-8'),
                'subject' => $subject !== null ? mb_substr($subject, 0, 200, 'UTF-8') : null,
                'ip_hash' => self::ipHash(),
            ]);
        } catch (\Throwable $exception) {
            error_log('Audit log write failed: ' . $exception->getMessage());
        }
    }
}
