<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function get(string $key, string $default = ''): string
    {
        return Cache::rememberForever("setting:{$key}", function () use ($key, $default) {
            $record = static::where('key', $key)->first();
            if ($record !== null) {
                return (string) ($record->value ?? '');
            }

            return $default;
        });
    }

    public static function set(string $key, ?string $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        Cache::forget("setting:{$key}");

        if (str_starts_with($key, 'about_')) {
            static::clearAboutCache();
        }
    }

    /**
     * Membersihkan seluruh cache yang berkaitan dengan Tentang Kami.
     */
    public static function clearAboutCache(): void
    {
        Cache::forget('setting:about_title');
        Cache::forget('setting:about_paragraphs');
        for ($i = 1; $i <= 10; $i++) {
            Cache::forget("setting:about_paragraph_{$i}");
        }
    }

    /**
     * Mengambil daftar paragraf Tentang Kami secara dinamis.
     * Mengembalikan array string paragraf yang valid.
     *
     * @return array<string>
     */
    public static function getAboutParagraphs(): array
    {
        return Cache::rememberForever('setting:about_paragraphs', function () {
            // 1. Prioritaskan pembacaan langsung dari about_paragraph_1, about_paragraph_2, about_paragraph_3, dst.
            $paragraphs = [];
            for ($i = 1; $i <= 10; $i++) {
                $val = static::where('key', "about_paragraph_{$i}")->value('value');
                if ($val !== null && trim($val) !== '') {
                    $paragraphs[] = trim($val);
                }
            }
            if (! empty($paragraphs)) {
                return $paragraphs;
            }

            // 2. Cek apakah ada key 'about_paragraphs' (JSON)
            $setting = static::where('key', 'about_paragraphs')->first();
            if ($setting && $setting->value !== null && trim($setting->value) !== '' && trim($setting->value) !== '[]') {
                $decoded = json_decode($setting->value, true);
                if (is_array($decoded)) {
                    $filtered = array_values(array_filter(array_map('trim', $decoded), fn ($p) => $p !== ''));
                    if (! empty($filtered)) {
                        return $filtered;
                    }
                }
            }

            // 3. Fallback awal jika database belum diisi
            return [
                'Koperasi KAMENWAGAMA didirikan sebagai wadah kebersamaan dan kemandirian ekonomi bagi para alumni Resimen Mahasiswa Universitas Gadjah Mada.',
                'Kami berkomitmen untuk menyediakan produk-produk berkualitas tinggi yang mendukung kegiatan anggota dan melestarikan semangat kors korps alumni.',
                'Melalui koperasi ini, anggota dapat saling mendukung dan membangun jaringan profesional yang kuat di berbagai bidang kehidupan bermasyarakat.',
            ];
        });
    }
}
