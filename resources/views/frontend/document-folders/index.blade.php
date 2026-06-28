@extends('layouts.app')

@section('title', 'Pusat Dokumen - FEB Sebelas April')

@section('content')

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }
</style>

{{-- HERO SECTION --}}
<div class="relative bg-slate-900 text-white pt-6 pb-16 overflow-hidden border-b border-white/5">
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] z-0"></div>
    
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob z-0"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-cyan-700 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000 z-0"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        
        {{-- Breadcrumb --}}
        <nav class="w-full flex items-center text-sm font-medium mb-10">
            <a href="{{ url('/') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2 group">
                <i class="fas fa-home text-blue-500/80 group-hover:text-blue-500 transition-colors"></i> 
                <span class="group-hover:underline decoration-blue-500 decoration-2 underline-offset-4">Beranda</span>
            </a>
            
            <span class="mx-3 text-slate-600">/</span>
            
            <span class="text-blue-500 font-semibold cursor-default">Pusat Dokumen</span>
        </nav>

        <div class="grid md:grid-cols-2 gap-8 items-center">
            
            {{-- Left Content --}}
            <div class="text-left"> 
                <h1 class="text-4xl md:text-6xl font-extrabold mb-4 tracking-tight leading-tight uppercase">
                    Pusat <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-600">Dokumen</span>
                </h1>
                <div class="w-20 h-1.5 bg-blue-500 mb-6 rounded-full"></div>
                <p class="text-lg text-slate-300 font-light leading-relaxed max-w-lg">
                    Akses dokumen akademik, kurikulum, dan arsip program studi yang tersusun rapi dalam folder terstruktur berdasarkan kategori.
                </p>
            </div>

            {{-- Right Illustration --}}
            <div class="hidden md:block relative h-[280px] flex items-center justify-center perspective-1000">
                
                <div class="absolute w-56 h-56 bg-blue-500/10 rounded-full blur-[60px]"></div>

                <div class="relative w-72 bg-slate-800/40 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-2xl transform -rotate-y-6 hover:rotate-y-0 transition-transform duration-700">
                    <div class="bg-gradient-to-br from-slate-700/50 to-slate-800/50 h-32 rounded-xl mb-4 flex items-center justify-center border border-white/5 group">
                        <i class="fas fa-folder-tree text-5xl text-slate-500 group-hover:text-blue-500 transition-all duration-500 transform group-hover:scale-110"></i>
                    </div>

                    <div class="space-y-2">
                        <div class="h-2 bg-blue-500/40 rounded-full w-full"></div>
                        <div class="h-2 bg-slate-600/30 rounded-full w-3/4"></div>
                        <div class="h-2 bg-slate-600/30 rounded-full w-1/2"></div>
                    </div>
                </div>

                <div class="absolute -top-4 right-4 bg-slate-800/90 backdrop-blur-md border border-blue-500/30 p-4 rounded-2xl shadow-xl animate-bounce" style="animation-duration: 3s;">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-layer-group text-blue-500 text-2xl mb-1"></i>
                        <span class="text-xs font-bold text-white tracking-widest uppercase">Terstruktur</span>
                    </div>
                </div>

                <div class="absolute -bottom-4 left-4 bg-slate-800/90 backdrop-blur-md border border-cyan-500/30 p-3 rounded-xl shadow-xl animate-bounce" style="animation-duration: 5s;">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-cyan-500/20 flex items-center justify-center text-cyan-400">
                            <i class="fas fa-file-alt text-sm"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-200">PDF & DOCX Ready</p>
                    </div>
                </div>

            </div>
            
        </div>
    </div>
</div>

