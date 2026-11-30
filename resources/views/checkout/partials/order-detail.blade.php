{{-- Rincian pesanan untuk halaman hasil checkout. Param: $order (dengan relasi items) --}}
@php
    $methodLabels = [
        'qris' => 'QRIS',
        'va' => 'Transfer Bank (Virtual Account)',
        'ewallet' => 'E-Wallet',
        'credit_card' => 'Kartu Kredit / Debit',
        'manual_transfer' => 'Transfer Manual (Rekening Koperasi)',
        'cod' => 'Bayar Tunai di Kantor Koperasi',
    ];
    $rupiah = fn($amount) => 'Rp' . number_format($amount, 0, ',', '.');
@endphp

<div class="order-detail">
    <div class="order-detail-row">
        <span>Kode Pesanan</span>
        <strong class="order-code">{{ $order->order_code }}</strong>
    </div>
    <div class="order-detail-row">
        <span>Tanggal</span>
        <strong>{{ $order->created_at->format('d/m/Y, H:i') }} WIB</strong>
    </div>
    <div class="order-detail-row">
        <span>Metode Pembayaran</span>
        <strong>{{ $methodLabels[$order->payment_method] ?? strtoupper((string) $order->payment_method) }}</strong>
    </div>
    <div class="order-detail-row">
        <span>Pemesan</span>
        <strong>{{ $order->customer_name }} &middot; {{ $order->customer_phone }}</strong>
    </div>

    @if ($order->items->isNotEmpty())
        <ul class="order-items">
            @foreach ($order->items as $item)
                <li>
                    <div class="order-item-name">
                        <strong>{{ $item->item_name }}</strong>
                        <span>{{ $item->qty }} &times; {{ $rupiah($item->price) }}</span>
                    </div>
                    <strong>{{ $rupiah($item->price * $item->qty) }}</strong>
                </li>
            @endforeach
        </ul>
    @endif

    <div class="order-total">
        <span>Total Pembayaran</span>
        <strong>{{ $rupiah($order->total_amount) }}</strong>
    </div>
</div>
