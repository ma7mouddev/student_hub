<?php

declare(strict_types=1);

/** @var list<array<string, mixed>> $posts */
/** @var list<array<string, mixed>> $categories */
/** @var string $status */
/** @var string $categorySlug */
/** @var string $query */
/** @var int $total */
/** @var int $page */
/** @var int $pages */

$hasFilters = $status !== '' || $categorySlug !== '' || $query !== '';
?>
<div class="admin-page-head">
    <div>
        <span class="eyebrow"><?= e(t('nav.posts')) ?></span>
        <h1><?= e(t('admin.posts_title')) ?></h1>
        <p><?= e(t('admin.posts_lead')) ?></p>
    </div>
    <div class="admin-page-actions">
        <a class="btn btn-gold" href="<?= e(url('admin/post-create.php')) ?>">
            <?= icon('plus') ?><span><?= e(t('admin.add_post')) ?></span>
        </a>
    </div>
</div>

<form class="admin-filter" method="get" action="<?= e(url('admin/posts.php')) ?>" role="search">
    <div class="filter-field filter-field--search">
        <label for="q"><?= e(t('posts.search_label')) ?></label>
        <div class="search-control">
            <?= icon('search') ?>
            <input type="search" id="q" name="q" value="<?= e($query) ?>" maxlength="80"
                   placeholder="<?= e(t('admin.search_posts')) ?>">
        </div>
    </div>

    <div class="filter-field">
        <label for="status"><?= e(t('admin.filter_status')) ?></label>
        <select id="status" name="status" class="form-select">
            <option value=""><?= e(t('admin.all_statuses')) ?></option>
            <option value="published" <?= $status === 'published' ? 'selected' : '' ?>><?= e(t('admin.status_published')) ?></option>
            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>><?= e(t('admin.status_draft')) ?></option>
        </select>
    </div>

    <div class="filter-field">
        <label for="category"><?= e(t('posts.category_label')) ?></label>
        <select id="category" name="category" class="form-select">
            <option value=""><?= e(t('posts.all_categories')) ?></option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e((string) $category['slug']) ?>"
                    <?= $categorySlug === (string) $category['slug'] ? 'selected' : '' ?>>
                    <?= e(localized($category, 'name')) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="filter-actions">
        <button type="submit" class="btn btn-ink"><?= e(t('admin.apply')) ?></button>
        <?php if ($hasFilters): ?>
            <a class="filter-reset" href="<?= e(url('admin/posts.php')) ?>"><?= e(t('admin.reset')) ?></a>
        <?php endif; ?>
    </div>
</form>

<section class="panel panel-table" aria-labelledby="posts-table-title">
    <div class="panel-head">
        <h2 id="posts-table-title"><?= e(t('admin.table_title')) ?></h2>
        <span class="panel-count"><?= e(t('admin.post_count', ['count' => $total])) ?></span>
    </div>

    <?php if ($posts === []): ?>
        <div class="empty-state empty-state--compact">
            <?= icon('file') ?>
            <p><?= e(t('admin.empty_posts')) ?></p>
            <a class="btn btn-outline-ink btn-sm" href="<?= e(url('admin/post-create.php')) ?>"><?= e(t('admin.empty_posts_cta')) ?></a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('admin.table_title')) ?></th>
                        <th scope="col"><?= e(t('admin.table_category')) ?></th>
                        <th scope="col"><?= e(t('admin.table_status')) ?></th>
                        <th scope="col"><?= e(t('admin.table_featured')) ?></th>
                        <th scope="col"><?= e(t('admin.table_date')) ?></th>
                        <th scope="col" class="text-end"><?= e(t('admin.table_actions')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <?php
                        $editUrl = url('admin/post-edit.php?id=' . (int) $post['id']);
                        $viewUrl = url('post.php?id=' . (int) $post['id']);
                        $deleteUrl = url('admin/post-delete.php?id=' . (int) $post['id']);
                        $date = $post['status'] === 'published' && !empty($post['published_at'])
                            ? (string) $post['published_at']
                            : (string) $post['created_at'];
                        ?>
                        <tr>
                            <td>
                                <a class="table-title" href="<?= e($editUrl) ?>"><?= e(localized($post, 'title')) ?></a>
                                <span class="table-sub" dir="ltr">/<?= e((string) $post['slug']) ?></span>
                            </td>
                            <td>
                                <span class="category-chip category-chip--<?= e((string) $post['category_accent']) ?>">
                                    <?= e(localized($post, 'category_name')) ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?= e((string) $post['status']) ?>">
                                    <?= e($post['status'] === 'published' ? t('admin.status_published') : t('admin.status_draft')) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ((int) $post['is_featured'] === 1): ?>
                                    <span class="featured-flag" title="<?= e(t('admin.featured_yes')) ?>">
                                        <?= icon('check') ?><span class="visually-hidden"><?= e(t('admin.featured_yes')) ?></span>
                                    </span>
                                <?php else: ?>
                                    <span class="muted-dash" aria-hidden="true">—</span>
                                <?php endif; ?>
                            </td>
                            <td><time datetime="<?= e(str_replace(' ', 'T', $date) . 'Z') ?>"><?= e(format_date($date)) ?></time></td>
                            <td>
                                <div class="table-actions">
                                    <?php if ($post['status'] === 'published'): ?>
                                        <a class="icon-btn" href="<?= e($viewUrl) ?>" title="<?= e(t('admin.view')) ?>"
                                           aria-label="<?= e(t('admin.view')) ?>"><?= icon('eye') ?></a>
                                    <?php endif; ?>
                                    <a class="icon-btn" href="<?= e($editUrl) ?>" title="<?= e(t('admin.edit')) ?>"
                                       aria-label="<?= e(t('admin.edit')) ?>"><?= icon('edit') ?></a>
                                    <a class="icon-btn icon-btn-danger" href="<?= e($deleteUrl) ?>" title="<?= e(t('admin.delete')) ?>"
                                       aria-label="<?= e(t('admin.delete')) ?>"><?= icon('trash') ?></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php require APP_ROOT . '/app/Shared/Components/pagination.php'; ?>
    <?php endif; ?>
</section>
