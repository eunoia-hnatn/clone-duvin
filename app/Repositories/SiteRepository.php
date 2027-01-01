<?php

declare(strict_types=1);

final class SiteRepository extends BaseRepository
{
    private const PERSONALIZED_SERVICE_DEFAULTS = [
        'title' => 'Dịch vụ cá nhân hóa',
        'eyebrow' => 'DuVin',
        'intro' => 'DuVin tư vấn chọn vang theo khẩu vị, món ăn, dịp sử dụng và ngân sách của bạn.',
        'hero_cta_label' => 'Liên hệ tư vấn',
        'hero_image' => '/assets/images/gift1.jpg',
        'services_heading' => 'Bạn đang tìm vang cho dịp nào?',
        'services' => [
            ['symbol' => '01', 'title' => 'Chọn vang theo khẩu vị', 'description' => 'Chia sẻ những chai bạn từng thích hoặc hương vị bạn muốn thử.'],
            ['symbol' => '02', 'title' => 'Kết hợp vang với món ăn', 'description' => 'Gửi thực đơn để DuVin gợi ý vang phù hợp với các món chính.'],
            ['symbol' => '03', 'title' => 'Chọn quà tặng', 'description' => 'Tìm vang và hộp quà dựa trên dịp tặng, người nhận và ngân sách.'],
            ['symbol' => '04', 'title' => 'Tìm một chai cụ thể', 'description' => 'Gửi tên, niên vụ hoặc ảnh nhãn chai để DuVin kiểm tra.'],
        ],
        'process_heading' => 'Các bước tư vấn',
        'steps' => [
            ['title' => 'Liên hệ DuVin', 'description' => 'Nhắn qua Zalo hoặc gọi hotline.'],
            ['title' => 'Chia sẻ nhu cầu', 'description' => 'Cho DuVin biết dịp sử dụng, khẩu vị và khoảng ngân sách của bạn.'],
            ['title' => 'Nhận gợi ý', 'description' => 'Xem các lựa chọn phù hợp và hỏi thêm về từng chai.'],
            ['title' => 'Xác nhận lựa chọn', 'description' => 'Trao đổi với DuVin về tình trạng hàng và cách nhận.'],
        ],
        'cta_heading' => 'Bạn cần DuVin tư vấn?',
        'cta_text' => 'Hãy cho DuVin biết bạn đang tìm loại vang nào hoặc chuẩn bị cho dịp gì.',
        'zalo_label' => 'Nhắn qua Zalo',
        'hotline_label' => 'Gọi hotline',
    ];

    private ?array $settingsCache = null;

    public function personalizedService(): array
    {
        $row = $this->fetch(
            "SELECT payload, is_active FROM home_sections
             WHERE section_group = 'content' AND section_key = 'personalized_service'
             ORDER BY is_active DESC, id ASC LIMIT 1"
        );
        if ($row !== null && !(bool) $row['is_active']) {
            return [];
        }

        $content = json_decode((string) ($row['payload'] ?? ''), true);
        if (!is_array($content)) {
            return self::PERSONALIZED_SERVICE_DEFAULTS;
        }

        return array_replace(self::PERSONALIZED_SERVICE_DEFAULTS, $content);
    }

