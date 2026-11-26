<?php

declare(strict_types=1);

use App\Core\Support\Url;

$currentLocale = locale();
$direction = direction();
$bootstrap = $direction === 'rtl'
    ? 'vendor/bootstrap/5.3.9/css/bootstrap.rtl.min.css'
    : 'vendor/bootstrap/5.3.9/css/bootstrap.min.css';
$documentTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' — ' . t('app.name')
    : t('app.name');
$messages = flash_messages();
?>
<!doctype html>
<html lang="<?= e($currentLocale) ?>" dir="<?= e($direction) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#193A43">
    <title><?= e($documentTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset($bootstrap)) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="auth-page">
<main id="main-content" class="auth-shell" tabindex="-1">
    <aside class="auth-visual" aria-hidden="true">
        <img src="<?= e(asset('img/hero.jpg')) ?>" alt="">
        <div class="auth-visual-overlay"></div>
        <div class="auth-visual-content">
            <span class="eyebrow eyebrow-light"><?= e(t('app.est')) ?></span>
            <p class="auth-quote"><?= e(t('home.title_1')) ?><br><?= e(t('home.title_2')) ?></p>
            <p class="auth-quote-note"><?= e(t('app.tagline')) ?></p>
        </div>
    </aside>

    <section class="auth-panel">
        <div class="auth-panel-inner">
            <div class="auth-topline">
                <a class="brand" href="<?= e(url()) ?>">
                    <span class="brand-mark" aria-hidden="true">SLH</span>
                    <span class="brand-text">
                        <span class="brand-name"><?= e(t('app.name')) ?></span>
                        <span class="brand-tagline"><?= e(t('app.tagline')) ?></span>
                    </span>
                </a>
                <div class="lang-switch" aria-label="<?= e(t('app.language_switch')) ?>">
                    <a href="<?= e(Url::switchLocale('ar')) ?>" lang="ar" class="<?= $currentLocale === 'ar' ? 'is-active' : '' ?>">ع</a>
                    <span class="lang-divider" aria-hidden="true">/</span>
                    <a href="<?= e(Url::switchLocale('en')) ?>" lang="en" class="<?= $currentLocale === 'en' ? 'is-active' : '' ?>">EN</a>
                </div>
            </div>

            <?php if ($messages !== []): ?>
                <?php require APP_ROOT . '/app/Shared/Components/flash.php'; ?>
            <?php endif; ?>

            <?= $content ?>

            <div class="auth-footer">
                <a href="<?= e(url()) ?>"><?= e(t('auth.back')) ?></a>
                <span class="auth-secure-note"><?= icon('shield') ?><?= e(t('auth.secure_note')) ?></span>
            </div>
        </div>
    </section>
</main>
<script src="<?= e(asset('vendor/bootstrap/5.3.9/js/bootstrap.bundle.min.js')) ?>" defer></script>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
