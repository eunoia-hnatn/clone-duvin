(function () {
    'use strict';

    function enhanceSelect(select) {
        if (!select || select.dataset.duvinSelectInit === '1') {
            return;
        }
        if (select.options.length <= 1 && select.dataset.duvinSelectAllowSingle !== '1') {
            // Single non-interactive value: keep clean static label
            var span = document.createElement('span');
            span.className = 'duvin-select-static';
            span.textContent = select.options[0] ? select.options[0].textContent : '';
            select.classList.add('duvin-select-native');
            select.parentNode.insertBefore(span, select.nextSibling);
            select.dataset.duvinSelectInit = '1';
            return;
        }

        select.dataset.duvinSelectInit = '1';
        select.classList.add('duvin-select-native');

        var wrapper = document.createElement('div');
        wrapper.className = 'duvin-select';

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'duvin-select__trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        var label = document.createElement('span');
        label.className = 'duvin-select__label';
        trigger.appendChild(label);

        var arrow = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        arrow.setAttribute('class', 'duvin-select__chevron');
        arrow.setAttribute('viewBox', '0 0 16 16');
        arrow.setAttribute('width', '14');
        arrow.setAttribute('height', '14');
        arrow.setAttribute('aria-hidden', 'true');
        var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('d', 'M4 6l4 4 4-4');
        path.setAttribute('fill', 'none');
        path.setAttribute('stroke', 'currentColor');
        path.setAttribute('stroke-width', '1.4');
        path.setAttribute('stroke-linecap', 'square');
        arrow.appendChild(path);
        trigger.appendChild(arrow);

        var list = document.createElement('ul');
        list.className = 'duvin-select__menu';
        list.setAttribute('role', 'listbox');
        list.hidden = true;

        function sync() {
            var current = select.options[select.selectedIndex];
            label.textContent = current ? current.textContent : '';
            Array.prototype.forEach.call(list.children, function (item, idx) {
                var selected = idx === select.selectedIndex;
                item.classList.toggle('is-selected', selected);
                item.setAttribute('aria-selected', selected ? 'true' : 'false');
            });
        }

        function close() {
            wrapper.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            list.hidden = true;
        }

        function open() {
            document.querySelectorAll('.duvin-select.is-open').forEach(function (other) {
                if (other !== wrapper) {
                    other.classList.remove('is-open');
                    var btn = other.querySelector('.duvin-select__trigger');
                    var menu = other.querySelector('.duvin-select__menu');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                    if (menu) menu.hidden = true;
                }
            });
            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            list.hidden = false;
            var active = list.querySelector('.is-selected') || list.firstElementChild;
            if (active && typeof active.focus === 'function') {
                active.focus();
            }
        }

        Array.prototype.forEach.call(select.options, function (opt, index) {
            var li = document.createElement('li');
            li.className = 'duvin-select__option';
            li.setAttribute('role', 'option');
            li.setAttribute('tabindex', '-1');
            li.dataset.value = opt.value;
            li.textContent = opt.textContent;
            li.addEventListener('click', function () {
                if (select.selectedIndex !== index) {
                    select.selectedIndex = index;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }
                sync();
                close();
                trigger.focus();
            });
            li.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    close();
                    trigger.focus();
                } else if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    li.click();
                } else if (event.key === 'ArrowDown' && li.nextElementSibling) {
                    event.preventDefault();
                    li.nextElementSibling.focus();
                } else if (event.key === 'ArrowUp' && li.previousElementSibling) {
                    event.preventDefault();
                    li.previousElementSibling.focus();
                }
            });
            list.appendChild(li);
        });

        trigger.addEventListener('click', function () {
            if (wrapper.classList.contains('is-open')) {
                close();
            } else {
                open();
            }
        });

        trigger.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                open();
            }
        });

        select.addEventListener('change', sync);

        document.addEventListener('click', function (event) {
            if (!wrapper.contains(event.target)) {
                close();
            }
        });

        select.parentNode.insertBefore(wrapper, select.nextSibling);
        wrapper.appendChild(trigger);
        wrapper.appendChild(list);
        sync();
    }

    function init() {
        document.querySelectorAll('select[data-duvin-select], #vintage-select, #catalog-sort').forEach(enhanceSelect);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.DuvinSelect = { enhance: enhanceSelect, init: init };
})();

