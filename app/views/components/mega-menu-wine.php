<li id="menu-item-wine" class="menu-item menu-item-has-children duvin-mega-trigger">
    <a class="nav-top-link" href="/danh-muc/wine" aria-haspopup="true">Wine <i class="icon-angle-down"></i></a>
    <div class="duvin-mega" aria-label="Danh mục rượu vang">
        <?php foreach (($site['wine_mega'] ?? []) as $heading => $links): ?>
            <div class="duvin-mega__column">
                <p class="duvin-mega__heading"><?= e($heading) ?></p>
                <ul>
                    <?php foreach ($links as $link): ?><li><a<?= !empty($link['is_view_all']) ? ' class="duvin-mega__view-all"' : '' ?> href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a></li><?php endforeach; ?>
                    <?php if ($links === []): ?><li class="duvin-mega__empty">Đang cập nhật</li><?php endif; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</li>
