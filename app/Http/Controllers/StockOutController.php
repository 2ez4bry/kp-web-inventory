<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    // Menampilkan riwayat barang keluar dan form catat pemakaian
    public function index()
    {
        $stockOuts = StockOut::with('ingredient')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $ingredients = Ingredient::orderBy('name')->get();

        $stockOutsThisMonth = StockOut::whereMonth('date', date('m'))
            ->whereYear('date', date('Y'))
            ->count();
        $stockOutsToday = StockOut::whereDate('date', date('Y-m-d'))->count();

        // Format tanggal hari ini dalam bahasa Indonesia
        $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $tanggalHariIni = $hariIndo[(int) date('w')] . ', ' . (int) date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');

        return view('pages.stock_outs', [
            'pageTitle' => 'Barang Keluar',
            'stockOuts' => $stockOuts,
            'ingredients' => $ingredients,
            'stockOutsThisMonth' => $stockOutsThisMonth,
            'stockOutsToday' => $stockOutsToday,
            'tanggalHariIni' => $tanggalHariIni,
        ]);
    }

    // Mencatat barang keluar dan otomatis mengurangi stok bahan di dalam transaksi database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'purpose' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ], [
            'date.required' => 'Tanggal pemakaian wajib diisi.',
            'date.date' => 'Format tanggal tidak valid.',
            'ingredient_id.required' => 'Bahan baku wajib dipilih.',
            'ingredient_id.exists' => 'Bahan baku tidak ditemukan.',
            'quantity.required' => 'Jumlah keluar wajib diisi.',
            'quantity.numeric' => 'Jumlah keluar harus berupa angka.',
            'quantity.gt' => 'Jumlah keluar harus lebih dari 0.',
            'purpose.required' => 'Keperluan / alasan wajib dipilih.',
        ]);

        $stokCukup = true;
        $pesanError = '';

        DB::transaction(function () use ($validated, &$stokCukup, &$pesanError) {
            $ingredient = Ingredient::lockForUpdate()->findOrFail($validated['ingredient_id']);

            // Tolak jika jumlah keluar melebihi stok yang tersedia
            if ((float) $validated['quantity'] > (float) $ingredient->stock) {
                $stokCukup = false;
                $sisa = (float) $ingredient->stock;
                $pesanError = "Stok {$ingredient->name} tidak mencukupi. Sisa stok saat ini: {$sisa} {$ingredient->unit}.";
                return;
            }

            StockOut::create($validated);

            $ingredient->stock = (float) $ingredient->stock - (float) $validated['quantity'];
            $ingredient->save();
        });

        if (!$stokCukup) {
            return redirect()->route('stock-outs.index')
                ->withInput()
                ->with('error', $pesanError);
        }

        return redirect()->route('stock-outs.index')
            ->with('success', 'Barang keluar berhasil dicatat dan stok bahan berkurang.');
    }

    // Menghapus transaksi barang keluar dan mengembalikan stok bahan
    public function destroy(StockOut $stockOut)
    {
        DB::transaction(function () use ($stockOut) {
            $ingredient = Ingredient::lockForUpdate()->findOrFail($stockOut->ingredient_id);
            $ingredient->stock = (float) $ingredient->stock + (float) $stockOut->quantity;
            $ingredient->save();

            $stockOut->delete();
        });

        return redirect()->route('stock-outs.index')
            ->with('success', 'Transaksi barang keluar dihapus dan stok dikembalikan.');
    }
}
