/**
 * Pusher – Scroll-to-top & Nút liên hệ nhanh
 * Vanilla JS, không phụ thuộc thư viện.
 *
 * Nút scroll-to-top hoàn toàn độc lập với menu liên hệ:
 *   - Vị trí cố định (xem pusher.css), không di chuyển khi menu mở/đóng.
 *   - Hiện/ẩn chỉ dựa vào vị trí cuộn (window scroll), không phụ thuộc menu.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        var scrollBtn = document.getElementById('scrollToTop');
        var widget    = document.getElementById('pusher-widget');
        var toggle    = document.getElementById('pusherToggle');
        var options   = document.getElementById('pusherOptions');

        /* ── Scroll-to-top: hiện / ẩn dựa trên vị trí cuộn ── */
        function updateScrollBtn() {
            if (!scrollBtn) return;
            if (window.pageYOffset > 300) {
                scrollBtn.classList.add('is-visible');
            } else {
                scrollBtn.classList.remove('is-visible');
            }
        }

        if (scrollBtn) {
            window.addEventListener('scroll', updateScrollBtn, { passive: true });
            updateScrollBtn();

            scrollBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        /* ── Nút liên hệ toggle (độc lập với scroll-top) ── */
        if (!widget || !toggle || !options) return;

        function openWidget() {
            if (isOverlayActive()) return;
            widget.classList.add('is-open');
            toggle.setAttribute('aria-expanded', 'true');
            options.setAttribute('aria-hidden', 'false');
        }

        function closeWidget() {
            widget.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            options.setAttribute('aria-hidden', 'true');
        }

        /* ── Đồng bộ trạng thái ẩn/vô hiệu tương tác khi Lightbox / Drawer / Age Gate mở ── */
        var overlayActive = false;
        var pendingTimers = [];
        var openerSelector = '[data-open], [data-filter-open]';
        var closeSelector = '[data-filter-close], .mfp-close, .mfp-bg';

        function isVisiblePopup(id) {
            var el = document.getElementById(id);
            return !!(el && !el.classList.contains('mfp-hide') && el.closest('.mfp-wrap:not(.mfp-removing)'));
        }

        function isOverlayActive() {
            var root = document.documentElement;
            if (root.classList.contains('has-off-canvas')) return true;
            if (document.body.classList.contains('body-scroll-lock--active')) return true;
            if (document.querySelector('.mfp-wrap:not(.mfp-removing), .mfp-bg:not(.mfp-removing)')) return true;
            if (isVisiblePopup('search-lightbox') || isVisiblePopup('main-menu')) return true;
            var filterDrawer = document.getElementById('shop-sidebar');
            if (filterDrawer && filterDrawer.classList.contains('is-open')) return true;
            var ageGate = document.getElementById('age-gate-overlay');
            if (ageGate && ageGate.classList.contains('is-active')) return true;
            return false;
        }

        function setTabbableBlocked(container, blocked) {
            if (!container || 'inert' in container) return;
            var items = container.querySelectorAll('a[href], button, [tabindex]');
            items.forEach(function (el) {
                if (blocked) {
                    if (!el.hasAttribute('data-duvin-prev-tabindex')) {
                        var prev = el.getAttribute('tabindex');
                        el.setAttribute('data-duvin-prev-tabindex', prev === null ? '__none__' : prev);
                    }
                    el.setAttribute('tabindex', '-1');
                } else if (el.hasAttribute('data-duvin-prev-tabindex')) {
                    var orig = el.getAttribute('data-duvin-prev-tabindex');
                    el.removeAttribute('data-duvin-prev-tabindex');
                    if (orig === '__none__') el.removeAttribute('tabindex');
                    else el.setAttribute('tabindex', orig);
                }
            });
        }

        function syncOverlayState() {
            var blocked = isOverlayActive();
            document.documentElement.classList.toggle('duvin-overlay-open', blocked);

            if (blocked) {
                if (widget.classList.contains('is-open')) {
                    closeWidget();
                }
                if (document.activeElement && (widget.contains(document.activeElement) || (scrollBtn && scrollBtn.contains(document.activeElement)))) {
                    document.activeElement.blur();
                }
                widget.setAttribute('aria-hidden', 'true');
                if ('inert' in widget) widget.inert = true;
                setTabbableBlocked(widget, true);
                if (scrollBtn) {
                    scrollBtn.setAttribute('aria-hidden', 'true');
                    if ('inert' in scrollBtn) scrollBtn.inert = true;
                    setTabbableBlocked(scrollBtn, true);
                }
                overlayActive = true;
                return;
            }

            if (!overlayActive) return;
            overlayActive = false;
            widget.removeAttribute('aria-hidden');
            if ('inert' in widget) widget.inert = false;
            setTabbableBlocked(widget, false);
            if (scrollBtn) {
                scrollBtn.removeAttribute('aria-hidden');
                if ('inert' in scrollBtn) scrollBtn.inert = false;
                setTabbableBlocked(scrollBtn, false);
                updateScrollBtn();
            }
        }

        function clearPendingSyncs() {
            while (pendingTimers.length) {
                window.clearTimeout(pendingTimers.pop());
            }
        }

        function scheduleSyncBurst(delays) {
            clearPendingSyncs();
            delays.forEach(function (ms) {
                pendingTimers.push(window.setTimeout(syncOverlayState, ms));
            });
        }

        if (typeof MutationObserver !== 'undefined') {
            var rootObserver = new MutationObserver(syncOverlayState);
            rootObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

            var bodyAttrObserver = new MutationObserver(syncOverlayState);
            bodyAttrObserver.observe(document.body, { attributes: true, attributeFilter: ['class'] });

            var bodyChildObserver = new MutationObserver(syncOverlayState);
            bodyChildObserver.observe(document.body, { childList: true });

            ['shop-sidebar', 'age-gate-overlay', 'search-lightbox', 'main-menu'].forEach(function (id) {
                var target = document.getElementById(id);
                if (target) {
                    var elObserver = new MutationObserver(syncOverlayState);
                    elObserver.observe(target, { attributes: true, attributeFilter: ['class'] });
                }
            });
        }

        document.addEventListener('duvin:overlay-change', syncOverlayState);
        window.addEventListener('load', syncOverlayState);
        window.addEventListener('pageshow', function () {
            closeWidget();
            syncOverlayState();
        });
        window.addEventListener('resize', function () {
            window.setTimeout(syncOverlayState, 40);
        }, { passive: true });

        ['pointerdown', 'click'].forEach(function (eventName) {
            document.addEventListener(eventName, function (e) {
                if (!e.target || !e.target.closest) return;
                if (e.target.closest(openerSelector)) {
                    closeWidget();
                    scheduleSyncBurst([0, 40, 120, 280, 500]);
                } else if (e.target.closest(closeSelector)) {
                    scheduleSyncBurst([0, 40, 320]);
                }
            }, true);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                scheduleSyncBurst([0, 40, 320]);
            }
        });

        if (window.jQuery) {
            window.jQuery(document).on('mfpBeforeOpen mfpOpen mfpChange', function () {
                closeWidget();
                document.documentElement.classList.add('duvin-overlay-open');
                syncOverlayState();
                scheduleSyncBurst([0, 40, 150]);
            });
            window.jQuery(document).on('mfpClose mfpAfterClose', function () {
                scheduleSyncBurst([0, 40, 320]);
            });
        }

        syncOverlayState();
        window.setTimeout(syncOverlayState, 0);

        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            if (isOverlayActive()) return;
            widget.classList.contains('is-open') ? closeWidget() : openWidget();
        });

        /* Đóng khi click ra ngoài */
        document.addEventListener('click', function (e) {
            if (widget.classList.contains('is-open') && !widget.contains(e.target)) {
                closeWidget();
            }
        });

        /* Đóng khi nhấn Escape */
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && widget.classList.contains('is-open')) {
                closeWidget();
                toggle.focus();
            }
        });
    });
})();
