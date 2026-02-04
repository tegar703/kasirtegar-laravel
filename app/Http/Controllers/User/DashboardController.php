<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the user landing page (Dashboard).
     */
    public function index()
    {
        // Ambil produk terlaris untuk ditampilkan di landing page (Featured)
        // Menghitung jumlah 'quantity' yang terjual dari tabel order_items
        $featured = Barang::where('status', 'tersedia')
            ->withSum('orderItems as total_terjual', 'quantity')
            ->orderByRaw('CASE WHEN total_terjual IS NULL THEN 0 ELSE total_terjual END DESC')
            ->take(4)
            ->get();

        return view('user.dashboard', compact('featured'));
    }

    /**
     * Display the ordering menu.
     */
    public function menu()
    {
        $barangs = Barang::where('status', 'tersedia')->with('kategori')->get();
        $kategoris = Kategori::all();

        return view('user.menu', compact('barangs', 'kategoris'));
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $itemsData = [];

            // Calculate totals and prepare items
            foreach ($validated['items'] as $item) {
                $barang = Barang::find($item['barang_id']);
                
                if (!$barang || $barang->status !== 'tersedia' || $barang->stok < $item['quantity']) {
                    throw new \Exception("Stok barang '{$barang->nama}' tidak mencukupi atau tidak tersedia.");
                }

                $price = $barang->harga;
                $totalItem = $price * $item['quantity'];
                $subtotal += $totalItem;

                // Decrement stock immediately to reserve items
                $barang->decrement('stok', $item['quantity']);
                if ($barang->stok == 0) {
                    $barang->update(['status' => 'habis']);
                }

                $itemsData[] = [
                    'barang_id' => $barang->id,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'total' => $totalItem
                ];
            }

            // Create Order
            // Initial status is 'pending'
            $order = Order::create([
                'user_id' => Auth::id(),
                'payment_method' => 'cash', // Default, will be updated by Kasir
                'customer_name' => Auth::user()->name,
                'subtotal' => $subtotal,
                'total' => $subtotal, 
                'paid' => 0,
                'change' => 0,
                'status' => 'pending',
            ]);

            foreach ($itemsData as $data) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'barang_id' => $data['barang_id'],
                    'quantity' => $data['quantity'],
                    'price' => $data['price'],
                    'total' => $data['total'],
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Pesanan berhasil dibuat! Menunggu konfirmasi kasir.',
                'order_id' => $order->id,
                'redirect_url' => route('user.orders.status', $order->id)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Show the order status page for the user.
     */
    public function status(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        return view('user.status', compact('order'));
    }

    /**
     * API to check order status (polling).
     */
    public function checkStatus(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'status' => $order->status,
            'payment_method' => $order->payment_method,
            'total' => $order->total,
            'paid' => $order->paid,
            'change' => $order->change,
            'qr_code_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=ORDER-' . $order->id
        ]);
    }
}
