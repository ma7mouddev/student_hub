<?php

declare(strict_types=1);

namespace App\Core\Support;

final class Config
{
    /** @var array<string, mixed> */
    private static array $items = [];

    public static function load(string $root): void
    {
        self::$items = [
            'app' => require $root . '/config/app.php',
            'database' => require $root . '/config/database.php',
            'security' => require $root . '/config/security.php',
            'media' => require $root . '/config/media.php',
        ];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::$items;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    /** @return array<string, mixed> */
    public static function all(): array
    {
        return self::$items;
    }
}
