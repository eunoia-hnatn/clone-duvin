<?php
declare(strict_types=1);

$contact = $site['contact'] ?? [];
$configured = $collections['configured'] ?? [];
$occasions = $collections['occasions'] ?? [];
$rareProducts = $collections['rare_products'] ?? [];
$giftProducts = $collections['gift_products'] ?? [];
$groups = is_array($configured['groups'] ?? null) && $configured['groups'] !== []
    ? $configured['groups']
    : [
        [
            'eyebrow' => 'Private Cellar',
            'title' => 'Vang Đầu Tư & Old & Rare',
            'description' => 'Những niên vụ biểu tượng, sản lượng giới hạn được tuyển chọn và bảo quản trong hầm lạnh tiêu chuẩn quốc tế.',
            'url' => '/danh-muc/old-rare',
            'cta' => 'Khám phá Old & Rare',
        ],
        [
            'eyebrow' => 'Corporate & Bespoke Gifting',
            'title' => 'Vang Biếu Tặng & Set Quà Tết',
            'description' => 'Hộp quà da, hộp gỗ cao cấp thiết kế riêng cho đối tác VIP, doanh nghiệp và các dịp lễ trọng đại.',
            'url' => '/danh-muc/bo-qua-tang',
            'cta' => 'Xem Bộ Quà Tặng',
        ],
    ];
?>
<main id="main" class="duvin-collections-page">
    <section class="section duvin-collections-hero">
        <div class="container">
            <p class="duvin-collections-hero__eyebrow">
                <?= e((string) ($configured['eyebrow'] ?? 'DUVIN COLLECTION & CONCIERGE')) ?>
            </p>
            <h1 class="duvin-collections-hero__title">
                <?= e((string) ($configured['title'] ?? 'Bộ Sưu Tập & Hầm Rượu Cá Nhân Hóa')) ?>
            </h1>
            <p class="duvin-collections-hero__desc">
                <?= e((string) ($configured['description'] ?? 'Tuyển chọn những dòng vang biếu tặng, vang đầu tư và giải pháp hầm rượu riêng biệt cùng đội ngũ Sommelier tư vấn 1-1.')) ?>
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

    <section class="section duvin-collections-groups">
        <div class="container">
            <div class="duvin-collections-grid">
                <?php foreach ($groups as $group): ?>
                    <article class="duvin-collection-card">
                        <?php if (!empty($group['eyebrow'])): ?>
                            <p class="duvin-collection-card__eyebrow"><?= e((string) $group['eyebrow']) ?></p>
                        <?php endif; ?>
                        <h2 class="duvin-collection-card__title"><?= e((string) ($group['title'] ?? '')) ?></h2>
                        <p class="duvin-collection-card__desc"><?= e((string) ($group['description'] ?? '')) ?></p>
                        <a class="button primary" href="<?= e((string) ($group['url'] ?? '/san-pham')) ?>"><?= e((string) ($group['cta'] ?? 'Khám phá')) ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php if ($occasions !== []): ?>
        <section class="section duvin-collections-occasions">
            <div class="container">
                <h2 class="duvin-collections-section-title">Chủ đề Quà tặng &amp; Dịp đặc biệt</h2>
                <div class="duvin-collections-tags">
                    <?php foreach ($occasions as $occ): ?>
                        <a class="duvin-collections-tag" href="/danh-muc/bo-qua-tang"><?= e((string) $occ['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($rareProducts !== [] || $giftProducts !== []): ?>
        <section class="section duvin-collections-featured">
            <div class="container">
                <h2 class="duvin-collections-section-title">Gợi ý Tuyển chọn</h2>
                <div class="duvin-collections-items">
                    <?php foreach (array_merge($rareProducts, $giftProducts) as $item): ?>
                        <a class="duvin-collections-item" href="/san-pham/<?= e((string) $item['slug']) ?>/">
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
</main>
