<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['barang', 'jasa']);
            $table->string('name');
            $table->string('price_label'); // contoh: "Rp150.000" atau "Mulai Rp450.000"
            $table->text('description')->nullable(); // narasi jasa / deskripsi barang
            $table->string('image_path')->nullable();
            $table->string('video_path')->nullable();
            $table->string('badge')->nullable(); // "Terlaris" / "Baru"
            $table->boolean('is_trending')->default(false);
            $table->string('trending_note')->nullable(); // "Baru dibeli 4 menit lalu" dll
            $table->string('icon')->nullable(); // emoji untuk kartu jasa, misal 🚁
            $table->string('duration_label')->nullable(); // khusus jasa, misal "3 hari"
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('orders_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
