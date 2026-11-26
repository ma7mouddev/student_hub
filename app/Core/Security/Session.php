<?php

declare(strict_types=1);

namespace App\Core\Security;

final class Session
{
    /** @param array<string, mixed> $config */
    public static function start(array $config): bool
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return true;
        }

        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
        $idle = (int) ($config['idle_timeout'] ?? 1800);
        $absolute = (int) ($config['absolute_timeout'] ?? 28800);
        $savePath = (string) ($config['save_path'] ?? '');

        if ($savePath !== '') {
            $basePath = defined('APP_ROOT') ? APP_ROOT . DIRECTORY_SEPARATOR : '';
            $resolvedPath = $basePath . ltrim($savePath, '/\\');

            if (!is_dir($resolvedPath) && !@mkdir($resolvedPath, 0775, true) && !is_dir($resolvedPath)) {
                throw new \RuntimeException('The session storage directory could not be created.');
            }
            if (!is_writable($resolvedPath)) {
                throw new \RuntimeException('The session storage directory is not writable.');
            }

            session_save_path($resolvedPath);
        }

        session_name((string) ($config['name'] ?? 'slh_session'));
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => (string) ($config['cookie_path'] ?? '/'),
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Lax');
        ini_set('session.gc_maxlifetime', (string) max($idle, $absolute));

        session_start();

        $now = time();
        $createdAt = (int) ($_SESSION['_created_at'] ?? 0);
        $lastActivity = (int) ($_SESSION['_last_activity'] ?? 0);
        $expired = ($createdAt > 0 && ($now - $createdAt) > $absolute)
            || ($lastActivity > 0 && ($now - $lastActivity) > $idle);

        if ($expired) {
            $_SESSION = [];
            session_regenerate_id(true);
        }

        $_SESSION['_created_at'] = $expired || $createdAt === 0 ? $now : $createdAt;
        $_SESSION['_last_activity'] = $now;

        return !$expired;
    }

    public static function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
            $_SESSION['_created_at'] = time();
            $_SESSION['_last_activity'] = time();
        }
    }

    public static function destroy(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
    }
}
