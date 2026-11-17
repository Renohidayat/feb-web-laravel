@extends('admin.layouts.app')

@section('title', 'Edit Template Surat')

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
            <h2 class="fw-bold mb-1">Edit Template Surat</h2>
            <p class="text-muted mb-0">Ubah template: <strong>{{ $letterTemplate->title }}</strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.letter-templates.index') }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
            <button type="button" onclick="saveTemplate()" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </div>

    <form id="templateForm" action="{{ route('admin.letter-templates.update', $letterTemplate->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            {{-- Kolom Kiri --}}
            <div class="col-lg-8">
                
                {{-- Step 1: Info Template --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">
                            <span class="badge bg-primary me-2">1</span>
                            Info Template
                        </h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Template <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="templateTitle" class="form-control form-control-lg" 
                                   value="{{ old('title', $letterTemplate->title) }}"
                                   placeholder="Contoh: Surat Izin Penelitian" required>
                            @error('title')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="description" id="templateDesc" rows="2" class="form-control"
                                      placeholder="Jelaskan fungsi surat...">{{ old('description', $letterTemplate->description) }}</textarea>
                            @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Step 2: Isi Surat dengan CKEditor --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">
                            <span class="badge bg-primary me-2">2</span>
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
                        
                        <textarea name="content_template" id="contentTemplate">{{ old('content_template', $letterTemplate->content_template) }}</textarea>
                        
                        @error('content_template')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                        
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

                {{-- Step 3: Form Builder --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold mb-1">
                                    <span class="badge bg-primary me-2">3</span>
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
                            <input type="checkbox" name="is_active" value="1" 
                                   {{ old('is_active', $letterTemplate->is_active) ? 'checked' : '' }}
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
                            <input type="checkbox" name="requires_approval_signature" value="1" 
                                   {{ old('requires_approval_signature', $letterTemplate->requires_approval_signature) ? 'checked' : '' }}
                                   class="form-check-input" id="needSign" onchange="toggleSign()">
                            <label class="form-check-label" for="needSign">Perlu TTD?</label>
                        </div>
                        
                        <div id="signFields" style="display: {{ old('requires_approval_signature', $letterTemplate->requires_approval_signature) ? 'block' : 'none' }};">
                            <div class="mb-2">
                                <label class="form-label small">Jabatan</label>
                                <input type="text" name="approval_title" class="form-control form-control-sm" 
                                       value="{{ old('approval_title', $letterTemplate->approval_title ?? 'Dekan') }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Nama</label>
                                <input type="text" name="approval_name" class="form-control form-control-sm" 
                                       value="{{ old('approval_name', $letterTemplate->approval_name ?? 'Erpi Rahman, S.E., M.Ak., CAP., CIAS., CGAP') }}">
                            </div>
                            <div>
                                <label class="form-label small">NIP</label>
                                <input type="text" name="approval_nip" class="form-control form-control-sm" 
                                       value="{{ old('approval_nip', $letterTemplate->approval_nip ?? '9655765666130392') }}">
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
                                   value="{{ old('institution_name', $letterTemplate->institution_name ?? 'UNIVERSITAS SEBELAS APRIL') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Fakultas</label>
                            <input type="text" name="faculty_name" class="form-control form-control-sm" 
                                   value="{{ old('faculty_name', $letterTemplate->faculty_name ?? 'FAKULTAS EKONOMI DAN BISNIS') }}">
                        </div>
                        <div>
                            <label class="form-label small">Prefix Nomor</label>
                            <input type="text" name="letter_number_prefix" class="form-control form-control-sm" 
                                   value="{{ old('letter_number_prefix', $letterTemplate->letter_number_prefix ?? 'B/FEB-UNSAP') }}">
                        </div>
                    </div>
                </div>

                {{-- Info Terakhir Diubah --}}
                <div class="card shadow-sm mt-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Informasi</h6>
                        <div class="small text-muted">
                            <div class="mb-2">
                                <i class="fas fa-clock me-1"></i>
                                <strong>Dibuat:</strong><br>
                                {{ $letterTemplate->created_at->format('d M Y, H:i') }}
                            </div>
                            <div>
                                <i class="fas fa-sync me-1"></i>
                                <strong>Terakhir diubah:</strong><br>
                                {{ $letterTemplate->updated_at->format('d M Y, H:i') }}
                            </div>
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
let fields = [];
let fieldId = 1;

// Load existing form fields dari database
const existingFields = @json(old('form_fields', $letterTemplate->form_fields ?? []));

// Initialize CKEditor (super-build)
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
        // Super-build: remove premium/collab plugins not needed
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
    
    // 3. Validasi content tidak kosong
    if (!editorData.trim() || editorData === '<p>&nbsp;</p>' || editorData === '<p><br></p>') {
        alert('❌ Isi surat tidak boleh kosong!');
        return;
    }
    
    // 4. Set ke hidden input
    const contentInput = document.getElementById('contentTemplate');
    contentInput.value = editorData;
    console.log('✅ Content set to hidden input');
    
    // 5. Validasi form fields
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

// Initialize saat halaman dimuat
document.addEventListener('DOMContentLoaded', () => {
    // Load existing fields dari database
    if (existingFields && Array.isArray(existingFields) && existingFields.length > 0) {
        fields = existingFields.map(f => ({
            ...f,
            id: fieldId++
        }));
    } else {
        fields = [];
    }
    
    renderFields();
    console.log('✓ Template Editor Ready');
    console.log('📋 Loaded', fields.length, 'fields from database');
});
</script>
@endsection