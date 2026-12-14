@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">Stok Opname</h1>
        <div class="page-date-row">
            <span>{{ $tanggalHariIni }}</span>
        </div>
    </div>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">Sesi opname bulan ini</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $opnamesThisMonth }}</span>
            <span class="metric-unit">sesi</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Sesi opname terakhir</div>
        <div class="metric-value-wrap">
            <span class="metric-number" style="font-size: 20px; line-height: 1.3;">{{ $lastOpnameDate }}</span>
        </div>
    </div>
</div>

{{-- Form Stok Opname Massal (semua bahan default sama dengan stok sistem, cukup ubah yang berbeda) --}}
<div class="content-card" style="margin-bottom: 20px;">
    <div class="card-header-flex" style="flex-wrap: wrap; gap: 8px;">
        <h2 class="card-title">Catat stok opname</h2>
    </div>

    <form method="POST" action="{{ route('stock-adjustments.store') }}">
        @csrf
        <div class="grid-form-2" style="margin-bottom: 14px;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Tanggal opname</label>
                <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Catatan sesi opname</label>
                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
            </div>
        </div>

        <div class="filter-bar">
            <div class="search-input-wrap">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control table-search-input" data-target-table="tableInputOpname" data-counter-id="tableInputOpnameCount" placeholder="Cari nama bahan yang ingin dicek...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableInputOpname">
                <thead>
                    <tr>
                        <th style="width: 26%;">Nama bahan</th>
                        <th style="width: 16%;">Stok sistem</th>
                        <th style="width: 20%;">Stok fisik</th>
                        <th style="width: 16%;">Selisih</th>
                        <th style="width: 22%;">Alasan (jika beda)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ingredients as $ingredient)
                        @php
                            $sysStock = (float) $ingredient->stock;
                        @endphp
                        <tr data-search="{{ strtolower($ingredient->name) }}">
                            <td>
                                <div class="td-bold">{{ $ingredient->name }}</div>
                                <div class="td-muted">{{ $ingredient->category }}</div>
                            </td>
                            <td class="td-muted">{{ $sysStock }} {{ $ingredient->unit }}</td>
                            <td>
                                <input
                                    type="number"
                                    step="any"
                                    min="0"
                                    name="items[{{ $ingredient->id }}][actual_stock]"
                                    class="form-control opname-actual-input"
                                    value="{{ old('items.' . $ingredient->id . '.actual_stock', $sysStock) }}"
                                    data-system-stock="{{ $sysStock }}"
                                    data-unit="{{ $ingredient->unit }}"
                                    data-diff-target="opnameDiff{{ $ingredient->id }}"
                                    required
                                >
                            </td>
                            <td>
                                <span id="opnameDiff{{ $ingredient->id }}" class="td-muted td-bold">0 {{ $ingredient->unit }}</span>
                            </td>
                            <td>
                                <input type="hidden" name="items[{{ $ingredient->id }}][reason]" value="Sesuai" class="opname-reason-hidden">
                                <select name="items[{{ $ingredient->id }}][reason]" class="form-select opname-reason-select" style="width: 100%;" required>
                                    <option value="Sesuai" {{ old('items.' . $ingredient->id . '.reason', 'Sesuai') === 'Sesuai' ? 'selected' : '' }}>Sesuai</option>
                                    <option value="Lupa Catat Barang Masuk" {{ old('items.' . $ingredient->id . '.reason') === 'Lupa Catat Barang Masuk' ? 'selected' : '' }}>Lupa Catat Barang Masuk</option>
                                    <option value="Salah Catat" {{ old('items.' . $ingredient->id . '.reason') === 'Salah Catat' ? 'selected' : '' }}>Salah Catat</option>
                                    <option value="Pengembalian Bahan" {{ old('items.' . $ingredient->id . '.reason') === 'Pengembalian Bahan' ? 'selected' : '' }}>Pengembalian Bahan</option>
                                    <option value="Rusak / Kadaluwarsa" {{ old('items.' . $ingredient->id . '.reason') === 'Rusak / Kadaluwarsa' ? 'selected' : '' }}>Rusak / Kadaluwarsa</option>
                                    <option value="Lainnya" {{ old('items.' . $ingredient->id . '.reason') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #8C827A; padding: 24px;">
                                Belum ada data bahan baku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer" style="margin-top: 12px;">
            <span id="tableInputOpnameCount">Menampilkan {{ $ingredients->count() }} hasil</span>
            @if ($ingredients->count() > 0)
                <button type="submit" class="btn btn-primary">
                    <span>Simpan stok opname</span>
                </button>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Riwayat Stok Opname Per Sesi --}}
