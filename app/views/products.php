    <!-- Products Section -->
    <div id="wrapper">
	<div class="duvin-plp-header">
		<div class="container">
			<nav aria-label="Breadcrumb" class="duvin-plp-breadcrumb">
				<a href="/">Trang chủ</a>
				<span>/</span>
				<?php if (($category['slug'] ?? '') !== 'all' && ($category['slug'] ?? '') !== 'san-pham'): ?>
					<a href="/san-pham">Sản phẩm</a>
					<span>/</span>
				<?php endif; ?>
				<span class="last"><?= e($category['title'] ?? 'Tất cả sản phẩm') ?></span>
			</nav>
			<h1 class="duvin-plp-title"><?= e($category['title'] ?? 'Tất cả sản phẩm') ?></h1>
		</div>
	</div>

	<div id="gap-1918719898" class="gap-element clearfix"></div>
	<div class="row row-filter-product">
  <div class="col large-3"></div>
  <div class="col large-9" data-animate="fadeInRight" data-animate-transform="true" data-animate-transition="true" data-animated="true">
	  <div class="category-filtering category-filter-row show-for-medium">
		<button type="button" data-filter-open aria-controls="shop-sidebar" aria-expanded="false" class="filter-button uppercase plain">
			<i class="icon-equalizer"></i>
			<strong>Lọc sản phẩm</strong>
		</button>
		<div class="inline-block">
			</div>
		</div>

	<div class="products-toolbar">
    <!-- Phần bên trái: Đếm kết quả -->
    <p class="woocommerce-result-count products-result-count">
        <?php
        $pgFrom = (int) ($pagination['from'] ?? (count($products) === 0 ? 0 : 1));
        $pgTo = (int) ($pagination['to'] ?? count($products));
        $pgTotal = (int) ($pagination['totalItems'] ?? count($products));
        ?>
        Hiển thị <?= $pgFrom ?>–<?= $pgTo ?> của <?= $pgTotal ?> kết quả
    </p>

    <!-- Phần bên phải: Sắp xếp (Chỉ 3 nút, không lặp) -->
    <div class="woo-order-custom products-order-wrapper">
        <label class="products-order-title" for="catalog-sort">Sắp xếp theo</label>
        <select id="catalog-sort" class="catalog-sort"><option value="featured"<?= $sort === 'featured' ? ' selected' : '' ?>>Nổi bật</option><option value="name"<?= $sort === 'name' ? ' selected' : '' ?>>Tên A–Z</option></select>
    </div>
</div>

  </div>
</div>

	<main id="main" class="">



	<!-- ═══ TRANG QUÀ TẶNG — Layout riêng, không có sidebar ═══ -->
	<div class="row category-page-row">
		<div class="col large-3 hide-for-medium ">
						<?php include __DIR__ . '/components/catalog/sidebar.php'; ?>
					</div>


		<div class="col large-9" data-animate="fadeInRight" data-animate-transform="true" data-animate-transition="true" data-animated="true">
		<div class="shop-container">
<div class="woocommerce-notices-wrapper"></div><div class="catalog-active-filters" aria-live="polite"><?php
$filterLabels = [];
foreach ($filterChoices as $key => $group) foreach ($group['options'] as $option) $filterLabels[$key][$option['slug']] = $option['name'];
$filterLabels['rare']['1'] = 'Old & Rare';
foreach ($selectedFilters as $key => $values):
    if (!is_array($values)) continue;
    foreach ($values as $value):
        $next = $_GET;
        $next[$key] = array_values(array_diff((array) ($next[$key] ?? []), [$value]));
        if ($next[$key] === []) unset($next[$key]);
        $query = http_build_query($next);
?><a class="catalog-filter-chip" href="<?= e(parse_url($_SERVER['REQUEST_URI'] ?? '/san-pham', PHP_URL_PATH) . ($query ? '?' . $query : '')) ?>" aria-label="Bỏ bộ lọc <?= e($filterLabels[$key][$value] ?? $value) ?>"><?= e($filterLabels[$key][$value] ?? $value) ?> <span aria-hidden="true">×</span></a><?php endforeach; endforeach; ?><?php if (array_filter($selectedFilters, static fn ($values): bool => is_array($values) && $values !== [])): ?><a class="catalog-filter-reset" href="<?= e(parse_url($_SERVER['REQUEST_URI'] ?? '/san-pham', PHP_URL_PATH)) ?>">Xóa tất cả</a><?php endif; ?></div><div class="products row row-small large-columns-3 medium-columns-3 small-columns-2" data-catalog-products>
<?php foreach ($products as $index => $cardProduct): ?>
<?php include __DIR__ . '/components/catalog/product-card.php'; ?>
<?php endforeach; ?>
</div><!-- row -->
<?php
$pgCurrent = (int) ($pagination['current'] ?? 1);
$pgPages = (int) ($pagination['totalPages'] ?? 1);
$basePath = parse_url($_SERVER['REQUEST_URI'] ?? '/san-pham', PHP_URL_PATH) ?: '/san-pham';
$buildPageUrl = static function (int $targetPage) use ($basePath): string {
    $params = $_GET;
    unset($params['post_type']);
    if ($targetPage <= 1) {
        unset($params['page']);
    } else {
        $params['page'] = $targetPage;
    }
    $query = http_build_query($params);
    return $basePath . ($query !== '' ? '?' . $query : '');
};
?>
<?php if ($pgPages > 1): ?>
<nav class="duvin-pagination" aria-label="Phân trang sản phẩm">
    <?php if ($pgCurrent > 1): ?>
        <a class="duvin-pagination__item duvin-pagination__nav" href="<?= e($buildPageUrl($pgCurrent - 1)) ?>" aria-label="Trang trước">←</a>
    <?php endif; ?>
    <?php for ($p = 1; $p <= $pgPages; $p++): ?>
        <?php if ($p === $pgCurrent): ?>
            <span class="duvin-pagination__item is-active" aria-current="page"><?= $p ?></span>
        <?php else: ?>
            <a class="duvin-pagination__item" href="<?= e($buildPageUrl($p)) ?>"><?= $p ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($pgCurrent < $pgPages): ?>
        <a class="duvin-pagination__item duvin-pagination__nav" href="<?= e($buildPageUrl($pgCurrent + 1)) ?>" aria-label="Trang tiếp">→</a>
    <?php endif; ?>
</nav>
<?php endif; ?>
<div class="catalog-empty"<?= $products ? ' hidden' : '' ?>><h2>Chưa tìm thấy chai phù hợp</h2><p>Hãy thử bỏ bớt bộ lọc hoặc nhờ Duvin tìm chai phù hợp.</p><a class="button secondary" href="<?= e(parse_url($_SERVER['REQUEST_URI'] ?? '/san-pham', PHP_URL_PATH)) ?>">Xóa bộ lọc</a><a class="button primary" href="<?= e($site['contact']['zalo_oa'] ?? 'https://zalo.me/') ?>" target="_blank" rel="noopener">Nhờ Duvin tìm chai</a></div>

		</div><!-- shop container -->

		</div>
</div>



</main>


</div>
