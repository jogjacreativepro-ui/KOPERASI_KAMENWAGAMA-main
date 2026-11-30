<?php

use App\Models\Product;
use App\Models\ProductMedia;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $products = Product::all();
        foreach ($products as $product) {
            if ($product->media()->count() === 0) {
                $order = 0;
                if (! empty($product->image_path) && $product->image_path !== 'image_url') {
                    ProductMedia::create([
                        'product_id' => $product->id,
                        'type' => 'image',
                        'path' => $product->image_path,
                        'disk' => 'public',
                        'sort_order' => $order++,
                        'is_primary' => true,
                    ]);
                }
                if (! empty($product->video_path)) {
                    ProductMedia::create([
                        'product_id' => $product->id,
                        'type' => 'video',
                        'path' => $product->video_path,
                        'disk' => 'public',
                        'sort_order' => $order++,
                        'is_primary' => false,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Don't wipe newly added media in rollback
    }
};
