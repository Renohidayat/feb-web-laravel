@extends('admin.layouts.app')

@section('title', 'Buat Template Surat')

@section('styles')
<style>
    .template-card {
        transition: all 0.3s;
        cursor: pointer;
        border: 2px solid #e9ecef;
    }
    .template-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(13,110,253,0.15);
        border-color: #0d6efd;
    }
    .template-card.selected {
        border-color: #0d6efd;
        background: linear-gradient(135deg, #f8f9ff 0%, #e7f1ff 100%);
    }
    .field-card {
        border-left: 3px solid #0d6efd;
        transition: all 0.2s;
    }
    .field-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    /* CKEditor Styling */
    .ck-editor__editable {
        min-height: 600px;
        font-family: 'Times New Roman', serif;
        font-size: 12pt;
        line-height: 1.5;
        padding: 2cm !important;
        background: white;
    }
    
    .ck.ck-editor__main > .ck-editor__editable {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
    }
    
    .ck-content p {
        margin-bottom: 0.5em;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 py-4">
    
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Buat Template Surat</h2>
            <p class="text-muted mb-0">Pilih template atau buat dari awal</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.letter-templates.index') }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
            <button type="button" onclick="saveTemplate()" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Simpan
            </button>
        </div>
    </div>

    <form id="templateForm" action="{{ route('admin.letter-templates.store') }}" method="POST">
        @csrf
        
        {{-- Step 1: Pilih Template --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">
                    <span class="badge bg-primary me-2">1</span>
                    Pilih Template
                </h5>
                
                <div class="row g-3">
                    @foreach([
                        ['id' => 'ortu', 'icon' => 'fa-user-friends', 'title' => 'Ket. Masih Kuliah', 'desc' => 'Untuk tunjangan orang tua'],
                        ['id' => 'penelitian', 'icon' => 'fa-microscope', 'title' => 'Izin Penelitian', 'desc' => 'Surat pengantar skripsi'],
                        ['id' => 'observasi', 'icon' => 'fa-users', 'title' => 'Izin Observasi', 'desc' => 'Tugas mata kuliah'],
                        ['id' => 'magang', 'icon' => 'fa-briefcase', 'title' => 'Izin Magang/PKL', 'desc' => 'Kerja praktik'],
                        ['id' => 'aktif', 'icon' => 'fa-file-alt', 'title' => 'Ket. Aktif Kuliah', 'desc' => 'Keterangan umum'],
                        ['id' => 'custom', 'icon' => 'fa-pencil-alt', 'title' => 'Custom', 'desc' => 'Buat dari awal']
                    ] as $tpl)
                    <div class="col-md-4">
                        <div class="card template-card h-100" onclick="selectTemplate('{{ $tpl['id'] }}')">
                            <div class="card-body text-center p-4">
                                <i class="fas {{ $tpl['icon'] }} text-primary fa-3x mb-3"></i>
                                <h6 class="fw-bold">{{ $tpl['title'] }}</h6>
                                <p class="text-muted small mb-0">{{ $tpl['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Kolom Kiri --}}
            <div class="col-lg-8">
                
                {{-- Step 2: Info Template --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">
                            <span class="badge bg-primary me-2">2</span>
                            Info Template
                        </h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Template <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="templateTitle" class="form-control form-control-lg" 
                                   placeholder="Contoh: Surat Izin Penelitian" required>
                        </div>
                        
                        <div>
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="description" id="templateDesc" rows="2" class="form-control"
                                      placeholder="Jelaskan fungsi surat..."></textarea>
                        </div>
                    </div>
                </div>

                {{-- Step 3: Isi Surat dengan CKEditor --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">
                            <span class="badge bg-primary me-2">3</span>
                            Isi Surat
                        </h5>
                        
                        {{-- Toolbar Helper --}}
                        <div class="alert alert-light border mb-3">
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="insertSystemCode('@{{letter_number}}')">
                                    <i class="fas fa-hashtag me-1"></i>Nomor Surat
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="insertSystemCode('@{{current_date}}')">
                                    <i class="fas fa-calendar me-1"></i>Tanggal Hari Ini
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="insertSystemCode('@{{approval_name}}')">
                                    <i class="fas fa-user me-1"></i>Nama TTD
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="insertSystemCode('@{{approval_title}}')">
                                    <i class="fas fa-id-badge me-1"></i>Jabatan TTD
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="insertSystemCode('@{{approval_nip}}')">
                                    <i class="fas fa-id-card me-1"></i>NIP TTD
                                </button>
                            </div>
                        </div>
                        
                        <textarea name="content_template" id="contentTemplate"></textarea>
                        
                        <div class="alert alert-info mt-3 mb-0">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-info-circle me-2 mt-1"></i>
                                <div>
                                    <strong>Cara Pakai:</strong> Ketik surat seperti di Word (bisa <strong>bold</strong>, format teks, dll).
                                    <br><small class="text-muted">Klik tombol <strong>"Insert"</strong> pada form di bawah untuk memasukkan variable data mahasiswa.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 4: Form Builder --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold mb-1">
                                    <span class="badge bg-primary me-2">4</span>
                                    Form yang Diisi Mahasiswa
                                </h5>
                                <small class="text-muted">Field yang akan diisi mahasiswa saat mengajukan surat</small>
                            </div>
                            <span class="badge bg-secondary" id="fieldCount">0 Field</span>
                        </div>
                        
                        <div id="formFields" class="mb-3"></div>
                        
                        <button type="button" onclick="toggleFieldMenu()" 
                                class="btn btn-outline-primary w-100">
                            <i class="fas fa-plus me-1"></i> Tambah Field Baru
                        </button>
                        
                        <div id="fieldMenu" class="d-none mt-3 p-3 bg-light rounded">
                            <small class="fw-bold text-muted mb-2 d-block">Pilih Tipe Input:</small>
                            <div class="row g-2">
                                @foreach([
                                    ['text', 'Text', 'fa-font'], 
                                    ['textarea', 'Paragraf', 'fa-align-left'], 
                                    ['date', 'Tanggal', 'fa-calendar'],
                                    ['number', 'Angka', 'fa-hashtag'],
                                    ['students', 'Data Mahasiswa (Kelompok)', 'fa-users']
                                ] as $type)
                                <div class="col-6">
                                    <button type="button" onclick="addField('{{ $type[0] }}')" 
                                            class="btn btn-light border w-100 text-start">
                                        <i class="fas {{ $type[2] }} me-2 text-primary"></i>{{ $type[1] }}
                                    </button>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="col-lg-4">
                
                {{-- Status --}}
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Status</h6>
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1" checked 
                                   class="form-check-input" id="isActive">
                            <label class="form-check-label" for="isActive">Aktif</label>
                        </div>
                    </div>
                </div>

                {{-- Penandatangan --}}
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Penandatangan</h6>
                        
                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" name="requires_approval_signature" value="1" checked 
                                   class="form-check-input" id="needSign" onchange="toggleSign()">
                            <label class="form-check-label" for="needSign">Perlu TTD?</label>
                        </div>
                        
                        <div id="signFields">
                            <div class="mb-2">
                                <label class="form-label small">Jabatan</label>
                                <input type="text" name="approval_title" class="form-control form-control-sm" 
                                       value="Dekan">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Nama</label>
                                <input type="text" name="approval_name" class="form-control form-control-sm" 
                                       value="Erpi Rahman, S.E., M.Ak., CAP., CIAS., CGAP">
                            </div>
                            <div>
                                <label class="form-label small">NIP</label>
                                <input type="text" name="approval_nip" class="form-control form-control-sm" 
                                       value="9655765666130392">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Info Kop --}}
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Info Kop Surat</h6>
                        <div class="mb-2">
                            <label class="form-label small">Institusi</label>
                            <input type="text" name="institution_name" class="form-control form-control-sm" 
                                   value="UNIVERSITAS SEBELAS APRIL">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Fakultas</label>
                            <input type="text" name="faculty_name" class="form-control form-control-sm" 
                                   value="FAKULTAS EKONOMI DAN BISNIS">
                        </div>
                        <div>
                            <label class="form-label small">Prefix Nomor</label>
                            <input type="text" name="letter_number_prefix" class="form-control form-control-sm" 
                                   value="B/FEB-UNSAP">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <input type="hidden" name="form_fields" id="formFieldsJson">
    </form>
</div>

{{-- CKEditor 5 CDN --}}
<script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/super-build/ckeditor.js"></script>

<script>
let editorInstance;

CKEDITOR.ClassicEditor
    .create(document.querySelector('#contentTemplate'), {
        toolbar: {
            items: [
                'undo', 'redo',
                '|', 'heading',
                '|', 'fontSize', 'fontFamily',
                '|', 'bold', 'italic', 'underline', 'strikethrough',
                '|', 'alignment',
                '|', 'numberedList', 'bulletedList',
                '|', 'outdent', 'indent',
                '|', 'insertTable',
                '|', 'blockQuote', 'horizontalLine',
                '|', 'removeFormat', 'sourceEditing'
            ],
            shouldNotGroupWhenFull: true
        },
        fontSize: {
            options: [9, 10, 11, 12, 14, 16, 18, 20, 22, 24, 26, 28, 36, 48],
            supportAllValues: true
        },
        fontFamily: {
            options: [
                'default',
                'Arial, Helvetica, sans-serif',
                'Times New Roman, Times, serif',
                'Courier New, Courier, monospace',
                'Georgia, serif',
                'Verdana, sans-serif'
            ]
        },
        heading: {
            options: [
                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
            ]
        },
        alignment: {
            options: ['left', 'center', 'right', 'justify']
        },
        removePlugins: [
            'ExportPdf', 'ExportWord', 'CKBox', 'CKFinder', 'EasyImage',
            'RealTimeCollaborativeComments', 'RealTimeCollaborativeTrackChanges',
            'RealTimeCollaborativeRevisionHistory', 'PresenceList', 'Comments',
            'TrackChanges', 'TrackChangesData', 'RevisionHistory',
            'Pagination', 'WProofreader', 'MathType', 'SlashCommand',
            'Template', 'DocumentOutline', 'FormatPainter', 'TableOfContents',
            'PasteFromOfficeEnhanced', 'CaseChange',
            'AIAssistant', 'OpenAITextAdapter'
        ]
    })
    .then(editor => {
        editorInstance = editor;
        console.log('✓ CKEditor Ready');
    })
    .catch(error => {
        console.error('CKEditor Error:', error);
        alert('Gagal memuat editor. Refresh halaman.');
    });

function insertToEditor(code) {
    if (!editorInstance) {
        alert('Editor belum siap!');
        return;
    }
    
    const viewFragment = editorInstance.data.processor.toView(code);
    const modelFragment = editorInstance.data.toModel(viewFragment);
    
    editorInstance.model.change(writer => {
        editorInstance.model.insertContent(modelFragment);
    });
    
    editorInstance.editing.view.focus();
}

function insertSystemCode(code) {
    insertToEditor(code);
}

@verbatim
const templates = {
    ortu: {
        title: 'Surat Pernyataan Masih Kuliah (Tunjangan Orang Tua)',
        desc: 'Untuk keperluan tunjangan gaji orang tua',
        content: `<p style="text-align:center;"><strong><u>SURAT PERNYATAAN MASIH SEKOLAH/KURSUS/KULIAH</u></strong></p>
<p style="text-align:center;">Nomor : {{letter_number}}</p>
<br><br>
<p>Yang bertanda tangan dibawah ini :</p>
<br>
<p>1. Nama : {{approval_name}}</p>
<p>2. NUPTK : {{approval_nip}}</p>
<p>3. Pangkat/Golongan Ruang : Lektor</p>
<p>4. Jabatan : {{approval_title}}</p>
<p>5. Pada : Fakultas Ekonomi dan Bisnis</p>
<br>
<p>Dengan ini menyatakan dengan sesungguhnya, bahwa :</p>
<br>
<p>6. Nama : {{form.nama_mahasiswa}}</p>
<p>7. NPM/NIM : {{form.nim}}</p>
<p>8. Tempat, Tanggal Lahir : {{form.tempat_lahir}}, {{form.tanggal_lahir}}</p>
<p>9. Pada : Fakultas Ekonomi dan Bisnis ({{form.prodi}})</p>
<p>10. <s>Kelas</s>/Tingkat/Semester : {{form.semester}}</p>
<p>11. Tahun Akademik : {{form.tahun_akademik}}</p>
<br>
<p>dan Orang Tua/Wali anak tersebut adalah :</p>
<br>
<p>12. Nama : {{form.nama_orang_tua}}</p>
<p>13. NIP/Karpeg/NRP : {{form.nip_orang_tua}}</p>
<p>14. Pangkat/Golongan : {{form.pangkat_orang_tua}}</p>
<p>15. Instansi/Unit Kerja : {{form.instansi_orang_tua}}</p>
<p>16. Keterangan lain – lain : -</p>
<br>
<p style="text-align:justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Demikian Surat Pernyataan ini dibuat dengan sesungguhnya, dan apabila dikemudian hari surat pernyataan ini ternyata tidak benar, yang mengakibatkan kerugian terhadap Negara Republik Indonesia maka saya bersedia menanggung kerugian tersebut.</p>
<br><br>
<p style="text-align:right;">Sumedang, {{current_date}}<br><strong>Dekan,</strong></p>
<br><br><br>
<p style="text-align:right;"><strong><u>{{approval_name}}</u></strong><br>NUPTK. {{approval_nip}}</p>`,
        fields: [
            {label: 'Nama Mahasiswa', type: 'text', placeholder: 'Nama lengkap mahasiswa', required: true},
            {label: 'NIM', type: 'text', placeholder: 'Nomor Induk Mahasiswa', required: true},
            {label: 'Tempat Lahir', type: 'text', placeholder: 'Kota kelahiran', required: true},
            {label: 'Tanggal Lahir', type: 'date', placeholder: '', required: true},
            {label: 'Prodi', type: 'text', placeholder: 'Contoh: Manajemen S1', required: true},
            {label: 'Semester', type: 'text', placeholder: 'Contoh: IV/7', required: true},
            {label: 'Tahun Akademik', type: 'text', placeholder: 'Contoh: 2025/2026', required: true},
            {label: 'Nama Orang Tua', type: 'text', placeholder: 'Nama lengkap orang tua/wali', required: true},
            {label: 'NIP Orang Tua', type: 'text', placeholder: 'NIP/Karpeg/NRP', required: true},
            {label: 'Pangkat Orang Tua', type: 'text', placeholder: 'Contoh: Guru Madya IV/b', required: true},
            {label: 'Instansi Orang Tua', type: 'text', placeholder: 'Contoh: SDN Kebonseureuh', required: true}
        ]
    },
    
    penelitian: {
        title: 'Surat Izin Penelitian (Skripsi/Tesis)',
        desc: 'Surat pengantar penelitian untuk skripsi/tesis',
        content: `<p>Nomor : {{letter_number}}</p>
<p>Lampiran : -</p>
<p>Perihal : <u>Izin Penelitian</u></p>
<br><br>
<p>Kepada<br>
Yth. {{form.jabatan_tujuan}}<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{form.alamat_tujuan}}</p>
<br><br>
<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pimpinan Fakultas Ekonomi dan Bisnis Universitas Sebelas April (UNSAP) Sumedang menerangkan bahwa :</p>
<br>
<p>Nama : {{form.nama_mahasiswa}}</p>
<p>NIM : {{form.nim}}</p>
<p>Jurusan : {{form.jurusan}}</p>
<p>TK/SMT : {{form.semester}}</p>
<p>Jenjang : S-1</p>
<p>Judul Skripsi/Tesis : {{form.judul_penelitian}}</p>
<br>
<p style="text-align:justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Dalam rangka penulisan skripsi/tesis, mahasiswa tersebut bermaksud melaksanakan penelitian ke tempat yang Bapak/Ibu pimpin. Kami berharap Bapak/Ibu dapat mengizinkan mahasiswa yang bersangkutan untuk melaksanakan penelitian.</p>
<br>
<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Atas perhatian dan kerjasama yang baik, kami sampaikan terima kasih</p>
<br><br><br>
<p style="text-align:right;">Sumedang, {{current_date}}<br><strong>Dekan,</strong></p>
<br><br><br>
<p style="text-align:right;"><strong><u>{{approval_name}}</u></strong><br>NUPTK. {{approval_nip}}</p>`,
        fields: [
            {label: 'Nama Mahasiswa', type: 'text', placeholder: 'Nama lengkap', required: true},
            {label: 'NIM', type: 'text', placeholder: 'Nomor Induk Mahasiswa', required: true},
            {label: 'Jurusan', type: 'text', placeholder: 'Contoh: Akuntansi', required: true},
            {label: 'Semester', type: 'text', placeholder: 'Contoh: 4/VII', required: true},
            {label: 'Judul Penelitian', type: 'textarea', placeholder: 'Judul lengkap skripsi/tesis', required: true},
            {label: 'Jabatan Tujuan', type: 'text', placeholder: 'Contoh: Kecamatan Cimalaka', required: true},
            {label: 'Alamat Tujuan', type: 'textarea', placeholder: 'Alamat lengkap tujuan', required: true}
        ]
    },
    
    observasi: {
        title: 'Surat Izin Observasi (Mata Kuliah)',
        desc: 'Untuk tugas observasi kelompok/individu',
        content: `<p>Nomor : {{letter_number}}</p>
<p>Lampiran : -</p>
<p>Perihal : <u>Izin Observasi</u></p>
<br><br>
<p>Kepada<br>
Yth. {{form.nama_tujuan}}<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{form.alamat_tujuan}}</p>
<br><br>
<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pimpinan Fakultas Ekonomi dan Bisnis Universitas Sebelas April menerangkan bahwa nama mahasiswa berikut :</p>
<br>
{{form.daftar_mahasiswa}}
<br>
<p><strong>Syarat Tugas MK (Mata Kuliah):</strong> {{form.nama_mata_kuliah}}</p>
<br>
<p style="text-align:justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mahasiswa tersebut bermaksud melaksanakan observasi penelitian di tempat Bapak/Ibu pimpin. Dengan waktu pelaksanaan observasi penelitian dari {{form.periode_observasi}}. Kami berharap Bapak/Ibu dapat mengizinkan mahasiswa yang bersangkutan untuk melaksanakan observasi penelitian.</p>
<br>
<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Atas perhatian dan kerjasama yang baik, kami sampaikan terima kasih.</p>
<br><br><br>
<p style="text-align:right;">Sumedang, {{current_date}}<br><strong>Dekan,</strong></p>
<br><br><br>
<p style="text-align:right;"><strong><u>{{approval_name}}</u></strong><br>NUPTK. {{approval_nip}}</p>`,
        fields: [
            {label: 'Nama Tujuan', type: 'text', placeholder: 'Contoh: Masjid Al Furqon Sumedang Selatan', required: true},
            {label: 'Alamat Tujuan', type: 'textarea', placeholder: 'Alamat lengkap tujuan observasi', required: true},
            {label: 'Daftar Mahasiswa', type: 'students', placeholder: '', required: true},
            {label: 'Nama Mata Kuliah', type: 'text', placeholder: 'Contoh: Ekonomi Masjid', required: true},
            {label: 'Periode Observasi', type: 'text', placeholder: 'Contoh: 30 Mei s/d 5 Juni 2025', required: true}
        ]
    },
    
    magang: {
        title: 'Surat Izin Magang/PKL',
        desc: 'Permohonan magang ke perusahaan/instansi',
        content: `<p>Nomor : {{letter_number}}</p>
<p>Lampiran : -</p>
<p>Perihal : <u>Izin Magang</u></p>
<br><br>
<p>Kepada<br>
Yth. {{form.nama_objek}}<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{form.alamat_objek}}</p>
<br><br>
<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pimpinan Fakultas Ekonomi dan Bisnis Universitas Sebelas April (UNSAP) Sumedang menerangkan bahwa :</p>
<br>
{{form.daftar_mahasiswa}}
<br>
<p style="text-align:justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mahasiswa tersebut bermaksud melaksanakan magang/observasi di tempat yang Bapak/Ibu pimpin. Dengan jangka waktu dari {{form.periode_magang}}. Kami berharap Bapak/Ibu dapat mengizinkan mahasiswa yang bersangkutan untuk melaksanakan magang.</p>
<br>
<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Atas perhatian dan kerjasama yang baik, kami sampaikan terima kasih.</p>
<br><br><br>
<p style="text-align:right;">Sumedang, {{current_date}}<br><strong>Dekan,</strong></p>
<br><br><br>
<p style="text-align:right;"><strong><u>{{approval_name}}</u></strong><br>NUPTK. {{approval_nip}}</p>`,
        fields: [
            {label: 'Nama Objek', type: 'text', placeholder: 'Nama perusahaan/instansi', required: true},
            {label: 'Alamat Objek', type: 'textarea', placeholder: 'Alamat lengkap perusahaan', required: true},
            {label: 'Daftar Mahasiswa', type: 'students', placeholder: '', required: true},
            {label: 'Periode Magang', type: 'text', placeholder: 'Contoh: bulan - bulan tahun', required: true}
        ]
    },
    
    aktif: {
        title: 'Surat Keterangan Aktif Kuliah',
        desc: 'Keterangan status mahasiswa aktif',
        content: `<p style="text-align:center;"><strong><u>SURAT KETERANGAN</u></strong></p>
<p style="text-align:center;">Nomor : {{letter_number}}</p>
<br><br><br>
<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pimpinan Fakultas Ekonomi dan Bisnis Universitas Sebelas April (UNSAP) Sumedang menerangkan bahwa :</p>
<br>
<p>Nama : {{form.nama_mahasiswa}}</p>
<p>Tempat, Tgl. Lahir : {{form.tempat_lahir}}, {{form.tanggal_lahir}}</p>
<p>Alamat : {{form.alamat}}</p>
<p>NIM : {{form.nim}}</p>
<p>Program Studi : {{form.prodi}}</p>
<p>Tingkat/Semester : {{form.semester}}</p>
<p>Tahun Akademik : {{form.tahun_akademik}}</p>
<p>Tahun Masuk : {{form.tahun_masuk}}</p>
<br>
<p style="text-align:justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Adalah benar terdaftar sebagai mahasiswa aktif di Fakultas Ekonomi dan Bisnis Universitas Sebelas April (UNSAP) Sumedang.</p>
<br>
<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Demikian surat keterangan ini dibuat untuk digunakan sebagaimana mestinya.</p>
<br><br><br>
<p style="text-align:right;">Sumedang, {{current_date}}<br><strong>Dekan,</strong></p>
<br><br><br>
<p style="text-align:right;"><strong><u>{{approval_name}}</u></strong><br>NUPTK. {{approval_nip}}</p>`,
        fields: [
            {label: 'Nama Mahasiswa', type: 'text', placeholder: 'Nama lengkap', required: true},
            {label: 'Tempat Lahir', type: 'text', placeholder: 'Kota kelahiran', required: true},
            {label: 'Tanggal Lahir', type: 'date', required: true},
            {label: 'Alamat', type: 'textarea', placeholder: 'Alamat lengkap sesuai KTP', required: true},
            {label: 'NIM', type: 'text', placeholder: 'Nomor Induk Mahasiswa', required: true},
            {label: 'Prodi', type: 'text', placeholder: 'Contoh: Manajemen S1', required: true},
            {label: 'Semester', type: 'text', placeholder: 'Contoh: II/3', required: true},
            {label: 'Tahun Akademik', type: 'text', placeholder: 'Contoh: 2025/2026', required: true},
            {label: 'Tahun Masuk', type: 'text', placeholder: 'Contoh: 2024', required: true}
        ]
    },
    
    custom: {
        title: '',
        desc: '',
        content: '',
        fields: []
    }
};
@endverbatim

let fields = [];
let fieldId = 1;

function selectTemplate(id) {
    document.querySelectorAll('.template-card').forEach(c => c.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    
    const tpl = templates[id] || templates.custom;
    document.getElementById('templateTitle').value = tpl.title;
    document.getElementById('templateDesc').value = tpl.desc;
    
    if (editorInstance) {
        editorInstance.setData(tpl.content);
    }
    
    fields = (tpl.fields || []).map(f => ({
        id: fieldId++,
        label: f.label,
        type: f.type,
        required: f.required,
        placeholder: f.placeholder || ''
    }));
    
    renderFields();
}

function toggleFieldMenu() {
    document.getElementById('fieldMenu').classList.toggle('d-none');
}

function addField(type) {
    fields.push({
        id: fieldId++,
        label: type === 'students' ? 'Daftar Mahasiswa' : 'Field Baru',
        type: type,
        required: true,
        placeholder: ''
    });
    toggleFieldMenu();
    renderFields();
}

function removeField(id) {
    if (confirm('Hapus field ini?')) {
        fields = fields.filter(f => f.id !== id);
        renderFields();
    }
}

function updateField(id, key, val) {
    const field = fields.find(f => f.id === id);
    if (field) {
        field[key] = val;
        if (key === 'label' && field.type !== 'students') {
            const fieldCode = val.toLowerCase().replace(/[^a-z0-9]/g, '_');
            const codeElement = document.getElementById(`code_${id}`);
            const btnElement = document.getElementById(`btn_${id}`);
            if (codeElement) {
                codeElement.textContent = `@{{form.${fieldCode}}}`;
            }
            if (btnElement) {
                btnElement.setAttribute('onclick', `insertToEditor('@{{form.${fieldCode}}}')`);
            }
        }
        updateJson();
    }
}

function renderFields() {
    const container = document.getElementById('formFields');
    document.getElementById('fieldCount').textContent = fields.length + ' Field';
    
    if (fields.length === 0) {
        container.innerHTML = `
            <div class="text-center py-4 border rounded border-dashed bg-light">
                <i class="fas fa-clipboard-list fs-3 text-muted mb-2"></i>
                <p class="text-muted mb-0">Belum ada field. Klik "Tambah Field Baru"</p>
            </div>
        `;
    } else {
        container.innerHTML = fields.map((f, i) => {
            const fieldCode = f.label.toLowerCase().replace(/[^a-z0-9]/g, '_');
            
            if (f.type === 'students') {
                return `
                <div class="card field-card mb-3">
                    <div class="card-body p-3">
                        <div class="d-flex gap-3 align-items-start">
                            <span class="badge bg-primary" style="min-width: 35px;">#${i+1}</span>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold mb-0">
                                        <i class="fas fa-users text-primary me-2"></i>${f.label}
                                    </h6>
                                    <span class="badge bg-info">Multi Student</span>
                                </div>
                                <p class="text-muted small mb-3">Mahasiswa dapat menambahkan beberapa anggota kelompok. Data akan ditampilkan dalam format tabel di surat.</p>
                                
                                <div class="bg-primary bg-opacity-10 p-2 rounded d-flex justify-content-between align-items-center">
                                    <code class="text-primary fw-bold" style="font-size: 0.85rem;" id="code_${f.id}">@{{form.${fieldCode}}}</code>
                                    <button type="button" id="btn_${f.id}"
                                            onclick="insertToEditor('@{{form.${fieldCode}}}')" 
                                            class="btn btn-sm btn-primary py-0 px-2">
                                        <i class="fas fa-level-down-alt me-1"></i>Insert
                                    </button>
                                </div>
                            </div>
                            <button type="button" onclick="removeField(${f.id})" 
                                    class="btn btn-sm text-danger p-0" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
                `;
            }
            
            return `
            <div class="card field-card mb-2">
                <div class="card-body p-3">
                    <div class="d-flex gap-3 align-items-start">
                        <span class="badge bg-primary" style="min-width: 35px;">#${i+1}</span>
                        <div class="flex-grow-1">
                            <div class="row g-2 mb-2">
                                <div class="col-md-8">
                                    <input type="text" 
                                           value="${f.label.replace(/"/g, '&quot;')}" 
                                           oninput="updateField(${f.id}, 'label', this.value)"
                                           class="form-control form-control-sm fw-bold" 
                                           placeholder="Label pertanyaan">
                                </div>
                                <div class="col-md-4">
                                    <span class="badge bg-light text-dark border w-100 py-2">
                                        <i class="fas ${f.type === 'text' ? 'fa-font' : f.type === 'textarea' ? 'fa-align-left' : f.type === 'date' ? 'fa-calendar' : 'fa-hashtag'} me-1"></i>
                                        ${f.type}
                                    </span>
                                </div>
                            </div>
                            
                            <input type="text" 
                                   value="${(f.placeholder || '').replace(/"/g, '&quot;')}" 
                                   oninput="updateField(${f.id}, 'placeholder', this.value)"
                                   class="form-control form-control-sm bg-light border-0 mb-2" 
                                   placeholder="Contoh jawaban (placeholder)">
                            
                            <div class="bg-primary bg-opacity-10 p-2 rounded d-flex justify-content-between align-items-center">
                                <code class="text-primary fw-bold" style="font-size: 0.85rem;" id="code_${f.id}">@{{form.${fieldCode}}}</code>
                                <button type="button" id="btn_${f.id}"
                                        onclick="insertToEditor('@{{form.${fieldCode}}}')" 
                                        class="btn btn-sm btn-primary py-0 px-2">
                                    <i class="fas fa-level-down-alt me-1"></i>Insert
                                </button>
                            </div>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <div class="form-check form-switch" title="Wajib diisi">
                                <input class="form-check-input" type="checkbox" 
                                       ${f.required ? 'checked' : ''} 
                                       onchange="updateField(${f.id}, 'required', this.checked)">
                            </div>
                            <button type="button" onclick="removeField(${f.id})" 
                                    class="btn btn-sm text-danger p-0" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `}).join('');
    }
    
    updateJson();
}

function updateJson() {
    document.getElementById('formFieldsJson').value = JSON.stringify(fields);
}

function toggleSign() {
    const show = document.getElementById('needSign').checked;
    document.getElementById('signFields').style.display = show ? 'block' : 'none';
}

function saveTemplate() {
    // 1. Validasi title
    const titleInput = document.getElementById('templateTitle');
    if (!titleInput.value.trim()) {
        alert('❌ Nama template wajib diisi!');
        titleInput.focus();
        return;
    }
    
    // 2. Ambil data dari CKEditor
    if (!editorInstance) {
        alert('❌ Editor belum siap. Tunggu sebentar...');
        return;
    }
    
    const editorData = editorInstance.getData();
    console.log('📝 Editor Data Length:', editorData.length);
    console.log('📝 Editor Preview:', editorData.substring(0, 200));
    
    // 3. Validasi content tidak kosong
    if (!editorData.trim() || editorData === '<p>&nbsp;</p>' || editorData === '<p><br></p>') {
        alert('❌ Isi surat tidak boleh kosong!\n\nSilakan pilih template atau ketik isi surat.');
        return;
    }
    
    // 4. Set ke hidden input
    const contentInput = document.getElementById('contentTemplate');
    contentInput.value = editorData;
    console.log('✅ Content set to hidden input');
    
    // 5. Validasi form fields (optional warning)
    const formFieldsJson = document.getElementById('formFieldsJson').value;
    const fieldsArray = formFieldsJson ? JSON.parse(formFieldsJson) : [];
    console.log('📋 Form Fields Count:', fieldsArray.length);
    
    if (fieldsArray.length === 0) {
        if (!confirm('⚠️ Belum ada field form untuk mahasiswa.\n\nLanjutkan simpan?')) {
            return;
        }
    }
    
    // 6. Submit form
    console.log('🚀 Submitting form...');
    document.getElementById('templateForm').submit();
}

document.addEventListener('DOMContentLoaded', () => {
    renderFields();
    console.log('✓ Template Builder Ready');
});
</script>
@endsection