@extends('admin.layouts.app')

@section('title', 'Tambah Akreditasi')

@section('content')
<div class="px-3 py-3">
    
    {{-- HEADER --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Tambah Akreditasi Baru</h1>
            <p class="text-muted small mb-0">Lengkapi formulir di bawah untuk menambahkan data akreditasi.</p>
        </div>
        <a href="{{ route('admin.accreditations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        {{-- KOLOM KIRI: FORM --}}
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 fw-bold text-primary"><i class="fas fa-certificate me-2"></i>Formulir Data Akreditasi</h6>
                </div>
                <div class="card-body">
                    
                    {{-- ✅ ERROR DISPLAY --}}
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h6 class="alert-heading mb-2">
                                <i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan!
                            </h6>
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.accreditations.store') }}" method="POST" enctype="multipart/form-data" id="accreditationForm">
                        @csrf

                        {{-- 1. TIPE & KATEGORI --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase text-xs fw-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-layer-group me-2"></i>Tipe Akreditasi
                            </h6>
                            
                            <div class="row g-3">
                                {{-- Type --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Tipe Akreditasi <span class="text-danger">*</span></label>
                                    <select name="type" 
                                            id="type" 
                                            class="form-select @error('type') is-invalid @enderror"
                                            required
                                            onchange="toggleCategoryField()">
                                        <option value="">Pilih Tipe Akreditasi</option>
                                        @foreach($types as $key => $label)
                                            <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Pilih tipe sesuai dengan jenis akreditasi</small>
                                </div>

                                {{-- Category (Conditional) --}}
                                <div id="categoryField" class="col-md-12" style="display: {{ old('type') == 'program_studi' ? 'block' : 'none' }}">
                                    <label class="form-label fw-bold small">Kategori Program <span class="text-muted">(Opsional untuk Prodi)</span></label>
                                    <select name="category" 
                                            id="category" 
                                            class="form-select @error('category') is-invalid @enderror">
                                        <option value="">Tidak Ada / Umum</option>
                                        @foreach($categories as $key => $label)
                                            <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Contoh: S1, S2, D3 (untuk membedakan jenjang)</small>
                                </div>
                            </div>
                        </div>

                        {{-- 2. INFORMASI PROGRAM --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase text-xs fw-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-graduation-cap me-2"></i>Informasi Program
                            </h6>
                            
                            <div class="row g-3">
                                {{-- Study Program --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">
                                        <span id="programLabel">Program Studi / Perguruan Tinggi</span> 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           name="study_program" 
                                           id="study_program" 
                                           value="{{ old('study_program') }}"
                                           class="form-control @error('study_program') is-invalid @enderror"
                                           placeholder="Contoh: Sistem Informasi atau STIE Sebelas April"
                                           required>
                                    @error('study_program')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Grade --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Peringkat Akreditasi <span class="text-danger">*</span></label>
                                    <select name="grade" 
                                            id="grade" 
                                            class="form-select @error('grade') is-invalid @enderror"
                                            required>
                                        <option value="">Pilih Peringkat</option>
                                        @foreach($grades as $key => $label)
                                            <option value="{{ $key }}" {{ old('grade') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('grade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Accreditation Body --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Lembaga Akreditasi <span class="text-danger">*</span></label>
                                    <select name="accreditation_body" 
                                            id="accreditation_body" 
                                            class="form-select @error('accreditation_body') is-invalid @enderror"
                                            required>
                                        <option value="">Pilih Lembaga</option>
                                        @foreach($bodies as $key => $label)
                                            <option value="{{ $key }}" {{ old('accreditation_body', 'BAN-PT') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('accreditation_body')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Certificate Number --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Nomor Sertifikat</label>
                                    <input type="text" 
                                           name="certificate_number" 
                                           id="certificate_number" 
                                           value="{{ old('certificate_number') }}"
                                           class="form-control @error('certificate_number') is-invalid @enderror"
                                           placeholder="Contoh: 1234/BAN-PT/Ak-PPJ/S/XI/2023">
                                    @error('certificate_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 3. MASA BERLAKU --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase text-xs fw-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-calendar-alt me-2"></i>Masa Berlaku
                            </h6>
                            
                            <div class="row g-3">
                                {{-- Valid From --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Berlaku Dari</label>
                                    <input type="date" 
                                           name="valid_from" 
                                           id="valid_from" 
                                           value="{{ old('valid_from') }}"
                                           class="form-control @error('valid_from') is-invalid @enderror">
                                    @error('valid_from')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Valid Until --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Berlaku Sampai <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           name="valid_until" 
                                           id="valid_until" 
                                           value="{{ old('valid_until') }}"
                                           class="form-control @error('valid_until') is-invalid @enderror"
                                           required>
                                    @error('valid_until')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 4. SERTIFIKAT FILE --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase text-xs fw-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-file-pdf me-2"></i>Sertifikat Akreditasi
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Upload File Sertifikat (PDF) <span class="text-muted">(Opsional)</span></label>
                                    <input type="file" 
                                           name="certificate_file" 
                                           id="certificate_file" 
                                           class="form-control @error('certificate_file') is-invalid @enderror"
                                           accept=".pdf,application/pdf"
                                           onchange="updateFileName(this)">
                                    <div class="form-text text-muted small">Format: PDF. Maksimal 5MB. Kosongkan jika file belum tersedia.</div>
                                    @error('certificate_file')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                    {{-- File Name Display --}}
                                    <div id="file-name" class="d-none mt-2 p-2 bg-success bg-opacity-10 rounded border border-success">
                                        <i class="fas fa-file-pdf text-success me-2"></i>
                                        <span class="small fw-medium text-success"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 5. INFORMASI TAMBAHAN --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase text-xs fw-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-info-circle me-2"></i>Informasi Tambahan
                            </h6>
                            
                            <div class="row g-3">
                                {{-- Description --}}
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Deskripsi</label>
                                    <textarea name="description" 
                                              id="description" 
                                              rows="4"
                                              class="form-control @error('description') is-invalid @enderror"
                                              placeholder="Tambahkan catatan atau informasi tambahan...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 6. STATUS --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase text-xs fw-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-cog me-2"></i>Pengaturan Status
                            </h6>
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    {{-- ✅ Active Checkbox --}}
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="is_active" 
                                               name="is_active" 
                                               value="1"
                                               {{ (old('_token') ? old('is_active') : true) ? 'checked' : '' }}
                                               onchange="handleActiveChange()">
                                        <label class="form-check-label fw-bold" for="is_active">
                                            <i class="fas fa-check-circle text-success me-1"></i> Aktifkan akreditasi ini
                                        </label>
                                        <small class="d-block text-muted mt-1">Akreditasi yang aktif akan ditampilkan di halaman publik website.</small>
                                    </div>

                                    {{-- ✅ Historical Checkbox --}}
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="is_historical" 
                                               name="is_historical" 
                                               value="1"
                                               {{ old('is_historical', false) ? 'checked' : '' }}
                                               onchange="handleHistoricalChange()">
                                        <label class="form-check-label fw-bold text-warning" for="is_historical">
                                            <i class="fas fa-history me-1"></i> Tandai sebagai Data Riwayat
                                        </label>
                                        <small class="d-block text-muted mt-1">
                                            ⚠️ <strong>Data riwayat akan langsung masuk ke halaman "Riwayat Akreditasi"</strong> tanpa menunggu masa berlaku habis. 
                                            Gunakan untuk akreditasi lama yang ingin ditampilkan sebagai arsip historis.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ✅ BUTTONS WITH LOADING STATE --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.accreditations.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-sm" id="submitBtn">
                                <span id="submitText">
                                    <i class="fas fa-save me-1"></i> Simpan Akreditasi
                                </span>
                                <span id="loadingText" class="d-none">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                    Menyimpan...
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: PETUNJUK --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-left-primary" style="position: sticky; top: 100px;">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Petunjuk Pengisian</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info border-0 bg-info-subtle text-info-emphasis mb-3" role="alert">
                        <small><strong>Tips:</strong> Field yang bertanda <span class="text-danger">*</span> wajib diisi.</small>
                    </div>

                    <div class="space-y-3">
                        {{-- Guide 1 --}}
                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-primary fw-bold mb-2 small">
                                <i class="fas fa-layer-group text-primary me-2"></i> Tipe Akreditasi
                            </h6>
                            <p class="text-muted small mb-0">
                                • <strong>Perguruan Tinggi:</strong> Akreditasi institusi PT<br>
                                • <strong>Program Studi:</strong> Akreditasi per program studi
                            </p>
                        </div>

                        {{-- Guide 2 --}}
                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-success fw-bold mb-2 small">
                                <i class="fas fa-graduation-cap text-success me-2"></i> Kategori Program
                            </h6>
                            <p class="text-muted small mb-0">
                                Kategori hanya untuk Program Studi.<br>
                                Contoh: S1, S2, S3, D3, D4 untuk membedakan jenjang pendidikan.
                            </p>
                        </div>

                        {{-- Guide 3 --}}
                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-warning fw-bold mb-2 small">
                                <i class="fas fa-medal text-warning me-2"></i> Peringkat
                            </h6>
                            <p class="text-muted small mb-0">
                                • <strong>Unggul:</strong> Peringkat tertinggi<br>
                                • <strong>A:</strong> Sangat Baik<br>
                                • <strong>B:</strong> Baik<br>
                                • <strong>C:</strong> Cukup
                            </p>
                        </div>

                        {{-- Guide 4 --}}
                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-danger fw-bold mb-2 small">
                                <i class="fas fa-file-pdf text-danger me-2"></i> File Sertifikat
                            </h6>
                            <p class="text-muted small mb-0">
                                • Format: PDF saja<br>
                                • Ukuran: Maksimal 5MB<br>
                                • Pastikan file readable dan tidak corrupt
                            </p>
                        </div>

                        {{-- Guide 5 --}}
                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-info fw-bold mb-2 small">
                                <i class="fas fa-calendar-alt text-info me-2"></i> Masa Berlaku
                            </h6>
                            <p class="text-muted small mb-0">
                                Sistem akan otomatis menghitung status:<br>
                                • <span class="badge bg-success">Aktif</span> jika masih berlaku<br>
                                • <span class="badge bg-warning">Akan Berakhir</span> 6 bulan sebelum expired<br>
                                • <span class="badge bg-danger">Kadaluarsa</span> sudah lewat tanggal
                            </p>
                        </div>

                        {{-- Guide 6 --}}
                        <div class="bg-light p-3 rounded border border-warning">
                            <h6 class="text-warning fw-bold mb-2 small">
                                <i class="fas fa-history text-warning me-2"></i> Data Riwayat
                            </h6>
                            <p class="text-muted small mb-0">
                                <strong>Centang "Tandai sebagai Data Riwayat" jika:</strong><br>
                                • Akreditasi sudah tidak berlaku lagi<br>
                                • Ingin langsung masuk halaman Riwayat<br>
                                • Tidak ingin menunggu tanggal kadaluarsa<br>
                                <br>
                                <span class="text-warning">⚠️ Data riwayat otomatis non-aktif</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ COMPLETE JAVASCRIPT --}}
<script>
// ✅ Prevent double submit
let isSubmitting = false;

// ✅ Form submission handler
document.getElementById('accreditationForm').addEventListener('submit', function(e) {
    if (isSubmitting) {
        e.preventDefault();
        return false;
    }
    
    // Validasi file
    const fileInput = document.getElementById('certificate_file');
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const fileSize = file.size;
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        // Check size
        if (fileSize > maxSize) {
            e.preventDefault();
            alert('⚠️ Ukuran file terlalu besar! Maksimal 5MB\n\nUkuran file Anda: ' + (fileSize / 1024 / 1024).toFixed(2) + ' MB');
            return false;
        }
        
        // Check extension
        const fileName = file.name;
        const fileExt = fileName.split('.').pop().toLowerCase();
        if (fileExt !== 'pdf') {
            e.preventDefault();
            alert('⚠️ File harus berupa PDF!\n\nFile Anda: .' + fileExt);
            return false;
        }
    }
    
    // Show loading state
    isSubmitting = true;
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const loadingText = document.getElementById('loadingText');
    
    submitBtn.disabled = true;
    submitText.classList.add('d-none');
    loadingText.classList.remove('d-none');
    
    console.log('Form submitting...');
});

function updateFileName(input) {
    const fileNameDisplay = document.getElementById('file-name');
    const span = fileNameDisplay.querySelector('span');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const fileName = file.name;
        const fileSize = (file.size / 1024 / 1024).toFixed(2);
        
        // Validasi size
        if (file.size > 5 * 1024 * 1024) {
            alert('⚠️ Ukuran file terlalu besar! Maksimal 5MB\n\nUkuran file Anda: ' + fileSize + ' MB');
            input.value = '';
            fileNameDisplay.classList.add('d-none');
            return;
        }
        
        // Validasi extension
        const allowedExt = ['pdf'];
        const fileExt = fileName.split('.').pop().toLowerCase();
        
        if (!allowedExt.includes(fileExt)) {
            alert('⚠️ File harus berupa PDF!\n\nFile Anda: .' + fileExt);
            input.value = '';
            fileNameDisplay.classList.add('d-none');
            return;
        }
        
        // Show file info
        span.textContent = `${fileName} (${fileSize} MB)`;
        fileNameDisplay.classList.remove('d-none');
        
        console.log('File selected:', fileName, fileSize + ' MB');
    } else {
        fileNameDisplay.classList.add('d-none');
    }
}

function toggleCategoryField() {
    const typeSelect = document.getElementById('type');
    const categoryField = document.getElementById('categoryField');
    const programLabel = document.getElementById('programLabel');
    const selectedType = typeSelect.value;
    
    if (selectedType === 'program_studi') {
        categoryField.style.display = 'block';
        programLabel.textContent = 'Program Studi';
    } else if (selectedType === 'perguruan_tinggi') {
        categoryField.style.display = 'none';
        programLabel.textContent = 'Nama Perguruan Tinggi';
        document.getElementById('category').value = '';
    } else {
        categoryField.style.display = 'none';
        programLabel.textContent = 'Program Studi / Perguruan Tinggi';
    }
}

function handleHistoricalChange() {
    const historicalCheckbox = document.getElementById('is_historical');
    const activeCheckbox = document.getElementById('is_active');
    
    if (historicalCheckbox.checked) {
        activeCheckbox.checked = false;
        
        const confirmMsg = '⚠️ Data Riwayat:\n\n' +
                          '• Akan otomatis DINONAKTIFKAN\n' +
                          '• Langsung masuk halaman "Riwayat Akreditasi"\n' +
                          '• Tidak perlu menunggu tanggal kadaluarsa\n\n' +
                          'Lanjutkan?';
        
        if (!confirm(confirmMsg)) {
            historicalCheckbox.checked = false;
            activeCheckbox.checked = true;
        }
    }
}

function handleActiveChange() {
    const historicalCheckbox = document.getElementById('is_historical');
    const activeCheckbox = document.getElementById('is_active');
    
    if (activeCheckbox.checked && historicalCheckbox.checked) {
        historicalCheckbox.checked = false;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleCategoryField();
    
    // ✅ Reset loading state jika ada error
    @if($errors->any())
        isSubmitting = false;
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const loadingText = document.getElementById('loadingText');
        
        if (submitBtn) {
            submitBtn.disabled = false;
            submitText.classList.remove('d-none');
            loadingText.classList.add('d-none');
        }
        
        // Scroll to top to show error
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        console.log('Form has validation errors, reset state');
    @endif
    
    console.log('Page loaded, form ready');
});
</script>
@endsection