// Template Presets Database
const LETTER_TEMPLATE_PRESETS = [
    {
        id: 1,
        name: 'Surat Pernyataan Masih Kuliah',
        description: 'Untuk menyatakan bahwa mahasiswa masih aktif kuliah',
        icon: 'fas fa-user-graduate',
        color: 'primary',
        content: `Yang bertanda tangan di bawah ini:

Nama             : {{form.nama_dekan}}
NUPTK            : {{form.nuptk_dekan}}
Pangkat/Golongan : {{form.pangkat_dekan}}
Jabatan          : {{form.jabatan_dekan}}
Pada             : Fakultas Ekonomi dan Bisnis

Dengan ini menyatakan dengan sesungguhnya, bahwa:

Nama             : {{form.nama_mahasiswa}}
NPM/NIM          : {{form.nim}}
Tempat, Tgl Lahir: {{form.tempat_lahir}}, {{form.tanggal_lahir}}
Pada             : {{form.prodi}}
Kelas/Semester   : {{form.semester}}
Tahun Akademik   : {{form.tahun_akademik}}

dan Orang Tua/Wali anak tersebut adalah:

Nama             : {{form.nama_ortu}}
NIP/Karpeg       : {{form.nip_ortu}}
Pangkat/Golongan : {{form.pangkat_ortu}}
Instansi/Unit    : {{form.instansi_ortu}}

Demikian Surat Pernyataan ini dibuat dengan sesungguhnya, dan apabila dikemudian hari surat pernyataan ini ternyata tidak benar, yang mengakibatkan kerugian terhadap Negara Republik Indonesia maka saya bersedia menanggung kerugian tersebut.`,
        fields: [
            {name: 'nama_dekan', label: 'Nama Dekan', type: 'text', required: true, placeholder: 'Erpi Rahman, S.E., M.Ak.'},
            {name: 'nuptk_dekan', label: 'NUPTK Dekan', type: 'text', required: true, placeholder: '9655765666130392'},
            {name: 'pangkat_dekan', label: 'Pangkat Dekan', type: 'text', required: true, placeholder: 'Lektor'},
            {name: 'jabatan_dekan', label: 'Jabatan', type: 'text', required: true, placeholder: 'Dekan'},
            {name: 'nama_mahasiswa', label: 'Nama Lengkap Mahasiswa', type: 'text', required: true},
            {name: 'nim', label: 'NIM', type: 'text', required: true},
            {name: 'tempat_lahir', label: 'Tempat Lahir', type: 'text', required: true},
            {name: 'tanggal_lahir', label: 'Tanggal Lahir', type: 'date', required: true},
            {name: 'prodi', label: 'Program Studi', type: 'select', required: true, options: ['Manajemen S1', 'Akuntansi S1']},
            {name: 'semester', label: 'Semester', type: 'text', required: true, placeholder: 'IV/7'},
            {name: 'tahun_akademik', label: 'Tahun Akademik', type: 'text', required: true, placeholder: '2025/2026'},
            {name: 'nama_ortu', label: 'Nama Orang Tua/Wali', type: 'text', required: true},
            {name: 'nip_ortu', label: 'NIP/Karpeg Orang Tua', type: 'text', required: true},
            {name: 'pangkat_ortu', label: 'Pangkat/Golongan Orang Tua', type: 'text', required: true},
            {name: 'instansi_ortu', label: 'Instansi/Unit Kerja Orang Tua', type: 'text', required: true}
        ],
        signature: {enabled: true, title: 'Dekan', name: 'Erpi Rahman, S.E., M.Ak., CAP., CIAS., CGAP', nip: '9655765666130392'}
    },
    {
        id: 2,
        name: 'Surat Izin Penelitian',
        description: 'Untuk penelitian skripsi/tesis mahasiswa',
        icon: 'fas fa-microscope',
        color: 'success',
        content: `Pimpinan Fakultas Ekonomi dan Bisnis Universitas Sebelas April (UNSAP) Sumedang menerangkan bahwa:

Nama         : {{form.nama_mahasiswa}}
NIM          : {{form.nim}}
Jurusan      : {{form.prodi}}
TK/SMT       : {{form.semester}}
Jenjang      : {{form.jenjang}}
Judul Skripsi: {{form.judul_skripsi}}

Dalam rangka penulisan skripsi/tesis, mahasiswa tersebut bermaksud melaksanakan penelitian ke tempat yang Bapak/Ibu pimpin. Kami berharap Bapak/Ibu dapat mengizinkan mahasiswa yang bersangkutan untuk melaksanakan penelitian.

Atas perhatian dan kerjasama yang baik, kami sampaikan terima kasih.`,
        fields: [
            {name: 'nama_mahasiswa', label: 'Nama Lengkap Mahasiswa', type: 'text', required: true},
            {name: 'nim', label: 'NIM', type: 'text', required: true},
            {name: 'prodi', label: 'Program Studi', type: 'select', required: true, options: ['Manajemen S1', 'Akuntansi S1']},
            {name: 'semester', label: 'Semester', type: 'text', required: true, placeholder: '4/VII'},
            {name: 'jenjang', label: 'Jenjang', type: 'select', required: true, options: ['S-1', 'S-2', 'S-3']},
            {name: 'judul_skripsi', label: 'Judul Skripsi/Tesis', type: 'textarea', required: true}
        ],
        signature: {enabled: true, title: 'Dekan', name: 'Erpi Rahman, S.E., M.Ak., CAP., CIAS., CGAP', nip: '9655765666130392'}
    },
    {
        id: 3,
        name: 'Surat Izin Magang Kelompok',
        description: 'Untuk magang/observasi berkelompok',
        icon: 'fas fa-users',
        color: 'info',
        content: `Pimpinan Fakultas Ekonomi dan Bisnis Universitas Sebelas April (UNSAP) Sumedang menerangkan bahwa mahasiswa berikut:

{{form.daftar_mahasiswa}}

Mahasiswa tersebut bermaksud melaksanakan magang/observasi di tempat yang Bapak/Ibu pimpin.
Dengan jangka waktu dari {{form.periode_mulai}} s/d {{form.periode_selesai}}.

Kami berharap Bapak/Ibu dapat mengizinkan mahasiswa yang bersangkutan untuk melaksanakan magang.

Atas perhatian dan kerjasama yang baik, kami sampaikan terima kasih.`,
        fields: [
            {name: 'daftar_mahasiswa', label: 'Daftar Mahasiswa (pisahkan dengan enter)', type: 'textarea', required: true, placeholder: '1. Nama - NIM - Prodi\n2. Nama - NIM - Prodi'},
            {name: 'periode_mulai', label: 'Periode Mulai', type: 'date', required: true},
            {name: 'periode_selesai', label: 'Periode Selesai', type: 'date', required: true}
        ],
        signature: {enabled: true, title: 'Dekan', name: 'Erpi Rahman, S.E., M.Ak., CAP., CIAS., CGAP', nip: '9655765666130392'}
    },
    {
        id: 4,
        name: 'Surat Keterangan Aktif Kuliah',
        description: 'Menerangkan bahwa mahasiswa aktif kuliah',
        icon: 'fas fa-file-signature',
        color: 'warning',
        content: `Pimpinan Fakultas Ekonomi dan Bisnis Universitas Sebelas April (UNSAP) Sumedang menerangkan bahwa:

Nama            : {{form.nama_mahasiswa}}
Tempat, Tgl Lahir: {{form.tempat_lahir}}, {{form.tanggal_lahir}}
Alamat          : {{form.alamat}}
NIM             : {{form.nim}}
Program Studi   : {{form.prodi}}
Tingkat/Semester: {{form.semester}}
Tahun Akademik  : {{form.tahun_akademik}}
Tahun Masuk     : {{form.tahun_masuk}}

Adalah benar terdaftar sebagai mahasiswa aktif di Fakultas Ekonomi dan Bisnis Universitas Sebelas April (UNSAP) Sumedang.

Demikian surat keterangan ini dibuat untuk digunakan sebagaimana mestinya.`,
        fields: [
            {name: 'nama_mahasiswa', label: 'Nama Lengkap', type: 'text', required: true},
            {name: 'tempat_lahir', label: 'Tempat Lahir', type: 'text', required: true},
            {name: 'tanggal_lahir', label: 'Tanggal Lahir', type: 'date', required: true},
            {name: 'alamat', label: 'Alamat Lengkap', type: 'textarea', required: true},
            {name: 'nim', label: 'NIM', type: 'text', required: true},
            {name: 'prodi', label: 'Program Studi', type: 'select', required: true, options: ['Manajemen S1', 'Akuntansi S1']},
            {name: 'semester', label: 'Tingkat/Semester', type: 'text', required: true, placeholder: 'II/3'},
            {name: 'tahun_akademik', label: 'Tahun Akademik', type: 'text', required: true, placeholder: '2025/2026'},
            {name: 'tahun_masuk', label: 'Tahun Masuk', type: 'number', required: true, placeholder: '2024'}
        ],
        signature: {enabled: true, title: 'Dekan', name: 'Erpi Rahman, S.E., M.Ak., CAP., CIAS., CGAP', nip: '9655765666130392'}
    },
    {
        id: 5,
        name: 'Surat Izin Observasi',
        description: 'Untuk observasi penelitian kelompok',
        icon: 'fas fa-binoculars',
        color: 'danger',
        content: `Pimpinan Fakultas Ekonomi dan Bisnis Universitas Sebelas April menerangkan bahwa nama mahasiswa berikut:

{{form.daftar_mahasiswa}}

Syarat Tugas MK: {{form.mata_kuliah}}

Mahasiswa tersebut bermaksud melaksanakan observasi penelitian di tempat yang Bapak/Ibu pimpin. Dengan waktu pelaksanaan observasi penelitian dari {{form.periode_mulai}} s/d {{form.periode_selesai}}.

Kami berharap Bapak/Ibu dapat mengizinkan mahasiswa yang bersangkutan untuk melaksanakan observasi penelitian.

Atas perhatian dan kerjasama yang baik, kami sampaikan terima kasih.`,
        fields: [
            {name: 'daftar_mahasiswa', label: 'Daftar Mahasiswa', type: 'textarea', required: true},
            {name: 'mata_kuliah', label: 'Mata Kuliah', type: 'text', required: true},
            {name: 'periode_mulai', label: 'Periode Mulai', type: 'date', required: true},
            {name: 'periode_selesai', label: 'Periode Selesai', type: 'date', required: true}
        ],
        signature: {enabled: true, title: 'Dekan', name: 'Dr. Ayi Srie Yuniawati, S.E., M.Ak., CAP., Dipl.FIM', nip: '5955755656230122'}
    },
    {
        id: 6,
        name: 'Custom (Buat Sendiri)',
        description: 'Buat template dari nol sesuai kebutuhan',
        icon: 'fas fa-plus-circle',
        color: 'secondary',
        content: '',
        fields: [],
        signature: {enabled: false}
    }
];