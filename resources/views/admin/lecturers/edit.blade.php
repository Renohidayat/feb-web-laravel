@extends('admin.layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
<div class="container-fluid px-4">
    
    {{-- HEADER --}}
    <div class="d-flex align-items-center justify-content-between mb-4 mt-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Edit Data Pegawai</h1>
            <p class="text-muted small mb-0">Update informasi pegawai: <strong>{{ $lecturer->name }}</strong></p>
        </div>
        <a href="{{ route('admin.lecturers.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        {{-- KOLOM KIRI: FORM EDIT --}}
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-edit me-2"></i>Formulir Edit Data Pegawai</h6>
                </div>
                <div class="card-body">

                    <form action="{{ route('admin.lecturers.update', $lecturer) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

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
                                            <option value="{{ $key }}" {{ old('employee_type', $lecturer->employee_type) == $key ? 'selected' : '' }}>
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
                                            <option value="{{ $key }}" {{ old('staff_category', $lecturer->staff_category) == $key ? 'selected' : '' }}>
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
                                            <option value="{{ $key }}" {{ old('pejabat_origin', $lecturer->pejabat_origin) == $key ? 'selected' : '' }}>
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
                                           value="{{ old('nuptk', $lecturer->nuptk) }}" 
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
                                           value="{{ old('name', $lecturer->name) }}" 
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
                                            <option value="{{ $key }}" {{ old('academic_degree', $lecturer->academic_degree) == $key ? 'selected' : '' }}>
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
                                           value="{{ old('position', $lecturer->position) }}"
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
                                            <option value="{{ $key }}" {{ old('employment_status', $lecturer->employment_status) == $key ? 'selected' : '' }}>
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
                                            <option value="{{ $prodi->name }}" {{ old('study_program', $lecturer->study_program) == $prodi->name ? 'selected' : '' }}>{{ $prodi->name }}</option>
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
                                           value="{{ old('structural_position', $lecturer->structural_position) }}"
                                           placeholder="Contoh: Ketua Program Studi, Wakil Dekan Bidang Akademik">
                                    @error('structural_position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Foto Profil --}}
                                <div class="col-12 mt-3">
                                    <label class="form-label fw-bold small">Foto Resmi Pegawai</label>
                                    
                                    @if($lecturer->photo)
                                        <div class="mb-2">
                                            <img src="{{ $lecturer->photo_url }}" alt="{{ $lecturer->name }}" class="img-thumbnail" style="max-height: 150px;">
                                            <small class="d-block text-muted">Foto saat ini</small>
                                        </div>
                                    @endif
                                    
                                    <input type="file" 
                                           name="photo" 
                                           class="form-control @error('photo') is-invalid @enderror"
                                           id="photoInput"
                                           accept="image/*"
                                           onchange="previewPhoto(this)">
                                    <div class="form-text text-muted small">Format: JPG, PNG. Maksimal 2MB. Minimal 200x200px. Kosongkan jika tidak ingin mengubah foto.</div>
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    {{-- Preview Container --}}
                                    <div id="previewContainer" class="d-none mt-3 p-3 bg-light rounded border text-center" style="max-width: 300px;">
                                        <p class="small text-success fw-bold mb-2">Preview Foto Baru:</p>
                                        <img id="photoPreview" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-2 d-block mx-auto" onclick="resetPhoto()">
                                            <i class="fas fa-times me-1"></i> Hapus Foto Baru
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
                                           value="{{ old('education_s1', $lecturer->education_s1) }}"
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
                                           value="{{ old('education_s2', $lecturer->education_s2) }}"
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
                                           value="{{ old('education_s3', $lecturer->education_s3) }}"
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
                                              placeholder="Detail tambahan tentang riwayat pendidikan">{{ old('education_history', $lecturer->education_history) }}</textarea>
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
                                              placeholder="Contoh: Manajemen Pemasaran, Akuntansi Publik, Perpajakan">{{ old('expertise', $lecturer->expertise) }}</textarea>
                                    @error('expertise')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Minat Riset</label>
                                    <textarea name="research_interests" 
                                              rows="3" 
                                              class="form-control @error('research_interests') is-invalid @enderror" 
                                              placeholder="Contoh: Digital Marketing, Financial Technology, Sustainability Accounting">{{ old('research_interests', $lecturer->research_interests) }}</textarea>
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
                                              placeholder="Pisahkan dengan koma jika lebih dari satu. Contoh: Akuntansi Dasar, Perpajakan 1, Audit">{{ old('courses_taught', $lecturer->courses_taught) }}</textarea>
                                    @error('courses_taught')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Pengalaman Mengajar</label>
                                    <textarea name="teaching_experience" 
                                              rows="3" 
                                              class="form-control @error('teaching_experience') is-invalid @enderror" 
                                              placeholder="Contoh: Dosen di Universitas X (2010-2015), Dosen di Universitas Y (2015-sekarang)">{{ old('teaching_experience', $lecturer->teaching_experience) }}</textarea>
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
                                              placeholder="Masukkan judul artikel, nama jurnal, volume, tahun. Pisahkan dengan enter untuk setiap publikasi.">{{ old('publications', $lecturer->publications) }}</textarea>
                                    @error('publications')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Prosiding Seminar / Konferensi</label>
                                    <textarea name="conference_papers" 
                                              rows="4" 
                                              class="form-control @error('conference_papers') is-invalid @enderror" 
                                              placeholder="Masukkan judul paper, nama konferensi, tahun.">{{ old('conference_papers', $lecturer->conference_papers) }}</textarea>
                                    @error('conference_papers')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Buku / HKI (Hak Kekayaan Intelektual)</label>
                                    <textarea name="books_hki" 
                                              rows="3" 
                                              class="form-control @error('books_hki') is-invalid @enderror" 
                                              placeholder="Masukkan judul buku, penerbit, tahun atau nomor HKI">{{ old('books_hki', $lecturer->books_hki) }}</textarea>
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
                                              placeholder="Masukkan judul kegiatan, lokasi, dan tahun pelaksanaan. Pisahkan dengan enter untuk setiap kegiatan.">{{ old('community_service', $lecturer->community_service) }}</textarea>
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
                                              placeholder="Contoh: Sertifikat Pendidik Profesional, Sertifikasi CPA, dll">{{ old('certifications', $lecturer->certifications) }}</textarea>
                                    @error('certifications')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small">Penghargaan Akademik</label>
                                    <textarea name="awards" 
                                              rows="3" 
                                              class="form-control @error('awards') is-invalid @enderror" 
                                              placeholder="Masukkan nama penghargaan dan tahun">{{ old('awards', $lecturer->awards) }}</textarea>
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
                                    <label class="form-label fw-bold small">Google Scholar URL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fab fa-google"></i></span>
                                        <input type="url" 
                                               name="google_scholar_url" 
                                               class="form-control @error('google_scholar_url') is-invalid @enderror" 
                                               value="{{ old('google_scholar_url', $lecturer->google_scholar_url) }}" 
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
                                               value="{{ old('sinta_id', $lecturer->sinta_id) }}" 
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
                                               value="{{ old('scopus_id', $lecturer->scopus_id) }}" 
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
                                               value="{{ old('orcid', $lecturer->orcid) }}" 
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
                                               value="{{ old('email', $lecturer->email) }}" 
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
                                               value="{{ old('phone', $lecturer->phone) }}" 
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
                                                       {{ old('is_visible', $lecturer->is_visible) ? 'checked' : '' }}>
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
                                                       {{ old('is_active', $lecturer->is_active) ? 'checked' : '' }}>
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
                                <i class="fas fa-save me-1"></i> Update Data Pegawai
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: INFO & PETUNJUK --}}
        <div class="col-lg-4">
            {{-- Card Info Pegawai --}}
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-info text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Informasi Pegawai</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted small">Tipe:</td>
                            <td><span class="badge {{ $lecturer->employee_type_badge_color }}">{{ $lecturer->employee_type_name }}</span></td>
                        </tr>
                        @if($lecturer->isStaff() && $lecturer->staff_category)
                        <tr>
                            <td class="text-muted small">Kategori:</td>
                            <td><span class="badge {{ $lecturer->staff_category_badge_color }}">{{ $lecturer->staff_category_name }}</span></td>
                        </tr>
                        @endif
                        @if($lecturer->isPejabat() && $lecturer->pejabat_origin)
                        <tr>
                            <td class="text-muted small">Asal:</td>
                            <td><span class="badge bg-secondary">{{ $lecturer->pejabat_origin_name }}</span></td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted small">{{ $lecturer->id_label }}:</td>
                            <td><strong>{{ $lecturer->nidn ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Kelengkapan:</td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $lecturer->profile_completeness }}%">
                                        {{ $lecturer->profile_completeness }}%
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Card Petunjuk --}}
            <div class="card shadow-sm border-left-primary" style="position: sticky; top: 100px; z-index: 10;">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-question-circle me-2"></i>Petunjuk Edit</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning border-0 mb-3" role="alert">
                        <small><strong>Perhatian:</strong> Jika Anda mengubah tipe pegawai, pastikan semua field yang wajib sudah terisi dengan benar.</small>
                    </div>

                    <div class="space-y-3">
                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-primary fw-bold mb-2 small">
                                <i class="fas fa-image text-primary me-2"></i> Foto Profil
                            </h6>
                            <p class="text-muted small mb-0">
                                Kosongkan field foto jika tidak ingin mengubah foto yang sudah ada. Upload foto baru hanya jika diperlukan.
                            </p>
                        </div>

                        <div class="bg-light p-3 rounded border mb-3">
                            <h6 class="text-warning fw-bold mb-2 small">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i> NIDN/NIP
                            </h6>
                            <ul class="mb-0 ps-3 small text-muted">
                                <li><strong>Dosen:</strong> NIDN 10 digit wajib</li>
                                <li><strong>Pejabat dari Dosen:</strong> NIDN 10 digit wajib</li>
                                <li><strong>Pejabat dari Staff:</strong> NIP opsional</li>
                                <li><strong>Staff:</strong> NIP opsional</li>
                            </ul>
                        </div>

                        <div class="bg-light p-3 rounded border">
                            <h6 class="text-info fw-bold mb-2 small">
                                <i class="fas fa-save text-info me-2"></i> Simpan Perubahan
                            </h6>
                            <p class="text-muted small mb-0">
                                Pastikan semua data sudah benar sebelum menyimpan. Data yang sudah disimpan akan langsung ter-update di sistem.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT (SAMA DENGAN CREATE) --}}
