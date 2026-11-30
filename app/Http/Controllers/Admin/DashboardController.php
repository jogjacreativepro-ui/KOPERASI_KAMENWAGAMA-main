<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Product::where('type', 'barang')->count();
        $totalJasa = Product::where('type', 'jasa')->count();
        $totalOrders = Order::count();
        $ordersToday = Order::whereDate('created_at', today())->count();
        $totalReviews = ProductReview::count();

        $picksSeringDibeli = Product::orderByDesc('orders_count')->take(4)->get();
        $picksSeringDilihat = Product::orderByDesc('views_count')->take(4)->get();
        $recentReviews = ProductReview::with('product')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalJasa',
            'totalOrders',
            'ordersToday',
            'totalReviews',
            'picksSeringDibeli',
            'picksSeringDilihat',
            'recentReviews'
        ));
    }
}
