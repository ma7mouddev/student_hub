<?php

declare(strict_types=1);

/** @var array<string, mixed> $old */
/** @var array<string, string> $errors */
/** @var string $formAction */
/** @var string $formHeading */
/** @var string $submitLabel */
?>
<form method="post" action="<?= e($formAction) ?>" class="admin-form" novalidate>
    <?= csrf_field() ?>

    <section class="panel" aria-labelledby="category-details-title">
        <div class="panel-head">
            <h2 id="category-details-title"><?= e($formHeading) ?></h2>
        </div>

        <div class="form-grid form-grid--two">
            <div class="form-field">
                <label for="name_ar"><?= e(t('admin.field_name_ar')) ?></label>
                <input type="text" id="name_ar" name="name_ar" value="<?= e((string) ($old['name_ar'] ?? '')) ?>"
                       class="form-control <?= e(trim(invalid_class($errors, 'name_ar'))) ?>"
                       maxlength="120" required lang="ar" dir="rtl"
                       <?= isset($errors['name_ar']) ? 'aria-invalid="true" aria-describedby="name_ar-error"' : '' ?>>
                <?php if (isset($errors['name_ar'])): ?>
                    <p class="field-error" id="name_ar-error"><?= e($errors['name_ar']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="name_en"><?= e(t('admin.field_name_en')) ?></label>
                <input type="text" id="name_en" name="name_en" value="<?= e((string) ($old['name_en'] ?? '')) ?>"
                       class="form-control <?= e(trim(invalid_class($errors, 'name_en'))) ?>"
                       maxlength="120" required lang="en" dir="ltr"
                       <?= isset($errors['name_en']) ? 'aria-invalid="true" aria-describedby="name_en-error"' : '' ?>>
                <?php if (isset($errors['name_en'])): ?>
                    <p class="field-error" id="name_en-error"><?= e($errors['name_en']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-field">
            <label for="slug"><?= e(t('admin.field_slug')) ?></label>
            <input type="text" id="slug" name="slug" value="<?= e((string) ($old['slug'] ?? '')) ?>"
                   class="form-control <?= e(trim(invalid_class($errors, 'slug'))) ?>"
                   maxlength="140" dir="ltr" placeholder="category-slug"
                   aria-describedby="slug-help<?= isset($errors['slug']) ? ' slug-error' : '' ?>">
            <p class="field-help" id="slug-help"><?= e(t('admin.slug_help')) ?></p>
            <?php if (isset($errors['slug'])): ?>
                <p class="field-error" id="slug-error"><?= e($errors['slug']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-grid form-grid--two">
            <div class="form-field">
                <label for="description_ar"><?= e(t('admin.field_description_ar')) ?> <span class="label-optional"><?= e(t('common.optional')) ?></span></label>
                <textarea id="description_ar" name="description_ar" rows="3" maxlength="500"
                          class="form-control <?= e(trim(invalid_class($errors, 'description_ar'))) ?>"
                          lang="ar" dir="rtl"><?= e((string) ($old['description_ar'] ?? '')) ?></textarea>
                <?php if (isset($errors['description_ar'])): ?>
                    <p class="field-error"><?= e($errors['description_ar']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="description_en"><?= e(t('admin.field_description_en')) ?> <span class="label-optional"><?= e(t('common.optional')) ?></span></label>
                <textarea id="description_en" name="description_en" rows="3" maxlength="500"
                          class="form-control <?= e(trim(invalid_class($errors, 'description_en'))) ?>"
                          lang="en" dir="ltr"><?= e((string) ($old['description_en'] ?? '')) ?></textarea>
                <?php if (isset($errors['description_en'])): ?>
                    <p class="field-error"><?= e($errors['description_en']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-grid form-grid--three">
            <div class="form-field">
                <label for="accent"><?= e(t('admin.field_accent')) ?></label>
                <select id="accent" name="accent" class="form-select">
                    <option value="gold" <?= ($old['accent'] ?? '') === 'gold' ? 'selected' : '' ?>><?= e(t('admin.accent_gold')) ?></option>
                    <option value="teal" <?= ($old['accent'] ?? '') === 'teal' ? 'selected' : '' ?>><?= e(t('admin.accent_teal')) ?></option>
                    <option value="sage" <?= ($old['accent'] ?? '') === 'sage' ? 'selected' : '' ?>><?= e(t('admin.accent_sage')) ?></option>
                </select>
            </div>

            <div class="form-field">
                <label for="status"><?= e(t('admin.field_status')) ?></label>
                <select id="status" name="status" class="form-select">
                    <option value="active" <?= ($old['status'] ?? '') === 'active' ? 'selected' : '' ?>><?= e(t('admin.status_active')) ?></option>
                    <option value="hidden" <?= ($old['status'] ?? '') === 'hidden' ? 'selected' : '' ?>><?= e(t('admin.status_hidden')) ?></option>
                </select>
            </div>

            <div class="form-field">
                <label for="sort_order"><?= e(t('admin.field_sort')) ?></label>
                <input type="number" id="sort_order" name="sort_order" min="0" max="999" step="1"
                       value="<?= e((string) ($old['sort_order'] ?? 0)) ?>"
                       class="form-control <?= e(trim(invalid_class($errors, 'sort_order'))) ?>"
                       <?= isset($errors['sort_order']) ? 'aria-invalid="true"' : '' ?>>
                <?php if (isset($errors['sort_order'])): ?>
                    <p class="field-error"><?= e($errors['sort_order']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-ink"><?= icon('check') ?><span><?= e($submitLabel) ?></span></button>
            <a class="btn btn-outline-ink" href="<?= e(url('admin/categories.php')) ?>"><?= e(t('admin.cancel')) ?></a>
        </div>
    </section>
</form>
