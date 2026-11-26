<?php

declare(strict_types=1);

use App\Features\AcademyCore\Auth\Auth;

$adminLoggedIn = Auth::check();
$currentLocale = locale();
$otherLocale = $currentLocale === 'ar' ? 'en' : 'ar';
$direction = direction();
$bootstrap = $direction === 'rtl'
    ? 'vendor/bootstrap/5.3.9/css/bootstrap.rtl.min.css'
    : 'vendor/bootstrap/5.3.9/css/bootstrap.min.css';
$documentTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' — ' . t('app.name')
    : t('app.name') . ' — ' . t('app.tagline');
$metaDescription = $metaDescription ?? t('app.description');
$messages = flash_messages();
?>
<!doctype html>
<html lang="<?= e($currentLocale) ?>" dir="<?= e($direction) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta name="theme-color" content="#193A43">
    <title><?= e($documentTitle) ?></title>
    <?php if (is_home()): ?>
        <link rel="preload" as="image" href="<?= e(asset('img/hero.jpg')) ?>" fetchpriority="high">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= e(asset($bootstrap)) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<a class="skip-link" href="#main-content"><?= e(t('app.skip')) ?></a>

<header class="site-header">
    <nav class="navbar navbar-expand-lg site-navbar" aria-label="<?= e(t('app.name')) ?>">
        <div class="container">
            <a class="brand" href="<?= e(url()) ?>">
                <span class="brand-mark" aria-hidden="true">SLH</span>
                <span class="brand-text">
                    <span class="brand-name"><?= e(t('app.name')) ?></span>
                    <span class="brand-tagline"><?= e(t('app.tagline')) ?></span>
                </span>
            </a>

            <button class="navbar-toggler nav-toggle" type="button" data-bs-toggle="collapse"
                    data-bs-target="#site-menu" aria-controls="site-menu" aria-expanded="false"
                    aria-label="<?= e(t('nav.menu')) ?>">
                <?= icon('menu') ?>
            </button>

            <div class="collapse navbar-collapse" id="site-menu">
                <ul class="navbar-nav site-nav-links">
                    <li class="nav-item">
                        <a class="nav-link <?= is_home() ? 'is-active' : '' ?>" href="<?= e(url()) ?>"><?= e(t('nav.home')) ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= is_page('posts.php', 'post.php') ? 'is-active' : '' ?>"
                           href="<?= e(url('posts.php')) ?>"><?= e(t('nav.articles')) ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= is_page('about.php') ? 'is-active' : '' ?>"
                           href="<?= e(url('about.php')) ?>"><?= e(t('nav.about')) ?></a>
                    </li>
                </ul>

                <div class="site-nav-actions">
                    <div class="lang-switch" aria-label="<?= e(t('app.language_switch')) ?>">
                        <a href="<?= e(\App\Core\Support\Url::switchLocale('ar')) ?>" lang="ar" hreflang="ar"
                           class="<?= $currentLocale === 'ar' ? 'is-active' : '' ?>"
                           <?= $currentLocale === 'ar' ? 'aria-current="true"' : '' ?>>ع</a>
                        <span class="lang-divider" aria-hidden="true">/</span>
                        <a href="<?= e(\App\Core\Support\Url::switchLocale('en')) ?>" lang="en" hreflang="en"
                           class="<?= $currentLocale === 'en' ? 'is-active' : '' ?>"
                           <?= $currentLocale === 'en' ? 'aria-current="true"' : '' ?>>EN</a>
                    </div>

                    <?php if ($adminLoggedIn): ?>
                        <a class="btn btn-ink btn-sm nav-admin-btn" href="<?= e(url('admin/index.php')) ?>">
                            <?= icon('grid') ?><span><?= e(t('nav.dashboard')) ?></span>
                        </a>
                    <?php else: ?>
                        <a class="nav-admin-link" href="<?= e(url('login.php')) ?>">
                            <?= icon('lock') ?><span><?= e(t('nav.login')) ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<main id="main-content" tabindex="-1">
    <?php if ($messages !== []): ?>
        <div class="container flash-container">
            <?php require APP_ROOT . '/app/Shared/Components/flash.php'; ?>
        </div>
    <?php endif; ?>
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="<?= e(url()) ?>">
                    <span class="brand-mark" aria-hidden="true">SLH</span>
                    <span class="brand-text">
                        <span class="brand-name"><?= e(t('app.name')) ?></span>
                        <span class="brand-tagline"><?= e(t('app.est')) ?></span>
                    </span>
                </a>
                <p><?= e(t('footer.about')) ?></p>
            </div>

            <div>
                <h2 class="footer-heading"><?= e(t('footer.explore')) ?></h2>
                <ul class="footer-links">
                    <li><a href="<?= e(url('posts.php')) ?>"><?= e(t('nav.articles')) ?></a></li>
                    <li><a href="<?= e(url()) ?>#learning-paths"><?= e(t('home.categories_title')) ?></a></li>
                    <li><a href="<?= e(url('about.php')) ?>"><?= e(t('nav.about')) ?></a></li>
                </ul>
            </div>

            <div>
                <h2 class="footer-heading"><?= e(t('footer.manage')) ?></h2>
                <ul class="footer-links">
                    <?php if ($adminLoggedIn): ?>
                        <li><a href="<?= e(url('admin/index.php')) ?>"><?= e(t('nav.dashboard')) ?></a></li>
                    <?php else: ?>
                        <li><a href="<?= e(url('login.php')) ?>"><?= e(t('nav.login')) ?></a></li>
                    <?php endif; ?>
                    <li><a href="<?= e(\App\Core\Support\Url::switchLocale($otherLocale)) ?>" hreflang="<?= e($otherLocale) ?>">
                        <?= $otherLocale === 'ar' ? 'العربية' : 'English' ?>
                    </a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© <?= e(date('Y')) ?> <?= e(t('app.name')) ?> · <?= e(t('footer.rights')) ?></span>
            <span><?= e(t('footer.credit')) ?></span>
        </div>
    </div>
</footer>

<script src="<?= e(asset('vendor/bootstrap/5.3.9/js/bootstrap.bundle.min.js')) ?>" defer></script>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
