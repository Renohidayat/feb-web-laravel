<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LetterTemplate;
use App\Models\LetterSubmission;
use App\Http\Requests\StoreLetterSubmissionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LetterSubmissionController extends Controller
{
    public function index()
    {
        $templates = LetterTemplate::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $submissions = collect();
        
        if (auth()->check()) {
            $submissions = LetterSubmission::where('user_id', auth()->id())
                ->with(['template', 'processedBy'])
                ->latest()
                ->paginate(10);
        }

        return view('frontend.letters.index', compact('templates', 'submissions'));
    }

    public function create(LetterTemplate $template)
    {
        if (!$template->is_active) {
            return redirect()->route('letters.index')
                ->with('error', 'Template surat tidak tersedia.');
        }

        return view('frontend.letters.create', compact('template'));
    }

    /**
     * Store new submission
     * ✅ UPDATED: Handle students data & convert ke HTML table
     */
    public function store(StoreLetterSubmissionRequest $request)
    {
        $validated = $request->validated();
        $user = auth()->user();
        $template = LetterTemplate::findOrFail($validated['letter_template_id']);

        // ========================================
        // PREPARE FORM DATA
        // ========================================
        $formData = $validated['form_data'];
        
        // ========================================
        // HANDLE STUDENTS DATA
        // ========================================
        if ($request->has('students') && is_array($request->students)) {
            $studentsArray = array_filter($request->students); // Remove empty entries
            
            if (!empty($studentsArray)) {
                // Generate HTML table dari students data
                $studentsTableHtml = $this->generateStudentsTable($studentsArray);
                
                // Cari field name yang type 'students' di template
                $studentsFieldLabel = $this->findStudentsFieldLabel($template);
                
                if ($studentsFieldLabel) {
                    // Masukkan table HTML ke form_data dengan key sesuai label field
                    $formData[$studentsFieldLabel] = $studentsTableHtml;
                }
            }
        }

        // ========================================
        // CREATE SUBMISSION
        // ========================================
        $submissionData = [
            'letter_template_id' => $validated['letter_template_id'],
            'user_id' => $user->id,
            'nama_mahasiswa' => $formData['Nama Mahasiswa'] ?? $formData['nama_mahasiswa'] ?? $user->name,
            'nim' => $formData['NIM'] ?? $formData['nim'] ?? null,
            'prodi' => $formData['Prodi'] ?? $formData['prodi'] ?? $formData['Program Studi'] ?? null,
            'email' => $user->email,
            'no_hp' => $user->phone ?? null,
            'form_data' => $formData,
            'students' => $request->input('students', []), // Save raw students data juga
            'status' => 'pending',
            'submitted_at' => now(),
        ];

        // Handle file uploads
        if ($request->hasFile('attachments')) {
            $attachmentPaths = [];
            foreach ($request->file('attachments') as $file) {
                $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs(
                    'letter-attachments/' . $user->id . '/' . date('Y/m'),
                    $filename,
                    'public'
                );
                $attachmentPaths[] = $path;
            }
            $submissionData['attachments'] = $attachmentPaths;
        }

        $submission = LetterSubmission::create($submissionData);

        return redirect()->route('letters.show', $submission)
            ->with('success', 'Pengajuan surat berhasil dikirim!');
    }

    /**
     * ✅ NEW METHOD: Generate HTML table dari students data
     */
    private function generateStudentsTable(array $studentsData): string
    {
        if (empty($studentsData)) {
            return '-';
        }
        
        // Start table dengan styling untuk print
        $html = '<table style="width:100%; border-collapse:collapse; border:1px solid #000; margin:10px 0;">';
        
        // Header
        $html .= '<thead>';
        $html .= '<tr style="background-color:#f5f5f5;">';
        $html .= '<th style="border:1px solid #000; padding:8px; text-align:center; font-weight:bold;">No</th>';
        $html .= '<th style="border:1px solid #000; padding:8px; text-align:center; font-weight:bold;">Nama</th>';
        $html .= '<th style="border:1px solid #000; padding:8px; text-align:center; font-weight:bold;">NPM</th>';
        $html .= '<th style="border:1px solid #000; padding:8px; text-align:center; font-weight:bold;">Tkt/Semester</th>';
        $html .= '<th style="border:1px solid #000; padding:8px; text-align:center; font-weight:bold;">Jurusan</th>';
        $html .= '<th style="border:1px solid #000; padding:8px; text-align:center; font-weight:bold;">Jenjang</th>';
        $html .= '</tr>';
        $html .= '</thead>';
        
        // Body
        $html .= '<tbody>';
        $no = 1;
        foreach ($studentsData as $student) {
            if (empty($student['nama'])) continue; // Skip empty rows
            
            $html .= '<tr>';
            $html .= '<td style="border:1px solid #000; padding:8px; text-align:center;">' . $no++ . '</td>';
            $html .= '<td style="border:1px solid #000; padding:8px;">' . e($student['nama'] ?? '-') . '</td>';
            $html .= '<td style="border:1px solid #000; padding:8px; text-align:center;">' . e($student['npm'] ?? '-') . '</td>';
            $html .= '<td style="border:1px solid #000; padding:8px; text-align:center;">' . e($student['semester'] ?? '-') . '</td>';
            $html .= '<td style="border:1px solid #000; padding:8px;">' . e($student['jurusan'] ?? '-') . '</td>';
            $html .= '<td style="border:1px solid #000; padding:8px; text-align:center;">' . e($student['jenjang'] ?? '-') . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody>';
        
        $html .= '</table>';
        
        return $html;
    }

    /**
     * ✅ NEW METHOD: Cari label field yang type 'students'
     */
    private function findStudentsFieldLabel(LetterTemplate $template): ?string
    {
        if (!is_array($template->form_fields)) {
            return null;
        }
        
        foreach ($template->form_fields as $field) {
            if (isset($field['type']) && $field['type'] === 'students') {
                return $field['label'] ?? 'Daftar Mahasiswa';
            }
        }
        
        return null;
    }

    public function show(LetterSubmission $submission)
    {
        if ($submission->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $submission->load(['template', 'user', 'processedBy']);

        return view('frontend.letters.show', compact('submission'));
    }

    public function cancel(LetterSubmission $submission)
    {
        if ($submission->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        if ($submission->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status pending yang dapat dibatalkan.');
        }

        $submission->update([
            'status' => 'cancelled',
            'processed_at' => now(),
        ]);

        return redirect()->route('letters.index')
            ->with('success', 'Pengajuan surat berhasil dibatalkan.');
    }

    public function download(LetterSubmission $submission)
    {
        if ($submission->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        if (!$submission->generated_letter_path) {
            return back()->with('error', 'Surat belum dihasilkan.');
        }

        if (!Storage::disk('public')->exists($submission->generated_letter_path)) {
            return back()->with('error', 'File surat tidak ditemukan.');
        }

        $filename = 'Surat_' 
            . Str::slug($submission->template->title ?? 'dokumen') 
            . '_' . $submission->id 
            . '.pdf';

        return Storage::disk('public')->download(
            $submission->generated_letter_path,
            $filename
        );
    }

    public function downloadAttachment(LetterSubmission $submission, $index)
    {
        if ($submission->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $attachments = $submission->attachments ?? [];

        if (!isset($attachments[$index])) {
            abort(404, 'Lampiran tidak ditemukan');
        }

        $path = $attachments[$index];

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'File lampiran tidak ditemukan');
        }

        $filename = 'Lampiran_' . ($index + 1) . '_' . basename($path);

        return Storage::disk('public')->download($path, $filename);
    }
}