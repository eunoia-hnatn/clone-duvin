<?php
$footerContact = $settings['contact'];
$footerFanpage = $footerContact['fanpage'];
$footerZalo    = $footerContact['zalo_oa'];
$footerEmail   = $footerContact['email'];
$footerAddress = $footerContact['address'];
$footerPhone   = $footerContact['hotline_display'];
$footerTel     = $footerContact['hotline'];
?>
<footer id="footer" class="footer-wrapper">

	<section class="section" id="section_645310097">
		<div class="section-bg fill" >

		</div>

		<div class="section-content relative">

<div class="row"  id="row-604363842">

	<div id="col-54894707" class="col small-12 large-12"  data-animate="fadeInUp">
				<div class="col-inner"  >

<div class="row align-center"  id="row-967223584">

	<div id="col-672595123" class="col medium-9 small-12 large-9"  >
				<div class="col-inner text-center"  >

	<div class="img has-hover x md-x lg-x y md-y lg-y" id="image_109026919">
								<div class="img-inner dark" >
			<img src="/assets/images/duvin-logo-white-transparent.png" class="attachment-original size-original footer-logo-img"
			alt="DuVin Logo" decoding="async" loading="lazy" />
					</div>

	</div>

	<div id="gap-278321616" class="gap-element clearfix">

	</div>

	<div id="stack-2092229133" class="stack home-stack-social stack-row justify-center items-stretch">

	<div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1395129220">
		<a class="" href="<?= htmlspecialchars($footerFanpage, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" >						<div class="img-inner dark" >
			<img src="/assets/images/fb-icon.svg" class="attachment-large size-large" alt="Facebook DuVin" decoding="async" loading="lazy" />
					</div>
						</a>
	</div>

	<div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1831423319">
		<a class="" href="<?= htmlspecialchars($footerZalo, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener nofollow">						<div class="img-inner dark" >
			<img decoding="async" src="/assets/images/zalo1-icon.png" class="attachment-large size-large" alt="Zalo DuVin" title="Zalo DuVin">
					</div>
						</a>
	</div>

	</div>

	<div id="gap-185281368" class="gap-element clearfix">

	</div>

<div class="row footer-contact"  id="row-1772542579">

	<div id="col-1501166594" class="col medium-3 small-12 large-3"  >
				<div class="col-inner"  >

	<div id="text-838481137" class="text">

<p><a href="mailto:<?= htmlspecialchars($footerEmail, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($footerEmail, ENT_QUOTES, 'UTF-8') ?></a></p>

	</div>

		</div>

	</div>

	<div id="col-2117228260" class="col medium-6 small-12 large-6"  >
				<div class="col-inner"  >

	<div id="text-2465876687" class="text">

<p><?= htmlspecialchars($footerAddress, ENT_QUOTES, 'UTF-8') ?></p>

	</div>

		</div>

	</div>

	<div id="col-1888979318" class="col medium-3 small-12 large-3"  >
				<div class="col-inner"  >

	<div id="text-3657797876" class="text">

<p><a href="tel:<?= htmlspecialchars($footerTel, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($footerPhone, ENT_QUOTES, 'UTF-8') ?></a></p>

	</div>

		</div>

	</div>

</div>

		</div>

	</div>

	<div id="col-1302614419" class="col medium-8 small-12 large-8"  >
				<div class="col-inner"  >

	<div id="text-1497284481" class="text dtsubtitle2">

<p>Chấp hành Nghị định số 105/2017/NĐ-CP của Chính phủ về kinh doanh rượu và các quy định về quản lý thương mại điện tử, Duvin không kinh doanh qua mạng internet các loại rượu, bia, đồ uống có cồn và không bán sản phẩm chứa cồn cho người dưới 18 tuổi. Website chỉ mang tính tham khảo và cung cấp thông tin về sản phẩm.</p>

	</div>

		</div>
					</div>

</div>

		</div>

	</div>

</div>
<div class="row align-center text-center" id="row-256155669">

	<div id="col-790373404" class="col small-12 large-12"  data-animate="flipInX">
				<div class="col-inner"  >

	<div class="is-border footer-divider-border">
	</div>

	<div id="text-2404955144" class="text p-zero-margin dtsubtitle2">

<p>2026 © DUVIN. Mọi quyền đã được bảo lưu.</p>

	</div>

		</div>

	</div>

</div>

		</div>

	</section>

  </div>
</div>

</footer>

</div>

