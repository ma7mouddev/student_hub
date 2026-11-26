<?php

declare(strict_types=1);

/** @var array<string, mixed> $post */
?>
<div class="admin-page-head">
    <div>
        <a class="back-link" href="<?= e(url('admin/posts.php')) ?>"><?= e(t('admin.posts_title')) ?></a>
        <h1><?= e(t('admin.delete_post_title')) ?></h1>
        <p><?= e(t('admin.delete_post_warning')) ?></p>
    </div>
</div>

<section class="danger-panel" aria-labelledby="delete-post-title">
    <span class="danger-icon" aria-hidden="true"><?= icon('trash') ?></span>
    <h2 id="delete-post-title"><?= e(t('admin.delete_post_title')) ?></h2>
    <p><?= e(t('admin.delete_post_warning')) ?></p>

    <div class="delete-summary">
        <img src="<?= e(cover_url((string) $post['cover_key'])) ?>" alt="" width="120" height="90" decoding="async">
        <div>
            <strong><?= e(localized($post, 'title')) ?></strong>
            <span><?= e(localized($post, 'category_name')) ?> · <?= e((string) $post['slug']) ?></span>
            <span class="status-badge status-<?= e((string) $post['status']) ?>">
                <?= e($post['status'] === 'published' ? t('admin.status_published') : t('admin.status_draft')) ?>
            </span>
        </div>
    </div>

    <form method="post" action="<?= e(url('admin/post-delete.php?id=' . (int) $post['id'])) ?>" class="danger-actions">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
        <button type="submit" class="btn btn-danger-ink"><?= icon('trash') ?><span><?= e(t('admin.confirm_delete')) ?></span></button>
        <a class="btn btn-outline-ink" href="<?= e(url('admin/posts.php')) ?>"><?= e(t('admin.cancel')) ?></a>
    </form>
</section>
