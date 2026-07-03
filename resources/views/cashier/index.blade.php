@extends('layouts.app')
@section('title', 'Kasir')

@section('content')

<h1 class="text-2xl font-bold text-slate-800 mb-4">💳 Halaman Kasir</h1>

<div class="flex gap-4" style="height: calc(100vh - 200px);">

    {{-- ============================================================ --}}
    {{-- SISI KIRI: Pencarian & Grid Produk                           --}}
    {{-- ============================================================ --}}
    <div class="flex-1 bg-white rounded-2xl shadow-sm border border-slate-100 flex flex-col overflow-hidden">

        {{-- Search Bar --}}
        <div class="p-4 border-b border-slate-100 bg-slate-50 rounded-t-2xl">
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">🔍</span>
                <input type="text" id="searchInput"
                       placeholder="Cari barang (nama / SKU / kategori)..."
                       class="w-full border border-slate-200 rounded-xl pl-9 pr-4 py-2.5 text-sm
                              focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition bg-white">
            </div>
        </div>

        {{-- Grid Produk (diisi oleh JavaScript) --}}
        <div id="productGrid" class="flex-1 overflow-y-auto p-4 grid grid-cols-2 md:grid-cols-3 gap-3 content-start">
            <div class="col-span-3 text-center py-16">
                <div class="text-4xl mb-3">🛍️</div>
                <p class="text-slate-400">Ketik untuk mencari produk...</p>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- SISI KANAN: Keranjang Belanja                                --}}
    {{-- ============================================================ --}}
    <div class="w-80 bg-white rounded-2xl shadow-sm border border-slate-100 flex flex-col overflow-hidden">

        {{-- Header Keranjang --}}
        <div class="p-4 border-b border-slate-100 bg-slate-50 rounded-t-2xl">
            <h2 class="font-bold text-slate-800 flex items-center gap-2">
                🛒 Keranjang Belanja
                <span id="cartBadge" class="hidden bg-blue-600 text-white text-xs font-bold px-2 py-0.5 rounded-full"></span>
            </h2>
        </div>

        {{-- Daftar Item Keranjang --}}
        <div id="cartItems" class="flex-1 overflow-y-auto p-3 space-y-2">
            <div id="emptyCartMsg" class="text-center py-12">
                <div class="text-3xl mb-2">🛒</div>
                <p class="text-slate-400 text-sm">Keranjang masih kosong</p>
            </div>
        </div>

        {{-- Panel Ringkasan & Bayar --}}
        <div class="p-4 border-t border-slate-100 space-y-3">

            {{-- Info Total --}}
            <div class="bg-blue-50 rounded-xl p-3 space-y-1.5">
                <div class="flex justify-between text-sm text-slate-600">
                    <span>Total Item:</span>
                    <span id="totalItems" class="font-semibold">0</span>
                </div>
                <div class="flex justify-between font-bold text-slate-800">
                    <span>TOTAL:</span>
                    <span id="totalPrice" class="text-blue-700 text-lg">Rp 0</span>
                </div>
            </div>

            {{-- Input Bayar --}}
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Uang yang Dibayar (Rp)</label>
                <input type="number" id="amountPaid" placeholder="Masukkan nominal..."
                       class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm outline-none
                              focus:ring-2 focus:ring-blue-500 transition"
                       oninput="updateChange()">
            </div>

            {{-- Kembalian --}}
            <div class="flex justify-between items-center bg-emerald-50 rounded-xl px-3 py-2.5">
                <span class="text-sm text-slate-600 font-medium">Kembalian:</span>
                <span id="changeAmount" class="font-bold text-emerald-600">Rp 0</span>
            </div>

            {{-- Tombol Checkout --}}
            <button id="checkoutBtn" onclick="processCheckout()"
                    class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold text-sm
                           hover:bg-blue-700 active:scale-95 transition shadow-sm
                           disabled:opacity-50 disabled:cursor-not-allowed">
                ✅ PROSES CHECKOUT
            </button>

            {{-- Tombol Kosongkan --}}
            <button onclick="clearCart()"
                    class="w-full bg-slate-100 text-slate-600 py-2 rounded-xl text-sm font-medium
                           hover:bg-slate-200 active:scale-95 transition">
                🗑️ Kosongkan Keranjang
            </button>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL SUKSES TRANSAKSI                                       --}}
{{-- ============================================================ --}}
<div id="successModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full text-center animate-bounce-once">
        <div class="text-6xl mb-3">🎉</div>
        <h3 class="text-2xl font-bold text-emerald-600 mb-1">Transaksi Berhasil!</h3>
        <p class="text-slate-400 text-sm mb-4">Struk pembelian</p>

        {{-- Struk --}}
        <div id="receiptContent" class="text-left bg-slate-50 border border-slate-100 rounded-2xl p-4 space-y-2 text-sm mb-5"></div>

        <button onclick="closeModal()"
                class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700
                       active:scale-95 transition w-full">
            ✅ Transaksi Baru
        </button>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ============================================================
