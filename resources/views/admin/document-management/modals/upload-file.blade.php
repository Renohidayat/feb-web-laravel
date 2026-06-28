{{-- UPLOAD FILE MODAL --}}
<div class="modal fade" id="uploadFileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.document-management.file.upload') }}" method="POST" enctype="multipart/form-data" id="uploadFileForm">
                @csrf
                <input type="hidden" name="category_id" value="{{ $category_id }}">
                <input type="hidden" name="folder_id" value="{{ $folder_id }}">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-upload me-2 text-success"></i>Upload File
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    {{-- File Upload --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Pilih File <span class="text-danger">*</span></label>
                        <input type="file" 
                               name="file" 
                               id="file_upload"
                               class="form-control @error('file') is-invalid @enderror" 
                               required
                               onchange="updateFileInfo(this)">
                        <small class="text-muted">
                            Format: PDF, Word, Excel, PowerPoint, Image, ZIP. Maksimal 10MB.
                        </small>
                        @error('file')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        {{-- File Info Display --}}
                        <div id="file-info" class="d-none mt-2 p-2 bg-success bg-opacity-10 rounded border border-success">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-file text-success"></i>
                                <div class="flex-grow-1">
                                    <div class="fw-bold small" id="file-info-name"></div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        <span id="file-info-type"></span> • <span id="file-info-size"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Deskripsi (Opsional)</label>
                        <textarea name="description" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  rows="3"
                                  placeholder="Tambahkan deskripsi file...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Is Public --}}
                    <div class="form-check form-switch">
                        <input class="form-check-input" 
                               type="checkbox" 
                               id="upload_is_public" 
                               name="is_public" 
                               value="1"
                               {{ old('is_public', '1') ? 'checked' : '' }}>
                        <label class="form-check-label" for="upload_is_public">
                            <i class="fas fa-globe me-1 text-success"></i>Publik (dapat diakses tanpa login)
                        </label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-success btn-sm" id="uploadBtn">
                        <span id="uploadBtnText">
                            <i class="fas fa-upload me-1"></i>Upload File
                        </span>
                        <span id="uploadBtnLoading" class="d-none">
                            <span class="spinner-border spinner-border-sm me-1"></span>Uploading...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateFileInfo(input) {
    const fileInfo = document.getElementById('file-info');
    const fileName = document.getElementById('file-info-name');
    const fileType = document.getElementById('file-info-type');
    const fileSize = document.getElementById('file-info-size');

    if (input.files && input.files[0]) {
        const file = input.files[0];
        const size = (file.size / 1024 / 1024).toFixed(2);

        // Validate size
        if (file.size > 10 * 1024 * 1024) {
            alert('⚠️ Ukuran file terlalu besar! Maksimal 10MB\n\nUkuran file Anda: ' + size + ' MB');
            input.value = '';
            fileInfo.classList.add('d-none');
            return;
        }

        fileName.textContent = file.name;
        fileType.textContent = file.type || 'Unknown';
        fileSize.textContent = size + ' MB';
        fileInfo.classList.remove('d-none');
    } else {
        fileInfo.classList.add('d-none');
    }
}

// Form submit handler with loading state
document.getElementById('uploadFileForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('uploadBtn');
    const btnText = document.getElementById('uploadBtnText');
    const btnLoading = document.getElementById('uploadBtnLoading');

    btn.disabled = true;
    btnText.classList.add('d-none');
    btnLoading.classList.remove('d-none');
});
</script>
@endpush