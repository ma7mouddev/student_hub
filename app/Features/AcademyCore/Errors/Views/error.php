<?php

declare(strict_types=1);

/** @var int $status */
/** @var string $message */
/** @var string|null $reference */
/** @var string|null $debugDetail */

$titles = [
    403 => t('errors.403_title'),
    404 => t('errors.404_title'),
    405 => t('errors.405_title'),
    419 => t('errors.419_title'),
    500 => t('errors.500_title'),
];
$title = $titles[$status] ?? t('errors.500_title');
?>
<section class="error-card">
    <span class="error-code" aria-hidden="true"><?= e((string) $status) ?></span>
    <span class="eyebrow"><?= e(t('app.name')) ?></span>
    <h1><?= e($title) ?></h1>
    <p class="error-text"><?= e($message) ?></p>

    <?php if (!empty($debugDetail)): ?>
        <pre class="error-debug" dir="ltr"><?= e((string) $debugDetail) ?></pre>
    <?php endif; ?>

    <?php if (!empty($reference)): ?>
        <p class="error-reference"><?= e(t('errors.reference')) ?>: <code dir="ltr"><?= e((string) $reference) ?></code></p>
    <?php endif; ?>

    <div class="error-actions">
        <a class="btn btn-ink" href="<?= e(url()) ?>"><?= e(t('errors.back_home')) ?></a>
        <a class="btn btn-outline-ink" href="<?= e(url('posts.php')) ?>"><?= e(t('nav.articles')) ?></a>
    </div>
</section>
