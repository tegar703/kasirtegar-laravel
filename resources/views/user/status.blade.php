@extends('layouts.kasir')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

    :root {
        --primary: #795548;
        --secondary: #5D4037;
        --action: #A1887F; 
        --bg: #F4F4F4;
        --card: #FFFFFF;
        --border: #D7CCC8;
        --text: #3E2723;
    }

    body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); }

    .status-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .status-card {
        background: var(--card);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(93, 64, 55, 0.1);
        border: 1px solid var(--border);
        width: 100%;
        max-width: 500px;
        overflow: hidden;
        text-align: center;
    }

    .status-header {
        background: var(--secondary);
        color: white;
        padding: 2rem 1.5rem;
    }

    .status-body {
        padding: 2.5rem 2rem;
    }

    .status-icon-wrapper {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2.5rem;
    }

    .amount-display {
        background: #FAFAFA;
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 1rem;
        margin: 1.5rem 0;
    }

    .btn-action {
        background: var(--primary);
        color: white;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: 0.2s;
        width: 100%;
    }
    .btn-action:hover { background: var(--secondary); color: white; transform: translateY(-2px); }

    .btn-secondary-action {
        background: transparent;
        color: var(--text);
        border: 1px solid var(--border);
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        margin-top: 0.5rem;
        width: 100%;
    }
</style>

<div class="status-container" x-data="orderStatus('{{ $order->id }}')">
    <div class="status-card">
        
        <!-- Loading / Pending State -->
        <template x-if="status === 'pending'">
            <div>
                <div class="status-header">
                    <div class="spinner-border text-light mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
                    <h4 class="mb-0">Menunggu Konfirmasi</h4>
                </div>
                <div class="status-body">
                    <p class="text-muted">Pesanan Anda telah diterima. Mohon tunggu sebentar, kasir sedang memproses pesanan Anda.</p>
                    <div class="amount-display">
                        <small class="text-muted d-block uppercase mb-1">Total Tagihan</small>
                        <h2 class="mb-0" style="color: var(--primary);">Rp <span x-text="formatNumber(total)"></span></h2>
                    </div>
                    <small class="text-muted">Order #{{ $order->id }}</small>
                </div>
            </div>
        </template>

        <!-- QRIS Payment State -->
        <template x-if="status === 'waiting_payment' && payment_method === 'qris'">
            <div>
                <div class="status-header" style="background: #0288D1">
                    <div class="status-icon-wrapper"><i class="bx bx-qr-scan"></i></div>
                    <h4 class="mb-0">Scan QRIS</h4>
                </div>
                <div class="status-body">
                    <p class="mb-3">Silakan scan kode QR di bawah ini untuk membayar.</p>
                    
                    <div class="d-inline-block p-2 bg-white rounded border mb-3">
                        <img :src="qr_code_url" alt="QRIS Code" class="img-fluid" style="width:200px;">
                    </div>

                    <div class="amount-display">
                        <small class="text-muted d-block uppercase mb-1">Total Bayar</small>
                        <h2 class="mb-0" style="color: #0288D1;">Rp <span x-text="formatNumber(total)"></span></h2>
                    </div>
                </div>
            </div>
        </template>
        
        <!-- Cash Payment Waiting State -->
            <template x-if="status === 'waiting_payment' && payment_method === 'cash'">
            <div>
                <div class="status-header" style="background: #F57C00">
                    <div class="status-icon-wrapper"><i class="bx bx-money"></i></div>
                    <h4 class="mb-0">Pembayaran Tunai</h4>
                </div>
                <div class="status-body">
                    <p class="text-muted">Silakan lakukan pembayaran tunai di meja kasir.</p>
                    <div class="amount-display">
                        <small class="text-muted d-block uppercase mb-1">Total Tagihan</small>
                        <h2 class="mb-0" style="color: #F57C00;">Rp <span x-text="formatNumber(total)"></span></h2>
                    </div>
                    <small class="text-muted">Tunjukkan Order ID #{{ $order->id }} kepada kasir.</small>
                </div>
            </div>
        </template>

        <!-- Completed State -->
        <template x-if="status === 'completed'">
            <div>
                <div class="status-header" style="background: #43A047">
                    <div class="status-icon-wrapper"><i class="bx bx-check"></i></div>
                    <h4 class="mb-0">Pembayaran Berhasil!</h4>
                </div>
                <div class="status-body">
                    <p class="text-muted">Terima kasih, pesanan Anda sedang disiapkan.</p>

                    <template x-if="payment_method === 'cash'">
                        <div class="amount-display bg-white text-start">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Total</span>
                                <span class="fw-bold">Rp <span x-text="formatNumber(total)"></span></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Bayar</span>
                                <span class="fw-bold">Rp <span x-text="formatNumber(paid)"></span></span>
                            </div>
                            <div class="d-flex justify-content-between pt-2 border-top">
                                <span class="text-success fw-bold">Kembalian</span>
                                <span class="h5 fw-bold text-success mb-0">Rp <span x-text="formatNumber(change)"></span></span>
                            </div>
                        </div>
                    </template>
                    
                    <a href="{{ route('user.menu') }}" class="btn-action">Pesan Lagi</a>
                </div>
            </div>
        </template>

            <!-- Cancelled State -->
        <template x-if="status === 'cancelled'">
            <div>
                <div class="status-header bg-danger">
                    <div class="status-icon-wrapper"><i class="bx bx-x"></i></div>
                    <h4 class="mb-0">Pesanan Dibatalkan</h4>
                </div>
                <div class="status-body">
                    <p class="text-muted">Pesanan Anda telah dibatalkan.</p>
                    <a href="{{ route('user.menu') }}" class="btn-secondary-action">Kembali ke Menu</a>
                </div>
            </div>
        </template>

    </div>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    function orderStatus(orderId) {
        return {
            status: '{{ $order->status }}',
            payment_method: '{{ $order->payment_method }}',
            total: {{ $order->total }},
            paid: {{ $order->paid }},
            change: {{ $order->change }},
            qr_code_url: 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=ORDER-{{ $order->id }}', // Default
            interval: null,

            init() {
                // Poll every 2 seconds for faster updates
                this.interval = setInterval(() => {
                    this.checkStatus();
                }, 2000);
            },

            checkStatus() {
                if (this.status === 'completed' || this.status === 'cancelled') {
                    // Do not clear interval immediately, allow one last update to ensure UI reflects 'completed'
                    if(this.status === 'cancelled') clearInterval(this.interval);
                }

                axios.get(`{{ url('/user/orders') }}/${orderId}/check`)
                    .then(response => {
                        const data = response.data;
                        this.status = data.status;
                        this.payment_method = data.payment_method;
                        this.paid = data.paid;
                        this.change = data.change;
                        if(data.qr_code_url) this.qr_code_url = data.qr_code_url;
                        
                        if (this.status === 'completed' || this.status === 'cancelled') {
                            clearInterval(this.interval);
                        }
                    })
                    .catch(console.error);
            },

            formatNumber(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            }
        }
    }
</script>
@endsection
