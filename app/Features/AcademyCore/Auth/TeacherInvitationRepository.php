<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Auth;

use PDO;

final class TeacherInvitationRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function create(string $email, string $subject, string $grade, string $token, int $adminId): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO teacher_invitations (email, subject, grade_label, token_hash, expires_at, created_by)
             VALUES (:email, :subject, :grade, :token_hash, DATE_ADD(UTC_TIMESTAMP(), INTERVAL 1 HOUR), :admin_id)'
        );
        $statement->execute([
            'email' => $email,
            'subject' => $subject,
            'grade' => $grade,
            'token_hash' => hash('sha256', $token),
            'admin_id' => $adminId,
        ]);
    }

    /** @return array<string, mixed>|null */
    public function findActive(string $token): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, email, subject, grade_label FROM teacher_invitations
             WHERE token_hash = :token_hash AND accepted_at IS NULL AND expires_at > UTC_TIMESTAMP()
             LIMIT 1'
        );
        $statement->execute(['token_hash' => hash('sha256', $token)]);
        $invite = $statement->fetch();

        return is_array($invite) ? $invite : null;
    }

    public function accept(int $id): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE teacher_invitations SET accepted_at = UTC_TIMESTAMP()
             WHERE id = :id AND accepted_at IS NULL AND expires_at > UTC_TIMESTAMP()'
        );
        $statement->execute(['id' => $id]);
    }
}
