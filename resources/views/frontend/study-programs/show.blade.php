@extends('layouts.app')

@section('title', $studyProgram->name)

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    .font-serif-custom { font-family: 'Merriweather', serif; }
    .font-sans-custom { font-family: 'Poppins', sans-serif; }
    
    /* Elegant Content Styling */
    .prose-elegant p { margin-bottom: 1.5rem; line-height: 1.8; color: #4b5563; }
    .prose-elegant ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1.5rem; color: #4b5563; }
    .prose-elegant ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1.5rem; color: #4b5563; }
    .prose-elegant li { margin-bottom: 0.5rem; line-height: 1.7; }
</style>
@endpush

@php
    // Theme color adjustments for a professional look
    $accentBase = 'gray'; // Default neutral
    if ($studyProgram->color_theme == 'blue') $accentBase = 'blue';
    if ($studyProgram->color_theme == 'green') $accentBase = 'emerald';
    if ($studyProgram->color_theme == 'purple') $accentBase = 'indigo';
@endphp

@section('content')

<!-- Hero Section -->
@if($studyProgram->hero_image)
<section class="relative bg-gray-900 pt-32 pb-24 lg:pt-40 lg:pb-32 border-b border-gray-800 bg-cover bg-center" style="background-image: url('{{ $studyProgram->hero_image_url }}');">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-gray-900/40"></div>
    
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="flex flex-col md:flex-row gap-8 items-center md:items-end justify-between">
            
            <div class="w-full md:w-2/3 text-center md:text-left">
                <span class="text-{{ $accentBase }}-400 font-semibold tracking-widest uppercase text-sm mb-4 block font-sans-custom drop-shadow-md">
                    Program Studi
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-6 font-serif-custom leading-tight drop-shadow-lg">
                    {{ $studyProgram->name }}
                </h1>
                
                @if($studyProgram->accreditation && !$studyProgram->accreditation_image)
                    <div class="inline-block bg-white/20 backdrop-blur-sm border border-white/30 px-4 py-2 rounded-lg text-white font-medium text-sm font-sans-custom">
                        Terakreditasi: <strong>{{ $studyProgram->accreditation }}</strong>
                    </div>
                @endif
            </div>

            <!-- Accreditation Image if available -->
            @if($studyProgram->accreditation_image)
            <div class="w-full md:w-1/3 flex justify-center md:justify-end">
                <div class="bg-white/95 backdrop-blur p-4 rounded-xl shadow-2xl border border-white/20 inline-block transform md:translate-y-12 cursor-pointer hover:scale-105 transition-transform" onclick="openAccreditationModal()">
                    <img src="{{ $studyProgram->accreditation_image_url }}" alt="Sertifikat Akreditasi" class="max-h-36 object-contain">
                    @if($studyProgram->accreditation)
                        <p class="text-center text-xs text-gray-600 mt-3 font-sans-custom font-bold uppercase tracking-wide">
                            {{ $studyProgram->accreditation }} <i class="fas fa-search-plus ml-1"></i>
                        </p>
                    @endif
                </div>
            </div>
            @endif
            
        </div>
    </div>
</section>
@else
<section class="relative bg-white pt-20 pb-12 lg:pt-28 lg:pb-20 border-b border-gray-200">
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="flex flex-col md:flex-row gap-8 items-center md:items-start justify-between">
            
            <div class="w-full md:w-2/3 text-center md:text-left">
                <span class="text-{{ $accentBase }}-600 font-semibold tracking-widest uppercase text-sm mb-4 block font-sans-custom">
                    Program Studi
                </span>
                <h1 class="text-3xl md:text-5xl font-black text-gray-900 mb-6 font-serif-custom leading-tight">
                    {{ $studyProgram->name }}
                </h1>
                
                @if($studyProgram->accreditation && !$studyProgram->accreditation_image)
                    <div class="inline-block bg-gray-100 px-4 py-2 rounded-lg text-gray-800 font-medium text-sm font-sans-custom">
                        Terakreditasi: <strong>{{ $studyProgram->accreditation }}</strong>
                    </div>
                @endif
            </div>

            <!-- Accreditation Image if available -->
            @if($studyProgram->accreditation_image)
            <div class="w-full md:w-1/3 flex justify-center md:justify-end">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 inline-block cursor-pointer hover:shadow-md transition-shadow" onclick="openAccreditationModal()">
                    <img src="{{ $studyProgram->accreditation_image_url }}" alt="Sertifikat Akreditasi" class="max-h-32 object-contain">
                    @if($studyProgram->accreditation)
                        <p class="text-center text-xs text-gray-500 mt-2 font-sans-custom font-medium uppercase tracking-wide flex items-center justify-center gap-1">
                            {{ $studyProgram->accreditation }} <i class="fas fa-search-plus"></i>
                        </p>
                    @endif
                </div>
            </div>
            @endif
            
        </div>
    </div>
</section>
@endif

<!-- Kaprodi Section (Clean Layout) -->
@if($studyProgram->head_name || $studyProgram->head_message)
<section class="py-16 lg:py-24 bg-slate-50 font-sans-custom">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex flex-col md:flex-row">
                
                @if($studyProgram->head_image)
                <div class="w-full md:w-1/3 bg-gray-100">
                    <img src="{{ $studyProgram->head_image_url }}" alt="{{ $studyProgram->head_name }}" class="w-full h-full object-cover min-h-[300px]">
                </div>
                @endif
                
                <div class="w-full {{ $studyProgram->head_image ? 'md:w-2/3' : '' }} p-8 md:p-12 flex flex-col justify-center">
                    <h2 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Sambutan Ketua Program Studi</h2>
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 font-serif-custom">{{ $studyProgram->head_name }}</h3>
                    
                    <div class="prose-elegant relative">
                        <i class="fas fa-quote-left absolute -top-4 -left-4 text-4xl text-gray-100 -z-10"></i>
                        {!! nl2br(e($studyProgram->head_message)) !!}
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>
@endif

<!-- Visi Misi Section (Minimalist Grid) -->
@if($studyProgram->vision || $studyProgram->mission || $studyProgram->goals)
<section class="py-16 lg:py-24 bg-white font-sans-custom">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 font-serif-custom">Visi, Misi & Tujuan</h2>
            <div class="h-1 w-16 bg-{{ $accentBase }}-600 mx-auto mt-6"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-12">
            <!-- Visi -->
            @if($studyProgram->vision)
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 font-serif-custom flex items-center">
                    <span class="w-10 h-10 rounded-full bg-{{ $accentBase }}-100 text-{{ $accentBase }}-600 flex items-center justify-center mr-4 text-sm">01</span>
                    Visi
                </h3>
                <div class="prose-elegant ml-14">
                    {!! nl2br(e($studyProgram->vision)) !!}
                </div>
            </div>
            @endif

            <!-- Misi -->
            @if($studyProgram->mission)
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 font-serif-custom flex items-center">
                    <span class="w-10 h-10 rounded-full bg-{{ $accentBase }}-100 text-{{ $accentBase }}-600 flex items-center justify-center mr-4 text-sm">02</span>
                    Misi
                </h3>
                <div class="prose-elegant ml-14">
                    {!! nl2br(e($studyProgram->mission)) !!}
                </div>
            </div>
            @endif
        </div>

        @if($studyProgram->goals)
        <div class="bg-slate-50 p-8 rounded-2xl border border-gray-100 shadow-sm mt-8">
            <h3 class="text-xl font-bold text-gray-900 mb-4 font-serif-custom flex items-center">
                <span class="w-10 h-10 rounded-full bg-{{ $accentBase }}-100 text-{{ $accentBase }}-600 flex items-center justify-center mr-4 text-sm">03</span>
                Tujuan
            </h3>
            <div class="prose-elegant ml-14">
                {!! nl2br(e($studyProgram->goals)) !!}
            </div>
        </div>
        @endif
    </div>
</section>
@endif

<!-- Profil Lulusan -->
@if($studyProgram->graduate_profile)
<section class="py-16 lg:py-24 bg-gray-900 text-white font-sans-custom">
    <div class="container mx-auto px-4 max-w-4xl text-center">
        <h2 class="text-3xl md:text-4xl font-bold font-serif-custom mb-6">Profil Lulusan</h2>
        <div class="h-1 w-16 bg-{{ $accentBase }}-500 mx-auto mt-6 mb-10"></div>
        
        <div class="text-gray-300 leading-relaxed text-lg mx-auto max-w-3xl">
            {!! nl2br(e($studyProgram->graduate_profile)) !!}
        </div>
    </div>
</section>
@endif

<!-- Kurikulum & Fasilitas -->
@if($studyProgram->curriculum_summary || $studyProgram->facilities)
<section class="py-16 lg:py-24 bg-slate-50 font-sans-custom">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            
            @if($studyProgram->curriculum_summary || $studyProgram->curriculum_file)
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 font-serif-custom">Kurikulum</h3>
                <div class="prose-elegant mb-8">
                    {!! nl2br(e($studyProgram->curriculum_summary)) !!}
                </div>
                
                @if($studyProgram->curriculum_file)
                <a href="{{ $studyProgram->curriculum_file_url }}" target="_blank" class="inline-flex items-center justify-center w-full md:w-auto bg-gray-900 hover:bg-gray-800 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                    <i class="fas fa-file-pdf mr-2"></i> Download Kurikulum
                </a>
                @endif
            </div>
            @endif
            
            @if($studyProgram->facilities)
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 font-serif-custom">Fasilitas Penunjang</h3>
                <div class="prose-elegant">
                    {!! nl2br(e($studyProgram->facilities)) !!}
                </div>
            </div>
            @endif
            
        </div>
    </div>
</section>
@endif

<!-- Daftar Dosen (Sesuai Gaya FEB) -->
@if($lecturers->count() > 0)
<section class="py-16 lg:py-24 bg-white font-sans-custom">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 font-serif-custom">Staf Pengajar</h2>
            <div class="h-1 w-16 bg-{{ $accentBase }}-600 mx-auto mt-6"></div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($lecturers as $lecturer)
                <div class="group flex flex-col text-center">
                    <div class="relative w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden bg-gray-100 border-4 border-gray-50 shadow-md group-hover:shadow-xl transition-all duration-300">
                        <img src="{{ $lecturer->photo_url }}" alt="{{ $lecturer->full_name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                    </div>
                    
                    <h3 class="font-bold text-gray-900 text-lg mb-1 leading-snug">{{ $lecturer->full_name }}</h3>
                    <p class="text-{{ $accentBase }}-600 text-sm font-medium mb-3">{{ $lecturer->expertise ?? 'Dosen Tetap' }}</p>
                    
                    <a href="{{ route('lecturers.show', $lecturer->slug) }}" class="text-sm font-semibold text-gray-500 hover:text-gray-900 transition-colors">
                        Lihat Profil &rarr;
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Modal Akreditasi Fullscreen -->
@if($studyProgram->accreditation_image)
<div id="accreditationModal" class="fixed inset-0 z-[99999] bg-black/90 hidden items-center justify-center opacity-0 transition-opacity duration-300 backdrop-blur-sm" onclick="closeAccreditationModal(event)">
    <button onclick="closeAccreditationModal(event)" class="absolute top-6 right-6 text-white hover:text-red-500 text-4xl focus:outline-none transition-colors z-50 p-2">
        &times;
    </button>
    <div class="relative w-full max-w-5xl h-full p-4 md:p-12 flex items-center justify-center" onclick="event.stopPropagation()">
        <img src="{{ $studyProgram->accreditation_image_url }}" alt="Sertifikat Akreditasi" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl border border-gray-700">
    </div>
</div>

@push('scripts')
<script>
    const modal = document.getElementById('accreditationModal');
    
    function openAccreditationModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        // Small delay to allow display:flex to apply before changing opacity for animation
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
        }, 10);
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
    }
    
    function closeAccreditationModal(e) {
        if(e) e.stopPropagation();
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = ''; // Restore scrolling
        }, 300);
    }

    // Close on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeAccreditationModal();
        }
    });
</script>
@endpush
@endif

@endsection
