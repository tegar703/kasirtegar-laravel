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

    /* Layout Grid */
    .kasir-layout-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 1.5rem;
        height: calc(100vh - 100px);
    }
    
    .panel { background: var(--card); border-radius: 16px; border: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.02); height: 100%; }
    .panel-head { padding: 1.25rem; border-bottom: 1px solid var(--border); font-weight: 700; display: flex; justify-content: space-between; align-items: center; font-size: 1rem; color: var(--secondary); background: #fff;}
    .panel-body { padding: 1rem; overflow-y: auto; flex: 1; background: #F9F9F9; }
    
    /* Order Card Style */
    .order-card {
        background: white; border-radius: 12px; padding: 1rem; margin-bottom: 1rem;
        border: 1px solid var(--border); transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .order-card:hover { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(0,0,0,0.05); border-color: var(--primary); }
    
    .order-info { display: flex; gap: 1rem; align-items: center; margin-bottom: 1rem; }
    .order-avatar { 
        width: 48px; height: 48px; background: #EFEBE9; color: var(--primary); 
        border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
    }
    
    /* Buttons */
    .btn-icon-soft {
        width: 36px; height: 36px; border-radius: 8px; border: none; background: #fff;
        display: flex; align-items: center; justify-content: center; transition: 0.2s;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1); cursor: pointer;
    }
    .btn-icon-soft:hover { transform: translateY(-1px); box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .text-primary.btn-icon-soft:hover { background: var(--primary); color: white !important; }
    .text-danger.btn-icon-soft:hover { background: #fee2e2; color: #dc2626 !important; }

    .btn-process {
        background: var(--primary); color: white; border: none; padding: 0.5rem 1.2rem;
        border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-flex;
        align-items: center; transition: 0.2s;
    }
    .btn-process:hover { background: var(--secondary); color: white; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(93, 64, 55, 0.3); }

    /* History Card */
    .history-card {
        background: #fff; border: 1px dashed var(--border);
        border-radius: 12px; padding: 1rem; margin-bottom: 0.75rem; transition: 0.2s;
        position: relative;
    }
    .history-card:hover { border-style: solid; border-color: var(--primary); background: #fff; }
    
    .btn-reprint {
        padding: 6px 12px; font-size: 0.8rem; border-radius: 6px;
        background: #EFEBE9; color: var(--secondary); border: none; text-decoration: none;
        display: inline-flex; align-items: center; font-weight: 600;
    }
    .btn-reprint:hover { background: var(--primary); color: white; }

    /* Badges */
    .status-badge { padding: 5px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
    .status-pending { background: #FFF3E0; color: #E65100; border: 1px solid #FFE0B2; }
    .status-qris { background: #E1F5FE; color: #0277BD; border: 1px solid #B3E5FC; }
    
    /* Overrides */
    .btn-outline-primary { border-color: var(--primary); color: var(--primary); }
    .btn-outline-primary:hover { background: var(--primary); color: white; }
    .alert-success { background: #E8F5E9; border-color: #C8E6C9; color: #2E7D32; }
    
    @media (max-width: 900px) { .kasir-layout-grid { grid-template-columns: 1fr; height: auto; } }
</style>

<div class="kasir-root">
    <!-- Notification Audio -->
    <audio id="notifSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

    <div class="kasir-header">
        <div class="kasir-brand"><i class="bx bxs-coffee-bean"></i> Loka Coffee Space - Pesanan Masuk</div>
        <div class="d-flex gap-2">
            <a href="{{ route('kasir.transaksi') }}" class="btn btn-sm btn-outline-primary" style="padding:0.4rem 1rem; border-radius:8px;">
                <i class="bx bx-store"></i> Menu Kasir
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger" style="padding:0.4rem 1rem; border-radius:8px;">
                    <i class="bx bx-log-out"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    <div class="kasir-layout-grid">
        <!-- LEFT: Incoming Orders (Main) -->
        <section class="panel">
            <div class="panel-head">
                <span><i class="bx bx-bell me-2"></i> Daftar Pesanan (Real-time)</span>
                <button onclick="location.reload()" class="btn btn-sm btn-outline-primary">
                    <i class="bx bx-refresh"></i> Refresh
                </button>
            </div>
            <div class="panel-body">
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius:12px;">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @forelse($orders as $order)
                    <div class="order-card">
                        <div class="d-flex justify-content-between flex-wrap gap-3">
                            <div class="order-info m-0">
                                <div class="order-avatar">
                                    <i class="bx bx-user"></i>
                                </div>
                                <div>
                                    <div class="fw-bold" style="font-size:1.1rem; color: var(--text);">{{ $order->customer_name ?: 'Guest' }}</div>
                                    <div class="text-muted small">ID: #{{ $order->id }} &bull; {{ $order->created_at->diffForHumans() }}</div>
                                </div>
                            </div>

                            <div class="d-flex flex-column align-items-end justify-content-center">
                                <div class="text-muted small">Total Tagihan</div>
                                <div class="fw-bold" style="font-size:1.2rem; color: var(--primary);">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        
                        <hr class="my-3" style="border-color: var(--border); opacity: 0.5;">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                @if($order->status === 'pending')
                                    <span class="status-badge status-pending"><i class="bx bx-time"></i> Perlu Konfirmasi</span>
                                @elseif($order->status === 'waiting_payment')
                                    @if($order->payment_method === 'qris')
                                        <span class="status-badge status-qris"><i class="bx bx-qr"></i> Pembayaran QRIS</span>
                                    @else
                                        <span class="status-badge status-pending">Menunggu Bayar</span>
                                    @endif
                                @endif
                            </div>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn-icon-soft text-primary" onclick="showDetail({{ $order->id }})" title="Lihat Detail">
                                    <i class="bx bx-info-circle"></i>
                                </button>
                                <form action="{{ route('kasir.orders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak pesanan ini?');">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="action" value="cancel">
                                    <button type="submit" class="btn-icon-soft text-danger" title="Tolak Pesanan">
                                        <i class="bx bx-x"></i>
                                    </button>
                                </form>
                                <a href="{{ route('kasir.orders.process', $order->id) }}" class="btn-process">
                                    <i class="bx bx-check-circle me-1"></i> Proses
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Include Data for Modal -->
                     <div id="data-order-{{ $order->id }}" class="d-none">
                        <div class="d-flex justify-content-between mb-2"><strong>Order ID</strong><span>#{{ $order->id }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><strong>Nama</strong><span>{{ $order->customer_name }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><strong>Waktu</strong><span>{{ $order->created_at->format('H:i') }}</span></div>
                        <hr class="my-2 dashed" style="border-style:dashed;">
                        @foreach($order->items as $item)
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ $item->quantity }}x {{ $item->barang->nama }}</span>
                                <span>Rp {{ number_format($item->total, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <hr class="my-2 dashed" style="border-style:dashed;">
                        <div class="d-flex justify-content-between">
                            <strong class="fs-5">Total</strong>
                            <strong class="fs-5 text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                @empty
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                        <div style="width: 80px; height: 80px; background: #EFEBE9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                            <i class="bx bx-coffee" style="font-size: 2.5rem; color: var(--border);"></i>
                        </div>
                        <p class="h6 fw-bold text-secondary">Belum ada pesanan masuk</p>
                        <p class="small text-muted">Pesanan pelanggan akan muncul di sini otomatis.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- RIGHT: Today's History -->
        <section class="panel">
            <div class="panel-head">
                <span><i class="bx bx-history me-2"></i> Penjualan Hari Ini</span>
            </div>
            <div class="panel-body">
                 @forelse($completedOrders as $hist)
                 <div class="history-card">
                     <div class="d-flex justify-content-between align-items-start mb-2">
                         <div>
                             <div class="fw-bold text-dark">#{{ $hist->id }} - {{ $hist->customer_name ?: 'Guest' }}</div>
                             <small class="text-muted" style="font-size: 0.75rem;">
                                 <i class="bx bx-time-five"></i> {{ $hist->created_at->format('H:i') }} &bull; {{ $hist->payment_method == 'qris' ? 'QRIS' : 'Tunai' }}
                             </small>
                         </div>
                         <div class="text-end">
                              <div class="fw-bold text-primary">Rp {{ number_format($hist->total, 0, ',', '.') }}</div>
                         </div>
                     </div>
                     <div class="d-flex justify-content-end mt-2">
                         <a href="{{ route('kasir.orders.receipt', $hist->id) }}" target="_blank" class="btn-reprint">
                             <i class="bx bx-printer me-1"></i> Cetak Struk
                         </a>
                     </div>
                 </div>
                 @empty
                 <div class="text-center text-muted py-5">
                     <i class="bx bx-receipt" style="font-size: 3rem; opacity: 0.3;"></i>
                     <p class="small mt-2">Belum ada penjualan hari ini.</p>
                 </div>
                 @endforelse
            </div>
        </section>
    </div>
</div>

<!-- Simple Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-primary"><i class="bx bxs-coffee-bean me-2"></i>Detail Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3" id="detailContent"></div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light w-100 fw-bold" data-bs-dismiss="modal" style="border-radius: 10px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('sneat/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('sneat/vendor/js/bootstrap.js') }}"></script>
<script>
    let lastOrderId = {{ $orders->max('id') ?? 0 }};
    const notifSound = document.getElementById('notifSound');

    // Auto refresh
    setInterval(async function() {
        try {
            const res = await fetch(`{{ route('kasir.orders.pendingCount') }}`);
            const data = await res.json();
            
            if (data.latest_id > lastOrderId) {
                notifSound.play().catch(e => console.log('Audio autoplay blocked:', e));
                setTimeout(() => location.reload(), 1000); 
            } else if (data.count === 0 && {{ $orders->count() }} > 0) {
                 location.reload();
            }
        } catch (e) { console.error('Polling error:', e); }
    }, 3000); 

    function showDetail(id) {
        document.getElementById('detailContent').innerHTML = document.getElementById(`data-order-${id}`).innerHTML;
        new bootstrap.Modal(document.getElementById('detailModal')).show();
    }
</script>
@endsection
