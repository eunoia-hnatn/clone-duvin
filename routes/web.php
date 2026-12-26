<?php

/** @var Router $router */
$ageGate  = new AgeGateController();
$api      = new ApiController();
$home     = new HomeController(new HomeRepository(), new BrandRepository(), new SiteRepository());
$products = new ProductController(new ProductRepository(), new CategoryRepository(), new CatalogRepository(), new SiteRepository());
$pages    = new PageController(new SiteRepository(), new ArticleRepository());
$slug = '[a-z0-9-]+';
$categoryPath = '[a-z0-9-]+(?:/[a-z0-9-]+)*';

// Age Gate & API Sync endpoints (không qua AgeGateMiddleware)
$router->post('/age-verify', [$ageGate, 'handleVerify']);
$router->get('/under-18', [$ageGate, 'showUnder18']);
$router->post('/api/admin/sheet-sync', [$api, 'sheetSync']);
$router->get('/api/search-index.json', [$api, 'searchIndex']);

// Các route nội dung: chặn khi có cookie `duvin_age_denied=1` (thời gian khóa cấu hình động), còn bình thường render HTML + Modal 18+
$router->group('/', function (Router $router) use ($home, $products, $pages, $slug, $categoryPath): void {
    $router->get('/', [$home, 'index']);
    $router->get('/home', [$home, 'index']);
    $router->get('/san-pham', [$products, 'index']);
    $router->get('/san-pham/loai/{slug}', static function (string $slug) use ($products): void {
        $products->byTaxonomy('wine_type', $slug);
    }, ['slug' => $slug]);
    $router->get('/san-pham/quoc-gia/{slug}', static function (string $slug) use ($products): void {
        $products->byTaxonomy('country', $slug);
    }, ['slug' => $slug]);
    $router->get('/san-pham/nha-san-xuat/{slug}', static function (string $slug) use ($products): void {
        $products->byTaxonomy('producer', $slug);
    }, ['slug' => $slug]);
    $router->get('/san-pham/giong-nho/{slug}', static function (string $slug) use ($products): void {
        $products->byTaxonomy('grape', $slug);
    }, ['slug' => $slug]);
    $router->get('/san-pham/old-rare', static function () use ($products): void {
        $products->category('old-rare');
    });
    // Legacy demo links requested a non-existent second product page.
    // Preserve filter query parameters; filtering remains a Back-end task.
    $router->get('/san-pham/page/2', static function (): void {
        $query = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
        header('Location: /san-pham' . ($query ? '?' . $query : ''), true, 301);
    });
    $router->get('/san-pham/{slug}', [$products, 'show'], ['slug' => $slug]);
    $router->get('/danh-muc/kien-thuc-4', static function (): void {
        $query = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
        header('Location: /danh-muc/kien-thuc-1/' . ($query ? '?' . $query : ''), true, 301);
    });
    // Redirect legacy homepage category URLs to canonical taxonomy slugs without mutating DB rows.
    $legacyCategoryRedirects = [
        '/danh-muc/vang-phap' => '/danh-muc/phap',
        '/danh-muc/vang-y' => '/danh-muc/y',
        '/danh-muc/vang-tan-the-gioi' => '/danh-muc/wine?country[]=chile&country[]=my&country[]=uc',
        '/danh-muc/set-thu-ruou' => '/danh-muc/bo-qua-tang',
    ];
    foreach ($legacyCategoryRedirects as $legacyPath => $targetUrl) {
        $router->get($legacyPath, static function () use ($targetUrl): void {
            $query = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
            $dest = $targetUrl . ($query ? (str_contains($targetUrl, '?') ? '&' : '?') . $query : '');
            header('Location: ' . $dest, true, 301);
        });
    }
    // /danh-muc/ dùng chung cho danh mục bài viết và danh mục sản phẩm: tra bảng article_categories trước,
    // không suy loại danh mục từ mẫu slug.
    $articleCategories = new ArticleRepository();
    $router->get('/danh-muc/{slug}', static function (string $slug) use ($pages, $products, $articleCategories): void {
        if ($articleCategories->categoryBySlug($slug) !== null) {
            $pages->articleCategory($slug);
            return;
        }
        $products->category($slug);
    }, ['slug' => $categoryPath]);
    $router->get('/ve-duvin', [$pages, 'about']);
    $router->get('/ve-nha-sang-lap', [$pages, 'founder']);
    $router->get('/dich-vu-ca-nhan-hoa', [$pages, 'personalizedService']);
    $router->get('/kien-thuc-ruou-vang', [$pages, 'blog']);
    $router->get('/kien-thuc-ruou-vang/page/{page}', static function (string $page) use ($pages): void {
        $pages->blog((int) $page);
    }, ['page' => '[1-9][0-9]*']);
    $router->get('/kien-thuc-whisky', [$pages, 'blog']);
    $router->get('/kien-thuc-whisky/page/{page}', static function (string $page) use ($pages): void {
        $pages->blog((int) $page);
    }, ['page' => '[1-9][0-9]*']);
    $router->get('/blog/{slug}', [$pages, 'article'], ['slug' => $slug]);
    $router->get('/tai-khoan/lost-password', [$pages, 'lostPassword']);

    // Keep existing bookmarks working while internal links use the current URLs.
    $router->get('/ve-dangtau-whisky', static function (): void {
        header('Location: /ve-duvin', true, 301);
    });
    $router->get('/product-category/{slug}', static function (string $slug): void {
        $query = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
        header('Location: /danh-muc/' . $slug . ($query ? '?' . $query : ''), true, 301);
    }, ['slug' => $categoryPath]);
}, [AgeGateMiddleware::class]);

// No application POST endpoints exist yet. Router::post() is available for Phase 2.
