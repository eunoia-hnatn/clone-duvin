<main class="producer-page" id="main">
    <div class="producer-page__inner">
        <nav class="producer-page__crumb" aria-label="Breadcrumb"><a href="/">Trang chủ</a><span aria-hidden="true">/</span><a href="/san-pham">Sản phẩm</a><span aria-hidden="true">/</span><span><?= e($producer['name'] ?? $producer['title']) ?></span></nav>
        <header class="producer-page__hero<?= empty($producer['logo']) ? ' producer-page__hero--no-logo' : '' ?>">
            <?php if (!empty($producer['logo']) && $producer['logo'] !== '/assets/images/brand-placeholder.png'): ?><img class="producer-page__logo" src="<?= e($producer['logo']) ?>" alt="Logo <?= e($producer['name']) ?>" loading="lazy"><?php endif; ?>
            <div class="producer-page__intro"><p class="producer-page__eyebrow">Nhà sản xuất</p><h1><?= e($producer['name'] ?? $producer['title']) ?></h1><?php $description = trim((string) ($producer['description'] ?? $producer['desc'] ?? '')); if ($description !== ''): ?><p><?= e($description) ?></p><?php endif; ?></div>
        </header>
        <section aria-labelledby="producer-products-title"><div class="producer-page__section-heading"><h2 id="producer-products-title">Bộ sưu tập</h2><span><?= count($products) ?> sản phẩm</span></div>
            <?php if ($products): ?><div class="products row row-small large-columns-4 medium-columns-3 small-columns-2"><?php foreach ($products as $index => $cardProduct): ?><?php include __DIR__ . '/components/catalog/product-card.php'; ?><?php endforeach; ?></div>
            <?php else: ?><div class="producer-page__empty"><p>Chúng tôi đang cập nhật bộ sưu tập từ nhà sản xuất này.</p><a class="button primary" href="/san-pham">Xem tất cả sản phẩm</a></div><?php endif; ?>
        </section>
    </div>
</main>
