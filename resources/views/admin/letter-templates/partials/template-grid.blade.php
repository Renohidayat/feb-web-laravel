<div id="templateLibrary" class="card shadow-lg border-0 mb-4 d-none animate-fade">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-th-large text-primary me-2"></i>Pilih Jenis Surat</h6>
        <button type="button" class="btn btn-sm btn-light text-danger" onclick="toggleLibrary()">Tutup</button>
    </div>
    <div class="card-body bg-light p-4">
        <div class="row g-3">
            {{-- Loop Manual agar ikon/warna bisa dicustom per item --}}
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 hover-template" onclick="loadTemplateData(1)">
                    <div class="card-body text-center p-3">
                        <div class="icon-box rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-user-friends fs-5"></i>
                        </div>
                        <h6 class="fw-bold text-dark small">Tunjangan Ortu</h6>
                        <p class="text-muted mb-0 small-text">Ket. Masih Kuliah</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 hover-template" onclick="loadTemplateData(2)">
                    <div class="card-body text-center p-3">
                        <div class="icon-box rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-microscope fs-5"></i>
                        </div>
                        <h6 class="fw-bold text-dark small">Izin Penelitian</h6>
                        <p class="text-muted mb-0 small-text">Skripsi / Tesis</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 hover-template" onclick="loadTemplateData(3)">
                    <div class="card-body text-center p-3">
                        <div class="icon-box rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-briefcase fs-5"></i>
                        </div>
                        <h6 class="fw-bold text-dark small">Izin Magang</h6>
                        <p class="text-muted mb-0 small-text">Kerja Praktik / PKL</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 hover-template" onclick="toggleLibrary(); document.getElementById('inputTitle').focus();">
                    <div class="card-body text-center p-3">
                        <div class="icon-box rounded-circle bg-secondary bg-opacity-10 text-secondary d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-pen fs-5"></i>
                        </div>
                        <h6 class="fw-bold text-dark small">Custom</h6>
                        <p class="text-muted mb-0 small-text">Buat dari nol</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>