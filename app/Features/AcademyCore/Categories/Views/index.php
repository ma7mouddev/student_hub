<?php

declare(strict_types=1);

/** @var list<array<string, mixed>> $categories */
?>
<div class="admin-page-head">
    <div>
        <span class="eyebrow"><?= e(t('nav.categories')) ?></span>
        <h1><?= e(t('admin.categories_title')) ?></h1>
        <p><?= e(t('admin.categories_lead')) ?></p>
    </div>
    <div class="admin-page-actions">
        <a class="btn btn-gold" href="<?= e(url('admin/category-create.php')) ?>">
            <?= icon('plus') ?><span><?= e(t('admin.add_category')) ?></span>
        </a>
    </div>
</div>

<section class="panel panel-table" aria-labelledby="categories-table-title">
    <div class="panel-head">
        <h2 id="categories-table-title"><?= e(t('admin.categories_title')) ?></h2>
        <span class="panel-count"><?= e((string) count($categories)) ?></span>
    </div>

    <?php if ($categories === []): ?>
        <div class="empty-state empty-state--compact">
            <?= icon('book') ?>
            <p><?= e(t('admin.empty_categories')) ?></p>
            <a class="btn btn-outline-ink btn-sm" href="<?= e(url('admin/category-create.php')) ?>"><?= e(t('admin.empty_categories_cta')) ?></a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('admin.table_name')) ?></th>
                        <th scope="col"><?= e(t('admin.table_slug')) ?></th>
                        <th scope="col"><?= e(t('admin.table_posts')) ?></th>
                        <th scope="col"><?= e(t('admin.table_status')) ?></th>
                        <th scope="col" class="text-end"><?= e(t('admin.table_actions')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <?php
                        $count = (int) $category['post_count'];
                        $editUrl = url('admin/category-edit.php?id=' . (int) $category['id']);
                        $deleteUrl = url('admin/category-delete.php?id=' . (int) $category['id']);
                        $postsUrl = url('admin/posts.php?category=' . rawurlencode((string) $category['slug']));
                        ?>
                        <tr>
                            <td>
                                <div class="category-name-cell">
                                    <span class="accent-swatch accent-swatch--<?= e((string) $category['accent']) ?>" aria-hidden="true"></span>
                                    <span>
                                        <strong><?= e(localized($category, 'name')) ?></strong>
                                        <span class="table-sub" lang="ar" dir="rtl"><?= e((string) $category['name_ar']) ?></span>
                                    </span>
                                </div>
                            </td>
                            <td><code class="slug-code" dir="ltr"><?= e((string) $category['slug']) ?></code></td>
                            <td>
                                <a class="count-link" href="<?= e($postsUrl) ?>"><?= e((string) $count) ?></a>
                            </td>
                            <td>
                                <span class="status-badge status-<?= e((string) $category['status']) ?>">
                                    <?= e($category['status'] === 'active' ? t('admin.status_active') : t('admin.status_hidden')) ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a class="icon-btn" href="<?= e($editUrl) ?>"
                                       title="<?= e(t('admin.edit_category')) ?>" aria-label="<?= e(t('admin.edit_category')) ?>">
                                        <?= icon('edit') ?>
                                    </a>
                                    <?php if ($count === 0): ?>
                                        <a class="icon-btn icon-btn-danger" href="<?= e($deleteUrl) ?>"
                                           title="<?= e(t('admin.delete')) ?>" aria-label="<?= e(t('admin.delete')) ?>">
                                            <?= icon('trash') ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="icon-btn is-disabled" title="<?= e(t('admin.category_has_posts', [
                                            'name' => localized($category, 'name'),
                                            'count' => $count,
                                        ])) ?>" aria-hidden="true"><?= icon('lock') ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
