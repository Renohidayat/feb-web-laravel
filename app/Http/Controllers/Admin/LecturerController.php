<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class LecturerController extends Controller
{
    /**
     * Display listing with filters
     */
    public function index(Request $request)
    {
        $query = Lecturer::latest();

        // Filter by employee type
        if ($request->filled('employee_type')) {
            $query->where('employee_type', $request->employee_type);
        }

        // Filter by staff category
        if ($request->filled('staff_category')) {
            $query->where('staff_category', $request->staff_category);
        }

        // Filter by study program
        if ($request->filled('study_program')) {
            $query->where('study_program', $request->study_program);
        }

        // Filter by employment status
        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }

        // Filter by visibility
        if ($request->filled('is_visible')) {
            $query->where('is_visible', $request->is_visible);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nuptk', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        $lecturers = $query->paginate(20);

        // Statistics
        $stats = [
            'total' => Lecturer::count(),
            'dosen' => Lecturer::where('employee_type', 'dosen')->count(),
            'staff' => Lecturer::where('employee_type', 'staff')->count(),
            'pejabat' => Lecturer::where('employee_type', 'pejabat')->count(),
            'visible' => Lecturer::visible()->count(),
            'active' => Lecturer::active()->count(),
            'tetap' => Lecturer::where('employment_status', 'Tetap')->count(),
        ];

        return view('admin.lecturers.index', compact('lecturers', 'stats'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $employeeTypes = Lecturer::employeeTypes();
        $staffCategories = Lecturer::staffCategories();
        $pejabatOrigins = Lecturer::pejabatOrigins();
        $degrees = Lecturer::academicDegrees();
        $employmentStatuses = Lecturer::employmentStatuses();
        $studyPrograms = \App\Models\StudyProgram::orderBy('name', 'asc')->get();
        
        return view('admin.lecturers.create', compact(
            'employeeTypes', 
            'staffCategories', 
            'pejabatOrigins',
            'degrees', 
            'employmentStatuses',
            'studyPrograms'
        ));
    }

    /**
     * Store new lecturer with enhanced validation
     */
    public function store(Request $request)
    {
        // Base validation rules
        $rules = [
            'employee_type' => 'required|in:dosen,staff,pejabat',
            'name' => 'required|string|max:255|min:3',
            'position' => 'nullable|string|max:100',
            'employment_status' => 'required|in:Tetap,Tidak Tetap',
            'study_program' => 'nullable|string|max:100',
            'academic_degree' => 'nullable|in:S1,S2,S3,Prof',
            'email' => 'nullable|email:rfc,dns|max:255|unique:lecturers,email',
            'phone' => 'nullable|string|regex:/^[0-9+\-\s()]{8,20}$/|max:20',
            'photo' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg',
                'max:2048',
                'dimensions:min_width=200,min_height=200,max_width=2000,max_height=2000'
            ],
            'structural_position' => 'nullable|string|max:200',
            'is_visible' => 'boolean',
            'is_active' => 'boolean',
        ];

        // NUPTK/NIP validation based on employee type
        if ($request->employee_type === 'dosen') {
            // DOSEN: NUPTK wajib 16 digit
            $rules['nuptk'] = [
                'required',
                'string',
                'size:16',
                'regex:/^[0-9]{16}$/',
                'unique:lecturers,nuptk'
            ];
            
            // Field akademik untuk dosen
            $rules['expertise'] = 'nullable|string|max:1000';
            $rules['research_interests'] = 'nullable|string|max:1000';
            $rules['google_scholar_url'] = 'nullable|url|max:500';
            $rules['sinta_id'] = 'nullable|string|max:50';
            $rules['scopus_id'] = 'nullable|string|max:50';
            $rules['orcid'] = 'nullable|string|max:50|regex:/^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$/';
            $rules['education_history'] = 'nullable|string|max:2000';
            $rules['education_s1'] = 'nullable|string|max:500';
            $rules['education_s2'] = 'nullable|string|max:500';
            $rules['education_s3'] = 'nullable|string|max:500';
            $rules['courses_taught'] = 'nullable|string|max:2000';
            $rules['teaching_experience'] = 'nullable|string|max:2000';
            $rules['publications'] = 'nullable|string|max:5000';
            $rules['conference_papers'] = 'nullable|string|max:5000';
            $rules['books_hki'] = 'nullable|string|max:2000';
            $rules['community_service'] = 'nullable|string|max:3000';
            $rules['certifications'] = 'nullable|string|max:2000';
            $rules['awards'] = 'nullable|string|max:2000';
            
        } elseif ($request->employee_type === 'pejabat') {
            // PEJABAT: Validasi tergantung origin
            $rules['pejabat_origin'] = 'required|in:dosen,staff';
            
            if ($request->pejabat_origin === 'dosen') {
                // Pejabat dari Dosen: NUPTK wajib 16 digit
                $rules['nuptk'] = [
                    'required',
                    'string',
                    'size:16',
                    'regex:/^[0-9]{16}$/',
                    'unique:lecturers,nuptk'
                ];
            } else {
                // Pejabat dari Staff: NIP opsional
                $rules['nuptk'] = [
                    'nullable',
                    'string',
                    'max:20',
                    'unique:lecturers,nuptk'
                ];
            }
            
            // Field terbatas untuk pejabat
            $rules['academic_degree'] = 'nullable|in:S1,S2,S3,Prof';
            $rules['education_history'] = 'nullable|string|max:2000';
            $rules['education_s1'] = 'nullable|string|max:500';
            $rules['education_s2'] = 'nullable|string|max:500';
            $rules['education_s3'] = 'nullable|string|max:500';
            $rules['certifications'] = 'nullable|string|max:2000';
            $rules['awards'] = 'nullable|string|max:2000';
            
        } else {
            // STAFF: NIP opsional + kategori wajib
            $rules['nuptk'] = [
                'nullable',
                'string',
                'max:20',
                'unique:lecturers,nuptk'
            ];
            $rules['staff_category'] = 'required|in:administrasi,akademik,keuangan,laboratorium,perpustakaan,it,umum';
        }

        // Custom error messages
        $messages = [
            'employee_type.required' => 'Tipe pegawai wajib dipilih',
            'employee_type.in' => 'Tipe pegawai tidak valid',
            'nuptk.regex' => 'NUPTK harus berupa 16 digit angka',
            'nuptk.size' => 'NUPTK harus 16 digit',
            'nuptk.unique' => 'NUPTK/NIP sudah terdaftar',
            'nuptk.required' => 'NUPTK wajib diisi untuk Dosen dan Pejabat dari Dosen',
            'staff_category.required' => 'Kategori staff wajib dipilih',
            'pejabat_origin.required' => 'Asal pejabat wajib dipilih',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'phone.regex' => 'Format nomor telepon tidak valid',
            'orcid.regex' => 'Format ORCID tidak valid (contoh: 0000-0001-2345-6789)',
            'google_scholar_url.url' => 'URL Google Scholar tidak valid',
            'photo.dimensions' => 'Foto minimal 200x200px dan maksimal 2000x2000px',
            'employment_status.required' => 'Status kepegawaian wajib dipilih',
        ];

        $validated = $request->validate($rules, $messages);

        // Handle checkbox
        $validated['is_visible'] = $request->has('is_visible');
        $validated['is_active'] = $request->has('is_active') ?? true;

        // Handle file upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            
            $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!in_array($file->getMimeType(), $allowedMimes)) {
                return back()->withErrors([
                    'photo' => 'File harus berupa gambar JPEG atau PNG'
                ])->withInput();
            }
            
            $filename = 'lecturer_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $validated['photo'] = $file->storeAs('lecturers', $filename, 'public');
        }

        try {
            Lecturer::create($validated);
            
            Log::info('Lecturer created', [
                'employee_type' => $validated['employee_type'],
                'staff_category' => $validated['staff_category'] ?? null,
                'pejabat_origin' => $validated['pejabat_origin'] ?? null,
                'nuptk' => $validated['nuptk'] ?? null,
                'name' => $validated['name'],
                'user_id' => auth()->id()
            ]);

            return redirect()->route('admin.lecturers.index')
                ->with('success', 'Data pegawai berhasil ditambahkan');
                
        } catch (\Exception $e) {
            Log::error('Error creating lecturer: ' . $e->getMessage());
            return back()->withErrors([
                'error' => 'Terjadi kesalahan saat menyimpan data'
            ])->withInput();
        }
    }

    /**
     * Show edit form
     */
    public function edit(Lecturer $lecturer)
    {
        $employeeTypes = Lecturer::employeeTypes();
        $staffCategories = Lecturer::staffCategories();
        $pejabatOrigins = Lecturer::pejabatOrigins();
        $degrees = Lecturer::academicDegrees();
        $employmentStatuses = Lecturer::employmentStatuses();
        $studyPrograms = \App\Models\StudyProgram::orderBy('name', 'asc')->get();
        
        return view('admin.lecturers.edit', compact(
            'lecturer',
            'employeeTypes', 
            'staffCategories', 
            'pejabatOrigins',
            'degrees', 
            'employmentStatuses',
            'studyPrograms'
        ));
    }

    /**
     * Update lecturer
     */
    public function update(Request $request, Lecturer $lecturer)
    {
        // Base validation rules
        $rules = [
            'employee_type' => 'required|in:dosen,staff,pejabat',
            'name' => 'required|string|max:255|min:3',
            'position' => 'nullable|string|max:100',
            'employment_status' => 'required|in:Tetap,Tidak Tetap',
            'study_program' => 'nullable|string|max:100',
            'academic_degree' => 'nullable|in:S1,S2,S3,Prof',
            'email' => [
                'nullable',
                'email:rfc,dns',
                'max:255',
                Rule::unique('lecturers', 'email')->ignore($lecturer->id)
            ],
            'phone' => 'nullable|string|regex:/^[0-9+\-\s()]{8,20}$/|max:20',
            'photo' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg',
                'max:2048',
                'dimensions:min_width=200,min_height=200,max_width=2000,max_height=2000'
            ],
            'structural_position' => 'nullable|string|max:200',
            'is_visible' => 'boolean',
            'is_active' => 'boolean',
        ];

        // NUPTK/NIP validation
        if ($request->employee_type === 'dosen') {
            $rules['nuptk'] = [
                'required',
                'string',
                'size:16',
                'regex:/^[0-9]{16}$/',
                Rule::unique('lecturers', 'nuptk')->ignore($lecturer->id)
            ];
            
            $rules['expertise'] = 'nullable|string|max:1000';
            $rules['research_interests'] = 'nullable|string|max:1000';
            $rules['google_scholar_url'] = 'nullable|url|max:500';
            $rules['sinta_id'] = 'nullable|string|max:50';
            $rules['scopus_id'] = 'nullable|string|max:50';
            $rules['orcid'] = 'nullable|string|regex:/^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$/';
            $rules['education_history'] = 'nullable|string|max:2000';
            $rules['education_s1'] = 'nullable|string|max:500';
            $rules['education_s2'] = 'nullable|string|max:500';
            $rules['education_s3'] = 'nullable|string|max:500';
            $rules['courses_taught'] = 'nullable|string|max:2000';
            $rules['teaching_experience'] = 'nullable|string|max:2000';
            $rules['publications'] = 'nullable|string|max:5000';
            $rules['conference_papers'] = 'nullable|string|max:5000';
            $rules['books_hki'] = 'nullable|string|max:2000';
            $rules['community_service'] = 'nullable|string|max:3000';
            $rules['certifications'] = 'nullable|string|max:2000';
            $rules['awards'] = 'nullable|string|max:2000';
            
        } elseif ($request->employee_type === 'pejabat') {
            $rules['pejabat_origin'] = 'required|in:dosen,staff';
            
            if ($request->pejabat_origin === 'dosen') {
                $rules['nuptk'] = [
                    'required',
                    'string',
                    'size:16',
                    'regex:/^[0-9]{16}$/',
                    Rule::unique('lecturers', 'nuptk')->ignore($lecturer->id)
                ];
            } else {
                $rules['nuptk'] = [
                    'nullable',
                    'string',
                    'max:20',
                    Rule::unique('lecturers', 'nuptk')->ignore($lecturer->id)
                ];
            }
            
            $rules['academic_degree'] = 'nullable|in:S1,S2,S3,Prof';
            $rules['education_history'] = 'nullable|string|max:2000';
            $rules['education_s1'] = 'nullable|string|max:500';
            $rules['education_s2'] = 'nullable|string|max:500';
            $rules['education_s3'] = 'nullable|string|max:500';
            $rules['certifications'] = 'nullable|string|max:2000';
            $rules['awards'] = 'nullable|string|max:2000';
            
        } else {
            $rules['nuptk'] = [
                'nullable',
                'string',
                'max:20',
                Rule::unique('lecturers', 'nuptk')->ignore($lecturer->id)
            ];
            $rules['staff_category'] = 'required|in:administrasi,akademik,keuangan,laboratorium,perpustakaan,it,umum';
        }

        $messages = [
            'employee_type.required' => 'Tipe pegawai wajib dipilih',
            'nuptk.regex' => 'NUPTK harus berupa 16 digit angka',
            'nuptk.size' => 'NUPTK harus 16 digit',
            'nuptk.unique' => 'NUPTK/NIP sudah terdaftar',
            'staff_category.required' => 'Kategori staff wajib dipilih',
            'pejabat_origin.required' => 'Asal pejabat wajib dipilih',
            'email.email' => 'Format email tidak valid',
            'phone.regex' => 'Format nomor telepon tidak valid',
            'orcid.regex' => 'Format ORCID tidak valid',
            'photo.dimensions' => 'Foto minimal 200x200px dan maksimal 2000x2000px',
        ];

        $validated = $request->validate($rules, $messages);

        $validated['is_visible'] = $request->has('is_visible');
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            
            $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!in_array($file->getMimeType(), $allowedMimes)) {
                return back()->withErrors([
                    'photo' => 'File harus berupa gambar JPEG atau PNG'
                ])->withInput();
            }
            
            if ($lecturer->photo && Storage::disk('public')->exists($lecturer->photo)) {
                Storage::disk('public')->delete($lecturer->photo);
            }
            
            $filename = 'lecturer_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $validated['photo'] = $file->storeAs('lecturers', $filename, 'public');
        }

        try {
            $lecturer->update($validated);
            
            Log::info('Lecturer updated', [
                'id' => $lecturer->id,
                'employee_type' => $lecturer->employee_type,
                'nuptk' => $lecturer->nuptk,
                'user_id' => auth()->id()
            ]);

            return redirect()->route('admin.lecturers.index')
                ->with('success', 'Data pegawai berhasil diupdate');
                
        } catch (\Exception $e) {
            Log::error('Error updating lecturer: ' . $e->getMessage());
            return back()->withErrors([
                'error' => 'Terjadi kesalahan saat mengupdate data'
            ])->withInput();
        }
    }

    /**
     * Delete lecturer
     */
    public function destroy(Lecturer $lecturer)
    {
        try {
            $lecturer->delete();
            
            Log::info('Lecturer deleted', [
                'id' => $lecturer->id,
                'nuptk' => $lecturer->nuptk,
                'user_id' => auth()->id()
            ]);

            return redirect()->route('admin.lecturers.index')
                ->with('success', 'Data pegawai berhasil dihapus');
                
        } catch (\Exception $e) {
            Log::error('Error deleting lecturer: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus data');
        }
    }

    /**
     * Toggle visibility
     */
    public function toggleVisibility(Lecturer $lecturer)
    {
        $lecturer->update([
            'is_visible' => !$lecturer->is_visible
        ]);

        return back()->with('success', 'Status visibility berhasil diubah');
    }

    /**
     * Restore soft-deleted lecturer
     */
    public function restore($id)
    {
        $lecturer = Lecturer::withTrashed()->findOrFail($id);
        $lecturer->restore();

        return back()->with('success', 'Data pegawai berhasil dipulihkan');
    }
}