@extends('layouts.app')

@section('title', 'Program Studi')

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    .font-serif-custom { font-family: 'Merriweather', serif; }
    .font-sans-custom { font-family: 'Poppins', sans-serif; }
</style>
@endpush

@section('content')
<!-- Hero Section (Clean & Elegant) -->
<section class="relative bg-white pt-24 pb-16 lg:pt-32 lg:pb-24 border-b border-gray-200">
    <div class="container mx-auto px-4 text-center max-w-4xl relative z-10">
        <span class="text-red-600 font-semibold tracking-widest uppercase text-sm mb-4 block font-sans-custom">Fakultas Ekonomi & Bisnis UNSAP</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 mb-6 font-serif-custom leading-tight">
            Program Studi
        </h1>
        <p class="text-lg md:text-xl text-gray-600 font-sans-custom leading-relaxed">
            Menyelenggarakan pendidikan berkualitas untuk mencetak lulusan unggul dan profesional di bidang ekonomi dan bisnis.
        </p>
    </div>
    
    <!-- Subtle Background Pattern -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 32px 32px;"></div>
</section>

<!-- List Program Studi -->
<section class="py-20 bg-slate-50 font-sans-custom">
    <div class="container mx-auto px-4 max-w-7xl">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            @foreach($studyPrograms as $program)
                @php
                    // Adjust colors to be more subtle and professional
                    $accentColor = 'blue';
                    $btnHover = 'hover:bg-blue-700';
                    $bgHover = 'group-hover:text-blue-700';
                    $borderHover = 'group-hover:border-blue-600';
                    
                    if ($program->color_theme == 'green') {
                        $accentColor = 'emerald';
                        $btnHover = 'hover:bg-emerald-700';
                        $bgHover = 'group-hover:text-emerald-700';
                        $borderHover = 'group-hover:border-emerald-600';
                    }
                    if ($program->color_theme == 'purple') {
                        $accentColor = 'indigo';
                        $btnHover = 'hover:bg-indigo-700';
                        $bgHover = 'group-hover:text-indigo-700';
                        $borderHover = 'group-hover:border-indigo-600';
                    }
                @endphp
                
                <div class="bg-white rounded-xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group {{ $borderHover }}">
                    <!-- Card Image -->
                    <div class="h-56 relative overflow-hidden bg-gray-100">
                        @if($program->hero_image)
                            <img src="{{ $program->hero_image_url }}" alt="{{ $program->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <i class="fas fa-university text-5xl"></i>
                            </div>
                        @endif
                        
                        <!-- Accreditation Badge (Floating) -->
                        @if($program->accreditation_image)
                            <div class="absolute top-4 right-4 bg-white p-2 rounded shadow-md h-16 w-16 flex items-center justify-center">
                                <img src="{{ $program->accreditation_image_url }}" alt="Akreditasi" class="max-h-full max-w-full object-contain">
                            </div>
                        @elseif($program->accreditation)
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded shadow-sm text-sm font-bold text-gray-800">
                                Akreditasi: {{ $program->accreditation }}
                            </div>
                        @endif
                    </div>
                    
                    <!-- Card Content -->
                    <div class="p-8 flex flex-col flex-1">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 font-serif-custom transition-colors {{ $bgHover }}">
                            {{ $program->name }}
                        </h3>
                        
                        <div class="text-gray-600 mb-8 line-clamp-3 leading-relaxed text-sm flex-1">
                            @if($program->vision)
                                {{ strip_tags($program->vision) }}
                            @else
                                Menjadi program studi unggulan yang berkompeten dan berdaya saing tinggi dalam bidangnya.
                            @endif
                        </div>
                        
                        <a href="{{ route('study-programs.show', $program->slug) }}" class="inline-flex items-center justify-center w-full bg-gray-900 text-white font-medium py-3 px-6 rounded-lg transition-colors {{ $btnHover }}">
                            Lihat Detail Program
                            <i class="fas fa-arrow-right ml-2 text-sm"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection