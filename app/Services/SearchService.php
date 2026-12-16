<?php
declare(strict_types=1);

final class SearchService
{
    private const CACHE_TTL_SECONDS = 300;
    private string $cacheFile;

    public function __construct()
    {
        $this->cacheFile = ROOT_PATH . '/storage/cache/search-index.json';
    }

    public function index(): array
    {
        if (is_file($this->cacheFile)) {
            $mtime = @filemtime($this->cacheFile);
            if ($mtime !== false && ($mtime + self::CACHE_TTL_SECONDS) > time()) {
                $cached = json_decode((string) file_get_contents($this->cacheFile), true);
                if (is_array($cached)) {
                    return $cached;
                }
            }
        }
        $items = array_map(static fn (array $p): array => [
            'sku'      => $p['sku'],
            'name'     => $p['name'],
            'type'     => $p['category_label'],
            'country'  => $p['country'],
            'region'   => $p['region'] ?? '',
            'grape'    => ($p['grape'] ?? '') === '—' ? '' : ($p['grape'] ?? ''),
            'producer' => $p['producer'],
            'image'    => $p['image'],
            'slug'     => $p['slug'],
        ], (new ProductRepository())->all());
        $dir = dirname($this->cacheFile);
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        @file_put_contents($this->cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        return $items;
    }

    public function invalidate(): void
    {
        if (is_file($this->cacheFile)) @unlink($this->cacheFile);
    }
}
