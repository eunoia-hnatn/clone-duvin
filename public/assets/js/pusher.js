/**
 * Pusher – Scroll-to-top & Nút liên hệ nhanh
 * Vanilla JS, không phụ thuộc thư viện.
 *
 * Nút scroll-to-top và khối liên hệ nhanh nằm chung trong Flexbox stack;
 * nút scroll-to-top luôn hiển thị phía trên khi đã cuộn xuống, kể cả khi mở menu.
 * Trạng thái hiện của nút dựa trên vị trí cuộn.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        var scrollBtn = document.getElementById('scrollToTop');
        var widget    = document.getElementById('pusher-widget');
        var toggle    = document.getElementById('pusherToggle');
        var options   = document.getElementById('pusherOptions');

        /* ── Scroll-to-top: hiện / ẩn dựa trên vị trí cuộn ── */
        if (scrollBtn) {
            function updateScrollBtn() {
                var scrollY = typeof window.scrollY === 'number' ? window.scrollY : (window.pageYOffset || 0);
                if (scrollY > 300) {
                    scrollBtn.classList.add('is-visible');
                } else {
                    scrollBtn.classList.remove('is-visible');
                }
            }

            window.addEventListener('scroll', updateScrollBtn, { passive: true });
            window.addEventListener('resize', updateScrollBtn, { passive: true });
            updateScrollBtn();

            scrollBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
            });
        }

        /* ── Nút liên hệ toggle (độc lập với scroll-top) ── */
        if (!widget || !toggle || !options) return;

        function openWidget() {
            widget.classList.add('is-open');
            toggle.setAttribute('aria-expanded', 'true');
            options.setAttribute('aria-hidden', 'false');
            options.removeAttribute('inert');
            toggle.setAttribute('aria-label', 'Đóng liên hệ nhanh');
        }

        function closeWidget() {
            widget.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            options.setAttribute('aria-hidden', 'true');
            options.setAttribute('inert', '');
            toggle.setAttribute('aria-label', 'Mở liên hệ nhanh');
        }

        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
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
