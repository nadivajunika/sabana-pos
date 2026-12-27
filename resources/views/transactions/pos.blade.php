@extends('layouts.app')
@section('title', 'Kasir / Transaksi')
@section('heading', 'Kasir / Transaksi')

@section('content')
    <div class="pos-layout">
        <div class="pos-products">
            <div class="pos-toolbar">
                <input id="productSearch" type="search" placeholder="Cari produk menu Sabana...">
                <select id="categoryFilter" aria-label="Filter kategori">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cat-pills" id="categoryPills">
                <button type="button" class="cat-pill active" data-category="">Semua</button>
                @foreach($categories as $c)
                    <button type="button" class="cat-pill" data-category="{{ $c->id }}">{{ $c->name }}</button>
                @endforeach
            </div>

            <div class="product-grid" id="productGrid">
                @forelse($products as $p)
                    <button
                        type="button"
                        class="product-card"
                        data-id="{{ $p->id }}"
                        data-name="{{ $p->name }}"
                        data-price="{{ (float) $p->price }}"
                        data-stock="{{ $p->stock }}"
                        data-category="{{ $p->category_id }}"
                        data-category-name="{{ $p->category->name ?? '' }}"
                        data-image="{{ $p->image_url ?? '' }}"
                        @disabled($p->stock <= 0)
                    >
                        <span class="pos-qty-badge" id="badge-{{ $p->id }}">0x</span>
                        @include('partials.product-thumb', ['product' => $p, 'size' => 'pos'])
                        <b title="{{ $p->name }}">{{ $p->name }}</b>
                        <span class="pos-price">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                        <div class="pos-meta">
                            <span id="stockLabel-{{ $p->id }}">
                                {{ $p->stock > 0 ? 'Stok: ' . $p->stock : 'Stok Habis' }}
                            </span>
                        </div>
                        @if($p->stock > 0)
                            <span class="pos-add-btn" aria-hidden="true">＋</span>
                        @endif
                    </button>
                @empty
                    <div class="panel empty" style="grid-column: 1 / -1;">
                        Belum ada produk aktif tersedia.
                    </div>
                @endforelse
            </div>
        </div>

        <aside class="cart-panel">
            <div class="cart-header">
                <div>
                    <h3>Keranjang Transaksi</h3>
                    <small id="cartCount">0 item dipilih</small>
                </div>
                <button type="button" class="clear-btn" onclick="clearCart()" title="Kosongkan keranjang" aria-label="Kosongkan keranjang">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                </button>
            </div>

            <div class="cart-body">
                <div id="posErrorAlert" class="alert error" style="display:none;margin-bottom:12px;"></div>

                <div id="cartItems" class="cart-items">
                    <div class="empty">Belum ada produk dipilih. Klik menu di sebelah kiri.</div>
                </div>

                <form method="POST" action="{{ route('transactions.store') }}" id="checkoutForm">
                    @csrf
                    <div id="hiddenItems"></div>

                    <div class="cart-summary">
                        <div>
                            <span>Subtotal</span>
                            <b id="subtotalText">Rp 0</b>
                        </div>
                        <div style="align-items:center;">
                            <span>Diskon (Rp)</span>
                            <input
                                type="number"
                                min="0"
                                step="500"
                                name="discount"
                                id="discountInput"
                                value="0"
                                style="width:110px;min-height:32px;padding:4px 8px;text-align:right;font-weight:700;"
                            >
                        </div>
                        <div class="grand-total">
                            <span>Total</span>
                            <strong id="totalText">Rp 0</strong>
                        </div>
                    </div>

                    <label>Metode Pembayaran</label>
                    <input type="hidden" name="payment_method" id="paymentMethod" value="cash">
                    <div class="payment-toggle">
                        <button type="button" class="pay-option active" data-method="cash">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                            Tunai
                        </button>
                        <button type="button" class="pay-option" data-method="qris">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM20 14v3M14 20h6"/></svg>
                            QRIS
                        </button>
                    </div>

                    <div id="cashPaymentWrap">
                        <label for="paidAmount">Pembayaran (Rp)</label>
                        <input type="number" min="0" name="paid_amount" id="paidAmount" value="0" required>

                        <div class="quick-cash">
                            <button type="button" onclick="setExactCash()">Uang Pas</button>
                            <button type="button" onclick="setQuickCash(20000)">20rb</button>
                            <button type="button" onclick="setQuickCash(50000)">50rb</button>
                            <button type="button" onclick="setQuickCash(100000)">100rb</button>
                        </div>
                    </div>

                    <div id="qrisInfoWrap" style="display:none;margin-top:10px;padding:10px 12px;border-radius:9px;background:#fafbfc;border:1px solid var(--line);font-size:12px;color:var(--ink-soft);">
                        Pembayaran <b>QRIS</b> otomatis menggunakan nominal pas sesuai total tagihan.
                    </div>

                    <div class="change-row">
                        <span>Kembalian</span>
                        <b id="changeText">Rp 0</b>
                    </div>

                    <button class="btn primary full" type="submit" id="payButton" disabled>
                        Proses Pembayaran
                    </button>
                </form>
            </div>
        </aside>
    </div>

    <div class="modal-backdrop" id="successModal" role="dialog" aria-modal="true" aria-labelledby="successModalTitle">
        <div class="modal-card">
            <div class="success-check">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 id="successModalTitle">Transaksi Berhasil!</h2>
            <p class="muted">No. Transaksi: <b id="modalInvoice">-</b></p>

            <div class="modal-meta">
                <div><span>Metode</span><b id="modalMethod">-</b></div>
                <div><span>Total Belanja</span><b id="modalTotal">Rp 0</b></div>
                <div><span>Kembalian</span><b id="modalChange" class="text-success">Rp 0</b></div>
            </div>

            <div class="modal-actions">
                <a href="#" id="modalReceiptLink" class="btn secondary">Lihat Struk</a>
                <button type="button" class="btn primary" onclick="closeSuccessModal()">Selesai</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
