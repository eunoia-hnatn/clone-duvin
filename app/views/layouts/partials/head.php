<head>
	<meta charset="UTF-8" />
	<link rel="profile" href="http://gmpg.org/xfn/11" />
	<script>(function(html){html.className = html.className.replace(/\bno-js\b/,'js')})(document.documentElement);</script>
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php $canonicalUrl = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
	<title><?= htmlspecialchars($pageTitle ?? 'Duvin', ENT_QUOTES, 'UTF-8') ?></title>
	<meta name="description" content="<?= htmlspecialchars($metaDescription ?? "Duvin - Bộ sưu tập rượu vang cao cấp từ khắp thế giới.", ENT_QUOTES) ?>"/>
	<meta name="robots" content="follow, index"/>
	<link rel="canonical" href="<?= e($canonicalUrl) ?>" /> 
	<meta property="og:locale" content="vi_VN" />
	<meta property="og:type" content="website" />
	<meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? "Duvin - Fine Wine Collection", ENT_QUOTES) ?>" />
	<meta property="og:description" content="<?= htmlspecialchars($metaDescription ?? "Duvin - Bộ sưu tập rượu vang cao cấp từ khắp thế giới.", ENT_QUOTES) ?>" />
	<meta property="og:url" content="<?= e($canonicalUrl) ?>" />
	<meta property="og:site_name" content="Duvin" />
	<meta property="og:image" content="/assets/images/duvin-logo-red-transparent.png" />
	<meta property="og:image:secure_url" content="/assets/images/duvin-logo-red-transparent.png" />
	<meta property="og:image:alt" content="Trang chủ" />
	<meta property="og:image:type" content="image/png" />
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="<?= htmlspecialchars($pageTitle ?? "Duvin - Fine Wine Collection", ENT_QUOTES) ?>" />
	<meta name="twitter:description" content="<?= htmlspecialchars($metaDescription ?? "Duvin - Bộ sưu tập rượu vang cao cấp từ khắp thế giới.", ENT_QUOTES) ?>" />
	<meta name="twitter:image" content="/assets/images/duvin-logo-red-transparent.png" />
	<meta name="google-site-verification" content="3LookEWzoGNdmAyJfGf5uUmwLLe9gjD2dlEETCcZdkY" />

	<?php if (!empty($preloadImage)): ?>
	<link rel="preload" as="image" href="<?= htmlspecialchars((string) $preloadImage, ENT_QUOTES, 'UTF-8') ?>" />
	<?php endif; ?>
	<link rel="preload" as="font" type="font/woff2" href="/assets/fonts/SFUBaskervilleBook-Medium.woff2" crossorigin />
	<link rel="preload" as="font" type="font/woff2" href="/assets/fonts/SFUFutura-Regular.woff2" crossorigin />

	<!-- Layer 1: Vendor CSS -->
	<link rel='stylesheet' id='flatsome-main-css' href="<?= e(asset('/assets/css/flatsome.css')) ?>" type='text/css' media='all' />
	<link rel='stylesheet' id='flatsome-shop-css' href="<?= e(asset('/assets/css/flatsome-shop.css')) ?>" type='text/css' media='all' />
	<link rel='stylesheet' id='flatsome-style-css' href="<?= e(asset('/assets/css/style.css')) ?>" type='text/css' media='all' />
	<link rel='stylesheet' id='fs-tuned-animation-style-css' href="<?= e(asset('/assets/css/fs-tuned-animation.css')) ?>" type='text/css' media='all' />
	<script type="text/javascript" src="<?= e(asset('/assets/js/jquery.min.js')) ?>" id="jquery-core-js" defer></script>

	<link rel="icon" href="<?= e(asset('/favicon.ico')) ?>" sizes="any" />
	<link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('/assets/images/favicon-32x32.png')) ?>" />
	<link rel="icon" type="image/png" sizes="16x16" href="<?= e(asset('/assets/images/favicon-16x16.png')) ?>" />
	<link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('/assets/images/apple-touch-icon.png')) ?>" />

	<!-- Layer 2: Legacy grid overrides -> Layer 3: Design System & Components -->
	<link rel="stylesheet" href="<?= e(asset('/assets/css/legacy-flatsome.css')) ?>" />
	<link rel="stylesheet" href="<?= e(asset('/assets/css/duvin-light.css')) ?>" />
	<link rel="stylesheet" href="<?= e(asset('/assets/css/duvin-widgets.css')) ?>" />
	<?php foreach ($pageStyles ?? [] as $styleHref): ?>
	<link rel="stylesheet" href="<?= e(asset((string) $styleHref)) ?>" />
	<?php endforeach; ?>
</head>

