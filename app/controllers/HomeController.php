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
            'site'         => $this->site->content(),
        ]);
    }
}
