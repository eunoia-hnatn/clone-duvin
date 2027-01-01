<?php
$cardUrl = '/san-pham/' . $cardProduct['slug'];
if (in_array($cardProduct['vintage'], $selectedFilters['vintage'] ?? [], true)) {
    $cardUrl .= '?' . http_build_query(['vintage' => $cardProduct['vintage']]);
}
?>
<div class="product-small col has-hover product type-product <?= $cardProduct['in_stock'] ? 'instock' : 'out-of-stock outofstock' ?> has-post-thumbnail product-type-simple" data-catalog-card data-name="<?= e($cardProduct['name']) ?>" data-sku="<?= e($cardProduct['sku']) ?>" data-type="<?= e($cardProduct['category_slug']) ?>" data-country="<?= e($cardProduct['country']) ?>" data-region="<?= e($cardProduct['region']) ?>" data-producer="<?= e($cardProduct['producer']) ?>" data-grape="<?= e($cardProduct['grape']) ?>" data-rare="<?= $cardProduct['is_rare'] ? '1' : '0' ?>" data-featured="<?= $cardProduct['is_featured'] ? '1' : '0' ?>" data-order="<?= (int)$cardProduct['display_order'] ?>">
    <div class="col-inner">
        <div class="product-small box duvin-editorial-item">
            <div class="box-image">
                <div class="image-zoom">
                    <a href="<?= e($cardUrl) ?>" aria-label="<?= e($cardProduct['name']) ?>">
                        <img width="768" height="768" src="<?= e($cardProduct['image']) ?>" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="<?= e($cardProduct['name']) ?>" decoding="async" <?= ($index ?? 0) === 0 ? '' : 'loading="lazy"' ?>>
                    </a>
                </div>
                <?php if (!$cardProduct['in_stock']): ?><div class="out-of-stock-label">Hết hàng</div><?php endif; ?>
            </div>
            <div class="box-text box-text-products">
                <div class="title-wrapper">
                    <p class="category uppercase is-smaller no-text-overflow product-cat op-7"><?= e($cardProduct['category_label']) ?></p>
                    <p class="name product-title woocommerce-loop-product__title"><a href="<?= e($cardUrl) ?>" class="woocommerce-LoopProduct-link woocommerce-loop-product__link"><?= e($cardProduct['name']) ?></a></p>
                    <?php
                    $metaParts = array_values(array_filter([
                        ($cardProduct['country'] ?? '') !== '—' ? (string) $cardProduct['country'] : '',
                        ($cardProduct['vintage'] ?? '') !== '—' ? (string) $cardProduct['vintage'] : '',
                    ]));
                    ?>
                    <?php if ($metaParts !== []): ?>
                        <p class="product-meta"><?= e(implode(' · ', $metaParts)) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
