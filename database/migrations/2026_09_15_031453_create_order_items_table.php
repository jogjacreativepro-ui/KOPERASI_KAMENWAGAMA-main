<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('item_type'); // 'barang' atau 'jasa'
            $table->unsignedBigInteger('item_id'); // id produk terkait (tanpa FK ketat, biar aman kalau produk dihapus)
            $table->string('item_name'); // disimpan terpisah, jaga-jaga produk aslinya diedit/dihapus
            $table->unsignedBigInteger('price');
            $table->integer('qty')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
