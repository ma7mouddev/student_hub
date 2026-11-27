<?php

declare(strict_types=1);

use App\Core\Security\Csrf;
use App\Core\Support\Config;
use App\Core\Support\Flash;
use App\Core\Support\Str;
use App\Core\Support\Url;
use App\Core\Support\View;
use App\Shared\Localization\Formatter;
use App\Shared\Localization\Translator;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** @param array<string, string|int> $params */
function t(string $key, array $params = []): string
{
    return Translator::t($key, $params);
}

function locale(): string
{
    return Translator::locale();
}

function direction(): string
{
    return Translator::direction();
}

function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}

/** @param array<string, mixed> $row */
function localized(array $row, string $field): string
{
    $locale = locale();
    $primary = $row[$field . '_' . $locale] ?? '';
    if (is_string($primary) && trim($primary) !== '') {
        return $primary;
    }

    $other = $locale === 'ar' ? 'en' : 'ar';
    $fallback = $row[$field . '_' . $other] ?? '';

    return is_string($fallback) ? $fallback : '';
}

function url(string $path = ''): string
{
    return Url::to($path);
}

function asset(string $path): string
{
    return Url::asset($path);
}

function redirect(string $path, int $status = 302): never
{
    header('Location: ' . Url::to($path), true, $status);
    exit;
}

function is_home(): bool
{
    return Url::isHome();
}

function is_page(string ...$suffixes): bool
{
    return Url::is(...$suffixes);
}

function query_value(string $key, string $default = ''): string
{
    $value = $_GET[$key] ?? $default;

    return is_string($value) ? trim($value) : $default;
}

function post_value(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $default;

    return is_string($value) ? trim($value) : $default;
}

function query_url(array $overrides = []): string
{
    $path = Url::currentPath();
    $params = [];
    foreach ($_GET as $key => $value) {
        if (is_string($key) && is_scalar($value)) {
            $params[$key] = (string) $value;
        }
    }

    foreach ($overrides as $key => $value) {
        if ($value === null || $value === '') {
            unset($params[$key]);
            continue;
        }
        $params[$key] = (string) $value;
    }

    $query = http_build_query($params);

    return $path . ($query !== '' ? '?' . $query : '');
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

/** @param array<string, string> $errors */
function field_error(array $errors, string $field): string
{
    return isset($errors[$field]) ? (string) $errors[$field] : '';
}

/** @param array<string, string> $errors */
function invalid_class(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' is-invalid' : '';
}

function icon(string $name, string $class = ''): string
{
    $paths = [
        'arrow' => '<path d="M4 12h15M13 5l7 7-7 7"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4.5 4.5"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'edit' => '<path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3Z"/><path d="m13.5 6.5 3 3"/>',
        'trash' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/>',
        'eye' => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="2.7"/>',
        'logout' => '<path d="M14 5h4a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-4M10 8l-4 4 4 4M6 12h10"/>',
        'grid' => '<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/>',
        'file' => '<path d="M6 3h8l4 4v14H6V3Z"/><path d="M14 3v5h4M9 12h6M9 16h6"/>',
        'book' => '<path d="M3.5 5.5A2.5 2.5 0 0 1 6 3h5v18H6a2.5 2.5 0 0 0-2.5 2V5.5ZM20.5 5.5A2.5 2.5 0 0 0 18 3h-5v18h5a2.5 2.5 0 0 1 2.5 2V5.5Z"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'lock' => '<rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'shield' => '<path d="M12 3 5 6v6c0 4 3 7 7 9 4-2 7-5 7-9V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/>',
        'home' => '<path d="m3 11 9-8 9 8"/><path d="M5 10v10h14V10M9 20v-6h6v6"/>',
        'chevron' => '<path d="m8 10 4 4 4-4"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9"/><path d="M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
        'users' => '<path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20"/><circle cx="10" cy="7" r="3"/><path d="M16 4.5a3 3 0 0 1 0 5.8M20 20v-1.5a4.5 4.5 0 0 0-3-4.25"/>',
    ];
    $path = $paths[$name] ?? '';

    return '<svg class="icon icon--' . e($name) . ' ' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
        . 'stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . $path . '</svg>';
}

function verify_csrf(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        abort(405);
    }

    $fetchSite = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? '';
    if ($fetchSite !== '' && !in_array($fetchSite, ['same-origin', 'none'], true)) {
        abort(403, t('errors.forbidden'));
    }

    if (!Csrf::validate($_POST['_csrf'] ?? null)) {
        // 422 is used instead of the non-standard 419 because Apache maps
        // unknown status codes to 500, which would hide the real cause.
        abort(422, t('errors.csrf'));
    }
}

