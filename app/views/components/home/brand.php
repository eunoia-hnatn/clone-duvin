<div class="gallery-col col">
    <div class="col-inner">
        <div class="box has-hover gallery-box box-none">
            <div class="box-image brand-box-image">
                <a href="<?= e($brand['url']) ?>" aria-label="Xem sản phẩm <?= e($brand['name']) ?>"><?php $image = array_replace($presentation['brand_image_defaults'] ?? [], $brand['image'] ?? []); include __DIR__ . '/../image.php'; ?></a>
                <div class="overlay fill brand-overlay-clear"></div>
            </div>
            <div class="box-text text-left">
                <p><a href="<?= e($brand['url']) ?>"><?= e($brand['name']) ?></a></p>
            </div>
        </div>
    </div>
</div>
