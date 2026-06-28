@extends('layouts.app')

@section('title', 'Detail Pengajuan - ' . ($submission->template->title ?? 'Surat'))

@section('content')

{{-- ============================================ --}}
{{--          HERO BANNER (Hidden on Print)      --}}
{{-- ============================================ --}}
<div class="relative bg-slate-900 text-white pt-12 pb-16 overflow-hidden border-b border-white/5 font-poppins print:hidden">
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-orange-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        {{-- Breadcrumb --}}
        <nav class="flex items-center text-sm font-medium mb-8">
            <a href="{{ url('/') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2">
                <i class="fas fa-home text-orange-500"></i> Beranda
            </a>
            <span class="mx-3 text-slate-600">/</span>
            <a href="{{ route('letters.index') }}" class="text-slate-400 hover:text-white transition-colors">
                Pengajuan Surat
            </a>
            <span class="mx-3 text-slate-600">/</span>
            <span class="text-orange-500 font-semibold">Detail</span>
        </nav>

        {{-- Header Info --}}
        <div class="flex flex-col md:flex-row justify-between items-end gap-6">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-orange-500/20 text-orange-400 text-xs font-bold uppercase tracking-wider mb-4 border border-orange-500/30">
                    ID: #{{ str_pad($submission->id, 5, '0', STR_PAD_LEFT) }}
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold mb-3 tracking-tight leading-tight uppercase">
                    Detail <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-orange-600">Pengajuan</span>
                </h1>
                <p class="text-lg text-slate-300 font-light flex items-center gap-2">
                    <i class="fas fa-file-alt text-orange-500"></i>
                    {{ $submission->template->title ?? 'Template Dihapus' }}
                </p>
            </div>
            
            {{-- Action Buttons --}}
            <div class="flex gap-3">
                @if($submission->status === 'approved')
                    <button onclick="window.print()" 
                            class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 px-6 py-3 rounded-xl transition-all flex items-center gap-2 font-bold shadow-xl cursor-pointer">
                        <i class="fas fa-print"></i> Cetak Dokumen
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{--              MAIN CONTENT                   --}}
{{-- ============================================ --}}
<div class="bg-slate-50 font-poppins text-slate-800 py-10 print:bg-white print:py-0 print:m-0">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 print:max-w-none print:px-0 print:w-full">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 print:block">
            
            {{-- ============================================ --}}
            {{--          LEFT COLUMN: DOCUMENT CONTENT      --}}
            {{-- ============================================ --}}
            <div class="lg:col-span-2 print:col-span-1">
                
                {{-- WEB PREVIEW CARD --}}
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden print:hidden mb-8">
                    <div class="bg-gradient-to-r from-orange-50 to-amber-50 px-6 py-4 border-b border-slate-200">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-file-alt text-orange-500"></i>
                            Preview Surat
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="bg-slate-50 rounded-xl p-8 border-2 border-dashed border-slate-300">
                            <p class="text-center text-slate-600 text-sm">
                                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                Klik tombol <strong>"Cetak Dokumen"</strong> di atas untuk melihat preview lengkap surat (Format PDF/Print).
                            </p>
                        </div>
                    </div>
                </div>

                {{-- INFO SUBMISSION --}}
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 print:hidden">
                    <h3 class="text-lg font-bold mb-4 text-slate-800">Informasi Pengajuan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b border-slate-100">
                            <span class="text-sm text-slate-600">Template:</span>
                            <span class="text-sm font-semibold text-slate-800">{{ $submission->template->title }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100">
                            <span class="text-sm text-slate-600">Tanggal Pengajuan:</span>
                            <span class="text-sm font-semibold text-slate-800">
                                {{ $submission->submitted_at ? $submission->submitted_at->format('d M Y, H:i') : '-' }}
                            </span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-sm text-slate-600">Status:</span>
                            <span>{!! $submission->status_badge !!}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================ --}}
            {{--          RIGHT COLUMN: SIDEBAR              --}}
            {{-- ============================================ --}}
            <div class="space-y-6 print:hidden">
                
                {{-- Alert: Rejected --}}
                @if($submission->status === 'rejected')
                <div class="bg-red-50 border border-red-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center gap-3 mb-3 text-red-700">
                        <i class="fas fa-exclamation-circle text-xl"></i>
                        <h3 class="font-bold text-sm uppercase tracking-wide">Pengajuan Ditolak</h3>
                    </div>
                    <div class="bg-white/50 rounded-xl p-3 border border-red-100">
                        <p class="text-xs font-bold text-red-400 mb-1">Catatan Admin:</p>
                        <p class="text-sm text-red-800 leading-relaxed italic">
                            "{{ $submission->admin_notes ?? 'Data tidak sesuai atau kurang lengkap.' }}"
                        </p>
                    </div>
                </div>
                @endif

                {{-- Status Timeline --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">
                        Status Pengajuan
                    </h3>
                    
                    <div class="space-y-6 relative before:absolute before:inset-0 before:ml-4 before:-mt-2 before:w-0.5 before:h-[calc(100%-2rem)] before:bg-slate-100">
                        <div class="relative flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center z-10 shadow-lg ring-4 ring-white">
                                <i class="fas fa-check text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900">Diajukan</p>
                                <p class="text-xs text-slate-500">
                                    {{ $submission->submitted_at ? $submission->submitted_at->format('d M Y, H:i') : $submission->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="relative flex gap-4">
                            @if($submission->status === 'approved')
                                <div class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center z-10 shadow-lg ring-4 ring-white">
                                    <i class="fas fa-check-double text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-green-600">Disetujui</p>
                                    <p class="text-xs text-slate-500">{{ $submission->processed_at ? $submission->processed_at->format('d M Y') : '-' }}</p>
                                </div>
                            @elseif($submission->status === 'rejected')
                                <div class="w-8 h-8 rounded-full bg-red-500 text-white flex items-center justify-center z-10 shadow-lg ring-4 ring-white">
                                    <i class="fas fa-times text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-red-600">Ditolak</p>
                                    <p class="text-xs text-slate-500">{{ $submission->processed_at ? $submission->processed_at->format('d M Y') : '-' }}</p>
                                </div>
                            @else
                                <div class="w-8 h-8 rounded-full bg-yellow-500 text-white flex items-center justify-center z-10 shadow-lg ring-4 ring-white animate-pulse">
                                    <i class="fas fa-clock text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-yellow-600">Menunggu Verifikasi</p>
                                    <p class="text-xs text-slate-500">Dalam antrian</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="bg-slate-800 rounded-2xl p-6 text-white shadow-xl">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-4 tracking-widest text-center">Tindakan</p>
                    
                    <div class="flex flex-col gap-3">
                        @if($submission->status === 'rejected')
                            <a href="{{ route('letters.create', $submission->letter_template_id) }}"
                               class="w-full bg-red-600 hover:bg-red-700 py-3 rounded-xl flex items-center justify-center gap-2 font-bold transition">
                                <i class="fas fa-redo"></i> Ajukan Ulang
                            </a>
                        @endif

                        @if($submission->status === 'pending')
                            <form action="{{ route('letters.cancel', $submission) }}" method="POST" 
                                  onsubmit="return confirm('Yakin ingin membatalkan?')">
                                @csrf
                                <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 py-3 rounded-xl flex items-center justify-center gap-2 font-bold transition">
                                    <i class="fas fa-ban"></i> Batalkan
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('letters.index') }}" 
                           class="w-full bg-white/10 hover:bg-white/20 py-3 rounded-xl flex items-center justify-center gap-2 font-bold border border-white/10 transition">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{--          PRINT VIEW (REVISED)               --}}
{{-- ============================================ --}}
<div class="hidden print:block surat-resmi-container">
    
    {{-- ========== HEADER (KOP SURAT) ========== --}}
    <div class="kop-surat">
        <table style="width: 100%; border-collapse: collapse; border: none;">
            <tr>
                <td style="width: 15%; text-align: center; vertical-align: middle; padding-bottom: 5px;">
                    <img src="{{ asset('assets/img/logo/logo.png') }}" 
                         alt="Logo" 
                         style="width: 90px; height: auto; object-fit: contain;">
                </td>
                <td style="width: 85%; text-align: center; vertical-align: middle;">
                    <h3 style="font-size: 14pt; font-weight: normal; margin: 0; line-height: 1.2; font-family: 'Times New Roman', serif;">
                        {{ $submission->template->institution_name ?? 'UNIVERSITAS SEBELAS APRIL' }}
                    </h3>
                    <h2 style="font-size: 16pt; font-weight: bold; margin: 2px 0; text-transform: uppercase; line-height: 1.2; font-family: 'Times New Roman', serif;">
                        {{ $submission->template->faculty_name ?? 'FAKULTAS EKONOMI DAN BISNIS' }}
                    </h2>
                    <p style="font-size: 10pt; margin: 0; line-height: 1.3; font-style: italic; color: #000;">
                        Jalan Angkrek Situ No. 19 Sumedang 45323<br>
                        Telepon: (0261) 202911 • Faksimile: (0261) 210223 • Laman: https://unsap.ac.id
                    </p>
                </td>
            </tr>
        </table>
        {{-- Garis Double (Tebal Tipis) --}}
        <div style="border-top: 3px solid #000; border-bottom: 1px solid #000; height: 2px; margin-top: 2px; margin-bottom: 25px; width: 100%;"></div>
    </div>

    {{-- ========== CONTENT (ISI SURAT) ========== --}}
    <div class="isi-surat">
        @if($submission->template && $submission->template->content_template)
            {{-- Menggunakan class wrapper untuk styling isi --}}
            <div class="content-render">
                {!! $submission->template->getRenderedContent($submission) !!}
            </div>
        @else
            <p style="text-align:center; color:red; padding: 50px 0;">[Error: Konten Template Kosong]</p>
        @endif
    </div>

    {{-- ========== FOOTER (VALIDASI) ========== --}}
    <div style="margin-top: 40px; page-break-inside: avoid; border-top: 1px dashed #ccc; padding-top: 5px;">
        <table style="width: 100%; font-size: 8pt; font-family: Arial, sans-serif; color: #555;">
            <tr>
                <td style="text-align: left; vertical-align: top; width: 70%;">
                    <i>Dokumen ini diterbitkan secara digital oleh Sistem Administrasi FEB UNSAP.</i><br>
                    Data dapat diverifikasi dengan memindai QR Code atau input kode dokumen.
                </td>
                <td style="text-align: right; vertical-align: top; width: 30%;">
                    <b>Kode Dokumen: #{{ str_pad($submission->id, 6, '0', STR_PAD_LEFT) }}</b><br>
                    Dicetak: {{ now()->locale('id')->isoFormat('D MMM YYYY, HH:mm') }} WIB
                </td>
            </tr>
        </table>
    </div>
</div>

@push('styles')
<style>
    /* Sembunyikan elemen website saat print */
    @media print {
        @page { 
            /* Margin halaman standar surat dinas (Atas, Kanan, Bawah, Kiri) */
            /* Kita set margin di sini agar Header/Footer bawaan browser (tanggal/url) HILANG otomatis */
            margin: 2cm 2.5cm 2.5cm 2.5cm; 
            size: A4 portrait;
        }

        /* HILANGKAN Header/Footer bawaan browser */
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        /* Sembunyikan semua UI website */
        body * { 
            visibility: hidden; 
            height: 0;
            overflow: hidden;
        }

        /* TAMPILKAN HANYA Container Surat */
        .surat-resmi-container, 
        .surat-resmi-container * { 
            visibility: visible;
            height: auto; /* Reset height agar konten muncul */
            overflow: visible;
        }

        .surat-resmi-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%; /* Pastikan full width */
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            line-height: 1.15; /* Line height dasar dipadatkan sedikit */
        }

        /* =========================================
           PERBAIKAN JARAK (SPACING) AGAR TIDAK RENGGANG
           ========================================= */

        /* 1. Header / Kop Surat */
        .kop-surat h3 { font-size: 14pt; margin: 0; font-weight: normal; }
        .kop-surat h2 { font-size: 16pt; margin: 2pt 0; font-weight: bold; }
        .kop-surat p { font-size: 10pt; margin: 0; font-style: italic; }
        .garis-kop {
            border-top: 3px solid #000;
            border-bottom: 1px solid #000;
            height: 2px;
            margin-top: 5px;
            margin-bottom: 20px; /* Jarak dari Kop ke Isi tidak terlalu jauh */
        }

        /* 2. Reset Paragraf di dalam Content */
        .isi-surat {
            font-size: 12pt;
            text-align: justify;
        }

        /* Paksa semua paragraf agar marginnya konsisten & rapat */
        .content-render p {
            margin-top: 0 !important;
            margin-bottom: 10pt !important; /* Jarak antar paragraf standar (sekitar 1x enter) */
            line-height: 1.5 !important;    /* Jarak antar baris teks */
        }

        /* Khusus bagian "Kepada Yth" dsb biasanya formatnya list atau paragraf pendek */
        .content-render p:empty {
            display: none; /* Hilangkan paragraf kosong (enter berlebih) */
        }

        /* 3. Perbaikan Tabel */
        .content-render table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12pt !important; /* Jarak setelah tabel */
            margin-top: 5pt !important;     /* Jarak sebelum tabel */
        }
        
        .content-render table th, 
        .content-render table td {
            border: 1px solid #000;
            padding: 4px 8px; /* Padding dalam sel tabel diperkecil */
            vertical-align: middle;
            text-align: center; /* Default tengah, bisa di-override inline */
        }

        /* 4. Tanda Tangan (Jika ada di template) */
        .signature-section {
            margin-top: 30px; /* Jarak dari isi surat ke tanda tangan */
            float: right;
            width: 40%;
            text-align: left; /* Tanda tangan dinas biasanya rata kiri di kolom kanan */
        }

        /* Hapus margin default browser untuk list */
        ul, ol {
            margin-top: 0;
            margin-bottom: 10pt;
            padding-left: 20pt;
        }

        /* Mencegah gambar logo pecah */
        img {
            max-width: 100%;
            height: auto;
        }
    }
</style>
@endpush

@endsection