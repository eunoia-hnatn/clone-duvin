<?php
declare(strict_types=1);

$contact = $site['contact'] ?? [];
$configured = $collections['configured'] ?? [];
$occasions = $collections['occasions'] ?? [];
$rareProducts = $collections['rare_products'] ?? [];
$giftProducts = $collections['gift_products'] ?? [];
?>
<main id="main" class="duvin-collections-page">
    <section class="section duvin-collections-hero">
        <div class="container">
            <h1 class="duvin-collections-hero__title">
                <?= e((string) ($configured['title'] ?? 'Bộ Sưu Tập & Quà Tặng')) ?>
            </h1>
            <p class="duvin-collections-hero__desc">
                <?= e((string) ($configured['description'] ?? 'Tuyển chọn những dòng vang đầu tư, vang biếu tặng và giải pháp hầm rượu riêng biệt cùng đội ngũ Sommelier tư vấn 1-1.')) ?>
            </p>
            <div class="duvin-collections-hero__cta">
                <?php if (!empty($contact['zalo_oa'])): ?>
                    <a class="button primary" href="<?= e((string) $contact['zalo_oa']) ?>" target="_blank" rel="noopener noreferrer">Tư vấn qua Zalo</a>
                <?php endif; ?>
                <?php if (!empty($contact['messenger'])): ?>
                    <a class="button is-outline" href="<?= e((string) $contact['messenger']) ?>" target="_blank" rel="noopener noreferrer">Nhắn tin Messenger</a>
                <?php endif; ?>
                <?php if (!empty($contact['hotline'])): ?>
                    <a class="button is-outline" href="tel:<?= e((string) $contact['hotline']) ?>">Gọi <?= e((string) ($contact['hotline_display'] ?? $contact['hotline'])) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if ($rareProducts !== []): ?>
        <section class="section duvin-collections-band">
            <div class="container">
                <div class="duvin-collections-band__head">
                    <h2 class="duvin-collections-section-title">Vang Đầu Tư &amp; Old &amp; Rare</h2>
                    <a class="duvin-collections-band__link" href="/danh-muc/old-rare">Xem tất cả →</a>
                </div>
                <div class="duvin-collections-items">
                    <?php foreach ($rareProducts as $item): ?>
                        <a class="duvin-collections-item" href="/san-pham/<?= e((string) $item['slug']) ?>">
                            <div class="duvin-collections-item__media">
                                <img src="<?= e((string) $item['image']) ?>" alt="<?= e((string) $item['name']) ?>" loading="lazy">
                            </div>
                            <h3 class="duvin-collections-item__title"><?= e((string) $item['name']) ?></h3>
                            <?php if (!empty($item['country'])): ?>
                                <p class="duvin-collections-item__meta"><?= e((string) $item['country']) ?></p>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($giftProducts !== []): ?>
        <section class="section duvin-collections-band">
            <div class="container">
                <div class="duvin-collections-band__head">
                    <h2 class="duvin-collections-section-title">Vang Biếu Tặng &amp; Set Quà Tết</h2>
                    <a class="duvin-collections-band__link" href="/danh-muc/bo-qua-tang">Xem tất cả →</a>
                </div>
                <div class="duvin-collections-items">
                    <?php foreach ($giftProducts as $item): ?>
                        <a class="duvin-collections-item" href="/san-pham/<?= e((string) $item['slug']) ?>">
                            <div class="duvin-collections-item__media">
                                <img src="<?= e((string) $item['image']) ?>" alt="<?= e((string) $item['name']) ?>" loading="lazy">
                            </div>
                            <h3 class="duvin-collections-item__title"><?= e((string) $item['name']) ?></h3>
                            <?php if (!empty($item['country'])): ?>
                                <p class="duvin-collections-item__meta"><?= e((string) $item['country']) ?></p>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($occasions !== []): ?>
        <section class="section duvin-collections-band duvin-collections-band--compact">
            <div class="container">
                <h2 class="duvin-collections-section-title">Chủ đề Quà tặng</h2>
                <div class="duvin-collections-tags">
                    <?php foreach ($occasions as $occ): ?>
                        <a class="duvin-collections-tag" href="/danh-muc/bo-qua-tang"><?= e((string) $occ['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>
