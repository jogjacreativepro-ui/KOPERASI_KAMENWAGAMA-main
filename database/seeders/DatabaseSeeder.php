<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Merchandise & Aksesoris', 'type' => 'barang'],
            ['name' => 'Perlengkapan Lapangan', 'type' => 'barang'],
            ['name' => 'Pelatihan & Edukasi', 'type' => 'jasa'],
            ['name' => 'Kreatif Visual', 'type' => 'jasa'],
            ['name' => 'Layanan Digital', 'type' => 'jasa'],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['name']] = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'type' => $cat['type'],
            ]);
        }

        // name, kategori, harga, badge, trending, trending_note, views, orders
        $barang = [
            ['Kaos Loreng Alumni Menwa', 'Merchandise & Aksesoris', 'Rp150.000', 'Terlaris', true, 'Baru dibeli 4 menit lalu', 980, 210],
            ['Baret Menwa Original', 'Merchandise & Aksesoris', 'Rp220.000', 'Terlaris', true, 'Baru dibeli 22 menit lalu', 860, 175],
            ['Gantungan Kunci Lambang Menwa', 'Merchandise & Aksesoris', 'Rp25.000', null, false, null, 340, 88],
            ['Tumbler Stainless KAM UGM', 'Merchandise & Aksesoris', 'Rp95.000', 'Baru', true, 'Baru dibeli 1 jam lalu', 610, 132],
            ['Jaket Lapangan Alumni', 'Perlengkapan Lapangan', 'Rp385.000', null, false, null, 450, 64],
            ['Emblem Bordir Menwa UGM', 'Merchandise & Aksesoris', 'Rp35.000', null, false, null, 275, 51],
            ['Buku Sejarah Menwa Yudha Kartika', 'Merchandise & Aksesoris', 'Rp120.000', 'Baru', false, null, 190, 30],
            ['Topi Rimba Alumni', 'Perlengkapan Lapangan', 'Rp85.000', null, false, null, 300, 47],
            ['Pin Logam Lencana Menwa', 'Merchandise & Aksesoris', 'Rp20.000', null, false, null, 210, 39],
            ['Syal Loreng KAM UGM', 'Perlengkapan Lapangan', 'Rp65.000', 'Terlaris', false, null, 505, 96],
            ['Kemeja PDL Alumni Menwa', 'Perlengkapan Lapangan', 'Rp275.000', 'Baru', true, 'Baru dibeli 10 menit lalu', 320, 45],
            ['Rompi Taktikal KAM UGM', 'Perlengkapan Lapangan', 'Rp210.000', null, false, null, 280, 38],
            ['Kopel Rim Taktikal Menwa', 'Perlengkapan Lapangan', 'Rp85.000', null, false, null, 190, 25],
            ['Sepatu Boots PDL Standar Militer', 'Perlengkapan Lapangan', 'Rp450.000', 'Terlaris', true, 'Baru dibeli 35 menit lalu', 740, 120],
            ['Tas Ransel Taktikal 3P Menwa UGM', 'Perlengkapan Lapangan', 'Rp320.000', 'Baru', false, null, 410, 58],
            ['Polo Shirt Bordir KAMENWAGAMA', 'Merchandise & Aksesoris', 'Rp135.000', 'Terlaris', true, 'Baru dibeli 15 menit lalu', 620, 95],
            ['Plakat Kristal Kenang-Kenangan Menwa', 'Merchandise & Aksesoris', 'Rp175.000', null, false, null, 150, 22],
            ['Stiker Logam & Emblem Mobil Alumni', 'Merchandise & Aksesoris', 'Rp40.000', null, false, null, 230, 40],
            ['Patch Karet (Rubber Patch) KAM UGM', 'Merchandise & Aksesoris', 'Rp30.000', null, false, null, 180, 35],
            ['Mug Keramik Eksklusif KAMENWAGAMA', 'Merchandise & Aksesoris', 'Rp55.000', 'Baru', false, null, 310, 48],
        ];

        foreach ($barang as [$name, $catName, $price, $badge, $trending, $note, $views, $orders]) {
            Product::create([
                'category_id' => $categoryModels[$catName]->id,
                'type' => 'barang',
                'name' => $name,
                'price_label' => $price,
                'description' => null,
                'badge' => $badge,
                'is_trending' => $trending,
                'trending_note' => $note,
                'views_count' => $views,
                'orders_count' => $orders,
            ]);
        }

        // name, kategori, harga, deskripsi, icon, durasi, views, orders
        $jasa = [
            ['Pelatihan Dasar Drone', 'Pelatihan & Edukasi', 'Rp1.500.000 / sesi', 'Kuasai teknologi udara masa kini lewat program pelatihan drone kami yang terstruktur. Dipandu instruktur bersertifikat BNSP, peserta akan mempelajari regulasi penerbangan, teknik manuver, hingga fotografi dan pemetaan udara menggunakan DJI terbaru. Cocok untuk pemula maupun profesional yang ingin meningkatkan kompetensi di era industri 4.0.', '🚁', '3 hari', 1240, 87],
            ['Sewa & Operator Video Booth', 'Kreatif Visual', 'Rp1.200.000 / acara', 'Video booth interaktif dengan operator berpengalaman, cocok untuk acara kampus, wisuda, hingga gathering alumni. Termasuk template cetak instan dan cadangan properti foto.', '🎥', '1 hari', 640, 52],
            ['Manajemen Media Sosial', 'Layanan Digital', 'Rp1.500.000 / bulan', 'Pengelolaan konten dan jadwal posting akun media sosial instansi atau usaha kamu, lengkap dengan laporan performa bulanan.', '📱', '1 bulan', 510, 34],
            ['Pembuatan Website Instansi/UMKM', 'Layanan Digital', 'Rp2.000.000 / proyek', 'Website profesional dan responsif, dari company profile sampai toko online, siap pakai dalam waktu singkat.', '💻', '2 minggu', 720, 41],
            ['Jasa Foto & Video Acara', 'Kreatif Visual', 'Rp800.000 / acara', 'Dokumentasi foto dan video profesional untuk acara resmi maupun santai, hasil siap tayang di hari yang sama.', '📸', '1 hari', 905, 63],
            ['Pelatihan Fotografi Lapangan', 'Pelatihan & Edukasi', 'Rp350.000 / sesi', 'Kelas praktik fotografi outdoor dengan teknik ala jurnalistik lapangan, dibimbing langsung oleh alumni fotografer profesional.', '📷', '1 hari', 380, 29],
            ['Pelatihan Kepemimpinan & PBB', 'Pelatihan & Edukasi', 'Rp600.000 / sesi', 'Program pelatihan disiplin, baris-berbaris, dan kepemimpinan ala korps untuk organisasi maupun institusi pendidikan.', '🎖️', '2 hari', 295, 22],
            ['Jasa Drone Mapping & Pemetaan', 'Layanan Digital', 'Rp1.800.000 / proyek', 'Pemetaan udara presisi tinggi untuk kebutuhan survei lahan dan konstruksi, hasil dalam format siap analisis.', '🗺️', '3 hari', 410, 18],
            ['Desain Grafis & Konten Visual', 'Kreatif Visual', 'Rp250.000 / paket', 'Desain feed, poster, dan materi visual lain yang konsisten dan menarik untuk kebutuhan promosi kamu.', '🎨', '3 hari', 355, 47],
            ['Dokumentasi Video Company Profile', 'Kreatif Visual', 'Rp3.000.000 / proyek', 'Video profil perusahaan sinematik dari konsep hingga hasil akhir, lengkap dengan naskah dan scoring musik.', '🎬', '1 minggu', 260, 15],
        ];

        foreach ($jasa as $idx => [$name, $catName, $price, $desc, $icon, $duration, $views, $orders]) {
            Product::create([
                'category_id' => $categoryModels[$catName]->id,
                'type' => 'jasa',
                'sort_order' => $idx + 1,
                'name' => $name,
                'price_label' => $price,
                'description' => $desc,
                'icon' => $icon,
                'duration_label' => $duration,
                'views_count' => $views,
                'orders_count' => $orders,
                'is_trending' => $views > 900,
                'trending_note' => $views > 900 ? 'Paling sering dilihat' : null,
            ]);
        }
    }
}
