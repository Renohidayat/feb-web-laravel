<div class="mb-6 print:mb-4">
    {{-- TAMPILAN WEB --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden print:hidden">
        <div class="bg-gradient-to-r from-orange-50 to-amber-50 px-4 py-3 border-b border-slate-200">
            <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-clipboard-list text-orange-500"></i> 
                Rincian Permohonan
            </h3>
        </div>
        
        <div class="p-4 space-y-3">
            @if($submission->template && is_array($submission->template->form_fields))
                @foreach($submission->template->form_fields as $index => $field)
                    @php
                        $fieldName = $field['name'] ?? 'field_' . $index;
                        $answer = $submission->form_data[$fieldName] ?? '-';
                    @endphp
                    
                    <div class="flex gap-3 py-2 border-b border-slate-100 last:border-0">
                        <div class="w-40 flex-shrink-0">
                            <span class="text-xs font-semibold text-slate-600">
                                {{ $field['label'] ?? 'Keterangan ' . ($index + 1) }}
                            </span>
                        </div>
                        <div class="flex-1">
                            <span class="text-sm text-slate-800">
                                @if(is_array($answer))
                                    @foreach($answer as $v) 
                                        <span class="block">{{ $v }}</span>
                                    @endforeach
                                @else
                                    {{ $answer }}
                                @endif
                            </span>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- TAMPILAN PRINT (HANYA JIKA ADA DATA TAMBAHAN YANG TIDAK DI TEMPLATE) --}}
    {{-- Biasanya tidak perlu karena sudah di-render di content_template --}}
</div>