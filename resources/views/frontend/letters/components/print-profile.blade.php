{{-- resources/views/frontend/letters/components/print-profile.blade.php --}}

<div class="mb-6 print:mb-2" style="font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000;">
    
    <div class="bg-white rounded-xl border border-slate-200 p-5 print:p-0 print:border-none print:shadow-none print:bg-transparent print:rounded-none">
        
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 0;">
            {{-- Nama --}}
            <tr>
                <td style="width: 160px; vertical-align: top; padding: 4px 0; print:padding: 2px 0 2px 20px;">
                    <span class="font-medium text-slate-500 print:text-black print:font-normal">Nama Lengkap</span>
                </td>
                <td style="width: 20px; vertical-align: top; padding: 4px 0; text-align: center; print:padding: 2px 0;">:</td>
                <td style="vertical-align: top; padding: 4px 0; font-weight: 600; color: #1e293b; print:font-weight: normal; print:color: #000; print:padding: 2px 0;">
                    {{-- ✅ AMBIL DARI FORM_DATA --}}
                    {{ $submission->form_data['nama_mahasiswa'] ?? $submission->nama_mahasiswa ?? '-' }}
                </td>
            </tr>

            {{-- NIM --}}
            <tr>
                <td style="width: 160px; vertical-align: top; padding: 4px 0; print:padding: 2px 0 2px 20px;">
                    <span class="font-medium text-slate-500 print:text-black print:font-normal">NIM</span>
                </td>
                <td style="width: 20px; vertical-align: top; padding: 4px 0; text-align: center; print:padding: 2px 0;">:</td>
                <td style="vertical-align: top; padding: 4px 0; print:padding: 2px 0;">
                    {{ $submission->form_data['nim'] ?? $submission->nim ?? '-' }}
                </td>
            </tr>

            {{-- Program Studi --}}
            <tr>
                <td style="width: 160px; vertical-align: top; padding: 4px 0; print:padding: 2px 0 2px 20px;">
                    <span class="font-medium text-slate-500 print:text-black print:font-normal">Program Studi</span>
                </td>
                <td style="width: 20px; vertical-align: top; padding: 4px 0; text-align: center; print:padding: 2px 0;">:</td>
                <td style="vertical-align: top; padding: 4px 0; print:padding: 2px 0;">
                    {{ $submission->form_data['prodi'] ?? $submission->prodi ?? '-' }}
                </td>
            </tr>

            {{-- Semester --}}
            <tr>
                <td style="width: 160px; vertical-align: top; padding: 4px 0; print:padding: 2px 0 2px 20px;">
                    <span class="font-medium text-slate-500 print:text-black print:font-normal">Semester</span>
                </td>
                <td style="width: 20px; vertical-align: top; padding: 4px 0; text-align: center; print:padding: 2px 0;">:</td>
                <td style="vertical-align: top; padding: 4px 0; print:padding: 2px 0;">
                    {{ $submission->form_data['semester'] ?? '-' }}
                </td>
            </tr>
        </table>
    </div>
</div>

{{-- Pembuka (hanya print) --}}
<div class="hidden print:block mb-4" style="font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; text-align: justify; margin-top: 15px;">
    <p style="margin: 0;">
        Melalui surat ini, saya bermaksud untuk mengajukan permohonan <strong>{{ strtolower($submission->template->title ?? 'surat') }}</strong> sesuai dengan kebutuhan dan ketentuan yang berlaku. Sebagai bahan pertimbangan Bapak/Ibu, berikut saya sampaikan rincian data dan informasi yang diperlukan:
    </p>
</div>