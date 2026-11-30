<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $items = DB::table('products')->where('type', 'barang')->orderBy('id', 'asc')->get();
        $order = 1;
        foreach ($items as $item) {
            DB::table('products')->where('id', $item->id)->update(['sort_order' => $order++]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
