{{-- Status Switch --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body d-flex justify-content-between align-items-center">
        <span class="fw-bold">Status Aktif</span>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked style="width: 2.5em; height: 1.4em;">
        </div>
    </div>
</div>

{{-- Signature Settings --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="m-0 fw-bold text-dark">Pejabat Penandatangan</h6>
    </div>
    <div class="card-body">
         <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="checkTTD" name="requires_approval_signature" value="1" checked onchange="toggleTTD()">
            <label class="form-check-label small fw-bold" for="checkTTD">Perlu Tanda Tangan?</label>
        </div>
        <div id="ttdArea">
            <div class="mb-2">
                <label class="small text-muted fw-bold">Jabatan</label>
                <input type="text" name="approval_title" class="form-control form-control-sm fw-bold" placeholder="Dekan">
            </div>
            <div class="mb-2">
                <label class="small text-muted fw-bold">Nama Pejabat</label>
                <input type="text" name="approval_name" class="form-control form-control-sm" placeholder="Nama Lengkap">
            </div>
            <div>
                <label class="small text-muted fw-bold">NIP/NIDN</label>
                <input type="text" name="approval_nip" class="form-control form-control-sm">
            </div>
        </div>
    </div>
</div>