const fmt = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
let cart = {};

const grid = document.getElementById('productGrid');
const cartItemsEl = document.getElementById('cartItems');
const paidAmountEl = document.getElementById('paidAmount');
const discountInputEl = document.getElementById('discountInput');
const paymentMethodEl = document.getElementById('paymentMethod');
const payButtonEl = document.getElementById('payButton');
const posErrorEl = document.getElementById('posErrorAlert');

function showPosError(msg) {
    posErrorEl.textContent = msg;
    posErrorEl.style.display = msg ? 'flex' : 'none';
}

function getTotals() {
    const entries = Object.values(cart);
    const subtotal = entries.reduce((sum, item) => sum + item.price * item.qty, 0);
    const rawDiscount = Math.max(0, Number(discountInputEl.value) || 0);
    const discount = Math.min(rawDiscount, subtotal);
    const total = Math.max(0, subtotal - discount);
    return { entries, subtotal, discount, total };
}

function thumbHtml(item) {
    if (item.image) {
        return `<div class="product-visual sm has-photo"><img src="${item.image}" alt="${item.name}"></div>`;
    }
    return `<div class="product-visual sm is-placeholder"><div class="placeholder-icon food"><svg viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="10" fill="#FDE2B8" stroke="#CF2028" stroke-width="1.8"/></svg></div></div>`;
}

function syncCardBadges() {
    document.querySelectorAll('.product-card').forEach(card => {
        const id = card.dataset.id;
        const inCart = cart[id];
        const badge = document.getElementById(`badge-${id}`);
        card.classList.toggle('in-cart', Boolean(inCart));
        if (badge) {
            badge.textContent = inCart ? `${inCart.qty}x` : '0x';
        }
    });
}

function renderCart() {
    showPosError('');
    const { entries, subtotal, total } = getTotals();

    cartItemsEl.innerHTML = '';
    if (!entries.length) {
        cartItemsEl.innerHTML = '<div class="empty">Belum ada produk dipilih. Klik menu di sebelah kiri.</div>';
    } else {
        entries.forEach(item => {
            const row = document.createElement('div');
            row.className = 'cart-line';
            row.innerHTML = `
                ${thumbHtml(item)}
                <div class="cart-info">
                    <b title="${item.name}">${item.name}</b>
                    <small>${fmt(item.price)} · stok ${item.stock}</small>
                    <div class="qty">
                        <button type="button" data-act="minus" data-id="${item.id}" aria-label="Kurangi">−</button>
                        <b>${item.qty}</b>
                        <button type="button" data-act="plus" data-id="${item.id}" aria-label="Tambah">+</button>
                    </div>
                </div>
                <strong>${fmt(item.price * item.qty)}</strong>
            `;
            cartItemsEl.appendChild(row);
        });
    }

    document.getElementById('subtotalText').textContent = fmt(subtotal);
    document.getElementById('totalText').textContent = fmt(total);
    document.getElementById('cartCount').textContent = entries.reduce((sum, item) => sum + item.qty, 0) + ' item dipilih';
    payButtonEl.disabled = !entries.length;

    document.getElementById('hiddenItems').innerHTML = entries
        .map(item => `<input type="hidden" name="items[${item.id}][id]" value="${item.id}"><input type="hidden" name="items[${item.id}][quantity]" value="${item.qty}">`)
        .join('');

    if (paymentMethodEl.value === 'qris') {
        paidAmountEl.value = total;
    }

    syncCardBadges();
    updateChange();
}

function updateChange() {
    const { total } = getTotals();
    const paid = Number(paidAmountEl.value) || 0;
    document.getElementById('changeText').textContent = fmt(Math.max(0, paid - total));
}

function clearCart() {
    cart = {};
    discountInputEl.value = 0;
    paidAmountEl.value = 0;
    renderCart();
}

function setExactCash() {
    const { total } = getTotals();
    paidAmountEl.value = total;
    updateChange();
}

function setQuickCash(amount) {
    paidAmountEl.value = amount;
    updateChange();
}

