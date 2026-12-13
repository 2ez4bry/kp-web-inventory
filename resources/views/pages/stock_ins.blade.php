@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">Barang Masuk</h1>
        <div class="page-date-row">
            <span>{{ $tanggalHariIni }}</span>
        </div>
    </div>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">Barang masuk bulan ini</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $stockInsThisMonth }}</span>
            <span class="metric-unit">transaksi</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Barang masuk hari ini</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $stockInsToday }}</span>
            <span class="metric-unit">transaksi</span>
        </div>
    </div>
</div>

<div class="layout-two-columns">
    <div class="content-card">
        <div class="card-header-flex">
            <h2 class="card-title">Riwayat barang masuk</h2>
        </div>

        <div class="filter-bar">
            <div class="search-input-wrap">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control table-search-input" data-target-table="tableRiwayatMasuk" data-counter-id="tableMasukCount" placeholder="Cari bahan atau supplier...">
            </div>

            <select class="form-select category-filter-select" data-target-table="tableRiwayatMasuk">
                <option value="">Semua supplier</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->name }}">{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-bar" style="margin-top: -6px;">
            <div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 140px;">
                <span class="td-muted" style="font-size: 12.5px; white-space: nowrap;">Dari</span>
                <input type="date" class="form-control date-from-filter" data-target-table="tableRiwayatMasuk">
            </div>
            <div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 140px;">
                <span class="td-muted" style="font-size: 12.5px; white-space: nowrap;">Sampai</span>
                <input type="date" class="form-control date-to-filter" data-target-table="tableRiwayatMasuk">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableRiwayatMasuk">
                <thead>
                    <tr>
                        <th style="width: 20%;">Tanggal</th>
                        <th style="width: 24%;">Bahan</th>
                        <th style="width: 24%;">Supplier</th>
                        <th style="width: 14%;">Jumlah</th>
                        <th class="no-export text-center" style="width: 18%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stockIns as $row)
                        @php
                            $ingredientName = $row->ingredient->name ?? '-';
                            $ingredientUnit = $row->ingredient->unit ?? '';
                            $supplierName = $row->supplier->name ?? '-';
                            $formattedDate = date('d M Y', strtotime($row->date));
                            $qtyText = '+' . (float) $row->quantity . ' ' . $ingredientUnit;
                        @endphp
                        <tr data-category="{{ $supplierName }}" data-date="{{ $row->date }}" data-search="{{ strtolower($ingredientName . ' ' . $supplierName) }}">
                            <td>
                                <div class="td-bold" style="font-size: 13px;">{{ $formattedDate }}</div>
                            </td>
                            <td class="td-bold">{{ $ingredientName }}</td>
                            <td>{{ $supplierName }}</td>
                            <td class="text-success td-bold">{{ $qtyText }}</td>
                            <td class="no-export">
                                <div class="table-action-row" style="justify-content: center;">
                                    <button
                                        type="button"
                                        class="btn btn-pill-brown"
                                        onclick="openDetailModal({{ Js::from($ingredientName) }}, {{ Js::from($formattedDate) }}, {{ Js::from($supplierName) }}, {{ Js::from($qtyText) }}, {{ Js::from($row->notes ?? '-') }}, 'Supplier')"
                                    >
                                        Detail
                                    </button>
                                    <form method="POST" action="{{ route('stock-ins.destroy', $row->id) }}" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok bahan akan dikurangi kembali.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-pill-brown" style="color: #B91C1C;">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr data-category="{{ $supplierName }}" data-date="{{ $row->date }}" data-search="{{ strtolower($ingredientName . ' ' . $supplierName) }}">
                            <td colspan="5" style="text-align: center; color: #8C827A; padding: 24px;">
                                Belum ada transaksi barang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span id="tableMasukCount">Menampilkan {{ $stockIns->count() }} hasil</span>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header-flex">
            <h2 class="card-title">Catat penerimaan</h2>
        </div>

        <form method="POST" action="{{ route('stock-ins.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Tanggal penerimaan</label>
                <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Bahan</label>
                <select name="ingredient_id" class="form-select" id="selectBahanMasuk" style="width: 100%;" required>
                    <option value="">-- Pilih Bahan --</option>
                    @foreach ($ingredients as $ingredient)
                        @php
                            $supplierList = [];
                            foreach ($ingredient->suppliers as $sup) {
                                $supplierList[] = ['id' => $sup->id, 'name' => $sup->name];
                            }
                        @endphp
                        <option
                            value="{{ $ingredient->id }}"
                            data-stock="{{ (float) $ingredient->stock }}"
                            data-unit="{{ $ingredient->unit }}"
                            data-suppliers='@json($supplierList)'
                            {{ old('ingredient_id') == $ingredient->id ? 'selected' : '' }}
                        >
                            {{ $ingredient->name }} (Stok: {{ (float) $ingredient->stock }} {{ $ingredient->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Supplier</label>
                <select name="supplier_id" class="form-select" id="selectSupplierMasuk" style="width: 100%;" disabled required>
                    <option value="">-- Pilih bahan terlebih dahulu --</option>
                </select>
            </div>

            <div class="grid-form-2-1">
                <div class="form-group">
                    <label class="form-label">Jumlah diterima</label>
                    <input type="number" step="any" min="0.01" name="quantity" class="form-control" id="inputJumlahMasuk" value="{{ old('quantity', 1) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Satuan</label>
                    <input type="text" class="form-control" id="inputSatuanMasuk" value="{{ $ingredients->first()->unit ?? '' }}" readonly style="background-color: #FAF8F5;">
                </div>
            </div>

            <div class="stock-preview-box" id="stockPreviewMasuk">
                <span class="stock-preview-label">Stok setelah disimpan</span>
                <span class="stock-preview-calc">-</span>
            </div>

            <div class="form-group" style="margin-top: 16px;">
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="notes" class="form-textarea">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px; height: 42px;">
                Simpan penerimaan
            </button>
        </form>
    </div>
</div>
@endsection
