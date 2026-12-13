@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">Stok Bahan</h1>
        <div class="page-date-row">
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

<div class="metrics-grid metrics-grid-4">
    <div class="metric-card">
        <div class="metric-label">Total bahan baku</div>
        <div class="metric-value-wrap">
            <span class="metric-number">{{ $totalIngredients }}</span>
            <span class="metric-unit">bahan</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Stok tersedia</div>
        <div class="metric-value-wrap">
            <span class="metric-number text-success">{{ $availableCount }}</span>
            <span class="metric-unit">bahan</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-label">Stok menipis</div>
        <div class="metric-value-wrap">
            <span class="metric-number" style="color: #B7791F;">{{ $lowStockCount }}</span>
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
            @foreach ($categories as $cat)
                <option value="{{ $cat }}">{{ $cat }}</option>
            @endforeach
        </select>

        <select class="form-select status-filter-select" data-target-table="tableStokBahan">
            <option value="">Semua status</option>
            <option value="tersedia">Tersedia</option>
            <option value="menipis">Menipis</option>
            <option value="habis">Habis</option>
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
                    <tr data-category="{{ $item->category }}" data-status="{{ $status }}" data-search="{{ strtolower($item->name . ' ' . $supplierNames) }}">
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
                                    onclick="openEditIngredientModal({{ $item->id }}, {{ Js::from($item->name) }}, {{ Js::from($item->category) }}, {{ Js::from($item->unit) }}, {{ (float) $item->stock }}, {{ (float) $item->minimum_stock }}, {{ Js::from($supplierIds) }})"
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
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                            <label class="form-label" style="margin-bottom: 0;">Kategori</label>
                            <button type="button" class="btn btn-pill-brown" id="btnToggleAddCategory" onclick="toggleInlineCustom('addCategorySelect', 'addCustomCategory', 'btnToggleAddCategory')" title="Tambah kategori baru" style="width: 26px; height: 26px; min-height: 26px; padding: 0; font-size: 14px; line-height: 1;">+</button>
                        </div>
                        <select name="category" id="addCategorySelect" class="form-select" style="width: 100%;" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                            <option value="__custom__" hidden>Kategori baru</option>
                        </select>
                        <input type="text" name="custom_category" id="addCustomCategory" class="form-control" placeholder="Ketik kategori baru" style="display: none;">
                    </div>
                    <div class="form-group">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                            <label class="form-label" style="margin-bottom: 0;">Satuan</label>
                            <button type="button" class="btn btn-pill-brown" id="btnToggleAddUnit" onclick="toggleInlineCustom('addUnitSelect', 'addCustomUnit', 'btnToggleAddUnit')" title="Tambah satuan baru" style="width: 26px; height: 26px; min-height: 26px; padding: 0; font-size: 14px; line-height: 1;">+</button>
                        </div>
                        <select name="unit" id="addUnitSelect" class="form-select" style="width: 100%;" required>
                            @foreach ($units as $u)
                                <option value="{{ $u }}">{{ $u }}</option>
                            @endforeach
                            <option value="__custom__" hidden>Satuan baru</option>
                        </select>
                        <input type="text" name="custom_unit" id="addCustomUnit" class="form-control" placeholder="Ketik satuan baru" style="display: none;">
                    </div>
                </div>
                <div class="grid-form-2">
                    <div class="form-group">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" step="any" min="0" name="stock" class="form-control" value="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number" step="any" min="0" name="minimum_stock" class="form-control" value="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px;">
                        <label class="form-label" style="margin-bottom: 0;">Pilih Supplier</label>
                        <button type="button" class="btn btn-pill-brown" onclick="openQuickSupplierModal()" title="Tambah supplier baru" style="width: 26px; height: 26px; min-height: 26px; padding: 0; font-size: 14px; line-height: 1;">+</button>
                    </div>
                    <button type="button" class="form-select" onclick="toggleSupplierDropdown('addSupplierDropdownList')" style="width: 100%; text-align: left; display: flex; align-items: center; justify-content: space-between; cursor: pointer;">
                        <span id="addSupplierLabel">Pilih supplier...</span>
                    </button>
                    <div id="addSupplierDropdownList" style="display: none; gap: 8px; max-height: 125px; overflow-y: auto; padding: 10px; border: 1px solid #E5DDD5; border-radius: 8px; margin-top: 6px; background: #FFFFFF;">
                        @forelse ($suppliers as $supplier)
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                                <input type="checkbox" name="supplier_ids[]" value="{{ $supplier->id }}" class="add-supplier-checkbox" onchange="updateSupplierLabel('add-supplier-checkbox', 'addSupplierLabel')">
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

