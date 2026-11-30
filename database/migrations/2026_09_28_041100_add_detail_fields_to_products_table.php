<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->text('specification')->nullable()->after('description');
            $table->integer('stock')->default(0)->after('price');
            $table->decimal('rating', 3, 2)->default(0)->after('orders_count');
            $table->integer('review_count')->default(0)->after('rating');
            $table->integer('sold_count')->default(0)->after('review_count');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['slug', 'specification', 'stock', 'rating', 'review_count', 'sold_count']);
        });
    }
};
