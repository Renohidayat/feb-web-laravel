/**
 * LOGIC FORM BUILDER & TEMPLATE LOADER
 * Menangani interaksi UI, Summernote, dan Manipulasi JSON Field
 */

let fields = [];
let fieldIdCounter = 1;

$(document).ready(function() {
    // 1. Init Summernote
    $('#summernote').summernote({
        placeholder: 'Ketik isi surat di sini...',
        tabsize: 2,
        height: 450,
        toolbar: [
            ['style', ['style', 'bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['table', 'hr']],
            ['view', ['fullscreen', 'codeview']]
        ],
        fontNames: ['Times New Roman', 'Arial', 'Courier New'],
        addDefaultFonts: false 
    });
    $('#summernote').summernote('fontName', 'Times New Roman');

    // 2. Init Default State
    toggleTTD();
    renderFields();
});

// --- FUNGSI TEMPLATE LIBRARY ---
function toggleLibrary() {
    const lib = document.getElementById('templateLibrary');
    if (lib.classList.contains('d-none')) {
        lib.classList.remove('d-none');
        lib.scrollIntoView({ behavior: 'smooth' });
    } else {
        lib.classList.add('d-none');
    }
}

function loadTemplateData(id) {
    if(!LETTER_PRESETS[id]) return;
    const data = LETTER_PRESETS[id];

    // Konfirmasi jika sudah ada isian
    if(fields.length > 0 && !confirm("Formulir yang ada akan ditimpa. Lanjutkan?")) return;

    // Fill Basic Info
    document.getElementById('inputTitle').value = data.title;
    document.getElementById('inputDesc').value = data.desc;
    $('#summernote').summernote('code', data.content);

    // Fill Fields (Reset & Populate)
    fields = [];
    if (data.fields) {
        data.fields.forEach(f => {
            fields.push({
                id: fieldIdCounter++,
                type: f.t,
                label: f.l,
                placeholder: f.p || '',
                required: f.r,
                options: f.o || ['Pilihan 1']
            });
        });
    }

    // Fill Signature
    if(data.signature) {
        document.getElementById('checkTTD').checked = true;
        document.querySelector('[name=approval_title]').value = data.signature.title;
        document.querySelector('[name=approval_name]').value = data.signature.name;
        document.querySelector('[name=approval_nip]').value = data.signature.nip;
    }
    
    renderFields();
    toggleTTD();
    toggleLibrary();
    
    // Scroll to top form
    document.getElementById('inputTitle').focus();
}

// --- FUNGSI FORM BUILDER ---
function renderFields() {
    const container = document.getElementById('formFields');
    document.getElementById('fieldCount').innerText = fields.length + ' Kolom';
    updateJson();

    if (fields.length === 0) {
        container.innerHTML = `<div class="text-center py-5 border rounded bg-white text-muted">
            <i class="fas fa-clipboard-list fs-1 mb-3 opacity-25"></i>
            <p>Belum ada pertanyaan formulir.</p>
        </div>`;
        return;
    }

    container.innerHTML = fields.map((f, i) => `
        <div class="card field-card border-0 shadow-sm mb-2">
            <div class="card-body p-3 d-flex gap-3 align-items-center">
                <div class="field-number shadow-sm">${i+1}</div>
                
                <div class="flex-grow-1">
                    <div class="row g-2">
                        <div class="col-md-7">
                            <input type="text" value="${f.label}" onchange="updateField(${f.id}, 'label', this.value)" 
                                   class="form-control form-control-sm fw-bold border-0 bg-transparent p-0 text-dark" 
                                   style="font-size: 1rem;" placeholder="Label Pertanyaan">
                        </div>
                        <div class="col-md-5 text-end">
                            <span class="badge bg-light text-dark border me-2">${f.type}</span>
                            <small class="text-muted fw-mono">Var: form.${toSnakeCase(f.label)}</small>
                        </div>
                        <div class="col-12">
                             <input type="text" value="${f.placeholder}" onchange="updateField(${f.id}, 'placeholder', this.value)" 
                                   class="form-control form-control-sm bg-light border-0 text-secondary" placeholder="Placeholder / Petunjuk...">
                        </div>
                    </div>
                </div>

                <div class="border-start ps-3 text-center" style="width: 80px;">
                    <div class="form-check form-switch d-flex justify-content-center mb-2" title="Wajib?">
                        <input class="form-check-input" type="checkbox" ${f.required ? 'checked' : ''} onchange="updateField(${f.id}, 'required', this.checked)">
                    </div>
                    <button type="button" onclick="deleteField(${f.id})" class="btn btn-sm text-danger hover-danger p-0"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>
        </div>
    `).join('');
}

// --- UTILS ---
function addField(type) { 
    fields.push({ id: fieldIdCounter++, type, label: 'Pertanyaan Baru', placeholder: '', required: true, options: [] }); 
    renderFields(); 
}
function deleteField(id) { fields = fields.filter(f => f.id !== id); renderFields(); }
function updateField(id, key, val) { const f = fields.find(x => x.id === id); if(f) f[key] = val; renderFields(); }
function updateJson() { document.getElementById('formFieldsJson').value = JSON.stringify(fields); }
function toggleTTD() { 
    const isChecked = document.getElementById('checkTTD').checked;
    document.getElementById('ttdArea').style.display = isChecked ? 'block' : 'none'; 
}
function toSnakeCase(str) { return str.toLowerCase().replace(/[^\w\s]/gi, '').replace(/\s+/g, "_"); }
function submitForm() {
    if(!document.getElementById('inputTitle').value) { alert('Judul Template harus diisi!'); return; }
    document.getElementById('templateForm').submit();
}