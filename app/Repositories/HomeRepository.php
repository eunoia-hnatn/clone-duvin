<?php

declare(strict_types=1);

final class HomeRepository extends BaseRepository
{
    /**
     * Map legacy category slugs stored in home_sections JSON to valid taxonomy routes
     * without mutating database rows directly.
     *
     * @var array<string, string>
     */
    private const LEGACY_CATEGORY_URL_MAP = [
        '/danh-muc/vang-phap' => '/danh-muc/phap',
        '/danh-muc/vang-y' => '/danh-muc/y',
        '/danh-muc/vang-tan-the-gioi' => '/danh-muc/wine?country[]=chile&country[]=my&country[]=uc',
        '/danh-muc/set-thu-ruou' => '/danh-muc/bo-qua-tang',
    ];

    /**
     * @return array<string, mixed>
     */
    public function content(): array
    {
        return $this->normalizeLegacyUrls($this->loadGroup('content'));
    }

    /**
     * @return array<string, mixed>
     */
    public function presentation(): array
    {
        return $this->loadGroup('presentation');
    }

    private function normalizeLegacyUrls(mixed $node): mixed
    {
        if (is_array($node)) {
            $normalized = [];
            foreach ($node as $key => $value) {
                $normalized[$key] = $this->normalizeLegacyUrls($value);
            }
            return $normalized;
        }
        if (!is_string($node) || !str_starts_with($node, '/danh-muc/')) {
            return $node;
        }
        $parts = parse_url($node);
        $path = rtrim((string) ($parts['path'] ?? $node), '/');
        if (!isset(self::LEGACY_CATEGORY_URL_MAP[$path])) {
            return $node;
        }
        $target = self::LEGACY_CATEGORY_URL_MAP[$path];
        if (!empty($parts['query'])) {
            $target .= (str_contains($target, '?') ? '&' : '?') . $parts['query'];
        }
        return $target;
    }

    /**
     * @return array<string, mixed>
     */
    private function loadGroup(string $group): array
    {
        $rows = $this->fetchAll(
            'SELECT section_key, payload
             FROM home_sections
             WHERE section_group = :grp AND is_active = 1
             ORDER BY display_order ASC, id ASC',
            ['grp' => $group]
        );

        $result = [];
        foreach ($rows as $row) {
            $decoded = json_decode((string) ($row['payload'] ?? ''), true);
            $result[(string) $row['section_key']] = is_array($decoded) ? $decoded : [];
        }

        return $result;
    }
}
