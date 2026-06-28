@extends('admin.layouts.app')

@section('title', 'Document Management')

@push('styles')
<style>
    .category-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
        cursor: pointer;
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border-color: var(--category-color);
    }

    .category-icon {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 2rem;
        margin: 0 auto 1rem;
    }

    .stat-item {
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 8px;
    }
</style>
@endpush

@section('content')
<div class="px-3 py-3">
    {{-- HEADER --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">
                <i class="fas fa-folder-open text-primary me-2"></i>Document Management
            </h1>
            <p class="text-muted small mb-0">Kelola dokumen berdasarkan kategori program studi</p>
        </div>
    </div>

    {{-- SUCCESS/ERROR MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- CATEGORY CARDS --}}
    <div class="row g-3">
        @forelse($categories as $category)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('admin.document-management.category', $category) }}" class="text-decoration-none">
                <div class="card category-card h-100 shadow-sm" style="--category-color: {{ $category->color }}">
                    <div class="card-body text-center p-4">
                        {{-- ICON --}}
                        <div class="category-icon" style="background: {{ $category->color }}20;">
                            <i class="fas {{ $category->icon }}" style="color: {{ $category->color }}"></i>
                        </div>

                        {{-- NAME --}}
                        <h5 class="fw-bold mb-2">{{ $category->name }}</h5>
                        <p class="text-muted small mb-3">{{ $category->description }}</p>

                        {{-- STATS --}}
                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <div class="stat-item">
                                    <i class="fas fa-folder text-warning d-block mb-1"></i>
                                    <small class="fw-bold d-block">{{ $category->folders_count }}</small>
                                    <small class="text-muted" style="font-size: 0.7rem;">Folders</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-item">
                                    <i class="fas fa-file text-info d-block mb-1"></i>
                                    <small class="fw-bold d-block">{{ $category->files_count }}</small>
                                    <small class="text-muted" style="font-size: 0.7rem;">Files</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-item">
                                    <i class="fas fa-database text-success d-block mb-1"></i>
                                    <small class="fw-bold d-block">
                                        {{ number_format($category->total_size / 1024 / 1024, 1) }}
                                    </small>
                                    <small class="text-muted" style="font-size: 0.7rem;">MB</small>
                                </div>
                            </div>
                        </div>

                        {{-- BUTTON --}}
                        <span class="btn btn-sm btn-outline-primary w-100">
                            <i class="fas fa-folder-open me-2"></i>Buka Kategori
                        </span>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="fas fa-folder-open text-muted mb-3" style="font-size: 3rem;"></i>
                    <p class="text-muted mb-0">Belum ada kategori dokumen</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection