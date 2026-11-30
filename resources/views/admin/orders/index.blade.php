@extends('layouts.admin')

@section('title', 'Daftar Pesanan - Koperasi KAM UGM')

@section('content')

    <div class="container admin-wrap">
        @if (session('status'))
            <div class="status-flash">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="status-flash" style="background-color: #fef2f2; color: #b91c1c; border-color: #f87171;">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="admin-header" style="align-items: center;">
            <h2 style="margin:0;">Daftar Pesanan</h2>
            
            <form action="{{ route('admin.orders.index') }}" method="GET" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <div style="position: relative; display: flex; align-items: center;">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari kode order, nama, no. HP..." class="form-control" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #ccc; font-size: 0.9rem; min-width: 250px;">
                    @if(!empty($search))
                        <a href="{{ route('admin.orders.index', ['status' => $status]) }}" style="position: absolute; right: 10px; color: #999; text-decoration: none; font-size: 16px; font-weight: bold;" title="Hapus pencarian">&times;</a>
                    @endif
                </div>

                <label for="statusFilter" style="margin:0; color: var(--ink-muted); font-size: 0.9rem;">Filter Status:</label>
                <select name="status" id="statusFilter" class="form-control" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #ccc; font-size: 0.9rem;" onchange="this.form.submit()">
                    <option value="semua" {{ $status == 'semua' || empty($status) ? 'selected' : '' }}>Semua</option>
                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                    <option value="paid" {{ $status == 'paid' ? 'selected' : '' }}>Dibayar (Paid)</option>
                    <option value="diproses" {{ $status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="dikirim" {{ $status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="expired" {{ $status == 'expired' ? 'selected' : '' }}>Kadaluarsa (Expired)</option>
                    <option value="dibatalkan" {{ $status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                <button type="submit" class="btn-primary" style="padding: 6px 14px; font-size: 0.9rem; border-radius: 6px; border: none; cursor: pointer;">Cari</button>
            </form>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Waktu</th>
                    <th>Pelanggan</th>
                    <th>Total Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td data-label="Order ID"><strong>{{ $order->order_code }}</strong></td>
                        <td data-label="Waktu">{{ $order->created_at ? $order->created_at->format('d M Y H:i') : '-' }}</td>
                        <td data-label="Pelanggan">
                            <div style="font-weight: 500;">{{ $order->customer_name }}</div>
                            <div style="font-size: 0.8rem; color: #666;">
                                {{ $order->customer_phone }}
                                @if($order->customer_email)
                                    &bull; {{ $order->customer_email }}
                                @endif
                            </div>
                        </td>
                        <td data-label="Total Pembayaran">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td data-label="Status">
                            @php
                                $statusColors = [
                                    'pending' => '#f59e0b', // orange
                                    'paid' => '#3b82f6', // blue
                                    'settled' => '#3b82f6',
                                    'diproses' => '#8b5cf6', // purple
                                    'dikirim' => '#06b6d4', // cyan
                                    'selesai' => '#10b981', // green
                                    'expired' => '#6b7280', // gray
                                    'dibatalkan' => '#ef4444', // red
                                ];
                                $color = $statusColors[strtolower($order->status)] ?? '#333';
                            @endphp
                            <span style="background-color: {{ $color }}15; color: {{ $color }}; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: 500; text-transform: capitalize;">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td data-label="Aksi">
                            <a href="{{ route('admin.orders.show', $order) }}" class="action-link edit">Lihat Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:40px; color:var(--ink-soft);">
                            @if(!empty($search))
                                Tidak ada pesanan yang sesuai dengan pencarian "<strong>{{ $search }}</strong>".
                            @else
                                Belum ada pesanan.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($orders->hasPages())
            <div style="margin-top: 20px;">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

@endsection
