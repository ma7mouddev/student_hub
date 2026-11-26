<?php

declare(strict_types=1);

namespace App\Shared\Localization;

final class Translator
{
    private static string $locale = 'ar';
    private static string $fallback = 'ar';

    /** @var array<string, string> */
    private static array $messages = [];

    /** @var array<string, string> */
    private static array $fallbackMessages = [];

    /** @param list<string> $locales */
    public static function boot(array $locales, string $default, string $current): void
    {
        $default = in_array($default, $locales, true) ? $default : ($locales[0] ?? 'ar');
        self::$fallback = $default;
        self::$locale = in_array($current, $locales, true) ? $current : $default;

        self::$fallbackMessages = self::loadMessages($default);
        self::$messages = self::$locale === $default
            ? self::$fallbackMessages
            : self::loadMessages(self::$locale);
    }

    public static function locale(): string
    {
        return self::$locale;
    }

    public static function direction(): string
    {
        return self::$locale === 'ar' ? 'rtl' : 'ltr';
    }

    /** @param array<string, string|int> $params */
    public static function t(string $key, array $params = []): string
    {
        $value = self::$messages[$key] ?? self::$fallbackMessages[$key] ?? $key;

        foreach ($params as $name => $replacement) {
            $value = str_replace(':' . $name, (string) $replacement, $value);
        }

        return $value;
    }

    /** @return array<string, string> */
    private static function loadMessages(string $locale): array
    {
        $path = APP_ROOT . '/app/Shared/Localization/locales/' . $locale . '.php';
        if (!is_file($path)) {
            return [];
        }

        $messages = require $path;

        return is_array($messages) ? $messages : [];
    }
}
