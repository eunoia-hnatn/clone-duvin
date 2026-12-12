(() => {
  const form = document.getElementById('catalog-filter-form');
  if (!form) return;
  const sidebar = document.getElementById('shop-sidebar');
  const backdrop = document.querySelector('.catalog-filter-backdrop');
  const opener = document.querySelector('[data-filter-open]');
  const notifyOverlay = () => document.dispatchEvent(new Event('duvin:overlay-change'));
  const isMobileDrawerOpen = () => !!(sidebar && sidebar.classList.contains('is-open'));

  const getFocusable = () => {
    if (!sidebar) return [];
    return Array.from(sidebar.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'))
      .filter((el) => !el.closest('[hidden]'));
  };

  const close = ({ restoreFocus = true } = {}) => {
    if (!sidebar) return;
    const wasOpen = sidebar.classList.contains('is-open');
    sidebar.classList.remove('is-open');
    if (backdrop) backdrop.hidden = true;
    document.body.style.overflow = '';
    opener?.setAttribute('aria-expanded', 'false');
    notifyOverlay();
    if (wasOpen && restoreFocus) opener?.focus();
  };

  opener?.addEventListener('click', () => {
    if (!sidebar) return;
    sidebar.classList.add('is-open');
    if (backdrop) backdrop.hidden = false;
    document.body.style.overflow = 'hidden';
    opener.setAttribute('aria-expanded', 'true');
    notifyOverlay();
    sidebar.querySelector('[data-filter-close]')?.focus();
  });

  document.querySelectorAll('[data-filter-close]').forEach(button => button.addEventListener('click', () => close()));

  document.addEventListener('keydown', event => {
    if (!isMobileDrawerOpen()) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      close();
      return;
    }
    if (event.key === 'Tab') {
      const focusable = getFocusable();
      if (!focusable.length) return;
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    }
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth >= 850 && isMobileDrawerOpen()) {
      close({ restoreFocus: false });
    }
  });

  // Desktop auto-submits on filter change; Mobile Drawer batches selections until "Áp dụng bộ lọc" submit.
  form.addEventListener('change', () => {
    if (isMobileDrawerOpen() || window.innerWidth < 850) return;
    form.requestSubmit();
  });

  form.addEventListener('submit', () => {
    if (isMobileDrawerOpen()) {
      close({ restoreFocus: false });
    }
  });

  document.getElementById('catalog-sort')?.addEventListener('change', event => {
    const url = new URL(location.href);
    if (event.target.value === 'name') url.searchParams.set('sort', 'name');
    else url.searchParams.delete('sort');
    location.assign(url);
  });
})();
