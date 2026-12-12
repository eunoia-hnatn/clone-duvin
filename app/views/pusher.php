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
    <div class="pusher-options" id="pusherOptions" aria-hidden="true">

        <a href="tel:<?= htmlspecialchars($contact['hotline'], ENT_QUOTES) ?>"
           class="pusher-option pusher-option--phone"
           aria-label="Gọi điện"
           title="Gọi: <?= htmlspecialchars($contact['hotline'], ENT_QUOTES) ?>">
            <span class="pusher-option__icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="22" height="22">
                    <path d="M6.62 10.79a15.53 15.53 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.55.57 1 1 0 011 1V21a1 1 0 01-1 1A17 17 0 013 5a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.55 1 1 0 01-.21 1.11z"/>
                </svg>
            </span>
            <span class="pusher-option__label">Gọi điện</span>
        </a>

        <a href="<?= htmlspecialchars($contact['zalo_oa'], ENT_QUOTES) ?>"
           class="pusher-option pusher-option--zalo"
           target="_blank" rel="noopener noreferrer"
           aria-label="Zalo OA"
           title="Nhắn Zalo OA">
            <span class="pusher-option__icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" width="22" height="22" aria-hidden="true">
                    <path d="M5.5 8.79H9.29L5.5 14.51H9.29" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M21.87 1.01L5.53 1.03C0.67 5.20 -0.80 10.85 3.54 19.01C3.81 19.98 3.34 20.94 2.41 21.90C3.74 22.08 5.10 21.83 6.28 21.19C14.16 24.72 18.63 22.42 22.98 19.65L23.00 2.14C23.00 1.84 22.88 1.56 22.67 1.35C22.46 1.13 22.17 1.01 21.87 1.01Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12.92 13.03C12.92 13.85 12.23 14.51 11.39 14.51C10.54 14.51 9.85 13.85 9.85 13.03V12.08C9.85 11.27 10.54 10.61 11.39 10.61C12.23 10.61 12.92 11.27 12.92 12.08M18.07 10.61C18.47 10.61 18.86 10.77 19.15 11.06C19.43 11.34 19.59 11.73 19.59 12.14V12.98C19.59 13.38 19.43 13.77 19.15 14.06C18.86 14.35 18.47 14.51 18.07 14.51C17.66 14.51 17.27 14.35 16.98 14.06C16.70 13.77 16.54 13.38 16.54 12.98V12.14C16.54 11.73 16.70 11.34 16.98 11.06C17.27 10.77 17.66 10.61 18.07 10.61ZM12.92 14.51V10.61M14.43 8.62V13.77C14.43 14.18 14.76 14.51 15.17 14.51H15.39" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="pusher-option__label">Zalo OA</span>
        </a>

        <a href="<?= htmlspecialchars($contact['zalo_expert'], ENT_QUOTES) ?>"
           class="pusher-option pusher-option--zalo-expert"
           target="_blank" rel="noopener noreferrer"
           aria-label="Zalo Chuyên gia"
           title="Tư vấn bởi Chuyên gia">
            <span class="pusher-option__icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" width="22" height="22" aria-hidden="true">
                    <path d="M5.5 8.79H9.29L5.5 14.51H9.29" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M21.87 1.01L5.53 1.03C0.67 5.20 -0.80 10.85 3.54 19.01C3.81 19.98 3.34 20.94 2.41 21.90C3.74 22.08 5.10 21.83 6.28 21.19C14.16 24.72 18.63 22.42 22.98 19.65L23.00 2.14C23.00 1.84 22.88 1.56 22.67 1.35C22.46 1.13 22.17 1.01 21.87 1.01Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12.92 13.03C12.92 13.85 12.23 14.51 11.39 14.51C10.54 14.51 9.85 13.85 9.85 13.03V12.08C9.85 11.27 10.54 10.61 11.39 10.61C12.23 10.61 12.92 11.27 12.92 12.08M18.07 10.61C18.47 10.61 18.86 10.77 19.15 11.06C19.43 11.34 19.59 11.73 19.59 12.14V12.98C19.59 13.38 19.43 13.77 19.15 14.06C18.86 14.35 18.47 14.51 18.07 14.51C17.66 14.51 17.27 14.35 16.98 14.06C16.70 13.77 16.54 13.38 16.54 12.98V12.14C16.54 11.73 16.70 11.34 16.98 11.06C17.27 10.77 17.66 10.61 18.07 10.61ZM12.92 14.51V10.61M14.43 8.62V13.77C14.43 14.18 14.76 14.51 15.17 14.51H15.39" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="pusher-option__label">Zalo Chuyên gia</span>
        </a>

        <a href="<?= htmlspecialchars($contact['messenger'], ENT_QUOTES) ?>"
           class="pusher-option pusher-option--facebook"
           target="_blank" rel="noopener noreferrer"
           aria-label="Messenger"
           title="Nhắn Messenger">
            <span class="pusher-option__icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="22" height="22">
                    <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                </svg>
            </span>
            <span class="pusher-option__label">Messenger</span>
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

<!-- Pusher: Nút Scroll-to-top (độc lập) — đặt sau widget để CSS sibling selector hoạt động -->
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
