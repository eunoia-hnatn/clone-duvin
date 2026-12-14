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
  const getProducts = () => productsPromise ??= fetch('/api/search-index.json').then(r => { if (!r.ok) throw new Error('search'); return r.json(); }).then(data => data.products || []);
  const text = (tag, content) => { const node = document.createElement(tag); node.textContent = content; return node; };
  fields.forEach(field => {
    const results = document.getElementById(field.getAttribute('aria-controls'));
    if (!results) return;
    let timer;
    const close = () => { results.hidden = true; results.replaceChildren(); field.setAttribute('aria-expanded', 'false'); };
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
            const link = text('a', 'Nhờ Duvin tìm chai'); link.href = field.dataset.consultUrl || '/san-pham'; link.target = '_blank'; link.rel = 'noopener';
            box.append(document.createElement('br'), link); results.append(box);
          } else {
            matches.forEach(({p}) => {
              const link = document.createElement('a'); link.className = 'duvin-search-item'; link.href = '/san-pham/' + encodeURIComponent(p.slug);
              const img = document.createElement('img'); img.src = p.image; img.alt = ''; img.loading = 'lazy';
              const body = document.createElement('span'); body.append(text('strong', p.name), text('small', [p.country, p.producer].filter(Boolean).join(' · ')));
              link.append(img, body); results.append(link);
            });
            const allLink = text('a', 'Xem tất cả kết quả cho "' + field.value.trim() + '"');
            allLink.className = 'duvin-search-message';
            allLink.href = '/san-pham?s=' + encodeURIComponent(field.value.trim());
            results.append(allLink);
          }
          results.hidden = false; field.setAttribute('aria-expanded', 'true');
        } catch (_) { close(); }
      }, 250);
    });
    field.addEventListener('keydown', event => { if (event.key === 'Escape') close(); if (event.key === 'ArrowDown' && !results.hidden) { const first = results.querySelector('a'); if (first) { event.preventDefault(); first.focus(); } } });
    field.closest('form')?.addEventListener('submit', event => { if (!field.value.trim()) event.preventDefault(); });
    document.addEventListener('click', event => { if (!field.closest('form')?.contains(event.target)) close(); });
  });
})();
