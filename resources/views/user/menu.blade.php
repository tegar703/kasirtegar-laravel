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
        display: flex; justify-content: center; align-items: center;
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

    /* Page specific overrides */
    .kasir-brand { color: var(--secondary) !important; }
    
    @media (max-width: 1100px) { .kasir-layout { grid-template-columns: 80px 1fr 300px; } .cat-item span { display: none; } .cat-item { justify-content: center; } }
</style>

<div class="kasir-root" x-data="menuApp()">
	<div class="kasir-header">
		<div class="kasir-brand">
            <a href="{{ route('user.dashboard') }}" class="btn btn-sm btn-outline-secondary me-2" style="border-radius: 8px;">
                <i class="bx bx-arrow-back"></i> Dashboard
            </a>
            <i class="bx bxs-coffee-bean"></i> Loka Coffee Space - Menu
        </div>
		<form id="logout-form" action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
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
				<div class="cat-item" :class="{'active': activeCategory === 'all'}" @click="filterCategory('all')"><i class="bx bx-grid-alt"></i> <span>Semua</span></div>
				@foreach($kategoris as $kategori)
				<div class="cat-item" :class="{'active': activeCategory === {{ $kategori->id }}}" @click="filterCategory({{ $kategori->id }})">
                    @php
                        $cName = strtolower($kategori->nama);
                        $icon = 'bx-package';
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
                <input x-model="search" class="form-control form-control-sm" style="width:200px;" placeholder="Cari menu...">
            </div>
			<div class="panel-body" style="background: #F5F5F5;">
				<div class="product-grid">
					@foreach($barangs as $barang)
					<div class="product-card" 
                         x-show="(activeCategory === 'all' || activeCategory === {{ $barang->kategori_id }}) && '{{ strtolower($barang->nama) }}'.includes(search.toLowerCase())"
                         :class="{'sold-out': {{ $barang->stok }} <= 0 || '{{ $barang->status }}' !== 'tersedia'}"
                         @click="addToCart({ id: {{ $barang->id }}, nama: '{{ $barang->nama }}', harga: {{ $barang->harga }}, gambar: '{{ $barang->gambar }}', max_stok: {{ $barang->stok }} })"
                         >
						@if($barang->gambar)
							<img src="{{ asset('storage/barang/' . $barang->gambar) }}" class="prod-img" alt="{{ $barang->nama }}">
						@else
							<div class="prod-img d-flex align-items-center justify-content-center"><i class="bx bx-image text-muted" style="font-size: 2rem;"></i></div>
						@endif
						
                        <div class="prod-title">{{ $barang->nama }}</div>
                        <div class="d-flex justify-content-between align-items-end">
                            <div>
                                <div class="prod-price">Rp {{ number_format($barang->harga, 0, ',', '.') }}</div>
                                <div class="prod-stock"><i class="bx bx-box"></i> Stok: {{ $barang->stok }}</div>
                            </div>
                            <button class="add-btn">
                                <i class="bx bx-plus"></i>
                            </button>
                        </div>
					</div>
					@endforeach
				</div>
			</div>
		</section>

		<!-- Order (Cart) -->
		<section class="panel">
			<div class="panel-head">
				<span><i class="bx bx-cart me-2"></i> Pesanan Anda</span>
				<button class="btn btn-sm text-danger" @click="cart = []"><i class="bx bx-trash"></i></button>
			</div>
			<div class="panel-body d-flex flex-column">
				<div class="flex-grow-1" style="overflow-y: auto;">
                    <template x-if="cart.length === 0">
                        <div class="text-center text-muted py-5">
                            <i class="bx bx-coffee" style="font-size: 3rem; opacity:0.3;"></i>
                            <p class="mt-2 small">Keranjang kosong</p>
                        </div>
                    </template>
                    
                    <template x-for="(item, index) in cart" :key="item.id">
                        <div class="cart-item align-items-center">
                            <template x-if="item.gambar">
                                <img class="cart-img" :src="'{{ asset('storage/barang') }}/' + item.gambar" :alt="item.nama">
                            </template>
                            <template x-if="!item.gambar">
                                <div class="cart-img d-flex align-items-center justify-content-center bg-light text-muted"><i class="bx bx-image"></i></div>
                            </template>
                            
                            <div class="flex-grow-1 px-2">
                                <div class="fw-bold fs-6 text-dark" x-text="item.nama"></div>
                                <div class="text-muted small">Rp <span x-text="formatNumber(item.harga)"></span></div>
                                <div class="text-primary fs-7 fw-bold mt-1">Total: Rp <span x-text="formatNumber(item.harga * item.qty)"></span></div>
                            </div>
                            
                            <div class="d-flex flex-column align-items-end gap-2">
                                <div class="cart-ctrl">
                                    <button class="qty-btn" @click="updateQty(index, -1)"><i class="bx bx-minus"></i></button>
                                    <span class="qty-val text-dark" x-text="item.qty"></span>
                                    <button class="qty-btn" @click="updateQty(index, 1)"><i class="bx bx-plus"></i></button>
                                </div>
                                <button class="btn btn-sm p-0 text-danger" @click="cart.splice(index, 1)">
                                    <small><i class="bx bx-trash me-1"></i>Hapus</small>
                                </button>
                            </div>
                        </div>
                    </template>
				</div>

				<div class="summary-box">
					<div class="sum-row">
						<span>Subtotal</span>
						<span x-text="'Rp ' + formatNumber(total)">Rp 0</span>
					</div>
					<div class="d-flex justify-content-between mb-3 align-items-center">
						<span class="fw-bold">Total</span>
						<strong class="sum-total border-0 m-0 p-0 text-primary" style="font-size:1.4rem;" x-text="'Rp ' + formatNumber(total)">Rp 0</strong>
					</div>

					<button class="pay-btn" @click="checkout()" :disabled="cart.length === 0 || processing">
                        <span x-show="!processing"><i class="bx bx-check-circle me-1"></i> Pesan Sekarang</span>
                        <span x-show="processing"><i class="bx bx-loader-alt bx-spin me-1"></i> Memproses...</span>
                    </button>
                    <small class="text-muted text-center d-block mt-2">*Pembayaran dilakukan di kasir</small>
				</div>
			</div>
		</section>
	</div>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    function menuApp() {
        return {
            activeCategory: 'all',
            search: '',
            cart: [],
            processing: false,
            
            get total() {
                return this.cart.reduce((acc, item) => acc + (item.harga * item.qty), 0);
            },

            filterCategory(id) {
                this.activeCategory = id;
            },

            addToCart(barang) {
                let existing = this.cart.find(i => i.id === barang.id);
                if (existing) {
                    if (existing.qty < barang.max_stok) {
                        existing.qty++;
                    } else {
                        alert('Stok barang tidak mencukupi!');
                    }
                } else {
                     if (1 > barang.max_stok) {
                         alert('Stok barang habis!');
                         return;
                     }
                    this.cart.push({
                        id: barang.id,
                        nama: barang.nama,
                        harga: barang.harga,
                        gambar: barang.gambar,
                        qty: 1,
                        max_stok: barang.max_stok
                    });
                }
            },

            updateQty(index, change) {
                let item = this.cart[index];
                let newQty = item.qty + change;
                
                if (newQty > 0 && newQty <= item.max_stok) {
                    item.qty = newQty;
                } else if (newQty > item.max_stok) {
                    alert('Stok maksimal tercapai');
                }
            },

            formatNumber(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            },

            checkout() {
                if (this.cart.length === 0) return;
                if (!confirm('Pesan sekarang? Anda akan diarahkan ke halaman status untuk menunggu konfirmasi kasir.')) return;

                this.processing = true;
                
                let items = this.cart.map(i => ({
                    barang_id: i.id,
                    quantity: i.qty
                }));

                axios.post('{{ route("user.orders.store") }}', {
                    items: items
                })
                .then(response => {
                    // alert(response.data.message); // removed alert to be smoother
                    this.cart = [];
                    window.location.href = response.data.redirect_url;
                })
                .catch(error => {
                    console.error(error);
                    alert(error.response?.data?.message || 'Terjadi kesalahan saat memproses pesanan.');
                    this.processing = false;
                });
            }
        }
    }
</script>
@endsection
