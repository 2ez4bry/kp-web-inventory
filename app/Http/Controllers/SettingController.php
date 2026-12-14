<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockAdjustment;
use App\Models\StockIn;
use App\Models\StockOpname;
use App\Models\StockOut;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    // Menampilkan halaman pengaturan akun pemilik
    public function index()
    {
        return view('pages.settings', [
            'pageTitle' => 'Pengaturan',
        ]);
    }

    // Mengubah password akun pemilik yang sedang login
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password saat ini tidak sesuai.');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password akun berhasil diperbarui.');
    }

    // Menghapus seluruh data inventaris (bahan, supplier, transaksi) setelah konfirmasi password
    public function resetDatabase(Request $request)
    {
        $request->validate([
            'password' => ['required'],
        ], [
            'password.required' => 'Password wajib diisi untuk konfirmasi penghapusan.',
        ]);

        $user = Auth::user();

        // Tolak jika password yang dimasukkan salah
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah. Penghapusan database dibatalkan.');
        }

        // Hapus berurutan dari tabel transaksi hingga bahan dan supplier (akun login tetap dipertahankan)
        DB::transaction(function () {
            StockIn::query()->delete();
            StockOut::query()->delete();
            StockAdjustment::query()->delete();
            StockOpname::query()->delete();
            DB::table('ingredient_supplier')->delete();
            Ingredient::query()->delete();
            Supplier::query()->delete();
        });

        return back()->with('success', 'Semua data bahan baku, supplier, dan riwayat transaksi berhasil dihapus.');
    }
}
