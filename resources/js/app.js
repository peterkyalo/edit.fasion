import './bootstrap';

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || window.EDIT?.csrf || '';

async function api(url, options = {}) {
    const res = await fetch(url, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrf(),
            ...(options.body && !(options.body instanceof FormData) ? { 'Content-Type': 'application/json' } : {}),
            ...(options.headers || {}),
        },
        ...options,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
        throw Object.assign(new Error(firstError || data.message || 'Request failed'), { data, status: res.status });
    }
    return data;
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
    }[ch]));
}

function toast(message, type = 'success') {
    const box = document.getElementById('toast-container') || document.body;
    const el = document.createElement('div');
    el.className = `px-4 py-3 text-xs font-bold uppercase tracking-wide shadow-lg ${type === 'error' ? 'bg-sale text-white' : 'bg-ink text-lime border-l-4 border-lime'}`;
    el.textContent = message;
    box.appendChild(el);
    setTimeout(() => el.remove(), 3200);
}

function updateBagBadge(count) {
    const badge = document.getElementById('bag-count');
    if (badge) { badge.textContent = count; badge.classList.remove('hidden'); }
    if (window.EDIT) window.EDIT.cartCount = count;
}

function updateWishlistBadge(count) {
    const badge = document.getElementById('wishlist-count');
    if (badge) { badge.textContent = count; badge.classList.toggle('hidden', count < 1); }
}

// ------------------------------------------------------------------
// Promo bar & mobile navigation
// ------------------------------------------------------------------
document.getElementById('promo-close')?.addEventListener('click', () => {
    document.getElementById('promo-bar')?.remove();
    document.getElementById('main-header')?.classList.remove('top-[30px]');
});

const mobileDrawer = document.getElementById('mobile-drawer');
document.getElementById('mobile-menu-btn')?.addEventListener('click', () => mobileDrawer?.classList.remove('hidden'));
mobileDrawer?.querySelectorAll('[data-close-drawer]').forEach(el => el.addEventListener('click', () => mobileDrawer.classList.add('hidden')));

document.getElementById('mobile-search-btn')?.addEventListener('click', () => {
    document.getElementById('mobile-search')?.classList.toggle('hidden');
    document.querySelector('#mobile-search input')?.focus();
});

// ------------------------------------------------------------------
// Mega menu
// ------------------------------------------------------------------
const mega = document.getElementById('mega-menu');
const megaCats = document.getElementById('mega-categories');
const megaBrands = document.getElementById('mega-brands');
const megaTitle = document.getElementById('mega-title');

function renderMega(gender) {
    if (!mega || !window.EDIT_NAV) return;
    megaTitle.textContent = gender === 'men' ? 'Shop Men' : 'Shop Women';
    const cats = window.EDIT_NAV[gender] || [];
    megaCats.innerHTML = cats.map(c => `<li><a href="${escapeHtml(c.url)}" class="hover:underline">${escapeHtml(c.name)}</a></li>`).join('');
    megaBrands.innerHTML = (window.EDIT_NAV.brands || []).map(b => `<li><a href="${escapeHtml(b.url)}" class="hover:underline">${escapeHtml(b.name)}</a></li>`).join('');
}

document.querySelectorAll('[data-mega]').forEach(link => {
    link.addEventListener('mouseenter', () => { renderMega(link.dataset.mega); mega?.classList.remove('hidden'); });
});
mega?.addEventListener('mouseleave', () => mega.classList.add('hidden'));
document.querySelectorAll('header nav a:not([data-mega])').forEach(a => a.addEventListener('mouseenter', () => mega?.classList.add('hidden')));

