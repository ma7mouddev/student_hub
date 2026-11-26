<?php

declare(strict_types=1);

$currentLocale = locale();
$direction = direction();
$bootstrap = $direction === 'rtl'
    ? 'vendor/bootstrap/5.3.9/css/bootstrap.rtl.min.css'
    : 'vendor/bootstrap/5.3.9/css/bootstrap.min.css';
$documentTitle = t('app.name');
?>
<!doctype html>
<html lang="<?= e($currentLocale) ?>" dir="<?= e($direction) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($documentTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset($bootstrap)) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="error-page">
<header class="error-header">
    <div class="container">
        <a class="brand" href="<?= e(url()) ?>">
            <span class="brand-mark" aria-hidden="true">SLH</span>
            <span class="brand-text">
                <span class="brand-name"><?= e(t('app.name')) ?></span>
                <span class="brand-tagline"><?= e(t('app.tagline')) ?></span>
            </span>
        </a>
        <div class="lang-switch" aria-label="<?= e(t('app.language_switch')) ?>">
            <a href="<?= e(\App\Core\Support\Url::switchLocale('ar')) ?>" lang="ar" class="<?= $currentLocale === 'ar' ? 'is-active' : '' ?>">ع</a>
            <span class="lang-divider" aria-hidden="true">/</span>
            <a href="<?= e(\App\Core\Support\Url::switchLocale('en')) ?>" lang="en" class="<?= $currentLocale === 'en' ? 'is-active' : '' ?>">EN</a>
        </div>
    </div>
</header>

<main id="main-content" class="error-main" tabindex="-1">
    <div class="container">
        <?= $content ?>
    </div>
</main>

<footer class="error-footer">
    <div class="container">
        <span>© <?= e(date('Y')) ?> <?= e(t('app.name')) ?> · <?= e(t('footer.rights')) ?></span>
        <span><?= e(t('app.tagline')) ?></span>
    </div>
</footer>
</body>
</html>
