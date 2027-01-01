(() => {
  const form = document.getElementById('catalog-filter-form');
  if (!form) return;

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

  const sidebar = document.getElementById('shop-sidebar');
  const backdrop = document.querySelector('.catalog-filter-backdrop');
  const opener = document.querySelector('[data-filter-open]');
  if (!sidebar || !backdrop || !opener) return;
  const dismiss = sidebar.querySelector('[data-filter-close]');
  const reset = sidebar.querySelector('.catalog-filter-reset');
  if (!dismiss || !reset) return;
  const mobile = window.matchMedia('(max-width: 849px)');
  const background = [];

  const close = () => {
    if (!sidebar.classList.contains('is-open')) return;

    sidebar.classList.remove('is-open');
    sidebar.inert = mobile.matches;
    sidebar.removeAttribute('role');
    sidebar.removeAttribute('aria-modal');
    backdrop.hidden = true;
    opener.setAttribute('aria-expanded', 'false');
    background.forEach(element => { element.inert = false; });
    background.length = 0;

    if (mobile.matches) {
      opener.focus();
    } else if (!sidebar.contains(document.activeElement) || document.activeElement === dismiss) {
      (sidebar.querySelector('summary') ?? form.querySelector('[type="submit"]')).focus();
    }
  };

  opener.addEventListener('click', () => {
    if (!mobile.matches || sidebar.classList.contains('is-open')) return;

    // Keep the drawer and its clickable backdrop active while the page is modal.
    for (let branch = sidebar; branch !== document.body; branch = branch.parentElement) {
      for (const sibling of branch.parentElement.children) {
        if (sibling !== branch && sibling !== backdrop && sibling instanceof HTMLElement && !sibling.inert) {
          sibling.inert = true;
          background.push(sibling);
        }
      }
    }
    sidebar.classList.add('is-open');
    sidebar.inert = false;
    sidebar.setAttribute('role', 'dialog');
    sidebar.setAttribute('aria-modal', 'true');
    backdrop.hidden = false;
    opener.setAttribute('aria-expanded', 'true');
    dismiss.focus();
  });
  dismiss.addEventListener('click', close);
  backdrop.addEventListener('click', close);
  mobile.addEventListener('change', () => {
    const hadFocus = sidebar.contains(document.activeElement);
    if (!mobile.matches) close();
    sidebar.inert = mobile.matches && !sidebar.classList.contains('is-open');
    if (sidebar.inert && hadFocus) opener.focus();
  });
  sidebar.inert = mobile.matches;
  sidebar.addEventListener('keydown', event => {
    if (!sidebar.classList.contains('is-open')) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      close();
    } else if (event.key === 'Tab') {
      const edge = event.shiftKey ? dismiss : reset;
      if (document.activeElement === edge) {
        event.preventDefault();
        (event.shiftKey ? reset : dismiss).focus();
      }
    }
  });
})();
