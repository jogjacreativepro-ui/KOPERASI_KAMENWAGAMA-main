<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Ambil isi cart dari session.
     * Format: ['product_id' => qty]
     */
    private function getCart(Request $request): array
    {
        return $request->session()->get('cart', []);
    }

    /**
     * Tambah produk ke cart (atau nambah qty kalau udah ada).
     */
    public function add(Request $request, Product $product)
    {
        $cart = $this->getCart($request);
        $qty = max(1, (int) $request->input('qty', 1));

        $currentQty = $cart[$product->id] ?? 0;
        if ($product->type === 'barang' && ($currentQty + $qty) > $product->stock) {
            $message = 'Stok tidak mencukupi. Sisa stok: '.$product->stock;
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }

            return back()->withErrors($message);
        }

        $cart[$product->id] = $currentQty + $qty;
        $request->session()->put('cart', $cart);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Ditambahkan ke keranjang.',
                'cart_count' => array_sum($cart),
            ]);
        }

        return back()->with('success', 'Ditambahkan ke keranjang.');
    }

    /**
     * Ubah qty produk tertentu di cart.
     */
    public function update(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->input('qty', 1));

        if ($product->type === 'barang' && $qty > $product->stock) {
            $message = 'Stok tidak mencukupi. Sisa stok: '.$product->stock;
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }

            return back()->withErrors($message);
        }

        $cart = $this->getCart($request);
        $cart[$product->id] = $qty;
        $request->session()->put('cart', $cart);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'cart_count' => array_sum($cart),
            ]);
        }

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    /**
     * Hapus produk dari cart.
     */
    public function remove(Request $request, Product $product)
    {
        $cart = $this->getCart($request);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'cart_count' => array_sum($cart),
            ]);
        }

        return back()->with('success', 'Dihapus dari keranjang.');
    }

    /**
     * Tampilkan halaman isi keranjang.
     */
    public function view(Request $request)
    {
        $cart = $this->getCart($request);

        $items = Product::whereIn('id', array_keys($cart))
            ->get()
            ->map(function ($product) use ($cart) {
                $product->qty = $cart[$product->id];
                $product->subtotal = $product->price * $product->qty;

                return $product;
            });

        $total = $items->sum('subtotal');

        return view('cart.index', compact('items', 'total'));
    }
}
