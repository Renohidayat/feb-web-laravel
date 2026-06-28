@extends('layouts.app')

@section('title', $lecturer->name . ' - FEB UNSAP')
@section('meta')
<meta name="description" content="Profil {{ $lecturer->employee_type_name }} {{ $lecturer->name }} - Fakultas Ekonomi dan Bisnis Universitas Sebelas April Sumedang">
<meta property="og:type" content="profile">
<meta property="og:title" content="{{ $lecturer->name }} - FEB UNSAP">
<meta property="og:description" content="Lihat profil {{ $lecturer->employee_type_name }} {{ $lecturer->name }} di FEB UNSAP">
<meta property="og:image" content="{{ $lecturer->photo_url }}">
<meta property="og:url" content="{{ url()->current() }}">
@endsection

@section('content')
{{-- ================= HEADER SECTION ================= --}}
<div class="relative bg-slate-900 text-white pt-12 pb-20 overflow-hidden border-b border-orange-500/20">
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] z-0"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <nav class="flex items-center text-xs font-semibold tracking-widest uppercase mb-12 font-poppins">
            <a href="{{ url('/') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2">
                <i class="fas fa-home text-orange-500"></i> Beranda
            </a>
            <span class="mx-3 text-slate-600">/</span>
            <a href="{{ route('lecturers.index') }}" class="hover:text-white transition-colors">Daftar Pegawai</a>
            <span class="mx-3 text-slate-600">/</span>
            <span class="text-orange-500">{{ $lecturer->name }}</span>
        </nav>

        <div class="max-w-4xl">
            <span class="text-orange-500 font-bold tracking-widest uppercase text-xs mb-2 block font-poppins">
                {{ $lecturer->employee_type_name }}
            </span>
            <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight font-poppins animate-fade-in-left">
                Profil <span class="text-orange-500">{{ $lecturer->employee_type_name }}</span>
            </h1>
            <div class="w-16 h-1 bg-orange-500 mb-8"></div>
        </div>
    </div>
</div>

