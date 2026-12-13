<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Menampilkan daftar supplier beserta bahan yang dipasok
    public function index()
    {
        $suppliers = Supplier::with(['ingredients', 'stockIns'])->orderBy('name')->get();
        $totalSuppliers = $suppliers->count();
        $stockInsThisMonth = StockIn::whereMonth('date', date('m'))
            ->whereYear('date', date('Y'))
            ->count();

        // Format tanggal hari ini dalam bahasa Indonesia
        $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $tanggalHariIni = $hariIndo[(int) date('w')] . ', ' . (int) date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');

        return view('pages.suppliers', [
            'pageTitle' => 'Supplier',
            'suppliers' => $suppliers,
            'totalSuppliers' => $totalSuppliers,
            'stockInsThisMonth' => $stockInsThisMonth,
            'tanggalHariIni' => $tanggalHariIni,
        ]);
    }

    // Menyimpan supplier baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama supplier wajib diisi.',
            'phone.required' => 'Nomor kontak / WhatsApp wajib diisi.',
        ]);

        $supplier = Supplier::create($validated);

        // Jika ditambah dari halaman Stok Bahan, kembali ke sana dan buka lagi modal tambah bahan
        if ($request->input('redirect_to') === 'ingredients') {
            return redirect()->route('ingredients.index')
                ->with('success', 'Supplier baru berhasil ditambahkan.')
                ->with('reopenTambahBahan', true)
                ->with('newSupplierId', $supplier->id);
        }

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    // Memperbarui data supplier yang sudah ada
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama supplier wajib diisi.',
            'phone.required' => 'Nomor kontak / WhatsApp wajib diisi.',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    // Menghapus supplier jika belum pernah dipakai di transaksi barang masuk
    public function destroy(Supplier $supplier)
    {
        if ($supplier->stockIns()->exists()) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Supplier tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $supplier->ingredients()->detach();
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus.');
    }
}
