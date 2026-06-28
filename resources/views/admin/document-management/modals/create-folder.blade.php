{{-- CREATE FOLDER MODAL --}}
<div class="modal fade" id="createFolderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.document-management.folder.store') }}" method="POST">
                @csrf
                <input type="hidden" name="category_id" value="{{ $category_id }}">
                <input type="hidden" name="parent_id" value="{{ $parent_id }}">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-folder-plus me-2 text-primary"></i>Buat Folder Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    {{-- Folder Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Folder <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               placeholder="Contoh: Kurikulum 2024"
                               value="{{ old('name') }}"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Deskripsi (Opsional)</label>
                        <textarea name="description" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  rows="3"
                                  placeholder="Tambahkan deskripsi folder...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Is Public --}}
                    <div class="form-check form-switch">
                        <input class="form-check-input" 
                               type="checkbox" 
                               id="create_is_public" 
                               name="is_public" 
                               value="1"
                               {{ old('is_public', '1') ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_is_public">
                            <i class="fas fa-globe me-1 text-success"></i>Publik (dapat diakses tanpa login)
                        </label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-folder-plus me-1"></i>Buat Folder
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>