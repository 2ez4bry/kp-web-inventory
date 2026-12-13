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
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
    };

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(modal => {
                modal.classList.remove('active');
                document.body.style.overflow = '';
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

    const searchInputs = document.querySelectorAll('.table-search-input');
    searchInputs.forEach(input => {
        const targetTableId = input.getAttribute('data-target-table');
        const table = document.getElementById(targetTableId);
        if (!table) return;

        input.addEventListener('input', () => {
            const query = input.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            const counterId = input.getAttribute('data-counter-id');
            if (counterId) {
                const counter = document.getElementById(counterId);
                if (counter) {
                    counter.innerText = `Menampilkan ${visibleCount} hasil`;
                }
            }
        });
    });

    const categorySelects = document.querySelectorAll('.category-filter-select');
    categorySelects.forEach(select => {
        const targetTableId = select.getAttribute('data-target-table');
        const table = document.getElementById(targetTableId);
        if (!table) return;

        select.addEventListener('change', () => {
            const cat = select.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const rowCategory = (row.getAttribute('data-category') || '').toLowerCase();
                if (cat === '' || cat === 'semua kategori' || rowCategory.includes(cat) || row.textContent.toLowerCase().includes(cat)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });

    const inputJumlahMasuk = document.getElementById('inputJumlahMasuk');
    const selectBahanMasuk = document.getElementById('selectBahanMasuk');
    const stockPreviewMasuk = document.getElementById('stockPreviewMasuk');

    function updatePenerimaanPreview() {
        if (!selectBahanMasuk || !inputJumlahMasuk || !stockPreviewMasuk) return;
        const selectedOpt = selectBahanMasuk.options[selectBahanMasuk.selectedIndex];
        if (!selectedOpt) return;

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
        if (!selectedOpt) return;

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
