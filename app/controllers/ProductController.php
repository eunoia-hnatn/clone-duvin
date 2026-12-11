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

    public function category(string $slug): void
    {
        $category = $this->categories->findBySlug($slug);
        if ($category === null) {
            $this->notFound();
            return;
        }
        if (($category['type'] ?? '') === 'producer') {
            $brand = (new BrandRepository())->findBySlug($category['slug']);
            $this->render('producer-detail', [
                'pageTitle' => $category['title'] . ' | Nhà sản xuất | Duvin',
                'pageStyles' => ['/assets/css/producer.css'],
                'producer' => $brand ?? $category,
                'products' => $this->products->forCategory($category),
                'detail' => $this->catalog->detail(),
                'priceNote' => $this->catalog->priceNote(),
                'site' => $this->site->content(),
            ]);
            return;
        }
        $this->listing($category);
    }

    private function listing(array $category): void
    {
        $isGiftCategory = $category['slug'] === 'bo-qua-tang';
        $choices = $this->catalog->filterChoices($isGiftCategory);
        $selected = [];
        foreach (array_keys($choices) as $key) {
            $raw = $_GET[$key] ?? [];
            $selected[$key] = array_values(array_unique(array_filter((array) $raw, static fn ($value): bool => is_string($value) && $value !== '')));
        }
        $selected['rare'] = !$isGiftCategory && in_array('1', (array) ($_GET['rare'] ?? []), true) ? ['1'] : [];
        $selected['s'] = is_string($_GET['s'] ?? null) ? $_GET['s'] : '';
        $sort = ($_GET['sort'] ?? '') === 'name' ? 'name' : 'featured';
        $this->render('products', [
            'pageTitle'          => $category['title'] . ' | Duvin',
            'pageStyles'         => ['/assets/css/products.css', '/assets/css/catalog-filter.css'],
            'pageScripts'        => ['/assets/js/catalog-filter.js'],
            'category'           => $category,
            'isGiftCategory' => $isGiftCategory,
            'products' => $this->products->filtered($selected, $category, $sort),
            'selectedFilters' => $selected,
            'sort' => $sort,
            'categoryNavigation' => $this->categories->navigation(),
            'filters' => $isGiftCategory ? [] : $this->catalog->filters(),
            'filterChoices' => $choices,
            'detail' => $this->catalog->detail(),
            'priceNote' => $this->catalog->priceNote(),
            'site' => $this->site->content(),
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
            'pageStyles'      => ['/assets/css/pdp.css'],
            'pageScripts'     => ['/assets/js/pdp.js'],
            'body_class'      => 'single-product woocommerce woocommerce-page',
            'product'         => $product,
            'vintages'        => $this->products->vintagesForProduct($product),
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
