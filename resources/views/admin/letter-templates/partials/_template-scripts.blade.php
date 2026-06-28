{{-- FILE: resources/views/admin/letter-templates/partials/_template-scripts.blade.php --}}

<script>
// Load Template Functions
function loadTemplate1() {
    document.querySelector('[name=title]').value = 'Surat Pernyataan Masih Kuliah';
    document.querySelector('[name=description]').value = 'Template surat pernyataan bahwa mahasiswa masih aktif kuliah';
    document.getElementById('contentTemplate').value = 
`Yang bertanda tangan di bawah ini:

Nama : @{{ nama_mahasiswa }}
NIM  : @{{ nim }}
Prodi: @{{ prodi }}

Dengan ini menyatakan bahwa saya masih aktif sebagai mahasiswa di Fakultas Ekonomi dan Bisnis Universitas Sebelas April.

Demikian surat pernyataan ini dibuat untuk digunakan sebagaimana mestinya.`;

    document.getElementById('templateLibrary').classList.add('d-none');
}

function loadTemplate2() {
    document.querySelector('[name=title]').value = 'Surat Izin Penelitian';
    document.querySelector('[name=description]').value = 'Template surat izin penelitian skripsi/tesis';
    document.getElementById('contentTemplate').value =
`Dengan hormat,

Sehubungan dengan akan dilaksanakannya penelitian oleh mahasiswa:

Nama : @{{ nama_mahasiswa }}
NIM  : @{{ nim }}
Prodi: @{{ prodi }}

Maka dengan ini kami mohon izin kepada Bapak/Ibu untuk memberikan izin penelitian di instansi yang dipimpin.

Atas perhatian Bapak/Ibu, kami ucapkan terima kasih.`;

    document.getElementById('templateLibrary').classList.add('d-none');
}

function loadTemplate3() {
    document.querySelector('[name=title]').value = 'Surat Keterangan Aktif Kuliah';
    document.querySelector('[name=description]').value = 'Template surat keterangan mahasiswa aktif';
    document.getElementById('contentTemplate').value =
`Yang bertanda tangan di bawah ini menerangkan bahwa:

Nama : @{{ nama_mahasiswa }}
NIM  : @{{ nim }}
Prodi: @{{ prodi }}

Adalah benar mahasiswa aktif Fakultas Ekonomi dan Bisnis Universitas Sebelas April.

Surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.`;

    document.getElementById('templateLibrary').classList.add('d-none');
}

function loadTemplate4() {
    document.querySelector('[name=title]').value = 'Surat Izin Observasi';
    document.querySelector('[name=description]').value = 'Template surat izin observasi lapangan';
    document.getElementById('contentTemplate').value =
`Dengan hormat,

Dalam rangka kegiatan observasi, mahasiswa:

Nama : @{{ nama_mahasiswa }}
NIM  : @{{ nim }}
Prodi: @{{ prodi }}

Akan melaksanakan observasi pada instansi Bapak/Ibu. Sehubungan dengan hal tersebut, kami mohon izin.

Atas kerja sama Bapak/Ibu, kami ucapkan terima kasih.`;

    document.getElementById('templateLibrary').classList.add('d-none');
}
</script>