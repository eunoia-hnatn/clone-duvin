/**
 * Duvin Product Detail Page (PDP) Interactions
 * Xử lý đổi niên vụ (Vintage Selector), đóng/mở chi tiết và sao chép link chia sẻ.
 */
(() => {
    'use strict';
    const dataEl = document.getElementById('vintages-data');
    let vintages = [];
    if (dataEl) {
        try {
            vintages = JSON.parse(dataEl.textContent || '[]');
        } catch (e) {
            console.error('Failed to parse vintages JSON data:', e);
        }
    }
    const root = document.getElementById('product-detail-view');
    const select = document.getElementById('vintage-select');

    const notify = (message, type = 'info') => {
        if (window.DuvinToast && typeof window.DuvinToast.show === 'function') {
            window.DuvinToast.show(message, type);
        }
    };

    const isNonEmpty = val => {
        const text = String(val ?? '').trim();
        return text !== '' && text !== '—';
    };

    const applyVintage = vintage => {
        if (!root || !vintage) return;
        root.dataset.productVintage = vintage.year;
        root.querySelectorAll('[data-product-vintage]').forEach(element => {
            element.dataset.productVintage = vintage.year;
        });
        root.querySelectorAll('[data-consult-channel]').forEach(element => {
            delete element.dataset.copyFallbackReady;
        });
        document.getElementById('copy-fallback')?.setAttribute('hidden', '');

        root.querySelectorAll('[data-vintage]').forEach(element => {
            const key = element.dataset.vintage;
            if (Object.prototype.hasOwnProperty.call(vintage, key)) {
                element.textContent = key === 'price' ? formatPrice(vintage[key]) : (vintage[key] || '');
            }
        });

        ['alcohol', 'grape', 'classification'].forEach(key => {
            const row = root.querySelector(`[data-attr-row="${key}"]`);
            if (row) {
                row.hidden = !isNonEmpty(vintage[key]);
            }
        });

        const tastingBlock = root.querySelector('[data-tasting-block]');
        if (tastingBlock) {
            let anyTaste = false;
            ['color', 'aroma', 'palate', 'finish'].forEach(key => {
                const item = tastingBlock.querySelector(`[data-taste-item="${key}"]`);
                const valid = isNonEmpty(vintage[key]);
                if (item) item.hidden = !valid;
                if (valid) anyTaste = true;
            });
            tastingBlock.hidden = !anyTaste;
        }

        if (window.history && typeof window.history.replaceState === 'function') {
            const nextUrl = new URL(window.location.href);
            if (vintage.year) {
                nextUrl.searchParams.set('vintage', vintage.year);
            } else {
                nextUrl.searchParams.delete('vintage');
            }
            window.history.replaceState(null, '', nextUrl.toString());
        }
    };

    // Vintage selector event handler
    const showPrice = root?.dataset.showPrice === '1';
    const formatPrice = value => (!showPrice || !value || Number(value) <= 0)
        ? 'Liên hệ tư vấn'
        : new Intl.NumberFormat('vi-VN').format(value) + '₫';

    if (root && select) {
        select.addEventListener('change', () => {
            const vintage = vintages.find(item => item.year === select.value);
            if (!vintage) return;
            applyVintage(vintage);
            const announcement = document.getElementById('vintage-announcement');
            if (announcement) {
                announcement.textContent = `Đã chọn niên vụ ${vintage.year}. Thông tin thuộc tính và hương vị đã được cập nhật.`;
            }
        });
    }

    const productUrl = () => {
        const url = new URL(window.location.origin + window.location.pathname);
        const currentVintage = root?.dataset.productVintage || '';
        if (currentVintage && currentVintage !== '—') {
            url.searchParams.set('vintage', currentVintage);
        }
        return url.toString();
    };
    const consultationText = () => [
        'Tôi muốn hỏi mua: ' + (root?.dataset.productName || ''),
        'SKU: ' + (root?.dataset.productSku || ''),
        'Niên vụ: ' + (root?.dataset.productVintage || ''),
        'Link sản phẩm: ' + productUrl()
    ].join('\n');
    const showCopyFallback = value => {
        const fallback = document.getElementById('copy-fallback');
        const field = document.getElementById('product-link');
        if (!fallback || !field) return;
        fallback.hidden = false;
        field.value = value;
        field.focus();
        field.select();
    };
    const copyText = async value => {
        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(value);
                return true;
            } catch (err) {}
        }
        const previousFocus = document.activeElement;
        const field = document.createElement('textarea');
        field.value = value;
        field.className = 'pdp-copy-temp';
        field.setAttribute('aria-label', 'Nội dung sao chép');
        document.body.appendChild(field);
        field.select();
        let copied = false;
        try { copied = document.execCommand('copy'); } catch (err) {}
        field.remove();
        previousFocus?.focus({ preventScroll: true });
        return copied;
    };

    document.getElementById('share-product')?.addEventListener('click', async () => {
        const value = productUrl();
        if (await copyText(value)) {
            document.getElementById('copy-fallback')?.setAttribute('hidden', '');
            notify('Đã sao chép liên kết', 'success');
        } else {
            showCopyFallback(value);
            notify('Vui lòng sao chép liên kết trong ô bên dưới.', 'warning');
        }
    });

    document.getElementById('copy-consultation')?.addEventListener('click', async () => {
        const value = consultationText();
        if (await copyText(value)) {
            document.getElementById('copy-fallback')?.setAttribute('hidden', '');
            notify('Đã sao chép thông tin hỏi mua.', 'success');
        } else {
            showCopyFallback(value);
            notify('Vui lòng sao chép thông tin hỏi mua trong ô đã chọn.', 'warning');
        }
    });

    document.querySelectorAll('[data-consult-channel]').forEach(link => {
        link.addEventListener('click', async event => {
            if (link.dataset.copyFallbackReady === '1') return;
            event.preventDefault();
            const destination = link.href;
            const value = consultationText();
            const copying = copyText(value);
            const tab = window.open('about:blank', '_blank');
            if (tab) tab.opener = null;
            const copied = await copying;
            if (copied) {
                document.getElementById('copy-fallback')?.setAttribute('hidden', '');
                notify('Đã sao chép thông tin. Hãy dán vào cuộc trò chuyện.', 'info');
                if (tab) tab.location.replace(destination);
                else window.location.assign(destination);
            } else {
                tab?.close();
                showCopyFallback(value);
                link.dataset.copyFallbackReady = '1';
                notify('Hãy sao chép nội dung trong ô, rồi bấm lại kênh tư vấn để dán.', 'warning');
            }
        });
    });
})();

