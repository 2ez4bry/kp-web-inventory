@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">Stok Bahan</h1>
        <div class="page-date-row">
            <i class="bi bi-calendar"></i>
            <span>{{ $tanggalHariIni }}</span>
        </div>
    </div>
    <div class="header-actions">
        <div class="btn-group-actions">
            <button type="button" class="btn btn-primary" onclick="openModal('modalTambahBahan')">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah bahan</span>
            </button>
        </div>
    </div>
</div>

<div class="metrics-grid metrics-grid-3">
    <div class="metric-card">
        <div class="metric-label">Total bahan</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $totalIngredients }}</span>
            <span class="metric-unit">bahan</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Stok yang masih ada</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $availableCount }}</span>
            <span class="metric-unit">bahan</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Stok habis</div>
        <div class="metric-value-wrap">
            <span class="metric-number text-danger">{{ $emptyCount }}</span>
            <span class="metric-unit">bahan</span>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-header-flex">
        <h2 class="card-title">Daftar bahan</h2>
    </div>

    <div class="filter-bar">
        <div class="search-input-wrap">
            <i class="bi bi-search"></i>
            <input type="text" class="form-control table-search-input" data-target-table="tableStokBahan" data-counter-id="tableStokCount" placeholder="Cari nama bahan atau supplier...">
        </div>

        <select class="form-select category-filter-select" data-target-table="tableStokBahan">
            <option value="">Semua kategori</option>
            <option value="Kopi">Kopi</option>
            <option value="Dairy">Dairy</option>
            <option value="Sirup">Sirup</option>
            <option value="Bubuk">Bubuk</option>
            <option value="Pemanis">Pemanis</option>
            <option value="Teh">Teh</option>
            <option value="Topping">Topping</option>
        </select>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tableStokBahan">
            <thead>
                <tr>
                    <th style="width: 24%;">Nama bahan</th>
                    <th style="width: 14%;">Stok saat ini</th>
                    <th style="width: 12%;">Satuan</th>
                    <th style="width: 14%;">Status</th>
                    <th style="width: 20%;">Supplier</th>
                    <th class="no-export text-center" style="width: 16%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ingredients as $item)
                    @php
                        $status = $item->stockStatus();
                        $supplierIds = $item->suppliers->pluck('id')->toArray();
                        $supplierNames = $item->suppliers->pluck('name')->implode(', ');
                    @endphp
                    <tr data-category="{{ $item->category }}">
                        <td>
                            <div class="td-bold">{{ $item->name }}</div>
                            <div class="td-muted">{{ $item->category }}</div>
                        </td>
                        <td>
                            @if ($status === 'habis')
                                <span class="text-danger td-bold">{{ (float) $item->stock }}</span>
                            @else
                                <span class="td-bold">{{ (float) $item->stock }}</span>
                            @endif
                            <div class="td-muted">Min: {{ (float) $item->minimum_stock }}</div>
                        </td>
                        <td class="td-muted">{{ $item->unit }}</td>
                        <td>
                            @if ($status === 'habis')
                                <span class="text-danger td-bold">Habis</span>
                            @elseif ($status === 'menipis')
                                <span style="color: #B7791F; font-weight: 600;">Menipis</span>
                            @else
                                <span class="text-success td-bold">Tersedia</span>
                            @endif
                        </td>
                        <td>{{ $supplierNames !== '' ? $supplierNames : '-' }}</td>
                        <td class="no-export">
                            <div class="table-action-row" style="justify-content: center;">
                                <button
                                    type="button"
                                    class="btn btn-pill-brown"
                                    onclick="openEditIngredientModal({{ $item->id }}, @json($item->name), @json($item->category), @json($item->unit), {{ (float) $item->stock }}, {{ (float) $item->minimum_stock }}, @json($supplierIds))"
                                >
                                    Ubah
                                </button>
                                <form method="POST" action="{{ route('ingredients.destroy', $item->id) }}" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus bahan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-pill-brown" style="color: #B91C1C;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #8C827A; padding: 24px;">
                            Belum ada data bahan baku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span id="tableStokCount">Menampilkan {{ $totalIngredients }} hasil</span>
    </div>
</div>

