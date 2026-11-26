<?php

declare(strict_types=1);

namespace App\Core\Support;

final class Str
{
    public static function slug(string $value, string $fallback = 'entry'): string
    {
        $value = mb_strtolower(trim($value), 'UTF-8');
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        $value = trim($value, '-');
        $value = preg_replace('/-+/', '-', $value) ?? '';

        if ($value === '') {
            return $fallback;
        }

        return mb_substr($value, 0, 180, 'UTF-8');
    }

    public static function limit(string $value, int $length, string $suffix = '…'): string
    {
        $value = trim($value);
        if (mb_strlen($value, 'UTF-8') <= $length) {
            return $value;
        }

        return rtrim(mb_substr($value, 0, max(1, $length - 1), 'UTF-8')) . $suffix;
    }

    public static function normalizeWhitespace(string $value): string
    {
        $value = str_replace(["\r\n", "\r"], "\n", $value);
        $value = preg_replace('/[ \t]+/u', ' ', $value) ?? $value;
        $value = preg_replace('/\n{3,}/u', "\n\n", $value) ?? $value;

        return trim($value);
    }
}
