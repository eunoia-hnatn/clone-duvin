// Chuyển pagination Flickity của Hero thành 5 chấm tròn kèm Tooltip kiểu Topbar (tên lấy động từ slide).
document.addEventListener('DOMContentLoaded', function() {
    const mainSlider = document.querySelector('.home-mainslider');
    if (!mainSlider) {
        return;
    }

    function syncActiveDot(dots) {
        dots.forEach((dot) => {
            if (dot.classList.contains('is-selected')) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }
        });
    }

    function enhanceSliderDots() {
        const dotsContainer = mainSlider.querySelector('.flickity-page-dots');
        const dots = Array.from(mainSlider.querySelectorAll('.flickity-page-dots .dot'));
        if (!dotsContainer || dots.length === 0) {
            return false;
        }
        if (dotsContainer.dataset.duvinEnhanced === '1') {
            return true;
        }
        dotsContainer.dataset.duvinEnhanced = '1';

        const sliderEl = mainSlider.querySelector('.slider');
        const selectSlide = (index) => {
            if (index < 0 || index >= dots.length) {
                return;
            }
            const flkty = sliderEl && window.jQuery ? window.jQuery(sliderEl).data('flickity') : null;
            if (flkty && typeof flkty.select === 'function') {
                if (flkty.selectedIndex !== index) {
                    if (typeof flkty.uiChange === 'function') {
                        flkty.uiChange();
                    }
                    flkty.select(index);
                }
            }
        };

        const subtitles = mainSlider.querySelectorAll('.dtsubtitle p');
        dots.forEach((dot, index) => {
            const label = subtitles[index] ? subtitles[index].textContent.trim() : `Slide ${index + 1}`;
            dot.textContent = '';
            dot.removeAttribute('title');
            dot.setAttribute('role', 'button');
            dot.setAttribute('tabindex', '0');
            dot.setAttribute('aria-label', label);
            dot.setAttribute('data-tooltip', label);

            const visual = document.createElement('span');
            visual.className = 'duvin-dot-visual';
            visual.setAttribute('aria-hidden', 'true');
            dot.appendChild(visual);

            dot.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    const flkty = sliderEl && window.jQuery ? window.jQuery(sliderEl).data('flickity') : null;
                    if (flkty && typeof flkty.select === 'function') {
                        selectSlide(index);
                    } else {
                        dot.click();
                    }
                }
            });
        });

        // Explicit delegated click fallback guarantees switching on both center and hit-area edges.
        dotsContainer.addEventListener('click', function(event) {
            const clickedDot = event.target.closest('li.dot');
            if (!clickedDot) {
                return;
            }
            const dotIndex = dots.indexOf(clickedDot);
            if (dotIndex < 0) {
                return;
            }
            selectSlide(dotIndex);
        });

        syncActiveDot(dots);

        if (typeof MutationObserver !== 'undefined') {
            const dotClassObserver = new MutationObserver(() => syncActiveDot(dots));
            dots.forEach((dot) => {
                dotClassObserver.observe(dot, { attributes: true, attributeFilter: ['class'] });
            });
        }

        // Tạm dừng autoplay khi focus bàn phím bên trong Hero và chạy lại khi rời khỏi Hero.
        const pausePlayer = () => {
            const flkty = sliderEl && window.jQuery ? window.jQuery(sliderEl).data('flickity') : null;
            if (flkty && typeof flkty.pausePlayer === 'function') {
                flkty.pausePlayer();
            }
        };
        const resumePlayer = () => {
            const flkty = sliderEl && window.jQuery ? window.jQuery(sliderEl).data('flickity') : null;
            if (flkty && typeof flkty.unpausePlayer === 'function') {
                flkty.unpausePlayer();
            }
        };
        mainSlider.addEventListener('focusin', pausePlayer);
        mainSlider.addEventListener('focusout', function(event) {
            if (!event.relatedTarget || !mainSlider.contains(event.relatedTarget)) {
                resumePlayer();
            }
        });

        dotsContainer.classList.add('active');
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
    // Di chuyển phần tử .dtsubtitle vào vị trí trên cùng trong <ul class="nav">
    const subtitle = document.querySelector('.home-section-choosewhisky .dtsubtitle');
    const navList = document.querySelector('.home-section-choosewhisky .nav');
    const exploreButton = document.querySelector('.home-section-choosewhisky a.choosetype-seemore');

    if (subtitle && navList) {
        navList.insertBefore(subtitle, navList.firstChild); // Di chuyển subtitle lên đầu
    }

    // Di chuyển nút "Khám phá sản phẩm" vào vị trí dưới cùng trong <ul>
    if (exploreButton && navList) {
        navList.appendChild(exploreButton); // Di chuyển exploreButton xuống cuối
    }

    // Ngăn auto-scroll nhảy trang khi bấm chuyển tab Vùng rượu vang + auto-slide giống Hero
    const chooseSection = document.querySelector('.home-section-choosewhisky');
    const tabItems = navList ? Array.from(navList.querySelectorAll('li.tab')) : [];
    const tabLinks = navList ? Array.from(navList.querySelectorAll('li.tab > a[href^="#"]')) : [];
    let regionAutoTimer = null;

    function activateRegionTab(index) {
        if (tabItems.length === 0) return;
        const targetIndex = ((index % tabItems.length) + tabItems.length) % tabItems.length;
        const targetTab = tabItems[targetIndex];
        const targetLink = targetTab.querySelector('a[href^="#"]');
        const panelId = targetLink ? targetLink.getAttribute('href').slice(1) : '';
        const panels = chooseSection ? Array.from(chooseSection.querySelectorAll('.tab-panels > .panel')) : [];

        tabItems.forEach((item, idx) => {
            const isActive = idx === targetIndex;
            item.classList.toggle('active', isActive);
            const link = item.querySelector('a[role="tab"]');
            if (link) {
                link.setAttribute('aria-selected', isActive ? 'true' : 'false');
            }
        });
        panels.forEach((panel) => {
            panel.classList.toggle('active', panel.id === panelId);
        });
    }

    function startRegionAutoSlide() {
        stopRegionAutoSlide();
        if (tabItems.length <= 1) return;
        regionAutoTimer = setInterval(function() {
            const currentIndex = Math.max(0, tabItems.findIndex(item => item.classList.contains('active')));
            activateRegionTab(currentIndex + 1);
        }, 3500);
    }

    function stopRegionAutoSlide() {
        if (regionAutoTimer !== null) {
            clearInterval(regionAutoTimer);
            regionAutoTimer = null;
        }
    }

    tabLinks.forEach(function(tabLink, idx) {
        tabLink.addEventListener('click', function(event) {
            event.preventDefault();
            activateRegionTab(idx);
            startRegionAutoSlide();
        });
    });

    if (chooseSection && tabItems.length > 1) {
        chooseSection.addEventListener('mouseenter', stopRegionAutoSlide);
        chooseSection.addEventListener('mouseleave', startRegionAutoSlide);
        startRegionAutoSlide();
    }

    // Giữ mega menu Wine ổn định khi rê chuột từ nút WINE xuống vùng nội dung
    const megaTrigger = document.querySelector('.duvin-mega-trigger');
    if (megaTrigger) {
        let megaCloseTimer = null;
        const openMega = function() {
            if (megaCloseTimer !== null) {
                clearTimeout(megaCloseTimer);
                megaCloseTimer = null;
            }
            megaTrigger.classList.add('is-open');
        };
        const scheduleCloseMega = function() {
            if (megaCloseTimer !== null) {
                clearTimeout(megaCloseTimer);
            }
            megaCloseTimer = setTimeout(function() {
                megaTrigger.classList.remove('is-open');
                megaCloseTimer = null;
            }, 180);
        };
        megaTrigger.addEventListener('mouseenter', openMega);
        megaTrigger.addEventListener('mouseleave', scheduleCloseMega);
        const megaPanel = megaTrigger.querySelector('.duvin-mega');
        if (megaPanel) {
            megaPanel.addEventListener('mouseenter', openMega);
            megaPanel.addEventListener('mouseleave', scheduleCloseMega);
        }
    }

    // Thêm sự kiện click cho nút "Khám phá sản phẩm"
    if (exploreButton) {
        exploreButton.addEventListener('click', function(event) {
            event.preventDefault(); // Ngăn chặn hành động mặc định của nút

            // Tìm phần tử banner trong panel active
            const activePanel = document.querySelector('.home-section-choosewhisky .tab-panels .panel.active');
            if (activePanel) {
                const bannerLink = activePanel.querySelector('.home-section-choosewhisky .banner.has-hover a.fill');
                if (bannerLink) {
                    bannerLink.click(); // Nhấp vào link bên trong banner
                }
            }
        });
    }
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
    seeLessButton.textContent = 'Thu gọn';
    seeLessButton.hidden = true;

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

