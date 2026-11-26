<?php

declare(strict_types=1);

/** @var array<string, mixed>|null $featured */
/** @var list<array<string, mixed>> $latest */
/** @var list<array<string, mixed>> $categories */
/** @var array{posts: int, categories: int} $stats */
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="eyebrow"><?= e(t('home.eyebrow')) ?></span>
            <h1 class="hero-title">
                <span><?= e(t('home.title_1')) ?></span>
                <em><?= e(t('home.title_2')) ?></em>
            </h1>
            <p class="hero-lead"><?= e(t('home.lead')) ?></p>

            <div class="hero-actions">
                <a class="btn btn-gold btn-lg" href="<?= e(url('posts.php')) ?>">
                    <span><?= e(t('home.cta_articles')) ?></span><?= icon('arrow') ?>
                </a>
                <a class="btn btn-ghost btn-lg" href="<?= e(url('about.php')) ?>"><?= e(t('home.cta_about')) ?></a>
            </div>

            <dl class="hero-stats">
                <div>
                    <dt><?= e(t('home.stat_posts')) ?></dt>
                    <dd><?= e((string) ($stats['posts'] ?? 0)) ?></dd>
                </div>
                <div>
                    <dt><?= e(t('home.stat_categories')) ?></dt>
                    <dd><?= e((string) ($stats['categories'] ?? 0)) ?></dd>
                </div>
                <div>
                    <dt><?= e(t('home.stat_languages')) ?></dt>
                    <dd class="stat-text"><?= e(t('home.stat_languages_value')) ?></dd>
                </div>
            </dl>
        </div>

        <figure class="hero-figure">
            <div class="hero-image-frame">
                <img src="<?= e(asset('img/hero.jpg')) ?>" alt="<?= e(cover_alt('study')) ?>"
                     width="1200" height="801" fetchpriority="high">
                <span class="hero-stamp" aria-hidden="true"><?= e(date('Y')) ?></span>
            </div>
            <figcaption>
                <span class="hero-caption-line" aria-hidden="true"></span>
                <?= e(t('home.hero_caption')) ?>
            </figcaption>
        </figure>
    </div>
</section>

<section class="section section-paths" id="learning-paths" aria-labelledby="paths-title">
    <div class="container">
        <header class="section-head">
            <div>
                <span class="eyebrow"><?= e(t('categories.lead')) ?></span>
                <h2 class="section-title" id="paths-title"><?= e(t('home.categories_title')) ?></h2>
            </div>
            <p class="section-lead"><?= e(t('home.categories_lead')) ?></p>
        </header>

        <?php if ($categories === []): ?>
            <div class="empty-state">
                <?= icon('book') ?>
                <p><?= e(t('categories.empty')) ?></p>
            </div>
        <?php else: ?>
            <div class="path-grid">
                <?php foreach ($categories as $index => $category): ?>
                    <a class="path-card path-card--<?= e((string) $category['accent']) ?>"
                       href="<?= e(url('posts.php?category=' . rawurlencode((string) $category['slug']))) ?>">
                        <span class="path-number"><?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                        <h3 class="path-name"><?= e(localized($category, 'name')) ?></h3>
                        <p class="path-description"><?= e(localized($category, 'description')) ?></p>
                        <span class="path-footer">
                            <span><?= e(t('categories.count', ['count' => (int) $category['post_count']])) ?></span>
                            <?= icon('arrow') ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <a class="text-link" href="<?= e(url('posts.php')) ?>">
            <span><?= e(t('home.categories_all')) ?></span><?= icon('arrow') ?>
        </a>
    </div>
</section>

