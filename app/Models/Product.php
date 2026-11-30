<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'type',
        'sort_order',
        'name',
        'price_label',
        'price',
        'description',
        'specification',
        'image_path',
        'video_path',
        'badge',
        'is_trending',
        'trending_note',
        'icon',
        'duration_label',
        'views_count',
        'orders_count',
        'stock',
        'rating',
        'review_count',
        'slug',
        'latest_purchased_at',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_trending' => 'boolean',
        'rating' => 'float',
        'review_count' => 'integer',
        'latest_purchased_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->latest();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'item_id');
    }

    /**
     * Mengambil timestamp pembelian terakhir yang valid/berhasil.
     */
    public function latestPurchasedAt(): ?Carbon
    {
        if ($this->latest_purchased_at) {
            return $this->latest_purchased_at;
        }

        $latestItem = $this->orderItems()
            ->whereHas('order', function ($q) {
                $q->whereIn('status', Order::successfulStatuses());
            })
            ->latest('created_at')
            ->first();

        if ($latestItem) {
            $time = $latestItem->created_at;
            $this->updateQuietly(['latest_purchased_at' => $time]);

            return $time;
        }

        return null;
    }

    /**
     * Menghasilkan teks relatif bahasa Indonesia natural untuk transaksi terakhir.
     * Contoh: "Baru dibeli 4 menit yang lalu", "Baru dibeli 1 jam yang lalu"
     * Mengembalikan null jika belum pernah ada transaksi berhasil.
     */
    public function getLatestPurchaseLabelAttribute(): ?string
    {
        $timestamp = $this->latestPurchasedAt();
        if (! $timestamp) {
            return null;
        }

        return static::formatPurchasedAgo($timestamp);
    }

    /**
     * Format waktu relatif bahasa Indonesia natural tanpa angka acak/data palsu.
     */
    public static function formatPurchasedAgo($timestamp): ?string
    {
        if (! $timestamp) {
            return null;
        }

        $carbon = $timestamp instanceof Carbon ? $timestamp : Carbon::parse($timestamp);
        $diffInSeconds = abs((int) $carbon->diffInSeconds(now()));

        if ($diffInSeconds < 60) {
            return 'Baru saja dibeli';
        }

        $diffInMinutes = (int) floor($diffInSeconds / 60);
        if ($diffInMinutes < 60) {
            return "Baru dibeli {$diffInMinutes} menit yang lalu";
        }

        $diffInHours = (int) floor($diffInMinutes / 60);
        if ($diffInHours < 24) {
            return "Baru dibeli {$diffInHours} jam yang lalu";
        }

        $diffInDays = (int) floor($diffInHours / 24);
        if ($diffInDays < 7) {
            return "Baru dibeli {$diffInDays} hari yang lalu";
        }

        $diffInWeeks = (int) floor($diffInDays / 7);
        if ($diffInWeeks < 4) {
            return "Baru dibeli {$diffInWeeks} minggu yang lalu";
        }

        $diffInMonths = (int) floor($diffInDays / 30);
        if ($diffInMonths < 12) {
            return "Baru dibeli {$diffInMonths} bulan yang lalu";
        }

        $diffInYears = (int) floor($diffInDays / 365);

        return "Baru dibeli {$diffInYears} tahun yang lalu";
    }

    /**
     * Recalculate average rating and review_count based on reviews.
     */
    public function recalculateRating(): void
    {
        $count = $this->reviews()->count();
        $avg = $count > 0 ? round($this->reviews()->avg('rating'), 1) : 0;

        $this->rating = $avg;
        $this->review_count = $count;
        $this->save();
    }

    /**
     * All media items (photos + videos) ordered by sort_order.
     */
    public function media(): HasMany
    {
        return $this->hasMany(ProductMedia::class)->orderBy('sort_order');
    }

    /**
     * Only images, ordered.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductMedia::class)
            ->where('type', 'image')
            ->orderBy('sort_order');
    }

    /**
     * Only videos, ordered.
     */
    public function videos(): HasMany
    {
        return $this->hasMany(ProductMedia::class)
            ->where('type', 'video')
            ->orderBy('sort_order');
    }

    /**
     * The primary image media record.
     */
    public function primaryMedia(): ?ProductMedia
    {
        return $this->media
            ->where('type', 'image')
            ->where('is_primary', true)
            ->first()
            ?? $this->media->where('type', 'image')->first();
    }

    /**
     * Returns the URL for the primary/main product image.
     * Falls back to legacy image_path, then placeholder.
     */
    public function imageUrl(): string
    {
        // Try new media system first
        $primary = $this->relationLoaded('media')
            ? $this->primaryMedia()
            : $this->media()->where('type', 'image')->orderByDesc('is_primary')->orderBy('sort_order')->first();

        if ($primary) {
            return $primary->url();
        }

        // Legacy fallback
        if (empty($this->image_path) || $this->image_path === 'image_url') {
            return asset('images/product_placeholder.jpg');
        }

        return str_starts_with($this->image_path, 'http')
            ? $this->image_path
            : asset('storage/'.$this->image_path);
    }
}
