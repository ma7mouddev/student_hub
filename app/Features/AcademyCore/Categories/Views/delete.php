<?php

declare(strict_types=1);

/** @var array<string, mixed> $category */
/** @var int $postCount */
?>
<div class="admin-page-head">
    <div>
        <a class="back-link" href="<?= e(url('admin/categories.php')) ?>"><?= e(t('admin.categories_title')) ?></a>
        <h1><?= e(t('admin.delete_category_title')) ?></h1>
        <p><?= e(t('admin.delete_category_warning')) ?></p>
    </div>
</div>

<?php if ($postCount > 0): ?>
    <section class="panel" aria-labelledby="category-blocked-title">
        <div class="alert alert-warning app-alert" role="alert">
            <?= icon('lock') ?>
            <span><?= e(t('admin.category_has_posts', [
                'name' => localized($category, 'name'),
                'count' => $postCount,
            ])) ?></span>
        </div>
        <h2 id="category-blocked-title"><?= e(localized($category, 'name')) ?></h2>
        <p class="field-help"><?= e(t('admin.delete_category_warning')) ?></p>
        <div class="form-actions">
            <a class="btn btn-ink" href="<?= e(url('admin/posts.php?category=' . rawurlencode((string) $category['slug']))) ?>">
                <?= e(t('admin.manage_posts')) ?>
            </a>
            <a class="btn btn-outline-ink" href="<?= e(url('admin/categories.php')) ?>"><?= e(t('admin.cancel')) ?></a>
        </div>
    </section>
<?php else: ?>
    <section class="danger-panel" aria-labelledby="delete-category-title">
        <span class="danger-icon" aria-hidden="true"><?= icon('trash') ?></span>
        <h2 id="delete-category-title"><?= e(t('admin.delete_category_title')) ?></h2>
        <p><?= e(t('admin.delete_category_warning')) ?></p>

        <div class="delete-summary">
            <span class="accent-swatch accent-swatch--<?= e((string) $category['accent']) ?>" aria-hidden="true"></span>
            <div>
                <strong><?= e(localized($category, 'name')) ?></strong>
                <span dir="ltr"><?= e((string) $category['slug']) ?></span>
            </div>
        </div>

        <form method="post" action="<?= e(url('admin/category-delete.php?id=' . (int) $category['id'])) ?>" class="danger-actions">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
            <button type="submit" class="btn btn-danger-ink"><?= icon('trash') ?><span><?= e(t('admin.confirm_delete')) ?></span></button>
            <a class="btn btn-outline-ink" href="<?= e(url('admin/categories.php')) ?>"><?= e(t('admin.cancel')) ?></a>
        </form>
    </section>
<?php endif; ?>
