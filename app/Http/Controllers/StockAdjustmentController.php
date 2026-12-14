<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockAdjustment;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    // Menampilkan form stok opname massal dan riwayat sesi stok opname
    public function index()
    {
        $opnames = StockOpname::with(['items.ingredient'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $ingredients = Ingredient::orderBy('name')->get();

        $opnamesThisMonth = StockOpname::whereMonth('date', date('m'))
            ->whereYear('date', date('Y'))
            ->count();

        $lastOpname = $opnames->first();
        $lastOpnameDate = $lastOpname ? date('d M Y', strtotime($lastOpname->date)) : 'Belum pernah';

        // Format tanggal hari ini dalam bahasa Indonesia
        $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $tanggalHariIni = $hariIndo[(int) date('w')] . ', ' . (int) date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');

        return view('pages.stock_adjustments', [
            'pageTitle' => 'Stok Opname',
            'opnames' => $opnames,
            'ingredients' => $ingredients,
            'opnamesThisMonth' => $opnamesThisMonth,
            'lastOpnameDate' => $lastOpnameDate,
            'tanggalHariIni' => $tanggalHariIni,
        ]);
    }

    // Menyimpan satu sesi stok opname beserta semua item yang dicek (sesuai maupun selisih)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'items' => ['required', 'array'],
            'items.*.actual_stock' => ['required', 'numeric', 'min:0'],
            'items.*.reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ], [
            'date.required' => 'Tanggal stok opname wajib diisi.',
            'date.date' => 'Format tanggal tidak valid.',
            'items.required' => 'Daftar bahan wajib diisi.',
            'items.*.actual_stock.required' => 'Stok fisik tidak boleh kosong.',
            'items.*.actual_stock.numeric' => 'Stok fisik harus berupa angka.',
            'items.*.actual_stock.min' => 'Stok fisik tidak boleh kurang dari 0.',
            'items.*.reason.required' => 'Alasan penyesuaian wajib dipilih.',
        ]);

        $totalItems = 0;
        $matchedCount = 0;
        $adjustedCount = 0;

        DB::transaction(function () use ($validated, &$totalItems, &$matchedCount, &$adjustedCount) {
            // Buat header sesi stok opname
            $opname = StockOpname::create([
                'date' => $validated['date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $ingredientId => $row) {
                $ingredient = Ingredient::lockForUpdate()->find($ingredientId);
                if (!$ingredient) {
                    continue;
                }

                $systemStock = (float) $ingredient->stock;
                $actualStock = (float) $row['actual_stock'];
                $difference = round($actualStock - $systemStock, 2);
                $totalItems++;

                if ($difference == 0.0) {
                    $matchedCount++;
                    $reason = 'Sesuai';
                } else {
                    $adjustedCount++;
                    $reason = $row['reason'];

                    // Perbarui stok bahan hanya jika ada selisih
                    $ingredient->stock = $actualStock;
                    $ingredient->save();
                }

                StockAdjustment::create([
                    'stock_opname_id' => $opname->id,
                    'ingredient_id' => $ingredient->id,
                    'system_stock' => $systemStock,
                    'actual_stock' => $actualStock,
                    'difference' => $difference,
                    'date' => $validated['date'],
                    'reason' => $reason,
                    'notes' => $validated['notes'] ?? null,
                ]);
            }

            $opname->update([
                'total_items' => $totalItems,
                'matched_count' => $matchedCount,
                'adjusted_count' => $adjustedCount,
            ]);
        });

        return redirect()->route('stock-adjustments.index')
            ->with('success', "Sesi stok opname tersimpan ({$totalItems} bahan dicek: {$matchedCount} sesuai, {$adjustedCount} disesuaikan).");
    }

    // Menghapus satu sesi stok opname dan mengembalikan stok bahan yang sempat disesuaikan
    public function destroy(StockOpname $stockOpname)
    {
        $berhasil = true;

        DB::transaction(function () use ($stockOpname, &$berhasil) {
            $items = $stockOpname->items;

            foreach ($items as $item) {
                if ((float) $item->difference == 0.0) {
                    continue;
                }

                $ingredient = Ingredient::lockForUpdate()->findOrFail($item->ingredient_id);
                $revertedStock = (float) $ingredient->stock - (float) $item->difference;

                if ($revertedStock < 0) {
                    $berhasil = false;
                    return;
                }

                $ingredient->stock = $revertedStock;
                $ingredient->save();
            }

            $stockOpname->delete();
        });

        if (!$berhasil) {
            return redirect()->route('stock-adjustments.index')
                ->with('error', 'Sesi stok opname tidak dapat dihapus karena akan membuat salah satu stok bahan menjadi negatif.');
        }

        return redirect()->route('stock-adjustments.index')
            ->with('success', 'Sesi stok opname dihapus dan stok bahan dikembalikan.');
    }
}