{{-- ================= MAIN CONTENT ================= --}}
<div class="bg-slate-50 py-16 relative z-20"> 
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            {{-- === SIDEBAR KIRI === --}}
            <div class="lg:col-span-4">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden sticky top-24 border border-slate-200">
                    <div class="relative group">
                        {{-- Badge Tipe Pegawai --}}
                        <div class="absolute top-4 left-4 z-20">
                            @if($lecturer->isDosen())
                                <span class="bg-blue-600 text-white text-[10px] font-bold px-3 py-1.5 rounded shadow-lg uppercase tracking-wider">
                                    Dosen
                                </span>
                            @elseif($lecturer->isPejabat())
                                <span class="bg-orange-600 text-white text-[10px] font-bold px-3 py-1.5 rounded shadow-lg uppercase tracking-wider">
                                    Pejabat Struktural
                                </span>
                            @elseif($lecturer->isStaff())
                                <span class="bg-cyan-600 text-white text-[10px] font-bold px-3 py-1.5 rounded shadow-lg uppercase tracking-wider">
                                    Staff
                                </span>
                            @endif
                        </div>

                        {{-- Badge Status --}}
                        <div class="absolute top-4 right-4 z-20 flex flex-col gap-2">
                            @if($lecturer->is_active)
                                <span class="bg-green-500 text-white text-[10px] font-bold px-3 py-1 rounded uppercase tracking-wider shadow-lg">
                                    <i class="fas fa-check-circle mr-1"></i> Aktif
                                </span>
                            @else
                                <span class="bg-red-500 text-white text-[10px] font-bold px-3 py-1 rounded uppercase tracking-wider shadow-lg">
                                    Non-Aktif
                                </span>
                            @endif
                            
                            @if($lecturer->employment_status)
                                <span class="bg-slate-600 text-white text-[10px] font-bold px-3 py-1 rounded uppercase tracking-wider shadow-lg">
                                    {{ $lecturer->employment_status }}
                                </span>
                            @endif
                        </div>

                        {{-- Foto Profil --}}
                        <div class="aspect-[3/4] overflow-hidden bg-slate-100">
                            <img 
                                src="{{ $lecturer->photo_url }}" 
                                alt="{{ $lecturer->name }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                onerror="this.src='{{ asset('images/default-lecturer.png') }}'"
                            >
                        </div>
                    </div>

                    <div class="p-6">
                        {{-- Nama --}}
                        <h2 class="text-2xl font-bold text-slate-900 mb-2 leading-tight font-poppins">
                            {{ $lecturer->name }}
                        </h2>
                        
                        {{-- Program Studi / Kategori Staff --}}
                        @if($lecturer->isDosen() && $lecturer->study_program)
                            <p class="text-orange-600 font-bold text-xs tracking-wider mb-6 uppercase border-b border-slate-100 pb-4">
                                {{ $lecturer->study_program }}
                            </p>
                        @elseif($lecturer->isStaff() && $lecturer->staff_category)
                            <p class="text-cyan-600 font-bold text-xs tracking-wider mb-6 uppercase border-b border-slate-100 pb-4">
                                {{ $lecturer->staff_category_name }}
                            </p>
                        @elseif($lecturer->isPejabat())
                            <p class="text-orange-600 font-bold text-xs tracking-wider mb-6 uppercase border-b border-slate-100 pb-4">
                                {{ $lecturer->pejabat_origin_name }}
                            </p>
                        @endif

                        <div class="space-y-4">
                            {{-- NIDN/NIP --}}
                            @if($lecturer->nidn)
                            <div class="flex items-start">
                                <div class="w-8 flex justify-center text-slate-400 mt-0.5"><i class="fas fa-id-card"></i></div>
                                <div>
                                    <p class="text-[9px] uppercase tracking-widest text-slate-400 font-bold">{{ $lecturer->id_label }}</p>
                                    <p class="text-slate-900 font-bold text-sm">{{ $lecturer->nidn }}</p>
                                </div>
                            </div>
                            @endif

                            {{-- Gelar Akademik (Dosen & Pejabat) --}}
                            @if($lecturer->canHaveEducationFields() && $lecturer->academic_degree)
                            <div class="flex items-start">
                                <div class="w-8 flex justify-center text-slate-400 mt-0.5"><i class="fas fa-graduation-cap"></i></div>
                                <div>
                                    <p class="text-[9px] uppercase tracking-widest text-slate-400 font-bold">Gelar Akademik</p>
                                    <p class="text-slate-900 font-bold text-sm">{{ $lecturer->academic_degree_label }}</p>
                                </div>
                            </div>
                            @endif

                            {{-- Jabatan Fungsional (Dosen) --}}
                            @if($lecturer->isDosen() && $lecturer->position)
                            <div class="flex items-start">
                                <div class="w-8 flex justify-center text-slate-400 mt-0.5"><i class="fas fa-briefcase"></i></div>
                                <div>
                                    <p class="text-[9px] uppercase tracking-widest text-slate-400 font-bold">Jabatan Fungsional</p>
                                    <p class="text-slate-900 font-bold text-sm">{{ $lecturer->position }}</p>
                                </div>
                            </div>
                            @endif

                            {{-- Jabatan Struktural (Semua Tipe) --}}
                            @if($lecturer->structural_position)
                            <div class="flex items-start">
                                <div class="w-8 flex justify-center text-slate-400 mt-0.5"><i class="fas fa-user-tie"></i></div>
                                <div>
                                    <p class="text-[9px] uppercase tracking-widest text-slate-400 font-bold">Jabatan Struktural</p>
                                    <p class="text-slate-900 font-bold text-sm">{{ $lecturer->structural_position }}</p>
                                </div>
                            </div>
                            @endif

                            {{-- Kontak --}}
                            <div class="pt-4 border-t border-slate-100 mt-4">
                                <p class="text-[10px] uppercase tracking-widest text-slate-900 font-black mb-3">Kontak</p>
                                
                                @if($lecturer->email)
                                <div class="flex items-center mb-3 group">
                                    <div class="w-8 flex justify-center text-orange-500"><i class="fas fa-envelope"></i></div>
                                    <a href="mailto:{{ $lecturer->email }}" class="text-slate-600 text-sm hover:text-orange-600 truncate transition-colors">
                                        {{ $lecturer->email }}
                                    </a>
                                </div>
                                @endif

                                @if($lecturer->phone)
                                <div class="flex items-center group">
                                    <div class="w-8 flex justify-center text-green-600"><i class="fab fa-whatsapp text-lg"></i></div>
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $lecturer->phone)) }}" target="_blank" class="text-slate-600 text-sm hover:text-green-600 transition-colors">
                                        {{ $lecturer->phone }}
                                    </a>
                                </div>
                                @endif
                            </div>

                            {{-- Identitas Digital (Hanya Dosen) --}}
                            @if($lecturer->isDosen() && ($lecturer->google_scholar_url || $lecturer->sinta_id || $lecturer->scopus_id || $lecturer->orcid))
                            <div class="pt-4 border-t border-slate-100 mt-4">
                                <p class="text-[10px] uppercase tracking-widest text-slate-900 font-black mb-3">Identitas Digital</p>
                                
                                @if($lecturer->google_scholar_url)
                                <div class="flex items-center mb-2">
                                    <div class="w-8 flex justify-center text-blue-600"><i class="fab fa-google"></i></div>
                                    <a href="{{ $lecturer->google_scholar_url }}" target="_blank" class="text-slate-600 text-xs hover:text-blue-600 transition-colors">
                                        Google Scholar
                                    </a>
                                </div>
                                @endif

                                @if($lecturer->sinta_id)
                                <div class="flex items-center mb-2">
                                    <div class="w-8 flex justify-center text-purple-600"><i class="fas fa-id-badge"></i></div>
                                    <a href="https://sinta.kemdikbud.go.id/authors/profile/{{ $lecturer->sinta_id }}" target="_blank" class="text-slate-600 text-xs hover:text-purple-600 transition-colors">
                                        SINTA: {{ $lecturer->sinta_id }}
                                    </a>
                                </div>
                                @endif

                                @if($lecturer->scopus_id)
                                <div class="flex items-center mb-2">
                                    <div class="w-8 flex justify-center text-orange-600"><i class="fas fa-graduation-cap"></i></div>
                                    <a href="https://www.scopus.com/authid/detail.uri?authorId={{ $lecturer->scopus_id }}" target="_blank" class="text-slate-600 text-xs hover:text-orange-600 transition-colors">
                                        Scopus: {{ $lecturer->scopus_id }}
                                    </a>
                                </div>
                                @endif

                                @if($lecturer->orcid)
                                <div class="flex items-center">
                                    <div class="w-8 flex justify-center text-green-600"><i class="fab fa-orcid"></i></div>
                                    <a href="https://orcid.org/{{ $lecturer->orcid }}" target="_blank" class="text-slate-600 text-xs hover:text-green-600 transition-colors">
                                        ORCID: {{ $lecturer->orcid }}
                                    </a>
                                </div>
                                @endif
                            </div>
                            @endif
                        </div>

                        <button onclick="shareProfile()" class="w-full mt-6 py-3 bg-slate-900 text-white rounded-lg font-bold text-[10px] uppercase tracking-widest hover:bg-orange-600 transition-all shadow-md flex items-center justify-center gap-2">
                            <i class="fas fa-share-alt"></i> Share Profile
                        </button>
                    </div>
                </div>
            </div>

            {{-- === KONTEN KANAN === --}}
            <div class="lg:col-span-8 space-y-8">
                
                {{-- Riwayat Pendidikan (Dosen & Pejabat) --}}
                @if($lecturer->canHaveEducationFields() && ($lecturer->education_s1 || $lecturer->education_s2 || $lecturer->education_s3 || $lecturer->education_history))
                <div class="bg-white rounded-lg shadow-lg p-8 md:p-10 border border-slate-200">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="w-10 h-10 bg-blue-100 text-blue-600 rounded flex items-center justify-center text-lg">
                            <i class="fas fa-graduation-cap"></i>
                        </span>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900 uppercase font-poppins">Riwayat Pendidikan</h3>
                    </div>
                    <div class="space-y-3">
                        @if($lecturer->education_s3)
                        <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                            <span class="text-xs font-bold text-orange-600 mt-1">S3</span>
                            <p class="text-slate-700 text-sm flex-1">{{ $lecturer->education_s3 }}</p>
                        </div>
                        @endif
                        
                        @if($lecturer->education_s2)
                        <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                            <span class="text-xs font-bold text-orange-600 mt-1">S2</span>
                            <p class="text-slate-700 text-sm flex-1">{{ $lecturer->education_s2 }}</p>
                        </div>
                        @endif
                        
                        @if($lecturer->education_s1)
                        <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                            <span class="text-xs font-bold text-orange-600 mt-1">S1</span>
                            <p class="text-slate-700 text-sm flex-1">{{ $lecturer->education_s1 }}</p>
                        </div>
                        @endif

                        @if($lecturer->education_history)
                        <div class="pt-2">
                            <p class="text-slate-600 text-sm leading-relaxed">{{ $lecturer->education_history }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Bidang Keahlian & Minat Riset (Hanya Dosen) --}}
                @if($lecturer->isDosen() && ($lecturer->expertise || $lecturer->research_interests))
                <div class="bg-white rounded-lg shadow-lg p-8 md:p-10 border border-slate-200">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="w-10 h-10 bg-orange-100 text-orange-600 rounded flex items-center justify-center text-lg">
                            <i class="fas fa-lightbulb"></i>
                        </span>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900 uppercase font-poppins">Bidang Keahlian</h3>
                    </div>
                    <p class="text-slate-600 leading-relaxed text-sm mb-4">
                        {{ $lecturer->expertise ?: 'Informasi keahlian belum ditambahkan.' }}
                    </p>

                    @if($lecturer->research_interests)
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <h4 class="text-sm font-bold text-slate-900 uppercase mb-3 flex items-center gap-2">
                            <i class="fas fa-flask text-purple-600"></i> Minat Riset
                        </h4>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            {{ $lecturer->research_interests }}
                        </p>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Pengalaman Akademik (Hanya Dosen) --}}
                @if($lecturer->isDosen() && ($lecturer->courses_taught || $lecturer->teaching_experience))
                <div class="bg-white rounded-lg shadow-lg p-8 border border-slate-200">
                    <h4 class="flex items-center gap-3 text-slate-900 font-bold uppercase tracking-wider mb-6 text-sm">
                        <i class="fas fa-chalkboard-teacher text-green-500"></i> Pengalaman Akademik
                    </h4>
                    
                    {{-- Mata Kuliah --}}
                    @if($lecturer->courses_taught)
                    <div class="mb-6">
                        <p class="text-xs font-bold text-slate-400 uppercase mb-3">Mata Kuliah yang Diampu</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach(explode(',', $lecturer->courses_taught) as $course)
                                @if(trim($course) != '')
                                <span class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded text-slate-700 text-sm font-medium hover:border-orange-300 transition-colors">
                                    {{ trim($course) }}
                                </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Pengalaman Mengajar --}}
                    @if($lecturer->teaching_experience)
                    <div class="pt-6 border-t border-slate-100">
                        <p class="text-xs font-bold text-slate-400 uppercase mb-3">Pengalaman Mengajar</p>
                        <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line">{{ $lecturer->teaching_experience }}</p>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Publikasi & Penelitian (Hanya Dosen) --}}
                @if($lecturer->isDosen() && (!empty($publications) || !empty($conferencePapers) || !empty($books)))
                <div class="bg-white rounded-lg shadow-lg p-8 md:p-10 border border-slate-200">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded flex items-center justify-center text-lg">
                            <i class="fas fa-book"></i>
                        </span>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900 uppercase font-poppins">Publikasi & Penelitian</h3>
                    </div>

                    {{-- Jurnal --}}
                    @if(!empty($publications))
                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-slate-900 uppercase mb-3 flex items-center gap-2">
                            <i class="fas fa-newspaper text-blue-600"></i> Publikasi Jurnal
                        </h4>
                        <ol class="list-decimal list-inside space-y-2">
                            @foreach($publications as $pub)
                            <li class="text-slate-600 text-sm leading-relaxed">{{ $pub }}</li>
                            @endforeach
                        </ol>
                    </div>
                    @endif

                    {{-- Prosiding --}}
                    @if(!empty($conferencePapers))
                    <div class="mb-6 pt-6 border-t border-slate-100">
                        <h4 class="text-sm font-bold text-slate-900 uppercase mb-3 flex items-center gap-2">
                            <i class="fas fa-file-alt text-green-600"></i> Prosiding Seminar/Konferensi
                        </h4>
                        <ol class="list-decimal list-inside space-y-2">
                            @foreach($conferencePapers as $paper)
                            <li class="text-slate-600 text-sm leading-relaxed">{{ $paper }}</li>
                            @endforeach
                        </ol>
                    </div>
                    @endif

                    {{-- Buku / HKI --}}
                    @if(!empty($books))
                    <div class="pt-6 border-t border-slate-100">
                        <h4 class="text-sm font-bold text-slate-900 uppercase mb-3 flex items-center gap-2">
                            <i class="fas fa-book-open text-orange-600"></i> Buku / HKI
                        </h4>
                        <ul class="list-disc list-inside space-y-2">
                            @foreach($books as $book)
                            <li class="text-slate-600 text-sm leading-relaxed">{{ $book }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Pengabdian Masyarakat (Hanya Dosen) --}}
                @if($lecturer->isDosen() && !empty($communityServices))
                <div class="bg-white rounded-lg shadow-lg p-8 md:p-10 border border-slate-200">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="w-10 h-10 bg-green-100 text-green-600 rounded flex items-center justify-center text-lg">
                            <i class="fas fa-hands-helping"></i>
                        </span>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900 uppercase font-poppins">Pengabdian Masyarakat</h3>
                    </div>
                    <ul class="space-y-3">
                        @foreach($communityServices as $service)
                        <li class="flex items-start gap-3">
                            <span class="w-2 h-2 bg-orange-500 rounded-full mt-2 flex-shrink-0"></span>
                            <p class="text-slate-600 text-sm leading-relaxed">{{ $service }}</p>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Sertifikasi & Penghargaan (Dosen & Pejabat) --}}
                @if(($lecturer->isDosen() || $lecturer->isPejabat()) && (!empty($certifications) || !empty($awards)))
                <div class="bg-white rounded-lg shadow-lg p-8 md:p-10 border border-slate-200">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="w-10 h-10 bg-yellow-100 text-yellow-600 rounded flex items-center justify-center text-lg">
                            <i class="fas fa-award"></i>
                        </span>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900 uppercase font-poppins">Sertifikasi & Penghargaan</h3>
                    </div>

                    @if(!empty($certifications))
                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-slate-900 uppercase mb-3 flex items-center gap-2">
                            <i class="fas fa-certificate text-blue-600"></i> Sertifikasi
                        </h4>
                        <ul class="space-y-2">
                            @foreach($certifications as $cert)
                            <li class="flex items-start gap-3">
                                <i class="fas fa-check text-green-500 mt-1"></i>
                                <p class="text-slate-600 text-sm">{{ $cert }}</p>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if(!empty($awards))
                    <div class="pt-6 border-t border-slate-100">
                        <h4 class="text-sm font-bold text-slate-900 uppercase mb-3 flex items-center gap-2">
                            <i class="fas fa-trophy text-yellow-600"></i> Penghargaan
                        </h4>
                        <ul class="space-y-2">
                            @foreach($awards as $award)
                            <li class="flex items-start gap-3">
                                <i class="fas fa-star text-yellow-500 mt-1"></i>
                                <p class="text-slate-600 text-sm">{{ $award }}</p>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Info Tambahan untuk Staff --}}
                @if($lecturer->isStaff())
                <div class="bg-white rounded-lg shadow-lg p-8 md:p-10 border border-slate-200">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="w-10 h-10 bg-cyan-100 text-cyan-600 rounded flex items-center justify-center text-lg">
                            <i class="fas fa-info-circle"></i>
                        </span>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900 uppercase font-poppins">Informasi Staff</h3>
                    </div>
                    
                    <div class="space-y-4">
                        @if($lecturer->staff_category)
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-2">Kategori</p>
                            <p class="text-slate-900 font-semibold">{{ $lecturer->staff_category_name }}</p>
                        </div>
                        @endif

                        @if($lecturer->structural_position)
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-2">Posisi</p>
                            <p class="text-slate-900 font-semibold">{{ $lecturer->structural_position }}</p>
                        </div>
                        @endif

                        @if($lecturer->employment_status)
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-2">Status Kepegawaian</p>
                            <p class="text-slate-900 font-semibold">{{ $lecturer->employment_status }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Footer Pegawai Terkait --}}
        @if(isset($relatedLecturers) && $relatedLecturers->count() > 0)
        <div class="mt-24 border-t border-slate-200 pt-10">
            <div class="flex items-end justify-between mb-10">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 uppercase font-poppins">
                        {{ $lecturer->isDosen() ? 'Dosen' : ($lecturer->isPejabat() ? 'Pejabat' : 'Staff') }} Terkait
                    </h2>
                    <p class="text-slate-400 text-sm mt-1">
                        @if($lecturer->isDosen() && $lecturer->study_program)
                            Program Studi {{ $lecturer->study_program }}
                        @elseif($lecturer->isStaff() && $lecturer->staff_category)
                            {{ $lecturer->staff_category_name }}
                        @else
                            {{ $lecturer->employee_type_name }}
                        @endif
                    </p>
                </div>
                <a href="{{ route('lecturers.index') }}" class="text-orange-600 font-bold uppercase text-[10px] tracking-widest hover:underline">
                    Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($relatedLecturers as $related)
                <a href="{{ route('lecturers.show', $related->slug ?? $related->id) }}" class="group block">
                    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 hover:border-slate-300">
                        <div class="relative h-64 overflow-hidden bg-slate-100">
                            <img src="{{ $related->photo_url }}" 
                                 alt="{{ $related->name }}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                 onerror="this.src='{{ asset('images/default-lecturer.png') }}'">
                            
                            {{-- Badge Tipe --}}
                            <div class="absolute top-3 left-3">
                                @if($related->isDosen())
                                    <span class="bg-blue-600 text-white text-[9px] font-bold px-2.5 py-1 rounded shadow uppercase">
                                        Dosen
                                    </span>
                                @elseif($related->isPejabat())
                                    <span class="bg-orange-600 text-white text-[9px] font-bold px-2.5 py-1 rounded shadow uppercase">
                                        Pejabat
                                    </span>
                                @elseif($related->isStaff())
                                    <span class="bg-cyan-600 text-white text-[9px] font-bold px-2.5 py-1 rounded shadow uppercase">
                                        Staff
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="px-4 py-4 bg-white">
                            <h3 class="font-bold text-slate-900 text-sm leading-tight group-hover:text-orange-600 transition-colors line-clamp-2 font-poppins">
                                {{ $related->name }}
                            </h3>
                            <p class="text-slate-500 text-xs mt-1">
                                {{ $related->position ?? $related->structural_position ?? $related->employee_type_name }}
                            </p>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    
    .font-poppins { font-family: 'Poppins', sans-serif; }
    
    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .animate-fade-in-left { animation: fadeInLeft 1s ease-out forwards; }
</style>

<script>
function shareProfile() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $lecturer->name }} - FEB UNSAP',
            text: 'Lihat profil {{ $lecturer->employee_type_name }} {{ $lecturer->name }}',
            url: window.location.href
        }).catch(() => {});
    } else {
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Link berhasil disalin!');
        });
    }
}
</script>
@endsection