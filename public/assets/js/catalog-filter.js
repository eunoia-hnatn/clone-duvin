(() => {
  const form = document.getElementById('catalog-filter-form');
  if (!form) return;
  const sidebar = document.getElementById('shop-sidebar');
  const backdrop = document.querySelector('.catalog-filter-backdrop');
  const opener = document.querySelector('[data-filter-open]');
  const close = () => {
    const wasOpen = sidebar.classList.contains('is-open');
    sidebar.classList.remove('is-open');
    backdrop.hidden = true;
    opener?.setAttribute('aria-expanded', 'false');
    if (wasOpen) opener?.focus();
  };
  opener?.addEventListener('click', () => {
    sidebar.classList.add('is-open');
    backdrop.hidden = false;
    opener.setAttribute('aria-expanded', 'true');
    sidebar.querySelector('[data-filter-close]')?.focus();
  });
  document.querySelectorAll('[data-filter-close]').forEach(button => button.addEventListener('click', close));
  document.addEventListener('keydown', event => { if (event.key === 'Escape') close(); });

  const maxFilters = Number((form.dataset && form.dataset.maxFilters) || 3);
  form.addEventListener('change', event => {
    const target = event && event.target;
    if (!target || target.type !== 'checkbox') return;
    const checkedCount = form.querySelectorAll('input[type="checkbox"]:checked').length;
    if (checkedCount > maxFilters) {
      target.checked = false;
      window.DuvinToast?.warning('Chỉ lọc tối đa ' + maxFilters + ' tiêu chí');
    }
  });

  document.getElementById('catalog-sort')?.addEventListener('change', event => {
    const url = new URL(location.href);
    if (event.target.value === 'name') url.searchParams.set('sort', 'name');
    else url.searchParams.delete('sort');
    location.assign(url);
  });
})();
