@extends('admin.layouts.app')

@section('title', 'Edit Program Studi - ' . $studyProgram->name)

@section('content')
<div class="container-fluid px-4">
    
    <div class="d-flex align-items-center justify-content-between mb-4 mt-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Edit Konten Prodi</h1>
            <p class="text-muted small mb-0">Program Studi: <strong class="text-primary">{{ $studyProgram->name }}</strong></p>
        </div>
        <a href="{{ route('admin.study-programs.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi Kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.study-programs.update', $studyProgram) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- 1. Pengaturan Dasar & Hero -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-cog me-2"></i>1. Pengaturan Dasar & Hero</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Nilai Akreditasi (Teks)</label>
                        <input type="text" name="accreditation" value="{{ old('accreditation', $studyProgram->accreditation) }}" placeholder="Misal: Unggul / Baik Sekali" class="form-control">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Tema Warna</label>
                        <select name="color_theme" class="form-select">
                            <option value="blue" {{ (old('color_theme', $studyProgram->color_theme) == 'blue') ? 'selected' : '' }}>Biru (Blue)</option>
                            <option value="green" {{ (old('color_theme', $studyProgram->color_theme) == 'green') ? 'selected' : '' }}>Hijau (Green)</option>
                            <option value="purple" {{ (old('color_theme', $studyProgram->color_theme) == 'purple') ? 'selected' : '' }}>Ungu (Purple)</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold small">Foto/Sertifikat Akreditasi (Opsional)</label>
                        @if($studyProgram->accreditation_image)
                            <div class="mb-2">
                                <img src="{{ $studyProgram->accreditation_image_url }}" alt="Accreditation Image" class="img-thumbnail" style="max-height: 100px;">
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="delete_accreditation_image" value="1" id="delAccImg">
                                    <label class="form-check-label text-danger small" for="delAccImg">
                                        Hapus gambar ini
                                    </label>
                                </div>
                            </div>
                        @endif
                        <div class="input-group">
                            <input type="file" name="accreditation_image" id="input_accreditation_image" accept="image/*" class="form-control">
                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('input_accreditation_image').value=''">Batal</button>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold small">Gambar Hero (Header Background)</label>
                        @if($studyProgram->hero_image)
                            <div class="mb-2">
                                <img src="{{ $studyProgram->hero_image_url }}" alt="Hero Image" class="img-thumbnail" style="max-height: 120px;">
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="delete_hero_image" value="1" id="delHeroImg">
                                    <label class="form-check-label text-danger small" for="delHeroImg">
                                        Hapus gambar ini
                                    </label>
                                </div>
                            </div>
                        @endif
                        <div class="input-group">
                            <input type="file" name="hero_image" id="input_hero_image" accept="image/*" class="form-control">
                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('input_hero_image').value=''">Batal</button>
                        </div>
                        <small class="text-muted">Rekomendasi ukuran: 1920x1080 pixel.</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Visi & Misi -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-bullseye me-2"></i>2. Visi, Misi & Tujuan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Visi</label>
                    <textarea name="vision" rows="3" class="form-control">{{ old('vision', $studyProgram->vision) }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold small">Misi</label>
                    <textarea name="mission" rows="4" class="form-control">{{ old('mission', $studyProgram->mission) }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold small">Tujuan (Goals)</label>
                    <textarea name="goals" rows="4" class="form-control">{{ old('goals', $studyProgram->goals) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 3. Sambutan Kaprodi -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-tie me-2"></i>3. Sambutan Kaprodi</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Nama Kaprodi</label>
                        <input type="text" name="head_name" value="{{ old('head_name', $studyProgram->head_name) }}" class="form-control">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Foto Kaprodi</label>
                        @if($studyProgram->head_image)
                            <div class="mb-2">
                                <img src="{{ $studyProgram->head_image_url }}" alt="Head Image" class="img-thumbnail rounded-circle" style="height: 80px; w-80px; object-fit: cover;">
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="delete_head_image" value="1" id="delHeadImg">
                                    <label class="form-check-label text-danger small" for="delHeadImg">
                                        Hapus gambar ini
                                    </label>
                                </div>
                            </div>
                        @endif
                        <div class="input-group">
                            <input type="file" name="head_image" id="input_head_image" accept="image/*" class="form-control">
                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('input_head_image').value=''">Batal</button>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold small">Pesan / Sambutan</label>
                        <textarea name="head_message" rows="4" class="form-control">{{ old('head_message', $studyProgram->head_message) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Profil Lulusan -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-graduate me-2"></i>4. Profil Lulusan & Karir</h6>
            </div>
            <div class="card-body">
                <textarea name="graduate_profile" rows="4" class="form-control" placeholder="Misal: Manajer Keuangan, Analis Data, dsb. (Pisahkan dengan koma atau enter)">{{ old('graduate_profile', $studyProgram->graduate_profile) }}</textarea>
            </div>
        </div>

        <!-- 5. Kurikulum Singkat -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-book me-2"></i>5. Kurikulum Singkat</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Deskripsi Kurikulum</label>
                    <textarea name="curriculum_summary" rows="4" class="form-control">{{ old('curriculum_summary', $studyProgram->curriculum_summary) }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold small">Upload Buku/File Pedoman Kurikulum (Opsional, PDF)</label>
                    @if($studyProgram->curriculum_file)
                        <div class="mb-2 small">
                            <a href="{{ $studyProgram->curriculum_file_url }}" target="_blank" class="text-primary"><i class="fas fa-file-pdf"></i> Lihat File Saat Ini</a>
                            <div class="form-check d-inline-block ms-3">
                                <input class="form-check-input" type="checkbox" name="delete_curriculum_file" value="1" id="delCurrFile">
                                <label class="form-check-label text-danger" for="delCurrFile">
                                    Hapus file
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="input-group">
                        <input type="file" name="curriculum_file" id="input_curriculum_file" accept=".pdf" class="form-control">
                        <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('input_curriculum_file').value=''">Batal</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Fasilitas Khusus -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-building me-2"></i>6. Fasilitas Penunjang</h6>
            </div>
            <div class="card-body">
                <textarea name="facilities" rows="4" class="form-control" placeholder="Misal: Lab Komputer, Lab Akuntansi, dsb.">{{ old('facilities', $studyProgram->facilities) }}</textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-5">
            <button type="submit" class="btn btn-primary btn-lg px-5">
                <i class="fas fa-save me-2"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
