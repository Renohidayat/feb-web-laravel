<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LetterSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // ← Install: composer require barryvdh/laravel-dompdf

class LetterSubmissionController extends Controller
{
    /**
     * Display list of submissions with filters
     */
    public function index(Request $request)
    {
        $query = LetterSubmission::with('user', 'template')->latest();
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by template
        if ($request->filled('template_id')) {
            $query->where('letter_template_id', $request->template_id);
        }
        
        // Search by name or NIM
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_mahasiswa', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        $submissions = $query->paginate(20)->withQueryString();

        // Statistics
        $stats = [
            'total' => LetterSubmission::count(),
            'pending' => LetterSubmission::where('status', 'pending')->count(),
            'processing' => LetterSubmission::where('status', 'processing')->count(),
            'approved' => LetterSubmission::where('status', 'approved')->count(),
            'rejected' => LetterSubmission::where('status', 'rejected')->count(),
        ];

        return view('admin.letter-submissions.index', compact('submissions', 'stats'));
    }

    /**
     * Show submission detail
     */
    public function show(LetterSubmission $letterSubmission)
    {
        $letterSubmission->load('user', 'template', 'processedBy');
        
        return view('admin.letter-submissions.show', [
            'submission' => $letterSubmission
        ]);
    }

    /**
     * Update submission status (approve/reject)
     */
    public function approve(Request $request, LetterSubmission $letterSubmission)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,processing',
            'admin_notes' => 'nullable|string|max:1000',
            'letter_number' => 'nullable|string|max:255',
        ]);

        // Validasi khusus untuk rejected
        if ($request->status === 'rejected' && empty($request->admin_notes)) {
            return back()->with('error', 'Alasan penolakan wajib diisi!');
        }

        // Update data submission
        $updateData = [
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            'processed_at' => now(),
            'processed_by' => auth()->id(),
        ];

        // Jika approved, generate nomor surat jika belum ada
        if ($request->status === 'approved') {
            if ($request->filled('letter_number')) {
                $updateData['letter_number'] = $request->letter_number;
            } elseif (empty($letterSubmission->letter_number)) {
                $updateData['letter_number'] = $this->generateLetterNumber($letterSubmission);
            }
            
            // Generate PDF surat (opsional)
            // $this->generateLetterPDF($letterSubmission);
        }

        $letterSubmission->update($updateData);

        // Log activity (jika pakai spatie/laravel-activitylog)
        // activity()
        //     ->causedBy(auth()->user())
        //     ->performedOn($letterSubmission)
        //     ->withProperties([
        //         'status' => $request->status,
        //         'admin_notes' => $request->admin_notes
        //     ])
        //     ->log('Submission status updated');

        $message = match($request->status) {
            'approved' => 'Pengajuan berhasil disetujui!',
            'rejected' => 'Pengajuan berhasil ditolak.',
            'processing' => 'Status diubah menjadi sedang diproses.',
            default => 'Status berhasil diupdate.'
        };

        return back()->with('success', $message);
    }

    /**
     * Bulk approve submissions
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'submission_ids' => 'required|array',
            'submission_ids.*' => 'exists:letter_submissions,id',
        ]);

        $count = 0;
        foreach ($request->submission_ids as $id) {
            $submission = LetterSubmission::find($id);
            
            if ($submission && $submission->status === 'pending') {
                $submission->update([
                    'status' => 'approved',
                    'processed_at' => now(),
                    'processed_by' => auth()->id(),
                    'letter_number' => $this->generateLetterNumber($submission),
                ]);
                $count++;
            }
        }

        return back()->with('success', "{$count} pengajuan berhasil disetujui!");
    }

    /**
     * Delete submission
     */
    public function destroy(LetterSubmission $letterSubmission)
    {
        // Hapus file attachments jika ada
        if ($letterSubmission->attachments) {
            foreach ($letterSubmission->attachments as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }

        // Hapus generated letter jika ada
        if ($letterSubmission->generated_letter_path) {
            if (Storage::disk('public')->exists($letterSubmission->generated_letter_path)) {
                Storage::disk('public')->delete($letterSubmission->generated_letter_path);
            }
        }

        $letterSubmission->delete();

        return redirect()->route('admin.letter-submissions.index')
            ->with('success', 'Pengajuan berhasil dihapus');
    }

    /**
     * Bulk delete submissions
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'submission_ids' => 'required|array',
            'submission_ids.*' => 'exists:letter_submissions,id',
        ]);

        $count = 0;
        foreach ($request->submission_ids as $id) {
            $submission = LetterSubmission::find($id);
            
            if ($submission) {
                // Hapus files
                if ($submission->attachments) {
                    foreach ($submission->attachments as $path) {
                        Storage::disk('public')->delete($path);
                    }
                }
                if ($submission->generated_letter_path) {
                    Storage::disk('public')->delete($submission->generated_letter_path);
                }
                
                $submission->delete();
                $count++;
            }
        }

        return back()->with('success', "{$count} pengajuan berhasil dihapus!");
    }

    /**
     * Generate unique letter number
     */
    private function generateLetterNumber(LetterSubmission $submission)
    {
        $template = $submission->template;
        $prefix = $template->letter_number_prefix ?? 'B/FEB-UNSAP';
        
        // Format: B/001/FEB-UNSAP/I/2025
        $year = now()->year;
        $month = now()->month;
        $romanMonth = $this->toRoman($month);
        
        // Get last number for this year
        $lastNumber = LetterSubmission::whereYear('created_at', $year)
            ->whereNotNull('letter_number')
            ->where('letter_template_id', $submission->letter_template_id)
            ->count() + 1;
        
        $number = str_pad($lastNumber, 3, '0', STR_PAD_LEFT);
        
        return "{$prefix}/{$number}/{$romanMonth}/{$year}";
    }

    /**
     * Convert number to Roman numeral
     */
    private function toRoman($num)
    {
        $map = [
            12 => 'XII', 11 => 'XI', 10 => 'X', 9 => 'IX', 8 => 'VIII',
            7 => 'VII', 6 => 'VI', 5 => 'V', 4 => 'IV', 3 => 'III',
            2 => 'II', 1 => 'I'
        ];
        
        return $map[$num] ?? 'I';
    }

    /**
     * Generate PDF from submission (optional)
     */
    private function generateLetterPDF(LetterSubmission $submission)
    {
        try {
            $pdf = Pdf::loadView('pdf.letter', [
                'submission' => $submission->load('template', 'user')
            ]);
            
            $filename = 'surat_' . $submission->id . '_' . time() . '.pdf';
            $path = 'letters/' . date('Y/m') . '/' . $filename;
            
            Storage::disk('public')->put($path, $pdf->output());
            
            $submission->update([
                'generated_letter_path' => $path
            ]);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to generate PDF: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Export submissions to Excel (optional - requires maatwebsite/excel)
     */
    public function export(Request $request)
    {
        // return Excel::download(new SubmissionsExport($request->all()), 'submissions.xlsx');
    }

    /**
     * Print preview submission
     */
    public function print(LetterSubmission $letterSubmission)
    {
        $letterSubmission->load('user', 'template', 'processedBy');
        
        return view('admin.letter-submissions.print', [
            'submission' => $letterSubmission
        ]);
    }
}