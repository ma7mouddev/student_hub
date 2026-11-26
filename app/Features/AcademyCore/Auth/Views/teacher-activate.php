<?php

declare(strict_types=1);

/** @var array<string, string> $errors */
/** @var string $token */
/** @var array<string, mixed> $invite */
?>
<section class="auth-card">
    <span class="eyebrow"><?= e(t('nav.teachers')) ?></span>
    <h1><?= e(t('teachers.activate_title')) ?></h1>
    <p class="auth-lead"><?= e(t('teachers.activate_lead')) ?></p>

    <?php if (isset($errors['form'])): ?>
        <div class="alert alert-danger app-alert" role="alert"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('teacher-activate.php?token=' . rawurlencode($token))) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="form-field">
            <label><?= e(t('teachers.email')) ?></label>
            <input class="form-control" value="<?= e((string) $invite['email']) ?>" readonly>
        </div>
        <div class="form-field">
            <label for="password"><?= e(t('auth.password')) ?></label>
            <input id="password" name="password" type="password" class="form-control<?= e(invalid_class($errors, 'password')) ?>"
                   autocomplete="new-password" maxlength="200" required autofocus>
            <?php if (isset($errors['password'])): ?><p class="field-error"><?= e($errors['password']) ?></p><?php endif; ?>
        </div>
        <button class="btn btn-ink btn-lg btn-block" type="submit"><span><?= e(t('teachers.activate')) ?></span><?= icon('arrow') ?></button>
    </form>
</section>