<div class="content-card">
    <div class="card-header-flex">
        <h2 class="card-title">Riwayat sesi stok opname</h2>
    </div>

    <div class="filter-bar">
        <div class="search-input-wrap">
            <i class="bi bi-search"></i>
            <input type="text" class="form-control table-search-input" data-target-table="tableRiwayatOpname" data-counter-id="tableOpnameCount" placeholder="Cari catatan atau tanggal sesi...">
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 140px;">
            <span class="td-muted" style="font-size: 12.5px; white-space: nowrap;">Dari</span>
            <input type="date" class="form-control date-from-filter" data-target-table="tableRiwayatOpname">
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 140px;">
            <span class="td-muted" style="font-size: 12.5px; white-space: nowrap;">Sampai</span>
            <input type="date" class="form-control date-to-filter" data-target-table="tableRiwayatOpname">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tableRiwayatOpname">
            <thead>
                <tr>
                    <th style="width: 24%;">Tanggal & Sesi</th>
                    <th style="width: 30%;">Ringkasan</th>
                    <th style="width: 26%;">Catatan</th>
                    <th class="no-export text-center" style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($opnames as $sessionIndex => $session)
                    @php
                        $formattedDate = date('d M Y', strtotime($session->date));
                        $sessionTime = $session->created_at ? $session->created_at->format('H.i') : '';
                        $sessionNumber = $opnames->count() - $sessionIndex;

                        $detailItems = [];
                        foreach ($session->items as $item) {
                            $detailItems[] = [
                                'name' => $item->ingredient->name ?? '-',
                                'unit' => $item->ingredient->unit ?? '',
                                'system_stock' => (float) $item->system_stock,
                                'actual_stock' => (float) $item->actual_stock,
                                'difference' => (float) $item->difference,
                                'reason' => $item->reason,
                            ];
                        }
                    @endphp
                    <tr data-date="{{ $session->date }}" data-search="{{ strtolower('sesi ' . $sessionNumber . ' ' . $formattedDate . ' ' . ($session->notes ?? '')) }}">
                        <td>
                            <div class="td-bold">Sesi #{{ $sessionNumber }} - {{ $formattedDate }}</div>
                            <div class="td-muted" style="font-size: 12px;">Pukul {{ $sessionTime }}</div>
                        </td>
                        <td>
                            <div class="td-bold">{{ $session->total_items }} bahan dicek</div>
                            <div style="font-size: 12px; margin-top: 2px;">
                                <span class="text-success">{{ $session->matched_count }} sesuai</span>,
                                <span class="{{ $session->adjusted_count > 0 ? 'text-danger' : 'td-muted' }}">{{ $session->adjusted_count }} selisih</span>
                            </div>
                        </td>
                        <td>{{ $session->notes ?: '-' }}</td>
                        <td class="no-export">
                            <div class="table-action-row" style="justify-content: center;">
                                <button
                                    type="button"
                                    class="btn btn-pill-brown"
                                    onclick="openOpnameDetailModal({{ Js::from('Sesi #' . $sessionNumber . ' (' . $formattedDate . ')') }}, {{ Js::from($session->notes ?: '-') }}, {{ Js::from($detailItems) }})"
                                >
                                    Detail
                                </button>
                                <form method="POST" action="{{ route('stock-adjustments.destroy', $session->id) }}" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-pill-brown" style="color: #B91C1C;" onclick="openDeleteModal(this, 'Yakin ingin menghapus sesi stok opname ini? Stok yang disesuaikan akan dikembalikan.')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #8C827A; padding: 24px;">
                            Belum ada riwayat sesi stok opname.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span id="tableOpnameCount">Menampilkan {{ $opnames->count() }} hasil</span>
    </div>
</div>

