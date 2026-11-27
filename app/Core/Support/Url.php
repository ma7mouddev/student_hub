<?php

declare(strict_types=1);

namespace App\Core\Support;

use App\Core\Support\Config;

final class Url
{
    private static ?string $base = null;

    public static function base(): string
    {
        if (self::$base !== null) {
            return self::$base;
        }

        /*
         * The most reliable way to find the project URL under XAMPP is to
         * compare the real application folder with Apache's DocumentRoot.
         * Example:
         *   APP_ROOT      = C:\xampp\htdocs\Student_Learning_Hub
         *   DOCUMENT_ROOT = C:\xampp\htdocs
         *   base          = /Student_Learning_Hub
         *
         * This also works when Apache rewrites /posts.php to /public/posts.php,
         * so links never expose the internal /public folder.
         */
        $base = '';
        $documentRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));
        $appRoot = defined('APP_ROOT') ? realpath(APP_ROOT) : false;

        if ($documentRoot !== false && $appRoot !== false
            && str_starts_with(strtolower($appRoot), strtolower($documentRoot))
        ) {
            $base = str_replace('\\', '/', substr($appRoot, strlen($documentRoot)));
        }

        // Fallback for CLI tests or non-standard server setups.
        if ($base === '') {
            $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
            $scriptFile = (string) ($_SERVER['SCRIPT_FILENAME'] ?? '');

            if ($scriptFile !== '' && defined('PUBLIC_ROOT')) {
                $publicRoot = realpath(PUBLIC_ROOT);
                $realScript = realpath($scriptFile);
                if ($publicRoot !== false && $realScript !== false && str_starts_with($realScript, $publicRoot)) {
                    $relative = str_replace('\\', '/', substr($realScript, strlen($publicRoot)));
                    if ($relative !== '' && str_ends_with($scriptName, $relative)) {
                        $base = substr($scriptName, 0, strlen($scriptName) - strlen($relative));
                    }
                }
            }

            if ($base === '' && $scriptName !== '') {
                $directory = str_replace('\\', '/', dirname($scriptName));
                if ($directory !== '/' && $directory !== '.' && !str_ends_with($directory, '/public')) {
                    $base = $directory;
                }
            }
        }

        self::$base = rtrim($base, '/');

        return self::$base;
    }

    public static function to(string $path = ''): string
    {
        $path = ltrim($path, '/');
        $base = self::base();

        if ($path === '') {
            return $base === '' ? '/' : $base . '/';
        }

        return ($base === '' ? '' : $base) . '/' . $path;
    }

    public static function asset(string $path): string
    {
        $path = ltrim($path, '/');
        $absolute = (defined('PUBLIC_ROOT') ? PUBLIC_ROOT : '') . '/' . $path;
        $version = is_file($absolute) ? (string) filemtime($absolute) : '';

        return self::to('assets/' . $path) . ($version !== '' ? '?v=' . $version : '');
    }

    public static function isHome(): bool
    {
        $path = rtrim((string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/'), '/');
        $base = self::base();

        $homePaths = ['', '/index.php', '/public', '/public/index.php'];
        if ($base !== '') {
            $homePaths[] = $base;
            $homePaths[] = $base . '/index.php';
            $homePaths[] = $base . '/public';
            $homePaths[] = $base . '/public/index.php';
        }

        return in_array($path, $homePaths, true);
    }

    public static function is(string ...$suffixes): bool
    {
        $path = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
        foreach ($suffixes as $suffix) {
            if ($suffix !== '' && str_ends_with($path, '/' . ltrim($suffix, '/'))) {
                return true;
            }
        }

        return false;
    }

    public static function switchLocale(string $locale): string
    {
        $path = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
        $query = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_QUERY) ?? '');
        $params = [];
        if ($query !== '') {
            parse_str($query, $params);
        }
        unset($params['lang']);
        $params['lang'] = $locale;

        return $path . '?' . http_build_query($params);
    }

    public static function currentPath(): string
    {
        return (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
    }
}
