<?php
/**
 * Trang chi tiết sản phẩm (PDP) — DuVin
 * Khung chuẩn MVC, tách biệt logic & giao diện, bảo đảm an toàn XSS.
 */
declare(strict_types=1);

$vintages       = !empty($vintages) ? $vintages : [[
    'year'           => (string) ($product['vintage'] ?? 'NV'),
    'alcohol'        => (string) ($product['abv'] ?? '—'),
    'classification' => (string) ($product['classification'] ?? '—'),
    'grape'          => (string) (($product['grape'] ?? '') !== '' ? $product['grape'] : '—'),
    'price'          => (int) ($product['price'] ?? 0),
    'volume'         => (string) ($product['volume'] ?? '750 ml'),
    'description'    => (string) ($product['description'] ?? ''),
    'color'          => '—',
    'aroma'          => '—',
    'palate'         => '—',
    'finish'         => '—',
]];
$currentVintage = $vintages[0];
foreach ($vintages as $vintage) {
    $year = $vintage['year'];
    if ($year !== '' && $year === ($vintageQuery ?? null)) {
        $currentVintage = $vintage;
        break;
    }
    if (ctype_digit($year) && (!ctype_digit($currentVintage['year']) || (int) $year > (int) $currentVintage['year'])) {
        $currentVintage = $vintage;
    }
}
$vintageOptions = $vintages;
usort($vintageOptions, static fn (array $left, array $right): int =>
    (ctype_digit($left['year']) ? (int) $left['year'] : PHP_INT_MAX)
    <=> (ctype_digit($right['year']) ? (int) $right['year'] : PHP_INT_MAX)
);
$commitments    = $commitments ?? [];
$reviews        = $reviews ?? [];
$faqs           = $faqs ?? [];
$contact        = $settings['contact'] ?? [];
$showPrice      = (bool) ($detail['show_price'] ?? $settings['catalog']['show_price'] ?? false);
$priceNote      = $priceNote ?? ($settings['catalog']['price_note'] ?? '');

$iconPaths = [
    'truck'   => 'M1 5h13v12H1z M14 9h5l4 4v4h-9 M5 17a2 2 0 1 0 0 4 2 2 0 0 0 0-4 M18 17a2 2 0 1 0 0 4 2 2 0 0 0 0-4',
    'glass'   => 'M7 2h10l1 7a6 6 0 0 1-12 0z M12 15v7 M8 22h8 M6 8h12',
    'shield'  => 'M12 2 3 6v6c0 5 9 10 9 10s9-5 9-10V6z M8 12l3 3 5-6',
    'tag'     => 'M3 3h8l10 10-8 8L3 11z M7 7h.01',
    'gift'    => 'M3 8h18v4H3z M5 12v10h14V12 M12 8v14 M12 8C2 8 5-2 12 8c7-10 10 0 0 0',
    'headset' => 'M3 14v-3a9 9 0 0 1 18 0v3 M3 12h4v8H3z M17 12h4v8h-4z M21 20c0 2-4 2-7 2',
    'share'   => 'M18 2v14 M13 7l5-5 5 5 M10 5H3v17h18v-5',
];

