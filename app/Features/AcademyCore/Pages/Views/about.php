<?php

declare(strict_types=1);
?>
<section class="page-hero about-hero">
    <div class="container about-hero-grid">
        <div>
            <span class="eyebrow"><?= e(t('about.eyebrow')) ?></span>
            <h1><?= e(t('about.title')) ?></h1>
            <p class="page-lead"><?= e(t('about.lead')) ?></p>
        </div>
        <figure class="about-figure">
            <img src="<?= e(asset('img/library.jpg')) ?>" alt="<?= e(t('media.cover.graduation_alt')) ?>"
                 width="800" height="533" loading="lazy" decoding="async">
            <figcaption><?= e(t('about.figure_caption')) ?></figcaption>
        </figure>
    </div>
</section>

<section class="section">
    <div class="container about-grid">
        <div class="about-mission">
            <span class="eyebrow"><?= e(t('about.mission_title')) ?></span>
            <h2 class="section-title"><?= e(t('about.mission_title')) ?></h2>
            <p class="about-lead-text"><?= e(t('about.mission_p1')) ?></p>
            <p><?= e(t('about.mission_p2')) ?></p>
        </div>

        <aside class="about-offer" aria-labelledby="offer-title">
            <h2 id="offer-title"><?= e(t('about.offer_title')) ?></h2>
            <div class="offer-item">
                <span class="offer-index">01</span>
                <div>
                    <h3><?= e(t('about.offer_1_title')) ?></h3>
                    <p><?= e(t('about.offer_1_text')) ?></p>
                </div>
            </div>
            <div class="offer-item">
                <span class="offer-index">02</span>
                <div>
                    <h3><?= e(t('about.offer_2_title')) ?></h3>
                    <p><?= e(t('about.offer_2_text')) ?></p>
                </div>
            </div>
            <div class="offer-item">
                <span class="offer-index">03</span>
                <div>
                    <h3><?= e(t('about.offer_3_title')) ?></h3>
                    <p><?= e(t('about.offer_3_text')) ?></p>
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-band-inner">
        <div>
            <h2><?= e(t('about.closing_title')) ?></h2>
            <p><?= e(t('about.closing_text')) ?></p>
        </div>
        <a class="btn btn-ink" href="<?= e(url('posts.php')) ?>">
            <span><?= e(t('about.cta')) ?></span><?= icon('arrow') ?>
        </a>
    </div>
</section>