<?php if (is_array($featured)): ?>
    <section class="section section-featured" aria-labelledby="featured-title">
        <div class="container">
            <div class="featured-grid">
                <a class="featured-media" href="<?= e(url('post.php?id=' . (int) $featured['id'])) ?>" tabindex="-1" aria-hidden="true">
                    <img src="<?= e(cover_url((string) $featured['cover_key'])) ?>"
                         alt="" width="800" height="600" loading="lazy" decoding="async">
                    <span class="featured-ribbon"><?= e(t('home.featured')) ?></span>
                </a>

                <div class="featured-content">
                    <div class="post-kicker">
                        <a class="post-category post-category--<?= e((string) $featured['category_accent']) ?>"
                           href="<?= e(url('posts.php?category=' . rawurlencode((string) $featured['category_slug']))) ?>">
                            <?= e(localized($featured, 'category_name')) ?>
                        </a>
                        <span class="meta-dot" aria-hidden="true"></span>
                        <span><?= e(t('posts.reading_time', ['minutes' => (int) $featured['reading_minutes']])) ?></span>
                    </div>

                    <h2 class="featured-title" id="featured-title">
                        <a href="<?= e(url('post.php?id=' . (int) $featured['id'])) ?>"><?= e(localized($featured, 'title')) ?></a>
                    </h2>
                    <p class="featured-excerpt"><?= e(localized($featured, 'excerpt')) ?></p>
                    <div class="post-meta">
                        <time datetime="<?= e(str_replace(' ', 'T', (string) $featured['published_at']) . 'Z') ?>">
                            <?= e(format_date((string) $featured['published_at'])) ?>
                        </time>
                    </div>
                    <a class="btn btn-ink" href="<?= e(url('post.php?id=' . (int) $featured['id'])) ?>">
                        <span><?= e(t('posts.read_article')) ?></span><?= icon('arrow') ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($latest !== []): ?>
    <section class="section" aria-labelledby="latest-title">
        <div class="container">
            <header class="section-head">
                <div>
                    <span class="eyebrow"><?= e(t('posts.eyebrow')) ?></span>
                    <h2 class="section-title" id="latest-title"><?= e(t('home.latest_title')) ?></h2>
                </div>
                <p class="section-lead"><?= e(t('home.latest_lead')) ?></p>
            </header>

            <div class="post-grid">
                <?php foreach ($latest as $post): ?>
                    <article class="post-card">
                        <a class="post-card-media" href="<?= e(url('post.php?id=' . (int) $post['id'])) ?>" tabindex="-1" aria-hidden="true">
                            <img src="<?= e(cover_url((string) $post['cover_key'])) ?>" alt=""
                                 width="800" height="600" loading="lazy" decoding="async">
                        </a>
                        <div class="post-card-body">
                            <div class="post-kicker">
                                <span class="post-category post-category--<?= e((string) $post['category_accent']) ?>">
                                    <?= e(localized($post, 'category_name')) ?>
                                </span>
                                <span class="meta-dot" aria-hidden="true"></span>
                                <span><?= e(t('posts.reading_time', ['minutes' => (int) $post['reading_minutes']])) ?></span>
                            </div>
                            <h3 class="post-card-title">
                                <a href="<?= e(url('post.php?id=' . (int) $post['id'])) ?>"><?= e(localized($post, 'title')) ?></a>
                            </h3>
                            <p class="post-card-excerpt"><?= e(excerpt(localized($post, 'excerpt'), 130)) ?></p>
                            <div class="post-meta">
                                <time datetime="<?= e(str_replace(' ', 'T', (string) $post['published_at']) . 'Z') ?>">
                                    <?= e(format_date((string) $post['published_at'])) ?>
                                </time>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <a class="text-link" href="<?= e(url('posts.php')) ?>">
                <span><?= e(t('home.latest_all')) ?></span><?= icon('arrow') ?>
            </a>
        </div>
    </section>
<?php elseif (!is_array($featured)): ?>
    <section class="section">
        <div class="container">
            <div class="empty-state">
                <?= icon('book') ?>
                <p><?= e(t('home.empty_posts')) ?></p>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="section section-principles" aria-labelledby="principles-title">
    <div class="container">
        <div class="principles-layout">
            <div class="principles-intro">
                <span class="eyebrow"><?= e(t('home.principles_title')) ?></span>
                <h2 class="section-title" id="principles-title"><?= e(t('home.principles_lead')) ?></h2>
                <p><?= e(t('home.categories_lead')) ?></p>
            </div>

            <div class="principle-list">
                <article class="principle">
                    <span class="principle-number">01</span>
                    <div>
                        <h3><?= e(t('home.principle_1_title')) ?></h3>
                        <p><?= e(t('home.principle_1_text')) ?></p>
                    </div>
                </article>
                <article class="principle">
                    <span class="principle-number">02</span>
                    <div>
                        <h3><?= e(t('home.principle_2_title')) ?></h3>
                        <p><?= e(t('home.principle_2_text')) ?></p>
                    </div>
                </article>
                <article class="principle">
                    <span class="principle-number">03</span>
                    <div>
                        <h3><?= e(t('home.principle_3_title')) ?></h3>
                        <p><?= e(t('home.principle_3_text')) ?></p>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-band-inner">
        <div>
            <span class="eyebrow eyebrow-dark"><?= e(t('app.est')) ?></span>
            <h2><?= e(t('home.band_title')) ?></h2>
            <p><?= e(t('home.band_text')) ?></p>
        </div>
        <a class="btn btn-ink btn-lg" href="<?= e(url('posts.php')) ?>">
            <span><?= e(t('home.band_cta')) ?></span><?= icon('arrow') ?>
        </a>
    </div>
</section>
