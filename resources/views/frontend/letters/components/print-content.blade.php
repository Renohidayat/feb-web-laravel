{{-- resources/views/frontend/letters/components/print-content.blade.php --}}

{{-- Render HANYA 1x content dari template --}}
@if($submission->template && $submission->template->content_template)
    <div class="hidden print:block mb-6" style="font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; line-height: 1.8;">
        {!! $submission->template->getRenderedContent($submission) !!}
    </div>
@endif