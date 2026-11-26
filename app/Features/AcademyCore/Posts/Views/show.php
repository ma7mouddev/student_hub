<?php

declare(strict_types=1);

/** @var array<string, mixed> $post */
/** @var list<array<string, mixed>> $related */
?>
<article class="article">
    <div class="container article-container">
        <nav class="breadcrumb-nav" aria-label="<?= e(t('nav.articles')) ?>">
            <a href="<?= e(url()) ?>"><?= e(t('nav.home')) ?></a>
            <span aria-hidden="true">/</span>
            <a href="<?= e(url('posts.php')) ?>"><?= e(t('nav.articles')) ?></a>
            <span aria-hidden="true">/</span>
            <a href="<?= e(url('posts.php?category=' . rawurlencode((string) $post['category_slug']))) ?>">
                <?= e(localized($post, 'category_name')) ?>
            </a>
        </nav>

        <header class="article-header">
            <div class="post-kicker">
                <span class="post-category post-category--<?= e((string) $post['category_accent']) ?>">
                    <?= e(localized($post, 'category_name')) ?>
                </span>
                <span class="meta-dot" aria-hidden="true"></span>
                <span><?= e(t('posts.reading_time', ['minutes' => (int) $post['reading_minutes']])) ?></span>
                <span class="meta-dot" aria-hidden="true"></span>
                <time datetime="<?= e(str_replace(' ', 'T', (string) $post['published_at']) . 'Z') ?>">
                    <?= e(format_date((string) $post['published_at'])) ?>
                </time>
            </div>

            <h1 class="article-title"><?= e(localized($post, 'title')) ?></h1>
            <p class="article-lead"><?= e(localized($post, 'excerpt')) ?></p>
        </header>
    </div>

    <figure class="article-cover">
        <div class="container">
            <img src="<?= e(cover_url((string) $post['cover_key'])) ?>"
                 alt="<?= e(cover_alt((string) $post['cover_key'])) ?>"
                 width="1200" height="700">
        </div>
    </figure>

    <div class="container article-container">
        <div class="article-body">
            <?= render_article_body(localized($post, 'body')) ?>
        </div>

        <footer class="article-footer">
            <a class="text-link" href="<?= e(url('posts.php')) ?>">
                <?= icon('arrow') ?><span><?= e(t('posts.back')) ?></span>
            </a>
        </footer>
    </div>
</article>

<?php if ($related !== []): ?>
    <section class="section section-related" aria-labelledby="related-title">
        <div class="container">
            <header class="section-head">
                <div>
                    <span class="eyebrow"><?= e(localized($post, 'category_name')) ?></span>
                    <h2 class="section-title" id="related-title"><?= e(t('posts.related')) ?></h2>
                </div>
            </header>

            <div class="post-grid post-grid--three">
                <?php foreach ($related as $item): ?>
                    <article class="post-card post-card--compact">
                        <a class="post-card-media" href="<?= e(url('post.php?id=' . (int) $item['id'])) ?>" tabindex="-1" aria-hidden="true">
                            <img src="<?= e(cover_url((string) $item['cover_key'])) ?>" alt=""
                                 width="800" height="600" loading="lazy" decoding="async">
                        </a>
                        <div class="post-card-body">
                            <div class="post-kicker">
                                <span class="post-category post-category--<?= e((string) $item['category_accent']) ?>">
                                    <?= e(localized($item, 'category_name')) ?>
                                </span>
                            </div>
                            <h3 class="post-card-title">
                                <a href="<?= e(url('post.php?id=' . (int) $item['id'])) ?>"><?= e(localized($item, 'title')) ?></a>
                            </h3>
                            <div class="post-meta">
                                <time datetime="<?= e(str_replace(' ', 'T', (string) $item['published_at']) . 'Z') ?>">
                                    <?= e(format_date((string) $item['published_at'])) ?>
                                </time>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
