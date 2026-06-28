@extends('layouts.app')

@section('title', 'Ajukan Surat - ' . $template->title)

@section('styles')
<style>
    .student-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 2px solid #dee2e6;
        border-radius: 12px;
        transition: all 0.3s;
    }
    .student-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #0d6efd;
    }
    .student-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        color: white;
        border-radius: 10px 10px 0 0;
        padding: 14px 18px;
        font-weight: bold;
    }
    .remove-student-btn {
        transition: all 0.2s;
    }
    .remove-student-btn:hover {
        transform: scale(1.1) rotate(90deg);
    }
    .add-student-btn {
        border: 2px dashed #0d6efd;
        background: #f8f9ff;
        transition: all 0.3s;
    }
    .add-student-btn:hover {
        background: #e7f1ff;
        border-style: solid;
    }
</style>
@endsection

@section('content')

{{-- ============================================ --}}
{{--          HERO BANNER                        --}}
{{-- ============================================ --}}
<div class="relative bg-slate-900 text-white pt-10 pb-10 overflow-hidden border-b border-white/5 font-poppins">
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] z-0"></div>
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-orange-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob z-0"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-700 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000 z-0"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        {{-- Breadcrumb --}}
        <nav class="w-full flex items-center text-sm font-medium mb-10">
            <a href="{{ url('/') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2 group">
                <i class="fas fa-home text-orange-500/80 group-hover:text-orange-500 transition-colors"></i> 
                <span class="group-hover:underline decoration-orange-500 decoration-2 underline-offset-4">Beranda</span>
            </a>
            <span class="mx-3 text-slate-600">/</span>
            <a href="{{ route('letters.index') }}" class="text-slate-400 hover:text-white transition-colors group">
                <span class="group-hover:underline decoration-orange-500 decoration-2 underline-offset-4">Pengajuan Surat</span>
            </a>
            <span class="mx-3 text-slate-600">/</span>
            <span class="text-orange-500 font-semibold cursor-default">{{ $template->title }}</span>
        </nav>

        {{-- Header Content --}}
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <div class="text-left animate-fade-in-left"> 
                <h1 class="text-4xl md:text-6xl font-extrabold mb-4 tracking-tight leading-tight uppercase">
                    Form <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-orange-600">Pengajuan</span>
                </h1>
                <div class="w-20 h-1.5 bg-orange-500 mb-6 rounded-full"></div>
                <p class="text-lg text-slate-300 font-light leading-relaxed max-w-lg">
                    {{ $template->title }}
                </p>
                @if($template->description)
                <p class="text-sm text-slate-400 mt-2">
                    {{ $template->description }}
                </p>
                @endif
            </div>

            {{-- 3D Visual Element --}}
            <div class="hidden md:block relative h-[280px] flex items-center justify-center perspective-1000">
                <div class="absolute w-56 h-56 bg-orange-500/10 rounded-full blur-[60px]"></div>
                <div class="relative w-72 bg-slate-800/40 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-2xl transform rotate-y-6 transition-transform duration-700 hover:rotate-y-0">
                    <div class="bg-gradient-to-br from-slate-700/50 to-slate-800/50 h-32 rounded-xl mb-4 flex items-center justify-center border border-white/5 group">
                        <i class="fas fa-edit text-5xl text-slate-500 group-hover:text-orange-500 transition-all duration-500"></i>
                    </div>
                    <div class="space-y-3 px-2">
                        <div class="h-2 bg-orange-500/40 rounded-full w-3/4 mx-auto"></div>
                        <div class="h-2 bg-slate-600/30 rounded-full w-1/2 mx-auto"></div>
                    </div>
                </div>
                <div class="absolute -top-4 right-8 bg-slate-800/95 backdrop-blur-md border border-orange-500/30 p-3 rounded-2xl shadow-xl animate-bounce" style="animation-duration: 3s;">
                    <i class="fas fa-pencil-alt text-orange-500 text-xl"></i>
                </div>
                <div class="absolute -bottom-4 left-8 bg-slate-800/90 backdrop-blur-md border border-blue-500/30 p-3 rounded-xl shadow-xl animate-bounce" style="animation-duration: 4s;">
                    <div class="flex items-center gap-2 font-bold text-xs text-white">
                        <i class="fas fa-paper-plane text-blue-400"></i> Submit Digital
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{--          MAIN CONTENT                       --}}
{{-- ============================================ --}}
<div class="bg-slate-50 font-poppins text-slate-800 py-8">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 mt-4 relative z-20">

        {{-- Info Alert --}}
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 flex items-start gap-3">
            <div class="p-2 bg-blue-100 rounded-lg text-blue-600 flex-shrink-0">
                <i class="fas fa-info-circle"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-blue-900 text-sm mb-1">Petunjuk Pengisian</h4>
                <ul class="text-xs text-blue-700 space-y-1">
                    <li>• Isi semua field yang bertanda bintang (*) dengan lengkap</li>
                    <li>• Untuk surat kelompok, klik "Tambah Anggota" untuk menambah data mahasiswa</li>
                    <li>• Pastikan data yang diisi sudah benar sebelum submit</li>
                    <li>• Surat akan diproses dalam 1-3 hari kerja</li>
                </ul>
            </div>
        </div>

        {{-- FORM CARD --}}
        <div class="bg-white border border-slate-200 rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-edit"></i>
                    Form Pengajuan Surat
                </h2>
            </div>

            <form action="{{ route('letters.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <input type="hidden" name="letter_template_id" value="{{ $template->id }}">
                
                {{-- Flash Errors --}}
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-exclamation-triangle text-red-600 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-red-800 text-sm mb-2">Terjadi Kesalahan:</h4>
                            <ul class="text-sm text-red-700 space-y-1 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif
                
                {{-- Dynamic Form Fields --}}
                <div class="space-y-6">
                    @if(is_array($template->form_fields) && count($template->form_fields) > 0)
                        @foreach($template->form_fields as $index => $field)
                        <div>
                            @php
                                $fieldType = $field['type'] ?? 'text';
                                $fieldName = 'form_data[' . ($field['label'] ?? 'field_' . $index) . ']';
                                $fieldNameClean = $field['label'] ?? 'field_' . $index;
                                $isRequired = ($field['required'] ?? false) ? 'required' : '';
                                $oldValue = old('form_data.' . $fieldNameClean);
                            @endphp

                            {{-- SPECIAL CASE: Students Input --}}
                            @if($fieldType === 'students')
                                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-5 mb-4">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <label class="block text-base font-bold text-slate-800 mb-1 flex items-center gap-2">
                                                <i class="fas fa-users text-blue-600"></i>
                                                {{ $field['label'] ?? 'Daftar Anggota Kelompok' }}
                                                @if($field['required'] ?? false)
                                                <span class="text-red-500 text-lg">*</span>
                                                @endif
                                            </label>
                                            <p class="text-xs text-slate-600">
                                                Tambahkan data semua anggota kelompok yang ikut observasi/magang
                                            </p>
                                        </div>
                                        <span class="badge bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-bold" id="studentCount">
                                            0 Mahasiswa
                                        </span>
                                    </div>

                                    {{-- Students Container --}}
                                    <div id="studentsContainer" class="space-y-4 mb-4">
                                        {{-- Students will be added here dynamically --}}
                                    </div>

                                    {{-- Add Student Button --}}
                                    <button type="button" onclick="addStudent()" 
                                            class="add-student-btn w-full py-4 rounded-lg text-blue-700 font-bold hover:text-blue-800 transition flex items-center justify-center gap-2">
                                        <i class="fas fa-plus-circle text-xl"></i>
                                        <span>Tambah Anggota Kelompok</span>
                                    </button>
                                </div>

                            @else
                                {{-- REGULAR FIELDS --}}
                                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide text-xs">
                                    {{ $field['label'] ?? 'Field ' . ($index + 1) }}
                                    @if($field['required'] ?? false)
                                    <span class="text-red-500 text-base">*</span>
                                    @endif
                                </label>
                                
                                @switch($fieldType)
                                    @case('text')
                                        <input type="text" 
                                               name="{{ $fieldName }}" 
                                               value="{{ $oldValue }}"
                                               class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-white hover:border-slate-400"
                                               placeholder="{{ $field['placeholder'] ?? '' }}"
                                               {{ $isRequired }}>
                                        @break

                                    @case('textarea')
                                        <textarea name="{{ $fieldName }}" 
                                                  rows="4"
                                                  class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-white hover:border-slate-400"
                                                  placeholder="{{ $field['placeholder'] ?? '' }}"
                                                  {{ $isRequired }}>{{ $oldValue }}</textarea>
                                        @break

                                    @case('date')
                                        <input type="date" 
                                               name="{{ $fieldName }}" 
                                               value="{{ $oldValue }}"
                                               class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-white hover:border-slate-400"
                                               {{ $isRequired }}>
                                        @break

                                    @case('number')
                                        <input type="number" 
                                               name="{{ $fieldName }}" 
                                               value="{{ $oldValue }}"
                                               class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-white hover:border-slate-400"
                                               {{ $isRequired }}>
                                        @break

                                    @default
                                        <input type="text" 
                                               name="{{ $fieldName }}" 
                                               value="{{ $oldValue }}"
                                               class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-white hover:border-slate-400"
                                               {{ $isRequired }}>
                                @endswitch

                                @if(isset($field['placeholder']) && $field['placeholder'])
                                <p class="text-xs text-slate-500 mt-2 flex items-center gap-1">
                                    <i class="fas fa-lightbulb text-amber-500"></i>
                                    Contoh: {{ $field['placeholder'] }}
                                </p>
                                @endif
                            @endif

                            @error('form_data.' . $fieldNameClean)
                                <p class="text-sm text-red-600 mt-2 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        @endforeach
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 border-dashed rounded-lg p-8 text-center">
                            <i class="fas fa-exclamation-triangle text-yellow-500 text-3xl mb-3"></i>
                            <p class="text-yellow-700 font-medium">
                                Template ini belum memiliki field form.
                            </p>
                            <p class="text-yellow-600 text-sm mt-2">
                                Silakan hubungi admin untuk melengkapi template ini.
                            </p>
                        </div>
                    @endif
                </div>
                
                {{-- Actions --}}
                <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col sm:flex-row justify-end gap-3">
                    <a href="{{ route('letters.index') }}" 
                       class="px-6 py-3 border-2 border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 font-bold text-center transition hover:border-slate-400 text-sm uppercase tracking-wide">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 font-bold shadow-md hover:shadow-lg transition text-sm uppercase tracking-wide">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JavaScript for Students Management --}}
