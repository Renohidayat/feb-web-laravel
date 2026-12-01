<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accreditation;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AccreditationController extends Controller
{
    /**
     * Display listing with filters and statistics
     */
    public function index(Request $request)
    {
        $query = Accreditation::latest();

        // Filter by TYPE
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        // Filter by CATEGORY
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->current()->where('is_active', true);
                    break;
                case 'expired':
                    $query->expired();
                    break;
                case 'expiring':
                    $query->expiringSoon();
                    break;
                case 'historical':
                    $query->where('is_historical', true);
                    break;
            }
        }

        // Filter by grade
        if ($request->filled('grade')) {
            $query->byGrade($request->grade);
        }

        // Filter by program
        if ($request->filled('program')) {
            $query->byProgram($request->program);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('study_program', 'like', "%{$search}%")
                  ->orWhere('certificate_number', 'like', "%{$search}%")
                  ->orWhere('accreditation_body', 'like', "%{$search}%");
            });
        }

        $accreditations = $query->paginate(20)->withQueryString();

        // Statistics
        $stats = [
            'total' => Accreditation::count(),
            'active' => Accreditation::current()->where('is_active', true)->count(),
            'expired' => Accreditation::expired()->count(),
            'expiring' => Accreditation::expiringSoon()->count(),
            'historical' => Accreditation::where('is_historical', true)->count(),
            
            'pt' => Accreditation::perguruanTinggi()->current()->count(),
            'prodi' => Accreditation::programStudi()->current()->count(),
        ];

        // Get unique categories for filter dropdown
        $categories = Accreditation::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');

        return view('admin.accreditations.index', compact('accreditations', 'stats', 'categories'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $types = Accreditation::types();
        $categories = Accreditation::categories();
        $grades = Accreditation::grades();
        $bodies = Accreditation::accreditationBodies();
        
        return view('admin.accreditations.create', compact('types', 'categories', 'grades', 'bodies'));
    }

    /**
     * Store new accreditation with enhanced validation and file handling
     */
    public function store(Request $request)
    {
        $validated = $this->validateAccreditation($request);
        $uploadedFile = $this->uploadCertificateFile(
            $request,
            $validated['type'],
            $validated['study_program']
        );
        $validated['certificate_file'] = $uploadedFile;

        DB::beginTransaction();

        try {
            $accreditation = Accreditation::create($validated);

            DB::commit();

            Log::info('Accreditation created successfully', [
                'id' => $accreditation->id,
                'type' => $validated['type'],
                'program' => $validated['study_program'],
                'grade' => $validated['grade'],
                'is_historical' => $validated['is_historical'],
                'has_file' => $validated['certificate_file'] ? 'yes' : 'no',
                'user_id' => auth()->id()
            ]);

            $successMessage = 'Data akreditasi berhasil ditambahkan!';
            if ($validated['is_historical']) {
                $successMessage .= ' (Data langsung masuk ke Riwayat)';
            }

            return redirect()
                ->route('admin.accreditations.index')
                ->with('success', $successMessage);
        } catch (\Throwable $e) {
            DB::rollBack();

            if ($uploadedFile) {
                Storage::disk('public')->delete($uploadedFile);
                Log::info('Rolled back file upload', [
                    'file' => $uploadedFile
                ]);
            }

            Log::error('Database insert error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors([
                'error' => $this->friendlyDatabaseErrorMessage($e, 'menyimpan data')
            ])->withInput();
        }
    }

    /**
     * Show edit form
     */
    public function edit(Accreditation $accreditation)
    {
        $types = Accreditation::types();
        $categories = Accreditation::categories();
        $grades = Accreditation::grades();
        $bodies = Accreditation::accreditationBodies();

        return view('admin.accreditations.edit', compact('accreditation', 'types', 'categories', 'grades', 'bodies'));
    }

    /**
     * Update accreditation
     */
    public function update(Request $request, Accreditation $accreditation)
    {
        $validated = $this->validateAccreditation($request, $accreditation);
        $newUploadedFile = $this->uploadCertificateFile(
            $request,
            $validated['type'],
            $validated['study_program']
        );
        $oldFile = $accreditation->certificate_file;

        if ($newUploadedFile !== null) {
            $validated['certificate_file'] = $newUploadedFile;
        }

        DB::beginTransaction();

        try {
            $accreditation->update($validated);

            DB::commit();

            if ($newUploadedFile !== null && $oldFile && Storage::disk('public')->exists($oldFile)) {
                Storage::disk('public')->delete($oldFile);
                Log::info('Old file deleted', [
                    'file' => $oldFile,
                    'new_file' => $newUploadedFile
                ]);
            }

            Log::info('Accreditation updated successfully', [
                'id' => $accreditation->id,
                'type' => $accreditation->type,
                'program' => $accreditation->study_program,
                'is_historical' => $accreditation->is_historical,
                'user_id' => auth()->id()
            ]);

            $successMessage = 'Data akreditasi berhasil diupdate!';
            if ($validated['is_historical']) {
                $successMessage .= ' (Data sekarang masuk ke Riwayat)';
            }

            return redirect()
                ->route('admin.accreditations.index')
                ->with('success', $successMessage);
        } catch (\Throwable $e) {
            DB::rollBack();

            if ($newUploadedFile !== null) {
                Storage::disk('public')->delete($newUploadedFile);
                Log::info('Rolled back file upload during update', [
                    'file' => $newUploadedFile
                ]);
            }

            Log::error('Database update error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors([
                'error' => $this->friendlyDatabaseErrorMessage($e, 'mengupdate data')
            ])->withInput();
        }
    }

    /**
     * Validate and normalize accreditation payload for store and update.
     */
    private function validateAccreditation(Request $request, ?Accreditation $accreditation = null): array
    {
        $uniqueCertificateRule = Rule::unique('accreditations')
            ->where('type', $request->type)
            ->where('study_program', $request->study_program);

        if ($accreditation) {
            $uniqueCertificateRule->ignore($accreditation->id);
        }

        $validated = $request->validate([
            'type' => [
                'required',
                Rule::in(array_keys(Accreditation::types()))
            ],
            'category' => [
                'nullable',
                'string',
                'max:100'
            ],
            'study_program' => 'required|string|max:255',
            'grade' => [
                'required',
                Rule::in(array_keys(Accreditation::grades()))
            ],
            'accreditation_body' => 'required|string|max:100',
            'certificate_number' => [
                'nullable',
                'string',
                'max:100',
                $uniqueCertificateRule,
            ],
            'valid_from' => 'nullable|date|before_or_equal:valid_until',
            'valid_until' => 'required|date',
            'description' => 'nullable|string|max:2000',
            'certificate_file' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:5120',
            ],
            'is_active' => 'boolean',
            'is_historical' => 'boolean',
        ], [
            'type.required' => 'Tipe akreditasi wajib dipilih',
            'type.in' => 'Tipe akreditasi tidak valid',
            'study_program.required' => 'Nama program/institusi wajib diisi',
            'grade.required' => 'Peringkat akreditasi wajib dipilih',
            'accreditation_body.required' => 'Lembaga akreditasi wajib dipilih',
            'certificate_file.mimes' => 'File harus berupa PDF',
            'certificate_file.max' => 'Ukuran file maksimal 5MB',
            'certificate_number.unique' => 'Nomor sertifikat sudah terdaftar untuk tipe dan program ini',
            'valid_until.required' => 'Tanggal berlaku sampai wajib diisi',
            'valid_from.before_or_equal' => 'Tanggal berlaku dari harus sebelum atau sama dengan tanggal berlaku sampai',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['is_historical'] = $request->has('is_historical');

        if ($validated['is_historical']) {
            $validated['is_active'] = false;
        }

        if ($validated['type'] === Accreditation::TYPE_PT) {
            $validated['category'] = null;
        }

        return $validated;
    }

    /**
     * Validate and store an uploaded PDF certificate on the public disk.
     */
    private function uploadCertificateFile(Request $request, string $type, string $studyProgram): ?string
    {
        if (!$request->hasFile('certificate_file')) {
            return null;
        }

        $file = $request->file('certificate_file');

        if (!in_array($file->getMimeType(), ['application/pdf'], true)) {
            throw ValidationException::withMessages([
                'certificate_file' => 'File harus berupa PDF yang valid',
            ]);
        }

        if (strtolower($file->getClientOriginalExtension()) !== 'pdf') {
            throw ValidationException::withMessages([
                'certificate_file' => 'File harus memiliki ekstensi .pdf',
            ]);
        }

        if (!$file->isValid()) {
            throw ValidationException::withMessages([
                'certificate_file' => 'File tidak valid atau corrupt',
            ]);
        }

        try {
            $typePrefix = str_replace('_', '-', $type);
            $programSlug = Str::slug(Str::limit($studyProgram, 50));
            $filename = $typePrefix . '_' .
                        $programSlug . '_' .
                        time() . '_' .
                        uniqid() .
                        '.pdf';

            $path = $file->storeAs('accreditations', $filename, 'public');

            if (!$path || !Storage::disk('public')->exists($path)) {
                throw new \RuntimeException('Gagal menyimpan file ke storage');
            }

            Log::info('File uploaded successfully', [
                'filename' => $filename,
                'path' => $path,
                'size' => $file->getSize()
            ]);

            return $path;
        } catch (\Throwable $e) {
            Log::error('File upload error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw ValidationException::withMessages([
                'certificate_file' => 'Gagal mengupload file: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Convert database exceptions into user-friendly Indonesian messages without leaking raw SQL.
     */
    private function friendlyDatabaseErrorMessage(\Throwable $e, string $actionLabel): string
    {
        if ($e instanceof QueryException && ((int) ($e->errorInfo[1] ?? 0) === 1062 || str_contains($e->getMessage(), '1062'))) {
            if (str_contains($e->getMessage(), 'slug')) {
                return 'Terjadi duplikasi slug data akreditasi. Silakan coba lagi.';
            }

            return 'Nomor sertifikat sudah terdaftar untuk tipe dan program studi ini.';
        }

        return 'Terjadi kesalahan saat ' . $actionLabel . '. Silakan coba lagi atau hubungi administrator.';
    }

    /**
     * Delete accreditation
     */
    public function destroy(Accreditation $accreditation)
    {
        DB::beginTransaction();
        
        try {
            // Soft delete akan trigger model event untuk hapus file
            $accreditation->delete();
            
            DB::commit();
            
            Log::info('Accreditation deleted successfully', [
                'id' => $accreditation->id,
                'type' => $accreditation->type,
                'program' => $accreditation->study_program,
                'user_id' => auth()->id()
            ]);

            return redirect()
                ->route('admin.accreditations.index')
                ->with('success', 'Data akreditasi berhasil dihapus');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Delete error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Download certificate file
     */
    public function download(Accreditation $accreditation)
    {
        if (!$accreditation->certificate_file) {
            return back()->with('error', 'File sertifikat tidak tersedia');
        }
        
        if (!Storage::disk('public')->exists($accreditation->certificate_file)) {
            Log::warning('Certificate file not found', [
                'id' => $accreditation->id,
                'file' => $accreditation->certificate_file
            ]);
            
            return back()->with('error', 'File sertifikat tidak ditemukan di storage');
        }

        try {
            // Increment download counter
            $accreditation->incrementDownloads();

            $path = Storage::disk('public')->path($accreditation->certificate_file);
            
            // Generate friendly filename
            $name = $accreditation->type . '_' .
                    Str::slug($accreditation->study_program) . '_' . 
                    $accreditation->grade . '_' . 
                    $accreditation->valid_until->format('Y') . '.pdf';

            return response()->download($path, $name);
            
        } catch (\Exception $e) {
            Log::error('Download error', [
                'id' => $accreditation->id,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Terjadi kesalahan saat mengunduh file');
        }
    }

    /**
     * Restore soft-deleted accreditation
     */
    public function restore($id)
    {
        try {
            $accreditation = Accreditation::withTrashed()->findOrFail($id);
            $accreditation->restore();

            Log::info('Accreditation restored', [
                'id' => $id,
                'user_id' => auth()->id()
            ]);

            return back()->with('success', 'Data akreditasi berhasil dipulihkan');
            
        } catch (\Exception $e) {
            Log::error('Restore error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Terjadi kesalahan saat memulihkan data');
        }
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete,mark_historical',
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:accreditations,id'
        ]);

        DB::beginTransaction();
        
        try {
            $count = 0;

            switch ($request->action) {
                case 'activate':
                    $count = Accreditation::whereIn('id', $request->ids)
                        ->update([
                            'is_active' => true,
                            'is_historical' => false // Activate = keluar dari historical
                        ]);
                    $message = "$count data berhasil diaktifkan";
                    break;
                
                case 'deactivate':
                    $count = Accreditation::whereIn('id', $request->ids)
                        ->update(['is_active' => false]);
                    $message = "$count data berhasil dinonaktifkan";
                    break;
                
                case 'delete':
                    $count = Accreditation::whereIn('id', $request->ids)->delete();
                    $message = "$count data berhasil dihapus";
                    break;
                
                case 'mark_historical':
                    $count = Accreditation::whereIn('id', $request->ids)
                        ->update([
                            'is_historical' => true,
                            'is_active' => false
                        ]);
                    $message = "$count data berhasil dipindahkan ke riwayat";
                    break;
            }

            DB::commit();
            
            Log::info('Bulk action completed', [
                'action' => $request->action,
                'count' => $count,
                'user_id' => auth()->id()
            ]);

            return back()->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Bulk action error', [
                'action' => $request->action,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}