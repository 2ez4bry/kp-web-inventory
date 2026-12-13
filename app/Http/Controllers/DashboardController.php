<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;

class DashboardController extends Controller
{
    // Menampilkan halaman dashboard dengan data asli dari database
    public function index()
    {
        $ingredients = Ingredient::with('suppliers')->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        $totalIngredients = $ingredients->count();
        $totalSuppliers = $suppliers->count();

        // Format tanggal hari ini dalam bahasa Indonesia
        $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $tanggalHariIni = $hariIndo[(int) date('w')] . ', ' . (int) date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');

        // Mengambil histori barang masuk dan keluar untuk hari ini
        $today = date('Y-m-d');
        $todayIns = StockIn::with(['ingredient', 'supplier'])
            ->whereDate('date', $today)
            ->orderByDesc('id')
            ->get();

        $todayOuts = StockOut::with('ingredient')
            ->whereDate('date', $today)
            ->orderByDesc('id')
            ->get();

        $todayHistories = [];

        foreach ($todayIns as $item) {
            $todayHistories[] = [
                'type' => 'in',
                'name' => $item->ingredient->name ?? '-',
                'meta' => ($item->supplier->name ?? '-') . ' • ' . $item->created_at->format('H.i'),
                'qty' => '+' . (float) $item->quantity . ' ' . ($item->ingredient->unit ?? ''),
                'timestamp' => $item->created_at->timestamp,
            ];
        }

        foreach ($todayOuts as $item) {
            $todayHistories[] = [
                'type' => 'out',
                'name' => $item->ingredient->name ?? '-',
                'meta' => $item->purpose . ' • ' . $item->created_at->format('H.i'),
                'qty' => '-' . (float) $item->quantity . ' ' . ($item->ingredient->unit ?? ''),
                'timestamp' => $item->created_at->timestamp,
            ];
        }

        // Urutkan histori hari ini dari yang paling baru dicatat
        usort($todayHistories, function ($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        // Menghitung jumlah transaksi masuk dan keluar selama 7 hari terakhir
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-{$i} days"));
            $chartData[] = [
                'date' => date('d M', strtotime($tanggal)),
                'in' => StockIn::whereDate('date', $tanggal)->count(),
                'out' => StockOut::whereDate('date', $tanggal)->count(),
            ];
        }

        return view('pages.dashboard', [
            'pageTitle' => 'Dashboard',
            'tanggalHariIni' => $tanggalHariIni,
            'totalIngredients' => $totalIngredients,
            'totalSuppliers' => $totalSuppliers,
            'ingredients' => $ingredients,
            'suppliers' => $suppliers,
            'todayHistories' => $todayHistories,
            'chartData' => $chartData,
        ]);
    }

    // Menampilkan halaman profil pengembang
    public function credits()
    {
        return view('pages.credits', [
            'pageTitle' => 'About Developer',
        ]);
    }
}
