<?php

declare(strict_types=1);

use App\Core\Support\Config;

/** @var string $mode */
/** @var string $action */
/** @var array<string, mixed>|null $post */
/** @var array<string, mixed> $old */
/** @var array<string, string> $errors */
/** @var list<array<string, mixed>> $categories */

$isEdit = $mode === 'edit';
$coverOptions = Config::get('media.covers', []);
$coverOptions = is_array($coverOptions) ? $coverOptions : [];
$selectedCover = (string) ($old['cover_key'] ?? Config::get('media.default_cover', 'books'));
$selectedCategory = (int) ($old['category_id'] ?? 0);
$selectedStatus = (string) ($old['status'] ?? 'draft');
$isFeatured = (int) ($old['is_featured'] ?? 0) === 1;
$hasCategories = $categories !== [];
?>
<div class="admin-page-head">
    <div>
        <a class="back-link" href="<?= e(url('admin/posts.php')) ?>"><?= e(t('admin.posts_title')) ?></a>
        <h1><?= e($isEdit ? t('admin.form_edit_post') : t('admin.form_create_post')) ?></h1>
        <p><?= e(t('admin.posts_lead')) ?></p>
    </div>
    <?php if ($isEdit && is_array($post) && $post['status'] === 'published'): ?>
        <div class="admin-page-actions">
            <a class="btn btn-outline-ink" href="<?= e(url('post.php?id=' . (int) $post['id'])) ?>">
                <?= icon('eye') ?><span><?= e(t('admin.view')) ?></span>
            </a>
        </div>
    <?php endif; ?>
</div>

<?php if (!$hasCategories): ?>
    <div class="alert alert-warning app-alert admin-notice" role="alert">
        <?= icon('book') ?>
        <span><?= e(t('admin.need_category')) ?></span>
        <a href="<?= e(url('admin/category-create.php')) ?>"><?= e(t('admin.add_category')) ?></a>
    </div>
<?php endif; ?>

