//lấy content trong subtitle của slider tại home và hiện trong dot, đồng thời cho dots sang bên trái chung với col ở trên
document.addEventListener('DOMContentLoaded', function() {
    const mainSlider = document.querySelector('.home-mainslider');
    if (!mainSlider) {
        return;
    }

    function updateDotsPosition() {
        const colInner = mainSlider.querySelector('.center-maxwidth-50 .col-inner');
        const dotsContainer = mainSlider.querySelector('.flickity-page-dots');

        if (colInner && dotsContainer) {
            if (window.innerWidth <= 849) {
                dotsContainer.style.left = '';
                return;
            }
            const marginLeft = window.getComputedStyle(colInner).marginLeft;
            dotsContainer.style.left = marginLeft;
        }
    }

    function enhanceSliderDots() {
        const dotsContainer = mainSlider.querySelector('.flickity-page-dots');
        const dots = mainSlider.querySelectorAll('.flickity-page-dots .dot');
        if (!dotsContainer || dots.length === 0) {
            return false;
        }
        if (dotsContainer.dataset.duvinEnhanced === '1') {
            return true;
        }
        dotsContainer.dataset.duvinEnhanced = '1';

        const subtitles = mainSlider.querySelectorAll('.dtsubtitle p');
        dots.forEach((dot, index) => {
            if (subtitles[index]) {
                dot.textContent = subtitles[index].textContent;
                dot.setAttribute('aria-label', `Page dot ${index + 1}`);

                const span = document.createElement('span');
                dot.insertAdjacentElement('afterend', span);
            }
        });

        updateDotsPosition();
        dotsContainer.classList.add('active');
        window.addEventListener('resize', updateDotsPosition);
        return true;
    }

    if (!enhanceSliderDots() && typeof MutationObserver !== 'undefined') {
        const mo = new MutationObserver(() => {
            if (enhanceSliderDots()) {
                mo.disconnect();
            }
        });
        mo.observe(mainSlider, { childList: true, subtree: true });
    }
});

//Xử lý section choose a type of whisky trên Home
document.addEventListener('DOMContentLoaded', function() {
    const chooseRoot = document.querySelector('.home-section-choosewhisky .home-tab-choosewhisky');
    if (!chooseRoot) {
        return;
    }

    const navList = chooseRoot.querySelector('.nav[role="tablist"]');
    const exploreButton = chooseRoot.querySelector('a.choosetype-seemore');
    const tabLinks = Array.from(chooseRoot.querySelectorAll('.nav > li > a[role="tab"]'));
    const panels = Array.from(chooseRoot.querySelectorAll('.tab-panels .panel'));

    function activateTab(targetTab) {
        if (!targetTab) {
            return;
        }
        const targetPanelId = targetTab.getAttribute('aria-controls');

        tabLinks.forEach((tab) => {
            const isSelected = tab === targetTab;
            tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            tab.setAttribute('tabindex', isSelected ? '0' : '-1');
            tab.closest('li')?.classList.toggle('active', isSelected);
        });

        panels.forEach((panel) => {
            const isActive = panel.id === targetPanelId;
            panel.classList.toggle('active', isActive);
            panel.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        });

        if (exploreButton) {
            const activePanel = targetPanelId ? document.getElementById(targetPanelId) : null;
            const bannerHref = activePanel?.querySelector('a.fill[href]')?.getAttribute('href');
            const nextHref = targetTab.dataset.tabUrl || bannerHref;
            if (nextHref) {
                exploreButton.setAttribute('href', nextHref);
            }
        }
    }

    function syncChooseWineState() {
        let activeTab = chooseRoot.querySelector('.nav > li.active > a[role="tab"]');
        if (!activeTab) {
            const activePanel = chooseRoot.querySelector('.tab-panels .panel.active');
            if (activePanel && activePanel.id) {
                activeTab = tabLinks.find((tab) => tab.getAttribute('aria-controls') === activePanel.id) || tabLinks[0];
            } else {
                activeTab = tabLinks[0];
            }
        }
        activateTab(activeTab);
    }

    if (navList) {
        tabLinks.forEach((tab, index) => {
            tab.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                activateTab(tab);
            });

            tab.addEventListener('keydown', (event) => {
                let targetIndex = -1;
                if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                    targetIndex = (index + 1) % tabLinks.length;
                } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                    targetIndex = (index - 1 + tabLinks.length) % tabLinks.length;
                } else if (event.key === 'Home') {
                    targetIndex = 0;
                } else if (event.key === 'End') {
                    targetIndex = tabLinks.length - 1;
                }
                if (targetIndex >= 0 && tabLinks[targetIndex]) {
                    event.preventDefault();
                    activateTab(tabLinks[targetIndex]);
                    tabLinks[targetIndex].focus();
                }
            });
        });
    }

    syncChooseWineState();
});