grid.addEventListener('click', e => {
    const card = e.target.closest('.product-card');
    if (!card || card.disabled) return;
    const id = card.dataset.id;
    const stock = Number(card.dataset.stock);
    if (stock <= 0) return;

    if (cart[id]) {
        if (cart[id].qty < stock) {
            cart[id].qty++;
        } else {
            showPosError(`Stok ${card.dataset.name} hanya tersisa ${stock}.`);
            return;
        }
    } else {
        cart[id] = {
            id,
            name: card.dataset.name,
            price: Number(card.dataset.price),
            stock,
            image: card.dataset.image,
            qty: 1,
        };
    }
    renderCart();
});

cartItemsEl.addEventListener('click', e => {
    const btn = e.target.closest('button[data-act]');
    if (!btn) return;
    const id = btn.dataset.id;
    const item = cart[id];
    if (!item) return;

    if (btn.dataset.act === 'plus') {
        if (item.qty < item.stock) item.qty++;
    } else if (btn.dataset.act === 'minus') {
        item.qty--;
        if (item.qty <= 0) delete cart[id];
    }
    renderCart();
});

document.querySelectorAll('.pay-option').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.pay-option').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const method = btn.dataset.method;
        paymentMethodEl.value = method;

        const isQris = method === 'qris';
        document.getElementById('cashPaymentWrap').style.display = isQris ? 'none' : 'block';
        document.getElementById('qrisInfoWrap').style.display = isQris ? 'block' : 'none';
        if (isQris) {
            paidAmountEl.value = getTotals().total;
        }
        updateChange();
    });
});

paidAmountEl.addEventListener('input', updateChange);
discountInputEl.addEventListener('input', renderCart);

const searchInput = document.getElementById('productSearch');
const categorySelect = document.getElementById('categoryFilter');
const categoryPills = document.getElementById('categoryPills');

function filterProducts() {
    const q = searchInput.value.trim().toLowerCase();
    const cat = categorySelect.value;
    document.querySelectorAll('.product-card').forEach(card => {
        const matchText = card.dataset.name.toLowerCase().includes(q) || card.dataset.categoryName.toLowerCase().includes(q);
        const matchCat = !cat || card.dataset.category === cat;
        card.style.display = (matchText && matchCat) ? '' : 'none';
    });
}

searchInput.addEventListener('input', filterProducts);
categorySelect.addEventListener('change', () => {
    const val = categorySelect.value;
    categoryPills.querySelectorAll('.cat-pill').forEach(p => p.classList.toggle('active', p.dataset.category === val));
    filterProducts();
});
categoryPills.addEventListener('click', e => {
    const pill = e.target.closest('.cat-pill');
    if (!pill) return;
    const val = pill.dataset.category;
    categorySelect.value = val;
    categoryPills.querySelectorAll('.cat-pill').forEach(p => p.classList.toggle('active', p === pill));
    filterProducts();
});

function closeSuccessModal() {
    document.getElementById('successModal').classList.remove('show');
}

document.getElementById('checkoutForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const { entries, total } = getTotals();
    if (!entries.length) {
        showPosError('Pilih minimal satu produk terlebih dahulu.');
        return;
    }

    if (paymentMethodEl.value === 'cash' && Number(paidAmountEl.value) < total) {
        showPosError('Nominal pembayaran kurang dari total belanja.');
        paidAmountEl.focus();
        return;
    }

    payButtonEl.disabled = true;
    const origText = payButtonEl.textContent;
    payButtonEl.textContent = 'Memproses...';

    try {
        const resp = await fetch(this.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: new FormData(this),
        });
        const data = await resp.json();

        if (!resp.ok) {
            showPosError(data.message || 'Gagal memproses transaksi.');
            return;
        }

        // Update local card stock immediately
        entries.forEach(item => {
            const card = document.querySelector(`.product-card[data-id="${item.id}"]`);
            if (card) {
                const newStock = Math.max(0, Number(card.dataset.stock) - item.qty);
                card.dataset.stock = newStock;
                const stockLabel = document.getElementById(`stockLabel-${item.id}`);
                if (stockLabel) {
                    stockLabel.textContent = newStock > 0 ? `Stok: ${newStock}` : 'Stok Habis';
                }
                if (newStock <= 0) {
                    card.disabled = true;
                }
            }
        });

        document.getElementById('modalInvoice').textContent = data.sale.invoice_number;
        document.getElementById('modalMethod').textContent = data.sale.payment_method.toUpperCase();
        document.getElementById('modalTotal').textContent = fmt(data.sale.total);
        document.getElementById('modalChange').textContent = fmt(data.sale.change_amount);
        document.getElementById('modalReceiptLink').href = data.sale.receipt_url;

        clearCart();
        document.getElementById('successModal').classList.add('show');
    } catch (err) {
        showPosError('Terjadi gangguan jaringan saat menyimpan transaksi.');
    } finally {
        payButtonEl.textContent = origText;
        payButtonEl.disabled = !Object.keys(cart).length;
    }
});
</script>
@endpush
