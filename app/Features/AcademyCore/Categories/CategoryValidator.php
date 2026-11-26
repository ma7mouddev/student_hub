<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Categories;

use App\Core\Support\Str;

final class CategoryValidator
{
    public function __construct(private readonly CategoryRepository $categories)
    {
    }

    /**
     * @param array<string, mixed> $input
     * @return array{data: array<string, mixed>, errors: array<string, string>}
     */
    public function validate(array $input, int $exceptId = 0): array
    {
        $data = [
            'name_ar' => trim((string) ($input['name_ar'] ?? '')),
            'name_en' => trim((string) ($input['name_en'] ?? '')),
            'slug' => mb_strtolower(trim((string) ($input['slug'] ?? '')), 'UTF-8'),
            'description_ar' => trim((string) ($input['description_ar'] ?? '')),
            'description_en' => trim((string) ($input['description_en'] ?? '')),
            'accent' => (string) ($input['accent'] ?? 'gold'),
            'status' => (string) ($input['status'] ?? 'active'),
            'sort_order' => trim((string) ($input['sort_order'] ?? '0')),
        ];

        if ($data['slug'] === '') {
            $data['slug'] = Str::slug($data['name_en'], 'category');
        }

        $errors = [];
        $this->textRule($errors, 'name_ar', $data['name_ar'], 2, 120);
        $this->textRule($errors, 'name_en', $data['name_en'], 2, 120);
        $this->textRule($errors, 'description_ar', $data['description_ar'], 0, 500);
        $this->textRule($errors, 'description_en', $data['description_en'], 0, 500);

        if ($data['slug'] === '' || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $data['slug'])) {
            $errors['slug'] = t('validation.slug');
        } elseif (mb_strlen($data['slug'], 'UTF-8') > 140) {
            $errors['slug'] = t('validation.max', ['max' => 140]);
        } elseif ($this->categories->slugExists($data['slug'], $exceptId)) {
            $errors['slug'] = t('validation.slug_taken');
        }

        if (!in_array($data['accent'], ['gold', 'teal', 'sage'], true)) {
            $errors['accent'] = t('validation.choice');
            $data['accent'] = 'gold';
        }

        if (!in_array($data['status'], ['active', 'hidden'], true)) {
            $errors['status'] = t('validation.choice');
            $data['status'] = 'active';
        }

        $sortOrder = filter_var($data['sort_order'], FILTER_VALIDATE_INT);
        if ($sortOrder === false || $sortOrder < 0 || $sortOrder > 999) {
            $errors['sort_order'] = t('validation.range', ['min' => 0, 'max' => 999]);
            $sortOrder = 0;
        }
        $data['sort_order'] = (int) $sortOrder;

        return ['data' => $data, 'errors' => $errors];
    }

    /** @param array<string, string> $errors */
    private function textRule(array &$errors, string $field, string $value, int $min, int $max): void
    {
        if ($min > 0 && $value === '') {
            $errors[$field] = t('validation.required');
            return;
        }
        if ($value === '') {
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