<?php
$menuPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$menuQuery = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY) ?: '';
$menuCurrent = static function (string $href) use ($menuPath, $menuQuery): string {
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
					<?php foreach (($site['menus']['footer_0'] ?? []) as $item): $href = (string) ($item['link_attributes']['href'] ?? '#'); ?>
					<li><a href="<?= e($href) ?>"<?= $menuCurrent($href) ?>><?= e($item['label'] ?? '') ?></a></li>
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
				<input type="search" id="duvin-search-field-menu" class="search-field" name="s" placeholder="Tìm kiếm sản phẩm" autocomplete="off" aria-controls="search-results-menu" aria-expanded="false" data-consult-url="<?= e($footerContact['zalo_oa']) ?>">
				<input type="hidden" name="post_type" value="product"><button type="submit" aria-label="Tìm kiếm"><i class="icon-search" aria-hidden="true"></i></button>
				<div id="search-results-menu" class="live-search-results" role="region" aria-label="Gợi ý tìm kiếm" hidden></div>
			</form>
			<div class="mobile-menu-contact"><a href="tel:<?= e($footerContact['hotline']) ?>"><?= e($footerContact['hotline_display']) ?></a><a href="<?= e($footerContact['zalo_oa']) ?>" target="_blank" rel="noopener noreferrer">Zalo</a><a href="<?= e($footerContact['messenger']) ?>" target="_blank" rel="noopener noreferrer">Messenger</a></div>
		</div>
	</div>
</div>

<!-- Flatsome theme essential scripts -->
<script type="text/javascript" src="<?= e(asset('/assets/js/hoverIntent.min.js')) ?>" id="hoverIntent-js" defer></script>
<script type="text/javascript" id="flatsome-js-js-extra">
/* <![CDATA[ */
var flatsomeVars = {"theme":{"version":"3.19.6"},"rtl":"","sticky_height":"80","stickyHeaderHeight":"0","scrollPaddingTop":"0","assets_url":"\/assets\/","lightbox":{"close_markup":"<button title=\"%title%\" type=\"button\" class=\"mfp-close\"><svg xmlns=\"http:\/\/www.w3.org\/2000\/svg\" width=\"28\" height=\"28\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" class=\"feather feather-x\"><line x1=\"18\" y1=\"6\" x2=\"6\" y2=\"18\"><\/line><line x1=\"6\" y1=\"6\" x2=\"18\" y2=\"18\"><\/line><\/svg><\/button>","close_btn_inside":false},"user":{"can_edit_pages":false},"i18n":{"mainMenu":"Menu ch\u00ednh","toggleButton":"Chuy\u1ec3n \u0111\u1ed5i"},"options":{"cookie_notice_version":"1","swatches_layout":false,"swatches_disable_deselect":false,"swatches_box_select_event":false,"swatches_box_behavior_selected":false,"swatches_box_update_urls":"1","swatches_box_reset":false,"swatches_box_reset_limited":false,"swatches_box_reset_extent":false,"swatches_box_reset_time":300,"search_result_latency":"500"},"is_mini_cart_reveal":"1"};
/* ]]> */
</script>
<script type="text/javascript" src="<?= e(asset('/assets/js/flatsome.js')) ?>" id="flatsome-js-js" defer></script>
<script type="text/javascript" src="<?= e(asset('/assets/js/flatsome-instant-page.js')) ?>" id="flatsome-instant-page-js" defer></script>

<script type="text/javascript" src="<?= e(asset('/assets/js/index.js')) ?>" id="contact-form-7-js" defer></script>
<script type="text/javascript" src="<?= e(asset('/assets/js/frontend-script.js')) ?>" id="frontend-script-js" defer></script>

<!-- Duvin script -->
<script src="<?= e(asset('/assets/js/home.js')) ?>" defer></script>

<!-- Pusher Widget -->
<?php include __DIR__ . '/../pusher.php'; ?>
<script src="<?= e(asset('/assets/js/pusher.js')) ?>" defer></script>

<!-- Age Gate 18+ Modal -->
<?php include __DIR__ . '/../components/age-gate-modal.php'; ?>
<script src="<?= e(asset('/assets/js/age-gate.js')) ?>" defer></script>
<script src="<?= e(asset('/assets/js/search-autocomplete.js')) ?>" defer></script>
<?php foreach ($pageScripts ?? [] as $scriptHref): ?><script src="<?= e(asset((string) $scriptHref)) ?>" defer></script><?php endforeach; ?>

</body>
</html>