// ------------------------------------------------------------------
// Search autocomplete
// ------------------------------------------------------------------
const searchInput = document.getElementById('header-search');
const suggestions = document.getElementById('search-suggestions');
let searchTimer;
if (searchInput && suggestions) {
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        const q = searchInput.value.trim();
        if (q.length < 2) { suggestions.classList.add('hidden'); return; }
        searchTimer = setTimeout(async () => {
            try {
                const data = await api(`/api/search/suggest?q=${encodeURIComponent(q)}`);
                let html = '';
                if (data.terms?.length) {
                    html += `<div class="p-3 border-b border-hairline"><p class="text-[10px] font-black uppercase tracking-widest text-muted mb-2">Suggestions</p>` +
                        data.terms.map(t => `<a href="/search?q=${encodeURIComponent(t)}" class="block py-1 text-sm font-bold hover:underline">${escapeHtml(t)}</a>`).join('') + '</div>';
                }
                if (data.products?.length) {
                    html += `<div class="p-2">` + data.products.map(p => `
                        <a href="${escapeHtml(p.url)}" class="flex items-center gap-3 p-2 hover:bg-surface">
                            <img src="${escapeHtml(p.image)}" alt="" class="w-10 h-[52px] object-cover bg-surface shrink-0">
                            <div class="min-w-0 flex-1"><p class="text-[10px] font-black uppercase tracking-wide text-muted">${escapeHtml(p.brand)}</p>
                            <p class="text-xs truncate font-semibold">${escapeHtml(p.name)}</p>
                            <p class="text-xs font-bold ${p.on_sale ? 'text-sale' : ''}">${escapeHtml(p.price)}</p></div>
                        </a>`).join('') + '</div>';
                }
                if (!html) html = `<p class="p-4 text-xs text-muted">No matches for "${escapeHtml(q)}"</p>`;
                html += `<a href="/search?q=${encodeURIComponent(q)}" class="block bg-surface border-t border-hairline p-3 text-xs font-black uppercase tracking-wide text-center hover:bg-ink hover:text-white">See all results &rarr;</a>`;
                suggestions.innerHTML = html;
                suggestions.classList.remove('hidden');
            } catch { suggestions.classList.add('hidden'); }
        }, 220);
    });
    document.addEventListener('click', e => {
        if (!e.target.closest('#search-wrap')) suggestions.classList.add('hidden');
    });
}

// ------------------------------------------------------------------
// Cart drawer
// ------------------------------------------------------------------
function closeCartDrawer() {
    document.getElementById('cart-drawer-backdrop')?.classList.add('hidden');
    document.getElementById('cart-drawer-panel')?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function mountDrawer(html) {
    document.getElementById('cart-drawer-backdrop')?.remove();
    document.getElementById('cart-drawer-panel')?.remove();
    const temp = document.createElement('div');
    temp.innerHTML = html.trim();
    while (temp.firstElementChild) document.body.appendChild(temp.firstElementChild);
}

function openCartDrawer() {
    const backdrop = document.getElementById('cart-drawer-backdrop');
    const panel = document.getElementById('cart-drawer-panel');
    if (!panel) return;
    backdrop?.classList.remove('hidden');
    panel.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

document.addEventListener('click', e => {
    if (e.target.closest('[data-close-cart]')) closeCartDrawer();
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeCartDrawer(); closeQuickView(); closeSizeGuide(); closeAdminSidebar(); closeAdminModal(); }
});
document.getElementById('bag-toggle')?.addEventListener('click', openCartDrawer);

async function cartAction(url, method, body = null, message = null) {
    try {
        const data = await api(url, { method, body: body ? JSON.stringify(body) : undefined });
        updateBagBadge(data.count);
        if (document.getElementById('bag-summary')) { window.location.reload(); return data; }
        const panel = document.getElementById('cart-drawer-panel');
        const wasOpen = panel && !panel.classList.contains('hidden');
        if (data.drawer) {
            mountDrawer(data.drawer);
            if (wasOpen) openCartDrawer();
        }
        if (message) toast(message);
        return data;
    } catch (err) {
        toast(err.message || 'Something went wrong.', 'error');
        return null;
    }
}

document.addEventListener('click', async e => {
    const qtyBtn = e.target.closest('[data-cart-qty]');
    if (qtyBtn) {
        e.preventDefault();
        await cartAction(`/bag/items/${qtyBtn.dataset.cartQty}`, 'PATCH', { quantity: Number(qtyBtn.dataset.qty) });
        return;
    }
    const removeBtn = e.target.closest('[data-cart-remove]');
    if (removeBtn) {
        e.preventDefault();
        await cartAction(`/bag/items/${removeBtn.dataset.cartRemove}`, 'DELETE', null, 'Removed from your bag');
        return;
    }
    const quickAdd = e.target.closest('[data-quick-add]');
    if (quickAdd) {
        e.preventDefault();
        const data = await cartAction('/bag/add', 'POST', {
            product_id: Number(quickAdd.dataset.quickAdd), size: quickAdd.dataset.size, quantity: 1,
        }, 'Added to your bag');
        if (data) openCartDrawer();
        return;
    }
    const wishBtn = e.target.closest('[data-wishlist]');
    if (wishBtn) {
        e.preventDefault();
        try {
            const data = await api(`/wishlist/${wishBtn.dataset.wishlist}`, { method: 'POST' });
            updateWishlistBadge(data.count);
            document.querySelectorAll(`[data-wishlist="${wishBtn.dataset.wishlist}"]`).forEach(btn => {
                btn.classList.toggle('text-sale', data.saved);
                btn.querySelector('svg')?.setAttribute('fill', data.saved ? 'currentColor' : 'none');
            });
            toast(data.message);
        } catch { toast('Could not update saved items.', 'error'); }
        return;
    }
});

// Product page: size selection & add to bag
let selectedSize = null;
document.querySelectorAll('[data-select-size]').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('[data-select-size]').forEach(b => b.classList.remove('border-black', 'bg-black', 'text-white'));
        btn.classList.add('border-black', 'bg-black', 'text-white');
        selectedSize = btn.dataset.selectSize;
        document.getElementById('size-error')?.classList.add('hidden');
    });
});
document.getElementById('add-to-bag-btn')?.addEventListener('click', async e => {
    const btn = e.currentTarget;
    if (!selectedSize) {
        document.getElementById('size-error')?.classList.remove('hidden');
        return;
    }
    btn.disabled = true;
    const original = btn.textContent;
    btn.textContent = 'ADDING...';
    const data = await cartAction('/bag/add', 'POST', { product_id: Number(btn.dataset.productId), size: selectedSize, quantity: 1 }, 'Added to your bag');
    btn.disabled = false;
    btn.textContent = original;
    if (data) openCartDrawer();
});