$renderIcon = static function (string $key) use ($iconPaths): string {
    $path = $iconPaths[$key] ?? '';
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . e($path) . '"/></svg>';
};
?>
<main id="product-detail-view" class="main page-wrapper" data-show-price="<?= $showPrice ? '1' : '0' ?>" data-product-name="<?= e($product['name']) ?>" data-product-sku="<?= e($product['sku']) ?>" data-product-vintage="<?= e($currentVintage['year']) ?>">
    <div class="container">
        <!-- Breadcrumbs -->
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="/">Trang chủ</a>
            <span>/</span>
            <a href="/danh-muc/<?= $product['type'] === 'gift' ? 'bo-qua-tang' : 'wine' ?>"><?= e($product['category_label'] ?? 'WINE') ?></a>
            <span>/</span>
            <span><?= e($product['name']) ?></span>
        </nav>

        <!-- Product Hero Section -->
        <section class="hero" aria-labelledby="product-name">
            <!-- Left Gallery Column -->
            <div class="gallery">
                <div class="hero-image product-images woocommerce-product-gallery">
                    <img id="product-image" src="<?= e($product['image']) ?>" class="wp-post-image ux-skip-lazy" alt="<?= e($product['name']) ?>" width="768" height="768" fetchpriority="high">
                </div>
            </div>

            <!-- Right Info Column -->
            <div class="info">
                <div class="pdp-top-meta">
                    <p class="eyebrow"><?= e($product['category_label'] ?? 'WINE') ?></p>
                    <button class="share" type="button" id="share-product" aria-label="Sao chép liên kết sản phẩm">
                        <?= $renderIcon('share') ?> Sao chép liên kết
                    </button>
                </div>
                <h1 id="product-name" class="product-title entry-title"><?= e($product['name']) ?></h1>

                <div class="vintage-picker">
                    <label for="vintage-select">Niên vụ</label>
                    <select id="vintage-select" aria-describedby="vintage-help"<?= count($vintageOptions) === 1 ? ' disabled' : '' ?>>
                        <?php foreach ($vintageOptions as $vintage): ?>
                            <option value="<?= e($vintage['year']) ?>"<?= $vintage['year'] === $currentVintage['year'] ? ' selected' : '' ?>><?= e($vintage['year'] !== '' ? $vintage['year'] : 'NV') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p id="vintage-help" class="sr-only">Thay đổi niên vụ sẽ cập nhật các thuộc tính, ghi chú hương vị và đánh giá chuyên gia tương ứng.</p>
                <p id="vintage-announcement" class="sr-only" role="status" aria-atomic="true"></p>

                <?php if ($showPrice): ?>
                    <div class="price-line">
                        <strong class="price" data-vintage="price"><?= e(formatPriceLabel((int) ($currentVintage['price'] ?? $product['price'] ?? 0), $showPrice)) ?></strong>
                    </div>
                    <?php if (!empty($priceNote)): ?>
                        <p class="tax-note"><?= e($priceNote) ?></p>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Manual copy fallback -->
                <div id="copy-fallback" class="copy-fallback" hidden>
                    <label for="product-link">Nội dung để sao chép</label>
                    <textarea id="product-link" rows="4" readonly></textarea>
                </div>

                <?php
                $isNonEmpty = static fn (?string $val): bool => trim((string) $val) !== '' && trim((string) $val) !== '—';
                $currentGrape = ($currentVintage['grape'] ?? '') !== '' ? (string) $currentVintage['grape'] : (string) ($product['grape'] ?? '');
                $attrProducer = (string) ($product['producer'] ?? '');
                $attrAlcohol = (string) ($currentVintage['alcohol'] ?? '');
                $attrClassification = (string) ($currentVintage['classification'] ?? '');
                $attrCategory = (string) ($product['category_label'] ?? '');
                $attrOrigin = (string) ($product['origin'] ?? '');
                ?>
                <div class="attributes">
                    <dl class="attribute-group">
                        <div class="attribute"<?= $isNonEmpty($attrProducer) ? '' : ' hidden' ?>>
                            <dt>Nhà sản xuất</dt>
                            <dd><?= e($attrProducer) ?></dd>
                        </div>
                        <div class="attribute" data-attr-row="grape"<?= $isNonEmpty($currentGrape) ? '' : ' hidden' ?>>
                            <dt>Giống nho</dt>
                            <dd data-vintage="grape"><?= e($currentGrape) ?></dd>
                        </div>
                        <div class="attribute"<?= $isNonEmpty($attrOrigin) ? '' : ' hidden' ?>>
                            <dt>Xuất xứ</dt>
                            <dd><?= e($attrOrigin) ?></dd>
                        </div>
                    </dl>
                    <dl class="attribute-group">
                        <div class="attribute"<?= $isNonEmpty($attrCategory) ? '' : ' hidden' ?>>
                            <dt>Loại rượu</dt>
                            <dd><?= e($attrCategory) ?></dd>
                        </div>
                        <div class="attribute" data-attr-row="classification"<?= $isNonEmpty($attrClassification) ? '' : ' hidden' ?>>
                            <dt>Đẳng cấp</dt>
                            <dd data-vintage="classification"><?= e($attrClassification) ?></dd>
                        </div>
                        <div class="attribute" data-attr-row="alcohol"<?= $isNonEmpty($attrAlcohol) ? '' : ' hidden' ?>>
                            <dt>Nồng độ (% ABV)</dt>
                            <dd data-vintage="alcohol"><?= e($attrAlcohol) ?></dd>
                        </div>
                    </dl>
                </div>

                <!-- Support & CTA Column -->
                <div class="support-column">
                    <div class="contact row-product-contact">
                        <h2>Liên hệ tư vấn &amp; đặt hàng</h2>
                        <div class="buttons">
                            <a class="button alert is-outline lowercase expand productcontact-phone" href="tel:<?= e($contact['hotline'] ?? '+84589598386') ?>">
                                Gọi <?= e($contact['hotline_display'] ?? '058 959 8386') ?>
                            </a>
                            <a class="button primary lowercase expand productcontact-zalo" data-consult-channel="zalo" data-product-sku="<?= e($product['sku']) ?>" data-product-vintage="<?= e($currentVintage['year']) ?>" href="<?= e($contact['zalo_oa'] ?? 'https://zalo.me/0589598386') ?>" target="_blank" rel="noopener noreferrer">
                                Tư vấn qua Zalo
                            </a>
                            <a class="button alert is-outline lowercase expand productcontact-mess wide" data-consult-channel="messenger" data-product-sku="<?= e($product['sku']) ?>" data-product-vintage="<?= e($currentVintage['year']) ?>" href="<?= e($contact['messenger'] ?? 'https://www.facebook.com/messages/t/DuVinVN') ?>" target="_blank" rel="noopener noreferrer">
                                Nhắn tin qua Messenger
                            </a>
                            <button class="button productcontact-copy" type="button" id="copy-consultation" data-product-sku="<?= e($product['sku']) ?>" data-product-vintage="<?= e($currentVintage['year']) ?>">Sao chép thông tin hỏi mua</button>
                        </div>
                    </div>

                    <?php if ($commitments !== []): ?>
                        <div class="duvin-promises">
                            <h2>Duvin cam kết</h2>
                            <div class="commitments">
                                <?php foreach ($commitments as [$symbol, $title, $description]): ?>
                                    <div class="commitment">
                                        <?= $renderIcon($symbol) ?>
                                        <strong><?= e($title) ?></strong>
                                        <p><?= e($description) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>

    <!-- Product Detail Section (Unified section matching 19-column Google Sheet structure) -->
    <?php
    $shortDesc = trim((string) ($product['short_description'] ?? ''));
    $fullDesc = trim((string) ($product['full_description'] ?? ''));
    $storageAdvice = trim((string) ($product['storage_advice'] ?? ''));
    $targetAudience = trim((string) ($product['target_audience'] ?? ''));
    $tastingLabels = [
        'color'  => 'Màu sắc',
        'aroma'  => 'Mùi hương',
        'palate' => 'Hương vị',
        'finish' => 'Hậu vị',
    ];
    $hasTasting = false;
    foreach ($tastingLabels as $tKey => $tLabel) {
        if ($isNonEmpty((string) ($currentVintage[$tKey] ?? ''))) {
            $hasTasting = true;
            break;
        }
    }
    ?>
    <section class="section details-section" aria-labelledby="detail-heading">
        <div class="container reading">
            <div class="section-heading">
                <h2 id="detail-heading">Chi tiết sản phẩm</h2>
                <span class="vintage-tag">NIÊN VỤ <span data-vintage="year"><?= e($currentVintage['year']) ?></span></span>
            </div>

            <?php if ($shortDesc !== ''): ?>
                <div class="editorial-block">
                    <h3>Giới thiệu tổng quan</h3>
                    <p class="body-copy"><?= e($shortDesc) ?></p>
                </div>
            <?php endif; ?>

            <div class="editorial-block" data-tasting-block<?= $hasTasting ? '' : ' hidden' ?>>
                <h3>Tasting notes</h3>
                <div class="tasting">
                    <?php $step = 1; foreach ($tastingLabels as $key => $label): ?>
                        <?php $tasteVal = (string) ($currentVintage[$key] ?? ''); ?>
                        <div class="taste" data-taste-item="<?= e($key) ?>"<?= $isNonEmpty($tasteVal) ? '' : ' hidden' ?>>
                            <span>0<?= $step++ ?></span>
                            <h4><?= e($label) ?></h4>
                            <p data-vintage="<?= e($key) ?>"><?= e($tasteVal) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($fullDesc !== ''): ?>
                <div class="editorial-block">
                    <h3>Thông tin chi tiết sản phẩm</h3>
                    <?php
                    $detailParts = array_values(array_filter(array_map('trim', explode('|', $fullDesc)), static fn (string $part): bool => $part !== ''));
                    ?>
                    <?php if (count($detailParts) > 1): ?>
                        <ul class="detail-spec-list">
                            <?php foreach ($detailParts as $part): ?>
                                <li><?= e($part) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="body-copy"><?= e($fullDesc) ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($storageAdvice !== ''): ?>
                <div class="editorial-block">
                    <h3>Bảo quản &amp; Cách thưởng thức</h3>
                    <p class="body-copy"><?= e($storageAdvice) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($targetAudience !== ''): ?>
                <div class="editorial-block">
                    <h3>Sản phẩm dành cho ai?</h3>
                    <p class="body-copy"><?= e($targetAudience) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Expert Reviews Section (Hidden completely when empty per DR-F6.1.01) -->
    <?php if (!empty($reviews)): ?>
        <section class="section" aria-labelledby="reviews-heading">
            <div class="container">
                <div class="section-heading">
                    <h2 id="reviews-heading">Đánh giá chuyên gia</h2>
                </div>
                <div class="reviews">
                    <?php foreach ($reviews as $review): ?>
                        <article class="review">
                            <div class="score"><?= (int) $review['score'] ?><small>/100</small></div>
                            <div>
                                <h3><?= e($review['name']) ?></h3>
                                <blockquote>“<?= e($review['quote']) ?>”</blockquote>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- FAQ Section -->
    <?php if (!empty($faqs)): ?>
        <section class="section">
            <div class="container faq-wrap">
                <div>
                    <h2>Câu hỏi thường gặp</h2>
                </div>
                <div>
                    <?php foreach ($faqs as $index => [$question, $answer]): ?>
                        <details <?= $index === 0 ? 'open' : '' ?>>
                            <summary><?= e(sprintf($question, $product['name'])) ?></summary>
                            <p><?= e($answer) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Related Products Section -->
    <?php if (!empty($relatedProducts)): ?>
        <section id="related-section" class="section related related-products-wrapper product-section">
            <div class="container">
                <div class="section-heading">
                    <h2 class="product-section-title-related">Sản phẩm tương tự</h2>
                </div>

                <div id="related-grid" class="row large-columns-4 medium-columns-3 small-columns-2 row-small slider row-slider slider-nav-simple slider-nav-outside"
                     data-flickity-options='{"imagesLoaded": true, "groupCells": "100%", "dragThreshold": 5, "cellAlign": "left", "wrapAround": false, "prevNextButtons": true, "percentPosition": true, "pageDots": true, "rightToLeft": false}'>
                    <?php foreach ($relatedProducts as $index => $cardProduct): ?>
                        <?php include __DIR__ . '/components/catalog/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<script id="vintages-data" type="application/json"><?= json_encode($vintages, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
