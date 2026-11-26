<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Posts;

use App\Core\Support\Config;
use App\Core\Support\Str;
use App\Features\AcademyCore\Categories\CategoryRepository;

final class PostValidator
{
    public function __construct(
        private readonly PostRepository $posts,
        private readonly CategoryRepository $categories
    ) {
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string, mixed>|null $existing
     * @return array{data: array<string, mixed>, errors: array<string, string>}
     */
    public function validate(array $input, ?array $existing = null): array
    {
        $data = [
            'category_id' => trim((string) ($input['category_id'] ?? '')),
            'title_ar' => trim((string) ($input['title_ar'] ?? '')),
            'title_en' => trim((string) ($input['title_en'] ?? '')),
            'slug' => mb_strtolower(trim((string) ($input['slug'] ?? '')), 'UTF-8'),
            'excerpt_ar' => trim((string) ($input['excerpt_ar'] ?? '')),
            'excerpt_en' => trim((string) ($input['excerpt_en'] ?? '')),
            'body_ar' => Str::normalizeWhitespace((string) ($input['body_ar'] ?? '')),
            'body_en' => Str::normalizeWhitespace((string) ($input['body_en'] ?? '')),
            'cover_key' => (string) ($input['cover_key'] ?? ''),
            'cover_image' => is_array($existing) ? (string) ($existing['cover_image'] ?? '') : '',
            'cover_image_url' => trim((string) ($input['cover_image_url'] ?? '')),
            'reading_minutes' => trim((string) ($input['reading_minutes'] ?? '')),
            'status' => (string) ($input['status'] ?? 'draft'),
            'is_featured' => isset($input['is_featured']) && (string) $input['is_featured'] === '1' ? 1 : 0,
        ];

        if ($data['slug'] === '') {
            $data['slug'] = Str::slug($data['title_en'], 'post');
        }

        $errors = [];
        $this->textRule($errors, 'title_ar', $data['title_ar'], 3, 200);
        $this->textRule($errors, 'title_en', $data['title_en'], 3, 200);
        $this->textRule($errors, 'excerpt_ar', $data['excerpt_ar'], 10, 500);
        $this->textRule($errors, 'excerpt_en', $data['excerpt_en'], 10, 500);
        $this->textRule($errors, 'body_ar', $data['body_ar'], 50, 20000);
        $this->textRule($errors, 'body_en', $data['body_en'], 50, 20000);

        $categoryId = filter_var($data['category_id'], FILTER_VALIDATE_INT);
        $category = $categoryId !== false ? $this->categories->findById($categoryId) : null;
        if (!is_array($category)) {
            $errors['category_id'] = t('validation.category');
            $data['category_id'] = 0;
        } else {
            $data['category_id'] = $categoryId;
        }

        $covers = Config::get('media.covers', []);
        $coverKeys = is_array($covers) ? array_keys($covers) : [];
        if (!in_array($data['cover_key'], $coverKeys, true)) {
            $errors['cover_key'] = t('validation.choice');
            $data['cover_key'] = (string) Config::get('media.default_cover', 'books');
        }

        if ($data['cover_image_url'] !== '') {
            $url = filter_var($data['cover_image_url'], FILTER_VALIDATE_URL);
            if ($url === false || parse_url($data['cover_image_url'], PHP_URL_SCHEME) !== 'https') {
                $errors['cover_image'] = t('media.url_invalid');
            } elseif (mb_strlen($data['cover_image_url'], 'UTF-8') > 2048) {
                $errors['cover_image'] = t('validation.max', ['max' => 2048]);
            } else {
                $data['cover_image'] = $data['cover_image_url'];
            }
        }

        $readingMinutes = filter_var($data['reading_minutes'], FILTER_VALIDATE_INT);
        if ($readingMinutes === false || $readingMinutes < 1 || $readingMinutes > 60) {
            $errors['reading_minutes'] = t('validation.range', ['min' => 1, 'max' => 60]);
            $readingMinutes = 5;
        }
        $data['reading_minutes'] = (int) $readingMinutes;

        if (!in_array($data['status'], ['published', 'draft'], true)) {
            $errors['status'] = t('validation.choice');
            $data['status'] = 'draft';
        }

        if ($data['slug'] === '' || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $data['slug'])) {
            $errors['slug'] = t('validation.slug');
        } elseif (mb_strlen($data['slug'], 'UTF-8') > 180) {
            $errors['slug'] = t('validation.max', ['max' => 180]);
        } elseif ($this->posts->slugExists($data['slug'], (int) ($existing['id'] ?? 0))) {
            $errors['slug'] = t('validation.slug_taken');
        }

        if ($data['status'] === 'published') {
            $existingDate = is_array($existing) ? (string) ($existing['published_at'] ?? '') : '';
            $data['published_at'] = $existingDate !== '' ? $existingDate : gmdate('Y-m-d H:i:s');
        } else {
            $data['published_at'] = null;
        }

        return ['data' => $data, 'errors' => $errors];
    }

    /** @param array<string, string> $errors */
    private function textRule(array &$errors, string $field, string $value, int $min, int $max): void
    {
        if ($value === '') {
            $errors[$field] = t('validation.required');
            return;
        }

        $length = mb_strlen($value, 'UTF-8');
        if ($length < $min) {
            $errors[$field] = t('validation.min', ['min' => $min]);
        } elseif ($length > $max) {
            $errors[$field] = t('validation.max', ['max' => $max]);
        }
    }
}
