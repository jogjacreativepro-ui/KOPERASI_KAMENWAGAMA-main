<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'sort_order')) {
            Schema::table('products', function (Blueprint $table) {
                $table->integer('sort_order')->default(0)->after('type');
            });

            // Beri urutan awal berurutan untuk jasa yang sudah ada (1, 2, 3...) berdasarkan ID
            $services = DB::table('products')->where('type', 'jasa')->orderBy('id', 'asc')->get();
            $order = 1;
            foreach ($services as $service) {
                DB::table('products')->where('id', $service->id)->update(['sort_order' => $order++]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'sort_order')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('sort_order');
            });
        }
    }
};
