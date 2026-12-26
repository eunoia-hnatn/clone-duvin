(function () {
    'use strict';

    var REGION_ID = 'duvin-toast-region';
    var MAX_VISIBLE = 3;
    var DEFAULT_DURATION = 3500;
    var VALID_TYPES = {
        info: true,
        success: true,
        warning: true,
        error: true
    };

    function getRegion() {
        var region = document.getElementById(REGION_ID);
        if (region) {
            return region;
        }
        if (!document.body) {
            return null;
        }
        region = document.createElement('div');
        region.id = REGION_ID;
        region.className = 'duvin-toast-region';
        region.setAttribute('aria-live', 'polite');
        region.setAttribute('aria-atomic', 'false');
        document.body.appendChild(region);
        return region;
    }

    function dismissToast(toast) {
        if (!toast || toast.dataset.closing === '1') {
            return;
        }
        toast.dataset.closing = '1';
        toast.classList.remove('is-visible');
        toast.classList.add('is-leaving');
        window.setTimeout(function () {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 220);
    }

    function show(message, optionsOrType) {
        var text = String(message || '').trim();
        if (!text) {
            return null;
        }

        var options = {};
        if (typeof optionsOrType === 'string') {
            options.type = optionsOrType;
        } else if (optionsOrType && typeof optionsOrType === 'object') {
            options = optionsOrType;
        }

        var type = VALID_TYPES[options.type] ? options.type : 'info';
        var duration = typeof options.duration === 'number' ? options.duration : DEFAULT_DURATION;
        var title = options.title ? String(options.title).trim() : '';

        var region = getRegion();
        if (!region) {
            return null;
        }

        while (region.children.length >= MAX_VISIBLE) {
            dismissToast(region.firstElementChild);
            if (region.children.length >= MAX_VISIBLE && region.firstElementChild) {
                region.removeChild(region.firstElementChild);
            }
        }

        var toast = document.createElement('div');
        toast.className = 'duvin-toast duvin-toast--' + type;
        toast.setAttribute('role', type === 'error' || type === 'warning' ? 'alert' : 'status');

        var body = document.createElement('div');
        body.className = 'duvin-toast__body';

        if (title) {
            var heading = document.createElement('div');
            heading.className = 'duvin-toast__title';
            heading.textContent = title;
            body.appendChild(heading);
        }

        var msgEl = document.createElement('div');
        msgEl.className = 'duvin-toast__message';
        msgEl.textContent = text;
        body.appendChild(msgEl);

        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'duvin-toast__close';
        closeBtn.setAttribute('aria-label', 'Đóng thông báo');
        closeBtn.textContent = '×';
        closeBtn.addEventListener('click', function () {
            dismissToast(toast);
        });

        toast.appendChild(body);
        toast.appendChild(closeBtn);
        region.appendChild(toast);

        window.requestAnimationFrame(function () {
            toast.classList.add('is-visible');
        });

        if (duration > 0) {
            window.setTimeout(function () {
                dismissToast(toast);
            }, duration);
        }

        return toast;
    }

    window.DuvinToast = {
        show: show,
        info: function (message, options) {
            var opts = Object.assign({}, options || {}, { type: 'info' });
            return show(message, opts);
        },
        success: function (message, options) {
            var opts = Object.assign({}, options || {}, { type: 'success' });
            return show(message, opts);
        },
        warning: function (message, options) {
            var opts = Object.assign({}, options || {}, { type: 'warning' });
            return show(message, opts);
        },
        error: function (message, options) {
            var opts = Object.assign({}, options || {}, { type: 'error' });
            return show(message, opts);
        }
    };
})();

