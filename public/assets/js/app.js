document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.getElementById('mobileToggle');
    const appSidebar = document.getElementById('appSidebar');
    if (mobileToggle && appSidebar) {
        mobileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            appSidebar.classList.toggle('show');
        });

        // Tutup sidebar saat pengguna mengetuk area di luar sidebar
        document.addEventListener('click', (e) => {
            if (appSidebar.classList.contains('show') && !appSidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                appSidebar.classList.remove('show');
            }
        });
    }

    window.openModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
            document.documentElement.classList.add('modal-open');
            document.body.classList.add('modal-open');
        }
    };

    window.closeModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('active');
            document.documentElement.classList.remove('modal-open');
            document.body.classList.remove('modal-open');
        }
    };

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('active');
                document.documentElement.classList.remove('modal-open');
                document.body.classList.remove('modal-open');
            }
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(modal => {
                modal.classList.remove('active');
                document.documentElement.classList.remove('modal-open');
                document.body.classList.remove('modal-open');
            });
        }
    });

    window.showToast = function(message) {
        let toast = document.getElementById('appToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'appToast';
            toast.className = 'toast-notice';
            document.body.appendChild(toast);
        }
        toast.innerHTML = `
            <i class="bi bi-check-lg" style="color: #68D391; font-size: 16px;"></i>
            <span>${message}</span>
        `;
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3200);
    };

    // Menyaring baris tabel berdasarkan pencarian teks, kategori, status, dan rentang tanggal
    function applyTableFilters(tableId) {
        const table = document.getElementById(tableId);
        if (!table) return;

        const searchInput = document.querySelector(`.table-search-input[data-target-table="${tableId}"]`);
        const categorySelect = document.querySelector(`.category-filter-select[data-target-table="${tableId}"]`);
        const statusSelect = document.querySelector(`.status-filter-select[data-target-table="${tableId}"]`);
        const dateFromInput = document.querySelector(`.date-from-filter[data-target-table="${tableId}"]`);
        const dateToInput = document.querySelector(`.date-to-filter[data-target-table="${tableId}"]`);

        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const cat = categorySelect ? categorySelect.value.toLowerCase().trim() : '';
        const status = statusSelect ? statusSelect.value.toLowerCase().trim() : '';
        const dateFrom = dateFromInput ? dateFromInput.value.trim() : '';
        const dateTo = dateToInput ? dateToInput.value.trim() : '';

        const rows = table.querySelectorAll('tbody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const searchTarget = row.hasAttribute('data-search')
                ? (row.getAttribute('data-search') || '').toLowerCase()
                : text;
            const rowCategory = (row.getAttribute('data-category') || '').toLowerCase();
            const rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
            const rowDate = (row.getAttribute('data-date') || '').trim();

            const matchQuery = query === '' || searchTarget.includes(query);
            const matchCategory = cat === '' || cat === 'semua kategori' || rowCategory === cat || text.includes(cat);
            const matchStatus = status === '' || rowStatus === status;
            const matchDateFrom = dateFrom === '' || (rowDate !== '' && rowDate >= dateFrom);
            const matchDateTo = dateTo === '' || (rowDate !== '' && rowDate <= dateTo);

            if (matchQuery && matchCategory && matchStatus && matchDateFrom && matchDateTo) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        const counterId = searchInput ? searchInput.getAttribute('data-counter-id') : null;
        if (counterId) {
            const counter = document.getElementById(counterId);
            if (counter) {
                counter.innerText = `Menampilkan ${visibleCount} hasil`;
            }
        }
    }

    document.querySelectorAll('.table-search-input').forEach(input => {
        const targetTableId = input.getAttribute('data-target-table');
        input.addEventListener('input', () => applyTableFilters(targetTableId));
    });

    document.querySelectorAll('.category-filter-select').forEach(select => {
        const targetTableId = select.getAttribute('data-target-table');
        select.addEventListener('change', () => applyTableFilters(targetTableId));
    });

    document.querySelectorAll('.status-filter-select').forEach(select => {
        const targetTableId = select.getAttribute('data-target-table');
        select.addEventListener('change', () => applyTableFilters(targetTableId));
    });

    document.querySelectorAll('.date-from-filter, .date-to-filter').forEach(input => {
        const targetTableId = input.getAttribute('data-target-table');
        input.addEventListener('change', () => applyTableFilters(targetTableId));
    });

    // Menyesuaikan lebar dropdown filter agar pas dengan teks yang dipilih
    function adjustSelectWidth(select) {
        if (window.innerWidth <= 768) {
            select.style.width = '';
            return;
        }
        const selectedOption = select.options[select.selectedIndex];
        if (!selectedOption) return;

        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        ctx.font = window.getComputedStyle(select).font;
        const textWidth = ctx.measureText(selectedOption.text).width;
        select.style.width = Math.ceil(textWidth + 48) + 'px';
    }

    document.querySelectorAll('.auto-width-select').forEach(select => {
        adjustSelectWidth(select);
        select.addEventListener('change', () => adjustSelectWidth(select));
        window.addEventListener('resize', () => adjustSelectWidth(select));
    });

    const inputJumlahMasuk = document.getElementById('inputJumlahMasuk');
    const selectBahanMasuk = document.getElementById('selectBahanMasuk');
    const stockPreviewMasuk = document.getElementById('stockPreviewMasuk');

    function setupIngredientSupplierFilter(ingredientSelectId, supplierSelectId) {
        const ingredientSelect = document.getElementById(ingredientSelectId);
        const supplierSelect = document.getElementById(supplierSelectId);
        if (!ingredientSelect || !supplierSelect) return;

        function refreshSuppliers() {
            const selectedOpt = ingredientSelect.options[ingredientSelect.selectedIndex];
            supplierSelect.innerHTML = '';

            if (!selectedOpt || !ingredientSelect.value) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '-- Pilih bahan terlebih dahulu --';
                supplierSelect.appendChild(opt);
                supplierSelect.disabled = true;
                return;
            }

            let suppliers = [];
            try {
                suppliers = JSON.parse(selectedOpt.getAttribute('data-suppliers') || '[]');
            } catch (e) {
                suppliers = [];
            }

            if (suppliers.length === 0) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '-- Bahan ini belum memiliki supplier --';
                supplierSelect.appendChild(opt);
                supplierSelect.disabled = true;
                return;
            }

            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = '-- Pilih Supplier --';
            supplierSelect.appendChild(defaultOpt);

            suppliers.forEach(sup => {
                const opt = document.createElement('option');
                opt.value = sup.id;
                opt.textContent = sup.name;
                supplierSelect.appendChild(opt);
            });

            supplierSelect.disabled = false;
            if (suppliers.length === 1) {
                supplierSelect.value = String(suppliers[0].id);
            }
        }

        ingredientSelect.addEventListener('change', refreshSuppliers);
        refreshSuppliers();
    }

    setupIngredientSupplierFilter('selectBahanMasuk', 'selectSupplierMasuk');
    setupIngredientSupplierFilter('modalSelectBahanMasuk', 'modalSelectSupplierMasuk');

    function updatePenerimaanPreview() {
        if (!selectBahanMasuk || !inputJumlahMasuk || !stockPreviewMasuk) return;
        const selectedOpt = selectBahanMasuk.options[selectBahanMasuk.selectedIndex];
        if (!selectedOpt || !selectBahanMasuk.value) {
            stockPreviewMasuk.innerHTML = `
                <span class="stock-preview-label">Stok setelah disimpan</span>
                <span class="stock-preview-calc">-</span>
            `;
            const unitInput = document.getElementById('inputSatuanMasuk');
            if (unitInput) unitInput.value = '';
            return;
        }

        const currentStock = parseFloat(selectedOpt.getAttribute('data-stock') || '0');
        const unit = selectedOpt.getAttribute('data-unit') || 'kotak';
        const addQty = parseFloat(inputJumlahMasuk.value || '0');
        const finalStock = Math.round((currentStock + (isNaN(addQty) ? 0 : addQty)) * 100) / 100;

        stockPreviewMasuk.innerHTML = `
            <span class="stock-preview-label">Stok setelah disimpan</span>
            <span class="stock-preview-calc">${currentStock} ${unit} &rarr; <strong>${finalStock} ${unit}</strong></span>
        `;

        const unitInput = document.getElementById('inputSatuanMasuk');
        if (unitInput) unitInput.value = unit;
    }

    if (inputJumlahMasuk && selectBahanMasuk) {
        inputJumlahMasuk.addEventListener('input', updatePenerimaanPreview);
        selectBahanMasuk.addEventListener('change', updatePenerimaanPreview);
        updatePenerimaanPreview();
    }

    const inputJumlahKeluar = document.getElementById('inputJumlahKeluar');
    const selectBahanKeluar = document.getElementById('selectBahanKeluar');
    const stockPreviewKeluar = document.getElementById('stockPreviewKeluar');

    function updatePemakaianPreview() {
        if (!selectBahanKeluar || !inputJumlahKeluar || !stockPreviewKeluar) return;
        const selectedOpt = selectBahanKeluar.options[selectBahanKeluar.selectedIndex];
        if (!selectedOpt || !selectBahanKeluar.value) {
            stockPreviewKeluar.innerHTML = `
                <span class="stock-preview-label">Stok setelah disimpan</span>
                <span class="stock-preview-calc">-</span>
            `;
            const unitInput = document.getElementById('inputSatuanKeluar');
            if (unitInput) unitInput.value = '';
            return;
        }

        const currentStock = parseFloat(selectedOpt.getAttribute('data-stock') || '0');
        const unit = selectedOpt.getAttribute('data-unit') || 'kg';
        const outQty = parseFloat(inputJumlahKeluar.value || '0');
        const finalStock = Math.max(0, Math.round((currentStock - (isNaN(outQty) ? 0 : outQty)) * 100) / 100);

        stockPreviewKeluar.innerHTML = `
            <span class="stock-preview-label">Stok setelah disimpan</span>
            <span class="stock-preview-calc">${currentStock} ${unit} &rarr; <strong>${finalStock} ${unit}</strong></span>
        `;

        const unitInput = document.getElementById('inputSatuanKeluar');
        if (unitInput) unitInput.value = unit;
    }

    if (inputJumlahKeluar && selectBahanKeluar) {
        inputJumlahKeluar.addEventListener('input', updatePemakaianPreview);
        selectBahanKeluar.addEventListener('change', updatePemakaianPreview);
        updatePemakaianPreview();
    }

    document.querySelectorAll('.interactive-form').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const successMsg = form.getAttribute('data-success-msg') || 'Data berhasil disimpan!';
            showToast(successMsg);
            
            const parentModal = form.closest('.modal-overlay');
            if (parentModal) {
                parentModal.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (!form.classList.contains('no-reset')) {
                form.reset();
            }
        });
    });

    const chartCanvas = document.getElementById('reportMovementChart');
    if (chartCanvas) {
        renderMovementChart(chartCanvas);

        // Gambar ulang grafik saat ukuran layar berubah (misalnya rotasi HP atau resize browser)
        window.addEventListener('resize', () => {
            renderMovementChart(chartCanvas);
        });
    }
});

