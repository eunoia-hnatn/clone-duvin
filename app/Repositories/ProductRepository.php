<?php

declare(strict_types=1);

final class ProductRepository extends BaseRepository
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        return $this->filtered();
    }

    /** @param array<string, array<int, string>|string> $filters */
    public function filtered(array $filters = [], ?array $category = null, string $sort = 'featured'): array
    {
        $conditions = ['p.is_active = 1'];
        $params = [];
        $columns = [
            'wine_type' => ['t_type', 'wine_type'],
            'country' => ['t_country', 'country'],
            'producer' => ['t_prod', 'producer'],
            'classification' => ['t_class', 'classification'],
        ];
        foreach ($columns as $key => [$alias, $type]) {
            $values = array_values(array_unique(array_filter((array) ($filters[$key] ?? []), 'is_string')));
            if ($values === []) continue;
            $holders = [];
            foreach ($values as $i => $value) {
                $holder = $key . $i;
                $holders[] = ':' . $holder;
                $params[$holder] = $value;
            }
            $conditions[] = "$alias.type = '$type' AND $alias.slug IN (" . implode(',', $holders) . ')';
        }
        $vintageCondition = '';
        $vintages = array_values(array_unique(array_filter((array) ($filters['vintage'] ?? []), 'is_string')));
        if ($vintages !== []) {
            $holders = [];
            foreach ($vintages as $i => $value) {
                $holder = 'vintage' . $i;
                $holders[] = ':' . $holder;
                $params[$holder] = $value;
            }
            $vintageCondition = 'AND pv.vintage_year IN (' . implode(',', $holders) . ')';
            $conditions[] = 'v.id IS NOT NULL';
        }
        $grapes = array_values(array_unique(array_filter((array) ($filters['grape'] ?? []), 'is_string')));
        if ($grapes !== []) {
            $holders = [];
            foreach ($grapes as $i => $value) {
                $holder = 'grape' . $i;
                $holders[] = ':' . $holder;
                $params[$holder] = $value;
            }
            $grapeSlugs = implode(',', $holders);
            if ($vintages !== []) {
                $vintageCondition .= " AND EXISTS (
                    SELECT 1 FROM product_vintage_grapes pvg
                    JOIN taxonomies tg ON tg.id = pvg.grape_id
                    WHERE pvg.vintage_id = pv.id AND tg.type = 'grape' AND tg.slug IN ({$grapeSlugs})
                )";
            } else {
                $conditions[] = "EXISTS (
                    SELECT 1 FROM product_vintages vg
                    JOIN product_vintage_grapes pvg ON pvg.vintage_id = vg.id
                    JOIN taxonomies tg ON tg.id = pvg.grape_id
                    WHERE vg.product_id = p.id AND vg.is_active = 1 AND tg.type = 'grape'
                      AND tg.slug IN ({$grapeSlugs})
                )";
            }
        }
        foreach (['gift_recipient', 'gift_occasion', 'gift_box'] as $type) {
            $values = array_values(array_unique(array_filter((array) ($filters[$type] ?? []), 'is_string')));
            if ($values === []) continue;
            $holders = [];
            foreach ($values as $i => $value) {
                $holder = $type . $i;
                $holders[] = ':' . $holder;
                $params[$holder] = $value;
            }
            $conditions[] = "EXISTS (SELECT 1 FROM product_gift_taxonomies pgt JOIN taxonomies gt ON gt.id = pgt.taxonomy_id WHERE pgt.product_id = p.id AND gt.type = '$type' AND gt.is_active = 1 AND gt.slug IN (" . implode(',', $holders) . '))';
        }
        if (in_array('1', (array) ($filters['rare'] ?? []), true)) $conditions[] = 'p.is_rare = 1';
        $search = trim((string) ($filters['s'] ?? ''));
        if ($search !== '') {
            $terms = preg_split('/\s+/u', $search) ?: [];
            $terms = array_slice(array_values(array_filter($terms, static fn (string $t): bool => $t !== '')), 0, 8);
            foreach ($terms as $i => $term) {
                $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term) . '%';
                $key = 'search_' . $i;
                $conditions[] = "(
                    p.name LIKE :{$key}_name ESCAPE '!'
                    OR p.sku LIKE :{$key}_sku ESCAPE '!'
                    OR COALESCE(t_type.name, '') LIKE :{$key}_type ESCAPE '!'
                    OR COALESCE(t_country.name, '') LIKE :{$key}_country ESCAPE '!'
                    OR COALESCE(t_region.name, '') LIKE :{$key}_region ESCAPE '!'
                    OR COALESCE(t_prod.name, '') LIKE :{$key}_prod ESCAPE '!'
                    OR EXISTS (
                        SELECT 1 FROM product_vintages vg
                        JOIN product_vintage_grapes pvg ON pvg.vintage_id = vg.id
                        JOIN taxonomies tg ON tg.id = pvg.grape_id
                        WHERE vg.product_id = p.id AND vg.is_active = 1 AND tg.type = 'grape'
                          AND tg.name LIKE :{$key}_grape ESCAPE '!'
                    )
                )";
                foreach (['name', 'sku', 'type', 'country', 'region', 'prod', 'grape'] as $suffix) {
                    $params["{$key}_{$suffix}"] = $pattern;
                }
            }
        }
        $slug = (string) ($category['slug'] ?? '');
        if ($slug !== '' && !in_array($slug, ['all', 'san-pham', 'wine'], true)) {
            if ($slug === 'old-rare') $conditions[] = 'p.is_rare = 1';
            elseif (isset($category['id'])) {
                $type = (string) ($category['type'] ?? '');
                $column = ['wine_type' => 'wine_type_id', 'country' => 'country_id', 'region' => 'region_id', 'producer' => 'producer_id'][$type] ?? null;
                $conditions[] = $column === null ? '1 = 0' : "p.$column = :category_id";
                if ($column !== null) $params['category_id'] = (int) $category['id'];
            } else $conditions[] = '1 = 0';
        }
        $where = implode(' AND ', $conditions);
        $order = $sort === 'name' ? 'p.name ASC, p.id ASC' : 'p.is_featured DESC, p.display_order ASC, p.id ASC';
        $sql = "
            SELECT p.id, p.sku, p.name, p.slug, p.primary_image AS image,
                   p.short_description, p.full_description, p.storage_advice, p.target_audience,
                   p.display_order, p.is_featured, p.is_rare, p.is_active,
                   COALESCE(t_type.name, 'WINE') AS category_label,
                   COALESCE(t_type.slug, 'wine') AS category_slug,
                   CASE WHEN t_type.slug = 'bo-qua-tang' THEN 'gift' ELSE 'wine' END AS type,
                   t_prod.name AS producer,
                   t_country.name AS country,
                   t_region.name AS region,
                   t_class.name AS classification,
                   v.id AS vintage_id,
                   COALESCE(v.price, 0) AS price,
                   v.original_price,
                   v.vintage_year AS vintage,
                   v.alcohol_abv AS abv,
                   COALESCE(v.volume, '750ml') AS volume,
                   COALESCE(v.color, '') AS taste_color,
                   COALESCE(v.aroma, '') AS taste_aroma,
                   COALESCE(v.palate, '') AS taste_palate,
                   COALESCE(v.finish, '') AS taste_finish,
                   COALESCE(v.in_stock, 1) AS in_stock
            FROM products p
            LEFT JOIN taxonomies t_type ON p.wine_type_id = t_type.id
            LEFT JOIN taxonomies t_prod ON p.producer_id = t_prod.id
            LEFT JOIN taxonomies t_country ON p.country_id = t_country.id
            LEFT JOIN taxonomies t_region ON p.region_id = t_region.id
            LEFT JOIN taxonomies t_class ON p.classification_id = t_class.id
            LEFT JOIN product_vintages v ON v.id = (
                SELECT pv.id FROM product_vintages pv
                WHERE pv.product_id = p.id AND pv.is_active = 1 {$vintageCondition}
                ORDER BY pv.vintage_year DESC, pv.id ASC
                LIMIT 1
            )
            WHERE {$where}
            ORDER BY {$order}
        ";

        $rows = $this->fetchAll($sql, $params);
        return $this->formatProducts($rows);
    }

    public function findBySlug(string $slug): ?array
    {
        $sql = "
            SELECT p.id, p.sku, p.name, p.slug, p.primary_image AS image,
                   p.short_description, p.full_description, p.storage_advice, p.target_audience,
                   p.display_order, p.is_featured, p.is_rare, p.is_active,
                   COALESCE(t_type.name, 'WINE') AS category_label,
                   COALESCE(t_type.slug, 'wine') AS category_slug,
                   CASE WHEN t_type.slug = 'bo-qua-tang' THEN 'gift' ELSE 'wine' END AS type,
                   t_prod.name AS producer,
                   t_country.name AS country,
                   t_region.name AS region,
                   t_class.name AS classification,
                   v.id AS vintage_id,
                   COALESCE(v.price, 0) AS price,
                   v.original_price,
                   v.vintage_year AS vintage,
                   v.alcohol_abv AS abv,
                   COALESCE(v.volume, '750ml') AS volume,
                   COALESCE(v.color, '') AS taste_color,
                   COALESCE(v.aroma, '') AS taste_aroma,
                   COALESCE(v.palate, '') AS taste_palate,
                   COALESCE(v.finish, '') AS taste_finish,
                   COALESCE(v.in_stock, 1) AS in_stock
            FROM products p
            LEFT JOIN taxonomies t_type ON p.wine_type_id = t_type.id
            LEFT JOIN taxonomies t_prod ON p.producer_id = t_prod.id
            LEFT JOIN taxonomies t_country ON p.country_id = t_country.id
            LEFT JOIN taxonomies t_region ON p.region_id = t_region.id
            LEFT JOIN taxonomies t_class ON p.classification_id = t_class.id
            LEFT JOIN product_vintages v ON v.id = (
                SELECT pv.id FROM product_vintages pv
                WHERE pv.product_id = p.id AND pv.is_active = 1
                ORDER BY pv.vintage_year DESC, pv.id ASC
                LIMIT 1
            )
            WHERE p.is_active = 1 AND p.slug = :slug
            LIMIT 1
        ";

        $row = $this->fetch($sql, ['slug' => $slug]);
        if ($row === null) {
            return null;
        }
        $formatted = $this->formatProducts([$row]);
        return $formatted[0];
    }

    public function findMany(array $slugs): array
    {
        if (empty($slugs)) {
            return [];
        }

        $result = [];
        foreach ($slugs as $slug) {
            $product = $this->findBySlug($slug);
            if ($product !== null) {
                $result[] = $product;
            }
        }
        return $result;
    }

    public function forCategory(array $category): array
    {
        return $this->filtered([], $category);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function vintagesForProduct(array $product): array
    {
        if (empty($product['id'])) {
            return [];
        }

        $sql = "
            SELECT pv.id, pv.product_id, pv.vintage_year AS year, pv.alcohol_abv AS abv, pv.price,
                   pv.volume, pv.color, pv.aroma, pv.palate, pv.finish, pv.in_stock,
                   t_class.name AS vintage_classification
            FROM product_vintages pv
            LEFT JOIN taxonomies t_class ON pv.classification_id = t_class.id
            WHERE pv.product_id = :pid AND pv.is_active = 1
            ORDER BY pv.vintage_year DESC
        ";
        $rows = $this->fetchAll($sql, ['pid' => (int) $product['id']]);
        $defaultClassification = (string) ($product['classification'] ?? '');
        $defaultGrape = (string) ($product['grape'] ?? '');
        $vintageIds = array_map(static fn (array $r): int => (int) $r['id'], $rows);
        $grapesMap = $this->grapesMapForVintages($vintageIds);

        return array_map(static function (array $row) use ($defaultClassification, $defaultGrape, $grapesMap): array {
            $alcoholStr = isset($row['abv']) && $row['abv'] !== null
                ? str_replace('.', ',', (string) $row['abv']) . '%'
                : '';
            $vid = (int) $row['id'];
            $vintageClass = !empty($row['vintage_classification'])
                ? (string) $row['vintage_classification']
                : $defaultClassification;
            $vintageGrape = $grapesMap[$vid] ?? $defaultGrape;

            return [
                'id'             => $vid,
                'year'           => (string) $row['year'],
                'alcohol'        => $alcoholStr,
                'classification' => $vintageClass !== '' ? $vintageClass : '—',
                'grape'          => $vintageGrape !== '' ? $vintageGrape : '—',
                'price'          => (int) ($row['price'] ?? 0),
                'volume'         => (string) ($row['volume'] ?? '750 ml'),
                'color'          => (string) ($row['color'] ?? ''),
                'aroma'          => (string) ($row['aroma'] ?? ''),
                'palate'         => (string) ($row['palate'] ?? ''),
                'finish'         => (string) ($row['finish'] ?? ''),
                'in_stock'       => (bool) ($row['in_stock'] ?? 1),
            ];
        }, $rows);
    }

    /**
     * @return array<int, array{0: string, 1: string}>
     */
    public function faqs(): array
    {
        $rows = $this->fetchAll('SELECT question_template, answer_template FROM faqs WHERE is_active = 1 ORDER BY display_order ASC, id ASC');
        return array_map(
            static fn (array $r): array => [(string) $r['question_template'], (string) $r['answer_template']],
            $rows
        );
    }

    /**
     * @return array<int, array{score: int, name: string, quote: string}>
     */
    public function reviewsForProduct(array $product): array
    {
        if (empty($product['id'])) {
            return [];
        }

        $sql = 'SELECT score, expert_name AS name, quote FROM expert_reviews WHERE product_id = :pid AND is_active = 1 ORDER BY display_order ASC, id ASC';
        $rows = $this->fetchAll($sql, ['pid' => (int) $product['id']]);
        return array_map(static fn (array $r): array => [
            'score' => (int) ($r['score'] ?? 0),
            'name'  => (string) ($r['name'] ?? ''),
            'quote' => (string) ($r['quote'] ?? ''),
        ], $rows);
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: string}>
     */
    public function commitments(): array
    {
        return $this->fetchJsonSetting('pdp_commitments', []);
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array<string, mixed>>
     */
    private function formatProducts(array $rows): array
    {
        if ($rows === []) {
            return [];
        }

        $vintageIds = array_values(array_unique(array_filter(
            array_map(static fn (array $r): int => (int) ($r['vintage_id'] ?? 0), $rows),
            static fn (int $id): bool => $id > 0
        )));
        $grapesMap = $this->grapesMapForVintages($vintageIds);

        return array_map(
            fn (array $row): array => $this->formatProduct($row, $grapesMap[(int) ($row['vintage_id'] ?? 0)] ?? ''),
            $rows
        );
    }

    /**
     * @param array<int, int> $vintageIds
     * @return array<int, string>
     */
    private function grapesMapForVintages(array $vintageIds): array
    {
        if ($vintageIds === []) {
            return [];
        }

        $placeholders = implode(', ', array_fill(0, count($vintageIds), '?'));
        $rows = $this->fetchAll(
            "SELECT pvg.vintage_id, t.name, pvg.percentage
             FROM product_vintage_grapes pvg
             INNER JOIN taxonomies t ON t.id = pvg.grape_id
             WHERE pvg.vintage_id IN ({$placeholders})
             ORDER BY pvg.percentage DESC, t.display_order ASC",
            $vintageIds
        );

        $grouped = [];
        foreach ($rows as $r) {
            $vid = (int) $r['vintage_id'];
            $pct = $r['percentage'] !== null ? ' (' . rtrim(rtrim((string) $r['percentage'], '0'), '.') . '%)' : '';
            $grouped[$vid][] = (string) $r['name'] . $pct;
        }

        $map = [];
        foreach ($grouped as $vid => $parts) {
            $map[$vid] = implode(', ', $parts);
        }
        return $map;
    }

    private function formatProduct(array $row, string $grape = ''): array
    {
        $origin = implode(', ', array_filter([$row['region'] ?? '', $row['country'] ?? '']));
        $alcoholStr = isset($row['abv']) && $row['abv'] !== null
            ? str_replace('.', ',', (string) $row['abv']) . '%'
            : '';

        return [
            'id'                => (int) $row['id'],
            'sku'               => (string) $row['sku'],
            'name'              => (string) $row['name'],
            'slug'              => (string) $row['slug'],
            'aliases'           => [(string) $row['slug']],
            'image'             => (string) $row['image'],
            'price'             => (int) ($row['price'] ?? 0),
            'original_price'    => isset($row['original_price']) ? (int) $row['original_price'] : null,
            'type'              => (string) ($row['type'] ?? 'wine'),
            'category_label'    => (string) ($row['category_label'] ?? 'WINE'),
            'category_slug'     => (string) ($row['category_slug'] ?? 'wine'),
            'producer'          => (string) ($row['producer'] ?? ''),
            'country'           => (string) ($row['country'] ?? ''),
            'region'            => (string) ($row['region'] ?? ''),
            'origin'            => $origin,
            'classification'    => (string) ($row['classification'] ?? ''),
            'grape'             => $grape,
            'vintage'           => (string) ($row['vintage'] ?? 'NV'),
            'abv'               => $alcoholStr,
            'volume'            => (string) ($row['volume'] ?? '750ml'),
            'in_stock'          => (bool) ($row['in_stock'] ?? 1),
            'is_featured'       => (bool) ($row['is_featured'] ?? 0),
            'is_rare'           => (bool) ($row['is_rare'] ?? 0),
            'short_description' => (string) ($row['short_description'] ?? ''),
            'full_description'  => (string) ($row['full_description'] ?? ''),
            'storage_advice'    => (string) ($row['storage_advice'] ?? ''),
            'target_audience'   => (string) ($row['target_audience'] ?? ''),
            'display_order'     => (int) ($row['display_order'] ?? 0),
        ];
    }
}
