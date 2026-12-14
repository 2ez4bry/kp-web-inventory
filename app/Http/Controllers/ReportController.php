<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Menampilkan halaman rekap laporan inventaris berdasarkan rentang tanggal
    public function index(Request $request)
    {
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $rankBy = $request->input('rank_by', 'quantity');
        $rankType = $request->input('rank_type', 'out');
        $rankLimit = (int) $request->input('rank_limit', 5);

        if (!in_array($rankBy, ['quantity', 'frequency'], true)) {
            $rankBy = 'quantity';
        }

        if (!in_array($rankType, ['out', 'in'], true)) {
            $rankType = 'out';
        }

        if (!in_array($rankLimit, [3, 5, 10], true)) {
            $rankLimit = 5;
        }

        // Pastikan tanggal awal tidak lebih besar dari tanggal akhir
        if ($dateFrom > $dateTo) {
            $temp = $dateFrom;
            $dateFrom = $dateTo;
            $dateTo = $temp;
        }

        $data = $this->hitungRekapLaporan($dateFrom, $dateTo, $rankBy, $rankType, $rankLimit);

        // Jika permintaan berasal dari AJAX (ubah filter tanpa reload halaman), kirim JSON
        if ($request->ajax()) {
            $top5Html = view('pages.partials.report_top5', [
                'topIngredients' => $data['topIngredients'],
                'rankType' => $rankType,
                'rankBy' => $rankBy,
            ])->render();

            $tableRowsHtml = view('pages.partials.report_table_rows', [
                'rekapBahan' => $data['rekapBahan'],
            ])->render();

            return response()->json([
                'totalMasukTransaksi' => $data['totalMasukTransaksi'],
                'totalKeluarTransaksi' => $data['totalKeluarTransaksi'],
                'top5Title' => $rankLimit . ' bahan paling sering ' . ($rankType === 'in' ? 'masuk' : 'keluar'),
                'periodText' => date('d M Y', strtotime($dateFrom)) . ' – ' . date('d M Y', strtotime($dateTo)),
                'csvUrl' => route('reports.export-csv', ['date_from' => $dateFrom, 'date_to' => $dateTo]),
                'top5Html' => $top5Html,
                'tableRowsHtml' => $tableRowsHtml,
                'totalRows' => count($data['rekapBahan']),
            ]);
        }

        // Format tanggal hari ini dalam bahasa Indonesia
        $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $tanggalHariIni = $hariIndo[(int) date('w')] . ', ' . (int) date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');

        return view('pages.reports', [
            'pageTitle' => 'Laporan',
            'tanggalHariIni' => $tanggalHariIni,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'rankBy' => $rankBy,
            'rankType' => $rankType,
            'rankLimit' => $rankLimit,
            'totalMasukTransaksi' => $data['totalMasukTransaksi'],
            'totalKeluarTransaksi' => $data['totalKeluarTransaksi'],
            'topIngredients' => $data['topIngredients'],
            'rekapBahan' => $data['rekapBahan'],
        ]);
    }

    // Mengunduh data rekap laporan dalam format CSV agar bisa dibuka di Excel
    public function exportCsv(Request $request)
    {
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));

        if ($dateFrom > $dateTo) {
            $temp = $dateFrom;
            $dateFrom = $dateTo;
            $dateTo = $temp;
        }

        $data = $this->hitungRekapLaporan($dateFrom, $dateTo);
        $rekapBahan = $data['rekapBahan'];
        $namaFile = "laporan-inventaris-{$dateFrom}-sd-{$dateTo}.csv";

        return response()->streamDownload(function () use ($rekapBahan, $dateFrom, $dateTo) {
            $file = fopen('php://output', 'w');

            // Tambahkan BOM UTF-8 agar karakter terbaca rapi di Microsoft Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, ['Laporan Inventaris Bahan Baku - outu cafe']);
            fputcsv($file, ['Periode', $dateFrom . ' s/d ' . $dateTo]);
            fputcsv($file, []);
            fputcsv($file, ['Nama Bahan', 'Kategori', 'Satuan', 'Total Masuk', 'Total Keluar', 'Stok Akhir', 'Status']);

            foreach ($rekapBahan as $row) {
                fputcsv($file, [
                    $row['name'],
                    $row['category'],
                    $row['unit'],
                    $row['total_in'],
                    $row['total_out'],
                    $row['current_stock'],
                    ucfirst($row['status']),
                ]);
            }

            fclose($file);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // Menghitung ringkasan transaksi dan rekap masuk/keluar per bahan pada periode tertentu
    private function hitungRekapLaporan(string $dateFrom, string $dateTo, string $rankBy = 'quantity', string $rankType = 'out', int $rankLimit = 5): array
    {
        $ingredients = Ingredient::orderBy('name')->get();

        $stockIns = StockIn::whereDate('date', '>=', $dateFrom)
            ->whereDate('date', '<=', $dateTo)
            ->get();

        $stockOuts = StockOut::whereDate('date', '>=', $dateFrom)
            ->whereDate('date', '<=', $dateTo)
            ->get();

        $rekapBahan = [];
        $rankingList = [];

        foreach ($ingredients as $item) {
            $itemIns = $stockIns->where('ingredient_id', $item->id);
            $itemOuts = $stockOuts->where('ingredient_id', $item->id);

            $totalIn = (float) $itemIns->sum('quantity');
            $inCount = $itemIns->count();
            $totalOut = (float) $itemOuts->sum('quantity');
            $outCount = $itemOuts->count();

            $targetQty = $rankType === 'in' ? $totalIn : $totalOut;
            $targetCount = $rankType === 'in' ? $inCount : $outCount;

            if ($targetCount > 0) {
                $rankingList[] = [
                    'name' => $item->name,
                    'unit' => $item->unit,
                    'qty' => $targetQty,
                    'count' => $targetCount,
                ];
            }

            $rekapBahan[] = [
                'name' => $item->name,
                'category' => $item->category,
                'unit' => $item->unit,
                'total_in' => $totalIn,
                'total_out' => $totalOut,
                'current_stock' => (float) $item->stock,
                'status' => $item->stockStatus(),
            ];
        }

        // Urutkan peringkat berdasarkan frekuensi transaksi atau total jumlah
        usort($rankingList, function ($a, $b) use ($rankBy) {
            if ($rankBy === 'frequency') {
                if ($b['count'] !== $a['count']) {
                    return $b['count'] <=> $a['count'];
                }
                return $b['qty'] <=> $a['qty'];
            }

            if ($b['qty'] != $a['qty']) {
                return $b['qty'] <=> $a['qty'];
            }
            return $b['count'] <=> $a['count'];
        });
        $topIngredients = array_slice($rankingList, 0, $rankLimit);

        return [
            'totalMasukTransaksi' => $stockIns->count(),
            'totalKeluarTransaksi' => $stockOuts->count(),
            'topIngredients' => $topIngredients,
            'rekapBahan' => $rekapBahan,
        ];
    }
}
