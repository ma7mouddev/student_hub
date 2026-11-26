<?php

declare(strict_types=1);

/** @var array<string, mixed> $admin */
/** @var array<string, string> $errors */
?>
<div class="admin-page-head">
    <div>
        <span class="eyebrow"><?= e(t('nav.password')) ?></span>
        <h1><?= e(t('auth.password_title')) ?></h1>
        <p><?= e(t('auth.password_lead')) ?></p>
    </div>
</div>

<?php if (!empty($admin['must_change_password'])): ?>
    <div class="alert alert-warning app-alert admin-notice" role="alert">
        <?= icon('lock') ?><span><?= e(t('admin.password_notice')) ?></span>
    </div>
<?php endif; ?>

<section class="panel panel-narrow">
    <?php if ($errors !== []): ?>
        <?php require APP_ROOT . '/app/Shared/Components/form-errors.php'; ?>
    <?php endif; ?>

    <form method="post" action="<?= e(url('admin/password.php')) ?>" class="admin-form" novalidate>
        <?= csrf_field() ?>

        <div class="form-field">
            <label for="current_password"><?= e(t('auth.current_password')) ?></label>
            <input type="password" id="current_password" name="current_password"
                   class="form-control <?= e(trim(invalid_class($errors, 'current_password'))) ?>"
                   autocomplete="current-password" maxlength="200" required
                   <?= isset($errors['current_password']) ? 'aria-invalid="true" aria-describedby="current_password-error"' : '' ?>>
            <?php if (isset($errors['current_password'])): ?>
                <p class="field-error" id="current_password-error"><?= e($errors['current_password']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-field">
            <label for="new_password"><?= e(t('auth.new_password')) ?></label>
            <input type="password" id="new_password" name="new_password"
                   class="form-control <?= e(trim(invalid_class($errors, 'new_password'))) ?>"
                   autocomplete="new-password" minlength="12" maxlength="200" required
                   aria-describedby="new_password-help<?= isset($errors['new_password']) ? ' new_password-error' : '' ?>">
            <p class="field-help" id="new_password-help"><?= e(t('auth.password_hint')) ?></p>
            <?php if (isset($errors['new_password'])): ?>
                <p class="field-error" id="new_password-error"><?= e($errors['new_password']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-field">
            <label for="confirm_password"><?= e(t('auth.confirm_password')) ?></label>
            <input type="password" id="confirm_password" name="confirm_password"
                   class="form-control <?= e(trim(invalid_class($errors, 'confirm_password'))) ?>"
                   autocomplete="new-password" minlength="12" maxlength="200" required
                   <?= isset($errors['confirm_password']) ? 'aria-invalid="true" aria-describedby="confirm_password-error"' : '' ?>>
            <?php if (isset($errors['confirm_password'])): ?>
                <p class="field-error" id="confirm_password-error"><?= e($errors['confirm_password']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-ink"><?= icon('lock') ?><span><?= e(t('auth.change_submit')) ?></span></button>
            <a class="btn btn-outline-ink" href="<?= e(url('admin/index.php')) ?>"><?= e(t('admin.cancel')) ?></a>
        </div>
    </form>
</section>
