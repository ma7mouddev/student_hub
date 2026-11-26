<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Posts;

use PDO;

final class PostRepository
{
    private const SELECT_FIELDS = 'p.id, p.category_id, p.title_ar, p.title_en, p.slug, p.excerpt_ar, p.excerpt_en,
        p.body_ar, p.body_en, p.cover_key, p.reading_minutes, p.status, p.is_featured, p.published_at,
        p.created_at, p.updated_at,
        c.name_ar AS category_name_ar, c.name_en AS category_name_en, c.slug AS category_slug,
        c.accent AS category_accent';

    public function __construct(private readonly PDO $pdo)
    {
    }

    private static ?bool $hasCoverImageColumn = null;

    private function selectFields(): string
    {
        $coverImage = $this->hasCoverImageColumn() ? 'p.cover_image' : 'NULL AS cover_image';

        return str_replace('p.reading_minutes', $coverImage . ', p.reading_minutes', self::SELECT_FIELDS);
    }

    private function hasCoverImageColumn(): bool
    {
        if (self::$hasCoverImageColumn !== null) {
            return self::$hasCoverImageColumn;
        }

        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name AND COLUMN_NAME = :column_name'
        );
        $statement->execute(['table_name' => 'posts', 'column_name' => 'cover_image']);

        return self::$hasCoverImageColumn = (int) $statement->fetchColumn() > 0;
    }

    /**
     * @param array{category?: string, q?: string} $filters
     * @return list<array<string, mixed>>
     */
    public function published(array $filters, int $limit, int $offset): array
    {
        [$where, $params] = $this->publishedConditions($filters);
        $sql = 'SELECT ' . $this->selectFields() . '
                FROM posts p INNER JOIN categories c ON c.id = p.category_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY p.is_featured DESC, p.published_at DESC, p.id DESC
                LIMIT :limit OFFSET :offset';

        return $this->fetchPage($sql, $params, $limit, $offset);
    }

    /** @param array{category?: string, q?: string} $filters */
    public function countPublished(array $filters): int
    {
        [$where, $params] = $this->publishedConditions($filters);
        $sql = 'SELECT COUNT(*) FROM posts p INNER JOIN categories c ON c.id = p.category_id
                WHERE ' . implode(' AND ', $where);
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn();
    }

    /** @return array<string, mixed>|null */
    public function featured(): ?array
    {
        $statement = $this->pdo->query(
            "SELECT " . $this->selectFields() . "
             FROM posts p INNER JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published' AND p.published_at IS NOT NULL
               AND p.published_at <= UTC_TIMESTAMP() AND p.is_featured = 1 AND c.status = 'active'
             ORDER BY p.published_at DESC, p.id DESC LIMIT 1"
        );
        $post = $statement->fetch();

        if (!is_array($post)) {
            $statement = $this->pdo->query(
                "SELECT " . $this->selectFields() . "
                 FROM posts p INNER JOIN categories c ON c.id = p.category_id
                 WHERE p.status = 'published' AND p.published_at IS NOT NULL
                   AND p.published_at <= UTC_TIMESTAMP() AND c.status = 'active'
                 ORDER BY p.published_at DESC, p.id DESC LIMIT 1"
            );
            $post = $statement->fetch();
        }

        return is_array($post) ? $post : null;
    }

    /** @return list<array<string, mixed>> */
    public function latest(int $limit): array
    {
        $statement = $this->pdo->prepare(
            "SELECT " . $this->selectFields() . "
             FROM posts p INNER JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published' AND p.published_at IS NOT NULL
               AND p.published_at <= UTC_TIMESTAMP() AND c.status = 'active'
             ORDER BY p.published_at DESC, p.id DESC LIMIT :limit"
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function findPublishedById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            "SELECT " . $this->selectFields() . "
             FROM posts p INNER JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id AND p.status = 'published' AND p.published_at IS NOT NULL
               AND p.published_at <= UTC_TIMESTAMP() AND c.status = 'active' LIMIT 1"
        );
        $statement->execute(['id' => $id]);
        $post = $statement->fetch();

        return is_array($post) ? $post : null;
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT ' . $this->selectFields() . '
             FROM posts p INNER JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $post = $statement->fetch();

        return is_array($post) ? $post : null;
    }

    /**
     * @param array{status?: string, category?: string, q?: string} $filters
     * @return list<array<string, mixed>>
     */
    public function adminList(array $filters, int $limit, int $offset): array
    {
        [$where, $params] = $this->adminConditions($filters);
        $sql = 'SELECT ' . $this->selectFields() . '
                FROM posts p INNER JOIN categories c ON c.id = p.category_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY p.created_at DESC, p.id DESC LIMIT :limit OFFSET :offset';

        return $this->fetchPage($sql, $params, $limit, $offset);
    }

    /** @param array{status?: string, category?: string, q?: string} $filters */
    public function countAdmin(array $filters): int
    {
        [$where, $params] = $this->adminConditions($filters);
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM posts p INNER JOIN categories c ON c.id = p.category_id
             WHERE ' . implode(' AND ', $where)
        );
        $statement->execute($params);

        return (int) $statement->fetchColumn();
    }

    /** @return list<array<string, mixed>> */
    public function related(int $categoryId, int $excludeId, int $limit = 3): array
    {
        $statement = $this->pdo->prepare(
            "SELECT " . $this->selectFields() . "
             FROM posts p INNER JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = :category_id AND p.id <> :exclude_id
               AND p.status = 'published' AND p.published_at IS NOT NULL
               AND p.published_at <= UTC_TIMESTAMP() AND c.status = 'active'
             ORDER BY p.published_at DESC, p.id DESC LIMIT :limit"
        );
        $statement->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $statement->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function slugExists(string $slug, int $exceptId = 0): bool
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM posts WHERE slug = :slug AND id <> :id');
        $statement->execute(['slug' => $slug, 'id' => $exceptId]);

        return (int) $statement->fetchColumn() > 0;
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        $hasCoverImage = $this->hasCoverImageColumn();
        $statement = $this->pdo->prepare(
            'INSERT INTO posts
                (category_id, title_ar, title_en, slug, excerpt_ar, excerpt_en, body_ar, body_en,
                 cover_key' . ($hasCoverImage ? ', cover_image' : '') . ', reading_minutes, status, is_featured, published_at)
             VALUES
                (:category_id, :title_ar, :title_en, :slug, :excerpt_ar, :excerpt_en, :body_ar, :body_en,
                 :cover_key' . ($hasCoverImage ? ', :cover_image' : '') . ', :reading_minutes, :status, :is_featured, :published_at)'
        );
        $params = [
            'category_id' => $data['category_id'],
            'title_ar' => $data['title_ar'],
            'title_en' => $data['title_en'],
            'slug' => $data['slug'],
            'excerpt_ar' => $data['excerpt_ar'],
            'excerpt_en' => $data['excerpt_en'],
            'body_ar' => $data['body_ar'],
            'body_en' => $data['body_en'],
            'cover_key' => $data['cover_key'],
            'reading_minutes' => $data['reading_minutes'],
            'status' => $data['status'],
            'is_featured' => $data['is_featured'],
            'published_at' => $data['published_at'],
        ];
        if ($hasCoverImage) {
            $params['cover_image'] = $data['cover_image'] !== '' ? $data['cover_image'] : null;
        }
        $statement->execute($params);

        return (int) $this->pdo->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public function update(int $id, array $data): bool
    {
        $hasCoverImage = $this->hasCoverImageColumn();
        $statement = $this->pdo->prepare(
            'UPDATE posts SET
                category_id = :category_id, title_ar = :title_ar, title_en = :title_en, slug = :slug,
                excerpt_ar = :excerpt_ar, excerpt_en = :excerpt_en, body_ar = :body_ar, body_en = :body_en,
                cover_key = :cover_key' . ($hasCoverImage ? ', cover_image = :cover_image' : '') . ', reading_minutes = :reading_minutes, status = :status,
                is_featured = :is_featured, published_at = :published_at, updated_at = UTC_TIMESTAMP()
             WHERE id = :id'
        );
        $params = [
            'category_id' => $data['category_id'],
            'title_ar' => $data['title_ar'],
            'title_en' => $data['title_en'],
            'slug' => $data['slug'],
            'excerpt_ar' => $data['excerpt_ar'],
            'excerpt_en' => $data['excerpt_en'],
            'body_ar' => $data['body_ar'],
            'body_en' => $data['body_en'],
            'cover_key' => $data['cover_key'],
            'reading_minutes' => $data['reading_minutes'],
            'status' => $data['status'],
            'is_featured' => $data['is_featured'],
            'published_at' => $data['published_at'],
            'id' => $id,
        ];
        if ($hasCoverImage) {
            $params['cover_image'] = $data['cover_image'] !== '' ? $data['cover_image'] : null;
        }
        $statement->execute($params);

        return true;
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM posts WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function countByStatus(string $status): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM posts WHERE status = :status');
        $statement->execute(['status' => $status]);

        return (int) $statement->fetchColumn();
    }

    /** @return list<array<string, mixed>> */
    public function recentForDashboard(int $limit): array
    {
        $statement = $this->pdo->prepare(
            'SELECT ' . $this->selectFields() . '
             FROM posts p INNER JOIN categories c ON c.id = p.category_id
             ORDER BY p.created_at DESC, p.id DESC LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * @param array{category?: string, q?: string} $filters
     * @return array{0: list<string>, 1: array<string, string>}
     */
    private function publishedConditions(array $filters): array
    {
        $where = [
            "p.status = 'published'",
            'p.published_at IS NOT NULL',
            'p.published_at <= UTC_TIMESTAMP()',
            "c.status = 'active'",
        ];
        $params = [];

        $category = trim((string) ($filters['category'] ?? ''));
        if ($category !== '') {
            $where[] = 'c.slug = :category_slug';
            $params['category_slug'] = $category;
        }

        $this->appendSearch($where, $params, (string) ($filters['q'] ?? ''));

        return [$where, $params];
    }

    /**
     * @param array{status?: string, category?: string, q?: string} $filters
     * @return array{0: list<string>, 1: array<string, string>}
     */
    private function adminConditions(array $filters): array
    {
        $where = ['1 = 1'];
        $params = [];

        $status = trim((string) ($filters['status'] ?? ''));
        if (in_array($status, ['published', 'draft'], true)) {
            $where[] = 'p.status = :status';
            $params['status'] = $status;
        }

        $category = trim((string) ($filters['category'] ?? ''));
        if ($category !== '') {
            $where[] = 'c.slug = :category_slug';
            $params['category_slug'] = $category;
        }

        $this->appendSearch($where, $params, (string) ($filters['q'] ?? ''));

        return [$where, $params];
    }

    /** @param list<string> $where @param array<string, string> $params */
    private function appendSearch(array &$where, array &$params, string $term): void
    {
        $term = mb_substr(trim($term), 0, 80, 'UTF-8');
        if ($term === '') {
            return;
        }

        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);
        $like = '%' . $escaped . '%';

        $where[] = "(p.title_ar LIKE :q1 ESCAPE '!' OR p.title_en LIKE :q2 ESCAPE '!'
                     OR p.excerpt_ar LIKE :q3 ESCAPE '!' OR p.excerpt_en LIKE :q4 ESCAPE '!')";
        $params['q1'] = $like;
        $params['q2'] = $like;
        $params['q3'] = $like;
        $params['q4'] = $like;
    }

    /**
     * @param array<string, string|int> $params
     * @return list<array<string, mixed>>
     */
    private function fetchPage(string $sql, array $params, int $limit, int $offset): array
    {
        $statement = $this->pdo->prepare($sql);

        foreach ($params as $key => $value) {
            $statement->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }

        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