// Coupon form (bag page + drawer)
async function submitCoupon(form) {
    const fd = new FormData(form);
    try {
        const code = String(fd.get('code') || '').trim().toUpperCase();
        const data = await api('/bag/coupon', { method: 'POST', body: JSON.stringify({ code }) });
        const codeInput = document.querySelector('#coupon-form input[name="code"]');
        if (codeInput && data.success) codeInput.value = code;
        if (data.summary) {
            const bag = document.getElementById('bag-summary');
            if (bag) bag.innerHTML = data.summary;
            const drawer = document.getElementById('cart-drawer-summary');
            if (drawer) drawer.innerHTML = data.summary + `<div class="mt-4 grid grid-cols-2 gap-2"><a href="/bag" class="btn-outline text-xs h-10">VIEW BAG</a><a href="/checkout" class="btn-bag text-xs h-10">CHECKOUT</a></div>`;
        }
        const msg = document.getElementById('coupon-message');
        if (msg) { msg.textContent = data.message; msg.className = 'text-xs mb-3 font-bold text-bag'; }
        else toast(data.message);
    } catch (err) {
        const msg = document.getElementById('coupon-message');
        if (msg) { msg.textContent = err.data?.message || 'Invalid code'; msg.className = 'text-xs mb-3 font-bold text-sale'; }
        else toast(err.data?.message || 'Invalid code', 'error');
    }
}
document.getElementById('coupon-form')?.addEventListener('submit', e => { e.preventDefault(); submitCoupon(e.currentTarget); });
document.addEventListener('click', async e => {
    const remove = e.target.closest('[data-remove-coupon]');
    if (!remove) return;
    e.preventDefault();
    try {
        const data = await api('/bag/coupon', { method: 'DELETE' });
        const codeInput = document.querySelector('#coupon-form input[name="code"]');
        if (codeInput) codeInput.value = '';
        if (data.summary) {
            const bag = document.getElementById('bag-summary');
            if (bag) bag.innerHTML = data.summary;
            const drawer = document.getElementById('cart-drawer-summary');
            if (drawer) drawer.innerHTML = data.summary + `<div class="mt-4 grid grid-cols-2 gap-2"><a href="/bag" class="btn-outline text-xs h-10">VIEW BAG</a><a href="/checkout" class="btn-bag text-xs h-10">CHECKOUT</a></div>`;
        }
        toast('Promo code removed');
    } catch { /* ignore */ }
});