<?php if ($errors !== []): ?>
    <?php require APP_ROOT . '/app/Shared/Components/form-errors.php'; ?>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="admin-form" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <div class="editor-grid">
        <div class="editor-main">
            <section class="panel" aria-labelledby="arabic-panel-title">
                <div class="panel-head">
                    <h2 id="arabic-panel-title"><?= e(t('admin.section_ar')) ?></h2>
                    <span class="panel-hint" lang="ar">RTL</span>
                </div>

                <div class="form-field">
                    <label for="title_ar"><?= e(t('admin.field_title_ar')) ?></label>
                    <input type="text" id="title_ar" name="title_ar" value="<?= e((string) ($old['title_ar'] ?? '')) ?>"
                           class="form-control <?= e(trim(invalid_class($errors, 'title_ar'))) ?>"
                           maxlength="200" required lang="ar" dir="rtl"
                           <?= isset($errors['title_ar']) ? 'aria-invalid="true" aria-describedby="title_ar-error"' : '' ?>>
                    <?php if (isset($errors['title_ar'])): ?>
                        <p class="field-error" id="title_ar-error"><?= e($errors['title_ar']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="excerpt_ar"><?= e(t('admin.field_excerpt_ar')) ?></label>
                    <textarea id="excerpt_ar" name="excerpt_ar" rows="3" maxlength="500" required
                              class="form-control <?= e(trim(invalid_class($errors, 'excerpt_ar'))) ?>"
                              lang="ar" dir="rtl"
                              aria-describedby="excerpt_ar-help<?= isset($errors['excerpt_ar']) ? ' excerpt_ar-error' : '' ?>"><?= e((string) ($old['excerpt_ar'] ?? '')) ?></textarea>
                    <p class="field-help" id="excerpt_ar-help"><?= e(t('admin.excerpt_help')) ?></p>
                    <?php if (isset($errors['excerpt_ar'])): ?>
                        <p class="field-error" id="excerpt_ar-error"><?= e($errors['excerpt_ar']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="body_ar"><?= e(t('admin.field_body_ar')) ?></label>
                    <textarea id="body_ar" name="body_ar" rows="12" maxlength="20000" required
                              class="form-control form-control-body <?= e(trim(invalid_class($errors, 'body_ar'))) ?>"
                              lang="ar" dir="rtl"
                              aria-describedby="body_ar-help<?= isset($errors['body_ar']) ? ' body_ar-error' : '' ?>"><?= e((string) ($old['body_ar'] ?? '')) ?></textarea>
                    <p class="field-help" id="body_ar-help"><?= e(t('admin.body_help')) ?></p>
                    <?php if (isset($errors['body_ar'])): ?>
                        <p class="field-error" id="body_ar-error"><?= e($errors['body_ar']) ?></p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="panel" aria-labelledby="english-panel-title">
                <div class="panel-head">
                    <h2 id="english-panel-title"><?= e(t('admin.section_en')) ?></h2>
                    <span class="panel-hint" lang="en">LTR</span>
                </div>

                <div class="form-field">
                    <label for="title_en"><?= e(t('admin.field_title_en')) ?></label>
                    <input type="text" id="title_en" name="title_en" value="<?= e((string) ($old['title_en'] ?? '')) ?>"
                           class="form-control <?= e(trim(invalid_class($errors, 'title_en'))) ?>"
                           maxlength="200" required lang="en" dir="ltr"
                           <?= isset($errors['title_en']) ? 'aria-invalid="true" aria-describedby="title_en-error"' : '' ?>>
                    <?php if (isset($errors['title_en'])): ?>
                        <p class="field-error" id="title_en-error"><?= e($errors['title_en']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="excerpt_en"><?= e(t('admin.field_excerpt_en')) ?></label>
                    <textarea id="excerpt_en" name="excerpt_en" rows="3" maxlength="500" required
                              class="form-control <?= e(trim(invalid_class($errors, 'excerpt_en'))) ?>"
                              lang="en" dir="ltr"
                              aria-describedby="excerpt_en-help<?= isset($errors['excerpt_en']) ? ' excerpt_en-error' : '' ?>"><?= e((string) ($old['excerpt_en'] ?? '')) ?></textarea>
                    <p class="field-help" id="excerpt_en-help"><?= e(t('admin.excerpt_help')) ?></p>
                    <?php if (isset($errors['excerpt_en'])): ?>
                        <p class="field-error" id="excerpt_en-error"><?= e($errors['excerpt_en']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="body_en"><?= e(t('admin.field_body_en')) ?></label>
                    <textarea id="body_en" name="body_en" rows="12" maxlength="20000" required
                              class="form-control form-control-body <?= e(trim(invalid_class($errors, 'body_en'))) ?>"
                              lang="en" dir="ltr"
                              aria-describedby="body_en-help<?= isset($errors['body_en']) ? ' body_en-error' : '' ?>"><?= e((string) ($old['body_en'] ?? '')) ?></textarea>
                    <p class="field-help" id="body_en-help"><?= e(t('admin.body_help')) ?></p>
                    <?php if (isset($errors['body_en'])): ?>
                        <p class="field-error" id="body_en-error"><?= e($errors['body_en']) ?></p>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <aside class="editor-side">
            <section class="panel" aria-labelledby="publishing-panel-title">
                <div class="panel-head">
                    <h2 id="publishing-panel-title"><?= e(t('admin.section_publish')) ?></h2>
                </div>

                <div class="form-field">
                    <label for="category_id"><?= e(t('admin.field_category')) ?></label>
                    <select id="category_id" name="category_id" class="form-select <?= e(trim(invalid_class($errors, 'category_id'))) ?>"
                            required <?= !$hasCategories ? 'disabled' : '' ?>
                            <?= isset($errors['category_id']) ? 'aria-invalid="true" aria-describedby="category_id-error"' : '' ?>>
                        <option value=""><?= e(t('admin.field_category')) ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>"
                                <?= $selectedCategory === (int) $category['id'] ? 'selected' : '' ?>>
                                <?= e(localized($category, 'name')) ?>
                                <?= (int) $category['post_count'] > 0 ? ' (' . (int) $category['post_count'] . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category_id'])): ?>
                        <p class="field-error" id="category_id-error"><?= e($errors['category_id']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="status"><?= e(t('admin.field_status')) ?></label>
                    <select id="status" name="status" class="form-select">
                        <option value="draft" <?= $selectedStatus === 'draft' ? 'selected' : '' ?>><?= e(t('admin.status_draft')) ?></option>
                        <option value="published" <?= $selectedStatus === 'published' ? 'selected' : '' ?>><?= e(t('admin.status_published')) ?></option>
                    </select>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured"
                           value="1" <?= $isFeatured ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_featured"><?= e(t('admin.field_featured')) ?></label>
                </div>

                <div class="form-field">
                    <label for="reading_minutes"><?= e(t('admin.field_reading')) ?></label>
                    <input type="number" id="reading_minutes" name="reading_minutes" inputmode="numeric"
                           min="1" max="60" step="1" required
                           value="<?= e((string) ($old['reading_minutes'] ?? 5)) ?>"
                           class="form-control <?= e(trim(invalid_class($errors, 'reading_minutes'))) ?>"
                           <?= isset($errors['reading_minutes']) ? 'aria-invalid="true" aria-describedby="reading_minutes-error"' : '' ?>>
                    <?php if (isset($errors['reading_minutes'])): ?>
                        <p class="field-error" id="reading_minutes-error"><?= e($errors['reading_minutes']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="slug"><?= e(t('admin.field_slug')) ?></label>
                    <input type="text" id="slug" name="slug" value="<?= e((string) ($old['slug'] ?? '')) ?>"
                           class="form-control <?= e(trim(invalid_class($errors, 'slug'))) ?>"
                           maxlength="180" dir="ltr" placeholder="my-article-slug"
                           aria-describedby="slug-help<?= isset($errors['slug']) ? ' slug-error' : '' ?>">
                    <p class="field-help" id="slug-help"><?= e(t('admin.slug_help')) ?></p>
                    <?php if (isset($errors['slug'])): ?>
                        <p class="field-error" id="slug-error"><?= e($errors['slug']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-ink btn-block" <?= !$hasCategories ? 'disabled' : '' ?>>
                        <?= icon('check') ?><span><?= e(t('admin.save_post')) ?></span>
                    </button>
                    <a class="btn btn-outline-ink" href="<?= e(url('admin/posts.php')) ?>"><?= e(t('admin.cancel')) ?></a>
                </div>
            </section>

            <section class="panel" aria-labelledby="cover-panel-title">
                <div class="panel-head">
                    <h2 id="cover-panel-title"><?= e(t('admin.field_cover')) ?></h2>
                </div>
                <p class="field-help"><?= e(t('admin.cover_help')) ?></p>

                <div class="cover-options">
                    <?php foreach ($coverOptions as $key => $cover): ?>
                        <label class="cover-option">
                            <input type="radio" name="cover_key" value="<?= e((string) $key) ?>"
                                <?= $selectedCover === (string) $key ? 'checked' : '' ?>>
                            <img src="<?= e(asset((string) $cover['file'])) ?>" alt="" width="240" height="160" loading="lazy" decoding="async">
                            <span><?= e(t((string) $cover['label'])) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['cover_key'])): ?>
                    <p class="field-error"><?= e($errors['cover_key']) ?></p>
                <?php endif; ?>

                <hr>
                <div class="form-field">
                    <label for="cover_image_url"><?= e(t('media.url_label')) ?></label>
                    <input type="url" id="cover_image_url" name="cover_image_url" class="form-control"
                           value="<?= e((string) ($old['cover_image_url'] ?? '')) ?>" maxlength="2048"
                           placeholder="https://example.com/image.jpg" inputmode="url">
                    <p class="field-help"><?= e(t('media.url_help')) ?></p>
                </div>
                <div class="form-field">
                    <label for="cover_image_upload"><?= e(t('media.upload_label')) ?></label>
                    <input type="file" id="cover_image_upload" name="cover_image_upload" class="form-control"
                           accept="image/jpeg,image/png,image/webp">
                    <p class="field-help"><?= e(t('media.upload_help')) ?></p>
                </div>
                <?php if (isset($errors['cover_image'])): ?>
                    <p class="field-error"><?= e($errors['cover_image']) ?></p>
                <?php endif; ?>
            </section>
        </aside>
    </div>
</form>