{{-- MAIN CONTENT --}}
<div class="bg-[#F8F9FA] py-12">
    <div class="container mx-auto px-4 md:px-6">
        <div class="max-w-6xl mx-auto">

            {{-- ALERTS --}}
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

            {{-- Section Title --}}
            <div class="text-center mb-10">
                <span class="text-blue-600 font-bold text-sm tracking-wider uppercase mb-2 block">Repository</span>
                <h2 class="text-3xl font-bold text-gray-800 mb-3">Kategori Dokumen</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">
                    Pilih kategori program studi untuk mengakses dokumen akademik yang Anda butuhkan
                </p>
            </div>

            {{-- CATEGORY CARDS --}}
            <div class="grid md:grid-cols-3 gap-6 mb-12">
                @forelse($categories as $category)
                <a href="{{ route('document-folders.category', $category->slug) }}" class="group relative bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200">
                    {{-- Top Border Gradient --}}
                    <div class="absolute top-0 left-0 w-full h-1 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-300" style="background: linear-gradient(to right, {{ $category->color }}, {{ $category->color }}dd);"></div>
                    
                    <div class="p-6">
                        {{-- Icon & Badge --}}
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center transition-all duration-300 shadow-sm" 
                                 style="background: {{ $category->color }}15; border: 1px solid {{ $category->color }}30;"
                                 onmouseover="this.style.background='{{ $category->color }}'; this.querySelector('i').style.color='white';"
                                 onmouseout="this.style.background='{{ $category->color }}15'; this.querySelector('i').style.color='{{ $category->color }}';">
                                <i class="fas {{ $category->icon }} text-2xl transition-colors" style="color: {{ $category->color }};"></i>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold" style="background: {{ $category->color }}10; color: {{ $category->color }}; border: 1px solid {{ $category->color }}20;">
                                {{ $category->public_folders_count + $category->public_files_count }} Item
                            </span>
                        </div>

                        {{-- Category Info --}}
                        <h3 class="text-xl font-bold text-gray-800 mb-2 transition-colors" 
                            style="transition: color 0.3s;"
                            onmouseover="this.style.color='{{ $category->color }}';"
                            onmouseout="this.style.color='#1f2937';">
                            {{ $category->name }}
                        </h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-4 line-clamp-2">
                            {{ $category->description }}
                        </p>

                        {{-- Stats --}}
                        <div class="grid grid-cols-2 gap-2 mb-3">
                            <div class="rounded-lg p-2.5 text-center border" style="background: {{ $category->color }}05; border-color: {{ $category->color }}15;">
                                <i class="fas fa-folder text-yellow-500 mb-1 text-sm"></i>
                                <div class="text-sm font-bold text-gray-800">{{ $category->public_folders_count }}</div>
                                <div class="text-[10px] text-gray-500 uppercase font-semibold">Folder</div>
                            </div>
                            <div class="rounded-lg p-2.5 text-center border" style="background: {{ $category->color }}05; border-color: {{ $category->color }}15;">
                                <i class="fas fa-file text-blue-500 mb-1 text-sm"></i>
                                <div class="text-sm font-bold text-gray-800">{{ $category->public_files_count }}</div>
                                <div class="text-[10px] text-gray-500 uppercase font-semibold">File</div>
                            </div>
                        </div>

                        {{-- Size Info --}}
                        @if($category->total_size > 0)
                        <div class="text-center py-2 rounded-lg border" style="background: {{ $category->color }}05; border-color: {{ $category->color }}15;">
                            <i class="fas fa-database text-xs me-1" style="color: {{ $category->color }};"></i>
                            <span class="text-xs font-semibold text-gray-600">
                                {{ number_format($category->total_size / 1024 / 1024, 1) }} MB
                            </span>
                        </div>
                        @endif
                    </div>

                    {{-- Footer --}}
                    <div class="px-6 py-3.5 border-t border-gray-100 flex justify-between items-center group-hover:border-gray-200 transition-colors" style="background: {{ $category->color }}03;">
                        <span class="text-sm font-semibold text-gray-700">Buka Kategori</span>
                        <i class="fas fa-arrow-right text-sm transform group-hover:translate-x-1 transition-transform" style="color: {{ $category->color }};"></i>
                    </div>
                </a>
                @empty
                {{-- Empty State --}}
                <div class="col-span-3">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12 text-center">
                        <div class="w-20 h-20 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-inbox text-3xl text-gray-400"></i>
                        </div>
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Kategori</h4>
                        <p class="text-gray-500 mb-0">Kategori dokumen akan segera tersedia</p>
                    </div>
                </div>
                @endforelse
            </div>

            {{-- Info Card --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="h-1 w-full bg-gradient-to-r from-blue-500 via-cyan-500 to-teal-500"></div>
                
                <div class="p-6 md:p-8">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-50 border border-blue-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Tentang Pusat Dokumen</h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                Pusat Dokumen menyediakan akses terorganisir ke berbagai dokumen akademik, kurikulum, dan arsip program studi. 
                                Semua dokumen tersusun dalam struktur folder hierarki untuk memudahkan pencarian dan akses.
                            </p>
                            
                            <div class="grid md:grid-cols-3 gap-4">
                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-100">
                                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-lock text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-gray-800">Aman & Terverifikasi</div>
                                        <div class="text-[10px] text-gray-500">Dokumen resmi</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-100">
                                    <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-download text-green-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-gray-800">Mudah Diunduh</div>
                                        <div class="text-[10px] text-gray-500">PDF & DOCX</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-100">
                                    <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-sync text-purple-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-gray-800">Selalu Update</div>
                                        <div class="text-[10px] text-gray-500">Terbaru</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection