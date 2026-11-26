<?php

declare(strict_types=1);

/** @var array<string, string> $errors */
/** @var string $email */
?>
<section class="auth-card">
    <span class="eyebrow"><?= e(t('auth.login_title')) ?></span>
    <h1><?= e(t('auth.login_title')) ?></h1>
    <p class="auth-lead"><?= e(t('auth.login_lead')) ?></p>

    <?php if (isset($errors['form'])): ?>
        <div class="alert alert-danger app-alert" role="alert">
            <?= icon('lock') ?><span><?= e($errors['form']) ?></span>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('login.php')) ?>" novalidate>
        <?= csrf_field() ?>

        <div class="form-field">
            <label for="email"><?= e(t('auth.email')) ?></label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>"
                   class="form-control <?= e(trim(invalid_class($errors, 'email'))) ?>"
                   autocomplete="username" inputmode="email" maxlength="190" required autofocus
                   aria-describedby="<?= isset($errors['email']) ? 'email-error' : '' ?>"
                   <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>>
            <?php if (isset($errors['email'])): ?>
                <p class="field-error" id="email-error"><?= e($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-field">
            <label for="password"><?= e(t('auth.password')) ?></label>
            <input type="password" id="password" name="password"
                   class="form-control <?= e(trim(invalid_class($errors, 'password'))) ?>"
                   autocomplete="current-password" maxlength="200" required
                   aria-describedby="<?= isset($errors['password']) ? 'password-error' : '' ?>"
                   <?= isset($errors['password']) ? 'aria-invalid="true"' : '' ?>>
            <?php if (isset($errors['password'])): ?>
                <p class="field-error" id="password-error"><?= e($errors['password']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-ink btn-lg btn-block">
            <span><?= e(t('auth.submit')) ?></span><?= icon('arrow') ?>
        </button>
    </form>

    <p class="auth-note"><?= icon('shield') ?><span><?= e(t('auth.secure_note')) ?></span></p>
</section>
