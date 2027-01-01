<?php

declare(strict_types=1);

final class CatalogRepository extends BaseRepository
{
    public function hasRareProducts(): bool
    {
        $row = $this->fetch('SELECT 1 FROM products WHERE is_active = 1 AND is_rare = 1 LIMIT 1');
        return $row !== null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findTaxonomy(string $type, string $slug): ?array
    {
        return $this->fetch(
            'SELECT id, type, name, slug FROM taxonomies WHERE type = :type AND slug = :slug AND is_active = 1 LIMIT 1',
            ['type' => $type, 'slug' => $slug]
        );
    }

    /**
     * @param array<string, mixed>|null $category
     * @return array<string, array{title: string, type: string, options: array<int, array<string, mixed>>}>
     */
    public function filterChoices(bool $gift = false, ?array $category = null): array
    {
        if ($gift) {
            $groups = [
                'gift_recipient' => ['title' => 'Người nhận', 'type' => 'gift_recipient'],
                'gift_occasion' => ['title' => 'Dịp tặng', 'type' => 'gift_occasion'],
                'gift_box' => ['title' => 'Loại hộp', 'type' => 'gift_box'],
            ];
            foreach ($groups as &$group) {
                $group['options'] = $this->fetchAll(
                    "SELECT t.name, t.slug
                     FROM taxonomies t
                     WHERE t.type = :type AND t.is_active = 1
                       AND EXISTS (
                           SELECT 1 FROM product_gift_taxonomies pgt
                           JOIN products p ON p.id = pgt.product_id
                           WHERE pgt.taxonomy_id = t.id AND p.is_active = 1
                       )
                     ORDER BY t.display_order ASC, t.name ASC",
                    ['type' => $group['type']]
                );
            }
            unset($group);
            return $groups;
        }

        $categoryType = (string) ($category['type'] ?? '');
        $groups = [];

        if ($categoryType !== 'wine_type') {
            $groups['wine_type'] = [
                'title' => 'Loại vang',
                'type' => 'wine_type',
                'options' => $this->fetchAll(
                    "SELECT t.name, t.slug
                     FROM taxonomies t
                     WHERE t.type = 'wine_type' AND t.is_active = 1 AND t.slug != 'bo-qua-tang'
                       AND EXISTS (SELECT 1 FROM products p WHERE p.wine_type_id = t.id AND p.is_active = 1)
                     ORDER BY t.display_order ASC, t.id ASC"
                ),
            ];
        }

        if ($categoryType !== 'country') {
            $groups['country'] = [
                'title' => 'Quốc gia',
                'type' => 'country',
                'options' => $this->fetchAll(
                    "SELECT t.name, t.slug
                     FROM taxonomies t
                     WHERE t.type = 'country' AND t.is_active = 1
                       AND EXISTS (SELECT 1 FROM products p WHERE p.country_id = t.id AND p.is_active = 1)
                     ORDER BY t.display_order ASC, t.name ASC"
                ),
            ];
        }

        if ($categoryType !== 'grape') {
            $groups['grape'] = [
                'title' => 'Giống nho',
                'type' => 'grape',
                'options' => $this->fetchAll(
                    "SELECT t.name, t.slug
                     FROM taxonomies t
                     WHERE t.type = 'grape' AND t.is_active = 1
                       AND EXISTS (
                           SELECT 1 FROM product_vintage_grapes pvg
                           JOIN product_vintages pv ON pv.id = pvg.vintage_id
                           JOIN products p ON p.id = pv.product_id
                           WHERE pvg.grape_id = t.id AND pv.is_active = 1 AND p.is_active = 1
                       )
                     ORDER BY t.display_order ASC, t.name ASC"
                ),
            ];
        }

        $groups['vintage'] = [
            'title' => 'Niên vụ',
            'type' => 'vintage',
            'options' => $this->fetchAll(
                "SELECT DISTINCT pv.vintage_year AS name, pv.vintage_year AS slug
                 FROM product_vintages pv
                 JOIN products p ON p.id = pv.product_id
                 WHERE pv.is_active = 1 AND p.is_active = 1
                   AND pv.vintage_year IS NOT NULL
                   AND pv.vintage_year != ''
                   AND pv.vintage_year != 'NV'
                   AND LENGTH(pv.vintage_year) = 4
                   AND pv.vintage_year >= '1900'
                   AND pv.vintage_year <= '2100'
                 ORDER BY pv.vintage_year ASC"
            ),
        ];

        if ($categoryType !== 'producer') {
            $groups['producer'] = [
                'title' => 'Nhà sản xuất',
                'type' => 'producer',
                'options' => $this->fetchAll(
                    "SELECT t.name, t.slug
                     FROM taxonomies t
                     WHERE t.type = 'producer' AND t.is_active = 1
                       AND EXISTS (SELECT 1 FROM products p WHERE p.producer_id = t.id AND p.is_active = 1)
                     ORDER BY t.display_order ASC, t.name ASC"
                ),
            ];
        }

        $groups['classification'] = [
            'title' => 'Đẳng cấp',
            'type' => 'classification',
            'options' => $this->fetchAll(
                "SELECT t.name, t.slug
                 FROM taxonomies t
                 WHERE t.type = 'classification' AND t.is_active = 1
                   AND EXISTS (SELECT 1 FROM products p WHERE p.classification_id = t.id AND p.is_active = 1)
                 ORDER BY t.display_order ASC, t.name ASC"
            ),
        ];

        return $groups;
    }

    /**
     * @return array<int, string>
     */
    public function relatedSlugs(): array
    {
        $rows = $this->fetchAll("
            SELECT slug
            FROM products
            WHERE is_active = 1
            ORDER BY is_featured DESC, display_order ASC
            LIMIT 4
        ");
        return array_column($rows, 'slug');
    }

    public function priceNote(): string
    {
        return $this->fetchSetting('price_note');
    }

    /**
     * @return array<string, mixed>
     */
    public function detail(): array
    {
        return [
            'show_price' => false,
            'price_note' => $this->priceNote(),
        ];
    }
}
