<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $styledTitle = 'Belanja <span class="hero-amp">&amp;</span> Temukan<br>Layanan <span class="hero-accent">KAMENWAGAMA</span>';

        DB::table('site_settings')
            ->where('key', 'hero_title')
            ->update(['value' => $styledTitle]);

        Cache::forget('setting:hero_title');
        Cache::flush();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
