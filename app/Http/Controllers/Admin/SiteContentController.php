<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SiteContentController extends Controller
{
    public function edit()
    {
        return view('admin.content.edit');
    }

    public function update(Request $request)
    {
        try {
            $data = $request->except(['_token', '_method']);

            // 0. Handle upload / reset Logo Brand
            if ($request->hasFile('site_logo_file')) {
                $request->validate([
                    'site_logo_file' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
                ]);

                $oldLogo = SiteSetting::get('site_logo');
                if (! empty($oldLogo) && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }

                $logoPath = $request->file('site_logo_file')->store('logo', 'public');
                SiteSetting::set('site_logo', $logoPath, 'brand');
            } elseif ($request->boolean('reset_site_logo')) {
                $oldLogo = SiteSetting::get('site_logo');
                if (! empty($oldLogo) && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
                SiteSetting::set('site_logo', '', 'brand');
            }
            unset($data['site_logo_file'], $data['reset_site_logo']);

            // 1. Simpan judul Tentang Kami jika ada
            if ($request->has('about_title')) {
                SiteSetting::set('about_title', trim((string) $request->input('about_title')), 'about');
                unset($data['about_title']);
            }

            // 2. Kumpulkan dan simpan paragraf Tentang Kami
            $paragraphs = [];

            // Dukung input spesifik (about_paragraph_1, about_paragraph_2, about_paragraph_3)
            if ($request->hasAny(['about_paragraph_1', 'about_paragraph_2', 'about_paragraph_3'])) {
                for ($i = 1; $i <= 3; $i++) {
                    $key = "about_paragraph_{$i}";
                    $val = trim((string) $request->input($key, ''));
                    SiteSetting::set($key, $val, 'about');
                    if ($val !== '') {
                        $paragraphs[] = $val;
                    }
                    unset($data[$key]);
                }
            } elseif ($request->has('about_paragraphs') && is_array($request->input('about_paragraphs'))) {
                // Kompatibilitas jika disubmit lewat array dinamis
                $rawParagraphs = $request->input('about_paragraphs', []);
                foreach ($rawParagraphs as $index => $p) {
                    $trimmed = trim((string) $p);
                    if ($trimmed !== '') {
                        $paragraphs[] = $trimmed;
                    }
                    $slot = $index + 1;
                    if ($slot <= 3) {
                        SiteSetting::set("about_paragraph_{$slot}", $trimmed, 'about');
                    }
                }
            }

            // Selalu sinkronkan key about_paragraphs (JSON)
            if (! empty($paragraphs) || $request->hasAny(['about_paragraph_1', 'about_paragraph_2', 'about_paragraph_3', 'about_paragraphs'])) {
                SiteSetting::set('about_paragraphs', json_encode($paragraphs, JSON_UNESCAPED_UNICODE), 'about');
            }

            unset($data['about_paragraphs'], $data['has_about_section']);

            // 3. Simpan setting lainnya (Hero, Footer, Kontak WhatsApp, Pengiriman, dll)
            foreach ($data as $key => $value) {
                SiteSetting::set($key, is_string($value) ? trim($value) : $value);
            }

            // 4. Pastikan semua cache Tentang Kami dibersihkan seketika
            SiteSetting::clearAboutCache();

            return redirect()->route('admin.content.edit')->with('status', 'Konten Tentang Kami dan halaman berhasil diperbarui.');
        } catch (\Throwable $e) {
            Log::error('Gagal memperbarui konten: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);

            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan perubahan: '.$e->getMessage());
        }
    }
}
