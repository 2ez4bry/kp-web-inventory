<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockIn;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    // Menampilkan riwayat barang masuk dan form catat penerimaan
    public function index()
    {
        $stockIns = StockIn::with(['ingredient', 'supplier'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $ingredients = Ingredient::with('suppliers')->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        $stockInsThisMonth = StockIn::whereMonth('date', date('m'))
            ->whereYear('date', date('Y'))
            ->count();
        $stockInsToday = StockIn::whereDate('date', date('Y-m-d'))->count();

        // Format tanggal hari ini dalam bahasa Indonesia
        $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $tanggalHariIni = $hariIndo[(int) date('w')] . ', ' . (int) date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');

        return view('pages.stock_ins', [
            'pageTitle' => 'Barang Masuk',
            'stockIns' => $stockIns,
            'ingredients' => $ingredients,
            'suppliers' => $suppliers,
            'stockInsThisMonth' => $stockInsThisMonth,
            'stockInsToday' => $stockInsToday,
            'tanggalHariIni' => $tanggalHariIni,
        ]);
    }

    // Mencatat barang masuk dan otomatis menambah stok bahan di dalam transaksi database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string'],
        ], [
            'date.required' => 'Tanggal penerimaan wajib diisi.',
            'date.date' => 'Format tanggal tidak valid.',
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'supplier_id.exists' => 'Supplier tidak ditemukan.',
            'ingredient_id.required' => 'Bahan baku wajib dipilih.',
            'ingredient_id.exists' => 'Bahan baku tidak ditemukan.',
            'quantity.required' => 'Jumlah diterima wajib diisi.',
            'quantity.numeric' => 'Jumlah diterima harus berupa angka.',
            'quantity.gt' => 'Jumlah diterima harus lebih dari 0.',
        ]);

        DB::transaction(function () use ($validated) {
            StockIn::create($validated);

            $ingredient = Ingredient::lockForUpdate()->findOrFail($validated['ingredient_id']);
            $ingredient->stock = (float) $ingredient->stock + (float) $validated['quantity'];
            $ingredient->save();
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Barang masuk berhasil dicatat dan stok bahan bertambah.');
    }

    // Menghapus transaksi barang masuk dan mengembalikan stok bahan jika tidak menjadi negatif
    public function destroy(StockIn $stockIn)
    {
        $berhasil = true;

        DB::transaction(function () use ($stockIn, &$berhasil) {
            $ingredient = Ingredient::lockForUpdate()->findOrFail($stockIn->ingredient_id);
            $newStock = (float) $ingredient->stock - (float) $stockIn->quantity;

            // Tolak penghapusan jika membuat stok menjadi negatif
            if ($newStock < 0) {
                $berhasil = false;
                return;
            }

            $ingredient->stock = $newStock;
            $ingredient->save();
            $stockIn->delete();
        });

        if (!$berhasil) {
            return redirect()->route('stock-ins.index')
                ->with('error', 'Transaksi tidak dapat dihapus karena akan membuat stok bahan menjadi negatif.');
        }

        return redirect()->route('stock-ins.index')
            ->with('success', 'Transaksi barang masuk dihapus dan stok dikembalikan.');
    }
}
