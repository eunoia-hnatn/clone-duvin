<div class="gallery-col col">
    <div class="col-inner">
        <a href="<?= e($brand['url']) ?>" class="box has-hover gallery-box box-none brand-card-link" aria-label="<?= e($brand['name']) ?>">
            <div class="box-image brand-box-image">
                <?php $image = array_replace($presentation['brand_image_defaults'] ?? [], $brand['image'] ?? []); include __DIR__ . '/../image.php'; ?>
                <div class="overlay fill brand-overlay-clear"></div>
            </div>
        </a>
    </div>
</div>
