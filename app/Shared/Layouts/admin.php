<?php

declare(strict_types=1);

use App\Features\AcademyCore\Auth\Auth;

$admin = $admin ?? Auth::user() ?? [];
$adminName = (string) ($admin['name'] ?? '');
$adminEmail = (string) ($admin['email'] ?? '');
$initial = $adminName !== '' ? mb_substr($adminName, 0, 1, 'UTF-8') : 'A';
$currentLocale = locale();
$direction = direction();
$bootstrap = $direction === 'rtl'
    ? 'vendor/bootstrap/5.3.9/css/bootstrap.rtl.min.css'
    : 'vendor/bootstrap/5.3.9/css/bootstrap.min.css';
$documentTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' — ' . t('app.name')
    : t('app.name');
$messages = flash_messages();

$navItems = [
    ['href' => 'admin/index.php', 'label' => t('admin.dashboard'), 'icon' => 'grid', 'match' => ['admin/index.php']],
    ['href' => 'admin/posts.php', 'label' => t('nav.posts'), 'icon' => 'file', 'match' => ['admin/posts.php', 'admin/post-create.php', 'admin/post-edit.php', 'admin/post-delete.php']],
    ['href' => 'admin/categories.php', 'label' => t('nav.categories'), 'icon' => 'book', 'match' => ['admin/categories.php', 'admin/category-create.php', 'admin/category-edit.php', 'admin/category-delete.php']],
    ['href' => 'admin/teachers.php', 'label' => t('nav.teachers'), 'icon' => 'users', 'match' => ['admin/teachers.php']],
    ['href' => 'admin/password.php', 'label' => t('nav.password'), 'icon' => 'lock', 'match' => ['admin/password.php']],
];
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
<body class="admin-page">
<a class="skip-link" href="#admin-content"><?= e(t('app.skip')) ?></a>

<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="brand brand-light" href="<?= e(url('admin/index.php')) ?>">
            <span class="brand-mark" aria-hidden="true">SLH</span>
            <span class="brand-text">
                <span class="brand-name"><?= e(t('app.name')) ?></span>
                <span class="brand-tagline"><?= e(t('nav.admin')) ?></span>
            </span>
        </a>

        <div class="admin-identity">
            <span class="admin-avatar" aria-hidden="true"><?= e($initial) ?></span>
            <span class="admin-identity-text">
                <strong><?= e($adminName) ?></strong>
                <small><?= e($adminEmail) ?></small>
            </span>
        </div>

        <nav class="admin-nav" aria-label="<?= e(t('nav.admin')) ?>">
            <?php foreach ($navItems as $item): ?>
                <?php $active = is_page(...$item['match']); ?>
                <a href="<?= e(url($item['href'])) ?>" class="admin-nav-link <?= $active ? 'is-active' : '' ?>"
                   <?= $active ? 'aria-current="page"' : '' ?>>
                    <?= icon($item['icon']) ?><span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
            <a href="<?= e(url()) ?>" class="admin-nav-link">
                <?= icon('external') ?><span><?= e(t('nav.view_site')) ?></span>
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <div class="lang-switch lang-switch-light" aria-label="<?= e(t('app.language_switch')) ?>">
                <a href="<?= e(\App\Core\Support\Url::switchLocale('ar')) ?>" lang="ar" class="<?= $currentLocale === 'ar' ? 'is-active' : '' ?>">ع</a>
                <span class="lang-divider" aria-hidden="true">/</span>
                <a href="<?= e(\App\Core\Support\Url::switchLocale('en')) ?>" lang="en" class="<?= $currentLocale === 'en' ? 'is-active' : '' ?>">EN</a>
            </div>

            <form method="post" action="<?= e(url('logout.php')) ?>" class="admin-logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="admin-nav-link admin-logout-button">
                    <?= icon('logout') ?><span><?= e(t('nav.logout')) ?></span>
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-title">
                <span class="eyebrow"><?= e(t('nav.admin')) ?></span>
                <strong><?= e($pageTitle ?? t('admin.dashboard')) ?></strong>
            </div>
            <div class="admin-topbar-actions">
                <a class="btn btn-outline-ink btn-sm" href="<?= e(url()) ?>"><?= icon('external') ?><span><?= e(t('nav.view_site')) ?></span></a>
                <a class="btn btn-gold btn-sm" href="<?= e(url('admin/post-create.php')) ?>"><?= icon('plus') ?><span><?= e(t('admin.new_post')) ?></span></a>
            </div>
        </header>

        <main id="admin-content" class="admin-content" tabindex="-1">
            <?php if ($messages !== []): ?>
                <?php require APP_ROOT . '/app/Shared/Components/flash.php'; ?>
            <?php endif; ?>
            <?= $content ?>
        </main>

        <footer class="admin-footer">
            <span><?= e(t('app.tagline')) ?></span>
            <span><?= e(t('footer.rights')) ?></span>
        </footer>
    </div>
</div>

<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
