{{-- Modal Catat Barang Masuk --}}
<div class="modal-overlay" id="modalCatatMasuk">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Catat Penerimaan Bahan</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalCatatMasuk')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form method="POST" action="{{ url('/stock-ins') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Tanggal Penerimaan</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Pilih Bahan</label>
                    <select name="ingredient_id" id="modalSelectBahanMasuk" class="form-select" style="width: 100%;" required>
                        <option value="">-- Pilih Bahan --</option>
                        @foreach ($ingredients ?? [] as $ingredient)
                            @php
                                $supplierList = [];
                                foreach ($ingredient->suppliers as $sup) {
                                    $supplierList[] = ['id' => $sup->id, 'name' => $sup->name];
                                }
                            @endphp
                            <option value="{{ $ingredient->id }}" data-suppliers='@json($supplierList)'>
                                {{ $ingredient->name }} (Stok: {{ (float) $ingredient->stock }} {{ $ingredient->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" id="modalSelectSupplierMasuk" class="form-select" style="width: 100%;" disabled required>
                        <option value="">-- Pilih bahan terlebih dahulu --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Diterima</label>
                    <input type="number" step="any" min="0.01" name="quantity" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="notes" class="form-textarea"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalCatatMasuk')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Penerimaan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Catat Barang Keluar --}}
<div class="modal-overlay" id="modalCatatKeluar">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Catat Pemakaian Bahan</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalCatatKeluar')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form method="POST" action="{{ url('/stock-outs') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Tanggal Pemakaian</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Pilih Bahan</label>
                    <select name="ingredient_id" class="form-select" style="width: 100%;" required>
                        <option value="">-- Pilih Bahan --</option>
                        @foreach ($ingredients ?? [] as $ingredient)
                            <option value="{{ $ingredient->id }}">{{ $ingredient->name }} (Sisa: {{ (float) $ingredient->stock }} {{ $ingredient->unit }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Keperluan</label>
                    <select name="purpose" class="form-select" style="width: 100%;" required>
                        <option value="Pemakaian operasional">Pemakaian operasional</option>
                        <option value="Kadaluwarsa">Kadaluwarsa</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Keluar</label>
                    <input type="number" step="any" min="0.01" name="quantity" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="notes" class="form-textarea"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalCatatKeluar')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pemakaian</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Detail Transaksi --}}
<div class="modal-overlay" id="modalDetailTransaksi">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Detail Transaksi</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalDetailTransaksi')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="detail-group">
                <div class="detail-label">Bahan</div>
                <div class="detail-value td-bold" id="detailNamaBahan">-</div>
            </div>
            <div class="detail-group">
                <div class="detail-label">Tanggal</div>
                <div class="detail-value" id="detailTanggalPetugas">-</div>
            </div>
            <div class="detail-group">
                <div class="detail-label" id="detailPihakLabel">Supplier / Keperluan</div>
                <div class="detail-value" id="detailPihak">-</div>
            </div>
            <div class="detail-group">
                <div class="detail-label">Jumlah</div>
                <div class="detail-value td-bold" id="detailJumlah">-</div>
            </div>
            <div class="detail-group">
                <div class="detail-label">Catatan</div>
                <div class="detail-value" id="detailCatatan">-</div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="closeModal('modalDetailTransaksi')">Tutup</button>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Data --}}
<div class="modal-overlay" id="modalConfirmDelete">
    <div class="modal-container" style="max-width: 420px;">
        <div class="modal-header">
            <h3 class="modal-title" style="color: #B91C1C;">Konfirmasi Hapus</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalConfirmDelete')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="modal-body">
            <p id="deleteConfirmMessage" style="font-size: 14px; color: #3D3530; margin: 0; line-height: 1.5;">
                Yakin ingin menghapus data ini?
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('modalConfirmDelete')">Batal</button>
            <button type="button" class="btn" style="background: #DC2626; color: #FFFFFF;" onclick="submitPendingDelete()">Ya, Hapus</button>
        </div>
    </div>
</div>
