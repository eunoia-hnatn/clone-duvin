<?php
$footerContact = $settings['contact'] ?? [];
$menuPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$menuQuery = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY) ?: '';
$menuCurrent = static function (string $href) use ($menuPath, $menuQuery): string {
	$host = parse_url($href, PHP_URL_HOST);
	if ($host !== null) {
		return '';
	}
	$path = parse_url($href, PHP_URL_PATH);
	$query = parse_url($href, PHP_URL_QUERY);
	return $path !== null && rtrim($path, '/') === rtrim($menuPath, '/') && ($query === null || $query === $menuQuery) ? ' aria-current="page"' : '';
};
$mobileProducts = $site['menus']['header_3'] ?? [];
?>
<div id="main-menu" class="mobile-sidebar no-scrollbar mfp-hide" role="dialog" aria-modal="true" aria-label="Menu chính">
	<div class="sidebar-menu no-scrollbar">
		<div class="mobile-menu-header">
			<a href="/" class="mobile-menu-header__logo" aria-label="Duvin – Trang chủ"><img src="/assets/images/duvin-logo-red-transparent.png" alt="Duvin" width="110" height="46"></a>
			<button type="button" class="mobile-menu-close" aria-label="Đóng menu"><svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
		</div>
		<div class="sidebar-menu-tabs" role="tablist" aria-label="Danh mục menu">
			<button type="button" id="menu-tab-intro" class="sidebar-menu-tabs__tab active" role="tab" aria-selected="true" aria-controls="menu-panel-intro" data-tab-target="1">Giới thiệu</button>
			<button type="button" id="menu-tab-products" class="sidebar-menu-tabs__tab" role="tab" aria-selected="false" aria-controls="menu-panel-products" data-tab-target="2" tabindex="-1">Sản phẩm</button>
		</div>
		<div class="mobile-menu-content">
			<div id="menu-panel-intro" class="mobile-menu-panel" role="tabpanel" aria-labelledby="menu-tab-intro" data-tab="1">
				<ul class="mobile-menu-list">
					<?php foreach (($site['menus']['footer_0'] ?? []) as $item):
						$linkAttrs = is_array($item['link_attributes'] ?? null) ? $item['link_attributes'] : [];
						$href = (string) ($linkAttrs['href'] ?? '#');
						$children = is_array($item['children'] ?? null) ? $item['children'] : [];
					?>
					<li>
						<?php if ($children !== []):
							$groupOpen = false;
							foreach ($children as $childCheck) {
								$childCheckHref = (string) ($childCheck['link_attributes']['href'] ?? '#');
								if ($menuCurrent($childCheckHref) !== '') { $groupOpen = true; break; }
							}
						?>
						<details class="mobile-wine-menu"<?= $groupOpen ? ' open' : '' ?>><summary><?= e($item['label'] ?? '') ?><span class="mobile-menu-chevron" aria-hidden="true"></span></summary>
							<?php foreach ($children as $child): $childHref = (string) ($child['link_attributes']['href'] ?? '#'); ?><a class="mobile-menu-child" href="<?= e($childHref) ?>"<?= $menuCurrent($childHref) ?>><?= e($child['label'] ?? '') ?></a><?php endforeach; ?>
						</details>
						<?php else:
							$extraAttrs = '';
							if (!empty($linkAttrs['target'])) {
								$extraAttrs .= ' target="' . e((string) $linkAttrs['target']) . '"';
							}
							if (!empty($linkAttrs['rel'])) {
								$extraAttrs .= ' rel="' . e((string) $linkAttrs['rel']) . '"';
							}
						?>
						<a href="<?= e($href) ?>"<?= $extraAttrs ?><?= $menuCurrent($href) ?>><?= e($item['label'] ?? '') ?></a>
						<?php endif; ?>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div id="menu-panel-products" class="mobile-menu-panel" role="tabpanel" aria-labelledby="menu-tab-products" data-tab="2" hidden>
				<ul class="mobile-menu-list">
					<?php foreach ($mobileProducts as $index => $item): $href = (string) ($item['link_attributes']['href'] ?? '#'); $children = $item['children'] ?? []; ?>
					<li>
						<?php if ($index === 0): ?>
						<details class="mobile-wine-menu"><summary><?= e($item['label'] ?? '') ?><span class="mobile-menu-chevron" aria-hidden="true"></span></summary>
							<a class="mobile-menu-all" href="<?= e($href) ?>"<?= $menuCurrent($href) ?>>Xem tất cả Wine</a>
							<?php foreach (($site['wine_mega'] ?? []) as $heading => $links): if ($links === []) continue; ?>
							<div class="mobile-wine-menu__group"><strong><?= e($heading) ?></strong>
							<?php foreach ($links as $link): $linkHref = (string) $link['url']; ?><a href="<?= e($linkHref) ?>"<?= $menuCurrent($linkHref) ?>><?= e($link['label']) ?></a><?php endforeach; ?></div>
							<?php endforeach; ?>
						</details>
						<?php elseif ($children !== []): ?>
						<details class="mobile-wine-menu"><summary><?= e($item['label'] ?? '') ?><span class="mobile-menu-chevron" aria-hidden="true"></span></summary>
							<a class="mobile-menu-all" href="<?= e($href) ?>"<?= $menuCurrent($href) ?>>Xem tất cả <?= e($item['label'] ?? '') ?></a>
							<?php foreach ($children as $child): $childHref = (string) ($child['link_attributes']['href'] ?? '#'); ?><a class="mobile-menu-child" href="<?= e($childHref) ?>"<?= $menuCurrent($childHref) ?>><?= e($child['label'] ?? '') ?></a><?php endforeach; ?>
						</details>
						<?php else: ?><a href="<?= e($href) ?>"<?= $menuCurrent($href) ?>><?= e($item['label'] ?? '') ?></a><?php endif; ?>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<div class="mobile-menu-footer">
			<form role="search" method="get" class="searchform mobile-menu-search" action="/san-pham">
				<label class="screen-reader-text" for="duvin-search-field-menu">Tìm kiếm sản phẩm</label>
				<input type="search" id="duvin-search-field-menu" class="search-field" name="s" placeholder="Tìm kiếm sản phẩm" autocomplete="off" aria-controls="search-results-menu" aria-expanded="false" data-consult-url="<?= e($footerContact['zalo_oa'] ?? '') ?>">
				<input type="hidden" name="post_type" value="product"><button type="submit" aria-label="Tìm kiếm"><i class="icon-search" aria-hidden="true"></i></button>
				<div id="search-results-menu" class="live-search-results" role="region" aria-label="Gợi ý tìm kiếm" hidden></div>
			</form>
			<div class="mobile-menu-contact"><a href="tel:<?= e($footerContact['hotline'] ?? '') ?>"><?= e($footerContact['hotline_display'] ?? '') ?></a><a href="<?= e($footerContact['zalo_oa'] ?? '') ?>" target="_blank" rel="noopener noreferrer">Zalo</a><a href="<?= e($footerContact['messenger'] ?? '') ?>" target="_blank" rel="noopener noreferrer">Messenger</a></div>
		</div>
	</div>
</div>

