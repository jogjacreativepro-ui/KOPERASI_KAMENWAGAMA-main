<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Halaman Etalase Produk (Barang Fisik / Merchandise).
     */
    public function produk(Request $request)
    {
        $search = trim($request->query('search', ''));
        $catSlug = trim($request->query('category', ''));
        $sort = trim($request->query('sort', 'urutan'));

        // Ambil kategori khusus barang
        $categories = Category::where('type', 'barang')->get();

        $query = Product::with(['category', 'media'])->where('type', 'barang');

        $filterCategory = null;
        if ($catSlug !== '') {
            $filterCategory = Category::where('slug', $catSlug)->first();
            if ($filterCategory) {
                $query->where('category_id', $filterCategory->id);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        // Sorting
        switch ($sort) {
            case 'terlaris':
                $query->orderByDesc('orders_count');
                break;
            case 'termurah':
                $query->orderBy('price', 'asc');
                break;
            case 'termahal':
                $query->orderBy('price', 'desc');
                break;
            case 'populer':
                $query->orderByDesc('views_count');
                break;
            case 'terbaru':
                $query->latest();
                break;
            default:
                $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
                break;
        }

        $barang = $query->paginate(20)->withQueryString();

        return view('catalog.produk', compact(
            'barang',
            'categories',
            'search',
            'catSlug',
            'filterCategory',
            'sort'
        ));
    }

    /**
     * Halaman Etalase Jasa & Layanan.
     */
    public function jasa(Request $request)
    {
        $search = trim($request->query('search', ''));
        $catSlug = trim($request->query('category', ''));

        // Ambil kategori khusus jasa
        $categories = Category::where('type', 'jasa')->get();

        $query = Product::with(['category', 'media'])->where('type', 'jasa');

        $filterCategory = null;
        if ($catSlug !== '') {
            $filterCategory = Category::where('slug', $catSlug)->first();
            if ($filterCategory) {
                $query->where('category_id', $filterCategory->id);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        $jasa = $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->paginate(12)->withQueryString();

        return view('catalog.jasa', compact(
            'jasa',
            'categories',
            'search',
            'catSlug',
            'filterCategory'
        ));
    }
}
