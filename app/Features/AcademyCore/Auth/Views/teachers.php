<?php

declare(strict_types=1);

/** @var array<string, string> $old */
/** @var array<string, string> $errors */
/** @var string|null $inviteLink */
?>
<section class="admin-section">
    <div class="section-heading section-heading--split">
        <div>
            <span class="eyebrow"><?= e(t('nav.teachers')) ?></span>
            <h1><?= e(t('teachers.title')) ?></h1>
            <p><?= e(t('teachers.lead')) ?></p>
        </div>
    </div>

    <div class="content-card teacher-invite-card">
        <form method="post" action="<?= e(url('admin/teachers.php')) ?>" novalidate>
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="form-field">
                    <label for="email"><?= e(t('teachers.email')) ?></label>
                    <input id="email" name="email" type="email" class="form-control<?= e(invalid_class($errors, 'email')) ?>"
                           value="<?= e($old['email']) ?>" maxlength="190" required>
                    <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
                </div>
                <div class="form-field">
                    <label for="subject"><?= e(t('teachers.subject')) ?></label>
                    <input id="subject" name="subject" class="form-control<?= e(invalid_class($errors, 'subject')) ?>"
                           value="<?= e($old['subject']) ?>" maxlength="120" required>
                    <?php if (isset($errors['subject'])): ?><p class="field-error"><?= e($errors['subject']) ?></p><?php endif; ?>
                </div>
                <div class="form-field">
                    <label for="grade"><?= e(t('teachers.grade')) ?></label>
                    <input id="grade" name="grade" class="form-control<?= e(invalid_class($errors, 'grade')) ?>"
                           value="<?= e($old['grade']) ?>" maxlength="120" required>
                    <?php if (isset($errors['grade'])): ?><p class="field-error"><?= e($errors['grade']) ?></p><?php endif; ?>
                </div>
            </div>
            <button class="btn btn-gold btn-lg" type="submit"><?= icon('plus') ?><span><?= e(t('teachers.create')) ?></span></button>
        </form>

        <?php if ($inviteLink !== null): ?>
            <div class="invite-result" role="status">
                <strong><?= e(t('teachers.invite_link')) ?></strong>
                <input class="form-control" type="text" value="<?= e($inviteLink) ?>" readonly onclick="this.select()">
                <p><?= icon('clock') ?><?= e(t('teachers.expires')) ?></p>
                <small><?= e(t('teachers.link_help')) ?></small>
            </div>
        <?php endif; ?>
    </div>
</section>
