<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Barang;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        $totalRevenueToday = Order::whereDate('created_at', $today)->sum('total');
        $ordersToday = Order::whereDate('created_at', $today)->count();

        $totalRevenueMonth = Order::where('created_at', '>=', $monthStart)->sum('total');

        $topProducts = OrderItem::selectRaw('barang_id, SUM(quantity) as qty, SUM(total) as amount')
            ->with('barang')
            ->groupBy('barang_id')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // Revenue last 7 days
        $last7 = collect(range(6,0))->map(function ($i) {
            $date = Carbon::today()->subDays($i);
            return [
                'date' => $date->format('d M'),
                'value' => Order::whereDate('created_at', $date)->sum('total'),
            ];
        });

        // Revenue last 30 days (daily)
        $last30 = collect(range(29,0))->map(function ($i) {
            $date = Carbon::today()->subDays($i);
            return [
                'date' => $date->format('d M'),
                'value' => Order::whereDate('created_at', $date)->sum('total'),
            ];
        });

        // Revenue last 12 months (monthly)
        $last12Months = collect(range(11,0))->map(function ($i) {
            $start = Carbon::now()->startOfMonth()->subMonths($i);
            $end = (clone $start)->endOfMonth();
            return [
                'label' => $start->format('M Y'),
                'value' => Order::whereBetween('created_at', [$start, $end])->sum('total'),
            ];
        });

        // Low Stock Alert ( <= 5)
        $lowStockItems = Barang::where('stok', '<=', 5)->where('status', '!=', 'nonaktif')->limit(5)->get();

        // Recent Orders
        $recentOrders = Order::with('user')->latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenueToday', 'ordersToday',
            'totalRevenueMonth',
            'topProducts', 'last7', 'last30', 'last12Months',
            'lowStockItems', 'recentOrders'
        ));
    }
}