// STATE
// ============================================================
let cart = []; // [{ id, name, price, qty, stock }]

// ============================================================
// PENCARIAN PRODUK (AJAX - Fetch API)
// ============================================================
let searchTimeout;

document.getElementById('searchInput').addEventListener('input', function () {
    // Debounce 300ms — tunggu user berhenti mengetik
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => searchProducts(this.value), 300);
});

async function searchProducts(query) {
    const grid = document.getElementById('productGrid');
    grid.innerHTML = `
        <div class="col-span-3 text-center py-16">
            <div class="text-2xl mb-2 animate-spin inline-block">⏳</div>
            <p class="text-slate-400 text-sm">Mencari produk...</p>
        </div>`;

    try {
        const res = await fetch(`/cashier/search?q=${encodeURIComponent(query)}`);
        if (!res.ok) throw new Error('Request gagal');
        const products = await res.json();

        if (products.length === 0) {
            grid.innerHTML = `
                <div class="col-span-3 text-center py-16">
                    <div class="text-4xl mb-2">🔍</div>
                    <p class="text-slate-400">Produk tidak ditemukan</p>
                </div>`;
            return;
        }

        // Render kartu produk
        grid.innerHTML = products.map(p => {
            const isLow = p.stock <= p.low_stock_threshold;
            const inCart = cart.find(i => i.id === p.id);
            const cartQty = inCart ? inCart.qty : 0;
            return `
            <div onclick="addToCart(${p.id}, '${escapeHtml(p.name)}', ${p.selling_price}, ${p.stock})"
                 class="border rounded-xl p-3 cursor-pointer transition select-none
                        hover:border-blue-400 hover:bg-blue-50 active:scale-95
                        ${inCart ? 'border-blue-300 bg-blue-50' : 'border-slate-200 bg-white'}">
                <div class="flex justify-between items-start mb-1">
                    <p class="font-semibold text-slate-800 text-sm leading-tight flex-1">${escapeHtml(p.name)}</p>
                    ${cartQty > 0 ? `<span class="bg-blue-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full ml-1">${cartQty}</span>` : ''}
                </div>
                <p class="text-xs text-slate-400">${escapeHtml(p.sku)}</p>
                ${p.category ? `<p class="text-xs text-blue-500 mt-0.5">${escapeHtml(p.category)}</p>` : ''}
                <p class="text-blue-600 font-bold mt-2 text-sm">Rp ${formatNum(p.selling_price)}</p>
                <p class="text-xs mt-1 ${isLow ? 'text-red-500 font-bold' : 'text-slate-400'}">
                    ${isLow ? '⚠️' : '✓'} Stok: ${p.stock}
                </p>
            </div>`;
        }).join('');
    } catch (e) {
        grid.innerHTML = `
            <div class="col-span-3 text-center py-16 text-red-400">
                <div class="text-3xl mb-2">⚠️</div>
                <p>Gagal memuat produk</p>
            </div>`;
    }
}

// ============================================================
// MANAJEMEN KERANJANG
// ============================================================

function addToCart(id, name, price, stock) {
    const existing = cart.find(item => item.id === id);
    if (existing) {
        if (existing.qty >= stock) {
            showToast(`Stok ${name} hanya tersisa ${stock}!`, 'error');
            return;
        }
        existing.qty++;
    } else {
        cart.push({ id, name, price, qty: 1, stock });
    }
    renderCart();
    // Refresh grid agar badge qty terupdate
    searchProducts(document.getElementById('searchInput').value);
}

function updateQty(id, delta) {
    const idx = cart.findIndex(i => i.id === id);
    if (idx === -1) return;
    cart[idx].qty += delta;
    if (cart[idx].qty <= 0) {
        cart.splice(idx, 1);
    }
    renderCart();
    searchProducts(document.getElementById('searchInput').value);
}

function removeItem(id) {
    cart = cart.filter(i => i.id !== id);
    renderCart();
    searchProducts(document.getElementById('searchInput').value);
}

