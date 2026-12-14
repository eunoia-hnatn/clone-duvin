<div class="blog-header-wrapper">
<link rel="stylesheet" id="duvin-blog-css" href="/assets/css/blog.css">
	<section class="section" id="section_671957014">
		<div class="section-bg fill">



		</div>



		<div class="section-content relative">



<div class="row row-collapse row-full-width align-equal" id="row-583254303">


	<div id="col-1785037370" class="col full-50center-col medium-6 small-12 large-6">
				<div class="col-inner dark bg-olive">



<div class="row row-collapse" id="row-514975268">


	<div id="col-793170825" class="col center-maxwidth-50 medium-12 small-12 large-12">
				<div class="col-inner">



		<div class="dtsubtitle dtbreadcrumb">


<nav aria-label="breadcrumbs" class="rank-math-breadcrumb"><p><a href="/">Trang chủ</a><span class="separator"> / </span><span class="last"><?= e($categoryTitle ?? 'Wine Knowledge') ?></span></p></nav>
		</div>

	<div id="text-1612071350" class="text dtile">


<h2><?= e($categoryTitle ?? 'KHÁM PHÁ THẾ GIỚI RƯỢU VANG BẤT TẬN') ?></h2>
	</div>

		<div class="p-zero-margin">


<?= e(isset($categoryTitle) ? 'Khám phá các bài viết trong danh mục ' . $categoryTitle . ' của Duvin.' : 'Nơi chia sẻ những kiến thức sâu sắc về các dòng rượu vang, quy trình ủ nho, nghệ thuật thưởng thức và những bí quyết ghép nối ẩm thực. Dù bạn là người mới bắt đầu hay một người sành vang thực thụ, bạn đều sẽ tìm thấy những thông tin hữu ích để nâng tầm trải nghiệm rượu vang của mình.') ?>
		</div>


		</div>
					</div>



</div>

		</div>
					</div>



	<div id="col-2017727275" class="col medium-6 small-12 large-6">
				<div class="col-inner">






  <div class="banner has-hover" id="banner-1003381553">
          <div class="banner-inner fill">
        <div class="banner-bg fill">
            <img width="1920" height="1280" src="/assets/images/duvin2.jpg" class="bg attachment-original size-original" alt="" decoding="async" fetchpriority="high">
                    </div>

        <div class="banner-layers container">
            <div class="fill banner-link"></div>               <div id="text-box-1377958019" class="text-box banner-layer x50 md-x50 lg-x50 y50 md-y50 lg-y50 res-text">
                     <div data-animate="fadeIn" data-animate-transform="true" data-animate-transition="true" data-animated="true">           <div class="text-box-content text dark">

              <div class="text-inner text-center">
                                </div>
           </div>
       </div>
    </div>
         </div>
      </div>
  </div>




		</div>
					</div>



</div>

		</div>


	</section>


	<section class="section" id="section_923242695">
		<div class="section-bg fill">



		</div>



		<div class="section-content relative">


<div class="row" id="row-1593896295">


	<div id="col-792221550" class="col small-12 large-12" data-animate="fadeInRight" data-animate-transform="true" data-animate-transition="true" data-animated="true">
				<div class="col-inner">



<nav class="article-category-nav" aria-label="Danh mục bài viết"><h3>Danh mục bài viết</h3>
  <ul><li><a href="<?= e(isset($activeCategory) ? '/kien-thuc-ruou-vang' : $paginationBase) ?>"<?= !isset($activeCategory) ? ' aria-current="page"' : '' ?>>Tất cả</a></li><?php foreach ($articleCategories as $articleCategory): $isActive = ($activeCategory ?? '') === basename(trim($articleCategory['url'], '/')); ?>
    <li><a href="<?= e($articleCategory['url']) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= e($articleCategory['label']) ?> <span>(<?= (int) $articleCategory['count'] ?>)</span></a></li>
  <?php endforeach; ?></ul>
</nav>


		</div>
	</div>



</div>
<div class="row row-collapse row-full-width" id="row-698219946">


	<div id="col-302650768" class="col divider-on small-12 large-12">
				<div class="col-inner">



<div class="is-divider divider clearfix divider-olive"></div>


		</div>
					</div>



</div>

		</div>


	</section>

	</div>


<main id="main" class="">

<div id="content" class="blog-wrapper blog-archive page-wrapper">

<div class="row align-center">
	<div class="large-12 col" data-animate="fadeInUp" data-animate-transform="true" data-animate-transition="true" data-animated="true">

		<div id="post-list">



    <div class="row large-columns-3 medium-columns- small-columns-1 row-normal">
  <?php foreach ($articles as $article): ?>
<?php include __DIR__ . '/components/content/article-card.php'; ?>
<?php endforeach; ?></div>
		<?php if ($pagination['pages'] > 1): ?>
<nav aria-label="Article pagination">
    <ul class="page-numbers nav-pagination links text-center">
        <?php for ($pageNumber = 1; $pageNumber <= $pagination['pages']; $pageNumber++): ?>
        <li>
            <?php if ($pageNumber === $pagination['page']): ?>
            <span aria-current="page" class="page-number current"><?= $pageNumber ?></span>
            <?php else: ?>
            <a class="page-number" href="<?= e($pageNumber === 1 ? $paginationBase : (isset($activeCategory) ? $paginationBase . '?page=' . $pageNumber : $paginationBase . '/page/' . $pageNumber)) ?>"><?= $pageNumber ?></a>
            <?php endif; ?>
        </li>
        <?php endfor; ?>
        <?php if ($pagination['page'] < $pagination['pages']): ?>
        <li><a aria-label="Next" class="next page-number" href="<?= e(($activeCategory ?? null) ? $paginationBase . '?page=' . ($pagination['page'] + 1) : $paginationBase . '/page/' . ($pagination['page'] + 1)) ?>"><i class="icon-angle-right"></i></a></li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>	</div>

	</div>

</div>


</div>


</main>