function renderMovementChart(canvas) {
    const ctx = canvas.getContext('2d');
    canvas.style.width = '100%';
    canvas.style.display = 'block';
    const width = canvas.width = canvas.parentElement.clientWidth;
    const height = canvas.height = 240;
    ctx.clearRect(0, 0, width, height);

    const data = Array.isArray(window.dashboardChartData) ? window.dashboardChartData : [];
    if (data.length === 0) return;

    const padding = { top: 25, right: 20, bottom: 35, left: 20 };
    const chartWidth = width - padding.left - padding.right;
    const chartHeight = height - padding.top - padding.bottom;
    let maxVal = 4;
    data.forEach(item => {
        if (item.in > maxVal) maxVal = item.in;
        if (item.out > maxVal) maxVal = item.out;
    });

    const groupWidth = chartWidth / data.length;
    const barWidth = Math.min(18, groupWidth * 0.28);
    const barSpacing = 4;

    ctx.strokeStyle = '#ECE5DE';
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(padding.left, height - padding.bottom);
    ctx.lineTo(width - padding.right, height - padding.bottom);
    ctx.stroke();

    data.forEach((item, index) => {
        const groupCenterX = padding.left + (index * groupWidth) + (groupWidth / 2);

        const inBarHeight = (item.in / maxVal) * chartHeight;
        const inBarX = groupCenterX - barWidth - (barSpacing / 2);
        const inBarY = height - padding.bottom - inBarHeight;

        if (item.in > 0) {
            ctx.fillStyle = '#845A3F';
            ctx.fillRect(inBarX, inBarY, barWidth, inBarHeight);
            
            ctx.fillStyle = '#8C827A';
            ctx.font = '11px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(item.in, inBarX + (barWidth / 2), inBarY - 6);
        } else {
            ctx.fillStyle = '#A89E96';
            ctx.font = '11px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('0', inBarX + (barWidth / 2), height - padding.bottom - 6);
        }

        const outBarHeight = (item.out / maxVal) * chartHeight;
        const outBarX = groupCenterX + (barSpacing / 2);
        const outBarY = height - padding.bottom - outBarHeight;

        if (item.out > 0) {
            ctx.fillStyle = '#CBB9AA';
            ctx.fillRect(outBarX, outBarY, barWidth, outBarHeight);

            ctx.fillStyle = '#8C827A';
            ctx.font = '11px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(item.out, outBarX + (barWidth / 2), outBarY - 6);
        }

        ctx.fillStyle = '#8C827A';
        ctx.font = '12px sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(item.date, groupCenterX, height - 12);
    });
}
