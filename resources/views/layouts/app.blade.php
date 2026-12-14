<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Mencegah halaman aplikasi diindeks oleh mesin pencari --}}
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $pageTitle ?? 'Web Inventaris' }} - oûtu cafe</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
</head>
<body>
<div class="app-container">
    {{-- Sidebar navigasi utama --}}
    @include('partials.sidebar')

    <div class="app-main">
        <header class="app-topbar">
            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle Menu">
                <i class="bi bi-list" style="font-size: 24px;"></i>
            </button>

            <a href="{{ url('/settings') }}" class="user-profile-badge" title="Pengaturan Akun">
                <div class="user-avatar">BG</div>
                <span class="user-name">{{ auth()->user()->name ?? 'Pemilik Cafe' }}</span>
            </a>
        </header>

        <main class="page-content">
            {{-- Pesan sukses dari controller --}}
            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan error umum dari controller --}}
            @if (session('error'))
                <div class="login-alert">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Pesan error validasi form --}}
            @if ($errors->any())
                <div class="login-alert">
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Isi utama masing-masing halaman --}}
            @yield('content')
        </main>
    </div>
</div>

{{-- Kumpulan modal yang dipakai di aplikasi --}}
@include('partials.modals')

<script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>

<script>
// Menampilkan detail transaksi barang masuk atau keluar di dalam modal
function openDetailModal(nama, tanggal, pihak, jumlah, catatan, labelPihak) {
    document.getElementById('detailNamaBahan').innerText = nama;
    document.getElementById('detailTanggalPetugas').innerText = tanggal;
    document.getElementById('detailPihakLabel').innerText = labelPihak || 'Supplier / Keperluan';
    document.getElementById('detailPihak').innerText = pihak;
    document.getElementById('detailJumlah').innerText = jumlah;
    document.getElementById('detailCatatan').innerText = catatan || 'Tidak ada catatan tambahan.';
    openModal('modalDetailTransaksi');
}

// Menampilkan modal konfirmasi hapus sebagai pengganti confirm() bawaan browser
let pendingDeleteForm = null;
function openDeleteModal(triggerEl, message) {
    pendingDeleteForm = triggerEl.tagName === 'FORM' ? triggerEl : triggerEl.closest('form');
    document.getElementById('deleteConfirmMessage').innerText = message || 'Yakin ingin menghapus data ini?';
    openModal('modalConfirmDelete');
}

function submitPendingDelete() {
    if (pendingDeleteForm) {
        pendingDeleteForm.submit();
    }
}
</script>

@stack('scripts')
</body>
</html>
