<?php

declare(strict_types=1);

/** @var int $page */
/** @var int $pages */
if ($pages <= 1) {
    return;
}

$page = max(1, min($page, $pages));
$start = max(1, $page - 2);
$end = min($pages, $start + 4);
$start = max(1, $end - 4);
?>
<nav class="pagination-wrap" aria-label="<?= e(t('posts.pagination')) ?>">
    <ul class="pagination">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <?php if ($page <= 1): ?>
                <span class="page-link" aria-disabled="true"><?= e(t('posts.previous')) ?></span>
            <?php else: ?>
                <a class="page-link" href="<?= e(query_url(['page' => $page - 1])) ?>" rel="prev"><?= e(t('posts.previous')) ?></a>
            <?php endif; ?>
        </li>

        <?php for ($number = $start; $number <= $end; $number++): ?>
            <li class="page-item <?= $number === $page ? 'active' : '' ?>">
                <?php if ($number === $page): ?>
                    <span class="page-link" aria-current="page"><?= e((string) $number) ?></span>
                <?php else: ?>
                    <a class="page-link" href="<?= e(query_url(['page' => $number])) ?>"><?= e((string) $number) ?></a>
                <?php endif; ?>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
            <?php if ($page >= $pages): ?>
                <span class="page-link" aria-disabled="true"><?= e(t('posts.next')) ?></span>
            <?php else: ?>
                <a class="page-link" href="<?= e(query_url(['page' => $page + 1])) ?>" rel="next"><?= e(t('posts.next')) ?></a>
            <?php endif; ?>
        </li>
    </ul>
    <p class="pagination-status"><?= e(t('posts.page_of', ['page' => $page, 'pages' => $pages])) ?></p>
</nav>
