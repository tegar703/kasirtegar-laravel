@extends('layouts.kasir')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

    :root {
        --primary: #795548;      /* Lighter Brown */
        --secondary: #5D4037;    /* Darker Brown */
        --action: #A1887F;       /* Accent */
        --bg: #F4F4F4;           
        --card: #FFFFFF;
        --border: #D7CCC8;       
        --text: #3E2723;         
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
    
    /* 3-Column Layout */
    .kasir-layout { display: grid; grid-template-columns: 260px 1fr 400px; gap: 1.25rem; height: calc(100vh - 100px); }
    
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
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem; }
    .product-card { 
        background: white; border: 1px solid var(--border); border-radius: 16px; 
        padding: 0.75rem; transition: all 0.2s; position: relative; cursor: pointer;
    }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); border-color: var(--action); }
    
    .prod-img { width: 100%; height: 110px; object-fit: cover; border-radius: 12px; margin-bottom: 0.75rem; background: #f3f4f6; }
    .prod-title { font-weight: 600; font-size: 0.95rem; margin-bottom: 0.25rem; line-height: 1.3; }
    .prod-price { color: var(--primary); font-weight: 700; font-size: 1rem; }
    .prod-stock { font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem; }
    
    .add-btn {
        position: absolute; bottom: 0.75rem; right: 0.75rem;
        width: 32px; height: 32px; border-radius: 10px;
        background: var(--bg); color: var(--primary); display: flex; align-items: center; justify-content: center;
        border: none; transition: 0.2s; box-shadow: inset 0 0 0 1px var(--border);
    }
    .product-card:hover .add-btn { background: var(--primary); color: white; }
    
    /* Order/Cart Items */
    .cart-item { display: flex; gap: 0.75rem; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px dashed var(--border); }
    .cart-img { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; background: #f3f4f6; }
    .cart-ctrl { display: flex; align-items: center; gap: 8px; background: #F9F7F5; padding: 2px; border-radius: 8px; }
    .qty-btn { width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; border: none; background: white; border-radius: 6px; cursor: pointer; color: var(--primary); box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .qty-val { font-weight: 600; font-size: 0.9rem; min-width: 16px; text-align: center; }

    /* Summary & Payment */
    .summary-box { background: #FAFAFA; border-radius: 12px; padding: 1rem; margin-top: auto; border: 1px solid var(--border); }
    .sum-row { display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem; color: #4b5563; }
    .sum-total { font-weight: 800; color: var(--text); font-size: 1.1rem; border-top: 1px dashed #d1d5db; padding-top: 0.75rem; margin-top: 0.5rem; }
    
    /* Payment Tabs */
    .pay-tabs { display: flex; gap: 0.5rem; margin-bottom: 1rem; }
    .pay-tab { flex: 1; padding: 0.5rem; border: 1px solid var(--border); border-radius: 8px; text-align: center; cursor: pointer; font-weight: 600; color: var(--secondary); background: white; }
    .pay-tab.active { background: var(--secondary); color: white; border-color: var(--secondary); }
    
    .pay-btn { 
        width: 100%; background: var(--secondary); color: white; border: none; padding: 1rem; 
        border-radius: 12px; font-weight: 700; font-size: 1rem; margin-top: 1rem;
        cursor: pointer; box-shadow: 0 4px 12px rgba(93, 64, 55, 0.3); transition: 0.2s;
    }
    .pay-btn:hover { background: var(--primary); transform: translateY(-1px); }
    .pay-btn:disabled { background: #d1d5db; cursor: not-allowed; box-shadow: none; }

    /* Overrides */
    .btn-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; }
    
    @media (max-width: 1200px) { .kasir-layout { grid-template-columns: 80px 1fr 350px; } .cat-item span { display: none; } .cat-item { justify-content: center; } }
</style>

<div class="kasir-root" x-data="cashierApp()">
    
    <!-- Header -->
	<div class="kasir-header">
		<div class="kasir-brand">
            <i class="bx bxs-coffee-bean"></i> Proses Order #{{ $order->id }}
             @if($order->customer_name)
                <span class="badge bg-secondary ms-2 fw-normal" style="font-size: 0.8rem;">{{ $order->customer_name }}</span>
            @endif
        </div>
        
        <form action="{{ route('kasir.orders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?');" class="m-0">
            @csrf
            @method('PUT')
            <input type="hidden" name="action" value="cancel">
            <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;">
                <i class="bx bx-x-circle"></i> Batal
            </button>
        </form>
	</div>

	<div class="kasir-layout">
        
		<!-- 1. Kategori (Left) -->
		<section class="panel">
			<div class="panel-head"><span><i class="bx bx-category me-2"></i> Kategori</span></div>
			<div class="panel-body">
				<div class="cat-item" :class="{'active': activeCategory === 'all'}" @click="activeCategory = 'all'">
                    <i class="bx bx-grid-alt"></i> <span>Semua</span>
                </div>
				@foreach($kategoris as $kategori)
				<div class="cat-item" :class="{'active': activeCategory === {{ $kategori->id }}}" @click="activeCategory = {{ $kategori->id }}">
					<i class="bx bx-package"></i>
					<span>{{ $kategori->nama }}</span>
				</div>
				@endforeach
			</div>
		</section>

		<!-- 2. Produk (Middle) -->
		<section class="panel">
			<div class="panel-head">
                <span><i class="bx bx-store me-2"></i> Menu Produk</span>
                <input x-model="search" class="form-control form-control-sm" style="width:200px;" placeholder="Cari menu...">
            </div>
			<div class="panel-body" style="background: #F5F5F5;">
                @if(session('success'))
                    <div class="alert alert-success py-2 small mb-3">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger py-2 small mb-3">{{ session('error') }}</div>
                @endif
                
				<div class="product-grid">
					@foreach($products as $product)
                    <!-- Wrap in Form for Add Action -->
                    <form action="{{ route('kasir.orders.updateItem', $order->id) }}" method="POST" class="d-contents">
                        @csrf
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="barang_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">

                        <!-- Product Card -->
                        <button type="submit" class="product-card border-0 text-start w-100 p-3" 
                             x-show="(activeCategory === 'all' || activeCategory === {{ $product->kategori_id }}) && '{{ strtolower($product->nama) }}'.includes(search.toLowerCase())"
                             style="cursor: pointer;"
                             >
                            @if($product->gambar)
                                <img src="{{ asset('storage/barang/' . $product->gambar) }}" class="prod-img" alt="{{ $product->nama }}">
                            @else
                                <div class="prod-img d-flex align-items-center justify-content-center"><i class="bx bx-image text-muted" style="font-size: 2rem;"></i></div>
                            @endif
                            
                            <div class="prod-title text-dark">{{ $product->nama }}</div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <div class="prod-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                                    <div class="prod-stock"><i class="bx bx-box"></i> Stok: {{ $product->stok }}</div>
                                </div>
                                <div class="add-btn"><i class="bx bx-plus"></i></div>
                            </div>
                        </button>
                    </form>
					@endforeach
				</div>
			</div>
		</section>

		<!-- 3. Current Order & Payment (Right) -->
		<section class="panel">
			<div class="panel-head">
				<span><i class="bx bx-cart me-2"></i> Rincian Pesanan</span>
			</div>
			
            <!-- Order Lists -->
            <div class="panel-body d-flex flex-column">
				<div class="flex-grow-1" style="overflow-y: auto;">
                    @forelse($order->items as $item)
                    <div class="cart-item align-items-center">
                        <!-- Image -->
                        @if($item->barang && $item->barang->gambar)
                             <img class="cart-img" src="{{ asset('storage/barang/' . $item->barang->gambar) }}">
                        @else
                             <div class="cart-img d-flex align-items-center justify-content-center bg-light text-muted"><i class="bx bx-image"></i></div>
                        @endif
                        
                        <!-- Details -->
                        <div class="flex-grow-1 px-2">
                            <div class="fw-bold fs-6 text-dark">{{ $item->barang->nama ?? 'Unknown' }}</div>
                            <div class="text-muted small">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                            <div class="text-primary fs-7 fw-bold mt-1">Total: Rp {{ number_format($item->total, 0, ',', '.') }}</div>
                        </div>
                        
                        <!-- Controls -->
                        <div class="d-flex flex-column align-items-end gap-2">
                            <div class="cart-ctrl">
                                <!-- Minus -->
                                <form action="{{ route('kasir.orders.updateItem', $order->id) }}" method="POST" class="d-inline">
                                    @csrf 
                                    <input type="hidden" name="action" value="update_qty">
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="change" value="-1">
                                    <button class="qty-btn" type="submit"><i class="bx bx-minus"></i></button>
                                </form>
                                
                                <span class="qty-val text-dark">{{ $item->quantity }}</span>
                                
                                <!-- Plus -->
                                <form action="{{ route('kasir.orders.updateItem', $order->id) }}" method="POST" class="d-inline">
                                    @csrf 
                                    <input type="hidden" name="action" value="update_qty">
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="change" value="1">
                                    <button class="qty-btn" type="submit"><i class="bx bx-plus"></i></button>
                                </form>
                            </div>
                            
                            <!-- Remove -->
                            <form action="{{ route('kasir.orders.updateItem', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?');">
                                @csrf
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="item_id" value="{{ $item->id }}">
                                <button type="submit" class="btn btn-sm p-0 text-danger" style="background:none; border:none;">
                                    <small><i class="bx bx-trash me-1"></i>Hapus</small>
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-5">
                        <i class="bx bx-cart" style="font-size: 3rem; opacity:0.3;"></i>
                        <p class="mt-2 small">Pesanan Kosong</p>
                    </div>
                    @endforelse
				</div>

                <!-- Payment Area -->
				<div class="summary-box mt-3">
					<div class="sum-row">
						<span>Subtotal</span>
						<span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
					</div>
					<div class="d-flex justify-content-between mb-3 align-items-center">
						<span class="fw-bold">Total Tagihan</span>
						<strong class="sum-total border-0 m-0 p-0 text-primary" style="font-size:1.4rem;">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
					</div>

                    <!-- Payment Logic -->
                    <div x-data="{ method: '{{ $order->payment_method === 'qris' ? 'qris' : 'cash' }}', paid: 0, total: {{ $order->total }} }">
                        <div class="pay-tabs">
                            <div class="pay-tab" :class="{'active': method === 'cash'}" @click="method = 'cash'">
                                <i class="bx bx-money"></i> Tunai
                            </div>
                            <div class="pay-tab" :class="{'active': method === 'qris'}" @click="method = 'qris'">
                                <i class="bx bx-qr-scan"></i> QRIS
                            </div>
                        </div>

                        <!-- Cash Form -->
                        <div x-show="method === 'cash'">
                            <form action="{{ route('kasir.orders.updateStatus', $order->id) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="action" value="confirm_payment">
                                
                                <div class="mb-2">
                                    <input type="number" name="paid_amount" class="form-control" placeholder="Nominal Bayar" x-model="paid">
                                </div>
                                <div class="d-flex justify-content-between mb-3 small">
                                    <span>Kembalian</span>
                                    <span class="fw-bold text-success" x-text="paid - total >= 0 ? 'Rp ' + (paid - total).toLocaleString('id-ID') : '-'">0</span>
                                </div>
                                <button type="submit" class="pay-btn" :disabled="paid < total">Proses Pembayaran</button>
                            </form>
                        </div>

                        <!-- QRIS Form -->
                         <div x-show="method === 'qris'" class="text-center">
                            @if($order->payment_method === 'qris' && $order->status === 'waiting_payment')
                                <div class="alert alert-info py-2 small mb-2">Scan QR di Layar Pelanggan</div>
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=ORDER-{{ $order->id }}" class="mb-3 rounded border p-1" style="max-width:120px;">
                                <form action="{{ route('kasir.orders.updateStatus', $order->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="action" value="confirm_qris">
                                    <button type="submit" class="pay-btn bg-success border-success">Konfirmasi Selesai</button>
                                </form>
                            @else
                                <form action="{{ route('kasir.orders.updateStatus', $order->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="action" value="set_qris">
                                    <button type="submit" class="pay-btn btn-info text-white">Tampilkan QRIS</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    
				</div>
			</div>
		</section>
	</div>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
<script>
function cashierApp() {
    return {
        activeCategory: 'all',
        search: ''
    }
}
</script>
@endsection
