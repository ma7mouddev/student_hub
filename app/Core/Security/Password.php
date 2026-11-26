<?php

declare(strict_types=1);

namespace App\Core\Security;

final class Password
{
    private const ALGORITHM = PASSWORD_ARGON2ID;

    public static function hash(string $password): string
    {
        return password_hash($password, self::ALGORITHM);
    }

    public static function verify(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function needsRehash(string $hash): bool
    {
        return password_needs_rehash($hash, self::ALGORITHM);
    }

    /** @return list<string> Translation keys describing failed rules. */
    public static function strengthErrors(string $password): array
    {
        $errors = [];
        $minimum = (int) \App\Core\Support\Config::get('security.password_min_length', 12);
        $maximum = (int) \App\Core\Support\Config::get('security.password_max_length', 200);

        if (mb_strlen($password, 'UTF-8') < $minimum) {
            $errors[] = 'validation.password.min';
        }
        if (mb_strlen($password, 'UTF-8') > $maximum) {
            $errors[] = 'validation.password.max';
        }
        if (!preg_match('/\p{L}/u', $password)) {
            $errors[] = 'validation.password.letter';
        }
        if (!preg_match('/\d/', $password)) {
            $errors[] = 'validation.password.number';
        }

        return $errors;
    }
}
