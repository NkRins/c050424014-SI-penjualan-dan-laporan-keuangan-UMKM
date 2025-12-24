@extends('layout')

@section('title', 'Kasir (POS)')

@section('content')
<div class="flex h-[calc(100vh-220px)] space-x-6">
    <!-- Product Selection -->
    <div class="flex-1 space-y-6 overflow-y-auto pr-2">
        <div class="relative">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input 
                type="text" 
                id="searchProducts"
                placeholder="Cari produk atau scan barcode..."
                class="w-full pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
            />
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4" id="productsGrid">
            @forelse($products as $product)
                <button
                    type="button"
                    class="product-card bg-white p-4 rounded-2xl border border-slate-100 shadow-sm hover:border-blue-500 hover:shadow-md transition-all text-left group"
                    data-id="{{ $product->id_produk }}"
                    data-name="{{ $product->nama_produk }}"
                    data-price="{{ $product->harga }}"
                    data-stok="{{ $product->stok }}"
                >
                    <div class="bg-slate-100 h-32 rounded-xl mb-3 flex items-center justify-center text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-400 transition-colors">
                        <i class="fas fa-shopping-cart text-4xl"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 line-clamp-1">{{ $product->nama_produk }}</h4>
                    <p class="text-blue-600 font-bold mt-1">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-xs text-slate-400">Stok: {{ $product->stok }}</span>
                        <span class="text-xs bg-slate-100 px-2 py-0.5 rounded text-slate-600">ID: {{ $product->id_produk }}</span>
                    </div>
                </button>
            @empty
                <div class="col-span-full text-center py-8 text-slate-500">
                    Belum ada produk
                </div>
            @endforelse
        </div>
    </div>

    <!-- Cart & Checkout -->
    <div class="w-96 bg-white rounded-2xl border border-slate-100 shadow-xl flex flex-col">
        <form id="transactionForm" action="{{ route('pos.process') }}" method="POST" class="flex flex-col h-full">
            @csrf

            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-shopping-cart"></i> Keranjang Belanja
                </h3>
                <select 
                    name="id_pelanggan"
                    class="mt-4 w-full p-2 bg-slate-50 border border-slate-200 rounded-lg text-sm"
                >
                    @forelse($customers as $customer)
                        <option value="{{ $customer->id_pelanggan }}">{{ $customer->nama_pelanggan }}</option>
                    @empty
                        <option value="">Tidak ada pelanggan</option>
                    @endforelse
                </select>
            </div>

            <div class="flex-1 overflow-y-auto p-6 space-y-4" id="cartItems">
                <div class="text-center py-12 text-slate-400">
                    <i class="fas fa-shopping-cart text-6xl opacity-20 mb-4"></i>
                    <p>Keranjang masih kosong</p>
                </div>
            </div>

            <div class="p-6 bg-slate-50 rounded-b-2xl border-t border-slate-100 space-y-4">
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-slate-500">
                        <span>Subtotal</span>
                        <span id="subtotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>PPN (11%)</span>
                        <span id="tax">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold text-slate-800 border-t border-slate-200 pt-2">
                        <span>Total</span>
                        <span id="total">Rp 0</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="grid grid-cols-3 gap-2">
                        <button 
                            type="button"
                            class="payment-method flex flex-col items-center p-2 rounded-lg border bg-blue-600 text-white border-blue-600"
                            data-method="tunai"
                        >
                            <i class="fas fa-money-bill text-lg"></i>
                            <span class="text-[10px] font-bold">TUNAI</span>
                        </button>
                        <button 
                            type="button"
                            class="payment-method flex flex-col items-center p-2 rounded-lg border text-slate-500 border-slate-200"
                            data-method="transfer"
                        >
                            <i class="fas fa-credit-card text-lg"></i>
                            <span class="text-[10px] font-bold">TRANSFER</span>
                        </button>
                        <button 
                            type="button"
                            class="payment-method flex flex-col items-center p-2 rounded-lg border text-slate-500 border-slate-200"
                            data-method="qris"
                        >
                            <i class="fas fa-qrcode text-lg"></i>
                            <span class="text-[10px] font-bold">QRIS</span>
                        </button>
                    </div>

                    <input type="hidden" name="metode_pembayaran" id="methodInput" value="tunai">

                    <div id="cashSection" class="space-y-2">
                        <input 
                            type="number" 
                            name="jumlah_bayar"
                            id="jumlahBayar"
                            placeholder="Jumlah Bayar"
                            class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-right font-bold"
                        />
                        <div class="flex justify-between text-sm font-bold text-green-600">
                            <span>Kembalian</span>
                            <span id="change">Rp 0</span>
                        </div>
                    </div>

                    <button 
                        type="submit"
                        disabled
                        id="processBtn"
                        class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 disabled:opacity-50 disabled:shadow-none transition-all active:scale-95"
                    >
                        Proses Transaksi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const cart = {};
