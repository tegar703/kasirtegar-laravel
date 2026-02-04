@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')
<style>
    /* Admin Dashboard Specific Enhancements to match Kasir Theme */
    :root {
        --primary: #795548;
        --secondary: #5D4037;
        --action: #A1887F;
        --bg: #F4F4F4;
        --card: #FFFFFF;
        --border: #D7CCC8;
        --text-main: #3E2723;
    }

    .card-stat-brown {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%) !important;
        box-shadow: 0 4px 15px rgba(93, 64, 55, 0.3);
        border: none;
        color: white;
    }

    .text-primary-custom { color: var(--primary) !important; }
    .bg-label-brown { background-color: #EFEBE9 !important; color: var(--primary) !important; }

    .welcome-card {
        background: linear-gradient(135deg, #FFF8E1 0%, #FFFFFF 100%);
        border: 1px solid var(--border);
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    .welcome-text h3 { color: var(--secondary); font-weight: 800; }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card welcome-card">
  <div class="welcome-inner">
    <div class="welcome-text">
      <h4>Selamat Datang, Admin Kasir!</h4>
      <p>Lihat ringkasan penjualan di Cafe kamu</p>
    </div>

    <img
      src="{{ asset('images/admin-kasir.png') }}"
      alt="Admin Kasir"
      class="welcome-image"
    />
  </div>
</div>



    <!-- 4 Key Metrics -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card card-stat-brown h-100 p-3">
                <div class="d-flex flex-column justify-content-between h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-white-50 d-block mb-1">Total Penjualan</small>
                            <h4 class="mb-0 fw-bold text-white">Rp {{ number_format($totalRevenueToday, 0, ',', '.') }}</h4>
                        </div>
                        <div class="p-2 rounded bg-white bg-opacity-25">
                            <i class="bx bx-money fs-4 text-white"></i>
                        </div>
                    </div>
                    <small class="text-white-50 mt-3"><i class="bx bx-calendar me-1"></i> Hari Ini</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card card-stat-brown h-100 p-3">
                <div class="d-flex flex-column justify-content-between h-100">
                     <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-white-50 d-block mb-1">Total Pesanan</small>
                            <h4 class="mb-0 fw-bold text-white">{{ number_format($ordersToday, 0, ',', '.') }}</h4>
                        </div>
                        <div class="p-2 rounded bg-white bg-opacity-25">
                            <i class="bx bx- receipt fs-4 text-white"></i> <!-- typo in icon name fixed below -->
                             <i class="bx bx-shopping-bag fs-4 text-white"></i>
                        </div>
                    </div>
                     <small class="text-white-50 mt-3"><i class="bx bx-calendar me-1"></i> Hari Ini</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card card-stat-brown h-100 p-3">
                 <div class="d-flex flex-column justify-content-between h-100">
                     <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-white-50 d-block mb-1">Pendapatan Bulan Ini</small>
                            <h4 class="mb-0 fw-bold text-white">Rp {{ number_format($totalRevenueMonth, 0, ',', '.') }}</h4>
                        </div>
                        <div class="p-2 rounded bg-white bg-opacity-25">
                            <i class="bx bx-chart fs-4 text-white"></i>
                        </div>
                    </div>
                    <small class="text-white-50 mt-3"><i class="bx bx-calendar-check me-1"></i> Bulan Ini</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card h-100 p-3 border-danger shadow-none" style="border: 1px dashed #ff3e1d; background: #FFF0F0;">
                 <div class="d-flex flex-column justify-content-between h-100">
                     <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-danger d-block mb-1 fw-bold">Stok Menipis</small>
                            <h4 class="mb-0 fw-bold text-danger">{{ $lowStockItems->count() }}</h4>
                        </div>
                        <div class="p-2 rounded bg-danger bg-opacity-10">
                            <i class="bx bx-error-circle fs-4 text-danger"></i>
                        </div>
                    </div>
                     <small class="text-danger mt-3">Item perlu restock</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Lists -->
    <div class="row g-4 mb-4">
        <!-- Sales Chart -->
        <div class="col-lg-8">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">Grafik Penjualan</h5>
                        <small class="text-muted">Pantau tren pendapatan toko</small>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="revenueFilterBtn" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bx bx-calendar me-1"></i> 7 Hari Terakhir
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="revenueFilterBtn">
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="updateRevenueChart('7days', '7 Hari Terakhir')">7 Hari Terakhir</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="updateRevenueChart('30days', '1 Bulan Terakhir')">1 Bulan Terakhir</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="updateRevenueChart('1year', '1 Tahun Terakhir')">1 Tahun Terakhir</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div id="revenueChart" style="min-height: 320px;"></div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-transparent">
                    <h5 class="mb-0 fw-bold text-dark">Menu Terlaris 🔥</h5>
                    <small class="text-muted">Top 5 item paling laku</small>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($topProducts as $index => $item)
                        @php
                            $catName = strtolower($item->barang->kategori->nama ?? '');
                            $icon = 'bx-package';
                            $bg = 'bg-label-primary';

                            // Enhanced Logic
                            if(Str::contains($catName, ['kopi', 'coffee'])) { $icon = 'bxs-coffee-bean'; $bg = 'bg-label-brown'; }
                            elseif(Str::contains($catName, ['minum', 'drink', 'es ', 'teh', 'latte'])) { $icon = 'bx-drink'; $bg = 'bg-label-info'; }
                            elseif(Str::contains($catName, ['makan', 'food', 'nasi', 'mie', 'ayam'])) { $icon = 'bx-restaurant'; $bg = 'bg-label-warning'; }
                            elseif(Str::contains($catName, ['snack', 'roti', 'kue'])) { $icon = 'bx-cookie'; $bg = 'bg-label-secondary'; }
                            elseif(Str::contains($catName, ['pakaian'])) { $icon = 'bx-t-shirt'; $bg = 'bg-label-success'; }
                        @endphp
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 border-light">
                            <div class="d-flex align-items-center">
                                <span class="fw-bold text-muted me-3">{{ $index + 1 }}</span>
                                <div class="avatar avatar-sm me-3">
                                    <span class="avatar-initial rounded-circle {{ $bg }}">
                                        <i class="bx {{ $icon }}"></i>
                                    </span>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-dark fw-semibold">{{ $item->barang->nama }}</h6>
                                    <small class="text-muted">Terjual: {{ $item->qty }}</small>
                                </div>
                            </div>
                            <span class="fw-bold text-primary-custom">Rp {{ number_format($item->amount, 0, ',', '.') }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions & Stock Table -->
    <div class="row g-4">
        <!-- Recent Trans -->
        <div class="col-lg-7">
            <div class="card h-100 shadow-sm border-0">
                 <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">Transaksi Terbaru</h5>
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Pelanggan</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td><span class="fw-bold">{{ $order->id }}</span></td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold text-dark">{{ $order->customer_name ?? 'Guest' }}</span>
                                        <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($order->status == 'completed') <span class="badge bg-label-success">Selesai</span>
                                    @elseif($order->status == 'cancelled') <span class="badge bg-label-danger">Batal</span>
                                    @else <span class="badge bg-label-warning">Proses</span> @endif
                                </td>
                                <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="col-lg-5">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-danger"><i class="bx bx-error me-1"></i> Stok Menipis</h5>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Sisa Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockItems as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->nama }}</td>
                                <td class="text-center text-danger fw-bold">{{ $item->stok }}</td>
                                <td>
                                    @if($item->stok <= 0) <span class="badge bg-danger">Habis</span>
                                    @else <span class="badge bg-warning">Kritis</span> @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bx bx-check-double text-success mb-2" style="font-size: 2rem;"></i>
                                        <span class="text-success fw-bold">Stok Aman!</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- Sales Overview Chart (Revenue) ---
        // Styled to match Brown Theme (Primary: #795548)

        var data7 = { cat: {!! json_encode($last7->pluck('date')) !!}, val: {!! json_encode($last7->pluck('value')) !!} };
        var data30 = { cat: {!! json_encode($last30->pluck('date')) !!}, val: {!! json_encode($last30->pluck('value')) !!} };
        var dataYear = { cat: {!! json_encode($last12Months->pluck('label')) !!}, val: {!! json_encode($last12Months->pluck('value')) !!} };

        var revenueOptions = {
            series: [{ name: 'Penjualan', data: data7.val }],
            chart: {
                height: 320,
                type: 'area',
                toolbar: { show: false },
                fontFamily: 'Plus Jakarta Sans',
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3, colors: ['#795548'] }, // Theme Color
            xaxis: {
                categories: data7.cat,
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: { style: { colors: '#999' } }
            },
            yaxis: {
                show: true,
                labels: {
                    style: { colors: '#999' },
                    formatter: function (value) { return value >= 1000 ? (value/1000).toFixed(0) + 'k' : value; }
                }
            },
            grid: { borderColor: '#f0f0f0', strokeDashArray: 4 },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.6,
                    opacityTo: 0.1,
                    stops: [0, 100],
                    colorStops: [
                        { offset: 0, color: '#795548', opacity: 0.5 },
                        { offset: 100, color: '#fff', opacity: 0.1 }
                    ]
                }
            },
            markers: { size: 4, colors: ['#795548'], strokeColors: '#fff', strokeWidth: 2 },
            tooltip: { y: { formatter: function (val) { return "Rp " + val.toLocaleString('id-ID'); } } }
        };

        var revenueChart = new ApexCharts(document.querySelector("#revenueChart"), revenueOptions);
        revenueChart.render();

        window.updateRevenueChart = function(range, label) {
            let newData = data7;
            if(range === '30days') newData = data30;
            if(range === '1year') newData = dataYear;

            revenueChart.updateOptions({ xaxis: { categories: newData.cat } });
            revenueChart.updateSeries([{ data: newData.val }]);
            document.getElementById('revenueFilterBtn').innerHTML = `<i class="bx bx-calendar me-1"></i> ${label}`;
        }
    });
</script>
@endsection
