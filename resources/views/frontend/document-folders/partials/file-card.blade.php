{{-- FILE CARD COMPONENT - Clean & Modern --}}
<div class="card file-card border-0 h-100">
    <div class="card-body p-4">
        {{-- FILE ICON --}}
        <div class="file-icon-wrapper mb-3">
            <i class="fas {{ $file->file_icon }} file-icon" style="color: {{ $file->file_color_hex ?? '#6c757d' }}"></i>
        </div>

        {{-- FILE INFO --}}
        <div class="file-info mb-3">
            <h6 class="file-name mb-2" title="{{ $file->name }}">{{ $file->name }}</h6>
            
            @if($file->description)
                <p class="file-desc text-muted mb-0">{{ Str::limit($file->description, 70) }}</p>
            @endif
        </div>

        {{-- FILE META --}}
        <div class="file-meta d-flex gap-3 mb-3">
            <span class="meta-item">
                <i class="fas fa-tag"></i>
                {{ strtoupper($file->file_type) }}
            </span>
            <span class="meta-item">
                <i class="fas fa-weight-hanging"></i>
                {{ $file->formatted_size }}
            </span>
        </div>

        {{-- ACTIONS --}}
        <div class="file-actions d-flex gap-2">
            @if(in_array($file->file_type, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp']))
                <a href="{{ route('document-folders.preview', $file) }}" 
                   class="btn btn-light flex-fill" 
                   target="_blank">
                    <i class="fas fa-eye"></i>
                </a>
            @endif
            
            <a href="{{ route('document-folders.download', $file) }}" 
               class="btn btn-primary flex-fill">
                <i class="fas fa-download me-1"></i>Download
            </a>
        </div>

        {{-- FOOTER INFO --}}
        <div class="file-footer mt-3 pt-3 border-top">
            <small class="text-muted d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-clock me-1"></i>{{ $file->created_at->diffForHumans() }}
                </span>
                <span>
                    <i class="fas fa-download me-1"></i>{{ $file->download_count }}
                </span>
            </small>
        </div>
    </div>
</div>

<style>
    .file-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }

    .file-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }

    .file-icon-wrapper {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .file-icon {
        font-size: 1.75rem;
    }

    .file-name {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1a202c;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .file-desc {
        font-size: 0.813rem;
        line-height: 1.4;
    }

    .file-meta {
        font-size: 0.75rem;
        color: #64748b;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .meta-item i {
        font-size: 0.688rem;
    }

    .file-actions .btn {
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 500;
    }

    .file-actions .btn-light {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #475569;
    }

    .file-actions .btn-light:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
    }

    .file-actions .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }

    .file-footer {
        border-top: 1px solid #f1f5f9 !important;
    }

    @media (max-width: 768px) {
        .file-icon-wrapper {
            width: 50px;
            height: 50px;
        }

        .file-icon {
            font-size: 1.5rem;
        }

        .file-name {
            font-size: 0.875rem;
        }
    }
</style>