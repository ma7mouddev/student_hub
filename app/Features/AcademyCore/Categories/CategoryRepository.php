<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Categories;

use PDO;

final class CategoryRepository
{
    private const COLUMNS = 'id, name_ar, name_en, slug, description_ar, description_en, accent, status, sort_order, created_at, updated_at';

    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return list<array<string, mixed>> */
    public function activeWithPublishedCounts(): array
    {
        $statement = $this->pdo->query(
            'SELECT c.id, c.name_ar, c.name_en, c.slug, c.description_ar, c.description_en,
                c.accent, c.status, c.sort_order, c.created_at, c.updated_at,
                (SELECT COUNT(*) FROM posts p
                 WHERE p.category_id = c.id AND p.status = \'published\'
                   AND p.published_at IS NOT NULL AND p.published_at <= UTC_TIMESTAMP()) AS post_count
             FROM categories c
             WHERE c.status = \'active\'
             ORDER BY c.sort_order ASC, c.id ASC'
        );

        return $statement->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    public function allWithCounts(): array
    {
        $statement = $this->pdo->query(
            'SELECT c.id, c.name_ar, c.name_en, c.slug, c.description_ar, c.description_en,
                c.accent, c.status, c.sort_order, c.created_at, c.updated_at,
                (SELECT COUNT(*) FROM posts p WHERE p.category_id = c.id) AS post_count
             FROM categories c
             ORDER BY c.sort_order ASC, c.id ASC'
        );

        return $statement->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT ' . self::COLUMNS . ' FROM categories WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $category = $statement->fetch();

        return is_array($category) ? $category : null;
    }

    /** @return array<string, mixed>|null */
    public function findActiveBySlug(string $slug): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT ' . self::COLUMNS . " FROM categories WHERE slug = :slug AND status = 'active' LIMIT 1"
        );
        $statement->execute(['slug' => $slug]);
        $category = $statement->fetch();

        return is_array($category) ? $category : null;
    }

    public function slugExists(string $slug, int $exceptId = 0): bool
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM categories WHERE slug = :slug AND id <> :id');
        $statement->execute(['slug' => $slug, 'id' => $exceptId]);

        return (int) $statement->fetchColumn() > 0;
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO categories
                (name_ar, name_en, slug, description_ar, description_en, accent, status, sort_order)
             VALUES
                (:name_ar, :name_en, :slug, :description_ar, :description_en, :accent, :status, :sort_order)'
        );
        $statement->execute([
            'name_ar' => $data['name_ar'],
            'name_en' => $data['name_en'],
            'slug' => $data['slug'],
            'description_ar' => $data['description_ar'] !== '' ? $data['description_ar'] : null,
            'description_en' => $data['description_en'] !== '' ? $data['description_en'] : null,
            'accent' => $data['accent'],
            'status' => $data['status'],
            'sort_order' => $data['sort_order'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public function update(int $id, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE categories
             SET name_ar = :name_ar,
                 name_en = :name_en,
                 slug = :slug,
                 description_ar = :description_ar,
                 description_en = :description_en,
                 accent = :accent,
                 status = :status,
                 sort_order = :sort_order
             WHERE id = :id'
        );
        $statement->execute([
            'name_ar' => $data['name_ar'],
            'name_en' => $data['name_en'],
            'slug' => $data['slug'],
            'description_ar' => $data['description_ar'] !== '' ? $data['description_ar'] : null,
            'description_en' => $data['description_en'] !== '' ? $data['description_en'] : null,
            'accent' => $data['accent'],
            'status' => $data['status'],
            'sort_order' => $data['sort_order'],
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function countPosts(int $id): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM posts WHERE category_id = :id');
        $statement->execute(['id' => $id]);

        return (int) $statement->fetchColumn();
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    }
}
