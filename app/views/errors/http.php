<?php
$status = (int) ($status ?? 500);
$titles = [
    404 => 'Trang không tồn tại',
    405 => 'Phương thức không được hỗ trợ',
    500 => 'Hệ thống đang tạm gián đoạn',
];
$messages = [
    404 => 'Đường dẫn bạn truy cập không tồn tại hoặc đã được chuyển sang địa chỉ mới.',
    405 => 'Yêu cầu không được hỗ trợ trên địa chỉ này.',
    500 => 'Vui lòng thử lại sau ít phút hoặc quay về trang chủ Duvin.',
];
$heading = $titles[$status] ?? 'Đã xảy ra lỗi';
$message = $messages[$status] ?? 'Vui lòng thử lại sau ít phút hoặc quay về trang chủ Duvin.';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= $status ?> | Duvin</title>
    <link rel="icon" href="<?= function_exists('e') && function_exists('asset') ? e(asset('/favicon.ico')) : '/favicon.ico' ?>" sizes="any" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?= function_exists('e') && function_exists('asset') ? e(asset('/assets/images/favicon-32x32.png')) : '/assets/images/favicon-32x32.png' ?>" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?= function_exists('e') && function_exists('asset') ? e(asset('/assets/images/favicon-16x16.png')) : '/assets/images/favicon-16x16.png' ?>" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?= function_exists('e') && function_exists('asset') ? e(asset('/assets/images/apple-touch-icon.png')) : '/assets/images/apple-touch-icon.png' ?>" />
    <link rel="preload" as="font" type="font/woff2" href="/assets/fonts/SFUBaskervilleBook-Medium.woff2" crossorigin />
    <link rel="preload" as="font" type="font/woff2" href="/assets/fonts/SFUFutura-Heavy.woff2" crossorigin />
    <link rel="stylesheet" href="<?= function_exists('e') && function_exists('asset') ? e(asset('/assets/css/duvin-light.css')) : '/assets/css/duvin-light.css' ?>" />
</head>
<body>
    <main class="duvin-http-error">
        <a href="/" class="duvin-http-error__logo" aria-label="Duvin">
            <img src="<?= function_exists('e') && function_exists('asset') ? e(asset('/assets/images/duvin-logo-red-transparent.png')) : '/assets/images/duvin-logo-red-transparent.png' ?>" alt="DuVin Logo" width="120" />
        </a>
        <h1><?= $status ?> — <?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="duvin-http-error__message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <a href="/" class="duvin-http-error__cta">Về trang chủ Duvin</a>
    </main>
</body>
</html>
