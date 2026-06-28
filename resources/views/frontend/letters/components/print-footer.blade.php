<div class="hidden print:block" style="font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; margin-top: 20px;">
    
    {{-- KALIMAT PENUTUP (Opsional - jika tidak ada di template) --}}
    @if(!str_contains($submission->template->content_template ?? '', 'Demikian'))
    <div style="text-align: justify; line-height: 1.5; margin-bottom: 40px;">
        <p style="margin: 0; text-indent: 40px;">
            Demikian surat keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.
        </p>
    </div>
    @endif

    {{-- AREA TANDA TANGAN (Hanya jika TIDAK ada di template) --}}
    @if($submission->template && $submission->template->requires_approval_signature)
        @if(!str_contains($submission->template->content_template ?? '', 'Sumedang'))
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; page-break-inside: avoid;">
            <tr>
                <td style="width: 40%;">&nbsp;</td>
                
                <td style="width: 60%; vertical-align: top; text-align: center; padding-left: 20px;">
                    <p style="margin: 0 0 5px 0; line-height: 1.5;">
                        Sumedang, {{ $submission->submitted_at->locale('id')->isoFormat('D MMMM YYYY') }}
                    </p>

                    <p style="margin: 0 0 70px 0; line-height: 1.5;">
                        <strong>{{ $submission->template->approval_title ?? 'Dekan' }},</strong>
                    </p>
                    
                    <div style="text-align: center;">
                        <span style="font-weight: bold; text-decoration: underline; text-decoration-style: solid; text-underline-offset: 3px;">
                            {{ $submission->status === 'approved' ? ($submission->template->approval_name ?? '( .................................. )') : '( .................................. )' }}
                        </span>
                        @if(isset($submission->template->approval_nip))
                        <p style="margin: 5px 0 0 0; font-size: 11pt;">
                            {{ $submission->template->approval_nip }}
                        </p>
                        @endif
                    </div>
                </td>
            </tr>
        </table>
        @endif
    @endif

    {{-- FOOTER DOKUMEN --}}
    <div style="margin-top: 50px; page-break-inside: avoid; border-top: 1px solid #333; padding-top: 10px;">
        <table style="width: 100%; font-size: 9pt; font-style: italic; color: #444;">
            <tr>
                <td style="text-align: left; width: 70%;">
                    Dokumen ini dicetak secara otomatis dari Sistem Administrasi Digital FEB UNSAP.<br>
                    <span style="font-weight: normal;">Validitas data dapat diverifikasi melalui kode di samping.</span>
                </td>
                <td style="text-align: right; vertical-align: bottom; width: 30%;">
                    <div>Kode: <strong style="color: #000;">#{{ str_pad($submission->id, 6, '0', STR_PAD_LEFT) }}</strong></div>
                    <div style="font-size: 8pt; margin-top: 2px;">{{ now()->locale('id')->isoFormat('D MMM YYYY, HH:mm') }} WIB</div>
                </td>
            </tr>
        </table>
    </div>
</div>
