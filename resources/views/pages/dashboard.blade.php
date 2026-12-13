@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <div class="page-date-row">
            <span>{{ $tanggalHariIni }}</span>
        </div>
    </div>
    <div class="header-actions">
        <div class="btn-group-actions">
            <button type="button" class="btn btn-outline" onclick="openModal('modalCatatKeluar')">
                <i class="bi bi-arrow-up"></i>
                <span>Catat barang keluar</span>
            </button>
            <button type="button" class="btn btn-primary" onclick="openModal('modalCatatMasuk')">
                <i class="bi bi-plus-lg"></i>
                <span>Catat barang masuk</span>
            </button>
        </div>
    </div>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">Total bahan baku</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $totalIngredients }}</span>
            <span class="metric-unit">bahan</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Total supplier</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $totalSuppliers }}</span>
            <span class="metric-unit">vendor</span>
        </div>
    </div>
</div>

<div class="layout-two-columns">
    <div class="content-card">
        <div class="card-header-flex">
            <h2 class="card-title">Stok bahan</h2>
            <a href="{{ route('ingredients.index') }}" class="card-link">
                <span>Lihat semua</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="filter-bar">
            <div class="search-input-wrap">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control table-search-input" data-target-table="tableDashboardStok" data-counter-id="tableDashboardStokCount" placeholder="Cari nama bahan...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableDashboardStok">
                <thead>
                    <tr>
                        <th style="width: 45%;">Nama bahan</th>
                        <th style="width: 20%;">Stok saat ini</th>
                        <th style="width: 15%;">Satuan</th>
                        <th style="width: 20%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ingredients as $item)
                        @php
                            $status = $item->stockStatus();
                        @endphp
                        <tr data-search="{{ strtolower($item->name) }}">
                            <td class="td-bold">{{ $item->name }}</td>
                            <td>
                                @if ($status === 'habis')
                                    <span class="text-danger td-bold">{{ (float) $item->stock }}</span>
                                @else
                                    <span>{{ (float) $item->stock }}</span>
                                @endif
                            </td>
                            <td class="td-muted">{{ $item->unit }}</td>
                            <td>
                                @if ($status === 'habis')
                                    <span class="text-danger td-bold">Habis</span>
                                @elseif ($status === 'menipis')
                                    <span style="color: #B7791F; font-weight: 600;">Menipis</span>
                                @else
                                    <span class="text-success td-bold">Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #8C827A; padding: 20px;">
                                Belum ada data bahan baku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span id="tableDashboardStokCount">Menampilkan {{ $totalIngredients }} hasil</span>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header-flex">
            <h2 class="card-title">Histori barang masuk / keluar</h2>
            <span class="card-badge-muted">Hari ini</span>
        </div>

        <div class="history-list" style="flex: 1; justify-content: {{ count($todayHistories) === 0 ? 'center' : 'flex-start' }};">
            @forelse ($todayHistories as $history)
                <div class="history-item">
                    <div class="history-left">
                        @if ($history['type'] === 'in')
                            <div class="history-icon-box incoming" title="Barang Masuk">
                                <i class="bi bi-arrow-down-left"></i>
                            </div>
                        @else
                            <div class="history-icon-box outgoing" title="Barang Keluar">
                                <i class="bi bi-arrow-up-right"></i>
                            </div>
                        @endif
                        <div>
                            <div class="history-title">{{ $history['name'] }}</div>
                            <div class="history-meta">{{ $history['meta'] }}</div>
                        </div>
                    </div>
                    <div class="history-qty">{{ $history['qty'] }}</div>
                </div>
            @empty
                <div style="text-align: center; color: #8C827A; padding: 24px 0; font-size: 14px;">
                    Belum ada transaksi masuk atau keluar hari ini.
                </div>
            @endforelse
        </div>

        <div style="margin-top: auto; padding-top: 24px; text-align: center;">
            <a href="{{ route('stock-ins.index') }}" class="card-link">
                <span>Lihat semua histori</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="content-card" style="margin-top: 24px;">
    <div class="card-header-flex">
        <h2 class="card-title">Grafik pergerakan stok (7 hari terakhir)</h2>
        <div style="display: flex; gap: 16px; font-size: 13px; color: #6B5E54;">
            <span style="display: flex; align-items: center; gap: 6px;">
                <span style="width: 10px; height: 10px; background: #845A3F; border-radius: 2px; display: inline-block;"></span>
                Barang Masuk
            </span>
            <span style="display: flex; align-items: center; gap: 6px;">
                <span style="width: 10px; height: 10px; background: #CBB9AA; border-radius: 2px; display: inline-block;"></span>
                Barang Keluar
            </span>
        </div>
    </div>

    <div style="width: 100%; height: 240px;">
        <canvas id="reportMovementChart"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Mengirim data pergerakan stok 7 hari terakhir dari Controller ke JavaScript grafik
    window.dashboardChartData = @json($chartData);
</script>
@endpush