// Xử lý see more trong product description
document.addEventListener('DOMContentLoaded', function() {
    const productLongDesCol = document.querySelector('.product-longdescol');
    const woocommerceTabs = document.querySelector('.woocommerce-tabs'); // Chọn phần tử woocommerce-tabs
    if (!productLongDesCol || !woocommerceTabs) {
        return;
    }
    const colInner = productLongDesCol.querySelector('.col-inner');
    const tabPanels = woocommerceTabs.querySelector('.tab-panels'); // Chọn phần tử tab-panels

    if (!colInner || !tabPanels) {
        return;
    }

    // Tạo nút "Xem thêm"
    const seeMoreButton = document.createElement('button');
    seeMoreButton.className = 'see-more';
    seeMoreButton.textContent = 'Xem thêm'; // Thay đổi text thành "Xem thêm"
    
    // Tạo nút "Thu gọn"
    const seeLessButton = document.createElement('button');
    seeLessButton.className = 'see-less';
    seeLessButton.textContent = 'Thu gọn'; // Thay đổi text thành "Thu gọn"
    seeLessButton.style.display = 'none'; // Ẩn nút "Thu gọn" mặc định

    // Tạo lớp gradient
    const gradientOverlay = document.createElement('div');
    gradientOverlay.className = 'gradient-overlay';

    // Kiểm tra chiều cao nội dung
    if (colInner.scrollHeight > 300) {
        // Hiện nút "Xem thêm" và lớp gradient nếu nội dung vượt quá 300px
        productLongDesCol.appendChild(seeMoreButton);
        productLongDesCol.appendChild(seeLessButton);
        tabPanels.appendChild(gradientOverlay); // Chỉ thêm gradient vào bên trong tab-panels
        seeMoreButton.style.display = 'block';
        gradientOverlay.style.display = 'block'; // Hiện lớp gradient
    }

    // Thêm sự kiện click cho nút "Xem thêm"
    seeMoreButton.addEventListener('click', function() {
        colInner.style.maxHeight = colInner.scrollHeight + 'px'; // Mở rộng chiều cao đến chiều cao thực tế
        gradientOverlay.style.display = 'none'; // Ẩn lớp gradient khi mở rộng
        seeMoreButton.style.display = 'none'; // Ẩn nút "Xem thêm"
        seeLessButton.style.display = 'block'; // Hiện nút "Thu gọn"
    });

    // Thêm sự kiện click cho nút "Thu gọn"
    seeLessButton.addEventListener('click', function() {
        colInner.style.maxHeight = '300px'; // Đặt lại chiều cao tối đa
        gradientOverlay.style.display = 'block'; // Hiện lại lớp gradient
        seeLessButton.style.display = 'none'; // Ẩn nút "Thu gọn"
        seeMoreButton.style.display = 'block'; // Hiện lại nút "Xem thêm"

        // Cuộn về đầu của .product-longdestitlecol
        const productLongDesTitleCol = document.querySelector('.product-longdestitlecol'); // Chọn phần tử cần cuộn
        if (productLongDesTitleCol) {
            productLongDesTitleCol.scrollIntoView({ behavior: 'smooth' });
        } // Cuộn mượt mà
    });
});

