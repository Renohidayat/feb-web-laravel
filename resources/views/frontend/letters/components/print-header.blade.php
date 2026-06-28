{{-- resources/views/frontend/letters/components/print-header.blade.php --}}

<div class="hidden print:block mb-8" style="font-family: 'Times New Roman', Times, serif; color: #000;">
    {{-- Header Container --}}
    <table class="w-full" style="width: 100%; border-collapse: collapse; margin-bottom: 2px;">
        <tr>
            <td style="width: 15%; vertical-align: middle; text-align: left;">
                <img src="{{ asset('assets/img/logo/logo.png') }}" 
                     alt="Logo" 
                     style="width: 90px; height: auto; object-fit: contain;"
                     onerror="this.style.display='none'">
            </td>

            <td style="width: 70%; vertical-align: middle; text-align: center;">
                <h2 style="font-size: 18px; font-weight: bold; margin: 0; line-height: 1.2; letter-spacing: 1px;">
                    {{ $submission->template->institution_name ?? 'UNIVERSITAS SEBELAS APRIL' }}
                </h2>
                <h1 style="font-size: 22px; font-weight: bold; margin: 5px 0; text-transform: uppercase; line-height: 1.2;">
                    {{ $submission->template->faculty_name ?? 'FAKULTAS EKONOMI DAN BISNIS' }}
                </h1>
                <p style="font-size: 11px; margin: 0; line-height: 1.3; font-style: normal;">
                    Kampus Jalan Angkrek Situ 19 Sumedang Telepon: (0261) 202911 ext. 104<br>
                    Faksimile: (0261) 210223 Website: <span style="color: #0066cc;">https://unsap.ac.id</span>
                </p>
            </td>

            <td style="width: 15%; text-align: right;">&nbsp;</td>
        </tr>
    </table>

    {{-- Garis Pembatas --}}
    <div style="border-top: 3px solid #000; border-bottom: 1px solid #000; height: 3px; margin-bottom: 25px;"></div>

    {{-- ❌ HAPUS BAGIAN INI karena sudah ada di template --}}
    {{--
    <div style="text-align: center; margin-bottom: 30px;">
        <h3>SURAT IZIN...</h3>
        <p>Nomor: ...</p>
    </div>
    
    <div style="margin-bottom: 16px;">
        <p>Yang bertanda tangan di bawah ini:</p>
    </div>
    --}}
</div>