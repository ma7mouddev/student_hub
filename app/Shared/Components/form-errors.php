<?php

declare(strict_types=1);

/** @var array<string, string> $errors */
if (empty($errors)) {
    return;
}

$messages = array_values(array_unique(array_filter($errors, static fn ($message): bool => is_string($message) && $message !== '')));
?>
<div class="form-error-summary" role="alert" tabindex="-1">
    <strong><?= e(t('admin.form_errors')) ?></strong>
    <ul>
        <?php foreach ($messages as $message): ?>
            <li><?= e($message) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
