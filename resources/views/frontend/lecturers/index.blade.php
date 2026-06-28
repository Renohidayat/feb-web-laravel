@extends('layouts.app')

@section('title', 'Daftar Pegawai - FEB UNSAP')
@section('meta_description', 'Dosen profesional FEB UNSAP Sumedang. Tenaga pendidik berpengalaman bidang Ekonomi & Bisnis Universitas Sebelas April!')


@section('content')
{{-- Hero Section --}}
<div class="relative bg-slate-900 text-white pt-12 pb-20 overflow-hidden border-b border-orange-500/20">
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] z-0"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <nav class="flex items-center text-xs font-semibold tracking-widest uppercase mb-12 font-poppins">
            <a href="{{ url('/') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2">
                <i class="fas fa-home text-orange-500"></i> Beranda
            </a>
            <span class="mx-3 text-slate-600">/</span>
            <span class="text-orange-500">Daftar Pegawai</span>
        </nav>

        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in-left"> 
                <span class="text-orange-500 font-bold tracking-widest uppercase text-xs mb-2 block font-poppins">Our Team</span>
                <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight font-poppins">
                    Tenaga Pengajar & <br>
                    <span class="text-orange-500">Staff Profesional</span>
                </h1>
                <div class="w-16 h-1 bg-orange-500 mb-8"></div>
                <p class="text-lg text-slate-300 font-light leading-relaxed max-w-xl">
                    Dukung perkembangan akademik Anda dengan bimbingan dari para dosen, pejabat struktural, dan staff profesional di FEB UNSAP.
                </p>

                {{-- STATISTIK --}}
                <div class="grid grid-cols-3 gap-4 mt-10">
                    <div class="bg-white/5 border border-white/10 p-5 rounded-lg hover:bg-white/10 transition-all">
                        <div class="text-3xl font-bold text-blue-400 mb-1">{{ $stats['dosen'] }}</div>
                        <div class="text-xs text-slate-400 uppercase tracking-wider font-poppins">Dosen</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 p-5 rounded-lg hover:bg-white/10 transition-all">
                        <div class="text-3xl font-bold text-orange-400 mb-1">{{ $stats['pejabat'] }}</div>
                        <div class="text-xs text-slate-400 uppercase tracking-wider font-poppins">Pejabat</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 p-5 rounded-lg hover:bg-white/10 transition-all">
                        <div class="text-3xl font-bold text-cyan-400 mb-1">{{ $stats['staff'] }}</div>
                        <div class="text-xs text-slate-400 uppercase tracking-wider font-poppins">Staff</div>
                    </div>
                </div>
            </div>

            <div class="hidden lg:flex justify-end relative">
                <div class="relative p-1 border border-white/10 rounded-lg bg-slate-800/30 backdrop-blur-sm">
                    <div class="w-full h-full border border-orange-500/20 rounded-lg p-8 bg-slate-900/50">
                        <i class="fas fa-users text-6xl text-orange-500/20 absolute -top-8 -right-8"></i>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-orange-500/10 border border-orange-500/30 flex items-center justify-center text-orange-500 rounded">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <span class="font-poppins font-semibold text-sm tracking-wider uppercase">Excellence Team</span>
                            </div>
                            <div class="h-px bg-gradient-to-r from-orange-500/50 to-transparent w-full"></div>
                            <p class="text-xs text-slate-400 leading-relaxed italic">
                                "Bersama membangun generasi unggul dan berdaya saing."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="bg-slate-50 py-16">
    <div class="container mx-auto px-6">
        
        {{-- SEARCH & FILTER --}}
        <div class="max-w-6xl mx-auto mb-12">
            <div class="bg-white rounded-lg p-6 border border-slate-200 shadow-sm">
                <form method="GET" action="{{ route('lecturers.index') }}" class="space-y-4">
                    {{-- Baris 1: Search & Tipe Pegawai --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Search --}}
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Cari nama, keahlian, atau posisi..." 
                                   class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm text-slate-900 placeholder-slate-400">
                            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        </div>

                        {{-- Tipe Pegawai --}}
                        <div class="relative">
                            <select name="employee_type" id="employeeTypeFilter" 
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm appearance-none text-slate-900 cursor-pointer"
                                    onchange="toggleFilterFields()">
                                <option value="">Semua Tipe Pegawai</option>
                                @foreach($employeeTypes as $key => $label)
                                    <option value="{{ $key }}" {{ request('employee_type') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                    </div>

                    {{-- Baris 2: Filter Spesifik (Dynamic) --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {{-- Filter untuk Dosen --}}
                        <div class="relative" id="studyProgramFilter" style="display: none;">
                            <select name="study_program" 
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm appearance-none text-slate-900 cursor-pointer">
                                <option value="">Semua Program Studi</option>
                                @foreach($studyPrograms as $program)
                                    <option value="{{ $program }}" {{ request('study_program') == $program ? 'selected' : '' }}>
                                        {{ $program }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>

                        {{-- Filter untuk Staff --}}
                        <div class="relative" id="staffCategoryFilter" style="display: none;">
                            <select name="staff_category" 
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm appearance-none text-slate-900 cursor-pointer">
                                <option value="">Semua Kategori Staff</option>
                                @foreach($staffCategories as $key => $label)
                                    <option value="{{ $key }}" {{ request('staff_category') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>

                        {{-- Filter untuk Pejabat --}}
                        <div class="relative" id="pejabatOriginFilter" style="display: none;">
                            <select name="pejabat_origin" 
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm appearance-none text-slate-900 cursor-pointer">
                                <option value="">Semua Asal Pejabat</option>
                                @foreach($pejabatOrigins as $key => $label)
                                    <option value="{{ $key }}" {{ request('pejabat_origin') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>

                        {{-- Status Kepegawaian (Semua Tipe) --}}
                        <div class="relative">
                            <select name="employment_status" 
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm appearance-none text-slate-900 cursor-pointer">
                                <option value="">Semua Status</option>
                                @foreach($employmentStatuses as $key => $label)
                                    <option value="{{ $key }}" {{ request('employment_status') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                    </div>

                    {{-- Tombol Action --}}
                    <div class="flex gap-3">
                        <button type="submit" 
                                class="flex-1 bg-slate-900 text-white font-semibold py-3 px-6 rounded-lg hover:bg-orange-600 transition-all text-sm uppercase tracking-wider">
                            <i class="fas fa-filter mr-2"></i> Terapkan Filter
                        </button>
                        <a href="{{ route('lecturers.index') }}" 
                           class="px-6 bg-slate-200 text-slate-600 hover:bg-red-100 hover:text-red-600 transition-colors rounded-lg flex items-center justify-center font-semibold" 
                           title="Reset Filter">
                            <i class="fas fa-redo-alt"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- INFO FILTER AKTIF --}}
        @if(request()->hasAny(['employee_type', 'staff_category', 'pejabat_origin', 'study_program', 'employment_status', 'search']))
        <div class="max-w-6xl mx-auto mb-8">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex items-center justify-between">
                <div class="flex items-center gap-3 text-blue-800">
                    <i class="fas fa-info-circle"></i>
                    <span class="text-sm font-medium">
                        Menampilkan <strong>{{ $lecturers->total() }}</strong> hasil dari filter yang diterapkan
                    </span>
                </div>
                <a href="{{ route('lecturers.index') }}" class="text-sm text-blue-700 hover:text-blue-900 font-semibold underline">
                    Reset Filter
                </a>
            </div>
        </div>
        @endif

        {{-- GRID PEGAWAI --}}
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($lecturers as $lecturer)
                    <a href="{{ route('lecturers.show', $lecturer->slug) }}" class="group block">
                        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 hover:border-slate-300">
                            
                            {{-- Photo Section --}}
                            <div class="relative h-72 overflow-hidden bg-slate-100">
                                @if($lecturer->photo_url)
                                    <img src="{{ $lecturer->photo_url }}"
                                         alt="{{ $lecturer->name }}"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                         onerror="this.src='{{ asset('images/default-lecturer.png') }}'">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-slate-100">
                                        <i class="fas fa-user text-6xl text-slate-300"></i>
                                    </div>
                                @endif
                                
                                {{-- Badge Tipe --}}
                                <div class="absolute top-3 left-3 z-10">
                                    @if($lecturer->isDosen())
                                        <span class="bg-blue-600 text-white text-[10px] font-bold px-3 py-1 rounded shadow-lg uppercase tracking-wider">
                                            Dosen
                                        </span>
                                    @elseif($lecturer->isPejabat())
                                        <span class="bg-orange-600 text-white text-[10px] font-bold px-3 py-1 rounded shadow-lg uppercase tracking-wider">
                                            Pejabat
                                        </span>
                                    @elseif($lecturer->isStaff())
                                        <span class="bg-cyan-600 text-white text-[10px] font-bold px-3 py-1 rounded shadow-lg uppercase tracking-wider">
                                            Staff
                                        </span>
                                    @endif
                                </div>

                                {{-- Badge Info Tambahan --}}
                                @if($lecturer->isDosen() && $lecturer->study_program)
                                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                        <span class="bg-white/90 backdrop-blur-sm text-blue-800 text-[9px] font-semibold px-2.5 py-1 rounded shadow">
                                            {{ Str::limit($lecturer->study_program, 20) }}
                                        </span>
                                    </div>
                                @elseif($lecturer->isStaff() && $lecturer->staff_category)
                                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                        <span class="bg-white/90 backdrop-blur-sm text-cyan-800 text-[9px] font-semibold px-2.5 py-1 rounded shadow">
                                            {{ Str::limit($lecturer->staff_category_name, 20) }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Info Section --}}
                            <div class="p-5 bg-white">
                                {{-- Nama --}}
                                <h3 class="font-bold text-slate-900 text-sm leading-tight mb-2 line-clamp-2 group-hover:text-orange-600 transition-colors font-poppins">
                                    @php
                                        $cleanName = preg_replace('/^S[1-3]\.?\s*/i', '', $lecturer->full_name);
                                    @endphp
                                    {{ $cleanName }}
                                </h3>
                                
                                {{-- NIDN/NIP --}}
                                <p class="text-slate-500 text-xs mb-3 font-medium">
                                    {{ $lecturer->id_label }}: {{ $lecturer->nidn ?? '-' }}
                                </p>

                                {{-- Divider --}}
                                <div class="h-px bg-slate-100 mb-3"></div>

                                {{-- Info Tambahan --}}
                                <div class="space-y-1.5">
                                    @if($lecturer->isDosen() && $lecturer->position)
                                        <p class="text-slate-600 text-xs font-medium flex items-start gap-2">
                                            <i class="fas fa-briefcase text-blue-500 text-[10px] mt-0.5"></i>
                                            <span class="line-clamp-1">{{ $lecturer->position }}</span>
                                        </p>
                                    @endif

                                    @if($lecturer->isPejabat() && $lecturer->structural_position)
                                        <p class="text-slate-600 text-xs font-medium flex items-start gap-2">
                                            <i class="fas fa-user-tie text-orange-500 text-[10px] mt-0.5"></i>
                                            <span class="line-clamp-1">{{ $lecturer->structural_position }}</span>
                                        </p>
                                    @endif

                                    @if($lecturer->isStaff() && $lecturer->structural_position)
                                        <p class="text-slate-600 text-xs font-medium flex items-start gap-2">
                                            <i class="fas fa-id-badge text-cyan-500 text-[10px] mt-0.5"></i>
                                            <span class="line-clamp-1">{{ $lecturer->structural_position }}</span>
                                        </p>
                                    @endif

                                    @if($lecturer->employment_status)
                                        <p class="text-slate-500 text-xs flex items-center gap-2">
                                            <i class="fas fa-circle text-[4px] {{ $lecturer->employment_status == 'Tetap' ? 'text-green-500' : 'text-yellow-500' }}"></i>
                                            {{ $lecturer->employment_status }}
                                        </p>
                                    @endif
                                </div>

                                {{-- View Detail Button --}}
                                <div class="mt-4 pt-3 border-t border-slate-100">
                                    <span class="text-xs text-orange-600 font-semibold flex items-center gap-2 group-hover:gap-3 transition-all">
                                        Lihat Profil <i class="fas fa-arrow-right text-[10px]"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-20 bg-white rounded-lg border border-slate-200">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-slate-100 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-search text-slate-400 text-2xl"></i>
                            </div>
                            <p class="text-slate-600 font-semibold mb-1">Data tidak ditemukan</p>
                            <p class="text-slate-500 text-sm">Coba ubah kata kunci atau filter pencarian Anda.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-16 flex justify-center">
            <div class="pagination-wrapper">
                {{ $lecturers->appends(request()->query())->links() }}
            </div>
        </div>

    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    
    .font-poppins { font-family: 'Poppins', sans-serif; }

    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .animate-fade-in-left { animation: fadeInLeft 0.8s ease-out forwards; }

    /* Pagination Styling */
    .pagination-wrapper nav {
        @apply flex flex-wrap justify-center gap-2;
    }
    .pagination-wrapper nav svg {
        width: 16px;
        display: inline;
    }
    .pagination-wrapper nav div:first-child {
        display: none;
    }
    .pagination-wrapper span, .pagination-wrapper a {
        @apply px-4 py-2 text-sm rounded-lg border border-slate-300 bg-white text-slate-700 transition-all hover:bg-slate-50 hover:border-slate-400 font-medium;
    }
    .pagination-wrapper .active span {
        @apply bg-orange-600 border-orange-600 text-white font-bold;
    }
    .pagination-wrapper a:hover {
        @apply bg-orange-50 border-orange-300 text-orange-700;
    }
</style>

<script>
    function toggleFilterFields() {
        const employeeType = document.getElementById('employeeTypeFilter').value;
        const studyProgramFilter = document.getElementById('studyProgramFilter');
        const staffCategoryFilter = document.getElementById('staffCategoryFilter');
        const pejabatOriginFilter = document.getElementById('pejabatOriginFilter');
        
        studyProgramFilter.style.display = 'none';
        staffCategoryFilter.style.display = 'none';
        pejabatOriginFilter.style.display = 'none';
        
        if (employeeType === 'dosen') {
            studyProgramFilter.style.display = 'block';
        } else if (employeeType === 'staff') {
            staffCategoryFilter.style.display = 'block';
        } else if (employeeType === 'pejabat') {
            pejabatOriginFilter.style.display = 'block';
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        toggleFilterFields();
    });
</script>
@endsection