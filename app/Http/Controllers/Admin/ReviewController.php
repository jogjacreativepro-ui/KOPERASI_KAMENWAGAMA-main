<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of customer reviews.
     */
    public function index(Request $request)
    {
        $query = ProductReview::with('product')->latest();

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->rating);
        }

        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Search by customer name or comment
        if ($request->filled('q')) {
            $search = '%'.trim($request->q).'%';
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', $search)
                    ->orWhere('comment', 'like', $search);
            });
        }

        $reviews = $query->paginate(15)->withQueryString();

        // Overall stats
        $totalReviews = ProductReview::count();
        $avgRating = $totalReviews > 0 ? round(ProductReview::avg('rating'), 1) : 0;
        $fiveStarCount = ProductReview::where('rating', 5)->count();
        $lowStarCount = ProductReview::where('rating', '<=', 2)->count();

        // Products dropdown list for filter
        $products = Product::orderBy('name')->get(['id', 'name', 'type']);

        return view('admin.reviews.index', compact(
            'reviews',
            'totalReviews',
            'avgRating',
            'fiveStarCount',
            'lowStarCount',
            'products'
        ));
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy($id)
    {
        $review = ProductReview::findOrFail($id);
        $product = $review->product;
        $customerName = $review->customer_name;

        $review->delete();

        if ($product) {
            $product->recalculateRating();
        }

        return redirect()->back()->with('status', "Ulasan dari {$customerName} berhasil dihapus.");
    }
}
