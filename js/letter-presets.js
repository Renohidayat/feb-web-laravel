/**
 * DATABASE TEMPLATE SURAT (PRESETS)
 * Format: ID, Judul, Deskripsi, Isi HTML, dan Field Form Default
 */

const LETTER_PRESETS = {
    1: { // TUNJANGAN ORTU
        title: 'Surat Keterangan Masih Kuliah (Ortu)',
        desc: 'Untuk keperluan tunjangan gaji orang tua (PNS/TNI/Polri).',
        content: `
            <p style="text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 0;">SURAT PERNYATAAN MASIH KULIAH</p>
            <p style="text-align: center; margin-top: 0;">Nomor: {{ nomor_surat }}</p>
            <br>
            <p>Yang bertanda tangan di bawah ini:</p>
            <table style="width: 100%; border: none;">
                <tr><td style="width: 30%;">1. Nama</td><td>: {{ approval.name }}</td></tr>
                <tr><td>2. NIP/NIDN</td><td>: {{ approval.nip }}</td></tr>
                <tr><td>3. Jabatan</td><td>: {{ approval.title }}</td></tr>
                <tr><td>4. Unit Kerja</td><td>: Fakultas Ekonomi dan Bisnis</td></tr>
            </table>
            <p>Dengan ini menyatakan dengan sesungguhnya, bahwa:</p>
            <table style="width: 100%; border: none;">
                <tr><td style="width: 30%;">5. Nama</td><td>: <b>{{ form.nama_mahasiswa }}</b></td></tr>
                <tr><td>6. NIM</td><td>: {{ form.nim }}</td></tr>
                <tr><td>7. Prodi/Jurusan</td><td>: {{ form.prodi }}</td></tr>
                <tr><td>8. Semester</td><td>: {{ form.semester }}</td></tr>
                <tr><td>9. Tahun Akademik</td><td>: {{ form.tahun_akademik }}</td></tr>
            </table>
            <p>Dan Orang Tua/Wali anak tersebut adalah:</p>
            <table style="width: 100%; border: none;">
                <tr><td style="width: 30%;">10. Nama Orang Tua</td><td>: {{ form.nama_orang_tua }}</td></tr>
                <tr><td>11. NIP/NRP</td><td>: {{ form.nip_orang_tua }}</td></tr>
                <tr><td>12. Instansi</td><td>: {{ form.instansi_orang_tua }}</td></tr>
                <tr><td>13. Pangkat/Gol.</td><td>: {{ form.pangkat_orang_tua }}</td></tr>
            </table>
            <p>Demikian Surat Pernyataan ini dibuat dengan sesungguhnya.</p>
        `,
        // Field otomatis ditambahkan ke Form Builder
        fields: [
            {l: 'Nama Mahasiswa', t: 'text', r: true},
            {l: 'NIM', t: 'number', r: true},
            {l: 'Prodi', t: 'select', r: true, o: ['Akuntansi S1', 'Manajemen S1']},
            {l: 'Semester', t: 'number', r: true},
            {l: 'Tahun Akademik', t: 'text', r: true, p: 'Contoh: 2025/2026'},
            {l: 'Nama Orang Tua', t: 'text', r: true},
            {l: 'NIP Orang Tua', t: 'text', r: true},
            {l: 'Instansi Orang Tua', t: 'text', r: true},
            {l: 'Pangkat Orang Tua', t: 'text', r: true}
        ],
        signature: {
            title: 'Dekan',
            name: 'Erpi Rahman, S.E., M.Ak.',
            nip: 'NUPTK. 9655765666130392'
        }
    },
    2: { // IZIN PENELITIAN
        title: 'Surat Izin Penelitian Skripsi',
        desc: 'Surat pengantar permohonan riset ke instansi luar.',
        content: `
            <p>Kepada Yth.<br><b>{{ form.jabatan_tujuan }}</b><br>di<br>{{ form.nama_instansi }}</p>
            <p>Dengan hormat,</p>
            <p>Pimpinan Fakultas Ekonomi dan Bisnis Universitas Sebelas April (UNSAP) Sumedang menerangkan bahwa mahasiswa berikut:</p>
            <table style="width: 100%; margin-left: 20px;">
                <tr><td style="width: 150px;">Nama</td><td>: {{ form.nama_mahasiswa }}</td></tr>
                <tr><td>NIM</td><td>: {{ form.nim }}</td></tr>
                <tr><td>Prodi</td><td>: {{ form.prodi }}</td></tr>
                <tr><td>Semester</td><td>: {{ form.semester }}</td></tr>
            </table>
            <p>Bermaksud mengajukan permohonan izin penelitian dalam rangka penyusunan Skripsi dengan judul:</p>
            <p style="text-align: center; font-weight: bold; font-style: italic;">"{{ form.judul_skripsi }}"</p>
            <p>Kami berharap Bapak/Ibu dapat memberikan izin kepada mahasiswa yang bersangkutan.</p>
        `,
        fields: [
            {l: 'Nama Mahasiswa', t: 'text', r: true},
            {l: 'NIM', t: 'number', r: true},
            {l: 'Prodi', t: 'select', r: true, o: ['Akuntansi S1', 'Manajemen S1']},
            {l: 'Semester', t: 'number', r: true},
            {l: 'Jabatan Tujuan', t: 'text', r: true, p: 'Contoh: Kepala HRD'},
            {l: 'Nama Instansi', t: 'text', r: true, p: 'Contoh: PT. Telkom Indonesia'},
            {l: 'Judul Skripsi', t: 'textarea', r: true}
        ],
        signature: {
            title: 'Dekan',
            name: 'Erpi Rahman, S.E., M.Ak.',
            nip: 'NUPTK. 9655765666130392'
        }
    },
    3: { // MAGANG
        title: 'Surat Permohonan Magang/PKL',
        desc: 'Pengantar kerja praktik mahasiswa ke perusahaan.',
        content: `
            <p>Kepada Yth. Pimpinan<br><b>{{ form.nama_perusahaan }}</b><br>{{ form.alamat_perusahaan }}</p>
            <p>Dengan hormat,</p>
            <p>Kami memohon kesediaan Bapak/Ibu untuk menerima mahasiswa kami melaksanakan Kerja Praktik (Magang) atas nama:</p>
            <table style="width: 100%; border: 1px solid black; border-collapse: collapse; text-align: center;">
                <tr style="background: #eee;">
                    <th style="border: 1px solid black; padding: 5px;">Nama</th>
                    <th style="border: 1px solid black; padding: 5px;">NIM</th>
                    <th style="border: 1px solid black; padding: 5px;">Prodi</th>
                </tr>
                <tr>
                    <td style="border: 1px solid black; padding: 5px;">{{ form.nama_mahasiswa }}</td>
                    <td style="border: 1px solid black; padding: 5px;">{{ form.nim }}</td>
                    <td style="border: 1px solid black; padding: 5px;">{{ form.prodi }}</td>
                </tr>
            </table>
            <br>
            <p>Waktu pelaksanaan magang direncanakan mulai <b>{{ form.tanggal_mulai }}</b> s/d <b>{{ form.tanggal_selesai }}</b>.</p>
            <p>Atas perhatian dan kerja sama Bapak/Ibu, kami sampaikan terima kasih.</p>
        `,
        fields: [
            {l: 'Nama Mahasiswa', t: 'text', r: true},
            {l: 'NIM', t: 'number', r: true},
            {l: 'Prodi', t: 'select', r: true, o: ['Akuntansi S1', 'Manajemen S1']},
            {l: 'Nama Perusahaan', t: 'text', r: true},
            {l: 'Alamat Perusahaan', t: 'textarea', r: true},
            {l: 'Tanggal Mulai', t: 'date', r: true},
            {l: 'Tanggal Selesai', t: 'date', r: true}
        ],
        signature: {
            title: 'Dekan',
            name: 'Erpi Rahman, S.E., M.Ak.',
            nip: 'NUPTK. 9655765666130392'
        }
    }
};