{{-- Modal Tambah Bahan Baru --}}
<div class="modal-overlay" id="modalTambahBahan">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Bahan Baru</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalTambahBahan')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('ingredients.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Bahan</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="grid-form-2">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select" style="width: 100%;" required>
                            <option value="Kopi">Kopi</option>
                            <option value="Dairy">Dairy</option>
                            <option value="Sirup">Sirup</option>
                            <option value="Bubuk">Bubuk</option>
                            <option value="Pemanis">Pemanis</option>
                            <option value="Teh">Teh</option>
                            <option value="Topping">Topping</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Satuan</label>
                        <select name="unit" class="form-select" style="width: 100%;" required>
                            <option value="kg">kg</option>
                            <option value="kotak">kotak</option>
                            <option value="botol">botol</option>
                            <option value="kaleng">kaleng</option>
                            <option value="pack">pack</option>
                            <option value="pcs">pcs</option>
                        </select>
                    </div>
                </div>
                <div class="grid-form-2">
                    <div class="form-group">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" step="0.01" min="0" name="stock" class="form-control" value="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number" step="0.01" min="0" name="minimum_stock" class="form-control" value="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Pilih Supplier (bisa lebih dari satu)</label>
                    <div style="display: grid; gap: 8px; max-height: 150px; overflow-y: auto; padding: 10px; border: 1px solid #E5DDD5; border-radius: 8px;">
                        @forelse ($suppliers as $supplier)
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                                <input type="checkbox" name="supplier_ids[]" value="{{ $supplier->id }}">
                                <span>{{ $supplier->name }}</span>
                            </label>
                        @empty
                            <span class="td-muted">Belum ada supplier terdaftar.</span>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahBahan')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Bahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Ubah Bahan --}}
<div class="modal-overlay" id="modalEditBahan">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Ubah Data Bahan</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalEditBahan')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form method="POST" id="formEditBahan" action="">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Bahan</label>
                    <input type="text" name="name" id="editIngredientName" class="form-control" required>
                </div>
                <div class="grid-form-2">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="category" id="editIngredientCategory" class="form-select" style="width: 100%;" required>
                            <option value="Kopi">Kopi</option>
                            <option value="Dairy">Dairy</option>
                            <option value="Sirup">Sirup</option>
                            <option value="Bubuk">Bubuk</option>
                            <option value="Pemanis">Pemanis</option>
                            <option value="Teh">Teh</option>
                            <option value="Topping">Topping</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Satuan</label>
                        <select name="unit" id="editIngredientUnit" class="form-select" style="width: 100%;" required>
                            <option value="kg">kg</option>
                            <option value="kotak">kotak</option>
                            <option value="botol">botol</option>
                            <option value="kaleng">kaleng</option>
                            <option value="pack">pack</option>
                            <option value="pcs">pcs</option>
                        </select>
                    </div>
                </div>
                <div class="grid-form-2">
                    <div class="form-group">
                        <label class="form-label">Stok Saat Ini</label>
                        <input type="number" step="0.01" min="0" name="stock" id="editIngredientStock" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number" step="0.01" min="0" name="minimum_stock" id="editIngredientMinStock" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Pilih Supplier (bisa lebih dari satu)</label>
                    <div style="display: grid; gap: 8px; max-height: 150px; overflow-y: auto; padding: 10px; border: 1px solid #E5DDD5; border-radius: 8px;">
                        @forelse ($suppliers as $supplier)
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                                <input type="checkbox" name="supplier_ids[]" value="{{ $supplier->id }}" class="edit-supplier-checkbox">
                                <span>{{ $supplier->name }}</span>
                            </label>
                        @empty
                            <span class="td-muted">Belum ada supplier terdaftar.</span>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditBahan')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Mengisi data bahan ke dalam modal ubah sebelum modal dibuka
function openEditIngredientModal(id, name, category, unit, stock, minStock, supplierIds) {
    document.getElementById('formEditBahan').action = "{{ url('/ingredients') }}/" + id;
    document.getElementById('editIngredientName').value = name;
    document.getElementById('editIngredientCategory').value = category;
    document.getElementById('editIngredientUnit').value = unit;
    document.getElementById('editIngredientStock').value = stock;
    document.getElementById('editIngredientMinStock').value = minStock;

    // Centang supplier yang sudah terhubung dengan bahan ini
    const checkboxes = document.querySelectorAll('.edit-supplier-checkbox');
    checkboxes.forEach(function(cb) {
        cb.checked = supplierIds.includes(parseInt(cb.value, 10));
    });

    openModal('modalEditBahan');
}
</script>
@endpush
