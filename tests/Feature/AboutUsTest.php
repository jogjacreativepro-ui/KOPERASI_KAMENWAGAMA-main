<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AboutUsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_about_us_content_fields(): void
    {
        SiteSetting::set('about_title', 'Judul Tentang Kami Awal');
        SiteSetting::set('about_paragraph_1', 'Isi paragraf satu awal.');
        SiteSetting::set('about_paragraph_2', 'Isi paragraf dua awal.');
        SiteSetting::set('about_paragraph_3', 'Isi paragraf tiga awal.');

        $response = $this->withSession(['is_admin' => true])
            ->get(route('admin.content.edit'));

        $response->assertStatus(200);
        $response->assertSee('Judul Tentang Kami Awal');
        $response->assertSee('Isi paragraf satu awal.');
        $response->assertSee('Isi paragraf dua awal.');
        $response->assertSee('Isi paragraf tiga awal.');
        $response->assertDontSee('Nomor Rekening Bank Mandiri');
        $response->assertDontSee('bank_mandiri_account');
    }

    public function test_admin_can_update_about_us_and_it_appears_on_homepage(): void
    {
        // 1. Initial State
        SiteSetting::set('about_title', 'Judul Awal');
        SiteSetting::set('about_paragraph_1', 'Paragraf 1 Awal');
        SiteSetting::set('about_paragraph_2', 'Paragraf 2 Awal');
        SiteSetting::set('about_paragraph_3', 'Paragraf 3 Awal');

        // 2. Perform Update via Admin Form
        $payload = [
            'about_title' => 'Koperasi KAMENWAGAMA Modern & Terpercaya',
            'about_paragraph_1' => 'Paragraf 1 Baru: Kami hadir untuk mempererat silaturahmi seluruh alumni Menwa UGM.',
            'about_paragraph_2' => 'Paragraf 2 Baru: Berbagai kebutuhan atribut resmi, merchandise, dan jasa tersedia lengkap.',
            'about_paragraph_3' => 'Paragraf 3 Baru: Transaksi aman, transparan, dan berdampak langsung bagi kemandirian organisasi.',
        ];

        $response = $this->withSession(['is_admin' => true])
            ->put(route('admin.content.update'), $payload);

        $response->assertRedirect(route('admin.content.edit'));
        $response->assertSessionHas('status', 'Konten Tentang Kami dan halaman berhasil diperbarui.');

        // 3. Verify Database Persistence
        $this->assertEquals('Koperasi KAMENWAGAMA Modern & Terpercaya', SiteSetting::where('key', 'about_title')->value('value'));
        $this->assertEquals('Paragraf 1 Baru: Kami hadir untuk mempererat silaturahmi seluruh alumni Menwa UGM.', SiteSetting::where('key', 'about_paragraph_1')->value('value'));
        $this->assertEquals('Paragraf 2 Baru: Berbagai kebutuhan atribut resmi, merchandise, dan jasa tersedia lengkap.', SiteSetting::where('key', 'about_paragraph_2')->value('value'));
        $this->assertEquals('Paragraf 3 Baru: Transaksi aman, transparan, dan berdampak langsung bagi kemandirian organisasi.', SiteSetting::where('key', 'about_paragraph_3')->value('value'));

        // 4. Verify Homepage Displays Updated Content Dinamically
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Koperasi KAMENWAGAMA Modern & Terpercaya');
        $homeResponse->assertSee('Paragraf 1 Baru: Kami hadir untuk mempererat silaturahmi seluruh alumni Menwa UGM.');
        $homeResponse->assertSee('Paragraf 2 Baru: Berbagai kebutuhan atribut resmi, merchandise, dan jasa tersedia lengkap.');
        $homeResponse->assertSee('Paragraf 3 Baru: Transaksi aman, transparan, dan berdampak langsung bagi kemandirian organisasi.');

        // 5. Verify Persistence After Another Fresh Request (Simulating Page Refresh)
        $refreshResponse = $this->get(route('home'));
        $refreshResponse->assertStatus(200);
        $refreshResponse->assertSee('Koperasi KAMENWAGAMA Modern & Terpercaya');
        $refreshResponse->assertSee('Paragraf 1 Baru: Kami hadir untuk mempererat silaturahmi seluruh alumni Menwa UGM.');
        $refreshResponse->assertSee('Paragraf 2 Baru: Berbagai kebutuhan atribut resmi, merchandise, dan jasa tersedia lengkap.');
        $refreshResponse->assertSee('Paragraf 3 Baru: Transaksi aman, transparan, dan berdampak langsung bagi kemandirian organisasi.');
    }

    public function test_updating_with_partial_paragraphs_renders_properly(): void
    {
        $payload = [
            'about_title' => 'Judul Baru Parsial',
            'about_paragraph_1' => 'Hanya paragraf 1 yang diisi.',
            'about_paragraph_2' => 'Hanya paragraf 2 yang diisi.',
            'about_paragraph_3' => '',
        ];

        $this->withSession(['is_admin' => true])
            ->put(route('admin.content.update'), $payload);

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Judul Baru Parsial');
        $homeResponse->assertSee('Hanya paragraf 1 yang diisi.');
        $homeResponse->assertSee('Hanya paragraf 2 yang diisi.');
        $this->assertEmpty(SiteSetting::where('key', 'about_paragraph_3')->value('value'));
    }

    public function test_admin_can_update_kontak_and_it_appears_on_homepage(): void
    {
        $payload = [
            'contact_title' => 'Hubungi Pengurus Koperasi',
            'contact_description' => 'Silakan hubungi WhatsApp atau email kami untuk pertanyaan seputar seragam dan atribut.',
            'whatsapp_number' => '628999888777',
            'footer_email' => 'admin@kamenwagama.org',
            'cod_location' => 'Mako Menwa UGM, Jl. Kaliurang Km 4',
        ];

        $response = $this->withSession(['is_admin' => true])
            ->put(route('admin.content.update'), $payload);

        $response->assertRedirect(route('admin.content.edit'));

        $this->assertEquals('Hubungi Pengurus Koperasi', SiteSetting::where('key', 'contact_title')->value('value'));
        $this->assertEquals('628999888777', SiteSetting::where('key', 'whatsapp_number')->value('value'));
        $this->assertEquals('admin@kamenwagama.org', SiteSetting::where('key', 'footer_email')->value('value'));

        $home = $this->get(route('home'));
        $home->assertStatus(200);
        $home->assertSee('Hubungi Pengurus Koperasi');
        $home->assertSee('Silakan hubungi WhatsApp atau email kami');
        $home->assertSee('Mako Menwa UGM, Jl. Kaliurang Km 4');
        $home->assertSee('admin@kamenwagama.org');
        $home->assertSee('628999888777');
    }

    public function test_admin_can_update_footer_and_it_appears_on_user_pages(): void
    {
        $payload = [
            'footer_brand_name' => 'KOPERASI RESMI KAMENWAGAMA',
            'footer_description' => 'Wadah ekonomi dan pemberdayaan terpercaya alumni Resimen Mahasiswa UGM.',
            'footer_copyright' => 'Hak Cipta Terdaftar Koperasi KAMENWAGAMA Yogyakarta.',
        ];

        $response = $this->withSession(['is_admin' => true])
            ->put(route('admin.content.update'), $payload);

        $response->assertRedirect(route('admin.content.edit'));

        $this->assertEquals('KOPERASI RESMI KAMENWAGAMA', SiteSetting::where('key', 'footer_brand_name')->value('value'));
        $this->assertEquals('Wadah ekonomi dan pemberdayaan terpercaya alumni Resimen Mahasiswa UGM.', SiteSetting::where('key', 'footer_description')->value('value'));
        $this->assertEquals('Hak Cipta Terdaftar Koperasi KAMENWAGAMA Yogyakarta.', SiteSetting::where('key', 'footer_copyright')->value('value'));

        // Cek halaman beranda
        $home = $this->get(route('home'));
        $home->assertStatus(200);
        $home->assertSee('KOPERASI RESMI KAMENWAGAMA');
        $home->assertSee('Wadah ekonomi dan pemberdayaan terpercaya alumni Resimen Mahasiswa UGM.');
        $home->assertSee('Hak Cipta Terdaftar Koperasi KAMENWAGAMA Yogyakarta.');

        // Cek halaman etalase produk
        $produk = $this->get(route('produk.index'));
        $produk->assertStatus(200);
        $produk->assertSee('KOPERASI RESMI KAMENWAGAMA');
        $produk->assertSee('Wadah ekonomi dan pemberdayaan terpercaya alumni Resimen Mahasiswa UGM.');
    }

    public function test_admin_can_update_logo_and_brand_identity(): void
    {
        Storage::fake('public');

        $fakeLogo = UploadedFile::fake()->create('custom-logo.png', 50, 'image/png');

        $payload = [
            'site_brand_title' => 'KOPERASI HEBAT',
            'site_brand_sub' => 'Alumni Kebanggaan UGM',
            'site_logo_file' => $fakeLogo,
        ];

        $response = $this->withSession(['is_admin' => true])
            ->put(route('admin.content.update'), $payload);

        $response->assertRedirect(route('admin.content.edit'));

        $this->assertEquals('KOPERASI HEBAT', SiteSetting::where('key', 'site_brand_title')->value('value'));
        $this->assertEquals('Alumni Kebanggaan UGM', SiteSetting::where('key', 'site_brand_sub')->value('value'));

        $savedPath = SiteSetting::where('key', 'site_logo')->value('value');
        $this->assertNotEmpty($savedPath);
        Storage::disk('public')->assertExists($savedPath);

        // Cek halaman beranda
        $home = $this->get(route('home'));
        $home->assertStatus(200);
        $home->assertSee('KOPERASI HEBAT');
        $home->assertSee('Alumni Kebanggaan UGM');
        $home->assertSee($savedPath);

        // Reset logo ke default
        $resetResponse = $this->withSession(['is_admin' => true])
            ->put(route('admin.content.update'), [
                'reset_site_logo' => '1',
            ]);

        $resetResponse->assertRedirect(route('admin.content.edit'));
        $this->assertEquals('', SiteSetting::where('key', 'site_logo')->value('value'));
        Storage::disk('public')->assertMissing($savedPath);

        // Cek kembali beranda memakai Logo.png
        $homeAfterReset = $this->get(route('home'));
        $homeAfterReset->assertSee('images/Logo.png');
    }
}
