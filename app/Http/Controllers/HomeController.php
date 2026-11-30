<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        // 5 Produk Pilihan/Unggulan untuk preview landing page
        $featuredProducts = Product::with(['category', 'media'])
            ->where('type', 'barang')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->take(5)
            ->get();

        // 3 Jasa Pilihan untuk preview landing page
        $featuredJasa = Product::with(['category', 'media'])
            ->where('type', 'jasa')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->take(3)
            ->get();

        $aboutTitle = setting('about_title') ?: 'Keluarga Alumni Resimen Mahasiswa UGM';
        $aboutParagraphs = about_paragraphs();

        return view('home', compact(
            'categories',
            'featuredProducts',
            'featuredJasa',
            'aboutTitle',
            'aboutParagraphs'
        ));
    }
}
