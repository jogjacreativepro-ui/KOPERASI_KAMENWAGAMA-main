<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $barangCategoryId = 1; // sesuaikan dengan id kategori barang kamu
        $jasaCategoryId = 2;   // sesuaikan dengan id kategori jasa kamu

        $barang = [
            ['name' => 'Gantungan Kunci', 'price' => 15000],
            ['name' => 'Shampo', 'price' => 35000],
            ['name' => 'Olive Oil', 'price' => 75000],
            ['name' => 'Kaos', 'price' => 85000],
            ['name' => 'Sepatu', 'price' => 250000],
            ['name' => 'Topi', 'price' => 65000],
            ['name' => 'Jam Tangan', 'price' => 350000],
            ['name' => 'Parfume', 'price' => 120000],
            ['name' => 'Sabun', 'price' => 20000],
            ['name' => 'Lotion', 'price' => 45000],
        ];

        foreach ($barang as $item) {
            Product::create([
                'category_id' => $barangCategoryId,
                'type' => 'barang',
                'name' => $item['name'],
                'price_label' => 'Rp'.number_format($item['price'], 0, ',', '.'),
                'price' => $item['price'],
                'description' => 'Deskripsi '.$item['name'].' — silakan lengkapi lewat halaman admin.',
            ]);
        }

        $jasa = [
            ['name' => 'Pelatihan Drone', 'price' => 500000, 'duration' => '1 hari', 'icon' => '🚁'],
            ['name' => 'Video Booth', 'price' => 750000, 'duration' => 'Per acara', 'icon' => '🎥'],
            ['name' => 'Sosial Media Management', 'price' => 1000000, 'duration' => 'Per bulan', 'icon' => '📱'],
            ['name' => 'Pembuatan Website', 'price' => 2000000, 'duration' => '2 minggu', 'icon' => '💻'],
            ['name' => 'Jasa Foto & Video', 'price' => 800000, 'duration' => 'Per sesi', 'icon' => '📸'],
            ['name' => 'Dummy', 'price' => 100000, 'duration' => '-', 'icon' => '🛠️'],
            ['name' => 'Dummy', 'price' => 100000, 'duration' => '-', 'icon' => '🛠️'],
            ['name' => 'Dummy', 'price' => 100000, 'duration' => '-', 'icon' => '🛠️'],
            ['name' => 'Dummy', 'price' => 100000, 'duration' => '-', 'icon' => '🛠️'],
            ['name' => 'Dummy', 'price' => 100000, 'duration' => '-', 'icon' => '🛠️'],
        ];

        foreach ($jasa as $idx => $item) {
            Product::create([
                'category_id' => $jasaCategoryId,
                'type' => 'jasa',
                'sort_order' => $idx + 1,
                'name' => $item['name'],
                'price_label' => 'Mulai Rp'.number_format($item['price'], 0, ',', '.'),
                'price' => $item['price'],
                'duration_label' => $item['duration'],
                'icon' => $item['icon'],
                'description' => 'Deskripsi '.$item['name'].' — silakan lengkapi lewat halaman admin.',
            ]);
        }
    }
}
