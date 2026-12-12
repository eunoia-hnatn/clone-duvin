(() => {
  const fields = document.querySelectorAll('.search-field[aria-controls]');
  if (!fields.length) return;
  let productsPromise;
  const normalize = value => (value || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd').replace(/Đ/g, 'D').toLowerCase();
  const near = (word, target) => {
    if (target.includes(word)) return true;
    if (Math.abs(word.length - target.length) > 1 || word.length < 4) return false;
    let i = 0, j = 0, edits = 0;
    while (i < word.length && j < target.length) {
      if (word[i] === target[j]) { i++; j++; continue; }
      if (++edits > 1) return false;
      if (word.length > target.length) i++; else if (target.length > word.length) j++; else { i++; j++; }
    }
    return edits + (word.length - i) + (target.length - j) <= 1;
  };
  const getProducts = () => (productsPromise ??= fetch('/api/search-index.json')
    .then(r => { if (!r.ok) throw new Error('search'); return r.json(); })
    .then(data => data.products || [])
    .catch(err => {
      productsPromise = undefined;
      throw err;
    }));
  const text = (tag, content) => { const node = document.createElement(tag); node.textContent = content; return node; };
  fields.forEach((field, fieldIndex) => {
    const results = document.getElementById(field.getAttribute('aria-controls'));
    if (!results) return;
    let timer;
    const close = () => {
      results.hidden = true;
      results.replaceChildren();
      field.setAttribute('aria-expanded', 'false');
      field.removeAttribute('aria-activedescendant');
    };
    const getItems = () => Array.from(results.querySelectorAll('a'));
    const focusItem = (items, idx) => {
      const target = items[idx];
      if (!target) return;
      target.focus();
      if (target.id) field.setAttribute('aria-activedescendant', target.id);
    };
    field.addEventListener('input', () => {
      clearTimeout(timer);
      const query = normalize(field.value.trim());
      if (!query) { close(); return; }
      timer = setTimeout(async () => {
        try {
          const products = await getProducts();
          if (query !== normalize(field.value.trim())) return;
          const matches = products.map(p => ({ p, search: normalize([p.name, p.sku, p.type, p.country, p.producer].join(' ')) }))
            .filter(x => x.search.includes(query) || query.split(/\s+/).every(word => x.search.split(/[^a-z0-9]+/).some(target => near(word, target))))
            .slice(0, 6);
          results.replaceChildren();
          if (!matches.length) {
            const box = text('div', 'Không tìm thấy chai phù hợp.'); box.className = 'duvin-search-message';
            const link = text('a', 'Nhờ Duvin tìm chai');
            link.id = `duvin-search-empty-${fieldIndex}`;
            link.setAttribute('role', 'option');
            link.href = field.dataset.consultUrl || '/san-pham'; link.target = '_blank'; link.rel = 'noopener';
            box.append(document.createElement('br'), link); results.append(box);
          } else matches.forEach(({p}, itemIndex) => {
            const link = document.createElement('a');
            link.className = 'duvin-search-item';
            link.id = `duvin-search-opt-${fieldIndex}-${itemIndex}`;
            link.setAttribute('role', 'option');
            link.href = '/san-pham/' + encodeURIComponent(p.slug);
            const makeFallbackThumb = () => {
              const thumb = document.createElement('span');
              thumb.className = 'duvin-search-item__thumb-fallback';
              thumb.setAttribute('aria-hidden', 'true');
              thumb.textContent = 'DUVIN';
              return thumb;
            };
            if (p.image) {
              const img = document.createElement('img');
              img.src = p.image;
              img.alt = '';
              img.loading = 'lazy';
              img.addEventListener('error', () => img.replaceWith(makeFallbackThumb()), { once: true });
              link.append(img);
            } else {
              link.append(makeFallbackThumb());
            }
            const body = document.createElement('span'); body.append(text('strong', p.name), text('small', [p.country, p.producer].filter(Boolean).join(' · ')));
            link.append(body); results.append(link);
          });
          results.hidden = false; field.setAttribute('aria-expanded', 'true');
        } catch (_) { close(); }
      }, 250);
    });
    field.addEventListener('keydown', event => {
      if (event.key === 'Escape') { close(); return; }
      if (results.hidden) return;
      const items = getItems();
      if (!items.length) return;
      if (event.key === 'ArrowDown') { event.preventDefault(); focusItem(items, 0); }
      else if (event.key === 'ArrowUp') { event.preventDefault(); focusItem(items, items.length - 1); }
    });
    results.addEventListener('keydown', event => {
      const items = getItems();
      if (!items.length) return;
      const currentIdx = items.indexOf(document.activeElement);
      if (event.key === 'ArrowDown') {
        event.preventDefault();
        focusItem(items, currentIdx < items.length - 1 ? currentIdx + 1 : 0);
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        if (currentIdx <= 0) {
          field.removeAttribute('aria-activedescendant');
          field.focus();
        } else {
          focusItem(items, currentIdx - 1);
        }
      } else if (event.key === 'Home') {
        event.preventDefault();
        focusItem(items, 0);
      } else if (event.key === 'End') {
        event.preventDefault();
        focusItem(items, items.length - 1);
      } else if (event.key === 'Escape') {
        event.preventDefault();
        close();
        field.focus();
      }
    });
    field.closest('form')?.addEventListener('submit', event => { if (!field.value.trim()) event.preventDefault(); });
    document.addEventListener('click', event => { if (!field.closest('form')?.contains(event.target)) close(); });
  });
})();
