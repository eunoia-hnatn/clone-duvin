/**
 * Age Gate 18+ — Cookie & Display Logic
 *
 * - Trang /under-18: đếm ngược và tự động chuyển về '/' khi hết thời gian chờ (từ cấu hình động).
 * - Trang nội dung: kiểm tra cookie `duvin_age_verified`.
 *   + Chưa có cookie → hiển thị modal overlay ngay trên URL hiện tại, làm mờ nền.
 *   + "Tôi đủ 18 tuổi" → set cookie theo `data-cookie-minutes`, ẩn modal, giữ nguyên trang.
 *   + "Tôi chưa đủ 18 tuổi" → submit POST /age-verify để server set cookie chặn theo cấu hình và chuyển /under-18.
 */
(function () {
    'use strict';

    var COOKIE_NAME = 'duvin_age_verified';

    // 1. Xử lý trang /under-18: đếm ngược MM:SS và tự động đưa về '/' khi hết thời gian khóa
    var under18Body = document.querySelector('body[data-under18-remaining]');
    if (under18Body) {
        var remainingSeconds = parseInt(under18Body.getAttribute('data-under18-remaining'), 10);
        var countdownEl = document.querySelector('[data-under18-countdown]');
        if (remainingSeconds > 0) {
            var endTime = Date.now() + remainingSeconds * 1000;
            var formatRemaining = function (sec) {
                var clamped = Math.max(0, sec);
                var mins = Math.floor(clamped / 60);
                var secs = clamped % 60;
                return (mins < 10 ? '0' : '') + mins + ':' + (secs < 10 ? '0' : '') + secs;
            };
            var timerId = null;
            var updateCountdown = function () {
                var left = Math.ceil((endTime - Date.now()) / 1000);
                if (countdownEl) {
                    countdownEl.textContent = formatRemaining(left);
                }
                if (left <= 0) {
                    if (timerId !== null) window.clearInterval(timerId);
                    window.location.href = '/';
                }
            };
            updateCountdown();
            timerId = window.setInterval(updateCountdown, 1000);
            window.setTimeout(function () {
                if (timerId !== null) window.clearInterval(timerId);
                window.location.href = '/';
            }, remainingSeconds * 1000 + 250);
        }
        return;
    }

    var overlay = document.getElementById('age-gate-overlay');

    // Không có overlay hoặc age gate bị tắt → thoát
    if (!overlay) return;
    var previousFocus = null;
    var backgroundElements = [];

    // Đọc số phút lưu cookie từ data attribute (default 7 ngày = 10080 phút)
    var cookieMinutes = parseInt(overlay.getAttribute('data-cookie-minutes'), 10) || 10080;

    /**
     * Đọc giá trị cookie theo tên.
     */
    function getCookie(name) {
        var match = document.cookie.match('(?:^|; )' + name + '=([^;]*)');
        return match ? decodeURIComponent(match[1]) : null;
    }

    /**
     * Ghi cookie với thời hạn tính bằng phút.
     */
    function setCookie(name, value, minutes) {
        var expires = new Date(Date.now() + minutes * 60 * 1000).toUTCString();
        document.cookie = name + '=' + encodeURIComponent(value) +
            '; expires=' + expires +
            '; path=/' +
            '; SameSite=Lax';
    }

    /**
     * Hiện modal và khoá cuộn trang.
     */
    function showModal() {
        previousFocus = document.activeElement;
        overlay.classList.add('is-active');
        document.body.classList.add('duvin-age-gate-open');
        document.body.style.overflow = 'hidden';
        backgroundElements = Array.from(document.body.children)
            .filter(function (element) { return element !== overlay && element.tagName !== 'SCRIPT'; })
            .map(function (element) { var wasInert = element.inert; element.inert = true; return [element, wasInert]; });
        var firstButton = overlay.querySelector('button');
        if (firstButton) firstButton.focus();
    }

    /**
     * Ẩn modal và khôi phục trang.
     */
    function hideModal() {
        overlay.classList.remove('is-active');
        document.body.classList.remove('duvin-age-gate-open');
        document.body.style.overflow = '';
        backgroundElements.forEach(function (entry) { entry[0].inert = entry[1]; });
        backgroundElements = [];
        if (previousFocus && typeof previousFocus.focus === 'function') previousFocus.focus();
    }

    overlay.addEventListener('keydown', function (event) {
        if (event.key !== 'Tab') return;
        var buttons = overlay.querySelectorAll('button:not([disabled])');
        if (!buttons.length) return;
        var first = buttons[0];
        var last = buttons[buttons.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    // Khởi tạo khi DOM sẵn sàng
    document.addEventListener('DOMContentLoaded', function () {
        // Đã xác nhận → thoát luôn
        if (getCookie(COOKIE_NAME) === '1') {
            return;
        }

        // Hiện modal
        showModal();

        // Nút "Đủ 18 tuổi"
        var confirmBtn = document.getElementById('age-gate-confirm');
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function () {
                setCookie(COOKIE_NAME, '1', cookieMinutes);
                hideModal();
            });
        }
    });
})();
