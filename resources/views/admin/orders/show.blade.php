@extends('layouts.admin')

@section('title', 'Detail Pesanan - Koperasi KAM UGM')

@section('content')

    <div class="container admin-wrap">
        <div class="admin-header">
            <h2>Detail Pesanan: {{ $order->order_code }}</h2>
            <a href="{{ route('admin.orders.index') }}" style="text-decoration:none; color:var(--koperasi-green); font-weight:500;">&larr; Kembali</a>
        </div>

        @if (session('status'))
            <div class="status-flash">{{ session('status') }}</div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 300px; gap: 24px; align-items: start;">
            
            {{-- Bagian Kiri: Detail Pesanan & Produk --}}
            <div>
                <div class="form-card" style="margin-bottom: 24px;">
                    <h3 style="margin-top: 0; margin-bottom: 16px; border-bottom: 1px solid #eee; padding-bottom: 12px;">Informasi Pelanggan</h3>
                    <div style="display: grid; grid-template-columns: 120px 1fr; gap: 12px; font-size: 0.95rem;">
                        <div style="color: var(--ink-muted);">Nama</div>
                        <div style="font-weight: 500;">{{ $order->customer_name }}</div>
                        
                        <div style="color: var(--ink-muted);">Email</div>
                        <div>{{ $order->customer_email ?? '-' }}</div>
                        
                        <div style="color: var(--ink-muted);">No. HP</div>
                        <div>{{ $order->customer_phone ?? '-' }}</div>
                        
                        <div style="color: var(--ink-muted);">Alamat</div>
                        <div>{{ $order->customer_address ?? '-' }}</div>
                    </div>
                </div>

                <div class="form-card">
                    <h3 style="margin-top: 0; margin-bottom: 16px; border-bottom: 1px solid #eee; padding-bottom: 12px;">Daftar Barang</h3>
                    
                    <table class="admin-table" style="margin-top: 0;">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th style="text-align: center;">Qty</th>
                                <th style="text-align: right;">Harga</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                            @forelse ($order->items as $item)
                                <tr>
                                    <td>
                                        <div style="font-weight: 500;">{{ $item->item_name }}</div>
                                        <div style="font-size: 0.8rem; color: var(--ink-muted);">{{ ucfirst($item->item_type ?? '') }}</div>
                                    </td>
                                    <td style="text-align: center;">{{ $item->qty }}</td>
                                    <td style="text-align: right;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td style="text-align: right; font-weight: 500;">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center; padding:20px; color:var(--ink-soft);">Tidak ada rincian item pada pesanan ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right; font-weight: bold; border-top: 2px solid #eee;">Total</td>
                                <td style="text-align: right; font-weight: bold; font-size: 1.1rem; color: var(--koperasi-green); border-top: 2px solid #eee;">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Bagian Kanan: Status & Aksi --}}
            <div>
                <div class="form-card">
                    <h3 style="margin-top: 0; margin-bottom: 16px; border-bottom: 1px solid #eee; padding-bottom: 12px;">Status Pesanan</h3>
                    
                    <div style="margin-bottom: 16px; font-size: 0.95rem;">
                        <div style="margin-bottom: 8px;">
                            <span style="color: var(--ink-muted); display: block; margin-bottom: 4px;">Waktu Transaksi:</span>
                            <strong>{{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }}</strong>
                        </div>
                        
                        <div style="margin-bottom: 8px;">
                            <span style="color: var(--ink-muted); display: block; margin-bottom: 4px;">Invoice Xendit:</span>
                            @if($order->xendit_invoice_url && str_starts_with($order->xendit_invoice_url, 'http'))
                                <a href="{{ $order->xendit_invoice_url }}" target="_blank" style="color: #3b82f6; text-decoration: none;">Buka Invoice &nearr;</a>
                            @else
                                <span>-</span>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('admin.orders.update_status', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Ubah Status</label>
                            <select name="status" required>
                                <option value="pending" @selected($order->status == 'pending')>Menunggu (Pending)</option>
                                <option value="paid" @selected(in_array($order->status, ['paid', 'settled']))>Dibayar (Paid)</option>
                                <option value="diproses" @selected($order->status == 'diproses')>Diproses</option>
                                <option value="dikirim" @selected($order->status == 'dikirim')>Dikirim</option>
                                <option value="selesai" @selected($order->status == 'selesai')>Selesai</option>
                                <option value="expired" @selected($order->status == 'expired')>Kadaluarsa (Expired)</option>
                                <option value="dibatalkan" @selected(in_array($order->status, ['dibatalkan', 'cancelled', 'canceled', 'failed']))>Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary" style="width: 100%;">Perbarui Status</button>
                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection
