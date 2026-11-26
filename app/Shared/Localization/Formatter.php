<?php

declare(strict_types=1);

namespace App\Shared\Localization;

use App\Core\Support\Config;
use DateTimeImmutable;
use DateTimeZone;

final class Formatter
{
    public static function date(string $utc): string
    {
        $date = self::toDisplay($utc);
        if ($date === null) {
            return $utc;
        }

        if (Translator::locale() === 'ar') {
            return $date->format('j') . ' ' . self::arabicMonth((int) $date->format('n')) . ' ' . $date->format('Y');
        }

        return $date->format('M j, Y');
    }

    public static function dateTime(string $utc): string
    {
        $date = self::toDisplay($utc);
        if ($date === null) {
            return $utc;
        }

        if (Translator::locale() === 'ar') {
            return $date->format('j') . ' ' . self::arabicMonth((int) $date->format('n')) . ' ' . $date->format('Y') . '، ' . $date->format('H:i');
        }

        return $date->format('M j, Y · H:i');
    }

    public static function number(int|float $value): string
    {
        return number_format($value, 0, '.', ',');
    }

    private static function toDisplay(string $utc): ?DateTimeImmutable
    {
        try {
            $date = new DateTimeImmutable($utc, new DateTimeZone('UTC'));
            $timezone = (string) Config::get('app.display_timezone', 'Africa/Cairo');

            return $date->setTimezone(new DateTimeZone($timezone));
        } catch (\Throwable) {
            return null;
        }
    }

    private static function arabicMonth(int $month): string
    {
        return [
            1 => 'يناير',
            2 => 'فبراير',
            3 => 'مارس',
            4 => 'أبريل',
            5 => 'مايو',
            6 => 'يونيو',
            7 => 'يوليو',
            8 => 'أغسطس',
            9 => 'سبتمبر',
            10 => 'أكتوبر',
            11 => 'نوفمبر',
            12 => 'ديسمبر',
        ][$month] ?? '';
    }
}
