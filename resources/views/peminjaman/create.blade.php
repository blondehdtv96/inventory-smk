@extends('layouts.ios16')

@section('title', 'Ajukan Peminjaman - Inventory TKJ')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 32px;
        color: white;
        margin-bottom: 32px;
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }
    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .page-header p {
        opacity: 0.95;
        font-size: 1.05rem;
        margin-bottom: 0;
    }
    .form-section {
        margin-bottom: 32px;
        padding-bottom: 32px;
        border-bottom: 2px solid var(--ios-separator);
    }
    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--ios-label);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .section-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: linear-gradient(135deg, var(--ios-blue), var(--ios-teal));
        color: white;
    }
    .item-card {
        background: white;
        border: 2px solid var(--ios-separator);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 16px;
        transition: all 0.3s ease;
        position: relative;
    }
    .item-card:hover {
        border-color: var(--ios-blue);
        box-shadow: 0 4px 12px rgba(0, 122, 255, 0.15);
        transform: translateY(-2px);
    }
    .item-card-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 2px solid var(--ios-separator);
    }
    .item-number {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        font-weight: 700;
        font-size: 0.95rem;
    }
    .form-label {
        font-weight: 600;
        color: var(--ios-label);
        margin-bottom: 8px;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .form-label .required {
        color: #ef4444;
        margin-left: 4px;
    }
    .ios-form-control, .ios-form-select {
        border: 2px solid var(--ios-separator);
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: var(--ios-grouped-background);
        width: 100%;
    }
    .ios-form-control:focus, .ios-form-select:focus {
        border-color: var(--ios-blue);
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        background: white;
        transform: translateY(-2px);
        outline: none;
    }
    .form-text {
        font-size: 0.875rem;
        color: var(--ios-secondary-label);
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .btn-action {
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }
    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }
    .btn-success-gradient {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    .btn-add-item {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .btn-add-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.3);
    }
    .btn-remove-item {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 2px solid rgba(239, 68, 68, 0.2);
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-remove-item:hover {
        background: #ef4444;
        color: white;
        border-color: #ef4444;
        transform: translateY(-2px);
    }
    .info-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 700;
    }
    .item-info-box {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(99, 102, 241, 0.05));
        border: 2px solid rgba(59, 130, 246, 0.15);
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }
    .info-card {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
        border: 2px solid rgba(99, 102, 241, 0.15);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .info-card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--ios-label);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .alert-modern {
        border: none;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        border-left: 4px solid;
    }
    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        border-left-color: #ef4444;
    }
    .alert-danger h6 {
        color: #ef4444;
        font-weight: 700;
        margin-bottom: 12px;
    }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--ios-grouped-background);
        border-radius: 16px;
        border: 2px dashed var(--ios-separator);
    }
    .empty-state i {
        font-size: 4rem;
        color: var(--ios-secondary-label);
        opacity: 0.5;
        margin-bottom: 16px;
    }
    .empty-state p {
        color: var(--ios-secondary-label);
        font-size: 1.1rem;
        margin-bottom: 24px;
    }
</style>
@endpush

