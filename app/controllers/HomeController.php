<?php

declare(strict_types=1);

final class HomeController extends BaseController
{
    protected ?string $layout = 'layouts/master';

    public function __construct(private HomeRepository $home, private BrandRepository $brands, private SiteRepository $site)
    {
    }

    public function index(): void
    {
        $home = $this->home->content();
        $site = $this->site->content();
        $producerLinks = array_filter($site['wine_mega']['Nhà sản xuất'] ?? [], static fn (array $link): bool => isset($link['slug']));
        $producers = array_column($producerLinks, null, 'slug');
        $requestedProducer = $_GET['nha-san-xuat'] ?? '';
        $activeProducer = is_string($requestedProducer) && isset($producers[$requestedProducer])
            ? $requestedProducer
            : array_key_first($producers);
        $producerProducts = $activeProducer === null
            ? []
            : array_slice((new ProductRepository())->filtered(['producer' => [(string) $activeProducer]]), 0, 4);
        $brands = array_values(array_filter($this->brands->all(), static function (array $brand): bool {
            $logo = (string) ($brand['logo'] ?? '');
            if ($logo === '' || $logo === '/assets/images/brand-placeholder.png') return false;
            return str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://')
                || (str_starts_with($logo, '/assets/') && is_file(dirname(__DIR__, 2) . '/public' . $logo));
        }));
        $this->render('home', [
            'pageTitle'    => 'Duvin — Bộ Sưu Tập Rượu Vang Cao Cấp',
            'bodyClass'    => 'home page-template page-template-page-blank page-template-page-blank-php page page-id-21',
            'pageStyles'   => ['/assets/css/home.css'],
            'preloadImage' => $home['hero_slides'][0]['image']['src'] ?? null,
            'home'         => $home,
            'presentation' => $this->home->presentation(),
            'brands'       => $brands,
            'site'         => $site,
            'producers'    => $producers,
            'activeProducer' => $activeProducer,
            'producerProducts' => $producerProducts,
        ]);
    }
}