// ------------------------------------------------------------------
// Quick view
// ------------------------------------------------------------------
const qvModal = document.getElementById('quick-view-modal');
function closeQuickView() { qvModal?.classList.add('hidden'); qvModal?.classList.remove('flex'); }
document.querySelectorAll('[data-close-quick-view]').forEach(el => el.addEventListener('click', closeQuickView));
document.querySelectorAll('[data-quick-view]').forEach(async btn => {
    btn.addEventListener('click', async () => {
        try {
            const p = await api(`/api/product/${encodeURIComponent(btn.dataset.quickView)}`);
            document.getElementById('qv-image').src = p.image;
            document.getElementById('qv-details').innerHTML = `
                <p class="text-xs font-black uppercase tracking-widest">${escapeHtml(p.brand)}</p>
                <h2 class="text-xl font-bold mt-1">${escapeHtml(p.name)}</h2>
                <p class="text-lg font-black mt-2 ${p.compare_at_price ? 'text-sale' : ''}">${escapeHtml(p.price)} ${p.compare_at_price ? `<span class="text-sm text-muted-alt line-through ml-2">${escapeHtml(p.compare_at_price)}</span>` : ''}</p>
                <p class="text-xs text-muted mt-2">${escapeHtml(p.description)}</p>
                <p class="text-xs font-bold uppercase mt-4 mb-2">Colour: <span class="font-normal normal-case">${escapeHtml(p.colour)}</span></p>
                <p class="text-xs font-bold uppercase mt-3 mb-2">Select Size</p>
                <div class="grid grid-cols-4 gap-2" id="qv-sizes">
                    ${p.variants.map(v => `<button type="button" data-qv-size="${escapeHtml(v.size)}" ${v.stock <= 0 ? 'disabled class="border border-hairline text-hairline line-through h-9 text-xs"' : 'class="border border-hairline hover:border-black h-9 text-xs font-bold" data-stock="${v.stock}"'}>${escapeHtml(v.size)}</button>`).join('')}
                </div>
                <p class="text-xs text-sale font-bold mt-2 hidden" id="qv-error">Select a size first.</p>
                <button type="button" id="qv-add" data-product-id="${p.id}" class="btn-bag w-full mt-5 text-xs">ADD TO BAG</button>
                <a href="${escapeHtml(p.url)}" class="text-center text-xs font-bold uppercase underline mt-3">View Full Details</a>`;
            qvModal.classList.remove('hidden'); qvModal.classList.add('flex');
            let qvSize = null;
            document.querySelectorAll('[data-qv-size]').forEach(s => s.addEventListener('click', () => {
                document.querySelectorAll('[data-qv-size]').forEach(x => x.classList.remove('border-black', 'bg-black', 'text-white'));
                s.classList.add('border-black', 'bg-black', 'text-white');
                qvSize = s.dataset.qvSize;
                document.getElementById('qv-error')?.classList.add('hidden');
            }));
            document.getElementById('qv-add')?.addEventListener('click', async () => {
                if (!qvSize) { document.getElementById('qv-error')?.classList.remove('hidden'); return; }
                const data = await cartAction('/bag/add', 'POST', { product_id: p.id, size: qvSize, quantity: 1 }, 'Added to your bag');
                if (data) { closeQuickView(); openCartDrawer(); }
            });
        } catch { toast('Could not load product preview.', 'error'); }
    });
});

// ------------------------------------------------------------------
// Product gallery & size guide
// ------------------------------------------------------------------
document.querySelectorAll('[data-gallery-src]').forEach(thumb => {
    thumb.addEventListener('click', () => {
        const main = document.getElementById('gallery-main');
        if (main) main.src = thumb.dataset.gallerySrc;
        document.querySelectorAll('[data-gallery-src]').forEach(t => t.classList.remove('border-black'));
        thumb.classList.add('border-black');
    });
});
const sizeGuide = document.getElementById('size-guide-modal');
function closeSizeGuide() { sizeGuide?.classList.add('hidden'); sizeGuide?.classList.remove('flex'); }
document.getElementById('size-guide-btn')?.addEventListener('click', () => { sizeGuide?.classList.remove('hidden'); sizeGuide?.classList.add('flex'); });
document.querySelectorAll('[data-close-size-guide]').forEach(el => el.addEventListener('click', closeSizeGuide));

