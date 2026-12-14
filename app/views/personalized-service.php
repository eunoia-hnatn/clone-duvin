<?php
declare(strict_types=1);
$contact = $site['contact'] ?? [];
?>
<main class="personalized-service">
    <section class="service-hero" aria-labelledby="service-title">
        <div class="service-hero__content">
            <nav class="service-breadcrumb" aria-label="Breadcrumb"><a href="/">Trang chủ</a><span aria-hidden="true">/</span><span><?= e($service['title']) ?></span></nav>
            <p class="service-eyebrow"><?= e($service['eyebrow']) ?></p>
            <h1 id="service-title"><?= e($service['title']) ?></h1>
            <p><?= e($service['intro']) ?></p>
            <a class="service-button service-button--primary" href="#service-contact"><?= e($service['hero_cta_label']) ?></a>
        </div>
        <div class="service-hero__image"><img src="<?= e($service['hero_image']) ?>" alt="" width="1200" height="800" fetchpriority="high"></div>
    </section>

    <section class="service-section" aria-labelledby="services-heading">
        <div class="service-container">
            <p class="service-eyebrow"><?= e($service['eyebrow']) ?></p>
            <h2 id="services-heading"><?= e($service['services_heading']) ?></h2>
            <div class="service-grid">
                <?php foreach ($service['services'] as $item): ?>
                    <article class="service-card">
                        <span class="service-card__number" aria-hidden="true"><?= e($item['symbol']) ?></span>
                        <h3><?= e($item['title']) ?></h3>
                        <p><?= e($item['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="service-section service-section--muted" aria-labelledby="process-heading">
        <div class="service-container">
            <p class="service-eyebrow"><?= e($service['eyebrow']) ?></p>
            <h2 id="process-heading"><?= e($service['process_heading']) ?></h2>
            <ol class="service-steps">
                <?php foreach ($service['steps'] as $index => $step): ?>
                    <li><span class="service-step__number"><?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span><h3><?= e($step['title']) ?></h3><p><?= e($step['description']) ?></p></li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <section id="service-contact" class="service-contact" aria-labelledby="service-contact-title">
        <div class="service-container">
            <p class="service-eyebrow"><?= e($service['eyebrow']) ?></p>
            <h2 id="service-contact-title"><?= e($service['cta_heading']) ?></h2>
            <p><?= e($service['cta_text']) ?></p>
            <div class="service-contact__actions">
                <a class="service-button service-button--primary" href="<?= e($contact['zalo_oa'] ?? '') ?>" target="_blank" rel="noopener noreferrer"><?= e($service['zalo_label']) ?></a>
                <a class="service-button service-button--secondary" href="tel:<?= e($contact['hotline'] ?? '') ?>"><?= e($service['hotline_label']) ?>: <?= e($contact['hotline_display'] ?? '') ?></a>
            </div>
        </div>
    </section>
</main>
