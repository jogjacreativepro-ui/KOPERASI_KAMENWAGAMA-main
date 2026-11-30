<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * "Beli Sekarang" â€” checkout 1 barang langsung, tanpa lewat cart.
     */
    public function beliSatu(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->query('qty', 1));

        return view('checkout.form', [
            'mode' => 'single',
            'product' => $product,
            'qty' => $qty,
            'total' => $product->price * $qty,
        ]);
    }

    /**
     * Checkout dari isi keranjang.
     */
    public function beliKeranjang(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Keranjang kamu masih kosong.');
        }

        $items = Product::whereIn('id', array_keys($cart))
            ->get()
            ->map(function ($product) use ($cart) {
                $product->qty = $cart[$product->id];
                $product->subtotal = $product->price * $product->qty;

                return $product;
            });

        $total = $items->sum('subtotal');

        return view('checkout.form', [
            'mode' => 'cart',
            'items' => $items,
            'total' => $total,
        ]);
    }

    /**
     * "Pesan Sekarang" untuk jasa.
     */
    public function beliJasa(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->query('qty', 1));

        return view('checkout.form', [
            'mode' => 'jasa',
            'product' => $product,
            'qty' => $qty,
            'total' => $product->price * $qty,
        ]);
    }

    /**
     * Proses form checkout -> bikin Order -> panggil Xendit -> redirect ke invoice.
     */
    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email',
            'customer_address' => 'nullable|string',
            'customer_note' => 'nullable|string|max:1000',
            'mode' => 'required|in:single,cart,jasa',
            'product_id' => 'required_if:mode,single,jasa|exists:products,id',
            'payment_method' => 'nullable|string|in:qris,va,ewallet,credit_card,manual_transfer,cod',
            'payment_channel' => 'nullable|string|max:50',
        ]);

        $paymentMethod = $request->input('payment_method', 'qris');
        $paymentChannel = $request->input('payment_channel', 'qris');

        // Susun daftar item yang mau di-checkout
        if ($request->mode === 'cart') {
            $cart = $request->session()->get('cart', []);

            if (empty($cart)) {
                return back()->withErrors('Keranjang kosong.');
            }

            $products = Product::whereIn('id', array_keys($cart))->get();
            $lines = $products->map(fn ($p) => ['product' => $p, 'qty' => $cart[$p->id]]);
        } else {
            $product = Product::findOrFail($request->product_id);
            $qty = max(1, (int) $request->input('qty', 1));
            $lines = collect([['product' => $product, 'qty' => $qty]]);
        }

        $total = $lines->sum(fn ($line) => $line['product']->price * $line['qty']);

        // 1. Validasi Stok
        foreach ($lines as $line) {
            if ($line['product']->type === 'barang' && $line['qty'] > $line['product']->stock) {
                return back()->withErrors('Checkout dibatalkan karena stok '.$line['product']->name.' tidak mencukupi (Sisa: '.$line['product']->stock.').');
            }
        }

        // 2. Buat Order & Kurangi Stok
        $orderCode = 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        try {
            DB::beginTransaction();

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_code' => $orderCode,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'customer_address' => $request->customer_address,
                'customer_note' => $request->customer_note,
                'total_amount' => $total,
                'status' => 'pending',
                'payment_method' => $paymentMethod,
            ]);

            foreach ($lines as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'item_type' => $line['product']->type, // 'barang' atau 'jasa'
                    'item_id' => $line['product']->id,
                    'item_name' => $line['product']->name,
                    'price' => $line['product']->price,
                    'qty' => $line['qty'],
                ]);

                // Kurangi stok & naikkan counter hanya untuk barang
                if ($line['product']->type === 'barang') {
                    $line['product']->decrement('stock', $line['qty']);
                    $line['product']->increment('orders_count', $line['qty']);
                }
            }

            DB::commit();

            // Otorisasi sesi pemesan lokal agar dapat melihat status pesanannya
            $request->session()->push('authorized_order_ids', $order->id);
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors('Terjadi kesalahan sistem saat memproses pesanan. Silakan coba lagi.');
        }

        // 1. Jikalau metode manual transfer atau COD (tanpa gateway Xendit)
        if (in_array($paymentMethod, ['manual_transfer', 'cod'])) {
            $order->update([
                'status' => 'pending',
                'xendit_invoice_url' => route('checkout.success', [
                    'order' => $order->id,
                    'token' => $order->getAccessToken(),
                ]),
            ]);

            if ($request->mode === 'cart') {
                $request->session()->forget('cart');
            }

            return redirect()->route('checkout.success', $order->id)
                ->with('payment_method', $paymentMethod)
                ->with('payment_channel', $paymentChannel);
        }

        // 2. Metode Pembayaran Online via Xendit Gateway
        $secretKey = config('services.xendit.secret_key');
        if (empty($secretKey)) {
            $order->update(['status' => 'failed']);
            $order->restoreStock();

            return back()
                ->withInput()
                ->withErrors('Metode pembayaran online belum dikonfigurasi oleh admin. Silakan pilih metode Bayar di Tempat (COD).');
        }

        $channelLabel = strtoupper(str_replace('_', ' ', $paymentChannel ?: $paymentMethod));
        $payload = [
            'external_id' => $order->order_code,
            'amount' => (int) $order->total_amount,
            'payer_email' => $order->customer_email ?: 'guest@koperasi.id',
            'description' => 'Pembayaran Order '.$order->order_code.' via '.$channelLabel,
            'success_redirect_url' => route('checkout.success', [
                'order' => $order->id,
                'token' => $order->getAccessToken(),
            ]),
            'failure_redirect_url' => route('checkout.failed', [
                'order' => $order->id,
                'token' => $order->getAccessToken(),
            ]),
        ];

        // Batasi invoice ke metode pilihan pembeli agar halaman Xendit langsung menampilkannya
        $paymentMethods = $this->xenditPaymentMethods($paymentMethod, $paymentChannel);
        if ($paymentMethods) {
            $payload['payment_methods'] = $paymentMethods;
        }

        $createInvoice = fn (array $payload) => Http::withBasicAuth($secretKey, '')
            ->when(app()->environment('local'), fn ($http) => $http->withOptions(['verify' => false]))
            ->post('https://api.xendit.co/v2/invoices', $payload);

        try {
            $response = $createInvoice($payload);

            // Metode pilihan belum aktif di akun Xendit -> buat ulang dengan semua metode yang aktif
            if ($paymentMethods && $response->clientError() && ! in_array($response->status(), [401, 403])) {
                Log::warning('Xendit rejected selected payment method, retrying with all methods', [
                    'order_code' => $order->order_code,
                    'payment_methods' => $paymentMethods,
                    'error' => $response->json('message'),
                ]);
                unset($payload['payment_methods']);
                $response = $createInvoice($payload);
            }

            if (! $response->successful()) {
                $order->update(['status' => 'failed']);
                $order->restoreStock();

                $errorMsg = $response->json('message') ?? 'Gagal menghubungi gateway pembayaran.';
                Log::error('Xendit invoice creation failed', [
                    'order_code' => $order->order_code,
                    'status' => $response->status(),
                    'error' => $errorMsg,
                ]);

                return back()
                    ->withInput()
                    ->withErrors('Gagal membuat invoice pembayaran Xendit ('.$errorMsg.'). Silakan coba lagi atau pilih metode lain.');
            }

            $invoice = $response->json();

            $order->update([
                'xendit_invoice_id' => $invoice['id'] ?? null,
                'xendit_invoice_url' => $invoice['invoice_url'] ?? null,
            ]);

            if ($request->mode === 'cart') {
                $request->session()->forget('cart');
            }

            return redirect($order->xendit_invoice_url);
        } catch (\Throwable $e) {
            $order->update(['status' => 'failed']);
            $order->restoreStock();

            Log::error('Xendit invoice exception', [
                'order_code' => $order->order_code,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors('Terjadi gangguan koneksi ke gateway pembayaran. Silakan coba beberapa saat lagi.');
        }
    }

    /**
     * Kode payment_methods Xendit Invoice untuk metode/channel yang dipilih di form checkout.
     * Null berarti semua metode yang aktif di akun Xendit ditampilkan.
     */
    private function xenditPaymentMethods(string $method, ?string $channel): ?array
    {
        $byChannel = [
            'qris' => ['QRIS'],
            'bca_va' => ['BCA'],
            'mandiri_va' => ['MANDIRI'],
            'bri_va' => ['BRI'],
            'bni_va' => ['BNI'],
            'permata_va' => ['PERMATA'],
            'bsi_va' => ['BSI'],
            'shopeepay' => ['SHOPEEPAY'],
            'ovo' => ['OVO'],
            'dana' => ['DANA'],
            'linkaja' => ['LINKAJA'],
            'astrapay' => ['ASTRAPAY'],
            'credit_card' => ['CREDIT_CARD'],
        ];

        $byMethod = [
            'qris' => ['QRIS'],
            'va' => ['BCA', 'MANDIRI', 'BRI', 'BNI', 'PERMATA', 'BSI'],
            'ewallet' => ['SHOPEEPAY', 'OVO', 'DANA', 'LINKAJA', 'ASTRAPAY'],
            'credit_card' => ['CREDIT_CARD'],
        ];

        return $byChannel[$channel] ?? $byMethod[$method] ?? null;
    }

    /**
     * Periksa apakah pengguna/sesi saat ini memiliki hak akses untuk melihat status pesanan ini.
     */
    protected function canAccessOrder(Request $request, Order $order): bool
    {
        // 1. Admin memiliki hak akses penuh
        if (session('is_admin') || ($request->user()?->isAdmin() ?? false)) {
            return true;
        }

        // 2. Pemilik pesanan yang sedang login
        if ($order->user_id && $request->user() && $order->user_id === $request->user()->id) {
            return true;
        }

        // 3. Sesi browser pemesan yang sah (Guest atau User yang checkout di browser ini)
        $authorizedOrders = (array) $request->session()->get('authorized_order_ids', []);
        if (in_array($order->id, $authorizedOrders, true) || $request->session()->get('authorized_order_'.$order->id)) {
            return true;
        }

        // 4. Token akses acak yang aman (via query param ?token=...)
        $token = $request->query('token');
        if (! empty($token) && ! empty($order->access_token) && hash_equals($order->access_token, (string) $token)) {
            $request->session()->push('authorized_order_ids', $order->id);

            return true;
        }

        // 5. Signed URL Laravel (via query param ?signature=...)
        if ($request->hasValidSignature()) {
            $request->session()->push('authorized_order_ids', $order->id);

            return true;
        }

        return false;
    }

    public function success(Request $request, Order $order)
    {
        if (! $this->canAccessOrder($request, $order)) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat status pesanan ini.');
        }

        $this->syncXenditInvoiceStatus($order);

        $order->load('items');

        return view('checkout.success', compact('order'));
    }

    public function failed(Request $request, Order $order)
    {
        if (! $this->canAccessOrder($request, $order)) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat status pesanan ini.');
        }

        $this->syncXenditInvoiceStatus($order);

        $order->load('items');

        return view('checkout.failed', compact('order'));
    }

    /**
     * Sinkronisasi status pesanan dengan gateway Xendit jika masih pending.
     */
    protected function syncXenditInvoiceStatus(Order $order): void
    {
        if ($order->status !== 'pending' || empty($order->xendit_invoice_id)) {
            return;
        }

        $secretKey = config('services.xendit.secret_key');
        if (empty($secretKey)) {
            return;
        }

        try {
            $response = Http::withBasicAuth($secretKey, '')
                ->timeout(5)
                ->when(app()->environment('local'), fn ($http) => $http->withOptions(['verify' => false]))
                ->get("https://api.xendit.co/v2/invoices/{$order->xendit_invoice_id}");

            if ($response->successful()) {
                $status = strtoupper($response->json('status', ''));
                if (in_array($status, ['PAID', 'SETTLED'])) {
                    if (! in_array($order->status, Order::successfulStatuses())) {
                        $order->update(['status' => 'paid']);
                    }
                } elseif (in_array($status, ['EXPIRED', 'FAILED', 'CANCELLED', 'CANCELED'])) {
                    if (! in_array($order->status, Order::successfulStatuses())) {
                        $order->update(['status' => strtolower($status)]);
                        $order->restoreStock();
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Sinkronisasi status invoice Xendit gagal', [
                'order_code' => $order->order_code,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Webhook Xendit -> verifikasi callback token, validasi amount & update status order otomatis.
     * Jika status expired/cancelled/failed, stok barang dikembalikan secara idempotent.
     */
    public function webhook(Request $request)
    {
        // 1. Verifikasi x-callback-token
        $expectedToken = trim((string) config('services.xendit.webhook_token'), "'\" ");
        if (empty($expectedToken) && app()->isProduction()) {
            Log::error('Xendit webhook rejected: webhook token is not configured in production.');

            return response()->json(['message' => 'Webhook token not configured on server'], 500);
        }

        if (! empty($expectedToken)) {
            $incomingToken = $request->header('x-callback-token');
            if (! $incomingToken || ! hash_equals($expectedToken, $incomingToken)) {
                Log::warning('Xendit webhook rejected: invalid callback token', [
                    'ip' => $request->ip(),
                ]);

                return response()->json(['message' => 'Unauthorized token'], 401);
            }
        }

        $data = $request->all();
        $externalId = $data['external_id'] ?? null;

        if (empty($externalId)) {
            return response()->json(['message' => 'Missing external_id'], 400);
        }

        // 2. Cari order berdasarkan external_id / order_code
        // Order tidak dikenal (mis. payload "Test" dari dashboard Xendit) tetap dibalas 200
        // agar Xendit tidak mengulang pengiriman; tidak ada data yang diubah.
        $order = Order::where('order_code', $externalId)->first();
        if (! $order) {
            Log::warning('Xendit webhook: order not found', ['external_id' => $externalId]);

            return response()->json(['received' => true, 'message' => 'Order not found, ignored']);
        }

        // 3. Validasi nominal invoice (amount)
        if (isset($data['amount'])) {
            $incomingAmount = (int) $data['amount'];
            if ($incomingAmount !== (int) $order->total_amount) {
                Log::error('Xendit webhook amount mismatch', [
                    'order_code' => $order->order_code,
                    'order_amount' => (int) $order->total_amount,
                    'webhook_amount' => $incomingAmount,
                ]);

                return response()->json(['message' => 'Amount mismatch'], 422);
            }
        }

        // 4. Update status dan kelola stok
        $rawStatus = strtoupper($data['status'] ?? 'PENDING');
        $invoiceId = $data['id'] ?? null;

        // Catat invoice_id jika belum tersimpan
        if ($invoiceId && empty($order->xendit_invoice_id)) {
            $order->update(['xendit_invoice_id' => $invoiceId]);
        }

        if (in_array($rawStatus, ['PAID', 'SETTLED'])) {
            if (! in_array($order->status, Order::successfulStatuses())) {
                $order->update(['status' => 'paid']);
            }
        } elseif (in_array($rawStatus, ['EXPIRED', 'FAILED', 'CANCELLED', 'CANCELED'])) {
            // Cegah penurunan status jika pesanan sudah berhasil diproses
            if (! in_array($order->status, Order::successfulStatuses())) {
                $newStatus = strtolower($rawStatus);
                $order->update(['status' => $newStatus]);
                $order->restoreStock();
            }
        } else {
            $newStatus = strtolower($rawStatus);
            if (! in_array($order->status, Order::successfulStatuses())) {
                $order->update(['status' => $newStatus]);
            }
        }

        return response()->json(['received' => true]);
    }
}
