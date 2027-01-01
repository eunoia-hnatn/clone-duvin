<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap/app.php';

$count = 0;
function verify(bool $condition, string $message): void
{
    global $count;
    if (!$condition) {
        throw new RuntimeException($message);
    }
    $count++;
}

function capture(callable $action): string
{
    ob_start();
    try {
        $action();
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}

$products = new ProductRepository();
$categories = new CategoryRepository();
$catalog = new CatalogRepository();
$site = new SiteRepository();
$home = new HomeRepository();
$brands = new BrandRepository();
$articles = new ArticleRepository();
$controller = new ProductController($products, $categories, $catalog, $site);

// 1. Products verification from dynamic database
$all = $products->all();
verify(count($all) === 11, 'Database contains 11 active canonical products');
foreach ($all as $product) {
    verify(is_int($product['price']) && $product['price'] > 0, 'Prices must be numeric VND values');
    verify(is_file(ROOT_PATH . '/public' . $product['image']), 'Catalog image must exist: ' . $product['image']);
    verify($products->findBySlug($product['slug'])['id'] === $product['id'], 'Canonical slug lookup resolves correctly');
}

// 2. Unknown and edge case lookups
verify($products->findBySlug('missing-product') === null, 'Unknown product lookup returns null');
verify($categories->findBySlug('wine/not-a-category') === null, 'Invalid category path returns null');
verify($categories->findBySlug('vang-do') !== null, 'Known wine category returns taxonomy record');
verify($categories->findBySlug('bo-qua-tang') !== null, 'Gift category returns taxonomy record');

// 3. Gift category is driven by real product type
$gifts = $products->forCategory($categories->findBySlug('bo-qua-tang'));
verify(count($gifts) === 3, 'Gift collection contains 3 gifts');
verify(count(array_filter($gifts, static fn (array $p): bool => $p['type'] === 'gift')) === 3, 'All gifts have type = gift');

// 4. Controller show - wine detail
$margaux = $products->findBySlug('vang-do-chateau-margaux-grand-cru-2018');
$_SERVER['REQUEST_URI'] = '/san-pham/vang-do-chateau-margaux-grand-cru-2018?gift=1';
$html = capture(static fn () => $controller->show('vang-do-chateau-margaux-grand-cru-2018'));
verify(str_contains($html, 'src="/assets/images/wine1.jpg" class="wp-post-image'), 'Product image rendered from database');
verify(str_contains($html, 'Vang Đỏ Château Margaux Grand Cru'), 'Detail uses the selected product name');
verify(
    $margaux !== null
    && str_contains($html, 'data-product-sku="' . e((string) $margaux['sku']) . '"')
    && str_contains($html, 'data-product-vintage="' . e((string) $margaux['vintage']) . '"')
    && str_contains($html, 'data-consult-channel="zalo"')
    && str_contains($html, 'data-consult-channel="messenger"')
    && str_contains($html, 'id="copy-consultation"'),
    'PDP renders SKU and selected vintage data for consultation controls'
);

// 5. Controller show - gift detail
$gift = capture(static fn () => $controller->show('set-qua-tang-doanh-nghiep'));
verify(str_contains($gift, 'src="/assets/images/gift1.jpg" class="wp-post-image'), 'Gift image rendered from database');
verify(str_contains($gift, 'Set Quà Tặng Doanh Nghiệp'), 'Gift detail receives database product name');

// 6. 404 error handling
http_response_code(200);
$error = capture(static fn () => $controller->show('missing-product'));
verify(http_response_code() === 404 && str_contains($error, '404 | Duvin'), 'Unknown product returns 404');

http_response_code(200);
capture(static fn () => $controller->category('wine/missing'));
verify(http_response_code() === 404, 'Invalid category parent/child path returns 404');

// 7. Brand and slider counts from database
verify(count($brands->all()) >= 9, 'Brand gallery contains active producer records from database');
$homeContent = $home->content();
verify(count($homeContent['hero_slides']) === 5, 'Hero slider has 5 slides');
verify(count($homeContent['price_slides']) === 4, 'Price slider has 4 slides');

// 8. Dynamic articles verification
verify(count($articles->all()) === 11, 'Articles collection contains 11 records from database');

// 9. Output escaping verification: html output escapes any malicious characters
$rawXss = '<script>alert("xss")</script>';
verify(e($rawXss) === '&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', 'e() escapes HTML tags and quotation characters');
verify(!str_contains($html, '<script>alert'), 'Detail output does not contain unescaped injected script tags');

// 10. Listing page renders products
$listingHtml = capture(static fn () => $controller->index());
verify(str_contains($listingHtml, 'Vang Đỏ Château Margaux Grand Cru'), 'Listing page renders database products');

$wineCategoryHtml = capture(static fn () => $controller->category('wine'));
verify(str_contains($wineCategoryHtml, 'Duvin') && strlen($wineCategoryHtml) > 500, 'Wine overview category renders');

$redWineCategoryHtml = capture(static fn () => $controller->category('vang-do'));
verify(str_contains($redWineCategoryHtml, 'Duvin') && strlen($redWineCategoryHtml) > 500, 'Red wine category renders');

// 11. Home and static pages render without any notice or fatal error
$homeController = new HomeController($home, $brands, $site);
$homeHtml = capture(static fn () => $homeController->index());
verify(str_contains($homeHtml, 'Duvin') && strlen($homeHtml) > 1000, 'Home page renders successfully');
verify(!preg_match('/TỪ\s+\d+\s+TRIỆU/u', $homeHtml) && !str_contains($homeHtml, 'min_price='), 'Home banners do not display price ranges or link to price filters');

$pagesController = new PageController($site, $articles);
$aboutHtml = capture(static fn () => $pagesController->about());
verify(str_contains($aboutHtml, 'Duvin') && strlen($aboutHtml) > 500, 'About page renders');

$founderHtml = capture(static fn () => $pagesController->founder());
verify(str_contains($founderHtml, 'Duvin') && strlen($founderHtml) > 500, 'Founder page renders');

$serviceContent = $site->personalizedService();
$serviceHtml = capture(static fn () => $pagesController->personalizedService());
verify(str_contains($serviceHtml, $serviceContent['services'][0]['title']) && str_contains($serviceHtml, $serviceContent['steps'][0]['title']) && str_contains($serviceHtml, '/assets/css/personalized-service.css?v='), 'Personalized service renders database content and page CSS');
$_SERVER['REQUEST_URI'] = '/dich-vu-ca-nhan-hoa';
http_response_code(404);
$serviceRouteHtml = capture(static function (): void {
    $router = new Router();
    require ROOT_PATH . '/routes/web.php';
    $router->dispatch('GET', '/dich-vu-ca-nhan-hoa');
});
verify(http_response_code() === 200 && str_contains($serviceRouteHtml, e($serviceContent['title'])), 'Personalized service route returns 200 with database content');

$blogHtml = capture(static fn () => $pagesController->blog());
verify(str_contains($blogHtml, 'Duvin') && strlen($blogHtml) > 500, 'Blog page renders');

$firstArticle = $articles->all()[0];
$articleHtml = capture(static fn () => $pagesController->article($firstArticle['slug']));
verify(str_contains($articleHtml, 'Duvin') && strlen($articleHtml) > 500, 'Article page renders');

$lostPwdHtml = capture(static fn () => $pagesController->lostPassword());
verify(str_contains($lostPwdHtml, 'Duvin') && strlen($lostPwdHtml) > 500, 'Lost password page renders');

// 12. Age Gate 18+ flow: modal overlay + dynamic server-side deny block
$agSettings = $site->getSettings()['age_gate'];
verify($agSettings['cookie_minutes'] > 0, 'Age gate confirm cookie minutes is positive');
verify($agSettings['deny_minutes'] === SiteRepository::ageGateLockoutMinutes(), 'Age gate deny cookie uses AGE_GATE_LOCKOUT_MINUTES single source (default 15)');
verify(str_contains($homeHtml, 'id="age-gate-overlay"') && str_contains($homeHtml, 'data-cookie-minutes="' . $agSettings['cookie_minutes'] . '"'), 'Home page renders 18+ modal overlay with configured cookie duration');
verify(str_contains($homeHtml, 'action="/age-verify"'), 'Modal includes POST /age-verify form for deny action');

$middleware = new AgeGateMiddleware();
unset($_COOKIE['duvin_age_denied']);
$_SERVER['REQUEST_URI'] = '/';
verify($middleware->handle() === true, 'AgeGateMiddleware allows normal access without denied cookie');

$_COOKIE['duvin_age_denied'] = '1';
verify($middleware->handle() === false, 'AgeGateMiddleware blocks root access when denied cookie is active');
$_SERVER['REQUEST_URI'] = '/under-18';
verify($middleware->handle() === true, 'AgeGateMiddleware allows /under-18 bypass');

$ageGateController = new AgeGateController();
$under18Html = capture(static fn () => $ageGateController->showUnder18());
verify(str_contains($under18Html, 'data-under18-remaining="') && !str_contains($under18Html, '<style>'), 'Under-18 page renders with auto-redirect timer and external CSS');
unset($_COOKIE['duvin_age_denied']);

// 13. Dynamic DB migration & performance optimization checks
$homePres = $home->presentation();
verify(count($homePres['hero'] ?? []) === 5 && count($homePres['tabs'] ?? []) === 3, 'Home presentation loaded dynamically from home_sections');
verify(count($products->commitments()) === 6, 'Product commitments loaded dynamically from settings');
$catFilters = $catalog->filters();
verify(count($catFilters) === 3 && count($catFilters[2]['options'] ?? []) === 5, 'Catalog price ranges loaded dynamically from settings');
verify($categories->overview()['title'] === 'Tất Cả Sản Phẩm', 'Category overview loaded dynamically from settings');
verify(str_contains($homeHtml, '/assets/css/home.css?v=') && !str_contains($homeHtml, '/assets/css/pdp.css'), 'Home loads page-specific CSS with cache-busting only');
verify(str_contains($homeHtml, 'rel="preload" as="image"'), 'Home preloads first hero image');
verify(str_contains($html, '/assets/css/pdp.css?v=') && !str_contains($html, '/assets/css/home.css'), 'PDP loads page-specific CSS with cache-busting only');
$headerHtml = strstr(strstr($homeHtml, '<header id="header"'), '</header>', true);
verify(str_contains($headerHtml, 'https://amis.duvin.vn') && str_contains($headerHtml, 'Về chúng tôi') && str_contains($headerHtml, '/ve-duvin') && str_contains($headerHtml, '/ve-nha-sang-lap') && !str_contains($headerHtml, '/kien-thuc-ruou-vang'), 'Header keeps the About and Amis links and hides Wine Knowledge');
verify(str_contains($html, '<link rel="canonical" href="/san-pham/vang-do-chateau-margaux-grand-cru-2018'), 'PDP sets dynamic canonical URL');

$oldRareHtml = capture(static fn () => $controller->category('old-rare'));
verify(str_contains($oldRareHtml, 'Old &amp; Rare') && strlen($oldRareHtml) > 500, 'Old & Rare category route renders');

$producerCatHtml = capture(static fn () => $controller->category('chateau-margaux'));
verify(str_contains($producerCatHtml, 'Château Margaux') && strlen($producerCatHtml) > 500, 'Producer category route renders');

// 14. Rule-based RecommendationService (FR-07)
$currentWine = $products->findBySlug('vang-do-chateau-margaux-grand-cru-2018');
$recommended = (new RecommendationService())->forProduct($currentWine, $products, 8);
verify(count($recommended) >= 4 && count($recommended) <= 8, 'Recommendation returns 4 to 8 products');
$recSlugs = array_column($recommended, 'slug');
verify(!in_array($currentWine['slug'], $recSlugs, true), 'Recommendation excludes current product');
verify(count(array_filter($recommended, static fn (array $p): bool => (bool) $p['in_stock'])) === count($recommended), 'Recommendation excludes out-of-stock products');
verify(str_contains($html, 'id="related-grid"') && str_contains($html, 'data-flickity-options'), 'PDP related products section renders as slider');

// 15. Price hiding & Nghị định 105/2017 compliance
verify(formatPriceLabel(0, true) === 'Liên hệ tư vấn', 'Zero price renders Liên hệ tư vấn');
verify(formatPriceLabel(1500000, false) === 'Liên hệ tư vấn', 'Hidden price mode renders Liên hệ tư vấn');
verify(formatPriceLabel(1500000, true) === '1.500.000₫', 'Visible price mode formats VND');
verify(str_contains($listingHtml, 'Liên hệ tư vấn') && !str_contains($listingHtml, '0₫'), 'Listing hides prices and never renders 0₫');
verify(str_contains($html, 'data-show-price="0"') && str_contains($html, 'Liên hệ tư vấn'), 'PDP hides price by default');

// 16. Server-side catalog filters, search index and navigation
verify(count($products->filtered(['wine_type' => ['vang-do']])) === 5, 'Backend red-wine filter returns five wines');
$italian = $products->filtered(['country' => ['y']]);
verify(count($italian) === 2 && count(array_filter($italian, static fn (array $p): bool => $p['country'] !== 'Ý')) === 0, 'Exact country slug y excludes US wines');
verify(count($products->filtered(['wine_type' => ['vang-do'], 'country' => ['chile']])) === 2, 'Backend combines filter groups with AND');
verify(count($products->filtered(['producer' => ['moet-chandon']])) === 1, 'Producer slug resolves Moët & Chandon');
$sorted = $products->filtered([], null, 'name');
$sortedNames = array_column($sorted, 'name');
$expectedNames = $sortedNames;
sort($expectedNames, SORT_STRING);
verify($sortedNames === $expectedNames, 'Name sort uses database ascending order');
verify(count($products->filtered(['country' => ['chile', 'y']])) === 4, 'Multi-select countries use OR within a group');
verify(count($products->filtered(['grape' => ['primitivo']])) === 1, 'Grape filter matches linked vintage taxonomy');
verify(count($products->filtered(['region' => ['bordeaux']])) === 1, 'Region filter matches exact slug');
$rareProducts = $products->filtered(['rare' => ['1']]);
verify(count($rareProducts) >= 1 && count(array_filter($rareProducts, static fn (array $p): bool => empty($p['is_rare']))) === 0, 'Old & Rare filter uses product flag');
$giftCategory = $categories->findBySlug('bo-qua-tang');
verify(count($catalog->filterChoices(true)) === 3, 'Gift filter choices contain recipient, occasion and box taxonomies');
verify(count($products->filtered(['gift_recipient' => ['doi-tac']], $giftCategory)) === 2, 'Gift recipient filter uses exact taxonomy slug');
verify(count($products->filtered(['gift_recipient' => ['doi-tac', 'ban-be']], $giftCategory)) === 3, 'Gift filters combine selections within a group with OR');
verify(array_column($products->filtered(['gift_recipient' => ['doi-tac'], 'gift_occasion' => ['tet'], 'gift_box' => ['hop-giay']], $giftCategory), 'slug') === ['hop-qua-tet'], 'Gift filters combine recipient, occasion and box with AND');
verify($products->filtered(['gift_recipient' => ['doi-tac'], 'gift_box' => ['hop-da']], $giftCategory) === [], 'Gift filter incompatible groups return zero products');
$_GET = ['gift_recipient' => ['doi-tac'], 'gift_occasion' => ['tet'], 'gift_box' => ['hop-giay']];
$_SERVER['REQUEST_URI'] = '/danh-muc/bo-qua-tang?' . http_build_query($_GET);
$giftFilteredHtml = capture(static fn () => $controller->category('bo-qua-tang'));
verify(substr_count($giftFilteredHtml, 'data-catalog-card') === 1 && str_contains($giftFilteredHtml, 'name="gift_recipient[]"') && str_contains($giftFilteredHtml, 'name="gift_occasion[]"') && str_contains($giftFilteredHtml, 'name="gift_box[]"') && !str_contains($giftFilteredHtml, 'name="min_price"') && !str_contains($giftFilteredHtml, 'Khoảng giá'), 'Gift page renders taxonomy filters without price filter');
$_GET['min_price'] = '999999999';
$_SERVER['REQUEST_URI'] .= '&min_price=999999999';
$giftPriceHtml = capture(static fn () => $controller->category('bo-qua-tang'));
verify(substr_count($giftPriceHtml, 'data-catalog-card') === 1, 'Legacy price parameter does not affect gift results');
$_GET = ['gift_recipient' => ['doi-tac'], 'gift_box' => ['hop-da']];
$_SERVER['REQUEST_URI'] = '/danh-muc/bo-qua-tang?' . http_build_query($_GET);
$emptyGiftHtml = capture(static fn () => $controller->category('bo-qua-tang'));
verify(str_contains($emptyGiftHtml, 'Nhờ Duvin tìm chai') && str_contains($emptyGiftHtml, 'gift_recipient%5B0%5D=doi-tac'), 'Empty gift results retain URL filters and show consultation CTA');
$redCategory = $categories->findBySlug('vang-do');
verify(count($products->filtered([], $redCategory)) === 5, 'Category listing uses backend wine type');
$_GET = ['wine_type' => 'vang-do', 'country' => 'chile'];
$_SERVER['REQUEST_URI'] = '/san-pham?wine_type=vang-do&country=chile';
$filteredHtml = capture(static fn () => $controller->index());
verify(substr_count($filteredHtml, 'data-catalog-card') === 2 && str_contains($filteredHtml, 'của 2 kết quả'), 'Server-rendered URL filter and count agree');
verify(str_contains($filteredHtml, '>Xóa tất cả</a>'), 'Active filters show the reset-all link');
$_GET = [];
$_SERVER['REQUEST_URI'] = '/san-pham';
$unfilteredHtml = capture(static fn () => $controller->index());
verify(!str_contains($unfilteredHtml, '>Xóa tất cả</a>'), 'Reset-all link is hidden when no filter is selected');
$_GET = ['country' => 'missing-country'];
$_SERVER['REQUEST_URI'] = '/san-pham?country=missing-country';
$emptyHtml = capture(static fn () => $controller->index());
verify(str_contains($emptyHtml, 'Chưa tìm thấy chai phù hợp') && str_contains($emptyHtml, 'Nhờ Duvin tìm chai') && str_contains($emptyHtml, 'của 0 kết quả'), 'Zero-result CTA renders from server');
$_GET = ['country' => 'chile'];
$_SERVER['REQUEST_URI'] = '/danh-muc/vang-do?country=chile';
$categoryFilteredHtml = capture(static fn () => $controller->category('vang-do'));
verify(substr_count($categoryFilteredHtml, 'data-catalog-card') === 2, 'Category URL applies server filters');
$_GET = [];
$_SERVER['REQUEST_URI'] = '/san-pham';
$mega = $site->content()['wine_mega'];
verify(array_keys($mega) === ['Loại vang', 'Quốc gia', 'Giống nho', 'Nhà sản xuất'], 'Mega menu shares four taxonomy groups with mobile');
verify(array_column($mega['Quốc gia'], 'label') === ['Pháp', 'Ý', 'Chile', 'Tây Ban Nha', 'Mỹ', 'Úc'], 'Mega country group contains only countries');
verify(count($mega['Giống nho']) > 0, 'Mega grape group is populated');
verify(count($mega['Nhà sản xuất']) > 0, 'Mega producer group is populated');
verify(substr_count($homeHtml, 'duvin-mega__column') === 4, 'Header renders four mega menu columns');
verify(str_contains($homeHtml, 'role="tablist"') && str_contains($homeHtml, 'id="menu-panel-products"'), 'Mobile menu renders accessible tabs');
verify(str_contains($categoryFilteredHtml, 'aria-current="page"'), 'Mobile menu marks the current category');
$regionChoices = $catalog->filterChoices()['region']['options'];
verify(count($regionChoices) > 0 && count(array_filter($regionChoices, static fn (array $r): bool => empty($r['country_slug']))) === 0, 'Regions belong to a country');
$searchService = new SearchService();
$searchService->invalidate();
$searchIndex = $searchService->index();
verify(count($searchIndex) === count($all) && isset($searchIndex[0]['sku'], $searchIndex[0]['name'], $searchIndex[0]['slug']), 'Search index covers active products with required fields');

// 16. Google Sheet 1-way Sync API ([Duvin_v1] 19-column format + ImageUploadService)
$apiController = new ApiController();
$secretKey = 'test-only-placeholder-key';
Config::set('GATEWAY_SECRET_KEY', $secretKey);

$unauthRes = $apiController->processSheetSync([], 'wrong_secret_key');
verify($unauthRes['status'] === 401 && ($unauthRes['body']['ok'] ?? true) === false, 'Sheet sync rejects invalid X-Gateway-Key with 401');

$badHeaderRes = $apiController->processSheetSync([
    'batch_id' => 'test_bad_header',
    'headers' => ['Mã sản phẩm', 'Sai tên cột'],
    'products' => [],
], $secretKey);
verify($badHeaderRes['status'] === 422 && ($badHeaderRes['body']['code'] ?? '') === 'VR-01', 'Sheet sync enforces VR-01 19-column header validation');

$expectedHeaders = [
    'Mã sản phẩm',
    'Tên sản phẩm',
    'Niên vụ',
    'Loại rượu',
    'Giống nho',
    'Xuất xứ',
    'Nhà sản xuất',
    'Nồng độ (% ABV)',
    'Đẳng cấp',
    'Giới thiệu tổng quan',
    'Tasting notes: Màu sắc',
    'Tasting notes: Mùi hương',
    'Tasting notes: Hương vị',
    'Tasting notes: Hậu vị',
    'Thông tin chi tiết sản phẩm',
    'Bảo quản & Cách thưởng thức',
    'Sản phẩm dành cho ai?',
    'Ảnh chính',
    'Thứ tự hiển thị',
];

$onePixelPngBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';
$testUploadFile = ROOT_PATH . '/public/uploads/products/dv-test-sync.webp';
$pdo = Database::connection();

try {
    $syncRes = $apiController->processSheetSync([
        'batch_id' => 'test_batch_sync',
        'batch_index' => 1,
        'total_batches' => 1,
        'headers' => $expectedHeaders,
        'products' => [
            [
                'row_number' => 2,
                'sku' => 'DV-TEST-SYNC',
                'name' => 'Vang Đỏ Test Sync Grand Cru',
                'vintages' => '2018; 2019',
                'wine_type' => 'Vang Đỏ',
                'grapes' => 'Cabernet Sauvignon, Merlot; Merlot',
                'origin' => 'Bordeaux, Pháp',
                'producer' => 'Château Margaux',
                'abv' => '14,5%; 14,0%',
                'classification' => 'Grand Cru Classé; Premier Cru',
                'short_desc' => 'Chai vang test đồng bộ từ Google Sheet Duvin_v1.',
                'tasting_color' => 'Đỏ ruby ánh tím',
                'tasting_aroma' => 'Hương quả lý chua đen, gỗ sồi Pháp',
                'tasting_palate' => 'Cấu trúc tannin mượt mà, tròn vị',
                'tasting_finish' => 'Hậu vị kéo dài, sâu lắng',
                'description' => 'Thông tin chi tiết sản phẩm test sync.',
                'serving_guide' => 'Ủ thở 45 phút ở 16-18 độ C.',
                'audience' => 'Doanh nhân và nhà sưu tầm rượu vang.',
                'image_base64' => $onePixelPngBase64,
                'image_hash' => md5($onePixelPngBase64),
                'sort_order' => 999,
            ],
        ],
    ], $secretKey);

    verify($syncRes['status'] === 200 && ($syncRes['body']['success_rows'] ?? 0) === 1, 'Sheet sync imports 19-column multi-vintage product successfully');
    verify(is_file($testUploadFile), 'ImageUploadService saves product image to public/uploads/products/{sku}.webp');

    $syncedWine = $products->findBySlug('vang-do-test-sync-grand-cru');
    verify($syncedWine !== null && $syncedWine['image'] === '/uploads/products/dv-test-sync.webp', 'Synced product stores clean /uploads/products/{sku}.webp path');
    $syncedVintages = $products->vintagesForProduct($syncedWine);
    verify(count($syncedVintages) === 2, 'Multi-vintage row creates 2 product_vintages records');
    verify(
        ($syncedVintages[0]['year'] ?? '') === '2019'
        && ($syncedVintages[0]['grape'] ?? '') === 'Merlot'
        && ($syncedVintages[0]['classification'] ?? '') === 'Premier Cru'
        && ($syncedVintages[1]['year'] ?? '') === '2018'
        && ($syncedVintages[1]['grape'] ?? '') === 'Cabernet Sauvignon, Merlot'
        && ($syncedVintages[1]['classification'] ?? '') === 'Grand Cru Classé',
        'Per-vintage grape and classification map accurately across semicolon-delimited vintages'
    );

    // Re-sync removing 2018 vintage -> 2018 should be deactivated
    $resyncRes = $apiController->processSheetSync([
        'batch_id' => 'test_batch_resync_vintage',
        'headers' => $expectedHeaders,
        'products' => [
            [
                'row_number' => 2,
                'sku' => 'DV-TEST-SYNC',
                'name' => 'Vang Đỏ Test Sync Grand Cru',
                'vintages' => '2019',
                'wine_type' => 'Vang Đỏ',
                'grapes' => 'Merlot',
                'origin' => 'Pháp - Bordeaux',
                'producer' => 'Château Margaux',
                'abv' => '14.0%',
                'classification' => 'Premier Cru',
                'short_desc' => 'Chai vang test đồng bộ lại chỉ còn 1 niên vụ.',
                'image_base64' => '',
            ],
        ],
    ], $secretKey);
    $resyncedVintages = $products->vintagesForProduct($products->findBySlug('vang-do-test-sync-grand-cru'));
    verify(
        $resyncRes['status'] === 200 && count($resyncedVintages) === 1 && ($resyncedVintages[0]['year'] ?? '') === '2019',
        'Re-syncing a product with fewer vintages deactivates removed vintages'
    );

    // Full-sync reconcile_active_skus deactivates SKUs removed from Sheet
    $existingSkus = array_values(array_filter(array_column($products->all(), 'sku'), static fn ($s): bool => $s !== 'DV-TEST-SYNC'));
    $reconcileRes = $apiController->processSheetSync([
        'batch_id' => 'test_batch_reconcile',
        'headers' => $expectedHeaders,
        'rows' => [],
        'reconcile_active_skus' => $existingSkus,
    ], $secretKey);
    verify(
        $reconcileRes['status'] === 200
        && ($reconcileRes['body']['deactivated'] ?? 0) === 1
        && $products->findBySlug('vang-do-test-sync-grand-cru') === null,
        'Full-sync reconcile deactivates products removed from Google Sheet'
    );
} finally {
    $cleanupStmt = $pdo->prepare('SELECT id FROM products WHERE sku = ?');
    $cleanupStmt->execute(['DV-TEST-SYNC']);
    $testProdId = $cleanupStmt->fetchColumn();
    if ($testProdId !== false) {
        $pdo->prepare('DELETE FROM product_vintage_grapes WHERE vintage_id IN (SELECT id FROM product_vintages WHERE product_id = ?)')->execute([(int) $testProdId]);
        $pdo->prepare('DELETE FROM product_vintages WHERE product_id = ?')->execute([(int) $testProdId]);
        $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([(int) $testProdId]);
    }
    $pdo->prepare('DELETE FROM taxonomies WHERE slug = ?')->execute(['premier-cru']);
    $pdo->prepare('DELETE FROM import_logs WHERE batch_id IN (?, ?, ?)')->execute([
        'test_batch_sync',
        'test_batch_resync_vintage',
        'test_batch_reconcile',
    ]);
    if (is_file($testUploadFile)) {
        @unlink($testUploadFile);
    }
}

try {
    $baseRow = [
        'sku' => 'DV-VAL-01',
        'name' => 'Vang Đỏ Hợp Lệ',
        'vintages' => '2020',
        'wine_type' => 'Vang đỏ',
        'grapes' => 'Merlot',
        'origin' => 'Pháp - Bordeaux',
        'producer' => 'Château Margaux',
        'abv' => '13.5%',
        'short_desc' => 'Mô tả hợp lệ.',
        'image_base64' => $onePixelPngBase64,
    ];
    $valRes = $apiController->processSheetSync([
        'batch_id' => 'test_validation_rules',
        'headers' => $expectedHeaders,
        'products' => [
            array_merge($baseRow, ['row_number' => 2, 'sku' => 'DV-VAL-NAME', 'name' => str_repeat('A', 256)]),
            array_merge($baseRow, ['row_number' => 3, 'sku' => 'DV-VAL-PROD', 'producer' => str_repeat('B', 151)]),
            array_merge($baseRow, ['row_number' => 4, 'sku' => 'DV-VAL-ABV', 'abv' => '30%']),
            array_merge($baseRow, ['row_number' => 5, 'sku' => 'DV-VAL-TYPE', 'wine_type' => 'Rượu ngoại không tồn tại']),
            array_merge($baseRow, ['row_number' => 6, 'sku' => 'DV-VAL-VINT', 'vintages' => '2018; 2020', 'abv' => '13.5%']),
            array_merge($baseRow, ['row_number' => 7, 'sku' => 'DV-VAL-ORD', 'sort_order' => '-1']),
            array_merge($baseRow, ['row_number' => 8, 'sku' => 'DV-VAL-ORD-OK', 'sort_order' => '77']),
            array_merge($baseRow, ['row_number' => 9, 'sku' => 'DV-VAL-ORD-DUP', 'sort_order' => '77']),
        ],
    ], $secretKey);

    $codes = array_column($valRes['body']['errors'] ?? [], 'code');
    verify(
        $valRes['status'] === 200
        && ($valRes['body']['success_rows'] ?? -1) === 1
        && ($valRes['body']['error_rows'] ?? 0) === 7
        && $codes === ['VR-06', 'VR-06', 'VR-09', 'VR-07', 'VR-13', 'VR-14', 'VR-14'],
        'Sheet sync strictly enforces length limits, ABV range, wine_type dictionary, 1-1 vintage mapping, and unique display_order'
    );
} finally {
    $cleanupOrd = $pdo->prepare('SELECT id FROM products WHERE sku = ?');
    $cleanupOrd->execute(['DV-VAL-ORD-OK']);
    $ordProdId = $cleanupOrd->fetchColumn();
    if ($ordProdId !== false) {
        $pdo->prepare('DELETE FROM product_vintage_grapes WHERE vintage_id IN (SELECT id FROM product_vintages WHERE product_id = ?)')->execute([(int) $ordProdId]);
        $pdo->prepare('DELETE FROM product_vintages WHERE product_id = ?')->execute([(int) $ordProdId]);
        $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([(int) $ordProdId]);
    }
    $ordImg = ROOT_PATH . '/public/uploads/products/dv-val-ord-ok.webp';
    if (is_file($ordImg)) {
        @unlink($ordImg);
    }
    $pdo->prepare('DELETE FROM import_logs WHERE batch_id = ?')->execute(['test_validation_rules']);
}

echo "PASS: {$count} database integration and MVC checks\n";