// ------------------------------------------------------------------
// Catalog filters
// ------------------------------------------------------------------
document.getElementById('mobile-filter-btn')?.addEventListener('click', () => {
    document.getElementById('filter-panel')?.classList.toggle('hidden');
});
const filterForm = document.getElementById('filter-form');
if (filterForm) {
    const sort = document.getElementById('sort-select');
    sort?.addEventListener('change', () => filterForm.submit());
    filterForm.addEventListener('change', e => {
        if (e.target.type === 'checkbox' && e.target.name !== 'is_active') filterForm.submit();
    });
}

// Checkout delivery cost & total sync
const checkoutSummary = document.getElementById('checkout-summary');
if (checkoutSummary) {
    const symbol = window.EDIT_CURRENCY?.symbol || 'KSh ';
    const fmtMoney = n => `${symbol}${Number(n).toLocaleString('en-KE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    const updateDelivery = () => {
        const method = document.querySelector('input[name="delivery_method"]:checked')?.value || 'standard';
        const shipping = method === 'express'
            ? Number(checkoutSummary.dataset.expressShipping || 0)
            : Number(checkoutSummary.dataset.standardShipping || 0);
        const total = Math.max(0, Number(checkoutSummary.dataset.subtotal || 0) - Number(checkoutSummary.dataset.discount || 0) + shipping);
        const deliveryEl = checkoutSummary.querySelector('[data-summary-delivery]');
        const totalEl = checkoutSummary.querySelector('[data-summary-total]');
        if (deliveryEl) deliveryEl.textContent = shipping === 0 ? 'FREE' : fmtMoney(shipping);
        if (totalEl) totalEl.textContent = fmtMoney(total);
    };
    document.querySelectorAll('input[name="delivery_method"]').forEach(radio => radio.addEventListener('change', updateDelivery));
    updateDelivery();
}

// ------------------------------------------------------------------
// Admin: sidebar, flash, confirmation, generic modal form, chart
// ------------------------------------------------------------------
const adminSidebar = document.getElementById('admin-sidebar');
const adminBackdrop = document.getElementById('admin-sidebar-backdrop');
function closeAdminSidebar() { adminSidebar?.classList.add('-translate-x-full'); adminBackdrop?.classList.add('hidden'); }
document.getElementById('admin-menu-btn')?.addEventListener('click', () => {
    adminSidebar?.classList.remove('-translate-x-full');
    adminBackdrop?.classList.remove('hidden');
});
adminBackdrop?.addEventListener('click', closeAdminSidebar);
document.querySelectorAll('[data-dismiss-flash]').forEach(btn => btn.addEventListener('click', () => btn.closest('[data-flash]')?.remove()));

document.addEventListener('submit', e => {
    const form = e.target;
    const msg = form.dataset.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});

// Generic admin modal for Categories / Brands / Banners / Coupons
const adminModal = document.createElement('div');
adminModal.id = 'admin-modal';
adminModal.className = 'fixed inset-0 z-[100] hidden items-center justify-center p-4';
adminModal.innerHTML = `<div class="absolute inset-0 bg-black/60" data-modal-close></div>
    <div class="relative bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto admin-scroll">
        <div class="bg-ink text-white px-5 py-4 flex items-center justify-between">
            <h2 class="text-sm font-black uppercase tracking-widest" id="admin-modal-title">Edit</h2>
            <button type="button" class="text-2xl leading-none" data-modal-close>&times;</button>
        </div>
        <form id="admin-modal-form" class="p-5 space-y-4"></form>
    </div>`;
document.body.appendChild(adminModal);

function closeAdminModal() { adminModal.classList.add('hidden'); adminModal.classList.remove('flex'); }
adminModal.querySelectorAll('[data-modal-close]').forEach(el => el.addEventListener('click', closeAdminModal));

function modalField(f) {
    const name = escapeHtml(f.name);
    const label = `<label class="field-label">${escapeHtml(f.label)}${f.required ? ' *' : ''}</label>`;
    const val = escapeHtml(f.value ?? '');
    const req = f.required ? 'required' : '';
    let input = '';
    if (f.type === 'textarea') input = `<textarea name="${name}" rows="3" class="field h-auto py-2" ${req}>${val}</textarea>`;
    else if (f.type === 'select') input = `<select name="${name}" class="field" ${req}>` +
        Object.entries(f.options || {}).map(([k, v]) => `<option value="${escapeHtml(k)}" ${String(f.value ?? '') === String(k) ? 'selected' : ''}>${escapeHtml(v)}</option>`).join('') + '</select>';
    else if (f.type === 'checkbox') input = `<label class="flex items-center gap-2 text-sm font-bold cursor-pointer"><input type="checkbox" name="${name}" value="${escapeHtml(f.value ?? 1)}" ${f.checked ? 'checked' : ''} class="accent-black w-4 h-4"> Enabled</label>`;
    else if (f.type === 'file') input = `<input type="file" name="${name}" accept="image/jpeg,image/png,image/webp" class="field h-auto py-2 text-xs">`;
    else input = `<input type="${escapeHtml(f.type || 'text')}" name="${name}" value="${val}" ${f.step ? `step="${escapeHtml(f.step)}"` : ''} class="field" ${req}>`;
    return `<div>${f.type === 'checkbox' ? input : label + input}</div>`;
}

document.addEventListener('click', e => {
    const trigger = e.target.closest('[data-modal-form]');
    if (!trigger) return;
    let cfg;
    try { cfg = typeof trigger.dataset.modalForm === 'string' ? JSON.parse(trigger.dataset.modalForm) : trigger.dataset.modalForm; }
    catch { return; }
    document.getElementById('admin-modal-title').textContent = cfg.title || 'Edit';
    const form = document.getElementById('admin-modal-form');
    form.action = cfg.action || '';
    form.method = 'POST';
    form.enctype = 'multipart/form-data';
    form.innerHTML = (cfg.method && cfg.method !== 'POST' ? `<input type="hidden" name="_method" value="${escapeHtml(cfg.method)}">` : '') +
        `<input type="hidden" name="_token" value="${csrf()}">` +
        (cfg.fields || []).map(modalField).join('') +
        `<div class="flex gap-2 pt-2"><button type="submit" class="btn-bag flex-1 text-xs">SAVE</button>
         <button type="button" class="btn-outline text-xs" data-modal-close>Cancel</button></div>`;
    form.querySelectorAll('[data-modal-close]').forEach(b => b.addEventListener('click', closeAdminModal));
    adminModal.classList.remove('hidden');
    adminModal.classList.add('flex');
});

// Dashboard revenue canvas chart
const chartCanvas = document.getElementById('revenue-chart');
if (chartCanvas) {
    const data = JSON.parse(chartCanvas.dataset.chart || '[]');
    const ctx = chartCanvas.getContext('2d');
    function drawChart() {
        const rect = chartCanvas.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;
        chartCanvas.width = rect.width * dpr;
        chartCanvas.height = rect.height * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        const W = rect.width, H = rect.height;
        const pad = { top: 20, right: 10, bottom: 28, left: 10 };
        const cw = W - pad.left - pad.right, ch = H - pad.top - pad.bottom;
        ctx.clearRect(0, 0, W, H);
        const maxRev = Math.max(1, ...data.map(d => d.revenue)) * 1.15;
        const maxOrders = Math.max(1, ...data.map(d => d.orders)) * 1.25;
        const step = cw / Math.max(1, data.length);
        const barW = Math.max(2, step * 0.62);

        // Grid lines
        ctx.strokeStyle = '#eeeeee'; ctx.lineWidth = 1;
        for (let i = 0; i <= 4; i++) {
            const y = pad.top + (ch / 4) * i;
            ctx.beginPath(); ctx.moveTo(pad.left, y); ctx.lineTo(W - pad.right, y); ctx.stroke();
        }
        // Revenue bars
        data.forEach((d, i) => {
            const h = (d.revenue / maxRev) * ch;
            const x = pad.left + i * step + (step - barW) / 2;
            ctx.fillStyle = '#2d2d2d';
            ctx.fillRect(x, pad.top + ch - h, barW, h);
        });
        // Orders line
        ctx.beginPath();
        ctx.strokeStyle = '#018849'; ctx.lineWidth = 2;
        data.forEach((d, i) => {
            const x = pad.left + i * step + step / 2;
            const y = pad.top + ch - (d.orders / maxOrders) * ch;
            i === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
        });
        ctx.stroke();
        // X labels every 5 days
        ctx.fillStyle = '#858585'; ctx.font = '10px Jost, Arial, sans-serif'; ctx.textAlign = 'center';
        data.forEach((d, i) => {
            if (i % 5 === 0 || i === data.length - 1) {
                const x = pad.left + i * step + step / 2;
                ctx.fillText(d.label, x, H - 8);
            }
        });
    }
    drawChart();
    window.addEventListener('resize', drawChart);
}
