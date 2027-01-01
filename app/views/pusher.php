<?php
/**
 * Pusher — Floating Contact Hub & Scroll-to-top
 *
 * Nút liên hệ cố định góc màn hình: Hotline, Zalo OA, Zalo Chuyên gia, Messenger.
 * Dữ liệu liên hệ lấy động từ $settings (SiteRepository::getSettings()).
 *
 * Biến:
 * @var array $settings Cấu hình từ SiteRepository::getSettings()['contact']
 */
$contact = $settings['contact'] ?? [
    'hotline'      => '+84589598386',
    'zalo_oa'      => 'https://zalo.me/0589598386',
    'zalo_expert'  => 'https://zalo.me/0589598386',
    'messenger'    => 'https://www.facebook.com/DuVinVN/',
];
?>
<!-- Pusher Stack: Nút lên đầu trang + Liên hệ nhanh xếp động bằng Flexbox -->
<div id="pusherStack" class="pusher-stack">

    <button type="button"
            id="scrollToTop"
            class="pusher-scroll-top"
            aria-label="Lên đầu trang"
            title="Lên đầu trang">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
             width="26" height="26">
            <polyline points="18 15 12 9 6 15"/>
        </svg>
    </button>

    <!-- Pusher: Nút liên hệ nhanh -->
    <div id="pusher-widget" class="pusher-widget" aria-label="Liên hệ nhanh">

        <!-- Các nút liên hệ (mở/đóng mượt theo chiều cao thực tế) -->
        <div class="pusher-options-wrap">
            <div class="pusher-options" id="pusherOptions" aria-hidden="true" inert>

        <a href="tel:<?= htmlspecialchars($contact['hotline'], ENT_QUOTES) ?>"
           class="pusher-option pusher-option--phone"
           aria-label="Gọi điện"
           title="Gọi: <?= htmlspecialchars($contact['hotline'], ENT_QUOTES) ?>">
            <span class="pusher-option__icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="22" height="22">
                    <path d="M6.62 10.79a15.53 15.53 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.55.57 1 1 0 011 1V21a1 1 0 01-1 1A17 17 0 013 5a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.55 1 1 0 01-.21 1.11z"/>
                </svg>
            </span>
        </a>

        <a href="<?= htmlspecialchars($contact['zalo_oa'], ENT_QUOTES) ?>"
           class="pusher-option pusher-option--zalo"
           target="_blank" rel="noopener noreferrer"
           aria-label="Zalo OA"
           title="Nhắn Zalo OA">
            <span class="pusher-option__icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="22" height="22" aria-hidden="true">
                    <path d="M12 2C6.48 2 2 5.92 2 10.75c0 2.75 1.46 5.21 3.74 6.82-.16 1.15-.65 2.38-1.35 3.31-.2.27.03.65.36.58 1.6-.34 3.24-1.08 4.28-1.69.94.23 1.94.36 2.97.36 5.52 0 10-3.92 10-8.75S17.52 2 12 2zm-4.15 11.45H4.9c-.28 0-.45-.3-.3-.54l2.43-3.64H4.95a.35.35 0 0 1 0-.7h2.85c.28 0 .45.3.3.54L5.67 12.75h2.18a.35.35 0 0 1 0 .7zm3.43 0a.35.35 0 0 1-.35-.35v-.22a1.75 1.75 0 0 1-1.22.47c-1.02 0-1.85-.85-1.85-1.9s.83-1.9 1.85-1.9c.48 0 .91.18 1.22.47v-.12a.35.35 0 0 1 .7 0v3.2a.35.35 0 0 1-.35.35zm-.35-1.9a1.15 1.15 0 1 0-2.3 0 1.15 1.15 0 0 0 2.3 0zm2.22 1.9a.35.35 0 0 1-.35-.35V8.15a.35.35 0 0 1 .7 0v4.95a.35.35 0 0 1-.35.35zm3.33 0c-1.02 0-1.85-.85-1.85-1.9s.83-1.9 1.85-1.9 1.85.85 1.85 1.9-.83 1.9-1.85 1.9zm0-3.1a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/>
                </svg>
            </span>
        </a>

        <?php if (!empty($contact['zalo_expert']) && rtrim($contact['zalo_expert'], '/') !== rtrim($contact['zalo_oa'] ?? '', '/')): ?>
        <a href="<?= htmlspecialchars($contact['zalo_expert'], ENT_QUOTES) ?>"
           class="pusher-option pusher-option--zalo-expert"
           target="_blank" rel="noopener noreferrer"
           aria-label="Zalo Chuyên gia"
           title="Tư vấn bởi Chuyên gia">
            <span class="pusher-option__icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="22" height="22" aria-hidden="true">
                    <path d="M12 2C6.48 2 2 5.92 2 10.75c0 2.75 1.46 5.21 3.74 6.82-.16 1.15-.65 2.38-1.35 3.31-.2.27.03.65.36.58 1.6-.34 3.24-1.08 4.28-1.69.94.23 1.94.36 2.97.36 5.52 0 10-3.92 10-8.75S17.52 2 12 2zm-4.15 11.45H4.9c-.28 0-.45-.3-.3-.54l2.43-3.64H4.95a.35.35 0 0 1 0-.7h2.85c.28 0 .45.3.3.54L5.67 12.75h2.18a.35.35 0 0 1 0 .7zm3.43 0a.35.35 0 0 1-.35-.35v-.22a1.75 1.75 0 0 1-1.22.47c-1.02 0-1.85-.85-1.85-1.9s.83-1.9 1.85-1.9c.48 0 .91.18 1.22.47v-.12a.35.35 0 0 1 .7 0v3.2a.35.35 0 0 1-.35.35zm-.35-1.9a1.15 1.15 0 1 0-2.3 0 1.15 1.15 0 0 0 2.3 0zm2.22 1.9a.35.35 0 0 1-.35-.35V8.15a.35.35 0 0 1 .7 0v4.95a.35.35 0 0 1-.35.35zm3.33 0c-1.02 0-1.85-.85-1.85-1.9s.83-1.9 1.85-1.9 1.85.85 1.85 1.9-.83 1.9-1.85 1.9zm0-3.1a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/>
                </svg>
            </span>
        </a>
        <?php endif; ?>

        <a href="<?= htmlspecialchars($contact['messenger'], ENT_QUOTES) ?>"
           class="pusher-option pusher-option--facebook"
           target="_blank" rel="noopener noreferrer"
           aria-label="Messenger"
           title="Nhắn Messenger">
            <span class="pusher-option__icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="22" height="22">
                    <path d="M12 2C6.48 2 2 6.15 2 11.27c0 2.86 1.4 5.42 3.6 7.12V22l3.3-1.82c.98.28 2.02.42 3.1.42 5.52 0 10-4.15 10-9.27S17.52 2 12 2zm1 12.5-2.55-2.72L5.5 14.5l5.4-5.75 2.65 2.72 4.95-2.72z"/>
                </svg>
            </span>
        </a>

            </div>
        </div>

        <!-- Nút chính toggle -->
        <button type="button"
                id="pusherToggle"
                class="pusher-toggle"
                aria-expanded="false"
                aria-controls="pusherOptions">
            <span class="pusher-toggle__icon pusher-toggle__icon--open" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="26" height="26">
                    <path d="M20 2H4a2 2 0 00-2 2v18l4-4h14a2 2 0 002-2V4a2 2 0 00-2-2zm-2 10H6v-2h12zm0-3H6V7h12z"/>
                </svg>
            </span>
            <span class="pusher-toggle__icon pusher-toggle__icon--close" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                     width="22" height="22">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </span>
            <span>Liên hệ ngay</span>
        </button>

    </div>

</div>
