<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Activity;

use PDO;

final class ActivityRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return list<array<string, mixed>> */
    public function recent(int $limit = 8): array
    {
        $statement = $this->pdo->prepare(
            'SELECT a.id, a.action, a.subject, a.created_at, ad.name AS admin_name
             FROM activity_logs a
             LEFT JOIN admins ad ON ad.id = a.admin_id
             ORDER BY a.id DESC LIMIT :limit'
        );
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
