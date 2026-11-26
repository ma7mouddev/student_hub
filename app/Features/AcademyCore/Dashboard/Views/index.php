<?php

declare(strict_types=1);

/** @var array<string, mixed> $admin */
/** @var array{published: int, drafts: int, categories: int} $stats */
/** @var list<array<string, mixed>> $recentPosts */
/** @var list<array<string, mixed>> $activities */
?>
<div class="admin-page-head">
    <div>
        <span class="eyebrow"><?= e(t('admin.dashboard')) ?></span>
        <h1><?= e(t('admin.welcome', ['name' => (string) $admin['name']])) ?></h1>
        <p><?= e(t('admin.dashboard_lead')) ?></p>
    </div>
    <div class="admin-page-actions">
        <a class="btn btn-outline-ink" href="<?= e(url('admin/category-create.php')) ?>">
            <?= icon('plus') ?><span><?= e(t('admin.new_category')) ?></span>
        </a>
        <a class="btn btn-gold" href="<?= e(url('admin/post-create.php')) ?>">
            <?= icon('plus') ?><span><?= e(t('admin.new_post')) ?></span>
        </a>
    </div>
</div>

<div class="dashboard-stats">
    <a class="stat-card" href="<?= e(url('admin/posts.php?status=published')) ?>">
        <span class="stat-label"><?= e(t('admin.published')) ?></span>
        <strong><?= e((string) $stats['published']) ?></strong>
        <span class="stat-icon"><?= icon('file') ?></span>
    </a>
    <a class="stat-card" href="<?= e(url('admin/posts.php?status=draft')) ?>">
        <span class="stat-label"><?= e(t('admin.drafts')) ?></span>
        <strong><?= e((string) $stats['drafts']) ?></strong>
        <span class="stat-icon"><?= icon('edit') ?></span>
    </a>
    <a class="stat-card" href="<?= e(url('admin/categories.php')) ?>">
        <span class="stat-label"><?= e(t('admin.categories')) ?></span>
        <strong><?= e((string) $stats['categories']) ?></strong>
        <span class="stat-icon"><?= icon('book') ?></span>
    </a>
</div>

<div class="dashboard-grid">
    <section class="panel" aria-labelledby="recent-posts-title">
        <div class="panel-head">
            <h2 id="recent-posts-title"><?= e(t('admin.recent_posts')) ?></h2>
            <a class="text-link text-link-small" href="<?= e(url('admin/posts.php')) ?>">
                <span><?= e(t('admin.list_all')) ?></span><?= icon('arrow') ?>
            </a>
        </div>

        <?php if ($recentPosts === []): ?>
            <div class="empty-state empty-state--compact">
                <?= icon('file') ?>
                <p><?= e(t('admin.empty_posts')) ?></p>
                <a class="btn btn-outline-ink btn-sm" href="<?= e(url('admin/post-create.php')) ?>"><?= e(t('admin.empty_posts_cta')) ?></a>
            </div>
        <?php else: ?>
            <ul class="recent-post-list">
                <?php foreach ($recentPosts as $post): ?>
                    <li>
                        <a class="recent-post" href="<?= e(url('admin/post-edit.php?id=' . (int) $post['id'])) ?>">
                            <img src="<?= e(cover_url((string) $post['cover_key'])) ?>" alt="" width="96" height="72" loading="lazy" decoding="async">
                            <span class="recent-post-text">
                                <strong><?= e(localized($post, 'title')) ?></strong>
                                <small><?= e(localized($post, 'category_name')) ?> · <?= e(format_date((string) $post['created_at'])) ?></small>
                            </span>
                            <span class="status-badge status-<?= e((string) $post['status']) ?>">
                                <?= e($post['status'] === 'published' ? t('admin.status_published') : t('admin.status_draft')) ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panel" aria-labelledby="activity-title">
        <div class="panel-head">
            <h2 id="activity-title"><?= e(t('admin.recent_activity')) ?></h2>
        </div>

        <?php if ($activities === []): ?>
            <div class="empty-state empty-state--compact">
                <?= icon('clock') ?>
                <p><?= e(t('admin.activity_empty')) ?></p>
            </div>
        <?php else: ?>
            <ol class="activity-list">
                <?php foreach ($activities as $item): ?>
                    <li>
                        <span class="activity-dot" aria-hidden="true"></span>
                        <div class="activity-text">
                            <strong><?= e(activity_label((string) $item['action'])) ?></strong>
                            <?php if (!empty($item['subject'])): ?>
                                <p><?= e((string) $item['subject']) ?></p>
                            <?php endif; ?>
                            <time datetime="<?= e(str_replace(' ', 'T', (string) $item['created_at']) . 'Z') ?>">
                                <?= e(format_datetime((string) $item['created_at'])) ?>
                                <?php if (!empty($item['admin_name'])): ?>
                                    · <?= e((string) $item['admin_name']) ?>
                                <?php endif; ?>
                            </time>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </section>
</div>
