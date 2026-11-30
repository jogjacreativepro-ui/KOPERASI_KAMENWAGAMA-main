<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_code',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'customer_note',
        'total_amount',
        'status',
        'payment_method',
        'stock_restored',
        'xendit_invoice_id',
        'xendit_invoice_url',
    ];

    protected $hidden = [
        'access_token',
    ];

    protected $casts = [
        'stock_restored' => 'boolean',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kembalikan stok barang dari semua item order ini.
     * Hanya diproses satu kali (idempotent via stock_restored flag).
     * Jasa tidak memiliki stok, dilewati.
     *
     * @return bool true jika restock berhasil dilakukan, false jika sudah pernah dilakukan
     */
    public function restoreStock(): bool
    {
        // Reload fresh agar tidak ada race condition dari cache
        $this->refresh();

        if ($this->stock_restored) {
            return false; // Sudah pernah direstock, skip
        }

        $items = $this->items()->where('item_type', 'barang')->get();

        if ($items->isEmpty()) {
            // Tandai tetap agar tidak diproses lagi (order jasa murni)
            $this->update(['stock_restored' => true]);

            return true;
        }

        DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                $product = Product::find($item->item_id);
                if ($product) {
                    $product->increment('stock', $item->qty);
                    // Kurangi orders_count tanpa menjadi negatif
                    $product->update([
                        'orders_count' => max(0, (int) $product->orders_count - (int) $item->qty),
                    ]);
                }
            }
            $this->update(['stock_restored' => true]);
        });

        return true;
    }

    /**
     * Booted model listener untuk otomatis update timestamp pembelian pada produk.
     */
    protected static function booted()
    {
        static::creating(function (Order $order) {
            if (empty($order->access_token)) {
                $order->access_token = Str::random(40);
            }
        });

        static::saved(function (Order $order) {
            $status = strtolower($order->status ?? '');
            if (in_array($status, static::successfulStatuses())) {
                $order->updateProductsLatestPurchasedAt();
            } elseif (in_array($status, array_merge(static::restoreStatuses(), ['failed']))) {
                $order->recalculateProductsLatestPurchasedAt();
            }
        });
    }

    /**
     * Dapatkan token akses acak yang aman untuk pesanan ini.
     */
    public function getAccessToken(): string
    {
        if (empty($this->access_token)) {
            $token = Str::random(40);
            $this->forceFill(['access_token' => $token])->saveQuietly();
        }

        return $this->access_token;
    }

    /**
     * Update latest_purchased_at pada seluruh produk dalam order ini.
     */
    public function updateProductsLatestPurchasedAt(): void
    {
        $time = $this->created_at ?? now();
        $items = $this->items()->get();
        foreach ($items as $item) {
            if ($item->item_id) {
                Product::where('id', $item->item_id)->update([
                    'latest_purchased_at' => $time,
                ]);
            }
        }
    }

    /**
     * Hitung ulang latest_purchased_at dari transaksi berhasil lainnya jika order ini dibatalkan/expired/gagal.
     */
    public function recalculateProductsLatestPurchasedAt(): void
    {
        $items = $this->items()->get();
        foreach ($items as $item) {
            if ($item->item_id) {
                $latestValidItem = OrderItem::where('item_id', $item->item_id)
                    ->whereHas('order', function ($q) {
                        $q->whereIn('status', static::successfulStatuses());
                    })
                    ->latest('created_at')
                    ->first();

                Product::where('id', $item->item_id)->update([
                    'latest_purchased_at' => $latestValidItem ? $latestValidItem->created_at : null,
                ]);
            }
        }
    }

    /**
     * Status pesanan yang dianggap berhasil/valid sebagai pembelian aktual.
     */
    public static function successfulStatuses(): array
    {
        return ['paid', 'diproses', 'dikirim', 'selesai', 'settled'];
    }

    /**
     * Resolves route binding by ID or order_code.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return is_numeric($value)
            ? ($this->where('id', $value)->first() ?? $this->where('order_code', $value)->firstOrFail())
            : $this->where('order_code', $value)->firstOrFail();
    }

    /**
     * Status yang memicu pengembalian stok.
     */
    public static function restoreStatuses(): array
    {
        return ['cancelled', 'canceled', 'expired', 'dibatalkan'];
    }
}