@section('content')
<div class="fade-in">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-plus-circle-fill me-3"></i>Ajukan Peminjaman Alat</h1>
                <p>Isi formulir dengan lengkap untuk mengajukan peminjaman alat TKJ</p>
            </div>
            <div>
                <a href="{{ route('peminjaman.index') }}" class="btn-action" style="background: rgba(255,255,255,0.2); color: white;">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="ios-card" style="border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <div class="ios-card-body" style="padding: 40px;">
                    @if($errors->any())
                        <div class="alert alert-danger alert-modern">
                            <h6><i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi Kesalahan</h6>
                            <ul class="mb-0" style="padding-left: 20px;">
                                @foreach($errors->all() as $error)
                                    <li style="color: #ef4444;">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('peminjaman.store') }}" method="POST" id="peminjamanForm">
                        @csrf
                        
                        <!-- Section: Pilih Alat -->
                        <div class="form-section">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="section-title mb-0">
                                    <div class="section-icon">
                                        <i class="bi bi-box-seam"></i>
                                    </div>
                                    <span>Pilih Alat yang Dipinjam</span>
                                </div>
                                <button type="button" class="btn-add-item" onclick="addItem()">
                                    <i class="bi bi-plus-lg"></i>
                                    <span>Tambah Alat</span>
                                </button>
                            </div>
                            
                            <div id="items-container">
                                <!-- Items will be added here dynamically -->
                            </div>
                            
                            @error('items')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Section: Waktu Peminjaman -->
                        <div class="form-section">
                            <div class="section-title">
                                <div class="section-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                    <i class="bi bi-calendar-range"></i>
                                </div>
                                <span>Waktu Peminjaman</span>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="tanggal_pinjam" class="form-label">
                                        <i class="bi bi-calendar-check"></i>
                                        Waktu Mulai<span class="required">*</span>
                                    </label>
                                    <input type="datetime-local" class="ios-form-control @error('tanggal_pinjam') is-invalid @enderror" 
                                           id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d\TH:i')) }}" 
                                           min="{{ date('Y-m-d\TH:i') }}" required>
                                    <div class="form-text">
                                        <i class="bi bi-info-circle"></i>
                                        <span>Pilih tanggal dan waktu mulai peminjaman</span>
                                    </div>
                                    @error('tanggal_pinjam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="tanggal_selesai" class="form-label">
                                        <i class="bi bi-calendar-x"></i>
                                        Waktu Selesai<span class="required">*</span>
                                    </label>
                                    <input type="datetime-local" class="ios-form-control @error('tanggal_selesai') is-invalid @enderror" 
                                           id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" 
                                           min="{{ date('Y-m-d\TH:i') }}" required>
                                    <div class="form-text">
                                        <i class="bi bi-info-circle"></i>
                                        <span>Pilih tanggal dan waktu pengembalian alat</span>
                                    </div>
                                    @error('tanggal_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section: Detail Peminjaman -->
                        <div class="form-section">
                            <div class="section-title">
                                <div class="section-icon" style="background: linear-gradient(135deg, #8b5cf6, #6366f1);">
                                    <i class="bi bi-file-text"></i>
                                </div>
                                <span>Detail Peminjaman</span>
                            </div>

                            <div class="mb-4">
                                <label for="keperluan" class="form-label">
                                    <i class="bi bi-chat-square-text"></i>
                                    Keperluan<span class="required">*</span>
                                </label>
                                <textarea class="ios-form-control @error('keperluan') is-invalid @enderror" 
                                          id="keperluan" name="keperluan" rows="4" required 
                                          placeholder="Jelaskan secara detail untuk keperluan apa alat ini dipinjam...">{{ old('keperluan') }}</textarea>
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Jelaskan tujuan dan kegiatan yang memerlukan alat ini</span>
                                </div>
                                @error('keperluan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="catatan" class="form-label">
                                    <i class="bi bi-sticky"></i>
                                    Catatan Tambahan
                                </label>
                                <textarea class="ios-form-control @error('catatan') is-invalid @enderror" 
                                          id="catatan" name="catatan" rows="3" 
                                          placeholder="Catatan tambahan untuk admin (opsional)...">{{ old('catatan') }}</textarea>
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Informasi tambahan yang perlu diketahui admin</span>
                                </div>
                                @error('catatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Info Card -->
                        <div class="info-card">
                            <div class="info-card-title">
                                <i class="bi bi-lightbulb-fill" style="color: #f59e0b;"></i>
                                <span>Informasi Penting</span>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul style="list-style: none; padding: 0; margin: 0;">
                                        <li style="padding: 8px 0; color: var(--ios-secondary-label); display: flex; align-items: start; gap: 10px;">
                                            <i class="bi bi-check-circle-fill" style="color: var(--ios-green); margin-top: 2px;"></i>
                                            <span>Pengajuan akan diverifikasi oleh admin terlebih dahulu</span>
                                        </li>
                                        <li style="padding: 8px 0; color: var(--ios-secondary-label); display: flex; align-items: start; gap: 10px;">
                                            <i class="bi bi-check-circle-fill" style="color: var(--ios-green); margin-top: 2px;"></i>
                                            <span>Pastikan semua data yang diisi sudah benar dan lengkap</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul style="list-style: none; padding: 0; margin: 0;">
                                        <li style="padding: 8px 0; color: var(--ios-secondary-label); display: flex; align-items: start; gap: 10px;">
                                            <i class="bi bi-check-circle-fill" style="color: var(--ios-green); margin-top: 2px;"></i>
                                            <span>Anda akan mendapat notifikasi status peminjaman</span>
                                        </li>
                                        <li style="padding: 8px 0; color: var(--ios-secondary-label); display: flex; align-items: start; gap: 10px;">
                                            <i class="bi bi-check-circle-fill" style="color: var(--ios-green); margin-top: 2px;"></i>
                                            <span>Alat harus dikembalikan sesuai kondisi semula</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center" style="margin-top: 32px;">
                            <a href="{{ route('peminjaman.index') }}" class="btn-action" style="background: var(--ios-gray3); color: var(--ios-label);">
                                <i class="bi bi-x-circle"></i>
                                <span>Batal</span>
                            </a>
                            <button type="submit" class="btn-action btn-success-gradient">
                                <i class="bi bi-send-fill"></i>
                                <span>Ajukan Peminjaman</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let itemIndex = 0;
const alats = @json($alats);

// Group alat by kategori
const groupedAlat = {};
alats.forEach(alat => {
    if (!groupedAlat[alat.kategori]) groupedAlat[alat.kategori] = [];
    groupedAlat[alat.kategori].push(alat);
});

function addItem() {
    const container = document.getElementById('items-container');
    const itemDiv = document.createElement('div');
    itemDiv.className = 'item-card';
    itemDiv.id = `item-${itemIndex}`;
    
    itemDiv.innerHTML = `
        <div class="item-card-header">
            <div class="item-number">
                <i class="bi bi-box-seam"></i>
                <span>Alat #${itemIndex + 1}</span>
            </div>
            <button type="button" class="btn-remove-item" onclick="removeItem(${itemIndex})">
                <i class="bi bi-trash"></i>
                <span>Hapus</span>
            </button>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-search"></i>
                    Pilih Alat<span class="required">*</span>
                </label>
                <select class="ios-form-select" name="items[${itemIndex}][alat_id]" onchange="updateItemInfo(${itemIndex})" required>
                    <option value="">-- Pilih Alat --</option>
                    ${Object.keys(groupedAlat).map(kategori => `
                        <optgroup label="${kategori}">
                            ${groupedAlat[kategori].map(alat => `
                                <option value="${alat.id}"
                                        data-stok="${alat.stok}"
                                        data-nama="${alat.nama}"
                                        data-kode="${alat.kode}"
                                        data-kategori="${alat.kategori}"
                                        data-lokasi="${alat.lokasi}">
                                    ${alat.nama} (${alat.kode}) - Stok: ${alat.stok}
                                </option>
                            `).join('')}
                        </optgroup>
                    `).join('')}
                </select>
                <div class="form-text">
                    <i class="bi bi-info-circle"></i>
                    <span>Pilih alat yang ingin dipinjam</span>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <label class="form-label">
                    <i class="bi bi-123"></i>
                    Jumlah<span class="required">*</span>
                </label>
                <input type="number" class="ios-form-control" name="items[${itemIndex}][jumlah]" 
                       min="1" max="" value="1" required>
                <div class="form-text">
                    <i class="bi bi-info-circle"></i>
                    <span>Jumlah yang dipinjam</span>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <label class="form-label">
                    <i class="bi bi-box"></i>
                    Stok Tersedia
                </label>
                <div style="padding: 14px 0;">
                    <span class="info-badge" style="background: rgba(59, 130, 246, 0.15); color: #3b82f6;" id="stok-${itemIndex}">
                        <i class="bi bi-dash-circle"></i>
                        <span>-</span>
                    </span>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">
                    <i class="bi bi-chat-left-dots"></i>
                    Keterangan (Opsional)
                </label>
                <textarea class="ios-form-control" name="items[${itemIndex}][keterangan]" rows="2" 
                          placeholder="Keterangan khusus untuk alat ini (opsional)..."></textarea>
                <div class="form-text">
                    <i class="bi bi-info-circle"></i>
                    <span>Informasi tambahan tentang penggunaan alat ini</span>
                </div>
            </div>
        </div>
        
        <div id="item-info-${itemIndex}" style="display: none;">
            <div class="item-info-box">
                <div class="row">
                    <div class="col-md-4">
                        <small style="color: var(--ios-secondary-label); display: block; margin-bottom: 4px;">
                            <i class="bi bi-tag me-1"></i><strong>Kategori</strong>
                        </small>
                        <span id="info-kategori-${itemIndex}" style="color: var(--ios-label); font-weight: 600;"></span>
                    </div>
                    <div class="col-md-4">
                        <small style="color: var(--ios-secondary-label); display: block; margin-bottom: 4px;">
                            <i class="bi bi-geo-alt me-1"></i><strong>Lokasi</strong>
                        </small>
                        <span id="info-lokasi-${itemIndex}" style="color: var(--ios-label); font-weight: 600;"></span>
                    </div>
                    <div class="col-md-4">
                        <small style="color: var(--ios-secondary-label); display: block; margin-bottom: 4px;">
                            <i class="bi bi-upc me-1"></i><strong>Kode Alat</strong>
                        </small>
                        <span id="info-kode-${itemIndex}" style="color: var(--ios-label); font-weight: 600;"></span>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    container.appendChild(itemDiv);
    itemIndex++;
}

function removeItem(index) {
    const itemDiv = document.getElementById(`item-${index}`);
    if (itemDiv) {
        itemDiv.style.opacity = '0';
        itemDiv.style.transform = 'translateX(-20px)';
        setTimeout(() => {
            itemDiv.remove();
            updateItemNumbers();
        }, 300);
    }
}

function updateItemNumbers() {
    const items = document.querySelectorAll('.item-card');
    items.forEach((item, index) => {
        const numberSpan = item.querySelector('.item-number span');
        if (numberSpan) {
            numberSpan.textContent = `Alat #${index + 1}`;
        }
    });
}

function updateItemInfo(index) {
    const select = document.querySelector(`select[name="items[${index}][alat_id]"]`);
    const selectedOption = select.options[select.selectedIndex];
    const qtyInput = document.querySelector(`input[name="items[${index}][jumlah]"]`);
    const stokBadge = document.getElementById(`stok-${index}`);
    const infoDiv = document.getElementById(`item-info-${index}`);
    
    if (selectedOption.value) {
        // Update stock info
        const stok = selectedOption.dataset.stok;
        stokBadge.innerHTML = `<i class="bi bi-check-circle"></i><span>${stok}</span>`;
        
        // Update quantity max
        qtyInput.max = stok;
        
        // Reset quantity if exceeds max
        if (parseInt(qtyInput.value) > parseInt(stok)) {
            qtyInput.value = stok;
        }
        
        // Show item info
        document.getElementById(`info-kategori-${index}`).textContent = selectedOption.dataset.kategori;
        document.getElementById(`info-lokasi-${index}`).textContent = selectedOption.dataset.lokasi;
        document.getElementById(`info-kode-${index}`).textContent = selectedOption.dataset.kode;
        infoDiv.style.display = 'block';
        
        // Animate info box
        infoDiv.style.opacity = '0';
        infoDiv.style.transform = 'translateY(-10px)';
        setTimeout(() => {
            infoDiv.style.transition = 'all 0.3s ease';
            infoDiv.style.opacity = '1';
            infoDiv.style.transform = 'translateY(0)';
        }, 10);
    } else {
        stokBadge.innerHTML = '<i class="bi bi-dash-circle"></i><span>-</span>';
        qtyInput.max = '';
        infoDiv.style.display = 'none';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('items-container');
    
    if (alats.filter(alat => alat.stok > 0).length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>Maaf, saat ini tidak ada alat yang tersedia untuk dipinjam.</p>
                <a href="{{ route('peminjaman.index') }}" class="btn-action" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Daftar Peminjaman</span>
                </a>
            </div>
        `;
    } else {
        addItem();
    }
    
    // Auto-select alat if alat_id is provided in URL
    const urlParams = new URLSearchParams(window.location.search);
    const alatId = urlParams.get('alat_id');
    if (alatId) {
        setTimeout(() => {
            const firstSelect = document.querySelector('select[name="items[0][alat_id]"]');
            if (firstSelect) {
                firstSelect.value = alatId;
                updateItemInfo(0);
            }
        }, 100);
    }
});

// Form validation
document.getElementById('peminjamanForm')?.addEventListener('submit', function(e) {
    const items = document.querySelectorAll('.item-card');
    if (items.length === 0) {
        e.preventDefault();
        alert('Silakan tambahkan minimal satu alat yang ingin dipinjam.');
        return false;
    }
});
</script>
@endpush
@endsection