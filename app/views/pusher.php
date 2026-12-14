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
<!-- Pusher: Nút liên hệ nhanh (độc lập) -->
<div id="pusher-widget" class="pusher-widget" aria-label="Liên hệ nhanh">

    <!-- Các nút liên hệ (hiện khi mở) -->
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
                    <path d="M12 2C6.48 2 2 5.92 2 10.75c0 2.68 1.38 5.08 3.56 6.69-.16 1.24-.62 2.41-1.36 3.39-.14.18-.02.45.21.45 1.54 0 3.04-.46 4.28-1.28 1.05.32 2.16.5 3.31.5 5.52 0 10-3.92 10-8.75S17.52 2 12 2zm-3.2 11.5H5.6c-.28 0-.45-.31-.28-.54l2.48-3.46H5.75c-.25 0-.45-.2-.45-.45s.2-.45.45-.45h3.05c.28 0 .45.31.28.54L6.6 12.6h2.2c.25 0 .45.2.45.45s-.2.45-.45.45zm9.9-.45c0 .25-.2.45-.45.45s-.45-.2-.45-.45v-2.1c0-1.08-.87-1.95-1.95-1.95s-1.95.87-1.95 1.95v2.1c0 .25-.2.45-.45.45s-.45-.2-.45-.45v-2.1c0-1.57 1.28-2.85 2.85-2.85s2.85 1.28 2.85 2.85v2.1z"/>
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
                    <path d="M12 2C6.48 2 2 5.92 2 10.75c0 2.68 1.38 5.08 3.56 6.69-.16 1.24-.62 2.41-1.36 3.39-.14.18-.02.45.21.45 1.54 0 3.04-.46 4.28-1.28 1.05.32 2.16.5 3.31.5 5.52 0 10-3.92 10-8.75S17.52 2 12 2z"/>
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

    <!-- Nút chính toggle -->
    <button id="pusherToggle"
            class="pusher-toggle"
            aria-expanded="false"
            aria-controls="pusherOptions"
            aria-label="Mở liên hệ nhanh">
        <span class="pusher-toggle__icon pusher-toggle__icon--open">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="26" height="26">
                <path d="M20 2H4a2 2 0 00-2 2v18l4-4h14a2 2 0 002-2V4a2 2 0 00-2-2zm-2 10H6v-2h12zm0-3H6V7h12z"/>
            </svg>
        </span>
        <span class="pusher-toggle__icon pusher-toggle__icon--close">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                 width="22" height="22">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </span>
    </button>

</div>

<!-- Nút lên đầu trang đặt sau widget để CSS điều chỉnh khi menu liên hệ mở. -->
<button id="scrollToTop"
        class="pusher-scroll-top"
        aria-label="Lên đầu trang"
        title="Lên đầu trang">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
         width="26" height="26">
        <polyline points="18 15 12 9 6 15"/>
    </svg>
</button>
