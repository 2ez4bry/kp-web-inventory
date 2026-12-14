@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">Barang Keluar</h1>
        <div class="page-date-row">
            <span>{{ $tanggalHariIni }}</span>
        </div>
    </div>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">Barang keluar bulan ini</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $stockOutsThisMonth }}</span>
            <span class="metric-unit">transaksi</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Barang keluar hari ini</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $stockOutsToday }}</span>
            <span class="metric-unit">transaksi</span>
        </div>
    </div>
</div>

<div class="layout-two-columns">
    <div class="content-card">
        <div class="card-header-flex">
            <h2 class="card-title">Riwayat barang keluar</h2>
        </div>

        <div class="filter-bar">
            <div class="search-input-wrap">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control table-search-input" data-target-table="tableRiwayatKeluar" data-counter-id="tableKeluarCount" placeholder="Cari bahan atau keperluan...">
            </div>

            <select class="form-select category-filter-select auto-width-select" data-target-table="tableRiwayatKeluar">
                <option value="">Semua keperluan</option>
                <option value="Pemakaian operasional">Pemakaian operasional</option>
                <option value="Kadaluwarsa">Kadaluwarsa</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>

        <div class="filter-bar" style="margin-top: -6px;">
            <div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 140px;">
                <span class="td-muted" style="font-size: 12.5px; white-space: nowrap;">Dari</span>
                <input type="date" class="form-control date-from-filter" data-target-table="tableRiwayatKeluar">
            </div>
            <div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 140px;">
                <span class="td-muted" style="font-size: 12.5px; white-space: nowrap;">Sampai</span>
                <input type="date" class="form-control date-to-filter" data-target-table="tableRiwayatKeluar">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableRiwayatKeluar">
                <thead>
                    <tr>
                        <th style="width: 20%;">Tanggal</th>
                        <th style="width: 24%;">Bahan</th>
                        <th style="width: 14%;">Jumlah</th>
                        <th style="width: 24%;">Keperluan</th>
                        <th class="no-export text-center" style="width: 18%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stockOuts as $row)
                        @php
                            $ingredientName = $row->ingredient->name ?? '-';
                            $ingredientUnit = $row->ingredient->unit ?? '';
                            $formattedDate = date('d M Y', strtotime($row->date));
                            $qtyText = '-' . (float) $row->quantity . ' ' . $ingredientUnit;
                        @endphp
                        <tr data-category="{{ $row->purpose }}" data-date="{{ $row->date }}" data-search="{{ strtolower($ingredientName . ' ' . $row->purpose) }}">
                            <td>
                                <div class="td-bold" style="font-size: 13px;">{{ $formattedDate }}</div>
                            </td>
                            <td class="td-bold">{{ $ingredientName }}</td>
                            <td class="text-danger td-bold">{{ $qtyText }}</td>
                            <td>{{ $row->purpose }}</td>
                            <td class="no-export">
                                <div class="table-action-row" style="justify-content: center;">
                                    <button
                                        type="button"
                                        class="btn btn-pill-brown"
                                        onclick="openDetailModal({{ Js::from($ingredientName) }}, {{ Js::from($formattedDate) }}, {{ Js::from($row->purpose) }}, {{ Js::from($qtyText) }}, {{ Js::from($row->notes ?? '-') }}, 'Keperluan')"
                                    >
                                        Detail
                                    </button>
                                    <form method="POST" action="{{ route('stock-outs.destroy', $row->id) }}" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-pill-brown" style="color: #B91C1C;" onclick="openDeleteModal(this, 'Yakin ingin menghapus transaksi ini? Stok bahan akan dikembalikan.')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #8C827A; padding: 24px;">
                                Belum ada transaksi barang keluar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span id="tableKeluarCount">Menampilkan {{ $stockOuts->count() }} hasil</span>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header-flex">
            <h2 class="card-title">Catat pemakaian</h2>
        </div>

        <form method="POST" action="{{ route('stock-outs.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Tanggal pemakaian</label>
                <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Bahan</label>
                <select name="ingredient_id" class="form-select" id="selectBahanKeluar" style="width: 100%;" required>
                    <option value="">-- Pilih Bahan --</option>
                    @foreach ($ingredients as $ingredient)
                        <option
                            value="{{ $ingredient->id }}"
                            data-stock="{{ (float) $ingredient->stock }}"
                            data-unit="{{ $ingredient->unit }}"
                            {{ old('ingredient_id') == $ingredient->id ? 'selected' : '' }}
                        >
                            {{ $ingredient->name }} (Sisa: {{ (float) $ingredient->stock }} {{ $ingredient->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Keperluan</label>
                <select name="purpose" class="form-select" style="width: 100%;" required>
                    <option value="Pemakaian operasional" {{ old('purpose') === 'Pemakaian operasional' ? 'selected' : '' }}>Pemakaian operasional</option>
                    <option value="Kadaluwarsa" {{ old('purpose') === 'Kadaluwarsa' ? 'selected' : '' }}>Kadaluwarsa</option>
                    <option value="Lainnya" {{ old('purpose') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <div class="grid-form-2-1">
                <div class="form-group">
                    <label class="form-label">Jumlah keluar</label>
                    <input type="number" step="any" min="0.01" name="quantity" class="form-control" id="inputJumlahKeluar" value="{{ old('quantity', 1) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Satuan</label>
                    <input type="text" class="form-control" id="inputSatuanKeluar" value="{{ $ingredients->first()->unit ?? '' }}" readonly style="background-color: #FAF8F5;">
                </div>
            </div>

            <div class="stock-preview-box" id="stockPreviewKeluar">
                <span class="stock-preview-label">Stok setelah disimpan</span>
                <span class="stock-preview-calc">-</span>
            </div>

            <div class="form-group" style="margin-top: 16px;">
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="notes" class="form-textarea">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px; height: 42px;">
                Simpan pemakaian
            </button>
        </form>
    </div>
</div>
@endsection