<script>
let studentCounter = 0;

function addStudent() {
    studentCounter++;
    
    const container = document.getElementById('studentsContainer');
    const studentCard = document.createElement('div');
    studentCard.className = 'student-card';
    studentCard.id = `student-${studentCounter}`;
    
    studentCard.innerHTML = `
        <div class="student-header flex justify-between items-center">
            <div class="flex items-center gap-2">
                <i class="fas fa-user-graduate"></i>
                <span>Anggota #${studentCounter}</span>
            </div>
            <button type="button" onclick="removeStudent(${studentCounter})" 
                    class="remove-student-btn text-white hover:text-red-200 transition">
                <i class="fas fa-times-circle text-xl"></i>
            </button>
        </div>
        
        <div class="p-4 space-y-3">
            <div class="grid md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="students[${studentCounter}][nama]" 
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                           placeholder="Nama lengkap mahasiswa"
                           required>
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">
                        NPM <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="students[${studentCounter}][npm]" 
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                           placeholder="Nomor Pokok Mahasiswa"
                           required>
                </div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">
                        Tingkat/Semester <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="students[${studentCounter}][semester]" 
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                           placeholder="Contoh: 4/VII"
                           required>
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">
                        Jurusan/Prodi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="students[${studentCounter}][jurusan]" 
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                           placeholder="Contoh: Akuntansi"
                           required>
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">
                        Jenjang <span class="text-red-500">*</span>
                    </label>
                    <select name="students[${studentCounter}][jenjang]" 
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                            required>
                        <option value="">Pilih...</option>
                        <option value="D3">D3</option>
                        <option value="S1" selected>S1</option>
                        <option value="S2">S2</option>
                        <option value="S3">S3</option>
                    </select>
                </div>
            </div>
        </div>
    `;
    
    container.appendChild(studentCard);
    updateStudentCount();
    
    // Auto focus nama
    const namaInput = studentCard.querySelector('input[name*="[nama]"]');
    if (namaInput) namaInput.focus();
}

function removeStudent(id) {
    const card = document.getElementById(`student-${id}`);
    if (card) {
        card.remove();
        updateStudentCount();
    }
}

function updateStudentCount() {
    const count = document.getElementById('studentsContainer').children.length;
    document.getElementById('studentCount').textContent = `${count} Mahasiswa`;
}

// Auto add 1 student on page load if field exists
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('studentsContainer');
    if (container) {
        addStudent(); // Add first student automatically
    }
});
</script>

@endsection