    /**
     * @return array<string, mixed>
     */
    public function content(): array
    {
        $settings = $this->getSettings();
        $contact = $settings['contact'];

        // Dynamic categories from taxonomies (only categories with >= 1 active product)
        $wineTypes = $this->fetchAll("
            SELECT t.name, t.slug
            FROM taxonomies t
            WHERE t.type = 'wine_type' AND t.is_active = 1 AND t.slug != 'bo-qua-tang'
              AND EXISTS (SELECT 1 FROM products p WHERE p.wine_type_id = t.id AND p.is_active = 1)
            ORDER BY t.display_order ASC, t.id ASC
        ");

        $producers = $this->fetchAll("
            SELECT t.name, t.slug
            FROM taxonomies t
            WHERE t.type = 'producer' AND t.is_active = 1
              AND EXISTS (SELECT 1 FROM products p WHERE p.producer_id = t.id AND p.is_active = 1)
            ORDER BY t.display_order ASC, t.name ASC
            LIMIT 7
        ");

        $countries = $this->fetchAll("
            SELECT t.name, t.slug
            FROM taxonomies t
            WHERE t.type = 'country' AND t.is_active = 1
              AND EXISTS (SELECT 1 FROM products p WHERE p.country_id = t.id AND p.is_active = 1)
            ORDER BY t.display_order ASC, t.name ASC
        ");

        $grapes = $this->fetchAll("
            SELECT t.name, t.slug
            FROM taxonomies t
            WHERE t.type = 'grape' AND t.is_active = 1
              AND EXISTS (
                  SELECT 1
                  FROM product_vintage_grapes pvg
                  JOIN product_vintages pv ON pv.id = pvg.vintage_id
                  JOIN products p ON p.id = pv.product_id
                  WHERE pvg.grape_id = t.id AND pv.is_active = 1 AND p.is_active = 1
              )
            ORDER BY t.display_order ASC, t.name ASC
            LIMIT 8
        ");

        $wineChildren = array_map(static fn (array $t): array => [
            'attributes' => ['class' => 'menu-item menu-item-type-taxonomy'],
            'link_attributes' => ['class' => '', 'href' => '/san-pham/loai/' . $t['slug']],
            'label' => (string) $t['name'],
            'children' => [],
        ], $wineTypes);

        $producerLinks = array_map(static fn (array $t): array => [
            'label' => (string) $t['name'],
            'url' => '/san-pham/nha-san-xuat/' . $t['slug'],
        ], $producers);
        if ($producerLinks !== []) {
            $producerLinks[] = [
                'label' => 'Xem tất cả',
                'url' => '/san-pham',
                'is_view_all' => true,
            ];
        }

        $menusConfig = $this->fetchJsonSetting('site_menus', []);

        return [
            'contact' => $contact,
            'wine_mega' => [
                'Loại vang' => array_map(static fn (array $t): array => ['label' => $t['name'], 'url' => '/san-pham/loai/' . $t['slug']], $wineTypes),
                'Quốc gia' => array_map(static fn (array $t): array => ['label' => $t['name'], 'url' => '/san-pham/quoc-gia/' . $t['slug']], $countries),
                'Nhà sản xuất' => $producerLinks,
                'Giống nho' => array_map(static fn (array $t): array => ['label' => $t['name'], 'url' => '/san-pham/giong-nho/' . $t['slug']], $grapes),
            ],
            'menus' => [
                'header_contact' => [
                    [
                        'attributes' => ['class' => ''],
                        'link_attributes' => ['class' => 'tooltip', 'title' => $contact['working_hours']],
                        'label' => $contact['working_hours'],
                        'label_wrapper' => 'span',
                        'icon_html' => '<svg class="duvin-topbar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg>',
                        'children_attributes' => [],
                        'children' => [],
                    ],
                    [
                        'attributes' => ['class' => ''],
                        'link_attributes' => ['href' => 'tel:' . $contact['hotline'], 'class' => 'tooltip', 'title' => $contact['hotline_display']],
                        'label' => $contact['hotline_display'],
                        'label_wrapper' => 'span',
                        'icon_html' => '<svg class="duvin-topbar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16" aria-hidden="true"><path d="M6.62 10.79a15.53 15.53 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.55.57 1 1 0 011 1V21a1 1 0 01-1 1A17 17 0 013 5a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.55 1 1 0 01-.21 1.11z"/></svg>',
                        'children_attributes' => [],
                        'children' => [],
                    ],
                    [
                        'attributes' => ['class' => ''],
                        'link_attributes' => ['href' => $contact['messenger'], 'class' => 'tooltip', 'target' => '_blank', 'rel' => 'noopener', 'title' => 'Nhắn tin Messenger'],
                        'label' => 'Messenger',
                        'label_wrapper' => 'span',
                        'icon_html' => '<svg class="duvin-topbar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16" aria-hidden="true"><path d="M12 2C6.48 2 2 6.15 2 11.27c0 2.86 1.4 5.42 3.6 7.12V22l3.3-1.82c.98.28 2.02.42 3.1.42 5.52 0 10-4.15 10-9.27S17.52 2 12 2zm1 12.5-2.55-2.72L5.5 14.5l5.4-5.75 2.65 2.72 4.95-2.72z"/></svg>',
                        'children_attributes' => [],
                        'children' => [],
                    ],
                    [
                        'attributes' => ['class' => ''],
                        'link_attributes' => ['href' => $contact['zalo_oa'], 'class' => 'tooltip', 'target' => '_blank', 'rel' => 'noopener', 'title' => 'Zalo tư vấn'],
                        'label' => 'Zalo',
                        'label_wrapper' => 'span',
                        'icon_html' => '<svg class="duvin-topbar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16" aria-hidden="true"><path d="M12 2C6.48 2 2 5.92 2 10.75c0 2.75 1.46 5.21 3.74 6.82-.16 1.15-.65 2.38-1.35 3.31-.2.27.03.65.36.58 1.6-.34 3.24-1.08 4.28-1.69.94.23 1.94.36 2.97.36 5.52 0 10-3.92 10-8.75S17.52 2 12 2zm-4.15 11.45H4.9c-.28 0-.45-.3-.3-.54l2.43-3.64H4.95a.35.35 0 0 1 0-.7h2.85c.28 0 .45.3.3.54L5.67 12.75h2.18a.35.35 0 0 1 0 .7zm3.43 0a.35.35 0 0 1-.35-.35v-.22a1.75 1.75 0 0 1-1.22.47c-1.02 0-1.85-.85-1.85-1.9s.83-1.9 1.85-1.9c.48 0 .91.18 1.22.47v-.12a.35.35 0 0 1 .7 0v3.2a.35.35 0 0 1-.35.35zm-.35-1.9a1.15 1.15 0 1 0-2.3 0 1.15 1.15 0 0 0 2.3 0zm2.22 1.9a.35.35 0 0 1-.35-.35V8.15a.35.35 0 0 1 .7 0v4.95a.35.35 0 0 1-.35.35zm3.33 0c-1.02 0-1.85-.85-1.85-1.9s.83-1.9 1.85-1.9 1.85.85 1.85 1.9-.83 1.9-1.85 1.9zm0-3.1a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/></svg>',
                        'children_attributes' => [],
                        'children' => [],
                    ],
                ],
                'header_2' => $this->buildHeaderRightMenu(),
                'header_3' => array_merge([
                    [
                        'attributes' => ['id' => 'menu-item-wine', 'class' => 'menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-has-children has-dropdown'],
                        'link_attributes' => ['class' => 'nav-top-link', 'href' => '/danh-muc/wine', 'aria-expanded' => 'false', 'aria-haspopup' => 'menu'],
                        'label' => 'Wine',
                        'icon_attributes' => ['class' => 'icon-angle-down'],
                        'icon_before' => false,
                        'children_attributes' => ['class' => 'sub-menu nav-dropdown nav-dropdown-default'],
                        'children' => $wineChildren,
                    ],
                ], is_array($menusConfig['header_3_static'] ?? null) ? $menusConfig['header_3_static'] : []),
                'footer_0' => $this->buildMobileIntroMenu(is_array($menusConfig['footer_0'] ?? null) ? $menusConfig['footer_0'] : []),
                'footer_1' => is_array($menusConfig['footer_1'] ?? null) ? $menusConfig['footer_1'] : [],
            ],
        ];
    }

    /**
     * Tách điều hướng góc phải Header nhất quán giữa SQLite local và MySQL production:
     * Về chúng tôi (dropdown nội bộ) · Amis DuVin (subdomain riêng, tab mới) · Kiến thức rượu vang.
     *
     * @return list<array<string, mixed>>
     */
    private function buildHeaderRightMenu(): array
    {
        return [
            [
                'attributes' => [
                    'id' => 'menu-item-about',
                    'class' => 'menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children has-dropdown duvin-about-dropdown',
                ],
                'link_attributes' => [
                    'class' => 'nav-top-link',
                    'href' => '/ve-duvin',
                    'aria-haspopup' => 'true',
                    'aria-expanded' => 'false',
                ],
                'label' => 'Về chúng tôi',
                'icon_attributes' => ['class' => 'icon-angle-down', 'aria-hidden' => 'true'],
                'icon_before' => false,
                'children_attributes' => [
                    'class' => 'sub-menu nav-dropdown nav-dropdown-default duvin-about-menu',
                    'role' => 'menu',
                    'aria-label' => 'Menu Về chúng tôi',
                ],
                'children' => [
                    [
                        'attributes' => ['class' => 'menu-item', 'role' => 'none'],
                        'link_attributes' => ['class' => 'duvin-about-menu__link', 'href' => '/ve-duvin', 'role' => 'menuitem'],
                        'label' => 'Về DuVin',
                        'children' => [],
                    ],
                    [
                        'attributes' => ['class' => 'menu-item', 'role' => 'none'],
                        'link_attributes' => ['class' => 'duvin-about-menu__link', 'href' => '/ve-nha-sang-lap', 'role' => 'menuitem'],
                        'label' => 'Về nhà sáng lập',
                        'children' => [],
                    ],
                ],
            ],
            [
                'attributes' => [
                    'id' => 'menu-item-amis',
                    'class' => 'menu-item menu-item-type-custom menu-item-amis',
                ],
                'link_attributes' => [
                    'class' => 'nav-top-link',
                    'href' => 'https://amis.duvin.vn/',
                    'target' => '_blank',
                    'rel' => 'noopener noreferrer',
                ],
                'label' => 'Amis DuVin',
                'children' => [],
            ],
            [
                'attributes' => [
                    'id' => 'menu-item-knowledge',
                    'class' => 'menu-item menu-item-type-post_type menu-item-object-page',
                ],
                'link_attributes' => [
                    'class' => 'nav-top-link',
                    'href' => '/kien-thuc-ruou-vang',
                ],
                'label' => 'Kiến thức rượu vang',
                'children' => [],
            ],
        ];
    }

    /**
     * Đồng bộ cấu trúc Tab "Giới thiệu" trên Mobile Drawer với Desktop Header
     * và giữ lại các liên kết bổ sung từ DB nếu chưa trùng (VD: Dịch vụ cá nhân hoá).
     *
     * @param array<int, mixed> $rawFooter0
     * @return list<array<string, mixed>>
     */
    private function buildMobileIntroMenu(array $rawFooter0): array
    {
        $items = [
            [
                'attributes' => ['class' => ''],
                'link_attributes' => ['href' => '/ve-duvin'],
                'label' => 'Về chúng tôi',
                'children' => [
                    [
                        'attributes' => ['class' => ''],
                        'link_attributes' => ['href' => '/ve-duvin'],
                        'label' => 'Về DuVin',
                        'children' => [],
                    ],
                    [
                        'attributes' => ['class' => ''],
                        'link_attributes' => ['href' => '/ve-nha-sang-lap'],
                        'label' => 'Về nhà sáng lập',
                        'children' => [],
                    ],
                ],
            ],
            [
                'attributes' => ['class' => ''],
                'link_attributes' => [
                    'href' => 'https://amis.duvin.vn/',
                    'target' => '_blank',
                    'rel' => 'noopener noreferrer',
                ],
                'label' => 'Amis DuVin',
                'children' => [],
            ],
            [
                'attributes' => ['class' => ''],
                'link_attributes' => ['href' => '/kien-thuc-ruou-vang'],
                'label' => 'Kiến thức rượu vang',
                'children' => [],
            ],
        ];

        $skipHrefs = [
            '/ve-duvin',
            '/ve-nha-sang-lap',
            '/kien-thuc-ruou-vang',
            '/kien-thuc-whisky',
            'https://amis.duvin.vn',
        ];

        foreach ($rawFooter0 as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $href = rtrim(strtolower(trim((string) ($entry['link_attributes']['href'] ?? ''))), '/');
            if ($href === '' || in_array($href, $skipHrefs, true)) {
                continue;
            }
            $items[] = $entry;
        }

        return $items;
    }

    public const DEFAULT_AGE_GATE_LOCKOUT_MINUTES = 15;

    /**
     * Nguồn cấu hình duy nhất cho thời gian tạm khóa Age Gate (phút).
     * Ưu tiên biến môi trường AGE_GATE_LOCKOUT_MINUTES, mặc định 15 phút (900 giây).
     */
    public static function ageGateLockoutMinutes(): int
    {
        $raw = class_exists('Config', false) ? Config::get('AGE_GATE_LOCKOUT_MINUTES') : null;
        if ($raw !== null && $raw !== '' && is_numeric($raw)) {
            return max(1, (int) $raw);
        }
        return self::DEFAULT_AGE_GATE_LOCKOUT_MINUTES;
    }

    /**
     * @return array{
     *   age_gate: array{enabled: bool, cookie_minutes: int, deny_minutes: int, title: string, message: string, confirm_label: string, deny_label: string},
     *   contact: array{hotline: string, hotline_display: string, zalo_oa: string, zalo_expert: string, messenger: string, fanpage: string, email: string, address: string, working_hours: string},
     *   catalog: array{price_note: string}
     * }
     */
    public function getSettings(): array
    {
        if ($this->settingsCache !== null) {
            return $this->settingsCache;
        }

        $kv = [];
        try {
            $rows = $this->fetchAll('SELECT `key`, `value` FROM `settings`');
            foreach ($rows as $row) {
                if (isset($row['key'])) {
                    $kv[(string) $row['key']] = (string) ($row['value'] ?? '');
                }
            }
        } catch (Throwable) {
            $kv = [];
        }

        $this->settingsCache = [
            'age_gate' => [
                'enabled'        => ($kv['age_gate_enabled'] ?? '1') === '1',
                'cookie_minutes' => max(1, (int) ($kv['age_gate_cookie_min'] ?? 10080)),
                'deny_minutes'   => self::ageGateLockoutMinutes(),
                'title'          => (string) ($kv['age_gate_title'] ?? 'Xác minh độ tuổi'),
                'message'        => (string) ($kv['age_gate_message'] ?? 'Duvin cung cấp thông tin về sản phẩm rượu vang dành cho người trên 18 tuổi. Vui lòng xác nhận bạn đủ 18 tuổi để tiếp tục.'),
                'confirm_label'  => 'Tôi đủ 18 tuổi',
                'deny_label'     => 'Tôi chưa đủ 18 tuổi',
            ],
            'contact' => [
                'hotline'         => (string) ($kv['hotline_tel'] ?? '+84589598386'),
                'hotline_display' => (string) ($kv['hotline'] ?? '058 959 8386'),
                'zalo_oa'         => (string) ($kv['zalo_oa_url'] ?? 'https://zalo.me/0589598386'),
                'zalo_expert'     => (string) ($kv['zalo_expert_url'] ?? 'https://zalo.me/0589598386'),
                'messenger'       => (string) ($kv['messenger_url'] ?? 'https://www.facebook.com/messages/t/DuVinVN'),
                'fanpage'         => (string) ($kv['fanpage_url'] ?? 'https://www.facebook.com/DuVinVN'),
                'email'           => (string) ($kv['email'] ?? 'contact@duvin.vn'),
                'address'         => (string) ($kv['address'] ?? '58B Võ Văn Dũng, Phường Đống Đa, Thành phố Hà Nội'),
                'working_hours'   => (string) ($kv['working_hours'] ?? 'Thứ 2 - Chủ Nhật: 9h00 - 22h00'),
            ],
            'catalog' => [
                'show_price' => false,
                'price_note' => (string) ($kv['price_note'] ?? 'Liên hệ Duvin để nhận tư vấn và báo giá chi tiết.'),
            ],
        ];

        return $this->settingsCache;
    }
}
