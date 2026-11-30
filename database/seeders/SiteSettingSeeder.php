<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // Hero
            'hero_eyebrow' => ['Koperasi resmi keluarga alumni Menwa UGM', 'hero'],
            'hero_title' => ['Belanja &amp; Temukan<br>Layanan <span class="hero-accent">KAMENWAGAMA</span>', 'hero'],
            'hero_paragraph' => ['Etalase barang dan jasa yang dikelola langsung oleh pengurus koperasi alumni. Setiap pembelian turut mendukung kegiatan dan kesejahteraan keluarga besar Menwa UGM.', 'hero'],

            // Tentang Kami
            'about_title' => ['Tentang Kami', 'about'],
            'about_paragraphs' => [json_encode([
                'Koperasi Keluarga Alumni Menwa Universitas Gadjah Mada (KAM UGM) adalah wadah usaha bersama yang dikelola langsung oleh pengurus alumni untuk mendukung kesejahteraan anggota. Kami menghadirkan etalase barang dan jasa berkualitas dengan harga bersahabat, sekaligus membuka peluang kolaborasi antar alumni di berbagai bidang.',
                'Setiap transaksi yang terjadi di koperasi ini turut mendukung kegiatan sosial, pelatihan, dan program pemberdayaan anggota keluarga besar Menwa UGM.',
                'Melalui koperasi ini, anggota dapat saling mendukung dan membangun jaringan profesional yang kuat di berbagai bidang kehidupan bermasyarakat.',
            ], JSON_UNESCAPED_UNICODE), 'about'],
            'about_paragraph_1' => ['Koperasi Keluarga Alumni Menwa Universitas Gadjah Mada (KAM UGM) adalah wadah usaha bersama yang dikelola langsung oleh pengurus alumni untuk mendukung kesejahteraan anggota. Kami menghadirkan etalase barang dan jasa berkualitas dengan harga bersahabat, sekaligus membuka peluang kolaborasi antar alumni di berbagai bidang.', 'about'],
            'about_paragraph_2' => ['Setiap transaksi yang terjadi di koperasi ini turut mendukung kegiatan sosial, pelatihan, dan program pemberdayaan anggota keluarga besar Menwa UGM.', 'about'],
            'about_paragraph_3' => ['Melalui koperasi ini, anggota dapat saling mendukung dan membangun jaringan profesional yang kuat di berbagai bidang kehidupan bermasyarakat.', 'about'],

            // Kontak
            'contact_title' => ['Temukan Barang & Layanan yang Kamu Butuhkan', 'contact'],
            'contact_description' => ['Bergabung bersama anggota Koperasi KAMENWAGAMA dan nikmati kemudahan berbelanja perlengkapan serta layanan terpercaya', 'contact'],
            'whatsapp_number' => ['6281333149801', 'contact'],
            'footer_phone' => ['+62 812-0000-0000', 'contact'],
            'cod_location' => ['Markas Komando Batalyon 1/Menwa UGM, Bulaksumur, Yogyakarta', 'contact'],

            // Pengiriman
            'shipping_name' => ['Reguler (Standar Koperasi)', 'shipping'],
            'shipping_cost' => ['Rp0 (Gratis)', 'shipping'],

            // Footer
            'footer_brand_name' => ['KOPERASI KAMENWAGAMA', 'footer'],
            'footer_description' => ['Etalase resmi barang dan jasa Keluarga Alumni Menwa Universitas Gadjah Mada', 'footer'],
            'footer_copyright' => ['Hak Cipta Koperasi KAMENWAGAMA. All rights reserved.', 'footer'],
        ];

        foreach ($defaults as $key => [$value, $group]) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        }
    }
}
