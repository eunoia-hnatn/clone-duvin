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
  form.addEventListener('change', () => {
    if (window.matchMedia('(min-width: 850px)').matches) form.requestSubmit();
  });
  document.getElementById('catalog-sort')?.addEventListener('change', event => {
    const url = new URL(location.href);
    if (event.target.value === 'name') url.searchParams.set('sort', 'name');
    else url.searchParams.delete('sort');
    location.assign(url);
  });
})();
