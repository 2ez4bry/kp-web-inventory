<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Supplier;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    // Menampilkan daftar bahan baku beserta status stok dan suppliernya
    public function index()
    {
        $ingredients = Ingredient::with('suppliers')->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        $totalIngredients = $ingredients->count();
        $availableCount = $ingredients->where('stock', '>', 0)->count();
        $emptyCount = $ingredients->where('stock', '<=', 0)->count();

        // Format tanggal hari ini dalam bahasa Indonesia
        $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $tanggalHariIni = $hariIndo[(int) date('w')] . ', ' . (int) date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');

        return view('pages.ingredients', [
            'pageTitle' => 'Stok Bahan',
            'ingredients' => $ingredients,
            'suppliers' => $suppliers,
            'totalIngredients' => $totalIngredients,
            'availableCount' => $availableCount,
            'emptyCount' => $emptyCount,
            'tanggalHariIni' => $tanggalHariIni,
        ]);
    }

    // Menyimpan bahan baku baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'supplier_ids' => ['nullable', 'array'],
            'supplier_ids.*' => ['exists:suppliers,id'],
        ], [
            'name.required' => 'Nama bahan wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'unit.required' => 'Satuan wajib dipilih.',
            'stock.required' => 'Stok awal wajib diisi.',
            'stock.numeric' => 'Stok awal harus berupa angka.',
            'stock.min' => 'Stok awal tidak boleh kurang dari 0.',
            'minimum_stock.required' => 'Stok minimum wajib diisi.',
            'minimum_stock.numeric' => 'Stok minimum harus berupa angka.',
            'minimum_stock.min' => 'Stok minimum tidak boleh kurang dari 0.',
        ]);

        $ingredient = Ingredient::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'unit' => $validated['unit'],
            'stock' => $validated['stock'],
            'minimum_stock' => $validated['minimum_stock'],
        ]);

        // Hubungkan bahan dengan supplier yang dipilih
        $ingredient->suppliers()->sync($request->input('supplier_ids', []));

        return redirect()->route('ingredients.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    // Memperbarui data bahan baku yang sudah ada
    public function update(Request $request, Ingredient $ingredient)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'supplier_ids' => ['nullable', 'array'],
            'supplier_ids.*' => ['exists:suppliers,id'],
        ], [
            'name.required' => 'Nama bahan wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'unit.required' => 'Satuan wajib dipilih.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.numeric' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
            'minimum_stock.required' => 'Stok minimum wajib diisi.',
            'minimum_stock.numeric' => 'Stok minimum harus berupa angka.',
            'minimum_stock.min' => 'Stok minimum tidak boleh kurang dari 0.',
        ]);

        $ingredient->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'unit' => $validated['unit'],
            'stock' => $validated['stock'],
            'minimum_stock' => $validated['minimum_stock'],
        ]);

        // Perbarui daftar supplier pemasok bahan ini
        $ingredient->suppliers()->sync($request->input('supplier_ids', []));

        return redirect()->route('ingredients.index')->with('success', 'Data bahan baku berhasil diperbarui.');
    }

    // Menghapus bahan baku jika belum pernah dipakai di transaksi
    public function destroy(Ingredient $ingredient)
    {
        $hasStockIn = $ingredient->stockIns()->exists();
        $hasStockOut = $ingredient->stockOuts()->exists();

        if ($hasStockIn || $hasStockOut) {
            return redirect()->route('ingredients.index')
                ->with('error', 'Bahan baku tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $ingredient->suppliers()->detach();
        $ingredient->delete();

        return redirect()->route('ingredients.index')->with('success', 'Bahan baku berhasil dihapus.');
    }
}
