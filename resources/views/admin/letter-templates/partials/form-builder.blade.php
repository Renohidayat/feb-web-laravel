<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-list-alt me-2 text-primary"></i>Formulir Isian Mahasiswa</h6>
        <span class="badge bg-primary rounded-pill" id="fieldCount">0 Kolom</span>
    </div>
    <div class="card-body bg-light">
        <div id="formFields" class="d-flex flex-column gap-3 mb-4"></div>

        <div class="dropdown">
            <button class="btn btn-outline-primary w-100 py-2 border-dashed fw-bold bg-white dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-plus-circle me-1"></i> Tambah Pertanyaan
            </button>
            <ul class="dropdown-menu w-100 shadow-sm">
                <li><a class="dropdown-item" href="javascript:void(0)" onclick="addField('text')"><i class="fas fa-font w-20 me-2"></i>Teks Singkat</a></li>
                <li><a class="dropdown-item" href="javascript:void(0)" onclick="addField('textarea')"><i class="fas fa-align-left w-20 me-2"></i>Paragraf</a></li>
                <li><a class="dropdown-item" href="javascript:void(0)" onclick="addField('date')"><i class="fas fa-calendar w-20 me-2"></i>Tanggal</a></li>
                <li><a class="dropdown-item" href="javascript:void(0)" onclick="addField('number')"><i class="fas fa-hashtag w-20 me-2"></i>Angka</a></li>
                <li><a class="dropdown-item" href="javascript:void(0)" onclick="addField('select')"><i class="fas fa-list w-20 me-2"></i>Pilihan (Dropdown)</a></li>
            </ul>
        </div>
    </div>
</div>