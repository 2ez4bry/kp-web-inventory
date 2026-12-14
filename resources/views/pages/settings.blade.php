@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">Pengaturan</h1>
    </div>
</div>

<div class="content-card">
    <h2 class="card-title" style="margin-bottom: 16px;">Profil akun</h2>

    <div class="form-group" style="max-width: 600px;">
        <label class="form-label">Nama pemilik</label>
        <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly style="background-color: #FAF8F5;">
    </div>

    <div class="form-group" style="max-width: 600px;">
        <label class="form-label">Email login</label>
        <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly style="background-color: #FAF8F5;">
    </div>

    <div class="border-top-divider">
        <h3 style="font-size: 15px; font-weight: 700; color: #1C1815; margin-bottom: 16px;">Ganti password</h3>

        <form method="POST" action="{{ route('settings.password') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Password saat ini</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label">Password baru</label>
                <input type="password" name="new_password" class="form-control" minlength="8" required>
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi password baru</label>
                <input type="password" name="new_password_confirmation" class="form-control" minlength="8" required>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-primary">Ganti password</button>
            </div>
        </form>
    </div>
</div>

{{-- Informasi kontak pengembang --}}
<div class="content-card">
    <h2 class="card-title" style="margin-bottom: 12px;">Kontak Pengembang</h2>
    <p style="font-size: 13.5px; color: #6B5E54; margin-bottom: 14px;">
        Jika membutuhkan bantuan teknis atau pengembangan fitur lebih lanjut, silakan hubungi pengembang sistem:
    </p>
    <div style="display: flex; flex-direction: column; gap: 6px; font-size: 14px; color: #1C1815;">
        <div><span style="color: #8C827A;">Nama:</span> <strong>Bryan Gandarasa</strong></div>
        <div><span style="color: #8C827A;">Email:</span> <strong>bryangan18@gmail.com</strong></div>
        <div><span style="color: #8C827A;">Telepon:</span> <strong>085810046490</strong></div>
    </div>
</div>

{{-- Bagian paling bawah: Hapus semua data inventaris untuk keperluan testing --}}
<div class="content-card" style="border-color: #F5C6BA;">
    <h2 class="card-title" style="color: #B91C1C; margin-bottom: 8px;">Hapus Seluruh Stok</h2>
    <p style="font-size: 13.5px; color: #6B5E54; margin-bottom: 16px;">
        Menghapus seluruh data bahan baku, supplier, barang masuk, dan barang keluar. Akun login tetap dipertahankan.
    </p>

    <button
        type="button"
        class="btn"
        style="background: #DC2626; color: #FFFFFF; border-color: #DC2626;"
        onclick="openModal('modalResetDatabase')"
    >
        <span>Hapus semua database</span>
    </button>
</div>

{{-- Modal konfirmasi password sebelum menghapus semua data --}}
<div class="modal-overlay" id="modalResetDatabase">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title" style="color: #B91C1C;">Konfirmasi Hapus Database</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalResetDatabase')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('settings.reset-database') }}">
            @csrf
            <div class="modal-body">
                <p style="font-size: 13.5px; color: #3D3530; margin-bottom: 14px;">
                    Tindakan ini akan menghapus semua stok bahan, supplier, dan riwayat transaksi secara permanen. Masukkan password akun Anda untuk melanjutkan.
                </p>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Password akun</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalResetDatabase')">Batal</button>
                <button type="submit" class="btn" style="background: #DC2626; color: #FFFFFF;">Ya, Hapus Semua Data</button>
            </div>
        </form>
    </div>
</div>
@endsection
