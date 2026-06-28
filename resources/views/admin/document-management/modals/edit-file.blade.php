{{-- EDIT FILE MODAL --}}
<div class="modal fade" id="editFileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editFileForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2 text-warning"></i>Edit File
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    {{-- File Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama File <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="name" 
                               id="edit_file_name"
                               class="form-control" 
                               required>
                        <small class="text-muted">Nama file tanpa ekstensi</small>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Deskripsi (Opsional)</label>
                        <textarea name="description" 
                                  id="edit_file_description"
                                  class="form-control" 
                                  rows="3"></textarea>
                    </div>

                    {{-- Is Public --}}
                    <div class="form-check form-switch">
                        <input class="form-check-input" 
                               type="checkbox" 
                               id="edit_file_is_public" 
                               name="is_public" 
                               value="1">
                        <label class="form-check-label" for="edit_file_is_public">
                            <i class="fas fa-globe me-1 text-success"></i>Publik (dapat diakses tanpa login)
                        </label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-warning btn-sm text-white">
                        <i class="fas fa-save me-1"></i>Update File
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>