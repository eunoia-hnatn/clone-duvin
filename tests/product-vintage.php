<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap/app.php';

function verifyProduct(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$database = new PDO('sqlite::memory:');
Database::setConnection($database);
$database->exec(<<<'SQL'
    CREATE TABLE products (
        id INTEGER PRIMARY KEY, is_active INTEGER, wine_type_id INTEGER, country_id INTEGER,
        producer_id INTEGER, classification_id INTEGER, region_id INTEGER, sku TEXT, name TEXT,
        slug TEXT, primary_image TEXT, short_description TEXT, full_description TEXT,
        storage_advice TEXT, target_audience TEXT, display_order INTEGER, is_featured INTEGER, is_rare INTEGER
    );
    CREATE TABLE taxonomies (id INTEGER PRIMARY KEY, name TEXT, slug TEXT, type TEXT, is_active INTEGER, display_order INTEGER);
    CREATE TABLE product_vintages (
        id INTEGER PRIMARY KEY, product_id INTEGER, vintage_year TEXT, is_active INTEGER,
        alcohol_abv REAL, price INTEGER, original_price INTEGER, volume TEXT, color TEXT, aroma TEXT,
        palate TEXT, finish TEXT, in_stock INTEGER, classification_id INTEGER
    );
    CREATE TABLE product_vintage_grapes (vintage_id INTEGER, grape_id INTEGER, percentage REAL);
    CREATE TABLE settings (key TEXT PRIMARY KEY, value TEXT);
    INSERT INTO products (id, is_active, sku, name, slug, primary_image, display_order)
    VALUES (1, 1, 'DEMO-WINE', 'Vang Đỏ Kiểm Thử', 'vang-do-kiem-thu', '/assets/images/wine1.jpg', 1);
    INSERT INTO taxonomies VALUES (1, 'Merlot', 'merlot', 'grape', 1, 0);
    INSERT INTO product_vintages (id, product_id, vintage_year, is_active, alcohol_abv, color)
    VALUES (1, 1, '2022', 1, 14, 'Đỏ đậm'), (2, 1, '2015', 1, NULL, 'Đỏ ruby'),
           (3, 1, 'NV', 1, NULL, NULL), (4, 1, '2025', 0, NULL, NULL);
    INSERT INTO product_vintage_grapes VALUES (1, 1, 100);
    SQL);

$groups = (new CatalogRepository())->filterChoices();
$order = array_keys($groups);
verifyProduct(array_search('grape', $order, true) === 2 && array_search('vintage', $order, true) === 3, 'Grape precedes vintage in catalog filters');
verifyProduct(array_column($groups['vintage']['options'], 'slug') === ['2015', '2022'], 'Catalog options contain active numbered vintages in ascending order');

$product = [
    'id' => 1,
    'name' => 'Vang Đỏ Kiểm Thử',
    'sku' => 'DEMO-WINE',
    'type' => 'wine',
    'category_label' => 'Vang đỏ',
    'image' => '/assets/images/wine1.jpg',
    'producer' => 'Nhà sản xuất kiểm thử',
    'origin' => 'Pháp',
];
$repository = new ProductRepository();
$vintages = $repository->vintagesForProduct($product);
$selectedFilters = ['s' => '', 'vintage' => ['2015']];
$items = $repository->filtered($selectedFilters);
verifyProduct(count($items) === 1 && $items[0]['vintage'] === '2015', 'Catalog cards use the matching vintage');
$itemsWithMultipleYears = $repository->filtered(['vintage' => ['2015', '2022']]);
verifyProduct(count($itemsWithMultipleYears) === 1 && $itemsWithMultipleYears[0]['vintage'] === '2022', 'Catalog cards use the latest matching vintage when multiple years match');
verifyProduct($repository->filtered(['vintage' => ['2025']]) === [], 'Inactive vintages do not match the filter');
verifyProduct($repository->filtered(['vintage' => ['2015'], 'grape' => ['merlot']]) === [], 'A grape on another vintage cannot satisfy the combined filters');
verifyProduct(array_column($repository->filtered(['grape' => ['merlot']]), 'id') === [1], 'Grape-only filtering still matches a product with an active vintage of that grape');

$database->exec("INSERT INTO taxonomies VALUES (2, 'Cabernet Sauvignon', 'cabernet-sauvignon', 'grape', 1, 0)");
$database->exec('INSERT INTO product_vintage_grapes VALUES (2, 2, 100)');
$combined = $repository->filtered(['vintage' => ['2015', '2022'], 'grape' => ['cabernet-sauvignon']]);
verifyProduct(count($combined) === 1 && $combined[0]['vintage'] === '2015' && str_contains($combined[0]['grape'], 'Cabernet Sauvignon'), 'Card details come from the same vintage that satisfies both filters');

$cardProduct = $items[0];
$index = 0;
$sort = 'featured';
$filterChoices = $groups;
$filterChoices['vintage']['options'][0]['slug'] = 2015;
ob_start();
require VIEW_PATH . '/components/catalog/sidebar.php';
require VIEW_PATH . '/components/catalog/product-card.php';
$html = ob_get_clean();
verifyProduct(str_contains($html, 'name="vintage[]" value="2015" checked'), 'Numeric database years stay checked after GET submission');
verifyProduct(substr_count($html, 'href="/san-pham/vang-do-kiem-thu?vintage=2015"') === 2, 'Image and title links carry the selected vintage');
unset($selectedFilters);
ob_start();
require VIEW_PATH . '/components/catalog/product-card.php';
$html = ob_get_clean();
verifyProduct(substr_count($html, 'href="/san-pham/vang-do-kiem-thu"') === 2, 'Cards outside a vintage filter retain their original links');

function productView(array $product, array $vintages, array $commitments, ?string $vintageQuery = null): DOMXPath
{
    ob_start();
    try {
        require VIEW_PATH . '/product-detail.php';
        $html = ob_get_contents();
    } finally {
        ob_end_clean();
    }

    $document = new DOMDocument();
    $document->loadHTML('<meta charset="utf-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
    return new DOMXPath($document);
}

$page = productView($product, $vintages, $repository->commitments());
$options = $page->query('//*[@id="vintage-select"]/option');
verifyProduct($options->length === 3 && $options[0]->nodeValue === '2015' && $options[2]->nodeValue === 'NV', 'Detail lists oldest first and keeps non-vintage selectable');
verifyProduct($page->evaluate('string(//*[@id="vintage-select"]/option[@selected]/@value)') === '2022', 'Latest numbered vintage is the default');
verifyProduct($page->query('//*[@id="product-name"]/following-sibling::*[1][@class="vintage-picker"]')->length === 1, 'Vintage picker is immediately below the product name');
verifyProduct($page->query('//*[@id="product-detail-view"]//*[@id="vintage-announcement"][@role="status"]')->length === 1, 'Vintage status is inside product detail');
verifyProduct($page->query('//*[@class="duvin-promises"]')->length === 0, 'Missing commitments do not render an empty section');

$database->prepare('INSERT INTO settings VALUES (?, ?)')->execute([
    'pdp_commitments',
    json_encode([['shield', 'Cam kết kiểm thử', 'Nội dung lấy từ cấu hình']], JSON_THROW_ON_ERROR),
]);
$page = productView($product, $vintages, $repository->commitments(), '2015');
verifyProduct($page->evaluate('string(//*[@id="copy-consultation"]/@data-product-vintage)') === '2015', 'Deep links initialize the consultation vintage');
verifyProduct($page->evaluate('string(//*[@data-vintage="color"])') === 'Đỏ ruby', 'Deep links initialize the tasting notes');
verifyProduct($page->query('//*[@class="attributes"]/dl[1]//*[@data-attr-row="grape"][@hidden]')->length === 1, 'Unavailable grape is hidden in the left column');
verifyProduct($page->query('//*[@class="attributes"]/dl[2]//*[@data-attr-row="alcohol"][@hidden]')->length === 1, 'Unavailable ABV is hidden in the right column');
verifyProduct($page->evaluate('string(//*[@class="duvin-promises"]//strong)') === 'Cam kết kiểm thử', 'Configured commitments are rendered');
$fallback = productView($product, [], []);
verifyProduct($fallback->evaluate('string(//*[@id="vintage-select"][@disabled]/option[@selected])') === 'NV', 'A single fallback vintage is shown without adding a tab stop');

echo "PASS: product vintage filters, detail layout, deep links and commitments\n";
