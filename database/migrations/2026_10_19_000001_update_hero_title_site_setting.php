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
        $newTitle = 'Belanja &amp; Temukan<br>Layanan <span class="hero-accent">KAMENWAGAMA</span>';

        DB::table('site_settings')
            ->where('key', 'hero_title')
            ->where(function ($query) {
                $query->where('value', 'LIKE', '%DARI KORPS%')
                    ->orWhereNull('value')
                    ->orWhere('value', '');
            })
            ->update(['value' => $newTitle]);

        Cache::forget('setting:hero_title');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
