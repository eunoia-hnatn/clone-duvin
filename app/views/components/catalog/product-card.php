<div class="product-small col has-hover product type-product <?= $cardProduct['in_stock'] ? 'instock' : 'out-of-stock outofstock' ?> has-post-thumbnail shipping-taxable product-type-simple" data-catalog-card data-name="<?= e($cardProduct['name']) ?>" data-sku="<?= e($cardProduct['sku']) ?>" data-type="<?= e($cardProduct['category_slug']) ?>" data-country="<?= e($cardProduct['country']) ?>" data-region="<?= e($cardProduct['region']) ?>" data-producer="<?= e($cardProduct['producer']) ?>" data-grape="<?= e($cardProduct['grape']) ?>" data-rare="<?= $cardProduct['is_rare'] ? '1' : '0' ?>" data-featured="<?= $cardProduct['is_featured'] ? '1' : '0' ?>" data-order="<?= (int)$cardProduct['display_order'] ?>">
    <div class="col-inner">
        <div class="badge-container absolute left top z-1"></div>
        <div class="product-small box">
            <div class="box-image">
                <div class="image-zoom">
<?php $cardImage = trim((string) ($cardProduct['image'] ?? '')); ?>
                    <a href="/san-pham/<?= e($cardProduct['slug']) ?>/" aria-label="<?= e($cardProduct['name']) ?>">
<?php if ($cardImage !== ''): ?>
                        <img width="1920" height="1920" src="<?= e($cardImage) ?>" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="<?= e($cardProduct['name']) ?>" decoding="async" <?= $index === 0 ? '' : 'loading="lazy"' ?>>
<?php else: ?>
                        <div class="product-image-placeholder" role="img" aria-label="<?= e($cardProduct['name']) ?>"><span>Hình ảnh đang cập nhật</span></div>
<?php endif; ?>
                    </a>
                </div>
                <div class="image-tools is-small top right show-on-hover"></div>
                <div class="image-tools engraving-badge"></div>
                <div class="image-tools is-small hide-for-small bottom left show-on-hover"></div>
                <div class="image-tools grid-tools text-center hide-for-small bottom hover-slide-in show-on-hover"></div>
                <?php if (!$cardProduct['in_stock']): ?><div class="out-of-stock-label">Liên hệ</div><?php endif; ?>
            </div>
            <div class="box-text box-text-products">
                <div class="title-wrapper">
                    <p class="category uppercase is-smaller no-text-overflow product-cat op-7"><?= e($cardProduct['category_label']) ?></p>
                    <p class="name product-title woocommerce-loop-product__title"><a href="/san-pham/<?= e($cardProduct['slug']) ?>/" class="woocommerce-LoopProduct-link woocommerce-loop-product__link"><?= e($cardProduct['name']) ?></a></p>
                </div>
                <div class="price-wrapper">
                    <?php
                    $cardShowPrice = (bool) ($showPrice ?? $detail['show_price'] ?? $settings['catalog']['show_price'] ?? false);
                    $cardPrice = (int) ($cardProduct['price'] ?? 0);
                    ?>
                    <span class="price"><span class="woocommerce-Price-amount amount"><bdi><?= e(formatPriceLabel($cardPrice, $cardShowPrice)) ?></bdi></span></span>
                    <?php if ($cardShowPrice && $cardPrice > 0 && !empty($priceNote)): ?>
                    <div class="price-note"><?= e($priceNote) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
