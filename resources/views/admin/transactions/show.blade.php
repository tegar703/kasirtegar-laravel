@extends('layouts.app')

@section('page_title', 'Detail Transaksi')

@section('content')
<style>
    :root {
        --primary: #795548;
        --secondary: #5D4037;
        --bg-light: #F9F9F9;
        --border-color: #E0E0E0;
    }
    
    .transaction-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .transaction-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .transaction-body {
        padding: 2rem;
        background: white;
    }
    
    .info-group {
        margin-bottom: 1.5rem;
    }
    .info-label {
        font-size: 0.85rem;
        color: #757575;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }
    .info-value {
        font-weight: 600;
        color: #3E2723;
        font-size: 1.1rem;
    }

    .table-custom thead th {
        background-color: var(--bg-light);
        color: var(--secondary);
        font-weight: 700;
        border-bottom: 2px solid var(--border-color);
        padding: 1rem;
    }
    .table-custom tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px dashed var(--border-color);
    }
    
    .total-section {
        background: var(--bg-light);
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 1rem;
    }
    .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    .total-final {
        border-top: 2px dashed #BDBDBD;
        padding-top: 1rem;
        margin-top: 0.5rem;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--primary);
    }

    .badge-status {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .badge-completed { background: #E8F5E9; color: #2E7D32; }
    .badge-pending { background: #FFF8E1; color: #F57C00; }
    .badge-cancelled { background: #FFEBEE; color: #C62828; }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i> Kembali ke Riwayat
                </a>
                
                <div class="d-flex gap-2">
                     <!-- Usually detail view needs print too -->
                     <button onclick="window.print()" class="btn btn-primary">
                        <i class="bx bx-printer me-1"></i> Cetak Invoice
                     </button>
                </div>
            </div>

            <div class="transaction-card">
                <div class="transaction-header">
                    <div>
                        <h4 class="mb-0 text-white fw-bold">Invoice #{{ $order->id }}</h4>
                        <small class="opacity-75">{{ $order->created_at->format('d F Y, H:i') }}</small>
                    </div>
                     <div>
                        @if($order->status == 'completed')
                            <span class="badge bg-white px-3 py-2 rounded-pill fw-bold" style="color: #2E7D32;">SELESAI</span>
                        @elseif($order->status == 'cancelled')
                             <span class="badge bg-white px-3 py-2 rounded-pill fw-bold" style="color: #C62828;">DIBATALKAN</span>
                        @else
                             <span class="badge bg-white px-3 py-2 rounded-pill fw-bold" style="color: #F57C00;">MENUNGGU</span>
                        @endif
                    </div>
                </div>

                <div class="transaction-body">
                    <!-- Info Grid -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="info-group">
                                <div class="info-label">Pelanggan</div>
                                <div class="info-value">{{ $order->customer_name ?: 'Guest / Umum' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-group">
                                <div class="info-label">Kasir / User</div>
                                <div class="info-value">{{ $order->user?->name ?? 'System' }}</div>
                            </div>
                        </div>
                         <div class="col-md-4">
                            <div class="info-group">
                                <div class="info-label">Metode Pembayaran</div>
                                <div class="info-value d-flex align-items-center">
                                    <i class="bx {{ $order->payment_method == 'qris' ? 'bx-qr' : 'bx-money' }} me-2 text-primary"></i>
                                    {{ strtoupper($order->payment_method) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="table-responsive mb-4">
                        <table class="table table-custom w-100">
                            <thead>
                                <tr>
                                    <th style="width: 50%;">Menu Item</th>
                                    <th class="text-center">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded p-2 bg-light me-3 text-primary">
                                                <i class="bx bxs-coffee-alt"></i>
                                            </div>
                                            <div>
                                                 <div class="fw-bold">{{ $item->barang?->nama ?? 'Item Dihapus' }}</div>
                                                 <small class="text-muted">{{ $item->barang?->kategori?->nama ?? '-' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center text-muted">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-center fw-bold">{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold text-dark">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals -->
                    <div class="row justify-content-end">
                        <div class="col-md-5">
                            <div class="total-section">
                                <div class="total-row">
                                    <span class="text-muted">Subtotal</span>
                                    <span class="fw-bold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                                </div>
                                @if($order->payment_method == 'cash')
                                <div class="total-row">
                                    <span class="text-muted">Tunai (Diterima)</span>
                                    <span class="fw-bold">Rp {{ number_format($order->paid, 0, ',', '.') }}</span>
                                </div>
                                <div class="total-row">
                                    <span class="text-muted">Kembalian</span>
                                    <span class="fw-bold text-success">Rp {{ number_format($order->change, 0, ',', '.') }}</span>
                                </div>
                                @endif
                                
                                <div class="total-row total-final">
                                    <span>Grand Total</span>
                                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
