<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,online',
            'customer_name' => 'nullable|string|max:255',
            'subtotal' => 'required|integer|min:0',
            'total' => 'required|integer|min:0',
            'paid' => 'nullable|integer|min:0',
            'change' => 'nullable|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|integer|min:0',
        ]);

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $order = Order::create([
                'user_id' => Auth::id(),
                'payment_method' => $validated['payment_method'],
                'customer_name' => $validated['customer_name'] ?? null,
                'subtotal' => $validated['subtotal'],
                'total' => $validated['total'],
                'paid' => $validated['paid'] ?? 0,
                'change' => $validated['change'] ?? 0,
            ]);

            foreach ($validated['items'] as $it) {
                // Check Stock
                $barang = \App\Models\Barang::lockForUpdate()->find($it['barang_id']);
                
                if (!$barang) {
                    throw new \Exception("Barang dengan ID {$it['barang_id']} tidak ditemukan.");
                }

                if ($barang->stok < $it['quantity']) {
                    throw new \Exception("Stok barang '{$barang->nama}' tidak mencukupi. Sisa: {$barang->stok}, Diminta: {$it['quantity']}");
                }

                // Deduct Stock
                $barang->decrement('stok', $it['quantity']);
                
                // Update status if stock reaches 0
                if ($barang->stok == 0) {
                    $barang->update(['status' => 'habis']);
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'barang_id' => $it['barang_id'],
                    'quantity' => $it['quantity'],
                    'price' => $it['price'],
                    'total' => $it['price'] * $it['quantity'],
                ]);
            }

            \Illuminate\Support\Facades\DB::commit();

            return response()->json([
                'message' => 'Order created',
                'order_id' => $order->id,
                'receipt_url' => route('kasir.orders.receipt', $order)
            ], 201);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }

    }

    public function receipt(Order $order)
    {
        $order->load(['items.barang', 'user']);
        return view('kasir.receipt', compact('order'));
    }

    // API for Badge Count
    public function pendingCount()
    {
        $count = Order::where('status', 'pending')->orWhere('status', 'waiting_payment')->count();
        $latest = Order::where('status', 'pending')->orWhere('status', 'waiting_payment')->latest()->first();
        
        return response()->json([
            'count' => $count,
            'latest_id' => $latest ? $latest->id : null,
            'latest_name' => $latest ? $latest->customer_name : null
        ]);
    }

    // List Pending Orders
    public function pending()
    {
        $orders = Order::where('status', 'pending')
                       ->orWhere('status', 'waiting_payment')
                       ->with(['items.barang'])
                       ->orderBy('created_at', 'asc')
                       ->get();

        $completedOrders = Order::where('status', 'completed')
            ->whereDate('created_at', \Carbon\Carbon::today())
            ->orderBy('updated_at', 'desc')
            ->with(['items.barang'])
            ->get();

        return view('kasir.orders.index', compact('orders', 'completedOrders'));
    }

    // Show Process Order Page
    public function process(Order $order)
    {
        $order->load(['items.barang', 'user']);
        $products = \App\Models\Barang::where('status', 'tersedia')->where('stok', '>', 0)->get();
        $kategoris = \App\Models\Kategori::all();
        return view('kasir.orders.process', compact('order', 'products', 'kategoris'));
    }

    // Process Payment Updates
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'action' => 'required|in:confirm_payment,set_qris,confirm_qris,cancel',
            'paid_amount' => 'nullable|integer|min:0',
        ]);

        try {
            if ($validated['action'] === 'confirm_payment') {
                // Cash Payment Logic
                if ($request->has('paid_amount')) {
                    $paid = $validated['paid_amount'];
                    if ($paid < $order->total) {
                        return back()->with('error', 'Jumlah bayar kurang dari total!');
                    }
                    
                    $order->update([
                        'payment_method' => 'cash',
                        'paid' => $paid,
                        'change' => $paid - $order->total,
                        'status' => 'completed'
                    ]);
                } 
            } 
            elseif ($validated['action'] === 'set_qris') {
                $order->update([
                    'payment_method' => 'qris',
                    'status' => 'waiting_payment'
                ]);
            }
            // Confirm QRIS Payment Logic (after User scanned)
            elseif ($validated['action'] === 'confirm_qris') {
                 $order->update([
                    'status' => 'completed',
                    'payment_method' => 'qris', // Ensure consistency
                    'paid' => $order->total,
                    'change' => 0
                ]);
            }
            elseif ($validated['action'] === 'cancel') {
                // Restore stock? Assuming yes for cancellation
                 foreach ($order->items as $item) {
                     $item->barang->increment('stok', $item->quantity);
                     if ($item->barang->status === 'habis') {
                         $item->barang->update(['status' => 'tersedia']);
                     }
                 }
                 $order->update(['status' => 'cancelled']);
            }

            if ($order->status === 'completed') {
                 return redirect()->route('kasir.orders.receipt', $order->id);
            }
            return redirect()->route('kasir.orders.pending')->with('success', 'Order updated successfully');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    private function recalculateOrderTotals(Order $order)
    {
        $subtotal = 0;
        foreach ($order->items as $item) {
            $subtotal += $item->price * $item->quantity;
            $item->update(['total' => $item->price * $item->quantity]);
        }
        $order->update([
            'subtotal' => $subtotal,
            'total' => $subtotal, // Assuming no tax/discount yet
            'change' => max(0, $order->paid - $subtotal) 
        ]);
    }

    public function updateItem(Request $request, Order $order)
    {
        $validated = $request->validate([
            'action' => 'required|in:add,remove,update_qty',
            'barang_id' => 'required_if:action,add|exists:barangs,id',
            'item_id' => 'required_if:action,remove,update_qty|exists:order_items,id',
            'quantity' => 'nullable|integer|min:1',
            'change' => 'nullable|integer|in:1,-1' // for increment/decrement buttons
        ]);

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            // Prevent editing if order is completed/cancelled
            if (in_array($order->status, ['completed', 'cancelled'])) {
                throw new \Exception('Pesanan sudah selesai atau dibatalkan, tidak dapat diedit.');
            }

            if ($validated['action'] === 'add') {
                $barang = \App\Models\Barang::lockForUpdate()->find($validated['barang_id']);
                $qty = $validated['quantity'] ?? 1;

                if ($barang->stok < $qty) {
                    throw new \Exception("Stok tidak cukup via Controller.");
                }

                // Check if item already exists in order
                $existingItem = $order->items()->where('barang_id', $barang->id)->first();
                
                if ($existingItem) {
                    $existingItem->increment('quantity', $qty);
                } else {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'barang_id' => $barang->id,
                        'quantity' => $qty,
                        'price' => $barang->harga,
                        'total' => $barang->harga * $qty
                    ]);
                }
                
                $barang->decrement('stok', $qty);
                 if ($barang->stok == 0) $barang->update(['status' => 'habis']);

            } elseif ($validated['action'] === 'remove') {
                $item = OrderItem::find($validated['item_id']);
                
                // Return stock
                $barang = $item->barang;
                $barang->increment('stok', $item->quantity);
                if ($barang->status === 'habis') $barang->update(['status' => 'tersedia']);

                $item->delete();

            } elseif ($validated['action'] === 'update_qty') {
                $item = OrderItem::find($validated['item_id']);
                $change = $validated['change']; // +1 or -1
                $barang = $item->barang;

                if ($change > 0) {
                    // Increase Qty -> Decrease Stock
                    if ($barang->stok < $change) {
                         throw new \Exception("Stok barang habis.");
                    }
                    $barang->decrement('stok', $change);
                     if ($barang->stok == 0) $barang->update(['status' => 'habis']);
                    $item->increment('quantity');
                } else {
                    // Decrease Qty -> Increase Stock
                    if ($item->quantity > 1) {
                        $barang->increment('stok', 1);
                         if ($barang->status === 'habis') $barang->update(['status' => 'tersedia']);
                        $item->decrement('quantity');
                    } else {
                        // If qty becomes 0, remove item? Or just block? 
                        // Let's block here, force 'remove' action for full deletion
                         throw new \Exception("Minimal 1 item. Gunakan tombol hapus untuk membatalkan.");
                    }
                }
            }

            $order->refresh(); // Load fresh relation
            $this->recalculateOrderTotals($order);

            \Illuminate\Support\Facades\DB::commit();
            return back()->with('success', 'Pesanan berhasil diperbarui.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
