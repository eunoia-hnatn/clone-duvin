<?php

declare(strict_types=1);

final class ProductController extends BaseController
{
    protected ?string $layout = 'layouts/master';

    public function __construct(
        private ProductRepository $products,
        private CategoryRepository $categories,
        private CatalogRepository $catalog,
        private SiteRepository $site
    ) {
    }

    public function index(): void
    {
        $this->listing($this->categories->overview());
    }

    public function byTaxonomy(string $type, string $slug): void
    {
        $category = $this->categories->findBySlug($slug);
        if ($category === null || ($category['type'] ?? '') !== $type) {
            if ($type === 'grape') {
                $grape = $this->catalog->findTaxonomy('grape', $slug);
                if ($grape === null) {
                    $this->notFound();
                    return;
                }
                $this->listing([
                    'id'    => (int) $grape['id'],
                    'type'  => 'grape',
                    'slug'  => (string) $grape['slug'],
                    'title' => (string) $grape['name'],
                    'desc'  => '',
                ], ['grape' => [(string) $grape['slug']]]);
                return;
            }
            $this->notFound();
            return;
        }
        $this->listing($category);
    }

    public function category(string $slug): void
    {
        $category = $this->categories->findBySlug($slug);
        if ($category === null) {
            $this->notFound();
            return;
        }
        $this->listing($category);
    }

    /**
     * @param array<string, mixed> $category
     * @param array<string, list<string>> $forcedFilters
     */
    private function listing(array $category, array $forcedFilters = []): void
    {
        $isGiftCategory = $category['slug'] === 'bo-qua-tang';
        $choices = $this->catalog->filterChoices($isGiftCategory, $category);
        $hasRare = !$isGiftCategory && $this->catalog->hasRareProducts();
        $selected = [];
        foreach (array_keys($choices) as $key) {
            $raw = $_GET[$key] ?? [];
            $selected[$key] = array_values(array_unique(array_filter((array) $raw, static fn ($value): bool => is_string($value) && $value !== '')));
        }
        foreach ($forcedFilters as $fKey => $fValues) {
            $selected[$fKey] = $fValues;
        }
        $selected['rare'] = $hasRare && in_array('1', (array) ($_GET['rare'] ?? []), true) ? ['1'] : [];
        $selected['s'] = is_string($_GET['s'] ?? null) ? $_GET['s'] : '';
        $sort = ($_GET['sort'] ?? '') === 'name' ? 'name' : 'featured';
        $queryCategory = ($category['type'] ?? '') === 'grape' ? $this->categories->overview() : $category;
        $allProducts = $this->products->filtered($selected, $queryCategory, $sort);
        $perPage = 12;
        $totalItems = count($allProducts);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $currentPage = max(1, min($totalPages, (int) ($_GET['page'] ?? 1)));
        $offset = ($currentPage - 1) * $perPage;
        $products = array_slice($allProducts, $offset, $perPage);
        $pagination = [
            'current'    => $currentPage,
            'perPage'    => $perPage,
            'totalItems' => $totalItems,
            'totalPages' => $totalPages,
            'from'       => $totalItems === 0 ? 0 : $offset + 1,
            'to'         => min($totalItems, $offset + count($products)),
        ];
        $this->render('products', [
            'pageTitle'          => $category['title'] . ' | Duvin',
            'pageStyles'         => ['/assets/css/products.css', '/assets/css/catalog-filter.css'],
            'pageScripts'        => ['/assets/js/catalog-filter.js'],
            'category'           => $category,
            'isGiftCategory'     => $isGiftCategory,
            'hasRareProducts'    => $hasRare,
            'products'           => $products,
            'pagination'         => $pagination,
            'selectedFilters'    => $selected,
            'sort'               => $sort,
            'filterChoices'      => $choices,
            'detail'             => $this->catalog->detail(),
            'priceNote'          => $this->catalog->priceNote(),
            'site'               => $this->site->content(),
        ]);
    }

    public function show(string $slug): void
    {
        $product = $this->products->findBySlug($slug);
        if ($product === null) {
            $this->notFound();
            return;
        }
        $relatedProducts = (new RecommendationService())->forProduct($product, $this->products, 8);
        $this->render('product-detail', [
            'pageTitle'       => $product['name'] . ' | Duvin',
            'pageStyles'      => ['/assets/css/products.css', '/assets/css/pdp.css'],
            'pageScripts'     => ['/assets/js/pdp.js'],
            'body_class'      => 'single-product woocommerce woocommerce-page',
            'product'         => $product,
            'vintages'        => $this->products->vintagesForProduct($product),
            'vintageQuery'    => is_string($_GET['vintage'] ?? null) ? $_GET['vintage'] : '',
            'reviews'         => $this->products->reviewsForProduct($product),
            'faqs'            => $this->products->faqs(),
            'commitments'     => $this->products->commitments(),
            'detail'          => $this->catalog->detail(),
            'relatedProducts' => $relatedProducts,
            'priceNote'       => $this->catalog->priceNote(),
            'site'            => $this->site->content(),
        ]);
    }
}
