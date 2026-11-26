<?php

declare(strict_types=1);

/** @var array<string, mixed> $category */
/** @var array<string, mixed> $old */
/** @var array<string, string> $errors */

$formAction = url('admin/category-edit.php?id=' . (int) $category['id']);
$formHeading = t('admin.edit_category');
$submitLabel = t('admin.save_category');
?>
<div class="admin-page-head">
    <div>
        <a class="back-link" href="<?= e(url('admin/categories.php')) ?>"><?= e(t('admin.categories_title')) ?></a>
        <h1><?= e(t('admin.edit_category')) ?></h1>
        <p><?= e(localized($category, 'name')) ?></p>
    </div>
</div>

<?php if ($errors !== []): ?>
    <?php require APP_ROOT . '/app/Shared/Components/form-errors.php'; ?>
<?php endif; ?>

<?php require __DIR__ . '/_form.php'; ?>
