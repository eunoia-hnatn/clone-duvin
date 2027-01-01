<aside id="shop-sidebar" class="catalog-sidebar" aria-label="Lọc sản phẩm">
    <div class="catalog-sidebar__heading">
        <h2>Lọc sản phẩm</h2>
        <button type="button" class="catalog-sidebar__close" data-filter-close aria-label="Đóng bộ lọc"><span aria-hidden="true">×</span></button>
    </div>
    <p class="catalog-sidebar__hint">Chọn tối đa 3 tiêu chí, sau đó nhấn <strong>Xem sản phẩm</strong>.</p>
    <form id="catalog-filter-form" method="get" data-max-filters="3">
        <?php if ($sort === 'name'): ?><input type="hidden" name="sort" value="name"><?php endif; ?>
        <?php if ($selectedFilters['s'] !== ''): ?><input type="hidden" name="s" value="<?= e($selectedFilters['s']) ?>"><?php endif; ?>
        <?php $groupIndex = 0; ?>
        <?php foreach ($filterChoices as $key => $group): ?>
            <?php if ($group['options'] === []): continue; endif; ?>
            <?php $hasSelected = !empty($selectedFilters[$key]); ?>
            <?php $isOpen = $hasSelected || $groupIndex < 3; ?>
            <details class="catalog-filter-group" data-filter-group="<?= e($key) ?>"<?= $isOpen ? ' open' : '' ?>>
                <summary><?= e($group['title']) ?></summary>
                <div class="catalog-filter-group__options">
                    <?php foreach ($group['options'] as $option): ?>
                        <label>
                            <input type="checkbox" name="<?= e($key) ?>[]" value="<?= e($option['slug']) ?>"<?= in_array((string) $option['slug'], $selectedFilters[$key] ?? [], true) ? ' checked' : '' ?>>
                            <span><?= e($option['name']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </details>
            <?php $groupIndex++; ?>
        <?php endforeach; ?>
        <?php if (!empty($hasRareProducts)): ?>
            <details class="catalog-filter-group" data-filter-group="rare"<?= !empty($selectedFilters['rare']) ? ' open' : '' ?>>
                <summary>Bộ sưu tập</summary>
                <div class="catalog-filter-group__options">
                    <label>
                        <input type="checkbox" name="rare[]" value="1"<?= $selectedFilters['rare'] ? ' checked' : '' ?>>
                        <span>Old &amp; Rare</span>
                    </label>
                </div>
            </details>
        <?php endif; ?>
        <div class="catalog-sidebar__actions">
            <button type="submit" class="catalog-filter-apply button primary">Xem sản phẩm</button>
            <a class="catalog-filter-reset" href="<?= e(parse_url($_SERVER['REQUEST_URI'] ?? '/san-pham', PHP_URL_PATH)) ?>">Xóa tất cả bộ lọc</a>
        </div>
    </form>
</aside>
<div class="catalog-filter-backdrop" data-filter-close hidden></div>
