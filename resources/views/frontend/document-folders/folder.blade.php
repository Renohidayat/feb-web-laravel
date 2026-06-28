@extends('layouts.app')

@section('title', $folder->name . ' - Dokumen')

@section('content')

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }
    .animate-blob { animation: blob 7s infinite; }
    .animation-delay-2000 { animation-delay: 2s; }

    /* ── View Toggle ─────────────────────────────── */
    .view-btn {
        padding: 0.45rem 0.85rem;
        border-radius: 0.5rem;
        transition: all 0.2s;
        border: 1px solid #e5e7eb;
        background: white;
        color: #6b7280;
        cursor: pointer;
    }
    .view-btn.active {
        background: linear-gradient(135deg, #EA580C 0%, #DC2626 100%);
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.3);
    }
    .view-btn:hover:not(.active) { background: #f9fafb; }

    /* ── List Item ───────────────────────────────── */
    .list-item { transition: background 0.2s; }
    .list-item:hover { background: #fef3f2; }
    .list-item:hover .item-icon { transform: scale(1.1); }

    /* ── Grid Item ───────────────────────────────── */
    .grid-item { transition: transform 0.3s, box-shadow 0.3s; }
    .grid-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }

    /* ── Breadcrumb item ─────────────────────────── */
    .breadcrumb-item {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* ── Meta columns hidden on mobile ──────────── */
    .list-meta { display: none; }
    @media (min-width: 768px) { .list-meta { display: flex; } }

    /* ── Toolbar search full-width on mobile ─────── */
    .toolbar-search { width: 100%; }
    @media (min-width: 640px) { .toolbar-search { width: 16rem; } }

    /* ── Grid card text overflow ─────────────────── */
    .grid-item h4 {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        width: 100%;
    }

    /* ── Hero breadcrumb smaller on xs ──────────── */
    @media (max-width: 480px) {
        .hero-breadcrumb { font-size: 0.68rem; }
    }

    /* ── iOS safe-area bottom ────────────────────── */
    .pb-safe { padding-bottom: env(safe-area-inset-bottom, 1rem); }
</style>

{{-- ═══════════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════════════ --}}
<div class="relative bg-slate-900 text-white pt-5 pb-12 sm:pb-16 overflow-hidden border-b border-white/5">

    {{-- Background --}}
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] z-0"></div>
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-orange-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob z-0"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-red-700 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000 z-0"></div>

    <div class="container mx-auto px-4 sm:px-6 relative z-10">

        {{-- Breadcrumb --}}
        <nav class="hero-breadcrumb w-full mb-5 sm:mb-6">
            <div class="flex items-center flex-wrap gap-x-1.5 gap-y-1 text-xs sm:text-sm">
                <a href="{{ url('/') }}"
                   class="text-slate-400 hover:text-white transition-colors breadcrumb-item shrink-0">
                    <i class="fas fa-home text-orange-500/80 text-xs"></i>
                    <span>Beranda</span>
                </a>
                <i class="fas fa-chevron-right text-slate-600 text-[10px]"></i>
                <a href="{{ route('document-folders.index') }}"
                   class="text-slate-400 hover:text-white transition-colors breadcrumb-item shrink-0">
                    <span>Pusat Dokumen</span>
                </a>
                <i class="fas fa-chevron-right text-slate-600 text-[10px]"></i>
                <a href="{{ route('document-folders.category', $folder->category->slug) }}"
                   class="text-slate-400 hover:text-white transition-colors breadcrumb-item shrink-0">
                    <span>{{ $folder->category->name }}</span>
                </a>
                <i class="fas fa-chevron-right text-slate-600 text-[10px]"></i>
                <span class="text-orange-500 font-semibold breadcrumb-item">{{ $folder->name }}</span>
            </div>
        </nav>

        {{-- Back Button --}}
        <div class="mb-5 sm:mb-6">
            @if($folder->parent_id)
                <a href="{{ route('document-folders.folder', $folder->parent) }}"
                   class="inline-flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2 bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 rounded-xl text-white text-xs sm:text-sm font-medium transition-all hover:-translate-x-1">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke {{ $folder->parent->name }}</span>
                </a>
            @else
                <a href="{{ route('document-folders.category', $folder->category->slug) }}"
                   class="inline-flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2 bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 rounded-xl text-white text-xs sm:text-sm font-medium transition-all hover:-translate-x-1">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke {{ $folder->category->name }}</span>
                </a>
            @endif
        </div>

        {{-- Folder Header --}}
        <div class="flex items-center gap-3 sm:gap-4 mb-5 sm:mb-6">
            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-yellow-400 to-amber-500 rounded-xl sm:rounded-2xl flex items-center justify-center shadow-lg shrink-0">
                <i class="fas fa-folder-open text-white text-2xl sm:text-3xl"></i>
            </div>
            <div class="min-w-0">
                <h1 class="text-2xl sm:text-4xl md:text-5xl font-extrabold mb-1 truncate">{{ $folder->name }}</h1>
                @if($folder->description)
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">{{ $folder->description }}</p>
                @endif
            </div>
        </div>

        {{-- Stats --}}
        <div class="flex flex-wrap gap-2 sm:gap-4">
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl px-3 py-1.5 sm:px-4 sm:py-2 flex items-center gap-2">
                <i class="fas fa-folder text-yellow-300 text-xs sm:text-base"></i>
                <span class="text-white font-semibold text-xs sm:text-sm">{{ $subfolders->count() }} Subfolder</span>
            </div>
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl px-3 py-1.5 sm:px-4 sm:py-2 flex items-center gap-2">
                <i class="fas fa-file text-blue-300 text-xs sm:text-base"></i>
                <span class="text-white font-semibold text-xs sm:text-sm">{{ $files->count() }} File</span>
            </div>
        </div>

    </div>
</div>

{{-- ═══════════════════════════════════════════════
     MAIN CONTENT
════════════════════════════════════════════════ --}}
<div class="py-8 sm:py-12 bg-gray-50 min-h-screen pb-safe">
    <div class="container mx-auto px-3 sm:px-4 sm:px-6">
        <div class="max-w-7xl mx-auto">

            {{-- Alerts --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- ── TOOLBAR ───────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-3 sm:p-4 mb-5 sm:mb-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    {{-- View toggle --}}
                    <div class="flex items-center gap-2 order-2 sm:order-1">
                        <button onclick="switchView('list')" id="btn-list"
                                class="view-btn active flex items-center gap-1.5 text-sm">
                            <i class="fas fa-list"></i>
                            <span>List</span>
                        </button>
                        <button onclick="switchView('grid')" id="btn-grid"
                                class="view-btn flex items-center gap-1.5 text-sm">
                            <i class="fas fa-th-large"></i>
                            <span>Grid</span>
                        </button>
                    </div>

                    {{-- Search + Sort --}}
                    <div class="flex items-center gap-2 order-1 sm:order-2">
                        <div class="relative flex-1 sm:flex-none">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs sm:text-sm pointer-events-none"></i>
                            <input type="text" id="searchInput" placeholder="Cari dokumen..."
                                   class="toolbar-search pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        </div>
                        <select class="shrink-0 px-2 sm:px-4 py-2 border border-gray-200 rounded-lg text-xs sm:text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent bg-white">
                            <option>Nama (A-Z)</option>
                            <option>Tanggal (Terbaru)</option>
                            <option>Ukuran</option>
                        </select>
                    </div>

                </div>
            </div>

            {{-- ══════════════════════════════════════════════
                 LIST VIEW
            ═══════════════════════════════════════════════ --}}
            <div id="list-view" class="view-content">

                {{-- SUBFOLDERS --}}
                @if($subfolders->count() > 0)
                <div class="mb-6 sm:mb-8">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 sm:mb-3 px-1">Subfolder</h3>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        @foreach($subfolders as $index => $subfolder)
                        <a href="{{ route('document-folders.folder', $subfolder) }}"
                           class="list-item flex items-center gap-3 sm:gap-4 p-3 sm:p-4 {{ $index > 0 ? 'border-t border-gray-100' : '' }}"
                           data-name="{{ strtolower($subfolder->name) }}">

                            <div class="shrink-0 item-icon transition-transform">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-gradient-to-br from-yellow-400 to-amber-500 rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas fa-folder text-white text-sm sm:text-base"></i>
                                </div>
                            </div>

                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-gray-800 text-sm sm:text-base truncate">{{ $subfolder->name }}</h4>
                                <p class="text-xs text-gray-500 truncate">
                                    {{ $subfolder->files_count }} file
                                    @if($subfolder->children_count > 0)
                                        &bull; {{ $subfolder->children_count }} subfolder
                                    @endif
                                </p>
                            </div>

                            <div class="list-meta items-center gap-4 sm:gap-6 text-xs sm:text-sm text-gray-500">
                                <span>{{ $subfolder->created_at->format('d M Y') }}</span>
                                <span class="w-16 sm:w-20">—</span>
                            </div>

                            <div class="shrink-0">
                                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- FILES --}}
                @if($files->count() > 0)
                <div class="mb-6 sm:mb-8">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 sm:mb-3 px-1">File</h3>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        @foreach($files as $index => $file)
                        <div class="list-item flex items-center gap-3 sm:gap-4 p-3 sm:p-4 {{ $index > 0 ? 'border-t border-gray-100' : '' }}"
                             data-name="{{ strtolower($file->name) }}">

                            <div class="shrink-0 item-icon transition-transform">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <i class="fas {{ $file->file_icon }} text-base sm:text-lg"
                                       style="color: {{ $file->file_color_hex ?? '#6b7280' }}"></i>
                                </div>
                            </div>

                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-gray-800 text-sm sm:text-base truncate">{{ $file->name }}</h4>
                                <p class="text-xs text-gray-500">
                                    {{ strtoupper($file->file_type) }} &bull; {{ $file->formatted_size }}
                                </p>
                            </div>

                            <div class="list-meta items-center gap-4 sm:gap-6 text-xs sm:text-sm text-gray-500">
                                <span>{{ $file->created_at->format('d M Y') }}</span>
                                <span class="w-16 sm:w-20">{{ $file->formatted_size }}</span>
                            </div>

                            <div class="shrink-0 flex items-center gap-1 sm:gap-2">
                                @if(in_array($file->file_type, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp']))
                                <a href="{{ route('document-folders.preview', $file) }}" target="_blank"
                                   class="p-2 hover:bg-gray-100 rounded-lg transition" title="Preview">
                                    <i class="fas fa-eye text-gray-600 text-sm"></i>
                                </a>
                                @endif
                                <a href="{{ route('document-folders.download', $file) }}"
                                   class="p-2 hover:bg-orange-50 rounded-lg transition" title="Download">
                                    <i class="fas fa-download text-orange-600 text-sm"></i>
                                </a>
                            </div>

                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>{{-- /list-view --}}

            {{-- ══════════════════════════════════════════════
                 GRID VIEW
            ═══════════════════════════════════════════════ --}}
            <div id="grid-view" class="view-content hidden">

                {{-- SUBFOLDERS --}}
                @if($subfolders->count() > 0)
                <div class="mb-6 sm:mb-8">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 sm:mb-3 px-1">Subfolder</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">
                        @foreach($subfolders as $subfolder)
                        <a href="{{ route('document-folders.folder', $subfolder) }}"
                           class="grid-item bg-white rounded-xl border border-gray-200 p-3 sm:p-4 hover:border-orange-300"
                           data-name="{{ strtolower($subfolder->name) }}">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-yellow-400 to-amber-500 rounded-xl flex items-center justify-center shadow-sm mb-2 sm:mb-3">
                                    <i class="fas fa-folder text-white text-xl sm:text-2xl"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800 text-xs sm:text-sm mb-1">{{ $subfolder->name }}</h4>
                                <p class="text-xs text-gray-500">{{ $subfolder->files_count }} file</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- FILES --}}
                @if($files->count() > 0)
                <div class="mb-6 sm:mb-8">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 sm:mb-3 px-1">File</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">
                        @foreach($files as $file)
                        <div class="grid-item bg-white rounded-xl border border-gray-200 p-3 sm:p-4 hover:border-orange-300"
                             data-name="{{ strtolower($file->name) }}">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gray-100 rounded-xl flex items-center justify-center mb-2 sm:mb-3">
                                    <i class="fas {{ $file->file_icon }} text-2xl sm:text-3xl"
                                       style="color: {{ $file->file_color_hex ?? '#6b7280' }}"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800 text-xs sm:text-sm mb-0.5">{{ $file->name }}</h4>
                                <p class="text-xs text-gray-500 mb-2 sm:mb-3">
                                    {{ strtoupper($file->file_type) }} &bull; {{ $file->formatted_size }}
                                </p>
                                <div class="flex gap-1.5 sm:gap-2 w-full">
                                    @if(in_array($file->file_type, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ route('document-folders.preview', $file) }}" target="_blank"
                                       class="flex-1 py-1.5 bg-gray-100 hover:bg-gray-200 rounded-lg transition text-xs flex items-center justify-center">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @endif
                                    <a href="{{ route('document-folders.download', $file) }}"
                                       class="flex-1 py-1.5 bg-orange-500 hover:bg-orange-600 text-white rounded-lg transition text-xs flex items-center justify-center">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>{{-- /grid-view --}}

            {{-- ── EMPTY STATE ──────────────────────────────── --}}
            @if($subfolders->count() === 0 && $files->count() === 0)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 px-6 py-16 sm:p-20 text-center">
                <div class="w-16 h-16 sm:w-24 sm:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-5 sm:mb-6">
                    <i class="fas fa-folder-open text-gray-400 text-3xl sm:text-5xl"></i>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">Folder Kosong</h3>
                <p class="text-sm sm:text-base text-gray-600 max-w-md mx-auto mb-6">
                    Belum ada file atau subfolder dalam folder ini
                </p>
                <div class="flex gap-3 justify-center">
                    @if($folder->parent_id)
                        <a href="{{ route('document-folders.folder', $folder->parent) }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white rounded-xl text-sm sm:text-base font-semibold hover:from-orange-700 hover:to-red-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-arrow-left"></i>
                            Kembali ke {{ $folder->parent->name }}
                        </a>
                    @else
                        <a href="{{ route('document-folders.category', $folder->category->slug) }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white rounded-xl text-sm sm:text-base font-semibold hover:from-orange-700 hover:to-red-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-arrow-left"></i>
                            Kembali ke {{ $folder->category->name }}
                        </a>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<script>
// ── View Toggle ────────────────────────────────────────
function switchView(view) {
    const listView = document.getElementById('list-view');
    const gridView = document.getElementById('grid-view');
    const btnList  = document.getElementById('btn-list');
    const btnGrid  = document.getElementById('btn-grid');

    if (view === 'list') {
        listView.classList.remove('hidden');
        gridView.classList.add('hidden');
        btnList.classList.add('active');
        btnGrid.classList.remove('active');
    } else {
        listView.classList.add('hidden');
        gridView.classList.remove('hidden');
        btnList.classList.remove('active');
        btnGrid.classList.add('active');
    }
    localStorage.setItem('viewPreference', view);
}

// ── Search ─────────────────────────────────────────────
document.getElementById('searchInput')?.addEventListener('input', function (e) {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('[data-name]').forEach(item => {
        item.style.display = item.dataset.name.includes(term) ? '' : 'none';
    });
});

// ── Load saved preference ──────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const saved = localStorage.getItem('viewPreference');
    if (saved) switchView(saved);
});
</script>

@endsection