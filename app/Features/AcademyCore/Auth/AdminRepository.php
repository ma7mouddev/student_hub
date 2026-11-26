<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Auth;

use PDO;

final class AdminRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return array<string, mixed>|null */
    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, email, password_hash, role, status, must_change_password, last_login_at
             FROM admins WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $admin = $statement->fetch();

        return is_array($admin) ? $admin : null;
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, email, password_hash, role, status, must_change_password, last_login_at
             FROM admins WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $admin = $statement->fetch();

        return is_array($admin) ? $admin : null;
    }

    public function updateLastLogin(int $id): void
    {
        $statement = $this->pdo->prepare('UPDATE admins SET last_login_at = UTC_TIMESTAMP() WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    public function updatePassword(int $id, string $hash): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE admins SET password_hash = :hash, must_change_password = 0 WHERE id = :id'
        );
        $statement->execute(['hash' => $hash, 'id' => $id]);
    }

    public function updateHash(int $id, string $hash): void
    {
        $statement = $this->pdo->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
        $statement->execute(['hash' => $hash, 'id' => $id]);
    }

    /** @return array<string, mixed> */
    public function createTeacher(string $email, string $passwordHash): array
    {
        $name = strstr($email, '@', true) ?: $email;
        $statement = $this->pdo->prepare(
            "INSERT INTO admins (name, email, password_hash, role, status, must_change_password)
             VALUES (:name, :email, :password_hash, 'teacher', 'active', 0)"
        );
        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
        ]);

        return $this->findById((int) $this->pdo->lastInsertId()) ?? throw new \RuntimeException('Teacher account was not created.');
    }
}