//Change the product order dropdown to selectbox-->
document.addEventListener("DOMContentLoaded", function() {
    const select = document.querySelector('select[name="orderby"]');
    const orderOptionsDiv = document.getElementById('order-options');
    if (!select || !orderOptionsDiv) {
        return;
    }
    const options = select.querySelectorAll('option');

    options.forEach(option => {
        const link = document.createElement('a');
        link.href = `?orderby=${option.value}`;
        link.textContent = option.textContent;
        link.style.marginRight = '10px'; // Thêm khoảng cách giữa các liên kết
        orderOptionsDiv.appendChild(link);
    });
});
//Add active to categories by checking current URL
document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    const currentOrderby = urlParams.get('orderby') || 'menu_order'; // Mặc định là 'menu_order'
    const links = document.querySelectorAll('#order-options a');

    links.forEach(link => {
        const linkOrderby = new URL(link.href).searchParams.get('orderby');
        if (linkOrderby === currentOrderby) {
            link.classList.add('active');
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Hàm để cuộn đến phần tử .row-filter-product
    function scrollToRowFilterProduct() {
        const rowFilterProduct = document.querySelector('.section-productcatheader');
        if (rowFilterProduct) {
            rowFilterProduct.scrollIntoView({ behavior: 'smooth' });
        }
    }

    // Kiểm tra xem có cần cuộn không
    if (sessionStorage.getItem('scrollToRowFilter')) {
        scrollToRowFilterProduct();
        sessionStorage.removeItem('scrollToRowFilter'); // Xóa flag sau khi cuộn
    }

    // Hàm để thiết lập sự kiện click cho các thẻ a
    function setupScrollOnClick(selector) {
        const links = document.querySelectorAll(selector);
        links.forEach(link => {
            link.addEventListener('click', function() {
                // Đánh dấu rằng cần cuộn xuống sau khi tải trang
                sessionStorage.setItem('scrollToRowFilter', 'true');
            });
        });
    }

    // Thiết lập sự kiện click cho các thẻ a trong #shop-sidebar
    setupScrollOnClick('#shop-sidebar a');

    // Thiết lập sự kiện click cho các thẻ a trong .woocommerce-pagination .page-numbers li
    setupScrollOnClick('.woocommerce-pagination .page-numbers li a');
});

// Xử lý see more trong SEO content
document.addEventListener('DOMContentLoaded', function() {
    const seoContentWrapper = document.querySelector('.seo-content-wrapper'); // Chọn phần tử .seo-content-wrapper
    if (!seoContentWrapper) {
        return;
    }
    const seoContent = seoContentWrapper.querySelector('.seo-content'); // Chọn phần tử .seo-content

    if (!seoContent) {
        return;
    }

    // Tạo lớp gradient
    const gradientOverlay = document.createElement('div');
    gradientOverlay.className = 'gradient-overlay';

    // Kiểm tra chiều cao nội dung
    if (seoContent.scrollHeight > 300) {
        // Thêm gradient vào bên trong seo-content
        seoContent.appendChild(gradientOverlay); 
        gradientOverlay.style.display = 'block'; // Hiện lớp gradient

        // Tạo nút "Xem thêm"
        const seeMoreButton = document.createElement('button');
        seeMoreButton.className = 'see-more';
        seeMoreButton.textContent = 'Xem thêm'; // Thay đổi text thành "Xem thêm"

        // Tạo nút "Thu gọn"
        const seeLessButton = document.createElement('button');
        seeLessButton.className = 'see-less';
        seeLessButton.textContent = 'Thu gọn'; // Thay đổi text thành "Thu gọn"
        seeLessButton.style.display = 'none'; // Ẩn nút "Thu gọn" mặc định

        // Thêm nút vào seo-content-wrapper
        seoContentWrapper.appendChild(seeMoreButton);
        seoContentWrapper.appendChild(seeLessButton);

        // Hiện nút "Xem thêm"
        seeMoreButton.style.display = 'block';

        // Thêm sự kiện click cho nút "Xem thêm"
        seeMoreButton.addEventListener('click', function() {
            seoContent.style.maxHeight = seoContent.scrollHeight + 'px'; // Mở rộng chiều cao đến chiều cao thực tế
            gradientOverlay.style.display = 'none'; // Ẩn lớp gradient khi mở rộng
            seeMoreButton.style.display = 'none'; // Ẩn nút "Xem thêm"
            seeLessButton.style.display = 'block'; // Hiện nút "Thu gọn"
        });

        // Thêm sự kiện click cho nút "Thu gọn"
        seeLessButton.addEventListener('click', function() {
            seoContent.style.maxHeight = '300px'; // Đặt lại chiều cao tối đa
            gradientOverlay.style.display = 'block'; // Hiện lại lớp gradient
            seeLessButton.style.display = 'none'; // Ẩn nút "Thu gọn"
            seeMoreButton.style.display = 'block'; // Hiện lại nút "Xem thêm"
        });
    }
});

//Replace stock status in product page
document.addEventListener('DOMContentLoaded', function() {
    // Lấy phần tử có class .add-to-cart-container
    const stockElement = document.querySelector('.add-to-cart-container p.stock');
    const productStockElement = document.querySelector('.product-stock');

    // Kiểm tra xem có nội dung trong phần tử p.stock hay không
    if (stockElement && productStockElement && stockElement.textContent.trim() !== '') {
        // Lưu nội dung của p.stock
        const stockText = stockElement.textContent;

        // Xóa p.stock
        stockElement.remove();

        // Cập nhật nội dung cho p.product-stock
        productStockElement.textContent = stockText;
    }
});

// Fallback clean placeholder when a non-empty product image URL fails to load (404 / broken asset).
(function () {
    function replaceBrokenProductImage(img) {
        if (!img || img.tagName !== 'IMG' || img.dataset.duvinPlaceholderApplied === '1') {
            return;
        }
        const isHeroImage = img.id === 'product-image' && !!img.closest('#product-detail-view .hero-image');
        const isCardImage = !isHeroImage && !!img.closest('.product-small .box-image a');
        if (!isHeroImage && !isCardImage) {
            return;
        }
        img.dataset.duvinPlaceholderApplied = '1';
        const placeholder = document.createElement('div');
        placeholder.className = isHeroImage
            ? 'product-image-placeholder product-image-placeholder--hero'
            : 'product-image-placeholder';
        if (isHeroImage) {
            placeholder.id = 'product-image';
        }
        placeholder.setAttribute('role', 'img');
        placeholder.setAttribute('aria-label', img.getAttribute('alt') || 'Hình ảnh sản phẩm');
        const label = document.createElement('span');
        label.textContent = 'Hình ảnh đang cập nhật';
        placeholder.appendChild(label);
        img.replaceWith(placeholder);
    }

    document.addEventListener('error', function (event) {
        replaceBrokenProductImage(event.target);
    }, true);

    function scanBrokenProductImages() {
        document
            .querySelectorAll('#product-detail-view .hero-image img, .product-small .box-image a img')
            .forEach(function (img) {
                if (img.complete && img.naturalWidth === 0) {
                    replaceBrokenProductImage(img);
                }
            });
    }

    document.addEventListener('DOMContentLoaded', scanBrokenProductImages);
    window.addEventListener('load', scanBrokenProductImages);
})();

// Brand cards use semantic <a class="brand-card-link" href="..."> anchors directly in brand.php.

