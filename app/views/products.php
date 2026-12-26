    <!-- Products Section -->
    <div id="wrapper">


	<section class="section" id="section_352962375">
		<div class="section-bg fill">



		</div>



		<div class="section-content relative">



<div class="row row-collapse row-full-width align-equal" id="row-1393798955">


	<div id="col-1931717738" class="col full-50center-col medium-6 small-12 large-6">
				<div class="col-inner dark bg-duvin-red">



<div class="row row-collapse" id="row-2072426548">


	<div id="col-677058388" class="col center-maxwidth-50 medium-12 small-12 large-12">
				<div class="col-inner">



		<div class="dtsubtitle dtbreadcrumb">


<nav aria-label="breadcrumbs" class="rank-math-breadcrumb"><p><a href="/">Trang chủ</a><span class="separator"> / </span><span class="last"><?= htmlspecialchars($category['title'] ?? 'Danh Mục Sản Phẩm') ?></span></p></nav>
		</div>

	<div id="text-3911793984" class="text dtile">


<h1><?= htmlspecialchars($category['title'] ?? 'Danh Mục Sản Phẩm') ?></h1>
	</div>

		<div class="p-zero-margin">


<?= htmlspecialchars($category['desc'] ?? 'Đang cập nhật mô tả...') ?>
		</div>


		</div>
					</div>



</div>

		</div>
					</div>



	<div id="col-2036492714" class="col medium-6 small-12 large-6">
				<div class="col-inner">






  <div class="banner has-hover" id="banner-1863274727">
          <div class="banner-inner fill">
        <div class="banner-bg fill">
            <img width="2048" height="1366" src="/assets/images/duvin2.jpg" class="bg attachment-original size-original" alt="" decoding="async" fetchpriority="high">
                    </div>

        <div class="banner-layers container">
            <div class="fill banner-link"></div>               <div id="text-box-1984286273" class="text-box banner-layer x50 md-x50 lg-x50 y50 md-y50 lg-y50 res-text">
                     <div data-animate="fadeIn" data-animate-transform="true" data-animate-transition="true" data-animated="true">           <div class="text-box-content text dark">

              <div class="text-inner text-center">
                                </div>
           </div>
       </div>
    </div>
         </div>
      </div>




		</div>
					</div>



</div>

		</div>


	</section>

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
