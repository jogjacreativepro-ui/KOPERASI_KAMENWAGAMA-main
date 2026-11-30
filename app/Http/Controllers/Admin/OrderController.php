<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = trim($request->get('search', ''));

        $query = Order::query();

        if ($status && $status !== 'semua') {
            if ($status === 'paid') {
                $query->whereIn('status', ['paid', 'settled']);
            } elseif ($status === 'dibatalkan') {
                $query->whereIn('status', ['dibatalkan', 'cancelled', 'canceled', 'failed']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,paid,diproses,dikirim,selesai,expired,dibatalkan',
        ]);

        $newStatus = $request->status;

        $order->update(['status' => $newStatus]);

        // Kembalikan stok jika status berubah ke cancelled / expired
        if (in_array($newStatus, Order::restoreStatuses())) {
            $order->restoreStock();
        }

        return redirect()->route('admin.orders.show', $order)->with('status', 'Status pesanan berhasil diperbarui.');
    }
}
