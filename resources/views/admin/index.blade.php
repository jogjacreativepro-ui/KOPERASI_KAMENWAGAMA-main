@extends('layouts.admin')

@section('title', ($type === 'jasa' ? 'Kelola Jasa' : 'Kelola Barang') . ' - Koperasi KAM UGM')

@section('content')

    <div class="container admin-wrap">
        @if (session('status'))
            <div class="status-flash">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="status-flash" style="background:#fee2e2; color:#b91c1c; border-color:#fca5a5;">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="status-flash" style="background:#fee2e2; color:#b91c1c; border-color:#fca5a5;">
                {{ $errors->first() }}
            </div>
        @endif

        <div id="reorder-ajax-alert" style="display:none; padding:12px 18px; border-radius:8px; margin-bottom:16px; font-size:14px; font-weight:600; align-items:center; gap:8px;"></div>

        <div class="admin-header">
            <h2 style="margin:0;">
                @if ($type === 'barang') Kelola Barang
                @elseif ($type === 'jasa') Kelola Jasa
                @else Semua Barang & Jasa
                @endif
                ({{ $products->count() }})
            </h2>
            <div style="display:flex; align-items:center; gap:10px;">
                @if (in_array($type, ['jasa', 'barang']) && $products->isNotEmpty())
                    <button type="button" class="btn-primary btn-save-reorder" onclick="saveReorder(this)" style="background:#0284c7; border:none; padding:10px 18px; font-weight:600; cursor:pointer; border-radius:6px; color:#fff; display:inline-flex; align-items:center; gap:6px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <span>Simpan Urutan</span>
                    </button>
                @endif
                <a href="{{ route('admin.create', $type ? ['type' => $type] : []) }}" class="btn-primary">+ Tambah {{ $type === 'jasa' ? 'Jasa' : 'Barang' }}</a>
            </div>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    @if (in_array($type, ['jasa', 'barang']))
                        <th style="width:110px; text-align:center;">Nomor Urut</th>
                    @endif
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    @if ($type !== 'jasa')
                        <th>Stok</th>
                    @endif
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="product-table-body">
                @forelse ($products as $product)
                    <tr class="product-row" id="row-product-{{ $product->id }}" data-id="{{ $product->id }}" data-description="{{ $product->description }}" data-name="{{ $product->name }}" style="cursor: pointer;">
                        @if (in_array($type, ['jasa', 'barang']))
                            <td data-label="Nomor Urut" style="text-align:center;" onclick="event.stopPropagation();">
                                <input type="number"
                                    class="reorder-input jasa-order-input"
                                    data-id="{{ $product->id }}"
                                    data-prev-val="{{ $product->sort_order ?: $loop->iteration }}"
                                    value="{{ $product->sort_order ?: $loop->iteration }}"
                                    min="1"
                                    max="{{ $products->count() }}"
                                    step="1"
                                    style="width:70px; padding:6px 8px; border:1.5px solid #cbd5e1; border-radius:6px; text-align:center; font-weight:700; font-size:14px; color:#0f172a; background:#f8fafc;"
                                    title="Ubah nomor urut {{ $type === 'jasa' ? 'jasa' : 'barang' }} (posisi lain akan menyesuaikan secara otomatis)"
                                    onclick="event.stopPropagation();"
                                    required>
                            </td>
                        @endif
                        <td data-label="Foto"><img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"></td>
                        <td data-label="Nama">{{ $product->name }}</td>
                        <td data-label="Tipe">{{ ucfirst($product->type) }}</td>
                        <td data-label="Kategori">{{ $product->category->name }}</td>
                        <td data-label="Harga">{{ $product->price_label }}</td>
                        @if ($type !== 'jasa')
                            <td data-label="Stok">
                                @if ($product->type === 'jasa')
                                    <span style="color:#94a3b8;">-</span>
                                
                                @else
                                    {{ $product->stock }}
                                @endif
                            </td>
                        @endif
                        <td data-label="Aksi">
                            <a href="{{ route('admin.edit', $product) }}" class="action-link edit">Edit</a>
                            <form action="{{ route('admin.destroy', $product) }}" method="POST" style="display:inline;"
                                onsubmit="return confirm('Hapus barang ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-link delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $type === 'barang' ? 8 : ($type === 'jasa' ? 7 : 7) }}" style="text-align:center; padding:40px; color:var(--ink-soft);">Belum ada {{ $type === 'jasa' ? 'jasa' : 'barang' }}. Klik
                            "+ Tambah {{ $type === 'jasa' ? 'Jasa' : 'Barang' }}" untuk mulai mengisi etalase.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if (in_array($type, ['jasa', 'barang']) && $products->isNotEmpty())
            <div style="margin-top:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                <span style="font-size:13px; color:#64748b;">
                    💡 Tips: Ubah nomor urut pada kolom di atas, lalu klik <strong>Simpan Urutan</strong>. {{ $type === 'jasa' ? 'Jasa' : 'Barang' }} dengan angka terkecil akan tampil paling awal di etalase dan beranda.
                </span>
                <button type="button" class="btn-primary btn-save-reorder" onclick="saveReorder(this)" style="background:#0284c7; border:none; padding:10px 20px; font-weight:600; cursor:pointer; border-radius:6px; color:#fff; display:inline-flex; align-items:center; gap:6px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    <span>Simpan Urutan</span>
                </button>
            </div>
        @endif
    </div>

    <dialog id="descriptionModal" class="admin-modal">
        <div class="modal-header">
            <h3 id="modalTitle">Deskripsi Barang</h3>
            <button id="closeModal" class="close-btn">&times;</button>
        </div>
        <div class="modal-body">
            <p id="modalDescription" style="white-space: pre-wrap;"></p>
        </div>
    </dialog>

    <script>
        const REORDER_URL = '{{ $type === "barang" ? route("admin.barang.reorder") : route("admin.jasa.reorder") }}';
        const ITEM_TYPE_LABEL = '{{ $type === "barang" ? "barang" : "jasa" }}';

        // Automatic Reordering Logic
        function handleOrderChange(input) {
            const tbody = document.getElementById('product-table-body');
            if (!tbody) return;

            const rows = Array.from(tbody.querySelectorAll('.product-row'));
            const total = rows.length;
            if (total <= 1) return;

            let newPos = parseInt(input.value, 10);
            if (isNaN(newPos) || newPos < 1) newPos = 1;
            if (newPos > total) newPos = total;
            input.value = newPos;

            const movingRow = input.closest('.product-row');
            const oldIndex = rows.indexOf(movingRow);
            const targetIndex = newPos - 1;

            if (oldIndex === targetIndex) {
                input.dataset.prevVal = newPos;
                return;
            }

            // Remove from old position and insert at new position
            rows.splice(oldIndex, 1);
            rows.splice(targetIndex, 0, movingRow);

            // Re-append and update all numbers consecutively from 1 to total
            rows.forEach((row, idx) => {
                tbody.appendChild(row);
                const rowInput = row.querySelector('.reorder-input, .jasa-order-input');
                if (rowInput) {
                    const rank = idx + 1;
                    rowInput.value = rank;
                    rowInput.dataset.prevVal = rank;
                }
            });

            // Smooth visual feedback on moving row
            movingRow.style.transition = 'background-color 0.4s ease';
            movingRow.style.backgroundColor = '#ecfdf5';
            setTimeout(() => {
                movingRow.style.backgroundColor = '';
            }, 1000);
        }

        function handleJasaOrderChange(input) {
            handleOrderChange(input);
        }

        // Save Reorder via AJAX
        async function saveReorder(triggerBtn) {
            const tbody = document.getElementById('product-table-body');
            if (!tbody) return;

            const alertBox = document.getElementById('reorder-ajax-alert');
            if (alertBox) alertBox.style.display = 'none';

            const allButtons = document.querySelectorAll('.btn-save-reorder');
            allButtons.forEach(btn => {
                btn.disabled = true;
                btn.dataset.origHtml = btn.innerHTML;
                btn.innerHTML = `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation: spin 1s linear infinite;"><circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle><path d="M12 2a10 10 0 0 1 10 10"></path></svg> <span>Menyimpan...</span>`;
            });

            const orderedIds = [];
            const ordersDict = {};
            tbody.querySelectorAll('.product-row').forEach((row, idx) => {
                const id = parseInt(row.dataset.id, 10);
                const input = row.querySelector('.reorder-input, .jasa-order-input');
                const rank = input ? parseInt(input.value, 10) : (idx + 1);
                if (!isNaN(id)) {
                    orderedIds.push(id);
                    ordersDict[id] = rank;
                }
            });

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

            try {
                const res = await fetch(REORDER_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        orders: ordersDict,
                        ordered_ids: orderedIds
                    })
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    showReorderAlert('success', data.message || ('Urutan ' + ITEM_TYPE_LABEL + ' berhasil disimpan.'));
                } else {
                    showReorderAlert('error', data.message || ('Gagal menyimpan urutan ' + ITEM_TYPE_LABEL + '. Silakan periksa kembali.'));
                }
            } catch (err) {
                showReorderAlert('error', 'Terjadi kesalahan jaringan atau server: ' + err.message);
            } finally {
                allButtons.forEach(btn => {
                    btn.disabled = false;
                    if (btn.dataset.origHtml) btn.innerHTML = btn.dataset.origHtml;
                });
            }
        }

        function showReorderAlert(type, message) {
            const alertBox = document.getElementById('reorder-ajax-alert');
            if (!alertBox) return;

            if (type === 'success') {
                alertBox.style.background = '#dcfce7';
                alertBox.style.color = '#15803d';
                alertBox.style.border = '1.5px solid #86efac';
                alertBox.innerHTML = '✓ ' + message;
            } else {
                alertBox.style.background = '#fee2e2';
                alertBox.style.color = '#b91c1c';
                alertBox.style.border = '1.5px solid #fca5a5';
                alertBox.innerHTML = '✕ ' + message;
            }

            alertBox.style.display = 'flex';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Attach input event listeners for real-time automatic reordering
            document.querySelectorAll('.reorder-input, .jasa-order-input').forEach(input => {
                input.addEventListener('change', () => handleOrderChange(input));
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        handleOrderChange(input);
                    }
                });
            });

            // Modal functionality
            const modal = document.getElementById('descriptionModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalDesc = document.getElementById('modalDescription');
            const closeBtn = document.getElementById('closeModal');

            document.querySelectorAll('.product-row').forEach(row => {
                row.addEventListener('click', (e) => {
                    if (e.target.closest('td:last-child') || e.target.closest('input') || e.target.closest('button') || e.target.closest('a')) return;

                    modalTitle.textContent = row.dataset.name;
                    modalDesc.textContent = row.dataset.description || 'Tidak ada deskripsi.';
                    modal.showModal();
                });
            });

            if (closeBtn && modal) {
                closeBtn.addEventListener('click', () => modal.close());
            }

            if (modal) {
                modal.addEventListener('click', (e) => {
                    const rect = modal.getBoundingClientRect();
                    if (e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom) {
                        modal.close();
                    }
                });
            }
        });
    </script>

    <style>
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .admin-modal {
            border: none;
            border-radius: 12px;
            padding: 24px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .admin-modal::backdrop {
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(3px);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eaeaea;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .modal-header h3 {
            margin: 0;
            font-size: 1.2rem;
            color: #333;
        }
        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #888;
            transition: color 0.2s;
        }
        .close-btn:hover {
            color: #d32f2f;
        }
        .modal-body p {
            color: #555;
            line-height: 1.6;
            margin: 0;
            max-height: 60vh;
            overflow-y: auto;
        }
        .product-row:hover {
            background-color: #f1f5f9;
        }
    </style>
@endsection