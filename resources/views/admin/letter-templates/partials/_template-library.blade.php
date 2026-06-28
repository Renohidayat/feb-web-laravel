{{-- FILE: resources/views/admin/letter-templates/partials/_template-library.blade.php --}}

{{-- TEMPLATE LIBRARY SECTION - Banner --}}
<div class="card shadow-sm border-0 mb-4 bg-gradient-info text-white">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h5 class="mb-1 fw-bold">
                    <i class="fas fa-star me-2"></i>Mulai dengan Template Siap Pakai
                </h5>
                <p class="mb-0 small opacity-75">Hemat waktu dengan menggunakan template yang sudah jadi</p>
            </div>
            <button type="button" class="btn btn-light btn-lg px-4" onclick="document.getElementById('templateLibrary').classList.remove('d-none'); document.getElementById('templateLibrary').scrollIntoView({behavior: 'smooth'});">
                <i class="fas fa-book-open me-2"></i>Lihat 5 Template
            </button>
        </div>
    </div>
</div>

{{-- TEMPLATE CARDS GRID --}}
<div id="templateLibrary" class="card shadow-lg border-0 mb-4 d-none">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-dark">
            <i class="fas fa-th-large me-2 text-primary"></i>Pilih Template yang Sesuai
        </h6>
        <button type="button" class="btn btn-sm btn-light" onclick="document.getElementById('templateLibrary').classList.add('d-none')">
            <i class="fas fa-times me-1"></i> Tutup
        </button>
    </div>
    <div class="card-body bg-light p-4">
        <div class="row g-3">
            {{-- Template 1: Surat Pernyataan Masih Kuliah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-2 hover-template cursor-pointer" onclick="loadTemplate1()">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="fas fa-user-graduate text-primary" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">Surat Pernyataan Masih Kuliah</h6>
                        <p class="small text-muted mb-3">Untuk menyatakan bahwa mahasiswa masih aktif kuliah</p>
                        <button type="button" class="btn btn-sm btn-primary w-100 fw-bold">
                            <i class="fas fa-check me-1"></i>Pilih Template Ini
                        </button>
                    </div>
                </div>
            </div>

            {{-- Template 2: Surat Izin Penelitian --}}
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-2 hover-template cursor-pointer" onclick="loadTemplate2()">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="fas fa-microscope text-success" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">Surat Izin Penelitian</h6>
                        <p class="small text-muted mb-3">Untuk penelitian skripsi/tesis mahasiswa</p>
                        <button type="button" class="btn btn-sm btn-success w-100 fw-bold">
                            <i class="fas fa-check me-1"></i>Pilih Template Ini
                        </button>
                    </div>
                </div>
            </div>

            {{-- Template 3: Surat Keterangan Aktif Kuliah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-2 hover-template cursor-pointer" onclick="loadTemplate3()">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="fas fa-file-signature text-warning" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">Surat Keterangan Aktif Kuliah</h6>
                        <p class="small text-muted mb-3">Menerangkan bahwa mahasiswa aktif kuliah</p>
                        <button type="button" class="btn btn-sm btn-warning w-100 fw-bold">
                            <i class="fas fa-check me-1"></i>Pilih Template Ini
                        </button>
                    </div>
                </div>
            </div>

            {{-- Template 4: Surat Izin Observasi --}}
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-2 hover-template cursor-pointer" onclick="loadTemplate4()">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="fas fa-binoculars text-danger" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">Surat Izin Observasi</h6>
                        <p class="small text-muted mb-3">Untuk observasi penelitian kelompok</p>
                        <button type="button" class="btn btn-sm btn-danger w-100 fw-bold">
                            <i class="fas fa-check me-1"></i>Pilih Template Ini
                        </button>
                    </div>
                </div>
            </div>

            {{-- Template Custom: Buat Sendiri --}}
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-2 hover-template cursor-pointer" onclick="document.getElementById('templateLibrary').classList.add('d-none'); document.querySelector('[name=title]').focus();">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <div class="rounded-circle bg-secondary bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="fas fa-plus-circle text-secondary" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">Custom (Buat Sendiri)</h6>
                        <p class="small text-muted mb-3">Buat template dari nol sesuai kebutuhan</p>
                        <button type="button" class="btn btn-sm btn-secondary w-100 fw-bold">
                            <i class="fas fa-pencil me-1"></i>Mulai dari Nol
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript Functions untuk Load Template --}}
<script>
function loadTemplate1() {
    document.querySelector('[name=title]').value = 'Surat Pernyataan Masih Kuliah';
    document.querySelector('[name=description]').value = 'Template surat pernyataan bahwa mahasiswa masih aktif kuliah';
    document.getElementById('contentTemplate').value = 
`Yang bertanda tangan di bawah ini:

Nama : @{{ nama_mahasiswa }}
NIM  : @{{ nim }}
Prodi: @{{ prodi }}

Dengan ini menyatakan bahwa saya masih aktif sebagai mahasiswa di Fakultas Ekonomi dan Bisnis Universitas Sebelas April.

Demikian surat pernyataan ini dibuat untuk digunakan sebagaimana mestinya.`;

    document.getElementById('templateLibrary').classList.add('d-none');
}

function loadTemplate2() {
    document.querySelector('[name=title]').value = 'Surat Izin Penelitian';
    document.querySelector('[name=description]').value = 'Template surat izin penelitian skripsi/tesis';
    document.getElementById('contentTemplate').value =
`Dengan hormat,

Sehubungan dengan akan dilaksanakannya penelitian oleh mahasiswa:

Nama : @{{ nama_mahasiswa }}
NIM  : @{{ nim }}
Prodi: @{{ prodi }}

Maka dengan ini kami mohon izin kepada Bapak/Ibu untuk memberikan izin penelitian di instansi yang dipimpin.

Atas perhatian Bapak/Ibu, kami ucapkan terima kasih.`;

    document.getElementById('templateLibrary').classList.add('d-none');
}

function loadTemplate3() {
    document.querySelector('[name=title]').value = 'Surat Keterangan Aktif Kuliah';
    document.querySelector('[name=description]').value = 'Template surat keterangan mahasiswa aktif';
    document.getElementById('contentTemplate').value =
`Yang bertanda tangan di bawah ini menerangkan bahwa:

Nama : @{{ nama_mahasiswa }}
NIM  : @{{ nim }}
Prodi: @{{ prodi }}

Adalah benar mahasiswa aktif Fakultas Ekonomi dan Bisnis Universitas Sebelas April.

Surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.`;

    document.getElementById('templateLibrary').classList.add('d-none');
}

function loadTemplate4() {
    document.querySelector('[name=title]').value = 'Surat Izin Observasi';
    document.querySelector('[name=description]').value = 'Template surat izin observasi lapangan';
    document.getElementById('contentTemplate').value =
`Dengan hormat,

Dalam rangka kegiatan observasi, mahasiswa:

Nama : @{{ nama_mahasiswa }}
NIM  : @{{ nim }}
Prodi: @{{ prodi }}

Akan melaksanakan observasi pada instansi Bapak/Ibu. Sehubungan dengan hal tersebut, kami mohon izin.

Atas kerja sama Bapak/Ibu, kami ucapkan terima kasih.`;

    document.getElementById('templateLibrary').classList.add('d-none');
}
</script>

{{-- CSS Styles untuk Template Library --}}
<style>
/* Template Library Styles */
.bg-gradient-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
}

.cursor-pointer {
    cursor: pointer;
}

.hover-template {
    transition: all 0.3s ease;
    border: 2px solid #e9ecef !important;
}

.hover-template:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.15) !important;
    border-color: #0d6efd !important;
}

/* Responsive */
@media (max-width: 768px) {
    .btn-lg {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
    }
}
</style>