{{-- Modal Detail Sesi Stok Opname (menampilkan item mana yang benar/sesuai dan mana yang salah/selisih) --}}
<div class="modal-overlay" id="modalDetailOpname">
    <div class="modal-container" style="max-width: 560px;">
        <div class="modal-header">
            <h3 class="modal-title" id="detailOpnameTitle">Detail Sesi Stok Opname</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalDetailOpname')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="detail-group">
                <div class="detail-label">Catatan Sesi</div>
                <div class="detail-value" id="detailOpnameNotes">-</div>
            </div>
            <div class="detail-group">
                <div class="detail-label">Daftar Bahan yang Dicek</div>
                <div id="detailOpnameItems" style="margin-top: 6px; display: flex; flex-direction: column; gap: 8px;"></div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="closeModal('modalDetailOpname')">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Menghitung selisih otomatis pada setiap baris saat angka stok fisik diubah
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.opname-actual-input').forEach(function(input) {
        function updateRowDiff() {
            const sysStock = parseFloat(input.getAttribute('data-system-stock') || '0');
            const unit = input.getAttribute('data-unit') || '';
            const targetId = input.getAttribute('data-diff-target');
            const diffEl = document.getElementById(targetId);
            if (!diffEl) return;

            const actualStock = parseFloat(input.value || '0');
            const diff = Math.round((actualStock - sysStock) * 100) / 100;

            diffEl.className = 'td-bold';
            if (diff > 0) {
                diffEl.classList.add('text-success');
                diffEl.innerText = '+' + diff + ' ' + unit;
            } else if (diff < 0) {
                diffEl.classList.add('text-danger');
                diffEl.innerText = diff + ' ' + unit;
            } else {
                diffEl.classList.add('td-muted');
                diffEl.innerText = '0 ' + unit;
            }

            // Kunci pilihan alasan ke "Sesuai" jika selisih 0, dan buka jika ada selisih
            const row = input.closest('tr');
            const reasonSelect = row ? row.querySelector('.opname-reason-select') : null;
            const reasonHidden = row ? row.querySelector('.opname-reason-hidden') : null;
            if (reasonSelect && reasonHidden) {
                const noDiffOption = reasonSelect.querySelector('option[value="Sesuai"]');
                if (diff === 0) {
                    if (noDiffOption) noDiffOption.disabled = false;
                    reasonSelect.value = 'Sesuai';
                    reasonSelect.disabled = true;
                    reasonSelect.style.backgroundColor = '#F3EFEA';
                    reasonSelect.style.color = '#8C827A';
                    reasonSelect.style.cursor = 'not-allowed';
                    reasonHidden.disabled = false;
                } else {
                    reasonSelect.disabled = false;
                    reasonSelect.style.backgroundColor = '';
                    reasonSelect.style.color = '';
                    reasonSelect.style.cursor = '';
                    reasonHidden.disabled = true;
                    if (noDiffOption) noDiffOption.disabled = true;
                    if (reasonSelect.value === 'Sesuai') {
                        reasonSelect.value = 'Salah Catat';
                    }
                }
            }
        }

        input.addEventListener('input', updateRowDiff);
        updateRowDiff();
    });
});

// Menampilkan detail seluruh bahan pada satu sesi opname (mana yang sesuai dan mana yang ada selisih)
function openOpnameDetailModal(title, notes, items) {
    document.getElementById('detailOpnameTitle').innerText = title;
    document.getElementById('detailOpnameNotes').innerText = notes || '-';

    const container = document.getElementById('detailOpnameItems');
    container.innerHTML = '';

    if (!Array.isArray(items) || items.length === 0) {
        container.innerHTML = '<div class="td-muted">Tidak ada data item.</div>';
        openModal('modalDetailOpname');
        return;
    }

    items.forEach(function(item) {
        const isMatched = item.difference === 0;
        const badgeStyle = isMatched
            ? 'color: #2D7A46;'
            : 'color: #C2410C;';
        const statusText = isMatched
            ? 'Sesuai'
            : (item.difference > 0 ? '+' : '') + item.difference + ' ' + item.unit + ' (' + item.reason + ')';

        const rowDiv = document.createElement('div');
        rowDiv.style.cssText = 'display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border: 1px solid #EFE9E4; border-radius: 8px; background: #FAF8F5;';
        rowDiv.innerHTML =
            '<div>' +
                '<div class="td-bold" style="font-size: 13.5px;">' + item.name + '</div>' +
                '<div class="td-muted" style="font-size: 12px;">Sistem: ' + item.system_stock + ' ' + item.unit + ' &rarr; Fisik: ' + item.actual_stock + ' ' + item.unit + '</div>' +
            '</div>' +
            '<span style="font-size: 12.5px; font-weight: 600; white-space: nowrap; ' + badgeStyle + '">' +
                statusText +
            '</span>';

        container.appendChild(rowDiv);
    });

    openModal('modalDetailOpname');
}
</script>
@endpush