const products = @json($products);

// Search products
document.getElementById('searchProducts').addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
        const name = card.dataset.name.toLowerCase();
        const id = card.dataset.id;
        card.style.display = name.includes(query) || id.includes(query) ? '' : 'none';
    });
});

// Add to cart
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', () => {
        const id = card.dataset.id;
        const name = card.dataset.name;
        const price = parseInt(card.dataset.price);
        
        if (cart[id]) {
            cart[id].qty += 1;
        } else {
            cart[id] = { id, name, price, qty: 1 };
        }
        updateCart();
    });
});

// Payment method selection
document.querySelectorAll('.payment-method').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        document.querySelectorAll('.payment-method').forEach(b => {
            b.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
            b.classList.add('text-slate-500', 'border-slate-200', 'bg-white');
        });
        btn.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
        btn.classList.remove('text-slate-500', 'border-slate-200', 'bg-white');
        document.getElementById('methodInput').value = btn.dataset.method;
        updateCart();
    });
});

// Update cart display
function updateCart() {
    const items = Object.values(cart);
    const subtotal = items.reduce((sum, item) => sum + (item.price * item.qty), 0);
    const tax = subtotal * 0.11;
    const total = subtotal + tax;
    
    const cartDiv = document.getElementById('cartItems');
    if (items.length === 0) {
        cartDiv.innerHTML = `<div class="text-center py-12 text-slate-400">
            <i class="fas fa-shopping-cart text-6xl opacity-20 mb-4"></i>
            <p>Keranjang masih kosong</p>
        </div>`;
    } else {
        cartDiv.innerHTML = items.map(item => `
            <div class="flex items-center space-x-3 group">
                <div class="flex-1">
                    <p class="text-sm font-bold text-slate-800 line-clamp-1">${item.name}</p>
                    <p class="text-xs text-slate-500">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button" onclick="updateQty(${item.id}, -1)" class="p-1 hover:bg-slate-100 rounded">
                        <i class="fas fa-minus"></i>
                    </button>
                    <span class="text-sm font-bold w-4 text-center">${item.qty}</span>
                    <button type="button" onclick="updateQty(${item.id}, 1)" class="p-1 hover:bg-slate-100 rounded">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <button type="button" onclick="removeItem(${item.id})" class="p-1 text-slate-300 hover:text-red-500">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `).join('');
    }

    document.getElementById('subtotal').textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
    document.getElementById('tax').textContent = `Rp ${Math.round(tax).toLocaleString('id-ID')}`;
    document.getElementById('total').textContent = `Rp ${Math.round(total).toLocaleString('id-ID')}`;

    const amountPaid = parseInt(document.getElementById('jumlahBayar')?.value || 0);
    const change = Math.max(0, amountPaid - total);
    document.getElementById('change').textContent = `Rp ${Math.round(change).toLocaleString('id-ID')}`;

    // Disable button if cart empty or amount paid is less than total
    const canProcess = items.length > 0 && amountPaid > 0 && amountPaid >= total;
    document.getElementById('processBtn').disabled = !canProcess;

    // Add items to form as JSON array
    const itemsInput = document.querySelector('input[name="items"]') || document.createElement('input');
    itemsInput.type = 'hidden';
    itemsInput.name = 'items';
    itemsInput.value = JSON.stringify(items.map(item => ({
        id_produk: item.id,
        jumlah: item.qty,
        harga_satuan: item.price,
        subtotal: item.price * item.qty
    })));
    if (!itemsInput.parentNode) {
        document.getElementById('transactionForm').appendChild(itemsInput);
    }
}

function updateQty(id, delta) {
    if (cart[id]) {
        cart[id].qty = Math.max(1, cart[id].qty + delta);
        updateCart();
    }
}

function removeItem(id) {
    delete cart[id];
    updateCart();
}

// Real-time change calculation
const jumlahBayarInput = document.getElementById('jumlahBayar');
if (jumlahBayarInput) {
    jumlahBayarInput.addEventListener('input', updateCart);
}

// Form submission
document.getElementById('transactionForm').addEventListener('submit', function(e) {
    const items = Object.values(cart);
    if (items.length === 0) {
        e.preventDefault();
        alert('Keranjang masih kosong!');
        return;
    }
    
    const total = Object.values(cart).reduce((sum, item) => sum + (item.price * item.qty), 0) * 1.11;
    const amountPaid = parseInt(document.getElementById('jumlahBayar').value || 0);
    
    if (amountPaid < total) {
        e.preventDefault();
        alert('Jumlah bayar kurang!');
        return;
    }
});
</script>
@endpush
@endsection