function flash_messages(): array
{
    return Flash::pull();
}

/** @return array{file: string, label: string, alt: string} */
function cover_meta(string $key): array
{
    $covers = Config::get('media.covers', []);
    $defaultKey = (string) Config::get('media.default_cover', 'books');

    if (is_array($covers) && isset($covers[$key]) && is_array($covers[$key])) {
        return $covers[$key];
    }
    if (is_array($covers) && isset($covers[$defaultKey]) && is_array($covers[$defaultKey])) {
        return $covers[$defaultKey];
    }

    return [
        'file' => 'assets/img/books.jpg',
        'label' => 'media.cover.books',
        'alt' => 'media.cover.books_alt',
    ];
}

function cover_url(string $key): string
{
    return asset((string) cover_meta($key)['file']);
}

function cover_alt(string $key): string
{
    $meta = cover_meta($key);

    return t((string) ($meta['alt'] ?? 'media.cover.books_alt'));
}

/** @param array<string, mixed> $post */
function post_cover_url(array $post): string
{
    $image = trim((string) ($post['cover_image'] ?? ''));
    if (str_starts_with($image, 'uploads/')) {
        return asset($image);
    }
    if ($image !== '' && filter_var($image, FILTER_VALIDATE_URL) && parse_url($image, PHP_URL_SCHEME) === 'https') {
        return $image;
    }

    return cover_url((string) ($post['cover_key'] ?? ''));
}

function format_date(string $utc): string
{
    return Formatter::date($utc);
}

function format_datetime(string $utc): string
{
    return Formatter::dateTime($utc);
}

function activity_label(string $action): string
{
    $key = 'activity.' . $action;
    $label = t($key);

    return $label === $key ? $action : $label;
}

/**
 * Renders plain-text article bodies with a deliberately small, safe subset:
 * blank-line paragraphs, "## " subheadings and "- " list items.
 */
function render_article_body(string $body): string
{
    $body = str_replace(["\r\n", "\r"], "\n", trim($body));
    if ($body === '') {
        return '';
    }

    $blocks = preg_split('/\n\s*\n/u', $body) ?: [];
    $html = '';

    foreach ($blocks as $block) {
        $lines = array_values(array_filter(array_map('trim', explode("\n", trim($block))), static fn (string $line): bool => $line !== ''));
        if ($lines === []) {
            continue;
        }

        if (count($lines) === 1 && str_starts_with($lines[0], '## ')) {
            $html .= '<h2 class="article-subhead">' . e(substr($lines[0], 3)) . '</h2>';
            continue;
        }

        $isList = true;
        foreach ($lines as $line) {
            if (!str_starts_with($line, '- ')) {
                $isList = false;
                break;
            }
        }

        if ($isList) {
            $html .= '<ul class="article-list">';
            foreach ($lines as $line) {
                $html .= '<li>' . e(substr($line, 2)) . '</li>';
            }
            $html .= '</ul>';
            continue;
        }

        $html .= '<p>' . nl2br(e(implode("\n", $lines)), false) . '</p>';
    }

    return $html;
}

function excerpt(string $text, int $length = 150): string
{
    return Str::limit($text, $length);
}

function abort(int $status, ?string $message = null): never
{
    $defaults = [
        403 => t('errors.forbidden'),
        404 => t('errors.not_found'),
        405 => t('errors.method'),
        422 => t('errors.csrf'),
    ];

    http_response_code($status);
    View::render('Features.AcademyCore.Errors.Views.error', [
        'status' => $status,
        'message' => $message ?? $defaults[$status] ?? t('errors.500'),
    ], 'error');
    exit;
}
