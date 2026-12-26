<!DOCTYPE html>
<html lang="vi" prefix="og: https://ogp.me/ns#" class="loading-site no-js">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="<?= e((string) ($bodyClass ?? 'page-template page-template-default')) ?> theme-flatsome header-shadow lightbox nav-dropdown-has-shadow catalog-mode">
<?php include __DIR__ . '/header.php'; ?>
<?= $content ?? '' ?>
<?php include __DIR__ . '/footer.php'; ?>
<?php include __DIR__ . '/partials/mobile-drawer.php'; ?>
<?php include __DIR__ . '/../pusher.php'; ?>
<?php include __DIR__ . '/../components/age-gate-modal.php'; ?>
<div id="duvin-toast-region" class="duvin-toast-region" aria-live="polite" aria-atomic="false"></div>
<?php include __DIR__ . '/partials/scripts.php'; ?>
</body>
</html>
