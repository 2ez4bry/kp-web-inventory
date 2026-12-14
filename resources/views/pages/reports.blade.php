@extends('layouts.app')

@section('content')
{{-- Kop khusus saat dicetak / disimpan sebagai PDF --}}
<div class="print-header">
    <h2 style="font-size: 20px; font-weight: 700; color: #1C1815; margin-bottom: 4px;">
        Laporan Inventaris Bahan Baku — oûtu cafe
    </h2>
    <p style="font-size: 13px; color: #4A433E;">
        Periode: <span id="printPeriodText">{{ date('d M Y', strtotime($dateFrom)) }} – {{ date('d M Y', strtotime($dateTo)) }}</span>
        &bull; Dicetak pada: {{ date('d M Y H:i') }}
    </p>
</div>

<div class="page-header-row no-print">
    <div>
        <h1 class="page-title">Laporan</h1>
        <div class="page-date-row">
            <span>{{ $tanggalHariIni }}</span>
        </div>
    </div>
    <div class="header-actions">
        <div class="btn-group-actions">
            <a id="btnExportCsv" href="{{ route('reports.export-csv', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-outline">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>Unduh CSV</span>
            </a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer"></i>
                <span>Cetak / PDF</span>
            </button>
        </div>
    </div>
</div>

{{-- Kartu ringkasan periode (ditempatkan di atas filter) --}}
<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">Barang masuk (periode ini)</div>
        <div class="metric-value-wrap">
            <span class="metric-number text-success" id="totalMasukVal">{{ $totalMasukTransaksi }}</span>
            <span class="metric-unit">transaksi</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Barang keluar (periode ini)</div>
        <div class="metric-value-wrap">
            <span class="metric-number text-danger" id="totalKeluarVal">{{ $totalKeluarTransaksi }}</span>
            <span class="metric-unit">transaksi</span>
        </div>
    </div>
</div>

{{-- Filter rentang tanggal, jenis transaksi, dan urutkan Top 5 (otomatis tampil tanpa tombol) --}}
<div class="content-card no-print" style="margin-bottom: 20px;">
    <div class="report-filter-grid">
        <div class="report-filter-field">
            <label class="form-label">Dari tanggal</label>
            <input type="date" id="reportDateFrom" class="form-control" value="{{ $dateFrom }}">
        </div>
        <div class="report-filter-field">
            <label class="form-label">Sampai tanggal</label>
            <input type="date" id="reportDateTo" class="form-control" value="{{ $dateTo }}">
        </div>
        <div class="report-filter-field">
            <label class="form-label">Barang masuk / keluar</label>
            <select id="reportRankType" class="form-select" style="width: 100%;">
                <option value="out" {{ $rankType === 'out' ? 'selected' : '' }}>Barang keluar</option>
                <option value="in" {{ $rankType === 'in' ? 'selected' : '' }}>Barang masuk</option>
            </select>
        </div>
        <div class="report-filter-field">
            <label class="form-label">Urutkan berdasarkan</label>
            <select id="reportRankBy" class="form-select" style="width: 100%;">
                <option value="quantity" {{ $rankBy === 'quantity' ? 'selected' : '' }}>Total jumlah</option>
                <option value="frequency" {{ $rankBy === 'frequency' ? 'selected' : '' }}>Frekuensi</option>
            </select>
        </div>
        <div class="report-filter-field">
            <label class="form-label">Tampilkan</label>
            <select id="reportRankLimit" class="form-select" style="width: 100%;">
                <option value="3" {{ $rankLimit === 3 ? 'selected' : '' }}>3 entri</option>
                <option value="5" {{ $rankLimit === 5 ? 'selected' : '' }}>5 entri</option>
                <option value="10" {{ $rankLimit === 10 ? 'selected' : '' }}>10 entri</option>
            </select>
        </div>
    </div>
</div>

