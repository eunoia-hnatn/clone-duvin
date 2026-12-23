<?php
/**
 * Trang từ chối truy cập (/under-18) — hiển thị khi user chọn chưa đủ 18 tuổi.
 *
 * @var int $remainingSeconds Số giây còn lại trước khi tự động đưa về trang chủ
 * @var int $denyMinutes      Số phút chặn mặc định
 */
$defaultMinutes = class_exists('SiteRepository') ? SiteRepository::ageGateLockoutMinutes() : 15;
$lockoutMinutes = max(1, (int) ($denyMinutes ?? $defaultMinutes));
$remaining = max(1, (int) ($remainingSeconds ?? ($lockoutMinutes * 60)));
?>
<!DOCTYPE html> 
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Truy cập bị từ chối — Duvin</title>
    <link rel="icon" href="<?= e(asset('/favicon.ico')) ?>" sizes="any" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('/assets/images/favicon-32x32.png')) ?>" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?= e(asset('/assets/images/favicon-16x16.png')) ?>" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('/assets/images/apple-touch-icon.png')) ?>" />
    <link rel="preload" as="font" type="font/woff2" href="/assets/fonts/SFUBaskervilleBook-Medium.woff2" crossorigin />
    <link rel="preload" as="font" type="font/woff2" href="/assets/fonts/SFUFutura-Regular.woff2" crossorigin />
    <link rel="stylesheet" href="<?= e(asset('/assets/css/duvin-light.css')) ?>" />
    <link rel="stylesheet" href="<?= e(asset('/assets/css/duvin-widgets.css')) ?>" />
</head>
<body class="under18-page" data-under18-remaining="<?= $remaining ?>" data-under18-minutes="<?= $lockoutMinutes ?>">

    <div class="under18-card" role="main">

        <div class="under18-logo">
            <img src="/assets/images/duvin-logo-red-transparent.png" alt="Duvin" />
        </div>

        <div class="under18-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                 width="26" height="26">
                <circle cx="12" cy="12" r="10"/>
                <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
            </svg>
        </div>

        <h1 class="under18-title">Truy cập bị từ chối</h1>
        <hr class="under18-divider" />

        <div class="under18-message">
            <strong>Bạn chưa đủ tuổi để truy cập trang này.</strong>
            Truy cập bị tạm khóa trong <span data-under18-minutes-label><?= $lockoutMinutes ?></span> phút. Website Duvin chỉ dành cho người từ đủ 18 tuổi trở lên theo quy định của pháp luật Việt Nam về kinh doanh rượu.
        </div>

        <p class="under18-countdown" aria-live="polite">
            Tự động mở lại sau: <strong data-under18-countdown><?= sprintf('%02d:%02d', intdiv($remaining, 60), $remaining % 60) ?></strong>
        </p>

        <p class="under18-legal">
            Chấp hành Nghị định số 105/2017/NĐ-CP về kinh doanh rượu.<br />
            Duvin không bán sản phẩm có cồn cho người dưới 18 tuổi.
        </p>

    </div>

    <script src="<?= e(asset('/assets/js/age-gate.js')) ?>" defer></script>
</body>
</html>

