<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= (int) $status ?> | Duvin</title>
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
        <h1><?= (int) $status ?> — <?= $status === 404 ? 'Trang không tồn tại' : 'Phương thức không được hỗ trợ' ?></h1>
        <p><a href="/">Về trang chủ Duvin</a></p>
    </main>
</body>
</html>
