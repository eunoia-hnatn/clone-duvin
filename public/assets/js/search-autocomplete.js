(() => {
  const fields = document.querySelectorAll('.search-field[aria-controls]');
  if (!fields.length) return;

  let productsPromise;

      const normalize = value => (value || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .toLowerCase()
        .trim();

      const compact = value => value.replace(/[^a-z0-9]+/g, '');
      const tokenize = value => value.split(/[^a-z0-9]+/).filter(Boolean);

      const editDistance = (a, b, maxDist) => {
        if (Math.abs(a.length - b.length) > maxDist) return maxDist + 1;
        let prev = Array.from({ length: b.length + 1 }, (_, j) => j);
        for (let i = 1; i <= a.length; i++) {
          const curr = [i];
          let rowMin = i;
          for (let j = 1; j <= b.length; j++) {
            const cost = a[i - 1] === b[j - 1] ? 0 : 1;
            const val = Math.min(prev[j] + 1, curr[j - 1] + 1, prev[j - 1] + cost);
            curr.push(val);
            if (val < rowMin) rowMin = val;
          }
          if (rowMin > maxDist) return maxDist + 1;
          prev = curr;
        }
        return prev[b.length];
      };

      const lcsLength = (a, b) => {
        let prev = new Array(b.length + 1).fill(0);
        for (let i = 1; i <= a.length; i++) {
          const curr = new Array(b.length + 1).fill(0);
          for (let j = 1; j <= b.length; j++) {
            curr[j] = a[i - 1] === b[j - 1] ? prev[j - 1] + 1 : Math.max(prev[j], curr[j - 1]);
          }
          prev = curr;
        }
        return prev[b.length];
      };

      const wordMatchesToken = (word, token) => {
        if (token === word) return 4;
        if (token.startsWith(word)) return 3;
        if (token.includes(word)) return 2;
        if (word.length >= 4) {
          const maxErr = word.length >= 6 ? 2 : 1;
          if (editDistance(word, token, maxErr) <= maxErr) return 1.5;
        }
        if (word.length >= 5 && token.length > word.length) {
          if (editDistance(word, token.slice(0, word.length), 1) <= 1) return 1.2;
        }
        return 0;
      };

      const scoreText = (rawText, query, words, queryCompact, weight) => {
        const norm = normalize(rawText);
        if (!norm) return 0;
        if (norm === query) return weight * 12;
        if (norm.startsWith(query)) return weight * 10;
        if (norm.includes(query)) return weight * 7;

        const normCompact = compact(norm);
        if (queryCompact.length >= 3 && normCompact.includes(queryCompact)) return weight * 6;

        const tokens = tokenize(norm);
        if (tokens.length === 0) return 0;

        let wordScoreSum = 0;
        let allMatched = true;
        for (const word of words) {
          let best = 0;
          for (const token of tokens) {
            const s = wordMatchesToken(word, token);
            if (s > best) best = s;
          }
          if (best === 0) {
            allMatched = false;
            break;
          }
          wordScoreSum += best;
        }
        if (allMatched && words.length > 0) {
          return weight * (wordScoreSum / words.length) * 1.5;
        }

        // Algorithmic ordered-subsequence fallback (e.g. "sa vinh" -> "savinh" vs "sauvignon")
        if (queryCompact.length >= 4) {
          const minLcs = Math.ceil(queryCompact.length * 0.75);
          for (const token of tokens) {
            if (token.length >= queryCompact.length && token[0] === queryCompact[0]) {
              const lcs = lcsLength(queryCompact, token);
              if (lcs >= minLcs) {
                return weight * 1.5 * (lcs / queryCompact.length);
              }
            }
          }
        }

        return 0;
      };

      const scoreProduct = (p, query, words, queryCompact) => {
        const weightedFields = [
          [p.sku, 12],
          [p.name, 10],
          [p.grape, 7],
          [p.region, 6],
          [p.producer, 5],
          [p.type, 4],
          [p.country, 3],
        ];
        let total = 0;
        for (const [val, weight] of weightedFields) {
          total += scoreText(val, query, words, queryCompact, weight);
        }
        if (total === 0) {
          const combined = [p.name, p.sku, p.grape, p.region, p.producer, p.type, p.country].filter(Boolean).join(' ');
          total = scoreText(combined, query, words, queryCompact, 2);
        }
        return total;
      };

      const getProducts = () => productsPromise ??= fetch('/api/search-index.json')
        .then(r => { if (!r.ok) throw new Error('search'); return r.json(); })
        .then(data => data.products || []);

      const text = (tag, content) => {
        const node = document.createElement(tag);
        node.textContent = content;
        return node;
      };

      fields.forEach(field => {
        const results = document.getElementById(field.getAttribute('aria-controls'));
        if (!results) return;
        let timer;

        const close = () => {
          results.hidden = true;
          results.replaceChildren();
          field.setAttribute('aria-expanded', 'false');
        };

        field.addEventListener('input', () => {
          clearTimeout(timer);
          const query = normalize(field.value);
          if (!query) { close(); return; }

          timer = setTimeout(async () => {
            try {
              const products = await getProducts();
              if (query !== normalize(field.value)) return;

              const words = tokenize(query);
              const queryCompact = compact(query);
              const matches = products
                .map(p => ({ p, score: scoreProduct(p, query, words, queryCompact) }))
                .filter(x => x.score > 0)
                .sort((a, b) => b.score - a.score)
                .slice(0, 6);

              results.replaceChildren();
              if (!matches.length) {
                const box = text('div', 'Không tìm thấy chai phù hợp.');
                box.className = 'duvin-search-message';
                const link = text('a', 'Nhờ Duvin tìm chai này');
                link.href = field.dataset.consultUrl || '/san-pham';
                link.target = '_blank';
                link.rel = 'noopener';
                box.append(document.createElement('br'), link);
                results.append(box);
              } else {
                  matches.forEach(({ p }) => {
                    const link = document.createElement('a');
                    link.className = 'duvin-search-item';
                    link.href = '/san-pham/' + encodeURIComponent(p.slug);
                    const img = document.createElement('img');
                    img.src = p.image;
                    img.alt = '';
                    img.loading = 'lazy';
                    const body = document.createElement('span');
                    const meta = [p.country, p.region, p.grape, p.producer].filter(Boolean).slice(0, 3).join(' · ');
                    body.append(text('strong', p.name), text('small', meta));
                    link.append(img, body);
                    results.append(link);
                  });
                  const allLink = text('a', 'Xem tất cả kết quả cho "' + field.value.trim() + '"');
                  allLink.className = 'duvin-search-message';
                  allLink.href = '/san-pham?s=' + encodeURIComponent(field.value.trim());
                  results.append(allLink);
                }
              results.hidden = false;
              field.setAttribute('aria-expanded', 'true');
            } catch (_) {
              close();
            }
          }, 250);
        });

        field.addEventListener('keydown', event => {
          if (event.key === 'Escape') {
            close();
            return;
          }
          if (event.key === 'ArrowDown' && !results.hidden) {
            const first = results.querySelector('a');
            if (first) {
              event.preventDefault();
              first.focus();
            }
          }
        });

        results.addEventListener('keydown', event => {
          const items = Array.from(results.querySelectorAll('a'));
          const idx = items.indexOf(document.activeElement);
          if (event.key === 'Escape') {
            event.preventDefault();
            close();
            field.focus();
          } else if (event.key === 'ArrowDown' && idx >= 0 && idx < items.length - 1) {
            event.preventDefault();
            items[idx + 1].focus();
          } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            if (idx > 0) {
              items[idx - 1].focus();
            } else {
              field.focus();
            }
          }
        });

        field.closest('form')?.addEventListener('submit', event => {
          if (!field.value.trim()) event.preventDefault();
        });

        document.addEventListener('click', event => {
          if (!field.closest('form')?.contains(event.target)) close();
        });
      });
    }) ();
