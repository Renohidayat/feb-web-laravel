@extends('admin.layouts.app')

@section('title', 'Program Studi')

@section('content')
<div class="container-fluid px-4">
    
    <div class="d-flex align-items-center justify-content-between mb-4 mt-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Daftar Program Studi</h1>
            <p class="text-muted small mb-0">Kelola konten, visi misi, dan informasi akreditasi untuk setiap program studi.</p>
        </div>
        <div class="badge bg-primary text-white p-2">
            <i class="fas fa-info-circle me-1"></i> Total: {{ $studyPrograms->count() }} Prodi
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        @foreach($studyPrograms as $program)
            @php
                $cardBorder = 'border-primary';
                $textClass = 'text-primary';
                $btnClass = 'btn-primary';
                $bgClass = 'bg-primary text-white';
                
                if($program->color_theme == 'green') {
                    $cardBorder = 'border-success';
                    $textClass = 'text-success';
                    $btnClass = 'btn-success';
                    $bgClass = 'bg-success text-white';
                } elseif($program->color_theme == 'purple') {
                    $cardBorder = 'border-info'; // Info/purple-ish
                    $textClass = 'text-info';
                    $btnClass = 'btn-info';
                    $bgClass = 'bg-info text-white';
                }
            @endphp

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card shadow h-100 {{ $cardBorder }}">
                    <div class="card-header {{ $bgClass }} d-flex align-items-center">
                        <i class="fas fa-graduation-cap fa-2x me-3"></i>
                        <h5 class="m-0 font-weight-bold">{{ $program->name }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <small class="text-muted text-uppercase fw-bold d-block mb-1">Status Akreditasi</small>
                                @if($program->accreditation)
                                    <span class="badge bg-light text-dark border"><i class="fas fa-award text-warning"></i> {{ $program->accreditation }}</span>
                                @else
                                    <span class="badge bg-danger">Belum Diatur</span>
                                @endif
                            </div>
                            @if($program->accreditation_image)
                                <img src="{{ $program->accreditation_image_url }}" alt="Logo" class="img-thumbnail" style="max-height: 50px;">
                            @endif
                        </div>
                        
                        <hr>

                        <div class="mb-2">
                            <i class="fas fa-user-tie fa-fw text-muted me-2"></i> 
                            <small>Kaprodi: <strong>{{ $program->head_name ?: '-' }}</strong></small>
                        </div>
                        <div class="mb-2">
                            <i class="fas fa-palette fa-fw text-muted me-2"></i> 
                            <small>Tema Warna: <span class="text-capitalize">{{ $program->color_theme }}</span></small>
                        </div>
                        <div class="mb-4">
                            <i class="fas fa-image fa-fw text-muted me-2"></i> 
                            <small>Banner Hero: {!! $program->hero_image ? '<strong class="text-success">Tersedia</strong>' : '<strong class="text-danger">Kosong</strong>' !!}</small>
                        </div>

                        <a href="{{ route('admin.study-programs.edit', $program) }}" class="btn {{ $btnClass }} btn-block w-100">
                            <i class="fas fa-edit me-1"></i> Edit Konten Prodi
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
