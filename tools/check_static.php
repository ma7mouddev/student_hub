<?php

declare(strict_types=1);

/*
 * Database-free consistency checks for the delivered source tree:
 * locale keys, icon names, literal asset references and strict types.
 */

$root = dirname(__DIR__);

/** @param array<string, mixed> $array */
function flatten_keys(array $array, string $prefix = ''): array
{
    $out = [];
    foreach ($array as $key => $value) {
        $full = $prefix === '' ? (string) $key : $prefix . '.' . $key;
        if (is_array($value)) {
            $out += flatten_keys($value, $full);
        } else {
            $out[$full] = true;
        }
    }
    return $out;
}

$locales = [];
foreach (['ar', 'en'] as $locale) {
    /** @var array<string, mixed> $data */
    $data = require $root . '/app/Shared/Localization/locales/' . $locale . '.php';
    $locales[$locale] = flatten_keys($data);
}

/** @return list<string> */
function php_files(string $dir): array
{
    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $files[] = $file->getPathname();
        }
    }
    return $files;
}

$files = array_merge(php_files($root . '/app'), php_files($root . '/public'));
$missing = ['ar' => [], 'en' => []];
$icons = [];
$assets = [];
$withoutStrict = [];

foreach ($files as $file) {
    $code = (string) file_get_contents($file);
    $relative = str_replace($root . DIRECTORY_SEPARATOR, '', $file);

    if (!str_contains($code, 'declare(strict_types=1)')) {
        $withoutStrict[] = $relative;
    }
    if (preg_match_all("/\\bt\\(\\s*'([^']+)'/", $code, $matches) > 0) {
        foreach ($matches[1] as $key) {
            foreach (['ar', 'en'] as $locale) {
                if (!isset($locales[$locale][$key])) {
                    $missing[$locale][$key][] = $relative;
                }
            }
        }
    }
    if (preg_match_all("/\\bicon\\(\\s*'([^']+)'/", $code, $matches) > 0) {
        foreach ($matches[1] as $name) {
            $icons[$name] = true;
        }
    }
    if (preg_match_all("/\\basset\\(\\s*'([^']+)'/", $code, $matches) > 0) {
        foreach ($matches[1] as $path) {
            if (!is_file($root . '/public/assets/' . $path)) {
                $assets[$path][] = $relative;
            }
        }
    }
}

$helper = (string) file_get_contents($root . '/app/helpers.php');
preg_match_all("/'([a-z]+)'\\s*=>\\s*'/", $helper, $iconMatches);
$knownIcons = array_flip($iconMatches[1]);
$unknownIcons = array_diff_key($icons, $knownIcons);

$failures = 0;
foreach (['ar', 'en'] as $locale) {
    echo strtoupper($locale) . ' missing translation keys: ' . count($missing[$locale]) . PHP_EOL;
    foreach ($missing[$locale] as $key => $locations) {
        echo '  ' . $key . ' -> ' . implode(', ', array_unique($locations)) . PHP_EOL;
        $failures++;
    }
}
echo 'Unknown icon names: ' . count($unknownIcons) . PHP_EOL;
foreach (array_keys($unknownIcons) as $name) {
    echo '  ' . $name . PHP_EOL;
    $failures++;
}
echo 'Missing literal assets: ' . count($assets) . PHP_EOL;
foreach ($assets as $path => $locations) {
    echo '  ' . $path . ' -> ' . implode(', ', array_unique($locations)) . PHP_EOL;
    $failures++;
}
echo 'PHP files without strict_types: ' . count($withoutStrict) . PHP_EOL;
foreach ($withoutStrict as $relative) {
    echo '  ' . $relative . PHP_EOL;
    $failures++;
}
echo 'PHP files scanned: ' . count($files) . PHP_EOL;

if ($failures > 0) {
    fwrite(STDERR, 'Static consistency check failed with ' . $failures . ' issue(s).' . PHP_EOL);
    exit(1);
}

echo 'Static consistency check passed.' . PHP_EOL;
