<?php

declare(strict_types=1);

/** @var int $status */
/** @var string $message */
/** @var string|null $reference */
/** @var string|null $debugDetail */
?>
<section class="error-card error-card-setup">
    <span class="error-code error-code-small" aria-hidden="true">503</span>
    <span class="eyebrow"><?= e(t('app.name')) ?></span>
    <h1><?= e(t('errors.setup_title')) ?></h1>
    <p class="error-text"><?= e($message ?: t('errors.setup_text')) ?></p>

    <ol class="setup-steps">
        <li><?= e(t('errors.setup_step_1')) ?></li>
        <li><?= e(t('errors.setup_step_2')) ?></li>
        <li><?= e(t('errors.setup_step_3')) ?></li>
        <li><?= e(t('errors.setup_step_4')) ?></li>
    </ol>

    <p class="setup-note"><?= icon('lock') ?><span><?= e(t('errors.setup_note')) ?></span></p>

    <?php if (!empty($debugDetail)): ?>
        <pre class="error-debug" dir="ltr"><?= e((string) $debugDetail) ?></pre>
    <?php endif; ?>

    <?php if (!empty($reference)): ?>
        <p class="error-reference"><?= e(t('errors.reference')) ?>: <code dir="ltr"><?= e((string) $reference) ?></code></p>
    <?php endif; ?>

    <div class="error-actions">
        <a class="btn btn-ink" href="<?= e(url()) ?>"><?= e(t('errors.back_home')) ?></a>
    </div>
</section>
