<li id="menu-item-wine" class="menu-item duvin-mega-trigger">
    <a class="nav-top-link" href="/danh-muc/wine" aria-haspopup="true" aria-expanded="false" aria-controls="duvin-wine-mega-panel">Wine</a>
    <div id="duvin-wine-mega-panel" class="duvin-mega" aria-label="Danh mục rượu vang">
        <?php foreach (($site['wine_mega'] ?? []) as $heading => $links): ?>
            <div class="duvin-mega__column">
                <p class="duvin-mega__heading"><?= e($heading) ?></p>
                <ul>
                    <?php foreach ($links as $link): ?><li><a href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a></li><?php endforeach; ?>
                    <?php if ($links === []): ?><li class="duvin-mega__empty">Đang cập nhật</li><?php endif; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</li>