{{-- Modal Tambah Supplier Cepat dari Halaman Bahan --}}
<div class="modal-overlay" id="modalTambahSupplierQuick">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Supplier Baru</h3>
            <button type="button" class="modal-close" onclick="cancelQuickSupplierModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf
            <input type="hidden" name="redirect_to" value="ingredients">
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
                <button type="button" class="btn btn-outline" onclick="cancelQuickSupplierModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Supplier</button>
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
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                            <label class="form-label" style="margin-bottom: 0;">Kategori</label>
                            <button type="button" class="btn btn-pill-brown" id="btnToggleEditCategory" onclick="toggleInlineCustom('editIngredientCategory', 'editCustomCategory', 'btnToggleEditCategory')" title="Tambah kategori baru" style="width: 26px; height: 26px; min-height: 26px; padding: 0; font-size: 14px; line-height: 1;">+</button>
                        </div>
                        <select name="category" id="editIngredientCategory" class="form-select" style="width: 100%;" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                            <option value="__custom__" hidden>Kategori baru</option>
                        </select>
                        <input type="text" name="custom_category" id="editCustomCategory" class="form-control" placeholder="Ketik kategori baru" style="display: none;">
                    </div>
                    <div class="form-group">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                            <label class="form-label" style="margin-bottom: 0;">Satuan</label>
                            <button type="button" class="btn btn-pill-brown" id="btnToggleEditUnit" onclick="toggleInlineCustom('editIngredientUnit', 'editCustomUnit', 'btnToggleEditUnit')" title="Tambah satuan baru" style="width: 26px; height: 26px; min-height: 26px; padding: 0; font-size: 14px; line-height: 1;">+</button>
                        </div>
                        <select name="unit" id="editIngredientUnit" class="form-select" style="width: 100%;" required>
                            @foreach ($units as $u)
                                <option value="{{ $u }}">{{ $u }}</option>
                            @endforeach
                            <option value="__custom__" hidden>Satuan baru</option>
                        </select>
                        <input type="text" name="custom_unit" id="editCustomUnit" class="form-control" placeholder="Ketik satuan baru" style="display: none;">
                    </div>
                </div>
                <div class="grid-form-2">
                    <div class="form-group">
                        <label class="form-label">Stok Saat Ini</label>
                        <input type="number" step="any" min="0" name="stock" id="editIngredientStock" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number" step="any" min="0" name="minimum_stock" id="editIngredientMinStock" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Pilih Supplier</label>
                    <button type="button" class="form-select" onclick="toggleSupplierDropdown('editSupplierDropdownList')" style="width: 100%; text-align: left; display: flex; align-items: center; justify-content: space-between; cursor: pointer;">
                        <span id="editSupplierLabel">Pilih supplier...</span>
                    </button>
                    <div id="editSupplierDropdownList" style="display: none; gap: 8px; max-height: 125px; overflow-y: auto; padding: 10px; border: 1px solid #E5DDD5; border-radius: 8px; margin-top: 6px; background: #FFFFFF;">
                        @forelse ($suppliers as $supplier)
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                                <input type="checkbox" name="supplier_ids[]" value="{{ $supplier->id }}" class="edit-supplier-checkbox" onchange="updateSupplierLabel('edit-supplier-checkbox', 'editSupplierLabel')">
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
// Buka atau tutup daftar checkbox supplier di dalam dropdown
function toggleSupplierDropdown(listId) {
    const listEl = document.getElementById(listId);
    if (!listEl) return;

    listEl.style.display = listEl.style.display === 'grid' ? 'none' : 'grid';
}

// Perbarui teks ringkasan jumlah supplier yang dipilih
function updateSupplierLabel(checkboxClass, labelId) {
    const labelEl = document.getElementById(labelId);
    if (!labelEl) return;

    const checkedCount = document.querySelectorAll('.' + checkboxClass + ':checked').length;
    labelEl.innerText = checkedCount > 0 ? checkedCount + ' supplier dipilih' : 'Pilih supplier...';
}

// Mengganti dropdown menjadi input teks saat tombol "+" kecil diklik
function toggleInlineCustom(selectId, inputId, btnId) {
    const selectEl = document.getElementById(selectId);
    const inputEl = document.getElementById(inputId);
    const btnEl = document.getElementById(btnId);
    if (!selectEl || !inputEl || !btnEl) return;

    const sedangModeKetik = inputEl.style.display === 'block';
    if (!sedangModeKetik) {
        selectEl.dataset.prevValue = selectEl.value;
        selectEl.value = '__custom__';
        selectEl.style.display = 'none';
        inputEl.style.display = 'block';
        inputEl.required = true;
        inputEl.focus();
        btnEl.innerText = '×';
        btnEl.title = 'Kembali ke pilihan daftar';
    } else {
        selectEl.value = selectEl.dataset.prevValue || selectEl.options[0].value;
        selectEl.style.display = 'block';
        inputEl.style.display = 'none';
        inputEl.required = false;
        inputEl.value = '';
        btnEl.innerText = '+';
        btnEl.title = 'Tambah baru';
    }
}

// Mengembalikan tampilan dropdown normal pada modal ubah
function resetInlineCustom(selectId, inputId, btnId) {
    const selectEl = document.getElementById(selectId);
    const inputEl = document.getElementById(inputId);
    const btnEl = document.getElementById(btnId);
    if (!selectEl || !inputEl || !btnEl) return;

    selectEl.style.display = 'block';
    inputEl.style.display = 'none';
    inputEl.required = false;
    inputEl.value = '';
    btnEl.innerText = '+';
}

