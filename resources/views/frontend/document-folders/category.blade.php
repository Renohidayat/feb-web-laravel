@extends('layouts.app')

@section('title', $category->name . ' - Dokumen')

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
    .grid-item {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .grid-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }

    /* ── Toolbar responsive ──────────────────────── */
    .toolbar-search {
        width: 100%;
    }
    @media (min-width: 640px) {
        .toolbar-search { width: 16rem; }
    }

    /* ── Hero: tighten on small screens ─────────── */
    @media (max-width: 639px) {
        .hero-title    { font-size: 2.4rem !important; line-height: 1.15 !important; }
        .hero-stats    { grid-template-columns: 1fr 1fr; gap: 0.75rem; }
        .hero-stat-card{ padding: 0.85rem; }
        .hero-stat-num { font-size: 1.75rem !important; }
        .hero-breadcrumb{ font-size: 0.7rem; }
    }

    /* ── List view: collapse meta on xs ─────────── */
    .list-meta { display: none; }
    @media (min-width: 768px) { .list-meta { display: flex; } }

    /* ── File action buttons: always show on mobile ── */
    .file-actions { display: flex; }

    /* ── Prevent text overflow inside grid cards ── */
    .grid-item h4 {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        width: 100%;
    }

    /* ── Bottom safe-area for iOS ──────────────── */
    .pb-safe { padding-bottom: env(safe-area-inset-bottom, 1rem); }
</style>

