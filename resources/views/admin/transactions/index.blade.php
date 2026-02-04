@extends('layouts.app')

@section('page_title', 'Riwayat Transaksi')

@section('content')
<style>
    /* Theme Consistency */
    :root {
        --primary: #795548;
    }
    .btn-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; }
    .text-primary-custom { color: var(--primary) !important; }

    .filter-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        border: 1px solid #E0E0E0;
    }

    .table-hover tbody tr:hover { background-color: #FAFAFA; }

    /* Custom Loka Badges */
    .badge-loka { padding: 0.5em 0.8em; border-radius: 6px; font-weight: 600; font-size: 0.75rem; letter-spacing: 0.3px; }
    .badge-loka-completed { background: #E8F5E9; color: #1B5E20; border: 1px solid #C8E6C9; }
    .badge-loka-pending { background: #FFF3E0; color: #E65100; border: 1px solid #FFE0B2; }
    .badge-loka-cancelled { background: #FFEBEE; color: #C62828; border: 1px solid #FFCDD2; }
    .badge-loka-waiting { background: #E3F2FD; color: #0277BD; border: 1px solid #BBDEFB; } /* Blue but softer */
    .badge-loka-qris { background: #E0F2F1; color: #00695C; border: 1px solid #B2DFDB; } /* Teal */

    .pagination .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    .pagination .page-link { color: var(--primary); }
    .bg-header-loka { background-color: #F5F5F5; color: #5D4037; }
</style>

<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Header & Actions -->
    <!-- Header Card -->
    <div class="card mb-4">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 bg-label-primary rounded">
                    <i class="bx bx-history fs-3 text-primary"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">Riwayat Transaksi</h4>
                    <div class="text-muted small">Kelola dan pantau semua transaksi yang masuk</div>
                </div>
            </div>
            <div>
                 <a href="{{ route('admin.transactions.print', request()->all()) }}" target="_blank" class="btn btn-secondary">
                    <i class="bx bx-printer me-1"></i> Export / Print
                </a>
            </div>
        </div>
    </div>

    <div class="card filter-card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.transactions.index') }}" method="GET">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Cari ID / Nama</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Order ID, Nama user..." value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Date Range -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-2">
                         <label class="form-label fw-bold">Status</label>
                         <select name="status" class="form-select">
                             <option value="all">Semua</option>
                             <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                             <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                             <option value="waiting_payment" {{ request('status') == 'waiting_payment' ? 'selected' : '' }}>Belum Bayar</option>
                             <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Batal</option>
                         </select>
                    </div>

                    <!-- Buttons -->
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100" title="Terapkan Filter"><i class="bx bx-filter-alt"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card shadow-sm border-0" style="border-radius: 12px; overflow:hidden;">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead class="bg-header-loka">
                    <tr>
                        <th class="py-3 px-4">Order ID</th>
                        <th>Waktu</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th class="text-end px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($orders as $order)
                    <tr>
                        <td class="px-4"><strong class="text-primary">{{ $order->id }}</strong></td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-semibold text-dark">{{ $order->created_at->format('d M Y') }}</span>
                                <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                            </div>
                        </td>
                        <td>
                             <div class="d-flex align-items-center">
                                <div class="avatar avatar-xs me-2">
                                    <span class="avatar-initial rounded-circle bg-label-secondary"><i class="bx bx-user"></i></span>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="text-dark fw-semibold">{{ $order->customer_name ?: 'Guest' }}</span>
                                    @if($order->user) <small class="text-muted" style="font-size: 0.75rem;">Staff: {{ $order->user->name }}</small> @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $order->payment_method == 'qris' ? 'badge-loka-qris' : 'bg-label-secondary' }}">
                                {{ strtoupper($order->payment_method) }}
                            </span>
                        </td>
                        <td>
                             @php
                                $badgeClass = 'badge-loka-pending';
                                $statusLabel = 'Pending';

                                if($order->status == 'completed') { $badgeClass = 'badge-loka-completed'; $statusLabel = 'Selesai'; }
                                elseif($order->status == 'cancelled') { $badgeClass = 'badge-loka-cancelled'; $statusLabel = 'Dibatalkan'; }
                                elseif($order->status == 'waiting_payment') { $badgeClass = 'badge-loka-waiting'; $statusLabel = 'Menunggu Bayar'; }
                            @endphp
                            <span class="badge badge-loka {{ $badgeClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="fw-bold text-dark">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="text-end px-4">
                            <a href="{{ route('admin.transactions.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bx bx-search-alt-2"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center justify-content-center">
                                <div style="width: 60px; height: 60px; background: #f5f5f5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                                    <i class="bx bx-receipt text-muted" style="font-size: 2rem;"></i>
                                </div>
                                <h6 class="text-muted mb-1">Data tidak ditemukan</h6>
                                <p class="text-muted small mb-0">Coba ubah filter pencarian Anda</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
        <div class="card-footer border-top-0 d-flex justify-content-end py-3">
            {{ $orders->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