{{-- Peringkat 1 sampai 5 bahan paling sering keluar / masuk --}}
<div class="content-card" style="margin-bottom: 20px;">
    <div class="card-header-flex" style="flex-wrap: wrap; gap: 10px;">
        <h2 class="card-title" id="top5Title">
            {{ $rankLimit }} bahan paling sering {{ $rankType === 'in' ? 'masuk' : 'keluar' }}
        </h2>
        <span class="card-badge-muted" id="top5PeriodBadge">
            {{ date('d M Y', strtotime($dateFrom)) }} &ndash; {{ date('d M Y', strtotime($dateTo)) }}
        </span>
    </div>

    <div id="top5Content">
        @include('pages.partials.report_top5', [
            'topIngredients' => $topIngredients,
            'rankType' => $rankType,
            'rankBy' => $rankBy,
        ])
    </div>
</div>

{{-- Tabel rekap per bahan baku --}}
<div class="content-card">
    <div class="card-header-flex">
        <h2 class="card-title">Rekap pergerakan bahan baku</h2>
    </div>

    <div class="filter-bar no-print">
        <div class="search-input-wrap">
            <i class="bi bi-search"></i>
            <input type="text" class="form-control table-search-input" id="searchLaporanInput" data-target-table="tableLaporanBahan" data-counter-id="tableLaporanCount" placeholder="Cari nama bahan...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tableLaporanBahan">
            <thead>
                <tr>
                    <th style="width: 28%;">Nama bahan</th>
                    <th style="width: 14%;">Satuan</th>
                    <th style="width: 16%;">Total masuk</th>
                    <th style="width: 16%;">Total keluar</th>
                    <th style="width: 14%;">Stok akhir</th>
                    <th style="width: 12%;">Status</th>
                </tr>
            </thead>
            <tbody id="reportTableBody">
                @include('pages.partials.report_table_rows', ['rekapBahan' => $rekapBahan])
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span id="tableLaporanCount">Menampilkan {{ count($rekapBahan) }} hasil</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateFromInput = document.getElementById('reportDateFrom');
    const dateToInput = document.getElementById('reportDateTo');
    const rankTypeSelect = document.getElementById('reportRankType');
    const rankBySelect = document.getElementById('reportRankBy');
    const rankLimitSelect = document.getElementById('reportRankLimit');

    // Mengambil ulang data laporan lewat AJAX tanpa reload halaman
    function fetchReportData() {
        const params = new URLSearchParams({
            date_from: dateFromInput.value,
            date_to: dateToInput.value,
            rank_type: rankTypeSelect.value,
            rank_by: rankBySelect.value,
            rank_limit: rankLimitSelect.value
        });

        const url = "{{ route('reports.index') }}?" + params.toString();

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('totalMasukVal').innerText = data.totalMasukTransaksi;
            document.getElementById('totalKeluarVal').innerText = data.totalKeluarTransaksi;
            document.getElementById('top5Title').innerText = data.top5Title;
            document.getElementById('top5PeriodBadge').innerText = data.periodText;
            document.getElementById('printPeriodText').innerText = data.periodText;
            document.getElementById('btnExportCsv').href = data.csvUrl;
            document.getElementById('top5Content').innerHTML = data.top5Html;
            document.getElementById('reportTableBody').innerHTML = data.tableRowsHtml;
            document.getElementById('tableLaporanCount').innerText = 'Menampilkan ' + data.totalRows + ' hasil';

            // Terapkan ulang pencarian teks jika kolom cari sedang terisi
            const searchInput = document.getElementById('searchLaporanInput');
            if (searchInput && searchInput.value.trim() !== '') {
                searchInput.dispatchEvent(new Event('input'));
            }

            // Perbarui URL di browser tanpa refresh
            window.history.replaceState(null, '', url);
        });
    }

    dateFromInput.addEventListener('change', fetchReportData);
    dateToInput.addEventListener('change', fetchReportData);
    rankTypeSelect.addEventListener('change', fetchReportData);
    rankBySelect.addEventListener('change', fetchReportData);
    rankLimitSelect.addEventListener('change', fetchReportData);
});
</script>
@endpush
