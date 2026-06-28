@extends('admin.layouts.app')

@section('title', $folder->name . ' - Documents')

@push('styles')
<style>
    .folder-card, .file-card {
        transition: all 0.2s;
        cursor: pointer;
    }
    
    .folder-card:hover, .file-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .breadcrumb-custom {
        background: #f8f9fa;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .breadcrumb-custom .breadcrumb {
        margin-bottom: 0;
    }

    .breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        font-size: 1.2rem;
    }

    .empty-state {
        padding: 3rem;
        text-align: center;
    }

    .folder-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }
</style>
@endpush

@section('content')
<div class="px-3 py-3">
    {{-- BREADCRUMB --}}
    <nav class="breadcrumb-custom">
        <ol class="breadcrumb mb-0 small">
            @foreach($breadcrumb as $item)
                @if($item['url'])
                    <li class="breadcrumb-item">
                        <a href="{{ $item['url'] }}" class="text-decoration-none">
                            <i class="fas fa-folder me-1"></i>{{ $item['name'] }}
                        </a>
                    </li>
                @else
                    <li class="breadcrumb-item active">{{ $item['name'] }}</li>
                @endif
            @endforeach
        </ol>
    </nav>

    {{-- FOLDER HEADER --}}
    <div class="folder-header shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 bg-white bg-opacity-25 rounded">
                    <i class="fas fa-folder-open fa-2x"></i>
                </div>
                <div>
                    <h1 class="h4 fw-bold mb-1">{{ $folder->name }}</h1>
                    @if($folder->description)
                        <p class="mb-1 small opacity-75">{{ $folder->description }}</p>
                    @endif
                    <p class="mb-0 small opacity-75">
                        <i class="fas fa-folder me-1"></i>{{ $subfolders->count() }} subfolders
                        <span class="mx-2">•</span>
                        <i class="fas fa-file me-1"></i>{{ $files->count() }} files
                    </p>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#createFolderModal">
                    <i class="fas fa-folder-plus me-2"></i>New Subfolder
                </button>
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#uploadFileModal">
                    <i class="fas fa-upload me-2"></i>Upload File
                </button>
            </div>
        </div>
    </div>

    {{-- MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- SUBFOLDERS SECTION --}}
    @if($subfolders->count() > 0)
    <div class="mb-4">
        <h6 class="fw-bold mb-3">
            <i class="fas fa-folder text-warning me-2"></i>Subfolders
        </h6>
        <div class="row g-3">
            @foreach($subfolders as $subfolder)
            <div class="col-md-6 col-lg-3">
                <div class="card folder-card border-0 shadow-sm h-100" onclick="window.location='{{ route('admin.document-management.folder', $subfolder) }}'">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <i class="fas fa-folder fa-2x text-warning"></i>
                            <div class="dropdown" onclick="event.stopPropagation()">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); editFolder({{ $subfolder->id }}, '{{ $subfolder->name }}', '{{ $subfolder->description }}', {{ $subfolder->is_public ? 'true' : 'false' }})">
                                            <i class="fas fa-edit me-2"></i>Edit
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.document-management.folder.destroy', $subfolder) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus folder ini? Semua file dan subfolder akan ikut terhapus!')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-trash me-2"></i>Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-2">{{ $subfolder->name }}</h6>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-file me-1"></i>{{ $subfolder->files_count }} files
                            @if($subfolder->children_count > 0)
                                <span class="mx-1">•</span>
                                <i class="fas fa-folder me-1"></i>{{ $subfolder->children_count }} folders
                            @endif
                        </p>
                        @if($subfolder->is_public)
                            <span class="badge bg-success badge-sm">
                                <i class="fas fa-globe"></i> Public
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- FILES SECTION --}}
    @if($files->count() > 0)
    <div class="mb-4">
        <h6 class="fw-bold mb-3">
            <i class="fas fa-file text-info me-2"></i>Files
        </h6>
        <div class="row g-3">
            @foreach($files as $file)
            <div class="col-md-6 col-lg-3">
                <div class="card file-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <i class="fas {{ $file->file_icon }} fa-2x"></i>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.document-management.file.download', $file) }}">
                                            <i class="fas fa-download me-2"></i>Download
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); editFile({{ $file->id }}, '{{ $file->name }}', '{{ $file->description }}', {{ $file->is_public ? 'true' : 'false' }})">
                                            <i class="fas fa-edit me-2"></i>Edit
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.document-management.file.destroy', $file) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-trash me-2"></i>Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-1 text-truncate" title="{{ $file->name }}">{{ $file->name }}</h6>
                        <p class="text-muted small mb-2">
                            <span class="badge {{ $file->file_color }} me-1">{{ strtoupper($file->file_type) }}</span>
                            {{ $file->formatted_size }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-download me-1"></i>{{ $file->download_count }}
                            </small>
                            @if($file->is_public)
                                <span class="badge bg-success badge-sm">Public</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- EMPTY STATE --}}
    @if($subfolders->count() === 0 && $files->count() === 0)
    <div class="card border-0 shadow-sm">
        <div class="card-body empty-state">
            <i class="fas fa-folder-open text-muted mb-3" style="font-size: 3rem;"></i>
            <h5 class="fw-bold mb-2">Folder ini masih kosong</h5>
            <p class="text-muted mb-3">Buat subfolder atau upload file untuk memulai</p>
            <div class="d-flex justify-content-center gap-2">
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createFolderModal">
                    <i class="fas fa-folder-plus me-2"></i>New Subfolder
                </button>
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#uploadFileModal">
                    <i class="fas fa-upload me-2"></i>Upload File
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

{{-- MODALS --}}
@include('admin.document-management.modals.create-folder', ['category_id' => $folder->category_id, 'parent_id' => $folder->id])
@include('admin.document-management.modals.upload-file', ['category_id' => $folder->category_id, 'folder_id' => $folder->id])
@include('admin.document-management.modals.edit-folder')
@include('admin.document-management.modals.edit-file')

@push('scripts')
<script>
function editFolder(id, name, description, isPublic) {
    const form = document.getElementById('editFolderForm');
    form.action = `/admin/document-management/folder/${id}`;
    document.getElementById('edit_folder_name').value = name;
    document.getElementById('edit_folder_description').value = description || '';
    document.getElementById('edit_folder_is_public').checked = isPublic;
    
    new bootstrap.Modal(document.getElementById('editFolderModal')).show();
}

function editFile(id, name, description, isPublic) {
    const form = document.getElementById('editFileForm');
    form.action = `/admin/document-management/file/${id}`;
    document.getElementById('edit_file_name').value = name;
    document.getElementById('edit_file_description').value = description || '';
    document.getElementById('edit_file_is_public').checked = isPublic;
    
    new bootstrap.Modal(document.getElementById('editFileModal')).show();
}
</script>
@endpush
@endsection