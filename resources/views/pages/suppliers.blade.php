@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">Supplier</h1>
        <div class="page-date-row">
            <span>{{ $tanggalHariIni }}</span>
        </div>
    </div>
    <div class="header-actions">
        <div class="btn-group-actions">
            <button type="button" class="btn btn-primary" onclick="openModal('modalTambahSupplier')">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah supplier</span>
            </button>
        </div>
    </div>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">Supplier terdaftar</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $totalSuppliers }}</span>
            <span class="metric-unit">supplier</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Pembelian barang bulan ini</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $stockInsThisMonth }}</span>
            <span class="metric-unit">transaksi</span>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-header-flex">
        <h2 class="card-title">Daftar supplier</h2>
    </div>

    <div class="filter-bar">
        <div class="search-input-wrap">
            <i class="bi bi-search"></i>
            <input type="text" class="form-control table-search-input" data-target-table="tableSupplier" data-counter-id="tableSupplierCount" placeholder="Cari supplier, kontak, atau bahan yang dipasok...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tableSupplier">
            <thead>
                <tr>
                    <th style="width: 24%;">Nama supplier</th>
                    <th style="width: 20%;">Kontak</th>
                    <th style="width: 26%;">Bahan yang dipasok</th>
                    <th style="width: 14%;">Penerimaan terakhir</th>
                    <th class="no-export text-center" style="width: 16%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suppliers as $supplier)
                    @php
                        $ingredientNames = $supplier->ingredients->pluck('name')->implode(', ');
                        $lastStockIn = $supplier->stockIns->sortByDesc('date')->first();
                    @endphp
                    <tr data-search="{{ strtolower($supplier->name . ' ' . $ingredientNames . ' ' . $supplier->phone . ' ' . ($supplier->contact_person ?? '')) }}">
                        <td>
                            <div class="td-bold">{{ $supplier->name }}</div>
                            @if ($supplier->contact_person)
                                <div class="td-muted">{{ $supplier->contact_person }}</div>
                            @endif
                        </td>
                        <td>
                            <div>{{ $supplier->phone }}</div>
                            @if ($supplier->address)
                                <div class="td-muted">{{ $supplier->address }}</div>
                            @endif
                        </td>
                        <td>{{ $ingredientNames !== '' ? $ingredientNames : '-' }}</td>
                        <td>
                            @if ($lastStockIn)
                                {{ date('d M Y', strtotime($lastStockIn->date)) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="no-export">
                            <div class="table-action-row" style="justify-content: center;">
                                <button
                                    type="button"
                                    class="btn btn-pill-brown"
                                    onclick="openEditSupplierModal({{ $supplier->id }}, {{ Js::from($supplier->name) }}, {{ Js::from($supplier->contact_person ?? '') }}, {{ Js::from($supplier->phone) }}, {{ Js::from($supplier->address ?? '') }})"
                                >
                                    Ubah
                                </button>
                                <form method="POST" action="{{ route('suppliers.destroy', $supplier->id) }}" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus supplier ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-pill-brown" style="color: #B91C1C;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr data-search="{{ strtolower($supplier->name . ' ' . $ingredientNames . ' ' . $supplier->phone . ' ' . ($supplier->contact_person ?? '')) }}">
                        <td colspan="5" style="text-align: center; color: #8C827A; padding: 24px;">
                            Belum ada data supplier.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span id="tableSupplierCount">Menampilkan {{ $totalSuppliers }} hasil</span>
    </div>
</div>

{{-- Modal Tambah Supplier Baru --}}
<div class="modal-overlay" id="modalTambahSupplier">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Supplier Baru</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalTambahSupplier')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Supplier / Perusahaan</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Narahubung (opsional)</label>
                    <input type="text" name="contact_person" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Kontak / WhatsApp</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat / Catatan (opsional)</label>
                    <textarea name="address" class="form-textarea"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahSupplier')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Supplier</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Ubah Supplier --}}
<div class="modal-overlay" id="modalEditSupplier">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Ubah Data Supplier</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalEditSupplier')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form method="POST" id="formEditSupplier" action="">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Supplier / Perusahaan</label>
                    <input type="text" name="name" id="editSupplierName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Narahubung (opsional)</label>
                    <input type="text" name="contact_person" id="editSupplierContact" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Kontak / WhatsApp</label>
                    <input type="tel" name="phone" id="editSupplierPhone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat / Catatan (opsional)</label>
                    <textarea name="address" id="editSupplierAddress" class="form-textarea"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditSupplier')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Mengisi data supplier ke dalam modal ubah sebelum modal dibuka
function openEditSupplierModal(id, name, contactPerson, phone, address) {
    document.getElementById('formEditSupplier').action = "{{ url('/suppliers') }}/" + id;
    document.getElementById('editSupplierName').value = name;
    document.getElementById('editSupplierContact').value = contactPerson;
    document.getElementById('editSupplierPhone').value = phone;
    document.getElementById('editSupplierAddress').value = address;
    openModal('modalEditSupplier');
}
</script>
@endpush
