<?php

declare(strict_types=1);

/** @var list<array{type: string, message: string}> $messages */
if (empty($messages)) {
    return;
}
?>
<div class="flash-stack" aria-live="polite">
    <?php foreach ($messages as $message): ?>
        <?php
        $type = (string) ($message['type'] ?? 'info');
        $alertClass = match ($type) {
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            default => 'alert-info',
        };
        $role = $type === 'error' ? 'alert' : 'status';
        ?>
        <div class="alert <?= e($alertClass) ?> app-alert" role="<?= e($role) ?>">
            <?= $type === 'success' ? icon('check') : icon('shield') ?>
            <span><?= e((string) $message['message']) ?></span>
        </div>
    <?php endforeach; ?>
</div>
