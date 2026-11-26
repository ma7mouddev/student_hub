<?php

declare(strict_types=1);

use App\Core\Security\SecurityHeaders;
use App\Core\Security\Session;
use App\Core\Support\Autoloader;
use App\Core\Support\Config;
use App\Core\Support\ErrorHandler;
use App\Core\Support\Flash;
use App\Core\Support\Url;
use App\Shared\Localization\Translator;

define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_ROOT', APP_ROOT . '/public');

require APP_ROOT . '/app/Core/Support/Autoloader.php';
Autoloader::register(APP_ROOT);

require APP_ROOT . '/app/helpers.php';

Config::load(APP_ROOT);
date_default_timezone_set('UTC');

ErrorHandler::register(APP_ROOT . '/storage/logs', (bool) Config::get('app.debug', false));

$sessionExpired = !Session::start((array) Config::get('app.session', []));

SecurityHeaders::send();

$locales = (array) Config::get('app.locales', ['ar']);
$defaultLocale = (string) Config::get('app.default_locale', 'ar');

$requestedLocale = $_GET['lang'] ?? null;
if (is_string($requestedLocale) && in_array($requestedLocale, $locales, true)) {
    $_SESSION['locale'] = $requestedLocale;
    $params = $_GET;
    unset($params['lang']);
    $target = Url::currentPath() . ($params !== [] ? '?' . http_build_query($params) : '');
    header('Location: ' . $target, true, 303);
    exit;
}

$currentLocale = $_SESSION['locale'] ?? $defaultLocale;
if (!is_string($currentLocale) || !in_array($currentLocale, $locales, true)) {
    $currentLocale = $defaultLocale;
}

Translator::boot($locales, $defaultLocale, $currentLocale);

if ($sessionExpired) {
    Flash::add('error', t('auth.session_expired'));
}
