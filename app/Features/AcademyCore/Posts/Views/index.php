<?php

declare(strict_types=1);

/** @var list<array<string, mixed>> $posts */
/** @var list<array<string, mixed>> $categories */
/** @var array<string, mixed>|null $category */
/** @var string $query */
/** @var int $total */
/** @var int $page */
/** @var int $pages */

$heading = t('posts.title');
$lead = t('posts.lead');

if (is_array($category)) {
    $heading = t('posts.category_heading', ['category' => localized($category, 'name')]);
    $description = localized($category, 'description');
    if ($description !== '') {
        $lead = $description;
    }
} elseif ($query !== '') {
    $heading = t('posts.search_results', ['query' => $query]);
}

$hasFilters = $query !== '' || is_array($category);
?>
<section class="page-hero page-hero--compact">
    <div class="container">
        <span class="eyebrow"><?= e(t('posts.eyebrow')) ?></span>
        <h1><?= e(t('posts.title')) ?></h1>
        <p class="page-lead"><?= e($lead) ?></p>
    </div>
</section>

<section class="section section-list">
    <div class="container">
        <form class="filter-bar" method="get" action="<?= e(url('posts.php')) ?>" role="search">
            <div class="filter-field filter-field--search">
                <label for="q"><?= e(t('posts.search_label')) ?></label>
                <div class="search-control">
                    <?= icon('search') ?>
                    <input type="search" id="q" name="q" value="<?= e($query) ?>" maxlength="80"
                           placeholder="<?= e(t('posts.search_placeholder')) ?>">
                </div>
            </div>

            <div class="filter-field">
                <label for="category"><?= e(t('posts.category_label')) ?></label>
                <select id="category" name="category" class="form-select">
                    <option value=""><?= e(t('posts.all_categories')) ?></option>
                    <?php foreach ($categories as $item): ?>
                        <option value="<?= e((string) $item['slug']) ?>"
                            <?= is_array($category) && $category['slug'] === $item['slug'] ? 'selected' : '' ?>>
                            <?= e(localized($item, 'name')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-ink"><?= e(t('posts.apply')) ?></button>
                <?php if ($hasFilters): ?>
                    <a class="filter-reset" href="<?= e(url('posts.php')) ?>"><?= e(t('posts.reset')) ?></a>
                <?php endif; ?>
            </div>
        </form>

        <div class="results-head">
            <div>
                <span class="eyebrow"><?= e(t('app.est')) ?></span>
                <h2><?= e($heading) ?></h2>
            </div>
            <p class="results-count"><?= e(t('posts.count', ['count' => $total])) ?></p>
        </div>

        <?php if ($posts === []): ?>
            <div class="empty-state empty-state--large">
                <?= icon('search') ?>
                <h2><?= e(t('posts.empty_title')) ?></h2>
                <p><?= e(t('posts.empty_text')) ?></p>
                <a class="btn btn-outline-ink" href="<?= e(url('posts.php')) ?>"><?= e(t('posts.empty_reset')) ?></a>
            </div>
        <?php else: ?>
            <div class="post-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="post-card">
                        <a class="post-card-media" href="<?= e(url('post.php?id=' . (int) $post['id'])) ?>" tabindex="-1" aria-hidden="true">
                            <img src="<?= e(cover_url((string) $post['cover_key'])) ?>" alt=""
                                 width="800" height="600" loading="lazy" decoding="async">
                        </a>
                        <div class="post-card-body">
                            <div class="post-kicker">
                                <a class="post-category post-category--<?= e((string) $post['category_accent']) ?>"
                                   href="<?= e(url('posts.php?category=' . rawurlencode((string) $post['category_slug']))) ?>">
                                    <?= e(localized($post, 'category_name')) ?>
                                </a>
                                <span class="meta-dot" aria-hidden="true"></span>
                                <span><?= e(t('posts.reading_time', ['minutes' => (int) $post['reading_minutes']])) ?></span>
                            </div>
                            <h2 class="post-card-title">
                                <a href="<?= e(url('post.php?id=' . (int) $post['id'])) ?>"><?= e(localized($post, 'title')) ?></a>
                            </h2>
                            <p class="post-card-excerpt"><?= e(excerpt(localized($post, 'excerpt'), 140)) ?></p>
                            <div class="post-meta">
                                <time datetime="<?= e(str_replace(' ', 'T', (string) $post['published_at']) . 'Z') ?>">
                                    <?= e(format_date((string) $post['published_at'])) ?>
                                </time>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php require APP_ROOT . '/app/Shared/Components/pagination.php'; ?>
        <?php endif; ?>
    </div>
</section>
