@extends('admin.layouts.app')

@section('title', 'Detail Pengajuan Surat')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- HEADER WITH BREADCRUMB --}}
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.letter-submissions.index') }}">Pengajuan Surat</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.letter-submissions.index') }}" class="btn btn-light btn-sm border">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="h3 fw-bold mb-1">Detail Pengajuan Surat</h1>
                <p class="text-muted mb-0 small">
                    <i class="fas fa-file-alt me-1"></i>
                    Tracking ID: <span class="badge bg-secondary">#{{ $submission->id }}</span>
                </p>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- KIRI --}}
        <div class="col-lg-8">

            {{-- STATUS TIMELINE --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-stream me-2"></i>Status Timeline
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="timeline">
                        <div class="timeline-item {{ $submission->submitted_at || $submission->created_at ? 'completed' : '' }}">
                            <div class="timeline-marker">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1 fw-bold">Pengajuan Disubmit</h6>
                                <p class="text-muted small mb-0">
                                    @if($submission->submitted_at)
                                        {{ $submission->submitted_at->format('d M Y, H:i') }}
                                    @elseif($submission->created_at)
                                        {{ $submission->created_at->format('d M Y, H:i') }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item {{ in_array($submission->status, ['processing', 'approved', 'rejected']) ? 'completed' : '' }}">
                            <div class="timeline-marker">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1 fw-bold">Sedang Diproses</h6>
                                <p class="text-muted small mb-0">
                                    {{ $submission->status == 'processing' ? 'Dalam proses verifikasi' : '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item {{ in_array($submission->status, ['approved', 'rejected']) ? 'completed' : '' }}">
                            <div class="timeline-marker">
                                <i class="fas {{ $submission->status == 'approved' ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1 fw-bold">
                                    {{ $submission->status == 'approved' ? 'Disetujui' : ($submission->status == 'rejected' ? 'Ditolak' : 'Menunggu Keputusan') }}
                                </h6>
                                <p class="text-muted small mb-0">
                                    {{ $submission->processed_at?->format('d M Y, H:i') ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

          

            {{-- INFO PENGAJU (MAHASISWA YANG SUBMIT) --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-user-check text-primary me-2"></i>Informasi Pengaju
                    </h5>
                    <div>
                        @if($submission->status === 'pending')
                            <span class="badge bg-warning px-3 py-2">
                                <i class="fas fa-clock me-1"></i>Menunggu
                            </span>
                        @elseif($submission->status === 'approved')
                            <span class="badge bg-success px-3 py-2">
                                <i class="fas fa-check-circle me-1"></i>Disetujui
                            </span>
                        @elseif($submission->status === 'processing')
                            <span class="badge bg-info px-3 py-2">
                                <i class="fas fa-spinner me-1"></i>Diproses
                            </span>
                        @else
                            <span class="badge bg-danger px-3 py-2">
                                <i class="fas fa-times-circle me-1"></i>Ditolak
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-body p-4">
                    @php
                        // Ambil data mahasiswa dari relasi user->student
                        $student = $submission->user?->student;
                        
                        // Data dari student profile atau fallback ke form_data
                        $nim = $student->nim ?? $submission->nim ?? '-';
                        $prodi = $student->program_studi ?? $submission->prodi ?? '-';
                        $nama = $student->nama ?? $submission->user->name ?? $submission->nama_mahasiswa ?? '-';
                        $email = $submission->user->email ?? $submission->email ?? '-';
                    @endphp
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small text-muted fw-semibold mb-1">Jenis Surat</label>
                            <p class="mb-0 fw-semibold">{{ $submission->template->title ?? '-' }}</p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="small text-muted fw-semibold mb-1">Status</label>
                            <p class="mb-0 fw-semibold text-uppercase">{{ $submission->status }}</p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="small text-muted fw-semibold mb-1">Pemohon</label>
                            <p class="mb-0 fw-semibold">{{ $nama }}</p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="small text-muted fw-semibold mb-1">NIM</label>
                            <p class="mb-0 fw-semibold">{{ $nim }}</p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="small text-muted fw-semibold mb-1">Program Studi</label>
                            <p class="mb-0 fw-semibold">{{ $prodi }}</p>
                        </div>
                        
                      
                        
                        <div class="col-md-6">
                            <label class="small text-muted fw-semibold mb-1">Tanggal Pengajuan</label>
                            <p class="mb-0">
                                @if($submission->submitted_at)
                                    {{ $submission->submitted_at->format('d F Y, H:i') }}
                                @elseif($submission->created_at)
                                    {{ $submission->created_at->format('d F Y, H:i') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        
                        @if($submission->processed_at)
                        <div class="col-md-6">
                            <label class="small text-muted fw-semibold mb-1">Tanggal Diproses</label>
                            <p class="mb-0">{{ $submission->processed_at->format('d F Y, H:i') }}</p>
                        </div>
                        @endif
                        
                        @if($submission->processed_by)
                        <div class="col-md-6">
                            <label class="small text-muted fw-semibold mb-1">Diproses Oleh</label>
                            <p class="mb-0">{{ $submission->processedBy->name ?? 'Admin' }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- DATA FORM --}}
            @if($submission->form_data && count($submission->form_data) > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold position-relative z-1">
                        <i class="fas fa-clipboard-list me-2"></i>Data yang Diisi Mahasiswa
                    </h5>
                    <div class="position-absolute top-0 end-0 opacity-10" style="font-size: 8rem;">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="40%">Pertanyaan</th>
                                    <th width="55%">Jawaban</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submission->form_data as $index => $item)
                                @php
                                    $question = is_array($item) ? ($item['question'] ?? $item[0] ?? 'N/A') : $index;
                                    $answer = is_array($item) ? ($item['answer'] ?? $item[1] ?? $item) : $item;
                                @endphp
                                <tr>
                                    <td class="text-center align-middle">
                                        <span class="badge bg-primary rounded-circle" style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center;">
                                            {{ $loop->iteration }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-start">
                                            <i class="fas fa-question-circle text-primary me-2 mt-1"></i>
                                            <strong>{{ $question }}</strong>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <div class="answer-container">
                                            {{-- JIKA HTML (TABEL MAHASISWA) --}}
                                            @if(is_string($answer) && str_contains($answer, '<table'))
                                                <div class="table-responsive">
                                                    {!! $answer !!}
                                                </div>

                                            {{-- KOSONG --}}
                                            @elseif($answer === null || $answer === '')
                                                <span class="badge bg-light text-muted">
                                                    <i class="fas fa-minus-circle me-1"></i>Tidak diisi
                                                </span>

                                            {{-- ARRAY --}}
                                            @elseif(is_array($answer))
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($answer as $item)
                                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                                            <i class="fas fa-tag me-1"></i>{{ $item }}
                                                        </span>
                                                    @endforeach
                                                </div>

                                            {{-- LINK --}}
                                            @elseif(filter_var($answer, FILTER_VALIDATE_URL))
                                                <a href="{{ $answer }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-download me-1"></i>Download File
                                                </a>

                                            {{-- TEKS PANJANG --}}
                                            @elseif(strlen($answer) > 100)
                                                <div class="bg-light p-3 rounded border-start border-primary border-4">
                                                    <p class="mb-0" style="white-space: pre-wrap;">{{ $answer }}</p>
                                                </div>

                                            {{-- TEKS BIASA --}}
                                            @else
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <span class="fw-semibold">{{ $answer }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            {{-- CATATAN ADMIN --}}
            @if($submission->admin_notes)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-sticky-note text-primary me-2"></i>Catatan Admin
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-{{ $submission->status === 'rejected' ? 'danger' : 'info' }} mb-0">
                        {{ $submission->admin_notes }}
                    </div>
                </div>
            </div>
            @endif

            {{-- DOWNLOAD LETTER --}}
            @if($submission->generated_letter_path)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <a href="{{ asset('storage/'.$submission->generated_letter_path) }}" 
                       target="_blank"
                       class="btn btn-success w-100">
                        <i class="fas fa-download me-2"></i>Download Surat
                    </a>
                </div>
            </div>
            @endif

            {{-- RIWAYAT AKTIVITAS --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-history text-primary me-2"></i>Riwayat Aktivitas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="activity-list">
                        @if($submission->processed_at)
                        <div class="activity-item">
                            <div class="activity-icon bg-{{ $submission->status == 'approved' ? 'success' : 'danger' }}">
                                <i class="fas fa-{{ $submission->status == 'approved' ? 'check' : 'times' }}"></i>
                            </div>
                            <div class="activity-content">
                                <p class="mb-0 fw-semibold">Pengajuan {{ $submission->status }}</p>
                                <small class="text-muted">{{ $submission->processed_at->format('d M Y, H:i') }}</small>
                            </div>
                        </div>
                        @endif
                        <div class="activity-item">
                            <div class="activity-icon bg-primary">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="activity-content">
                                <p class="mb-0 fw-semibold">Pengajuan dibuat</p>
                                <small class="text-muted">
                                    @if($submission->submitted_at)
                                        {{ $submission->submitted_at->format('d M Y, H:i') }}
                                    @elseif($submission->created_at)
                                        {{ $submission->created_at->format('d M Y, H:i') }}
                                    @else
                                        -
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- KANAN --}}
        <div class="col-lg-4">
            {{-- AKSI CARD --}}
            <div class="card border-0 shadow-sm sticky-top mb-4" style="top:1rem">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-bolt text-primary me-2"></i>Aksi
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if($submission->status === 'pending')
                    <div class="mb-3">
                        {{-- Form Approve --}}
                        <form action="{{ route('admin.letter-submissions.approve', $submission) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="approved">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nomor Surat (opsional)</label>
                                <input type="text" name="letter_number" class="form-control" 
                                       placeholder="Kosongkan untuk auto-generate">
                                <small class="text-muted">Format: B/001/FEB-UNSAP/I/2025</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Catatan (opsional)</label>
                                <textarea name="admin_notes" rows="2" class="form-control" 
                                          placeholder="Tambahkan catatan jika perlu..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-check me-2"></i>Setujui Pengajuan
                            </button>
                        </form>
                        
                        <hr class="my-3">
                        
                        {{-- Form Reject --}}
                        <form action="{{ route('admin.letter-submissions.approve', $submission) }}" 
                              method="POST" 
                              onsubmit="return confirm('⚠️ Yakin ingin menolak pengajuan ini?\n\nAlasan penolakan akan dikirim ke mahasiswa.')">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">
                                    Alasan Penolakan <span class="text-danger">*</span>
                                </label>
                                <textarea name="admin_notes" rows="3" class="form-control" required
                                          placeholder="Jelaskan alasan penolakan dengan jelas..."></textarea>
                                <small class="text-muted">Alasan ini akan terlihat oleh mahasiswa</small>
                            </div>
                            
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-times me-2"></i>Tolak Pengajuan
                            </button>
                        </form>
                    </div>
                    
                    @elseif($submission->status === 'processing')
                    {{-- Jika sedang diproses --}}
                    <div class="alert alert-info mb-3">
                        <div class="text-center">
                            <i class="fas fa-spinner fa-pulse fs-3 mb-2"></i>
                            <p class="mb-0 small">
                                Pengajuan sedang <strong>diproses</strong>
                            </p>
                            @if($submission->processed_at)
                            <p class="mb-0 small mt-1">
                                sejak {{ $submission->processed_at->format('d M Y, H:i') }}
                            </p>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Form untuk approve/reject dari status processing --}}
                    <div class="mb-3">
                        <form action="{{ route('admin.letter-submissions.approve', $submission) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="approved">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nomor Surat (opsional)</label>
                                <input type="text" name="letter_number" class="form-control" 
                                       value="{{ $submission->letter_number }}"
                                       placeholder="Kosongkan untuk auto-generate">
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-check me-2"></i>Setujui
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.letter-submissions.approve', $submission) }}" 
                              method="POST" 
                              onsubmit="return confirm('Yakin ingin menolak?')">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <textarea name="admin_notes" rows="2" class="form-control mb-2" required
                                      placeholder="Alasan penolakan..."></textarea>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-times me-2"></i>Tolak
                            </button>
                        </form>
                    </div>
                    
                    @else
                    {{-- Jika sudah approved atau rejected --}}
                    <div class="alert alert-{{ $submission->status === 'approved' ? 'success' : 'danger' }} mb-3">
                        <div class="text-center">
                            <i class="fas fa-{{ $submission->status === 'approved' ? 'check-circle' : 'times-circle' }} fs-3 mb-2"></i>
                            <p class="mb-0 small">
                                Pengajuan sudah <strong>{{ $submission->status === 'approved' ? 'DISETUJUI' : 'DITOLAK' }}</strong>
                            </p>
                            @if($submission->processed_at)
                            <p class="mb-0 small mt-1">
                                pada {{ $submission->processed_at->format('d M Y, H:i') }}
                            </p>
                            @endif
                            
                            @if($submission->letter_number)
                            <hr class="my-2">
                            <p class="mb-0 small">
                                <strong>Nomor Surat:</strong><br>
                                <span class="badge bg-dark font-monospace">{{ $submission->letter_number }}</span>
                            </p>
                            @endif
                        </div>
                    </div>
                    
                    @if($submission->status === 'approved' && $submission->generated_letter_path)
                    <a href="{{ asset('storage/'.$submission->generated_letter_path) }}" 
                       target="_blank"
                       class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-file-pdf me-2"></i>Lihat Surat PDF
                    </a>
                    @endif
                    @endif
                    
                    {{-- Delete --}}
                    <div class="pt-3 border-top">
                        <form action="{{ route('admin.letter-submissions.destroy', $submission) }}" 
                              method="POST" 
                              onsubmit="return confirm('⚠️ PERINGATAN!\n\nMenghapus pengajuan akan menghapus:\n- Data pengajuan\n- File lampiran (jika ada)\n- Surat yang sudah digenerate\n\nTindakan ini TIDAK DAPAT dibatalkan!\n\nYakin ingin melanjutkan?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Pengajuan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- INFO TAMBAHAN --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2"></i>Informasi Tambahan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="info-item mb-3">
                        <i class="fas fa-hashtag text-primary me-2"></i>
                        <small class="text-muted">ID Pengajuan:</small>
                        <div class="fw-bold">#{{ $submission->id }}</div>
                    </div>
                    <div class="info-item mb-3">
                        <i class="fas fa-file text-primary me-2"></i>
                        <small class="text-muted">Template:</small>
                        <div class="fw-bold">{{ $submission->template->title ?? '-' }}</div>
                    </div>
                    <div class="info-item mb-3">
                        <i class="fas fa-user text-primary me-2"></i>
                        <small class="text-muted">Diproses oleh:</small>
                        <div class="fw-bold">{{ $submission->processedBy->name ?? 'Belum diproses' }}</div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-calendar text-primary me-2"></i>
                        <small class="text-muted">Terakhir diupdate:</small>
                        <div class="fw-bold">{{ $submission->updated_at?->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
/* Timeline Styles */
.timeline {
    position: relative;
    padding-left: 0;
}

.timeline-item {
    position: relative;
    padding-left: 60px;
    padding-bottom: 30px;
    opacity: 0.5;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-item.completed {
    opacity: 1;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: 19px;
    top: 40px;
    width: 2px;
    height: calc(100% - 20px);
    background: #e9ecef;
}

.timeline-item:last-child::before {
    display: none;
}

.timeline-item.completed::before {
    background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    border: 3px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.timeline-item.completed .timeline-marker {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.timeline-content h6 {
    color: #495057;
}

.timeline-item.completed .timeline-content h6 {
    color: #212529;
}

/* Activity List Styles */
.activity-list {
    position: relative;
}

.activity-item {
    position: relative;
    padding-left: 60px;
    padding-bottom: 20px;
}

.activity-item:last-child {
    padding-bottom: 0;
}

.activity-item::before {
    content: '';
    position: absolute;
    left: 19px;
    top: 40px;
    width: 2px;
    height: calc(100% - 20px);
    background: #e9ecef;
}

.activity-item:last-child::before {
    display: none;
}

.activity-icon {
    position: absolute;
    left: 0;
    top: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

/* Hover effect untuk list item */
.hover-bg-light:hover {
    background-color: #f8f9fa !important;
}

/* Answer box styling */
.answer-box {
    min-height: 40px;
    display: flex;
    align-items: center;
}

/* Badge styling for Q&A */
.badge.bg-opacity-10 {
    font-weight: 600;
    padding: 4px 10px;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Info Item */
.info-item {
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.info-item:hover {
    background: #e9ecef;
}

/* Responsive */
@media (max-width: 768px) {
    .timeline-item {
        padding-left: 50px;
    }
}
</style>
@endsection