<script>
    function toggleFieldsByType() {
        const employeeType = document.getElementById('employeeType').value;
        const nuptk_input = document.getElementById('nuptk_input');
        const idLabel = document.getElementById('idLabel');
        const idHelp = document.getElementById('idHelp');
        const idRequired = document.getElementById('idRequired');
        
        hideAllOptionalFields();
        
        if (employeeType === 'dosen') {
            nuptk_input.setAttribute('required', 'required');
            nuptk_input.setAttribute('maxlength', '16');
            nuptk_input.setAttribute('pattern', '[0-9]{16}');
            nuptk_input.placeholder = '16 digit angka NUPTK';
            idLabel.textContent = 'NUPTK';
            idHelp.textContent = 'Nomor Unik Pendidik dan Tenaga Kependidikan (16 digit, wajib)';
            idRequired.classList.remove('d-none');
            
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
            showSection('pejabatOriginField');
            document.getElementById('pejabatOriginSelect').setAttribute('required', 'required');
            
            idLabel.textContent = 'NUPTK / NIP';
            idHelp.textContent = 'Pilih asal pejabat terlebih dahulu';
            nuptk_input.placeholder = 'Akan disesuaikan dengan asal pejabat';
            nuptk_input.removeAttribute('required');
            idRequired.classList.add('d-none');
            
            showSection('academicDegreeField');
            showSection('educationSection');
            showSection('certificationSection');
            
            toggleNidnByOrigin();
            
        } else if (employeeType === 'staff') {
            nuptk_input.removeAttribute('required');
            nuptk_input.removeAttribute('pattern');
            nuptk_input.setAttribute('maxlength', '20');
            nuptk_input.placeholder = 'NIP (Opsional)';
            idLabel.textContent = 'NIP';
            idHelp.textContent = 'Nomor Induk Pegawai (Opsional)';
            idRequired.classList.add('d-none');
            
            showSection('staffCategoryField');
            document.getElementById('staffCategorySelect').setAttribute('required', 'required');
            
        } else {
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
            nuptk_input.setAttribute('required', 'required');
            nuptk_input.setAttribute('maxlength', '16');
            nuptk_input.setAttribute('pattern', '[0-9]{16}');
            nuptk_input.placeholder = '16 digit angka NUPTK';
            idLabel.textContent = 'NUPTK';
            idHelp.textContent = 'NUPTK wajib karena berasal dari Dosen (16 digit)';
            idRequired.classList.remove('d-none');
            
        } else if (pejabatOrigin === 'staff') {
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
    
    document.addEventListener('DOMContentLoaded', function() {
        toggleFieldsByType();
    });
</script>

@endsection