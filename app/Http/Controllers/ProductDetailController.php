<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductDetailController extends Controller
{
    public function show($slug)
    {
        $product = Product::with(['category', 'media', 'reviews'])->where('slug', $slug)->first();
        if (! $product && is_numeric($slug)) {
            $product = Product::with(['category', 'media', 'reviews'])->find($slug);
        }
        if (! $product) {
            abort(404);
        }

        // Add 1 to views_count when a user opens the detail page
        $product->increment('views_count');

        // Related products from the same category or type with media loaded
        $relatedProducts = Product::with('media')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(5)
            ->get();

        return view('product.show', compact('product', 'relatedProducts'));
    }

    public function storeReview(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'rating.required' => 'Silakan pilih rating bintang (1-5).',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
        ]);

        $review = $product->reviews()->create([
            'customer_name' => trim($validated['customer_name']),
            'rating' => (int) $validated['rating'],
            'comment' => trim($validated['comment'] ?? ''),
        ]);

        $product->recalculateRating();
        $product->refresh();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Penilaian Anda berhasil disimpan.',
                'review' => [
                    'id' => $review->id,
                    'customer_name' => $review->customer_name,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at->format('d M Y, H:i'),
                ],
                'average_rating' => (float) $product->rating,
                'review_count' => (int) $product->review_count,
                'new_rating' => number_format($product->rating, 1),
                'new_review_count' => (int) $product->review_count,
            ]);
        }

        return redirect()->to(route('produk.show', $product->slug ?? $product->id).'#tab-penilaian')
            ->with('status_review', 'Terima kasih! Penilaian Anda berhasil disimpan.');
    }
}