// Mengisi data bahan ke dalam modal ubah sebelum modal dibuka
function openEditIngredientModal(id, name, category, unit, stock, minStock, supplierIds) {
    document.getElementById('formEditBahan').action = "{{ url('/ingredients') }}/" + id;
    document.getElementById('editIngredientName').value = name;
    resetInlineCustom('editIngredientCategory', 'editCustomCategory', 'btnToggleEditCategory');
    resetInlineCustom('editIngredientUnit', 'editCustomUnit', 'btnToggleEditUnit');
    document.getElementById('editIngredientCategory').value = category;
    document.getElementById('editIngredientUnit').value = unit;
    document.getElementById('editIngredientStock').value = stock;
    document.getElementById('editIngredientMinStock').value = minStock;

    // Centang supplier yang sudah terhubung dengan bahan ini
    const checkboxes = document.querySelectorAll('.edit-supplier-checkbox');
    checkboxes.forEach(function(cb) {
        cb.checked = supplierIds.includes(parseInt(cb.value, 10));
    });
    updateSupplierLabel('edit-supplier-checkbox', 'editSupplierLabel');
    document.getElementById('editSupplierDropdownList').style.display = 'none';

    openModal('modalEditBahan');
}

// Menyimpan sementara isi form Tambah Bahan lalu membuka modal Tambah Supplier
function openQuickSupplierModal() {
    const form = document.querySelector('#modalTambahBahan form');
    if (form) {
        const checkedIds = [];
        form.querySelectorAll('.add-supplier-checkbox:checked').forEach(function(cb) {
            checkedIds.push(cb.value);
        });

        const draft = {
            name: form.querySelector('input[name="name"]').value,
            category: form.querySelector('select[name="category"]').value,
            custom_category: form.querySelector('input[name="custom_category"]').value,
            unit: form.querySelector('select[name="unit"]').value,
            custom_unit: form.querySelector('input[name="custom_unit"]').value,
            stock: form.querySelector('input[name="stock"]').value,
            minimum_stock: form.querySelector('input[name="minimum_stock"]').value,
            supplier_ids: checkedIds
        };

        sessionStorage.setItem('draftTambahBahan', JSON.stringify(draft));
    }

    closeModal('modalTambahBahan');
    openModal('modalTambahSupplierQuick');
}

// Menutup modal Tambah Supplier dan kembali ke modal Tambah Bahan
function cancelQuickSupplierModal() {
    closeModal('modalTambahSupplierQuick');
    openModal('modalTambahBahan');
}

// Mengembalikan isi form Tambah Bahan setelah berhasil menambah supplier baru
document.addEventListener('DOMContentLoaded', function() {
    const shouldReopen = @json((bool) session('reopenTambahBahan', false));
    const newSupplierId = @json(session('newSupplierId'));
    const rawDraft = sessionStorage.getItem('draftTambahBahan');

    if (shouldReopen && rawDraft) {
        const draft = JSON.parse(rawDraft);
        const form = document.querySelector('#modalTambahBahan form');

        if (form) {
            form.querySelector('input[name="name"]').value = draft.name || '';

            const catSelect = form.querySelector('select[name="category"]');
            if (draft.category === '__custom__') {
                catSelect.value = '__custom__';
                catSelect.style.display = 'none';
                const catInput = form.querySelector('input[name="custom_category"]');
                catInput.style.display = 'block';
                catInput.required = true;
                catInput.value = draft.custom_category || '';
                document.getElementById('btnToggleAddCategory').innerText = '×';
            } else {
                catSelect.value = draft.category || catSelect.options[0].value;
            }

            const unitSelect = form.querySelector('select[name="unit"]');
            if (draft.unit === '__custom__') {
                unitSelect.value = '__custom__';
                unitSelect.style.display = 'none';
                const unitInput = form.querySelector('input[name="custom_unit"]');
                unitInput.style.display = 'block';
                unitInput.required = true;
                unitInput.value = draft.custom_unit || '';
                document.getElementById('btnToggleAddUnit').innerText = '×';
            } else {
                unitSelect.value = draft.unit || unitSelect.options[0].value;
            }

            form.querySelector('input[name="stock"]').value = draft.stock ?? 0;
            form.querySelector('input[name="minimum_stock"]').value = draft.minimum_stock ?? 0;

            form.querySelectorAll('.add-supplier-checkbox').forEach(function(cb) {
                const isOldChecked = Array.isArray(draft.supplier_ids) && draft.supplier_ids.includes(cb.value);
                const isNewSupplier = newSupplierId && String(newSupplierId) === String(cb.value);
                cb.checked = isOldChecked || isNewSupplier;
            });
            updateSupplierLabel('add-supplier-checkbox', 'addSupplierLabel');
        }

        sessionStorage.removeItem('draftTambahBahan');
        openModal('modalTambahBahan');
    }
});
</script>
@endpush
