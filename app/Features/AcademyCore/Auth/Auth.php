<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Auth;

use App\Core\Database\Connection;
use App\Core\Security\AuditLogger;
use App\Core\Security\Csrf;
use App\Core\Security\Password;
use App\Core\Security\Session;
use App\Core\Support\Flash;
use App\Core\Support\Url;
use PDO;

final class Auth
{
    private const DUMMY_HASH = '$argon2id$v=19$m=65536,t=4,p=1$S29pZVY2VG4xMVc3OUlRTg$Asx/USoQnSd7v0pkhLeh5z6PJcPQSYf39/z0dx/WqLY';

    /** @var array<string, mixed>|null */
    private static ?array $user = null;

    private static bool $loaded = false;

    public static function attempt(string $email, string $password): string
    {
        $email = mb_strtolower(trim($email));
        $ipHash = AuditLogger::ipHash();
        $pdo = Connection::get();
        $throttle = new LoginThrottle($pdo);

        if ($throttle->isBlocked($email, $ipHash)) {
            AuditLogger::log(null, 'auth.failed');
            return 'throttled';
        }

        $repository = new AdminRepository($pdo);
        $admin = $repository->findByEmail($email);
        $hash = is_array($admin) && is_string($admin['password_hash'] ?? null)
            ? $admin['password_hash']
            : self::DUMMY_HASH;

        $valid = Password::verify($password, $hash);

        if (!is_array($admin) || $admin['status'] !== 'active' || !$valid) {
            $throttle->record($email, $ipHash, false);
            AuditLogger::log(null, 'auth.failed');
            return 'invalid';
        }

        $throttle->record($email, $ipHash, true);

        if (Password::needsRehash($hash)) {
            $repository->updateHash((int) $admin['id'], Password::hash($password));
        }

        self::login($admin, $repository);

        return 'ok';
    }

    /** @param array<string, mixed> $admin */
    public static function login(array $admin, ?AdminRepository $repository = null): void
    {
        Session::regenerate();
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_role'] = (string) $admin['role'];
        $_SESSION['auth_time'] = time();
        Csrf::rotate();

        $repository ??= new AdminRepository(Connection::get());
        $repository->updateLastLogin((int) $admin['id']);

        AuditLogger::log((int) $admin['id'], 'auth.login');

        self::$user = $admin;
        self::$loaded = true;
    }

    public static function check(): bool
    {
        return isset($_SESSION['admin_id']) && (int) $_SESSION['admin_id'] > 0;
    }

    /** @return array<string, mixed>|null */
    public static function user(): ?array
    {
        if (self::$loaded) {
            return self::$user;
        }
        self::$loaded = true;

        if (!self::check()) {
            return null;
        }

        $repository = new AdminRepository(Connection::get());
        $admin = $repository->findById((int) $_SESSION['admin_id']);

        if (!is_array($admin) || $admin['status'] !== 'active') {
            unset($_SESSION['admin_id'], $_SESSION['admin_role'], $_SESSION['auth_time']);
            Csrf::rotate();
            return null;
        }

        self::$user = $admin;

        return $admin;
    }

    public static function logout(bool $audit = true): void
    {
        if ($audit) {
            $admin = self::user();
            if (is_array($admin)) {
                AuditLogger::log((int) $admin['id'], 'auth.logout');
            }
        }

        self::$user = null;
        self::$loaded = true;
        Session::destroy();
    }

    /** @return array<string, mixed> */
    public static function requireAdmin(?string $role = null): array
    {
        if (!self::check()) {
            Flash::add('error', t('auth.required'));
            redirect('login.php');
        }

        $admin = self::user();

        if (!is_array($admin)) {
            Flash::add('error', t('auth.session_expired'));
            redirect('login.php');
        }

        if ($role !== null && (string) $admin['role'] !== $role) {
            abort(403);
        }

        if ((int) ($admin['must_change_password'] ?? 0) === 1
            && basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) !== 'password.php'
        ) {
            Flash::add('warning', t('auth.password_change_required'));
            redirect('admin/password.php', 303);
        }

        return $admin;
    }

    public static function isSuperAdmin(): bool
    {
        $admin = self::user();

        return is_array($admin) && $admin['role'] === 'super_admin';
    }

    public static function adminUrl(string $path = ''): string
    {
        return Url::to('admin/' . ltrim($path, '/'));
    }
}
