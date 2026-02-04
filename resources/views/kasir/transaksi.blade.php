@extends('layouts.kasir')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

    :root {
        --primary: #795548;      /* Lighter Brown matches Admin Primary */
        --secondary: #5D4037;    /* Darker Brown matches Admin Navbar/Sidebar */
        --action: #A1887F;       /* Accent */
        --bg: #F4F4F4;           /* Body Background */
        --card: #FFFFFF;
        --border: #D7CCC8;       /* Softer Brown Border */
        --text: #3E2723;         /* Main Text */
        --primary-hover: #5D4037;
    }
    
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); }
    
    .kasir-root { min-height: 100vh; padding: 1rem; display: flex; flex-direction: column; gap: 1rem; }
    .kasir-header { 
        background: var(--card); border-radius: 16px; padding: 0.75rem 1.5rem; 
        display: flex; justify-content: space-between; align-items: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid var(--border);
    }
    .kasir-brand { font-size: 1.25rem; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 0.5rem; }
    
    .kasir-layout { display: grid; grid-template-columns: 280px 1fr 340px; gap: 1.25rem; height: calc(100vh - 100px); }
    
    .panel { background: var(--card); border-radius: 16px; border: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
    .panel-head { padding: 1.25rem; border-bottom: 1px solid var(--border); font-weight: 700; display: flex; justify-content: space-between; align-items: center; font-size: 1rem; }
    .panel-body { padding: 1rem; overflow-y: auto; flex: 1; }
    
    /* Category Nav */
    .cat-item { 
        display: flex; align-items: center; gap: 0.75rem; padding: 0.875rem 1rem; 
        border-radius: 12px; transition: all 0.2s; cursor: pointer; color: #6b7280; font-weight: 500;
        margin-bottom: 0.25rem;
    }
    .cat-item:hover { background: #EFEBE9; color: var(--primary); }
    .cat-item.active { background: var(--secondary); color: white; box-shadow: 0 4px 12px rgba(93, 64, 55, 0.3); }
    .cat-item i { font-size: 1.25rem; }

    /* Product Grid */
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1rem; }
    .product-card { 
        background: white; border: 1px solid var(--border); border-radius: 16px; 
        padding: 0.75rem; transition: all 0.2s; position: relative; cursor: pointer;
    }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); border-color: var(--action); }
    
    .prod-img { width: 100%; height: 120px; object-fit: cover; border-radius: 12px; margin-bottom: 0.75rem; background: #f3f4f6; }
    .prod-title { font-weight: 600; font-size: 0.95rem; margin-bottom: 0.25rem; line-height: 1.3; }
    .prod-price { color: var(--primary); font-weight: 700; font-size: 1rem; }
    .prod-stock { font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem; }
    
    .add-btn {
        position: absolute; bottom: 0.75rem; right: 0.75rem;
        width: 36px; height: 36px; border-radius: 10px;
        background: var(--bg); color: var(--primary); display: flex; align-items: center; justify-content: center;
        border: none; transition: 0.2s; box-shadow: inset 0 0 0 1px var(--border);
    }
    .product-card:hover .add-btn { background: var(--primary); color: white; }
    
    /* Cart */
    .cart-item { display: flex; gap: 0.75rem; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px dashed var(--border); }
    .cart-img { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; background: #f3f4f6; }
    .cart-ctrl { display: flex; align-items: center; gap: 8px; background: #F9F7F5; padding: 2px; border-radius: 8px; }
    .qty-btn { width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; border: none; background: white; border-radius: 6px; cursor: pointer; color: var(--primary); box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .qty-val { font-weight: 600; font-size: 0.9rem; min-width: 16px; text-align: center; }

    /* Summary */
    .summary-box { background: #FAFAFA; border-radius: 12px; padding: 1rem; margin-top: auto; border: 1px solid var(--border); }
    .sum-row { display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem; color: #4b5563; }
    .sum-total { font-weight: 800; color: var(--text); font-size: 1.1rem; border-top: 1px dashed #d1d5db; padding-top: 0.75rem; margin-top: 0.5rem; }
    
    .pay-btn { 
        width: 100%; background: var(--secondary); color: white; border: none; padding: 1rem; 
        border-radius: 12px; font-weight: 700; font-size: 1rem; margin-top: 1rem;
        cursor: pointer; box-shadow: 0 4px 12px rgba(93, 64, 55, 0.3); transition: 0.2s;
    }
    .pay-btn:hover { background: var(--primary); transform: translateY(-1px); }
    .pay-btn:disabled { background: #d1d5db; cursor: not-allowed; box-shadow: none; }

    /* Sold Out */
    .product-card.sold-out { opacity: 0.6; pointer-events: none; filter: grayscale(1); }
    .product-card.sold-out::after {
        content: 'HABIS'; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-10deg);
        background: #ef4444; color: white; padding: 4px 12px; border-radius: 6px; font-weight: 800; font-size: 0.8rem;
    }

    /* Bootstrap/Sneath Overrides */
    .text-primary { color: var(--primary) !important; }
    .bg-primary { background-color: var(--primary) !important; }
    
    .btn-primary { 
        background-color: var(--primary) !important; 
        border-color: var(--primary) !important; 
        color: #fff !important; 
    }
    .btn-primary:hover { 
        background-color: var(--secondary) !important; 
        border-color: var(--secondary) !important; 
    }

    .btn-outline-primary {
        color: var(--primary) !important;
        border-color: var(--primary) !important;
        background-color: transparent !important;
    }
    .btn-outline-primary:hover {
        background-color: var(--primary-hover) !important;
        color: #fff !important;
        border-color: var(--primary-hover) !important;
    }

    /* Radio/Checkbox buttons state */
    .btn-check:checked + .btn-outline-primary {
        background-color: var(--primary) !important;
        border-color: var(--primary) !important;
        color: #fff !important;
    }

    /* Page specific overrides */
    .kasir-brand { color: var(--secondary) !important; }
    
    @media (max-width: 1100px) { .kasir-layout { grid-template-columns: 80px 1fr 300px; } .cat-item span { display: none; } .cat-item { justify-content: center; } }
</style>

<div class="kasir-root">
	<div class="kasir-header">
		<div class="kasir-brand"><i class="bx bxs-coffee-bean"></i> Loka Coffee Space</div>
		<form id="logout-form" action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <a href="{{ route('kasir.orders.pending') }}" class="btn btn-sm btn-outline-primary me-2" style="padding:0.4rem 1rem; border-radius:8px; border-color: var(--primary); color: var(--primary);">
                <i class="bx bx-list-ul"></i> Pesanan Masuk
            </a>
            <button type="submit" class="btn btn-sm btn-outline-danger" style="padding:0.4rem 1rem; border-radius:8px;">
                <i class="bx bx-log-out"></i> Keluar
            </button>
        </form>
	</div>

	<div class="kasir-layout">
		<!-- Kategori -->
		<section class="panel">
			<div class="panel-head"><span><i class="bx bx-category me-2"></i> Kategori</span></div>
			<div class="panel-body">
				<div class="cat-item active" data-category="all"><i class="bx bx-grid-alt"></i> <span>Semua Produk</span></div>
				@foreach($kategoris as $kategori)
				<div class="cat-item" data-category="{{ $kategori->id }}">
                    @php
                        $cName = strtolower($kategori->nama);
                        $icon = 'bx-package'; // Default
                        if(Str::contains($cName, ['kopi', 'coffee'])) $icon = 'bxs-coffee-bean';
                        elseif(Str::contains($cName, ['minum', 'drink', 'beverage', 'es ', 'jus', 'teh', 'tea', 'latte', 'milk'])) $icon = 'bx-drink';
                        elseif(Str::contains($cName, ['makan', 'food', 'nasi', 'mie', 'ayam', 'soto', 'bakso', 'soup', 'rice'])) $icon = 'bx-restaurant';
                        elseif(Str::contains($cName, ['snack', 'cemilan', 'kue', 'roti', 'cake', 'dessert'])) $icon = 'bx-cookie';
                        elseif(Str::contains($cName, ['elektronik'])) $icon = 'bx-devices';
                        elseif(Str::contains($cName, ['pakaian', 'baju'])) $icon = 'bx-t-shirt';
                    @endphp
					<i class="bx {{ $icon }}"></i>
					<span>{{ $kategori->nama }}</span>
				</div>
				@endforeach
			</div>
		</section>

		<!-- Produk -->
		<section class="panel">
			<div class="panel-head">
                <span><i class="bx bx-store me-2"></i> Menu Produk</span>
                <input id="searchProduct" class="form-control form-control-sm" style="width:200px;" placeholder="Cari menu...">
            </div>
			<div class="panel-body" style="background: #F5F5F5;">
				<div class="product-grid" id="productGrid">
					@foreach($barangs as $barang)
					@php $isHabis = $barang->stok <= 0 || $barang->status == 'habis' || $barang->status == 'nonaktif'; @endphp
					<div class="product-card product-item {{ $isHabis ? 'sold-out' : '' }}" data-category="{{ $barang->kategori_id }}" data-name="{{ strtolower($barang->nama) }}">
						@if($barang->gambar)
							<img src="{{ asset('storage/barang/' . $barang->gambar) }}" class="prod-img" alt="{{ $barang->nama }}">
						@else
							<div class="prod-img d-flex align-items-center justify-content-center"><i class="bx bx-image text-muted" style="font-size: 2rem;"></i></div>
						@endif
						
                        <div class="prod-title">{{ $barang->nama }}</div>
                        <div class="d-flex justify-content-between align-items-end">
                            <div>
                                <div class="prod-price">Rp {{ number_format($barang->harga, 0, ',', '.') }}</div>
                                @if(!$isHabis)
                                    <div class="prod-stock"><i class="bx bx-box"></i> Stok: {{ $barang->stok }}</div>
                                @endif
                            </div>
                            @if(!$isHabis)
                            <button class="add-btn add-to-cart"
                                    data-id="{{ $barang->id }}"
                                    data-nama="{{ $barang->nama }}"
                                    data-harga="{{ $barang->harga }}"
                                    data-gambar="{{ $barang->gambar }}">
                                <i class="bx bx-plus"></i>
                            </button>
                            @endif
                        </div>
					</div>
					@endforeach
				</div>
			</div>
		</section>

		<!-- Order -->
		<section class="panel">
			<div class="panel-head">
				<span><i class="bx bx-cart me-2"></i> Pesanan Anda</span>
				<button class="btn btn-sm text-danger" id="resetCart"><i class="bx bx-trash"></i></button>
			</div>
			<div class="panel-body d-flex flex-column">
				<div id="cartItems" class="flex-grow-1">
					<div class="text-center text-muted py-5">
						<i class="bx bx-coffee" style="font-size: 3rem; opacity:0.3;"></i>
						<p class="mt-2 small">Belum ada menu yang dipilih</p>
					</div>
				</div>

				<div class="summary-box">
					<div class="sum-row">
						<span>Subtotal</span>
						<span id="subtotal">Rp 0</span>
					</div>
					<div class="d-flex justify-content-between mb-3 align-items-center">
						<span class="fw-bold">Total</span>
						<strong class="sum-total border-0 m-0 p-0 text-primary" style="font-size:1.4rem;" id="total">Rp 0</strong>
					</div>

                    <div class="mb-3">
                        <input type="text" class="form-control form-control-sm" id="customerName" placeholder="Nama Pelanggan (Opsional)">
                    </div>

                    <div class="mb-3">
                         <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="paymentMethod" id="cash" value="cash" checked autocomplete="off">
                            <label class="btn btn-outline-primary" for="cash"><i class="bx bx-money"></i> Tunai</label>

                            <input type="radio" class="btn-check" name="paymentMethod" id="online" value="online" autocomplete="off">
                            <label class="btn btn-outline-primary" for="online"><i class="bx bx-qr-scan"></i> QRIS</label>
                          </div>
                    </div>

					<div id="paymentDetails">
						<div class="input-group mb-2">
                            <span class="input-group-text bg-white">Rp</span>
                            <input type="text" class="form-control" id="paidAmount" placeholder="Nominal Bayar">
                        </div>
						<div class="d-flex justify-content-between small">
                            <span>Kembalian</span>
                            <span id="changeAmount" class="fw-bold">Rp 0</span>
                        </div>
					</div>

					<button class="pay-btn" id="completeOrder" disabled>
                        <i class="bx bx-check-circle me-1"></i> Proses Pesanan
                    </button>
				</div>
			</div>
		</section>
	</div>
</div>

<script>
let cart = [];
let products = @json($barangs);
const storageBase = `{{ asset('storage/barang') }}`;

const orderStoreUrl = `{{ route('kasir.orders.store') }}`;
const receiptUrlBase = `{{ url('kasir/orders') }}`;
const csrfToken = `{{ csrf_token() }}`;

function onlyDigitsToInt(value){
	const num = (value || '').toString().replace(/[^\d]/g, '');
	return num ? parseInt(num) : 0;
}

function formatIdr(value){
	return (value || 0).toLocaleString('id-ID');
}

document.querySelectorAll('.add-to-cart').forEach(button => {
	button.addEventListener('click', function() {
		const id = this.dataset.id;
		const nama = this.dataset.nama;
		const harga = parseInt(this.dataset.harga);
		const gambar = this.dataset.gambar;
		addToCart(id, nama, harga, gambar);
		updateCartDisplay();
	});
});

function getSelectedPaymentMethod() {
	const selected = document.querySelector('input[name="paymentMethod"]:checked');
	return selected ? selected.value : 'cash';
}

function togglePaymentDetails() {
	const method = getSelectedPaymentMethod();
	const details = document.getElementById('paymentDetails');
	if (method === 'online') {
		details.style.display = 'none';
		document.getElementById('paidAmount').value = '';
		document.getElementById('changeAmount').value = 'Rp 0';
		document.getElementById('changeAmount').classList.remove('text-success', 'text-danger');
	} else {
		details.style.display = 'block';
		updateChangeAmount();
	}
	refreshCompleteButton();
}

function addToCart(id, nama, harga, gambar) {
    const product = products.find(p => String(p.id) === String(id));
    const currentStock = product ? product.stok : 0;
	const existingItem = cart.find(item => String(item.id) === String(id));
    
    if (existingItem) {
        if (existingItem.quantity + 1 > currentStock) {
            alert('Stok tidak mencukupi!');
            return;
        }
		existingItem.quantity += 1;
	} else {
        if (1 > currentStock) {
            alert('Stok tidak mencukupi!');
            return;
        }
		cart.push({ id: String(id), nama, harga, gambar, quantity: 1 });
	}
}

function updateCartDisplay() {
	const cartContainer = document.getElementById('cartItems');
	const subtotalElement = document.getElementById('subtotal');
	const totalElement = document.getElementById('total');
	const completeButton = document.getElementById('completeOrder');

	if (cart.length === 0) {
		cartContainer.innerHTML = `
			<div class="text-center text-muted">
				<i class="bx bx-shopping-bag" style="font-size: 3rem;"></i>
				<p class="mt-2">Keranjang kosong</p>
			</div>
		`;
		subtotalElement.textContent = 'Rp 0';
		totalElement.textContent = 'Rp 0';
		completeButton.disabled = true;
		return;
	}

	let cartHTML = '';
	let subtotal = 0;

	cart.forEach(item => {
		const itemTotal = item.harga * item.quantity;
		subtotal += itemTotal;
		cartHTML += `
			<div class="cart-item align-items-center">
				${item.gambar ?
					`<img class="cart-img" src="${storageBase}/${item.gambar}" alt="${item.nama}">` :
					`<div class="cart-img d-flex align-items-center justify-content-center bg-light text-muted"><i class="bx bx-image"></i></div>`}
				
                <div class="flex-grow-1 px-2">
					<div class="fw-bold fs-6 text-dark">${item.nama}</div>
					<div class="text-muted small">Rp ${formatIdr(item.harga)}</div>
                    <div class="text-primary fs-7 fw-bold mt-1">Total: Rp ${formatIdr(itemTotal)}</div>
				</div>
                
                <div class="d-flex flex-column align-items-end gap-2">
                    <div class="cart-ctrl">
                        <button class="qty-btn" onclick="updateQuantity('${item.id}', -1)"><i class="bx bx-minus"></i></button>
                        <span class="qty-val text-dark">${item.quantity}</span>
                        <button class="qty-btn" onclick="updateQuantity('${item.id}', 1)"><i class="bx bx-plus"></i></button>
                    </div>
                    <button class="btn btn-sm p-0 text-danger" onclick="removeFromCart('${item.id}')">
                        <small><i class="bx bx-trash me-1"></i>Hapus</small>
                    </button>
                </div>
			</div>
		`;
	});

	cartContainer.innerHTML = cartHTML;
	subtotalElement.textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
	totalElement.textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
	refreshCompleteButton();
	updateChangeAmount();
}

function refreshCompleteButton() {
	const completeButton = document.getElementById('completeOrder');
	const method = getSelectedPaymentMethod();
	const total = cart.reduce((sum, item) => sum + (item.harga * item.quantity), 0);
	if (cart.length === 0) { completeButton.disabled = true; return; }
	if (method === 'online') completeButton.disabled = false; else {
		const paid = onlyDigitsToInt(document.getElementById('paidAmount').value);
		completeButton.disabled = paid < total;
	}
}

function updateQuantity(id, change) {
	const item = cart.find(item => String(item.id) === String(id));
    const product = products.find(p => String(p.id) === String(id));
    const currentStock = product ? product.stok : 0;

	if (item) {
        if (change > 0 && item.quantity + change > currentStock) {
            alert('Stok tidak mencukupi!');
            return;
        }

		item.quantity += change;
		if (item.quantity <= 0) cart = cart.filter(item => String(item.id) !== String(id));
		updateCartDisplay();
	}
}

function removeFromCart(id) { cart = cart.filter(item => String(item.id) !== String(id)); updateCartDisplay(); }

document.getElementById('resetCart').addEventListener('click', function() { cart = []; updateCartDisplay(); });

const paidInput = document.getElementById('paidAmount');
paidInput.addEventListener('input', function(){
	const raw = onlyDigitsToInt(this.value);
	this.value = raw ? formatIdr(raw) : '';
	updateChangeAmount();
	refreshCompleteButton();
});

Array.from(document.querySelectorAll('input[name="paymentMethod"]')).forEach(radio => { radio.addEventListener('change', function() { togglePaymentDetails(); }); });

togglePaymentDetails();

function updateChangeAmount() {
	if (getSelectedPaymentMethod() === 'online') return;
	const paid = onlyDigitsToInt(document.getElementById('paidAmount').value);
	const total = cart.reduce((sum, item) => sum + (item.harga * item.quantity), 0);
	const change = paid - total;
	const el = document.getElementById('changeAmount');
	el.textContent = change >= 0 ? `Rp ${change.toLocaleString('id-ID')}` : `Kurang Rp ${Math.abs(change).toLocaleString('id-ID')}`;
    
    // Add color class
    if(change >= 0) {
        el.classList.remove('text-danger');
        el.classList.add('text-success');
    } else {
        el.classList.remove('text-success');
        el.classList.add('text-danger');
    }
}

function setPaymentAmount(amount) {
	paidInput.value = formatIdr(amount);
	updateChangeAmount();
	refreshCompleteButton();
}

document.getElementById('completeOrder').addEventListener('click', async function() {
	const method = getSelectedPaymentMethod();
	const paid = onlyDigitsToInt(document.getElementById('paidAmount').value);
	const total = cart.reduce((sum, item) => sum + (item.harga * item.quantity), 0);
	const subtotal = total; // no discount/tax for now
	const customerName = document.getElementById('customerName').value || null;
	if (cart.length === 0) { alert('Keranjang kosong!'); return; }
	if (method === 'cash' && paid < total) { alert('Pembayaran kurang!'); return; }

	const payload = {
		payment_method: method,
		customer_name: customerName,
		subtotal: subtotal,
		total: total,
		paid: method === 'cash' ? paid : 0,
		change: method === 'cash' ? Math.max(paid - total, 0) : 0,
		items: cart.map(i => ({ barang_id: i.id, quantity: i.quantity, price: i.harga }))
	};

	try {
		const res = await fetch(orderStoreUrl, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
			body: JSON.stringify(payload)
		});
		if (!res.ok) throw new Error('Gagal menyimpan transaksi');
		const data = await res.json();
		window.location.href = data.receipt_url || `${receiptUrlBase}/${data.order_id}/receipt`;
	} catch (e) {
		alert(e.message);
	}
});

// Search
 document.getElementById('searchProduct').addEventListener('input', function() {
	const term = this.value.toLowerCase();
	const items = document.querySelectorAll('.product-item');
	items.forEach(item => { const name = item.dataset.name; item.style.display = name.includes(term) ? 'grid' : 'none'; });
 });

// Category filter
 document.querySelectorAll('[data-category]').forEach(button => {
	button.addEventListener('click', function() {
		const category = this.dataset.category;
		document.querySelectorAll('[data-category]').forEach(btn => btn.classList.remove('active'));
		this.classList.add('active');
		document.querySelectorAll('.product-item').forEach(item => { item.style.display = (category === 'all' || item.dataset.category === category) ? 'grid' : 'none'; });
	});
 });

// Sorting removed by request

// --- AUTO-REDIRECT LOGIC ---
// Auto-redirect logic removed to allow manual navigation
// setInterval(checkPendingOrders, 2000); 

</script>
@endsection
