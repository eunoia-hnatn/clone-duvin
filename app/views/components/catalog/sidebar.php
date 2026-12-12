<aside id="shop-sidebar" class="catalog-sidebar" aria-label="Lọc sản phẩm">
    <div class="catalog-sidebar__heading"><h2>Lọc sản phẩm</h2><button type="button" class="catalog-sidebar__close" data-filter-close aria-label="Đóng bộ lọc"><span aria-hidden="true">×</span></button></div>
    <form id="catalog-filter-form" method="get">
        <?php if ($sort === 'name'): ?><input type="hidden" name="sort" value="name"><?php endif; ?>
        <?php if ($selectedFilters['s'] !== ''): ?><input type="hidden" name="s" value="<?= e($selectedFilters['s']) ?>"><?php endif; ?>
        <?php foreach ($filterChoices as $key => $group): ?>
            <?php if ($group['options'] === []): continue; endif; ?>
            <fieldset class="catalog-filter-group" data-filter-group="<?= e($key) ?>">
                <legend><?= e($group['title']) ?></legend>
                <?php foreach ($group['options'] as $option): ?>
                    <?php if ($key === 'region' && $selectedFilters['country'] && !in_array($option['country_slug'], $selectedFilters['country'], true)) continue; ?>
                    <label><input type="checkbox" name="<?= e($key) ?>[]" value="<?= e($option['slug']) ?>" data-country="<?= e($option['country_slug'] ?? '') ?>"<?= in_array($option['slug'], $selectedFilters[$key] ?? [], true) ? ' checked' : '' ?>><span><?= e($option['name']) ?></span></label>
                <?php endforeach; ?>
            </fieldset>
        <?php endforeach; ?>
        <?php if (!$isGiftCategory): ?><fieldset class="catalog-filter-group"><legend>Bộ sưu tập</legend><label><input type="checkbox" name="rare[]" value="1"<?= $selectedFilters['rare'] ? ' checked' : '' ?>><span>Old &amp; Rare</span></label></fieldset><?php endif; ?>
        <div class="catalog-sidebar__actions">
            <button type="submit" class="button primary catalog-sidebar__apply">Áp dụng bộ lọc</button>
            <a class="catalog-filter-reset" href="<?= e(parse_url($_SERVER['REQUEST_URI'] ?? '/san-pham', PHP_URL_PATH)) ?>">Xóa tất cả bộ lọc</a>
        </div>
    </form>
</aside>
<div class="catalog-filter-backdrop" data-filter-close hidden></div>