function clearCart() {
    cart = [];
    document.getElementById('amountPaid').value = '';
    renderCart();
    searchProducts(document.getElementById('searchInput').value);
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const badge     = document.getElementById('cartBadge');
    const emptyMsg  = document.getElementById('emptyCartMsg');
    const totalItems = cart.reduce((s, i) => s + i.qty, 0);

    // Badge di header keranjang
    if (totalItems > 0) {
        badge.textContent = totalItems;
        badge.classList.remove('hidden');
    } else {
        badge.classList.add('hidden');
    }

    if (cart.length === 0) {
        container.innerHTML = `
            <div id="emptyCartMsg" class="text-center py-12">
                <div class="text-3xl mb-2">🛒</div>
                <p class="text-slate-400 text-sm">Keranjang masih kosong</p>
            </div>`;
        updateTotals();
        return;
    }

    container.innerHTML = cart.map(item => `
        <div class="flex items-center gap-2 bg-slate-50 border border-slate-100 rounded-xl p-2.5">
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-slate-800 leading-tight truncate">${escapeHtml(item.name)}</p>
                <p class="text-xs text-blue-600 font-medium mt-0.5">Rp ${formatNum(item.price)}</p>
                <p class="text-xs text-slate-400">Subtotal: Rp ${formatNum(item.price * item.qty)}</p>
            </div>
            <div class="flex items-center gap-1 shrink-0">
                <button onclick="updateQty(${item.id}, -1)"
                        class="w-6 h-6 bg-slate-200 rounded-lg text-xs font-bold hover:bg-slate-300 transition text-slate-700">
                    −
                </button>
                <span class="text-sm font-bold text-slate-800 w-6 text-center">${item.qty}</span>
                <button onclick="updateQty(${item.id}, 1)"
                        class="w-6 h-6 bg-blue-500 text-white rounded-lg text-xs font-bold hover:bg-blue-600 transition">
                    +
                </button>
            </div>
        </div>
    `).join('');

    updateTotals();
}

function updateTotals() {
    const total      = cart.reduce((s, i) => s + i.price * i.qty, 0);
    const totalItems = cart.reduce((s, i) => s + i.qty, 0);
    document.getElementById('totalPrice').textContent  = 'Rp ' + formatNum(total);
    document.getElementById('totalItems').textContent  = totalItems;
    updateChange();
}

function updateChange() {
    const paid   = parseInt(document.getElementById('amountPaid').value) || 0;
    const total  = cart.reduce((s, i) => s + i.price * i.qty, 0);
    const change = paid - total;
    const el     = document.getElementById('changeAmount');

    if (change < 0) {
        el.textContent = `- Rp ${formatNum(Math.abs(change))}`;
        el.className   = 'font-bold text-red-500';
    } else {
        el.textContent = `Rp ${formatNum(change)}`;
        el.className   = 'font-bold text-emerald-600';
    }
}

// ============================================================
// CHECKOUT — Fetch API POST ke /cashier/checkout
// ============================================================
async function processCheckout() {
    if (cart.length === 0) {
        showToast('Keranjang masih kosong!', 'error');
        return;
    }

    const amountPaid = parseInt(document.getElementById('amountPaid').value) || 0;
    const total      = cart.reduce((s, i) => s + i.price * i.qty, 0);

    if (amountPaid < total) {
        showToast('Uang yang dibayarkan kurang atau belum diisi!', 'error');
        return;
    }

    const btn = document.getElementById('checkoutBtn');
    btn.disabled    = true;
    btn.textContent = '⏳ Memproses...';

    try {
        const res = await fetch('/cashier/checkout', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                // CSRF Token wajib untuk POST request di Laravel
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                cart: cart.map(i => ({ id: i.id, qty: i.qty })),
                amount_paid: amountPaid,
            }),
        });

        const data = await res.json();

        if (data.success) {
            // Tampilkan struk di modal sukses
            document.getElementById('receiptContent').innerHTML = `
                <p class="font-bold text-center text-slate-700 border-b border-slate-200 pb-2 mb-2">
                    ${data.invoice_number}
                </p>
                <div class="flex justify-between">
                    <span class="text-slate-500">Total Belanja</span>
                    <span class="font-semibold">Rp ${formatNum(data.total_amount)}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Uang Bayar</span>
                    <span>Rp ${formatNum(data.amount_paid)}</span>
                </div>
                <div class="flex justify-between border-t border-slate-200 pt-2 mt-1">
                    <span class="text-emerald-600 font-semibold">Kembalian</span>
                    <span class="text-emerald-600 font-bold text-lg">Rp ${formatNum(data.change_amount)}</span>
                </div>`;

            // Tampilkan modal
            const modal = document.getElementById('successModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            clearCart();
        } else {
            showToast('❌ ' + data.message, 'error');
        }
    } catch (e) {
        showToast('Terjadi kesalahan jaringan. Coba lagi.', 'error');
    } finally {
        btn.disabled    = false;
        btn.textContent = '✅ PROSES CHECKOUT';
    }
}

function closeModal() {
    const modal = document.getElementById('successModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    searchProducts(document.getElementById('searchInput').value);
}

// ============================================================
// TOAST NOTIFIKASI
// ============================================================
function showToast(msg, type = 'info') {
    const toast = document.createElement('div');
    const colors = {
        error : 'bg-red-500 text-white',
        success: 'bg-emerald-500 text-white',
        info  : 'bg-blue-500 text-white',
    };
    toast.className = `fixed bottom-6 right-6 z-50 px-5 py-3 rounded-xl shadow-lg font-medium text-sm
                       ${colors[type] || colors.info} transition-all`;
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// ============================================================
// HELPERS
// ============================================================
function formatNum(n) {
    return new Intl.NumberFormat('id-ID').format(n);
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(str));
    return div.innerHTML;
}

// Muat semua produk saat halaman pertama kali dibuka
searchProducts('');
</script>
@endpush
