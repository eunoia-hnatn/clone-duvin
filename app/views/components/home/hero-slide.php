<?php
$columnAttrs = array_diff_key($layout['column_attributes'] ?? [], ['data-animate' => true]);
$innerAttrs = $layout['inner_attributes'] ?? [];
unset($innerAttrs['style']);
$innerClass = trim((string) ($innerAttrs['class'] ?? 'col-inner dark'));
if (!str_contains(' ' . $innerClass . ' ', ' bg-duvin-red ')) {
    $innerClass .= ' bg-duvin-red';
}
$innerAttrs['class'] = $innerClass;
?>
<div class="<?= e($layout['row_class']) ?>" id="<?= e($layout['ids'][0]) ?>">
    <div <?= htmlAttributes($columnAttrs) ?>>
        <div <?= htmlAttributes($innerAttrs) ?>>
            <div class="row row-collapse" id="<?= e($layout['ids'][2]) ?>">
                <div id="<?= e($layout['ids'][3]) ?>" class="col center-maxwidth-50 small-12 large-12">
                    <div class="col-inner">
                        <div id="<?= e($layout['ids'][4]) ?>" class="text dtsubtitle">
                            <p><?= e($slide['subtitle']) ?></p>
                        </div>
                        <?php $headingTag = ($index ?? 0) === 0 ? 'h1' : 'h2'; ?>
                        <div id="<?= e($layout['ids'][5]) ?>" class="text dtile hero-slide-heading <?= $layout['light_heading'] ? 'hero-slide-heading--light' : '' ?>">
                            <<?= $headingTag ?>><?php foreach ($slide['title_lines'] as $lineIndex => $line): ?><?= $lineIndex === 0 ? '' : ' <br class="br-mobile">' ?><?= e($line) ?><?php endforeach; ?></<?= $headingTag ?>>
                        </div>
                        <p><?= e($slide['description']) ?></p>
                        <a href="<?= e($slide['button_url']) ?>" <?= htmlAttributes($layout['link_attributes'][0]) ?>>
                            <span><?= e($slide['button_label']) ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="<?= e($layout['ids'][6]) ?>" class="col medium-6 small-12 large-6">
        <div class="col-inner">
            <div class="banner has-hover hero-slide-banner" id="<?= e($layout['ids'][7]) ?>">
                <div class="banner-inner fill">
                    <div class="banner-bg fill">
                        <?php $image = $slide['image']; include __DIR__ . '/../image.php'; ?>
                    </div>
                    <div class="banner-layers container">
                        <a href="<?= e($slide['banner_url']) ?>" <?= htmlAttributes($layout['link_attributes'][1]) ?>><div class="fill banner-link"></div></a>
                        <div id="<?= e($layout['ids'][8]) ?>" class="text-box banner-layer hero-slide-textbox x50 md-x50 lg-x50 y50 md-y50 lg-y50 res-text">
                            <div class="text-box-content text dark">
                                <div class="text-inner text-center"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
