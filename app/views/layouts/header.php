<header id="header" class="header header-full-width has-sticky sticky-shrink">
		<div class="header-wrapper">
			<div id="top-bar" class="header-top hide-for-sticky nav-dark">
    <div class="flex-row container">
      <div class="flex-col hide-for-medium flex-left">
          <ul class="nav nav-left medium-nav-center nav-small  nav-divided">
                        </ul>
      </div>

      <div class="flex-col hide-for-medium flex-center">
          <ul class="nav nav-center nav-small  nav-divided">
                        </ul>
      </div>

      <div class="flex-col hide-for-medium flex-right">
         <ul class="nav top-bar-nav nav-right nav-small  nav-divided">
              <li class="header-contact-wrapper">
		<ul id="header-contact" class="nav nav-divided nav-uppercase header-contact"><?php $menuItems = $site['menus']['header_contact']; include __DIR__ . '/../components/menu-items.php'; ?></ul>
</li>
          </ul>
      </div>

      <div class="flex-col show-for-medium flex-grow">
          <ul class="nav nav-center nav-small mobile-nav  nav-divided">
              <li class="header-contact-wrapper">
		<ul id="header-contact-mobile" class="nav nav-divided nav-uppercase header-contact"><?php $menuItems = $site['menus']['header_contact']; include __DIR__ . '/../components/menu-items.php'; ?></ul>
</li>
          </ul>
      </div>

    </div>
</div>
<div id="masthead" class="header-main show-logo-center">
      <div class="header-inner flex-row container logo-center medium-logo-center" role="navigation">

          <!-- Logo -->
          <div id="logo" class="flex-col logo">
			<!-- Header logo -->
<a href="/" title="Duvin" rel="home">
		<img src="/assets/images/duvin-logo-red-transparent.png" class="header_logo header-logo header-logo-img"
		alt="DuVin Logo"/><img src="/assets/images/duvin-logo-red-transparent.png" class="header-logo-dark header-logo-img" alt="DuVin Logo"/></a>
          </div>

          <!-- Mobile Left Elements -->
          <div class="flex-col show-for-medium flex-left">
            <ul class="mobile-nav nav nav-left ">
              <li class="nav-icon has-icon">
  		<a href="#" data-open="#main-menu" data-pos="left" data-bg="main-menu-overlay" data-color="" class="is-small" aria-label="Menu" aria-controls="main-menu" aria-expanded="false">

		  <i class="icon-menu" ></i>
		  		</a>
	</li>
            </ul>
          </div>

          <!-- Left Elements -->
          <div class="flex-col hide-for-medium flex-left
            ">
            <ul class="header-nav header-nav-main nav nav-left  nav-size-large nav-spacing-large nav-uppercase" >
              <li class="header-search-form search-form html relative has-icon">
	<div class="header-search-form-wrapper">
		<div class="searchform-wrapper ux-search-box relative form-flat is-normal"><form role="search" method="get" class="searchform" action="/san-pham">
	<div class="flex-row relative">
						<div class="flex-col flex-grow">
			<label class="screen-reader-text" for="duvin-search-field-0">Tìm kiếm:</label>
			<input type="search" id="duvin-search-field-0" class="search-field mb-0" placeholder="Tìm kiếm sản phẩm" value="" name="s" autocomplete="off" aria-controls="search-results-0" aria-expanded="false" data-consult-url="<?= e($site['contact']['zalo_oa'] ?? 'https://zalo.me/') ?>" />
			<input type="hidden" name="post_type" value="product" />
					</div>
		<div class="flex-col">
			<button type="submit" value="Tìm kiếm" class="ux-search-submit submit-button secondary button  icon mb-0" aria-label="Gửi">
				<i class="icon-search" ></i>			</button>
		</div>
	</div>
	<div id="search-results-0" class="live-search-results text-left z-top" role="region" aria-label="Gợi ý tìm kiếm" hidden></div>
</form>
</div>	</div>
</li>
            </ul>
          </div>

          <!-- Right Elements -->
          <div class="flex-col hide-for-medium flex-right">
            <ul class="header-nav header-nav-main nav nav-right  nav-size-large nav-spacing-large nav-uppercase"><?php $menuItems = $site['menus']['header_2']; include __DIR__ . '/../components/menu-items.php'; ?></ul>
          </div>

          <!-- Mobile Right Elements -->
          <div class="flex-col show-for-medium flex-right">
            <ul class="mobile-nav nav nav-right ">
              <li class="header-search header-search-lightbox has-icon">
			<a href="#search-lightbox" aria-label="Tìm kiếm" data-open="#search-lightbox" data-focus="input.search-field"
		class="is-small">
		<i class="icon-search nav-icon-search"></i></a>

	<div id="search-lightbox" class="mfp-hide dark text-center">
		<div class="searchform-wrapper ux-search-box relative form-flat is-large"><form role="search" method="get" class="searchform" action="/san-pham">
	<div class="flex-row relative">
						<div class="flex-col flex-grow">
			<label class="screen-reader-text" for="duvin-search-field-1">Tìm kiếm:</label>
			<input type="search" id="duvin-search-field-1" class="search-field mb-0" placeholder="Tìm kiếm sản phẩm" value="" name="s" autocomplete="off" aria-controls="search-results-1" aria-expanded="false" data-consult-url="<?= e($site['contact']['zalo_oa'] ?? 'https://zalo.me/') ?>" />
			<input type="hidden" name="post_type" value="product" />
					</div>
		<div class="flex-col">
			<button type="submit" value="Tìm kiếm" class="ux-search-submit submit-button secondary button  icon mb-0" aria-label="Gửi">
				<i class="icon-search" ></i>			</button>
		</div>
	</div>
	<div id="search-results-1" class="live-search-results text-left z-top" role="region" aria-label="Gợi ý tìm kiếm" hidden></div>
</form>
</div>	</div>
</li>
            </ul>
          </div>

      </div>

      </div>
<div id="wide-nav" class="header-bottom wide-nav flex-has-center hide-for-medium">
    <div class="flex-row container">


                        <div class="flex-col hide-for-medium flex-center">
                <ul class="nav header-nav header-bottom-nav nav-center nav-size-large nav-spacing-large nav-uppercase">
                    <?php include __DIR__ . '/../components/mega-menu-wine.php'; ?>
                    <?php $menuItems = array_slice($site['menus']['header_3'], 1); include __DIR__ . '/../components/menu-items.php'; ?>
                </ul>
            </div>



    </div>
</div>

<div class="header-bg-container fill"><div class="header-bg-image fill"></div><div class="header-bg-color fill"></div></div>
</div>
	</header>
