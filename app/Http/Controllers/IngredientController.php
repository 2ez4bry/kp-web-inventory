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
        $availableCount = 0;
        $lowStockCount = 0;
        $emptyCount = 0;

        foreach ($ingredients as $item) {
            $status = $item->stockStatus();
            if ($status === 'habis') {
                $emptyCount++;
            } elseif ($status === 'menipis') {
                $lowStockCount++;
            } else {
                $availableCount++;
            }
        }

        // Gabungkan kategori dan satuan bawaan dengan yang sudah pernah disimpan di database
        $defaultCategories = ['Kopi', 'Dairy', 'Sirup', 'Bubuk', 'Pemanis', 'Teh', 'Topping'];
        $dbCategories = $ingredients->pluck('category')->toArray();
        $categories = array_values(array_unique(array_merge($defaultCategories, $dbCategories)));
        sort($categories);

        $defaultUnits = ['kg', 'kotak', 'botol', 'kaleng', 'pack', 'pcs'];
        $dbUnits = $ingredients->pluck('unit')->toArray();
        $units = array_values(array_unique(array_merge($defaultUnits, $dbUnits)));
        sort($units);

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
            'categories' => $categories,
            'units' => $units,
            'totalIngredients' => $totalIngredients,
            'availableCount' => $availableCount,
            'lowStockCount' => $lowStockCount,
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
            'custom_category' => ['required_if:category,__custom__', 'nullable', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
            'custom_unit' => ['required_if:unit,__custom__', 'nullable', 'string', 'max:50'],
            'stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'supplier_ids' => ['nullable', 'array'],
            'supplier_ids.*' => ['exists:suppliers,id'],
        ], [
            'name.required' => 'Nama bahan wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'custom_category.required_if' => 'Nama kategori baru wajib diisi.',
            'unit.required' => 'Satuan wajib dipilih.',
            'custom_unit.required_if' => 'Nama satuan baru wajib diisi.',
            'stock.required' => 'Stok awal wajib diisi.',
            'stock.numeric' => 'Stok awal harus berupa angka.',
            'stock.min' => 'Stok awal tidak boleh kurang dari 0.',
            'minimum_stock.required' => 'Stok minimum wajib diisi.',
            'minimum_stock.numeric' => 'Stok minimum harus berupa angka.',
            'minimum_stock.min' => 'Stok minimum tidak boleh kurang dari 0.',
        ]);

        // Pakai kategori/satuan baru jika pengguna memilih opsi tambah baru
        $category = $validated['category'] === '__custom__'
            ? trim($validated['custom_category'])
            : $validated['category'];

        $unit = $validated['unit'] === '__custom__'
            ? trim($validated['custom_unit'])
            : $validated['unit'];

        $ingredient = Ingredient::create([
            'name' => $validated['name'],
            'category' => $category,
            'unit' => $unit,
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
            'custom_category' => ['required_if:category,__custom__', 'nullable', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
            'custom_unit' => ['required_if:unit,__custom__', 'nullable', 'string', 'max:50'],
            'stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'supplier_ids' => ['nullable', 'array'],
            'supplier_ids.*' => ['exists:suppliers,id'],
        ], [
            'name.required' => 'Nama bahan wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'custom_category.required_if' => 'Nama kategori baru wajib diisi.',
            'unit.required' => 'Satuan wajib dipilih.',
            'custom_unit.required_if' => 'Nama satuan baru wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.numeric' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
            'minimum_stock.required' => 'Stok minimum wajib diisi.',
            'minimum_stock.numeric' => 'Stok minimum harus berupa angka.',
            'minimum_stock.min' => 'Stok minimum tidak boleh kurang dari 0.',
        ]);

        $category = $validated['category'] === '__custom__'
            ? trim($validated['custom_category'])
            : $validated['category'];

        $unit = $validated['unit'] === '__custom__'
            ? trim($validated['custom_unit'])
            : $validated['unit'];

        $ingredient->update([
            'name' => $validated['name'],
            'category' => $category,
            'unit' => $unit,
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
        $hasAdjustment = $ingredient->stockAdjustments()->exists();

        if ($hasStockIn || $hasStockOut || $hasAdjustment) {
            return redirect()->route('ingredients.index')
                ->with('error', 'Bahan baku tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $ingredient->suppliers()->detach();
        $ingredient->delete();

        return redirect()->route('ingredients.index')->with('success', 'Bahan baku berhasil dihapus.');
    }
}
