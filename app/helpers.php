<?php

use App\Models\SiteSetting;

if (! function_exists('setting')) {
    function setting(string $key, string $default = ''): string
    {
        return SiteSetting::get($key, $default);
    }
}

if (! function_exists('about_paragraphs')) {
    function about_paragraphs(): array
    {
        return SiteSetting::getAboutParagraphs();
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(?string $itemName = null, ?string $customMessage = null): string
    {
        $rawNumber = setting('whatsapp_number');
        if (empty($rawNumber)) {
            return '#';
        }

        // Ambil hanya digit angka
        $phone = preg_replace('/[^0-9]/', '', $rawNumber);

        // Jika diawali 0, ganti dengan kode negara 62
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        if (empty($phone)) {
            return '#';
        }

        if (! empty($customMessage)) {
            $message = $customMessage;
        } elseif (! empty($itemName)) {
            $message = "Halo Koperasi KAMENWAGAMA 👋\nSaya tertarik dengan ".trim($itemName).".\nApakah masih tersedia dan bisa mendapatkan informasi lebih lanjut?";
        } else {
            $message = "Halo Koperasi KAMENWAGAMA 👋\nSaya ingin bertanya mengenai barang atau jasa yang tersedia.\nMohon informasinya, terima kasih.";
        }

        return 'https://wa.me/'.$phone.'?text='.urlencode($message);
    }
}

if (! function_exists('site_logo_url')) {
    function site_logo_url(): string
    {
        $customLogo = setting('site_logo');
        if (! empty($customLogo)) {
            if (str_starts_with($customLogo, 'http://') || str_starts_with($customLogo, 'https://') || str_starts_with($customLogo, 'data:')) {
                return $customLogo;
            }

            return asset('storage/'.ltrim($customLogo, '/'));
        }

        return asset('images/Logo.png');
    }
}

if (! function_exists('site_brand_title')) {
    function site_brand_title(): string
    {
        $title = setting('site_brand_title');

        return ! empty($title) ? $title : 'KOPERASI';
    }
}

if (! function_exists('site_brand_sub')) {
    function site_brand_sub(): string
    {
        $sub = setting('site_brand_sub');

        return ! empty($sub) ? $sub : 'Keluarga Alumni Menwa UGM';
    }
}
