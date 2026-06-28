@extends('admin.layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
<div class="container-fluid px-4">
    
    {{-- HEADER --}}
    <div class="d-flex align-items-center justify-content-between mb-4 mt-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Tambah Pegawai Baru</h1>
            <p class="text-muted small mb-0">Lengkapi formulir di bawah untuk menambahkan data pegawai baru.</p>
        </div>
        <a href="{{ route('admin.lecturers.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        {{-- KOLOM KIRI: FORM TAMBAH --}}
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-plus me-2"></i>Formulir Data Pegawai</h6>
                </div>
                <div class="card-body">

                    <form action="{{ route('admin.lecturers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- 1. BIODATA UTAMA --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-id-card me-2"></i>Biodata Utama
                            </h6>
                            
                            <div class="row g-3">
                                {{-- Tipe Pegawai --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Tipe Pegawai <span class="text-danger">*</span></label>
                                    <select name="employee_type" 
                                            id="employeeType"
                                            class="form-select @error('employee_type') is-invalid @enderror" 
                                            required
                                            onchange="toggleFieldsByType()">
                                        <option value="">-- Pilih Tipe Pegawai --</option>
                                        @foreach($employeeTypes as $key => $label)
                                            <option value="{{ $key }}" {{ old('employee_type') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('employee_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Kategori Staff (Hidden by default) --}}
                                <div class="col-md-6 d-none" id="staffCategoryField">
                                    <label class="form-label fw-bold small">Kategori Staff <span class="text-danger" id="staffCategoryRequired">*</span></label>
                                    <select name="staff_category" 
                                            id="staffCategorySelect"
                                            class="form-select @error('staff_category') is-invalid @enderror">
                                        <option value="">-- Pilih Kategori Staff --</option>
                                        @foreach($staffCategories as $key => $label)
                                            <option value="{{ $key }}" {{ old('staff_category') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('staff_category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Asal Pejabat (Hidden by default) --}}
                                <div class="col-md-6 d-none" id="pejabatOriginField">
                                    <label class="form-label fw-bold small">Asal Pejabat <span class="text-danger" id="pejabatOriginRequired">*</span></label>
                                    <select name="pejabat_origin" 
                                            id="pejabatOriginSelect"
                                            class="form-select @error('pejabat_origin') is-invalid @enderror"
                                            onchange="toggleNidnByOrigin()">
                                        <option value="">-- Pilih Asal Pejabat --</option>
                                        @foreach($pejabatOrigins as $key => $label)
                                            <option value="{{ $key }}" {{ old('pejabat_origin') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('pejabat_origin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- NUPTK / NIP --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">
                                        <span id="idLabel">NUPTK / NIP</span>
                                        <span class="text-danger d-none" id="idRequired">*</span>
                                    </label>
                                    <input type="text" 
                                           name="nuptk" 
                                           id="nuptk_input"
                                           class="form-control @error('nuptk') is-invalid @enderror" 
                                           value="{{ old('nuptk') }}" 
                                           placeholder="Nomor identitas pegawai"
                                           maxlength="20">
                                    <small class="text-muted" id="idHelp">Pilih tipe pegawai terlebih dahulu</small>
                                    @error('nuptk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Nama Lengkap --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name') }}" 
                                           placeholder="Contoh: Dr. John Doe, M.Kom"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Gelar Akademik --}}
                                <div class="col-md-6 d-none" id="academicDegreeField">
                                    <label class="form-label fw-bold small">Gelar Akademik</label>
                                    <select name="academic_degree" class="form-select @error('academic_degree') is-invalid @enderror">
                                        <option value="">-- Pilih Gelar --</option>
                                        @foreach($degrees as $key => $label)
                                            <option value="{{ $key }}" {{ old('academic_degree') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('academic_degree')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Jabatan Fungsional --}}
                                <div class="col-md-6 d-none" id="positionField">
                                    <label class="form-label fw-bold small">Jabatan Fungsional</label>
                                    <input type="text" 
                                           name="position" 
                                           class="form-control @error('position') is-invalid @enderror" 
                                           value="{{ old('position') }}"
                                           placeholder="Contoh: Lektor, Asisten Ahli, Guru Besar">
                                    @error('position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Status Pegawai --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Status Kepegawaian <span class="text-danger">*</span></label>
                                    <select name="employment_status" class="form-select @error('employment_status') is-invalid @enderror" required>
                                        <option value="">-- Pilih Status --</option>
                                        @foreach($employmentStatuses as $key => $label)
                                            <option value="{{ $key }}" {{ old('employment_status') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('employment_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Program Studi --}}
                                <div class="col-md-6 d-none" id="studyProgramField">
                                    <label class="form-label fw-bold small">Program Studi / Fakultas</label>
                                    <select name="study_program" class="form-select @error('study_program') is-invalid @enderror">
                                        <option value="">-- Pilih Prodi --</option>
                                        @foreach($studyPrograms as $prodi)
                                            <option value="{{ $prodi->name }}" {{ old('study_program') == $prodi->name ? 'selected' : '' }}>{{ $prodi->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('study_program')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Jabatan Struktural --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Jabatan Struktural (jika ada)</label>
                                    <input type="text" 
                                           name="structural_position" 
                                           class="form-control @error('structural_position') is-invalid @enderror" 
                                           value="{{ old('structural_position') }}"
                                           placeholder="Contoh: Ketua Program Studi, Wakil Dekan Bidang Akademik">
                                    @error('structural_position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Foto Profil --}}
                                <div class="col-12 mt-3">
                                    <label class="form-label fw-bold small">Foto Resmi Pegawai</label>
                                    <input type="file" 
                                           name="photo" 
                                           class="form-control @error('photo') is-invalid @enderror"
                                           id="photoInput"
                                           accept="image/*"
                                           onchange="previewPhoto(this)">
                                    <div class="form-text text-muted small">Format: JPG, PNG. Maksimal 2MB. Minimal 200x200px.</div>
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    {{-- Preview Container --}}
                                    <div id="previewContainer" class="d-none mt-3 p-3 bg-light rounded border text-center" style="max-width: 300px;">
                                        <p class="small text-success fw-bold mb-2">Preview Foto:</p>
                                        <img id="photoPreview" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-2 d-block mx-auto" onclick="resetPhoto()">
                                            <i class="fas fa-times me-1"></i> Hapus Foto
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. RIWAYAT PENDIDIKAN --}}
                        <div class="mb-4 d-none" id="educationSection">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-graduation-cap me-2"></i>Riwayat Pendidikan
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Pendidikan S1</label>
                                    <input type="text" 
                                           name="education_s1" 
                                           class="form-control @error('education_s1') is-invalid @enderror" 
                                           value="{{ old('education_s1') }}"
                                           placeholder="Contoh: Universitas Indonesia, Akuntansi, 2010">
                                    @error('education_s1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Pendidikan S2</label>
                                    <input type="text" 
                                           name="education_s2" 
                                           class="form-control @error('education_s2') is-invalid @enderror" 
                                           value="{{ old('education_s2') }}"
                                           placeholder="Contoh: Institut Teknologi Bandung, Manajemen Keuangan, 2015">
                                    @error('education_s2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Pendidikan S3 (jika ada)</label>
                                    <input type="text" 
                                           name="education_s3" 
                                           class="form-control @error('education_s3') is-invalid @enderror" 
                                           value="{{ old('education_s3') }}"
                                           placeholder="Contoh: Universitas Gadjah Mada, Ilmu Manajemen, 2020">
                                    @error('education_s3')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Detail Riwayat Pendidikan (Opsional)</label>
                                    <textarea name="education_history" 
                                              rows="3" 
                                              class="form-control @error('education_history') is-invalid @enderror" 
                                              placeholder="Detail tambahan tentang riwayat pendidikan">{{ old('education_history') }}</textarea>
                                    @error('education_history')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 3. BIDANG KEAHLIAN --}}
                        <div class="mb-4 d-none" id="expertiseSection">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-lightbulb me-2"></i>Bidang Keahlian & Minat Riset
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Bidang Keahlian / Kompetensi Utama</label>
                                    <textarea name="expertise" 
                                              rows="3" 
                                              class="form-control @error('expertise') is-invalid @enderror" 
                                              placeholder="Contoh: Manajemen Pemasaran, Akuntansi Publik, Perpajakan">{{ old('expertise') }}</textarea>
                                    @error('expertise')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Minat Riset</label>
                                    <textarea name="research_interests" 
                                              rows="3" 
                                              class="form-control @error('research_interests') is-invalid @enderror" 
                                              placeholder="Contoh: Digital Marketing, Financial Technology, Sustainability Accounting">{{ old('research_interests') }}</textarea>
                                    @error('research_interests')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 4. PENGALAMAN AKADEMIK --}}
                        <div class="mb-4 d-none" id="academicExpSection">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Pengalaman Akademik
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Mata Kuliah yang Diampu</label>
                                    <textarea name="courses_taught" 
                                              rows="3" 
                                              class="form-control @error('courses_taught') is-invalid @enderror" 
                                              placeholder="Pisahkan dengan koma jika lebih dari satu. Contoh: Akuntansi Dasar, Perpajakan 1, Audit">{{ old('courses_taught') }}</textarea>
                                    @error('courses_taught')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Pengalaman Mengajar</label>
                                    <textarea name="teaching_experience" 
                                              rows="3" 
                                              class="form-control @error('teaching_experience') is-invalid @enderror" 
                                              placeholder="Contoh: Dosen di Universitas X (2010-2015), Dosen di Universitas Y (2015-sekarang)">{{ old('teaching_experience') }}</textarea>
                                    @error('teaching_experience')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 5. PUBLIKASI & PENELITIAN --}}
                        <div class="mb-4 d-none" id="publicationSection">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-book me-2"></i>Publikasi & Penelitian
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Publikasi Jurnal (Nasional/Internasional)</label>
                                    <textarea name="publications" 
                                              rows="4" 
                                              class="form-control @error('publications') is-invalid @enderror" 
                                              placeholder="Masukkan judul artikel, nama jurnal, volume, tahun. Pisahkan dengan enter untuk setiap publikasi.">{{ old('publications') }}</textarea>
                                    @error('publications')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Prosiding Seminar / Konferensi</label>
                                    <textarea name="conference_papers" 
                                              rows="4" 
                                              class="form-control @error('conference_papers') is-invalid @enderror" 
                                              placeholder="Masukkan judul paper, nama konferensi, tahun.">{{ old('conference_papers') }}</textarea>
                                    @error('conference_papers')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Buku / HKI (Hak Kekayaan Intelektual)</label>
                                    <textarea name="books_hki" 
                                              rows="3" 
                                              class="form-control @error('books_hki') is-invalid @enderror" 
                                              placeholder="Masukkan judul buku, penerbit, tahun atau nomor HKI">{{ old('books_hki') }}</textarea>
                                    @error('books_hki')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 6. PENGABDIAN MASYARAKAT --}}
                        <div class="mb-4 d-none" id="communityServiceSection">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-hands-helping me-2"></i>Pengabdian Masyarakat
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Kegiatan Pengabdian Masyarakat</label>
                                    <textarea name="community_service" 
                                              rows="4" 
                                              class="form-control @error('community_service') is-invalid @enderror" 
                                              placeholder="Masukkan judul kegiatan, lokasi, dan tahun pelaksanaan. Pisahkan dengan enter untuk setiap kegiatan.">{{ old('community_service') }}</textarea>
                                    @error('community_service')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 7. SERTIFIKASI & PENGHARGAAN --}}
                        <div class="mb-4 d-none" id="certificationSection">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-award me-2"></i>Sertifikasi & Penghargaan
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Sertifikasi Profesional / Pendidik</label>
                                    <textarea name="certifications" 
                                              rows="3" 
                                              class="form-control @error('certifications') is-invalid @enderror" 
                                              placeholder="Contoh: Sertifikat Pendidik Profesional, Sertifikasi CPA, dll">{{ old('certifications') }}</textarea>
                                    @error('certifications')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Penghargaan Akademik</label>
                                    <textarea name="awards" 
                                              rows="3" 
                                              class="form-control @error('awards') is-invalid @enderror" 
                                              placeholder="Masukkan nama penghargaan dan tahun">{{ old('awards') }}</textarea>
                                    @error('awards')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 8. KONTAK & IDENTITAS DIGITAL --}}
                        <div class="mb-4 d-none" id="digitalIdentitySection">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-globe me-2"></i>Kontak & Identitas Digital
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Email Institusi</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                        <input type="email" 
                                               name="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               value="{{ old('email') }}" 
                                               placeholder="email@kampus.ac.id">
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">No. Telepon / WhatsApp</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                                        <input type="text" 
                                               name="phone" 
                                               class="form-control @error('phone') is-invalid @enderror" 
                                               value="{{ old('phone') }}" 
                                               placeholder="08xxxxxxxxxx">
                                    </div>
                                    @error('phone')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Google Scholar URL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fab fa-google"></i></span>
                                        <input type="url" 
                                               name="google_scholar_url" 
                                               class="form-control @error('google_scholar_url') is-invalid @enderror" 
                                               value="{{ old('google_scholar_url') }}" 
                                               placeholder="https://scholar.google.com/citations?user=...">
                                    </div>
                                    @error('google_scholar_url')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">SINTA ID</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-id-badge"></i></span>
                                        <input type="text" 
                                               name="sinta_id" 
                                               class="form-control @error('sinta_id') is-invalid @enderror" 
                                               value="{{ old('sinta_id') }}" 
                                               placeholder="Contoh: 6012345">
                                    </div>
                                    @error('sinta_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Scopus ID</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-graduation-cap"></i></span>
                                        <input type="text" 
                                               name="scopus_id" 
                                               class="form-control @error('scopus_id') is-invalid @enderror" 
                                               value="{{ old('scopus_id') }}" 
                                               placeholder="Contoh: 57012345678">
                                    </div>
                                    @error('scopus_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">ORCID</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fab fa-orcid"></i></span>
                                        <input type="text" 
                                               name="orcid" 
                                               class="form-control @error('orcid') is-invalid @enderror" 
                                               value="{{ old('orcid') }}" 
                                               placeholder="0000-0001-2345-6789"
                                               pattern="[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]">
                                    </div>
                                    <small class="text-muted">Format: 0000-0001-2345-6789</small>
                                    @error('orcid')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 9. KONTAK (UNTUK SEMUA TIPE) --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-address-book me-2"></i>Kontak
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                        <input type="email" 
                                               name="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               value="{{ old('email') }}" 
                                               placeholder="email@kampus.ac.id">
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">No. Telepon / WhatsApp</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                                        <input type="text" 
                                               name="phone" 
                                               class="form-control @error('phone') is-invalid @enderror" 
                                               value="{{ old('phone') }}" 
                                               placeholder="08xxxxxxxxxx">
                                    </div>
                                    @error('phone')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 10. STATUS --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase text-xs font-weight-bolder opacity-7 mb-3 border-bottom pb-2">
                                <i class="fas fa-cog me-2"></i>Pengaturan Status
                            </h6>
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="isVisible" 
                                                       name="is_visible" 
                                                       value="1" 
                                                       {{ old('is_visible', true) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold" for="isVisible">Tampilkan di Website</label>
                                                <small class="d-block text-muted">Jika dimatikan, profil tidak akan muncul di halaman publik.</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="isActive" 
                                                       name="is_active" 
                                                       value="1" 
                                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold" for="isActive">Status Aktif</label>
                                                <small class="d-block text-muted">Menandakan pegawai masih aktif di institusi.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- BUTTONS --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.lecturers.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Data Pegawai
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: PETUNJUK PENGISIAN --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-left-primary" style="position: sticky; top: 100px; z-index: 10;">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Petunjuk Pengisian</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info border-0 bg-info-subtle text-info-emphasis mb-3" role="alert">
                        <small><strong>Tips:</strong> Field yang bertanda <span class="text-danger">*</span> wajib diisi. Pilih tipe pegawai untuk melihat field yang sesuai.</small>
                    </div>

                    <div class="space-y-3">
                        {{-- Guide 1: Dosen --}}
                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-primary fw-bold mb-2 small">
                                <i class="fas fa-chalkboard-teacher text-primary me-2"></i> Dosen
                            </h6>
                            <ul class="mb-0 ps-3 small text-muted">
                                <li><strong>NIDN:</strong> 10 digit, wajib</li>
                                <li><strong>Field:</strong> Semua field akademik aktif</li>
                                <li>Publikasi, penelitian, pengabdian masyarakat</li>
                            </ul>
                        </div>

                        {{-- Guide 2: Pejabat --}}
                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-warning fw-bold mb-2 small">
                                <i class="fas fa-user-tie text-warning me-2"></i> Pejabat Struktural
                            </h6>
                            <ul class="mb-0 ps-3 small text-muted">
                                <li><strong>Dari Dosen:</strong> NIDN 10 digit wajib</li>
                                <li><strong>Dari Staff:</strong> NIP opsional</li>
                                <li><strong>Field:</strong> Pendidikan + Sertifikasi</li>
                            </ul>
                        </div>

                        {{-- Guide 3: Staff --}}
                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-info fw-bold mb-2 small">
                                <i class="fas fa-users text-info me-2"></i> Staff
                            </h6>
                            <ul class="mb-0 ps-3 small text-muted">
                                <li><strong>NIP:</strong> Opsional</li>
                                <li><strong>Kategori:</strong> Wajib pilih (Administrasi, Akademik, dll)</li>
                                <li><strong>Field:</strong> Hanya biodata & kontak</li>
                            </ul>
                        </div>

                        {{-- Guide 4 --}}
                        <div class="bg-light p-3 rounded border">
                            <h6 class="text-success fw-bold mb-2 small">
                                <i class="fas fa-lightbulb text-success me-2"></i> Field Dinamis
                            </h6>
                            <p class="text-muted small mb-0">
                                Section akan otomatis muncul/hilang sesuai tipe pegawai yang dipilih. Pastikan memilih tipe pegawai terlebih dahulu!
                            </p>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-question-circle me-1"></i>
                            Butuh bantuan? Hubungi admin sistem
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT --}}
<script>
    function toggleFieldsByType() {
        const employeeType = document.getElementById('employeeType').value;
        const nuptk_input = document.getElementById('nuptk_input');
        const idLabel = document.getElementById('idLabel');
        const idHelp = document.getElementById('idHelp');
        const idRequired = document.getElementById('idRequired');
        
        // Reset semua field
        hideAllOptionalFields();
        
        if (employeeType === 'dosen') {
            // DOSEN: NUPTK wajib 16 digit, semua field akademik tampil
            nuptk_input.setAttribute('required', 'required');
            nuptk_input.setAttribute('maxlength', '16');
            nuptk_input.setAttribute('pattern', '[0-9]{16}');
            nuptk_input.placeholder = '16 digit angka NUPTK';
            idLabel.textContent = 'NUPTK';
            idHelp.textContent = 'Nomor Unik Pendidik dan Tenaga Kependidikan (16 digit, wajib)';
            idRequired.classList.remove('d-none');
            
            // Tampilkan semua field akademik
            showSection('academicDegreeField');
            showSection('positionField');
            showSection('studyProgramField');
            showSection('educationSection');
            showSection('expertiseSection');
            showSection('academicExpSection');
            showSection('publicationSection');
            showSection('communityServiceSection');
            showSection('certificationSection');
            showSection('digitalIdentitySection');
            
        } else if (employeeType === 'pejabat') {
            // PEJABAT: Tampilkan pilihan asal
            showSection('pejabatOriginField');
            document.getElementById('pejabatOriginSelect').setAttribute('required', 'required');
            
            // Set default NUPTK/NIP (akan diupdate oleh toggleNidnByOrigin)
            idLabel.textContent = 'NUPTK / NIP';
            idHelp.textContent = 'Pilih asal pejabat terlebih dahulu';
            nuptk_input.placeholder = 'Akan disesuaikan dengan asal pejabat';
            nuptk_input.removeAttribute('required');
            idRequired.classList.add('d-none');
            
            // Field untuk pejabat
            showSection('academicDegreeField');
            showSection('educationSection');
            showSection('certificationSection');
            
            // Trigger toggle berdasarkan origin yang sudah dipilih
            toggleNidnByOrigin();
            
        } else if (employeeType === 'staff') {
            // STAFF: NIP opsional, kategori wajib
            nuptk_input.removeAttribute('required');
            nuptk_input.removeAttribute('pattern');
            nuptk_input.setAttribute('maxlength', '20');
            nuptk_input.placeholder = 'NIP (Opsional)';
            idLabel.textContent = 'NIP';
            idHelp.textContent = 'Nomor Induk Pegawai (Opsional)';
            idRequired.classList.add('d-none');
            
            // Tampilkan kategori staff
            showSection('staffCategoryField');
            document.getElementById('staffCategorySelect').setAttribute('required', 'required');
            
        } else {
            // DEFAULT: belum pilih
            nuptk_input.removeAttribute('required');
            nuptk_input.placeholder = 'Pilih tipe pegawai terlebih dahulu';
            idLabel.textContent = 'NUPTK / NIP';
            idHelp.textContent = 'Pilih tipe pegawai terlebih dahulu';
            idRequired.classList.add('d-none');
        }
    }
    
    function toggleNidnByOrigin() {
        const pejabatOrigin = document.getElementById('pejabatOriginSelect')?.value;
        const nuptk_input = document.getElementById('nuptk_input');
        const idLabel = document.getElementById('idLabel');
        const idHelp = document.getElementById('idHelp');
        const idRequired = document.getElementById('idRequired');
        
        if (pejabatOrigin === 'dosen') {
            // Pejabat dari Dosen: NUPTK wajib 16 digit
            nuptk_input.setAttribute('required', 'required');
            nuptk_input.setAttribute('maxlength', '16');
            nuptk_input.setAttribute('pattern', '[0-9]{16}');
            nuptk_input.placeholder = '16 digit angka NUPTK';
            idLabel.textContent = 'NUPTK';
            idHelp.textContent = 'NUPTK wajib karena berasal dari Dosen (16 digit)';
            idRequired.classList.remove('d-none');
            
        } else if (pejabatOrigin === 'staff') {
            // Pejabat dari Staff: NIP opsional
            nuptk_input.removeAttribute('required');
            nuptk_input.removeAttribute('pattern');
            nuptk_input.setAttribute('maxlength', '20');
            nuptk_input.placeholder = 'NIP (Opsional)';
            idLabel.textContent = 'NIP';
            idHelp.textContent = 'NIP opsional karena berasal dari Staff';
            idRequired.classList.add('d-none');
        }
    }
    
    function hideAllOptionalFields() {
        // Hide all dynamic sections
        hideSection('staffCategoryField');
        hideSection('pejabatOriginField');
        hideSection('academicDegreeField');
        hideSection('positionField');
        hideSection('studyProgramField');
        hideSection('educationSection');
        hideSection('expertiseSection');
        hideSection('academicExpSection');
        hideSection('publicationSection');
        hideSection('communityServiceSection');
        hideSection('certificationSection');
        hideSection('digitalIdentitySection');
        
        // Remove required attributes
        document.getElementById('staffCategorySelect')?.removeAttribute('required');
        document.getElementById('pejabatOriginSelect')?.removeAttribute('required');
    }
    
    function showSection(sectionId) {
        const section = document.getElementById(sectionId);
        if (section) {
            section.classList.remove('d-none');
            section.querySelectorAll('input, select, textarea').forEach(el => {
                el.disabled = false;
            });
        }
    }
    
    function hideSection(sectionId) {
        const section = document.getElementById(sectionId);
        if (section) {
            section.classList.add('d-none');
            section.querySelectorAll('input, select, textarea').forEach(el => {
                el.disabled = true;
            });
        }
    }
    
    function previewPhoto(input) {
        const preview = document.getElementById('photoPreview');
        const container = document.getElementById('previewContainer');
        
        if (input.files && input.files[0]) {
            if (input.files[0].size > 2048 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 2MB');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function resetPhoto() {
        const input = document.getElementById('photoInput');
        const container = document.getElementById('previewContainer');
        const preview = document.getElementById('photoPreview');

        input.value = '';
        preview.src = '';
        container.classList.add('d-none');
    }
    
    // Jalankan saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        toggleFieldsByType();
    });
</script>

@endsection