{{-- ═══════════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════════════ --}}
<div class="relative bg-slate-900 text-white pt-5 pb-16 sm:pb-20 overflow-hidden border-b border-white/5">

    {{-- Background blobs --}}
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] z-0"></div>
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-orange-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob z-0"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-red-700 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000 z-0"></div>

    <div class="container mx-auto px-4 sm:px-6 relative z-10">

        {{-- Breadcrumb --}}
        <nav class="hero-breadcrumb w-full flex flex-wrap items-center gap-y-1 text-xs sm:text-sm font-medium mb-8 sm:mb-12">
            <a href="{{ url('/') }}"
               class="text-slate-400 hover:text-white transition-colors flex items-center gap-1.5 group shrink-0">
                <i class="fas fa-home text-orange-500/80 group-hover:text-orange-500 transition-colors text-xs"></i>
                <span class="group-hover:underline decoration-orange-500 decoration-2 underline-offset-4">Beranda</span>
            </a>
            <span class="mx-2 text-slate-600">/</span>
            <a href="{{ route('document-folders.index') }}"
               class="text-slate-400 hover:text-white transition-colors group shrink-0">
                <span class="group-hover:underline decoration-orange-500 decoration-2 underline-offset-4">Pusat Dokumen</span>
            </a>
            <span class="mx-2 text-slate-600">/</span>
            <span class="text-orange-500 font-semibold cursor-default uppercase tracking-wider text-[10px] sm:text-xs">
                {{ $category->name }}
            </span>
        </nav>

        {{-- Header Content --}}
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">

            {{-- Left column --}}
            <div>
                <h1 class="hero-title text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold mb-5 tracking-tight leading-tight uppercase">
                    {{ $category->name }} <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-orange-600">Dokumen</span>
                </h1>
                <div class="w-16 sm:w-20 h-1.5 bg-orange-500 mb-6 sm:mb-8 rounded-full"></div>

                <p class="text-sm sm:text-lg text-slate-300 font-light leading-relaxed max-w-xl mb-6 sm:mb-8">
                    {{ $category->description }}
                </p>

                {{-- Stats --}}
                <div class="hero-stats grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="hero-stat-card bg-white/10 backdrop-blur-md border border-white/20 rounded-xl sm:rounded-2xl p-4 sm:p-5">
                        <div class="flex items-center gap-2 sm:gap-3 text-white">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-yellow-400 to-amber-500 rounded-lg sm:rounded-xl flex items-center justify-center shadow-lg shrink-0">
                                <i class="fas fa-folder text-lg sm:text-2xl"></i>
                            </div>
                            <div>
                                <div class="hero-stat-num text-2xl sm:text-3xl font-bold">{{ $folders->count() }}</div>
                                <div class="text-xs sm:text-sm opacity-90">Folder</div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-stat-card bg-white/10 backdrop-blur-md border border-white/20 rounded-xl sm:rounded-2xl p-4 sm:p-5">
                        <div class="flex items-center gap-2 sm:gap-3 text-white">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg sm:rounded-xl flex items-center justify-center shadow-lg shrink-0">
                                <i class="fas fa-file text-lg sm:text-2xl"></i>
                            </div>
                            <div>
                                <div class="hero-stat-num text-2xl sm:text-3xl font-bold">{{ $files->count() }}</div>
                                <div class="text-xs sm:text-sm opacity-90">File</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right decorative column (hidden on mobile) --}}
            <div class="hidden lg:flex justify-center relative">
                <div class="absolute w-64 h-64 bg-orange-500/10 rounded-full blur-[80px]"></div>
                <div class="relative w-72 h-72 bg-white/5 backdrop-blur-xl border border-white/10 rounded-[3rem] shadow-2xl flex items-center justify-center transform -rotate-3 hover:rotate-0 transition-all duration-700 group">
                    <i class="fas {{ $category->icon }} text-8xl text-slate-700 group-hover:text-orange-500 transition-all duration-500 transform group-hover:scale-110"></i>
                    <div class="absolute -top-6 -right-6 bg-slate-800 border border-orange-500/50 p-5 rounded-2xl shadow-xl animate-bounce" style="animation-duration:4s">
                        <i class="fas fa-folder-tree text-orange-500 text-3xl"></i>
                    </div>
                    <div class="absolute -bottom-6 -left-6 bg-slate-800 border border-blue-500/30 p-4 rounded-2xl shadow-xl animate-pulse">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 text-xs">
                                <i class="fas fa-check-double"></i>
                            </div>
                            <span class="text-[10px] font-bold text-white uppercase tracking-tighter">Verified Data</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>{{-- /grid --}}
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

                {{-- Row 1 on mobile: search (full width) --}}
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

                {{-- FOLDERS --}}
                @if($folders->count() > 0)
                <div class="mb-6 sm:mb-8">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 sm:mb-3 px-1">Folder</h3>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        @foreach($folders as $index => $folder)
                        <a href="{{ route('document-folders.folder', $folder) }}"
                           class="list-item flex items-center gap-3 sm:gap-4 p-3 sm:p-4 {{ $index > 0 ? 'border-t border-gray-100' : '' }}"
                           data-name="{{ strtolower($folder->name) }}">

                            {{-- Icon --}}
                            <div class="shrink-0 item-icon transition-transform">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-gradient-to-br from-yellow-400 to-amber-500 rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas fa-folder text-white text-sm sm:text-base"></i>
                                </div>
                            </div>

                            {{-- Name & Info --}}
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-gray-800 text-sm sm:text-base truncate">{{ $folder->name }}</h4>
                                <p class="text-xs text-gray-500 truncate">
                                    {{ $folder->files_count }} file
                                    @if($folder->children_count > 0)
                                        &bull; {{ $folder->children_count }} subfolder
                                    @endif
                                </p>
                            </div>

                            {{-- Meta (hidden on mobile) --}}
                            <div class="list-meta items-center gap-4 sm:gap-6 text-xs sm:text-sm text-gray-500">
                                <span>{{ $folder->created_at->format('d M Y') }}</span>
                                <span class="w-16 sm:w-20">—</span>
                            </div>

                            {{-- Chevron --}}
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

                            {{-- Icon --}}
                            <div class="shrink-0 item-icon transition-transform">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <i class="fas {{ $file->file_icon }} text-base sm:text-lg"
                                       style="color: {{ $file->file_color_hex ?? '#6b7280' }}"></i>
                                </div>
                            </div>

                            {{-- Name & Info --}}
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-gray-800 text-sm sm:text-base truncate">{{ $file->name }}</h4>
                                <p class="text-xs text-gray-500">
                                    {{ strtoupper($file->file_type) }} &bull; {{ $file->formatted_size }}
                                </p>
                            </div>

                            {{-- Meta (hidden on mobile) --}}
                            <div class="list-meta items-center gap-4 sm:gap-6 text-xs sm:text-sm text-gray-500">
                                <span>{{ $file->created_at->format('d M Y') }}</span>
                                <span class="w-16 sm:w-20">{{ $file->formatted_size }}</span>
                            </div>

                            {{-- Actions --}}
                            <div class="file-actions shrink-0 items-center gap-1 sm:gap-2">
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

                {{-- FOLDERS --}}
                @if($folders->count() > 0)
                <div class="mb-6 sm:mb-8">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 sm:mb-3 px-1">Folder</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">
                        @foreach($folders as $folder)
                        <a href="{{ route('document-folders.folder', $folder) }}"
                           class="grid-item bg-white rounded-xl border border-gray-200 p-3 sm:p-4 hover:border-orange-300"
                           data-name="{{ strtolower($folder->name) }}">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-yellow-400 to-amber-500 rounded-xl flex items-center justify-center shadow-sm mb-2 sm:mb-3">
                                    <i class="fas fa-folder text-white text-xl sm:text-2xl"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800 text-xs sm:text-sm mb-1">{{ $folder->name }}</h4>
                                <p class="text-xs text-gray-500">{{ $folder->files_count }} file</p>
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
            @if($folders->count() === 0 && $files->count() === 0)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 px-6 py-16 sm:p-20 text-center">
                <div class="w-16 h-16 sm:w-24 sm:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-5 sm:mb-6">
                    <i class="fas fa-folder-open text-gray-400 text-3xl sm:text-5xl"></i>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">Belum Ada Dokumen</h3>
                <p class="text-sm sm:text-base text-gray-600 max-w-md mx-auto mb-6">
                    Dokumen untuk kategori ini akan segera tersedia
                </p>
                <a href="{{ route('document-folders.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white rounded-xl text-sm sm:text-base font-semibold hover:from-orange-700 hover:to-red-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Pusat Dokumen
                </a>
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
    const term  = e.target.value.toLowerCase();
    // Search in both views simultaneously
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