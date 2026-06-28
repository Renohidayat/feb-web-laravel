@extends('layouts.app')

@section('title', 'Akademik - Fakultas Ekonomi dan Bisnis')

@section('content')

{{-- ========== HERO SECTION ========== --}}
<div class="relative bg-slate-900 text-white pt-5 pb-12 sm:pb-16 overflow-hidden border-b border-white/5">
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] z-0"></div>
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 sm:w-80 h-64 sm:h-80 bg-orange-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob z-0"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 sm:w-80 h-64 sm:h-80 bg-blue-700 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000 z-0"></div>

    <div class="container mx-auto px-4 sm:px-6 relative z-10">

        {{-- Breadcrumb --}}
        <nav class="flex items-center flex-wrap gap-1 text-xs sm:text-sm font-medium mb-6 sm:mb-10">
            <a href="{{ url('/') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-1.5 group">
                <i class="fas fa-home text-orange-500/80 group-hover:text-orange-500 transition-colors text-xs sm:text-sm"></i>
                <span class="group-hover:underline decoration-orange-500 decoration-2 underline-offset-4">Beranda</span>
            </a>
            <span class="mx-2 text-slate-600">/</span>
            <span class="text-orange-500 font-semibold cursor-default">Akademik</span>
        </nav>

        {{-- Hero Grid --}}
        <div class="grid md:grid-cols-2 gap-6 md:gap-8 items-center">

            {{-- Left: Text --}}
            <div class="text-left">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-3 sm:mb-4 tracking-tight leading-tight uppercase">
                    Akademik
                </h1>
                <div class="w-14 sm:w-20 h-1 sm:h-1.5 bg-orange-500 mb-4 sm:mb-6 rounded-full"></div>
                <p class="text-sm sm:text-base md:text-lg text-slate-300 font-light leading-relaxed max-w-lg">
                    Penyelenggaraan kegiatan akademik yang terintegrasi dalam pengembangan pendidikan, penelitian, dan pengabdian kepada masyarakat guna menghasilkan lulusan yang unggul dan berdaya saing.
                </p>
            </div>

            {{-- Right: Decorative Card — hidden on mobile --}}
            <div class="hidden md:block relative h-[280px] flex items-center justify-center perspective-1000">
                <div class="absolute w-56 h-56 bg-orange-500/10 rounded-full blur-[60px]"></div>
                <div class="relative w-72 bg-slate-800/40 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-2xl transform rotate-y-6 hover:rotate-y-0 transition-transform duration-700">
                    <div class="bg-gradient-to-br from-slate-700/50 to-slate-800/50 h-32 rounded-xl mb-4 flex items-center justify-center border border-white/5 group">
                        <i class="fas fa-bullseye text-5xl text-slate-500 group-hover:text-orange-500 transition-all duration-500 transform group-hover:scale-110"></i>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="h-1.5 bg-orange-500/60 rounded-full w-full"></div>
                        <div class="h-1.5 bg-orange-500/40 rounded-full w-5/6"></div>
                        <div class="h-1.5 bg-orange-500/20 rounded-full w-4/6"></div>
                    </div>
                </div>
                <div class="absolute -top-6 right-6 bg-slate-800/95 backdrop-blur-md border border-orange-500/30 p-4 rounded-2xl shadow-xl animate-float">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-orange-600 shadow-[0_0_15px_rgba(234,88,12,0.4)] flex items-center justify-center mb-1">
                            <i class="fas fa-rocket text-white text-lg"></i>
                        </div>
                        <span class="text-[9px] font-bold text-white tracking-widest uppercase text-center">Executing<br>Mission</span>
                    </div>
                </div>
                <div class="absolute -bottom-6 left-6 bg-slate-800/90 backdrop-blur-md border border-blue-500/30 p-3 rounded-xl shadow-xl animate-float animation-delay-2000">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400">
                            <i class="fas fa-lightbulb text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[9px] text-slate-400 uppercase leading-none mb-1 tracking-tighter">Value</p>
                            <p class="text-xs font-bold text-white leading-none tracking-tight">Inovasi & Integritas</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mobile-only: compact badge row --}}
            <div class="flex md:hidden items-center gap-3 mt-1">
                <div class="flex items-center gap-2 bg-slate-800/70 border border-orange-500/30 px-3 py-2 rounded-xl">
                    <div class="w-6 h-6 rounded-full bg-orange-600 flex items-center justify-center">
                        <i class="fas fa-rocket text-white text-[10px]"></i>
                    </div>
                    <span class="text-[10px] font-bold text-white tracking-wider uppercase">Executing Mission</span>
                </div>
                <div class="flex items-center gap-2 bg-slate-800/70 border border-blue-500/30 px-3 py-2 rounded-xl">
                    <div class="w-6 h-6 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400">
                        <i class="fas fa-lightbulb text-[10px]"></i>
                    </div>
                    <span class="text-[10px] font-bold text-white tracking-wider uppercase">Inovasi</span>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    @keyframes float {
        0%   { transform: translateY(0px); }
        50%  { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    .animate-float { animation: float 3s ease-in-out infinite; }
</style>

{{-- ========== MAIN CONTENT ========== --}}
<div class="bg-[#F8F9FA] min-h-screen py-10 sm:py-16">
    <div class="container mx-auto px-4 sm:px-6">

        @if($akademik)

            {{-- Mobile: stacked | lg: sidebar + main --}}
            <div class="flex flex-col lg:grid lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                {{-- ── Sidebar: Photo card ── --}}
                <div class="w-full lg:col-span-4">
                    <div class="lg:sticky lg:top-24" style="position: -webkit-sticky; position: sticky;">
                        <div class="relative bg-white p-2 rounded-2xl shadow-lg border border-gray-100 transform hover:-translate-y-1 transition-transform duration-300 group">
                            <div class="absolute top-3 left-3 w-full h-full bg-orange-500
                                rounded-2xl -z-10 transition-transform duration-500
                                group-hover:translate-x-1 group-hover:translate-y-1">
                            </div>

                            @if($akademik->photo_url)
                                <div class="relative overflow-hidden rounded-xl">
                                    <img src="{{ $akademik->photo_url }}"
                                         alt="Wakil Dekan 1"
                                         class="w-full h-auto object-contain">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                    <div class="absolute bottom-3 sm:bottom-4 left-3 sm:left-4 text-white">
                                        <p class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-orange-400 mb-0.5 sm:mb-1">
                                            Wakil Dekan 1 Bagian Akademik
                                        </p>
                                        <p class="font-semibold text-xs sm:text-sm">Fakultas Ekonomi & Bisnis</p>
                                    </div>
                                </div>
                            @else
                                <div class="bg-gradient-to-br from-orange-50 to-red-50 h-48 sm:h-64 rounded-xl flex items-center justify-center text-gray-400">
                                    <div class="text-center">
                                        <i class="fas fa-university text-5xl sm:text-6xl text-orange-300 mb-3"></i>
                                        <p class="text-xs sm:text-sm font-semibold text-orange-400">Fakultas Ekonomi & Bisnis</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ── Main Content Card ── --}}
                <div class="w-full lg:col-span-8">
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-5 sm:p-8 md:p-12 relative overflow-hidden group">

                        {{-- Decorative blobs --}}
                        <div class="absolute top-0 right-0 w-24 sm:w-32 h-24 sm:h-32 bg-orange-50 rounded-bl-full -mr-6 sm:-mr-8 -mt-6 sm:-mt-8 z-0"></div>
                        <i class="fas fa-quote-right absolute top-5 sm:top-8 right-5 sm:right-8 text-orange-100 text-5xl sm:text-7xl pointer-events-none z-0 group-hover:scale-110 transition-transform duration-700"></i>

                        <div class="relative z-10">

                            {{-- Badge --}}
                            <span class="inline-block py-1 px-3 rounded-full bg-orange-100 text-orange-600 text-[10px] sm:text-xs font-bold uppercase tracking-wider mb-3 sm:mb-4">
                                Rencana Strategis
                            </span>

                            {{-- Title --}}
                            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#1a1a2e] mb-6 sm:mb-8 leading-tight">
                                {{ $akademik->name ?? 'Pernyataan Visi & Misi' }}
                            </h2>

                            {{-- Article Content --}}
                            @if($akademik->content)
                                <article class="prose prose-sm sm:prose-base lg:prose-lg prose-slate max-w-none
                                                prose-headings:text-[#1a1a2e] prose-headings:font-bold
                                                prose-p:text-gray-600 prose-p:leading-relaxed prose-p:text-justify
                                                prose-li:marker:text-orange-500 prose-li:text-gray-600 prose-li:text-justify
                                                prose-strong:text-orange-600 prose-strong:font-bold
                                                prose-blockquote:border-l-orange-500 prose-blockquote:bg-orange-50 prose-blockquote:py-2 prose-blockquote:px-4
                                                prose-blockquote:not-italic prose-blockquote:text-gray-700 prose-blockquote:rounded-r-lg
                                                prose-blockquote:text-justify"
                                     style="text-align: justify;">
                                    {!! nl2br(e($akademik->content)) !!}
                                </article>
                            @else
                                <div class="flex flex-col items-center justify-center py-12 sm:py-16 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                                    <div class="w-14 sm:w-16 h-14 sm:h-16 bg-gray-200 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-file-alt text-gray-400 text-xl sm:text-2xl"></i>
                                    </div>
                                    <p class="text-sm sm:text-base text-gray-500 font-medium text-center px-4">
                                        Konten belum tersedia saat ini.
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- ── Stats / Info Cards ── --}}
                        <div class="grid grid-cols-3 gap-3 sm:gap-5 mt-8 sm:mt-10 pt-8 sm:pt-10 border-t border-gray-100">
                            <div class="text-center p-3 sm:p-4 rounded-lg bg-gray-50 hover:bg-orange-50 transition-colors duration-300 group">
                                <i class="fas fa-award text-xl sm:text-2xl text-[#1a1a2e] mb-2 sm:mb-3 group-hover:text-orange-500 transition-colors block"></i>
                                <h4 class="font-bold text-gray-800 text-xs sm:text-sm leading-tight">Akreditasi Unggul</h4>
                            </div>
                            <div class="text-center p-3 sm:p-4 rounded-lg bg-gray-50 hover:bg-orange-50 transition-colors duration-300 group">
                                <i class="fas fa-globe-asia text-xl sm:text-2xl text-[#1a1a2e] mb-2 sm:mb-3 group-hover:text-orange-500 transition-colors block"></i>
                                <h4 class="font-bold text-gray-800 text-xs sm:text-sm leading-tight">Sinergi Akademik</h4>
                            </div>
                            <div class="text-center p-3 sm:p-4 rounded-lg bg-gray-50 hover:bg-orange-50 transition-colors duration-300 group">
                                <i class="fas fa-users text-xl sm:text-2xl text-[#1a1a2e] mb-2 sm:mb-3 group-hover:text-orange-500 transition-colors block"></i>
                                <h4 class="font-bold text-gray-800 text-xs sm:text-sm leading-tight">Berbasis Karakter</h4>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        @else

            {{-- ── Empty State ── --}}
            <div class="max-w-sm sm:max-w-lg mx-auto text-center py-16 sm:py-20">
                <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-100">
                    <img src="https://illustrations.popsy.co/amber/surveillance.svg"
                         alt="No Data"
                         class="h-32 sm:h-40 mx-auto mb-5 sm:mb-6 opacity-80">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2">Data Belum Tersedia</h3>
                    <p class="text-sm sm:text-base text-gray-500 mb-5 sm:mb-6">
                        Informasi Visi & Misi sedang dalam proses pembaruan oleh administrator.
                    </p>
                    <a href="{{ url('/') }}"
                       class="inline-flex items-center px-5 sm:px-6 py-2.5 sm:py-3 bg-[#1a1a2e] text-white text-sm sm:text-base rounded-lg hover:bg-orange-600 transition-colors">
                        <i class="fas fa-arrow-left mr-2 text-xs sm:text-sm"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>

        @endif

    </div>
</div>

@endsection