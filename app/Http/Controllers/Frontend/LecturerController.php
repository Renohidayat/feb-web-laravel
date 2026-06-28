<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    /**
     * Display listing of all employees (lecturers, staff, officials)
     */
    public function index(Request $request)
    {
        $query = Lecturer::visible()->active()->latest();

        // Filter by employee type (BARU)
        if ($request->filled('employee_type')) {
            $query->where('employee_type', $request->employee_type);
        }

        // Filter by staff category (BARU)
        if ($request->filled('staff_category')) {
            $query->where('staff_category', $request->staff_category);
        }

        // Filter by pejabat origin (BARU)
        if ($request->filled('pejabat_origin')) {
            $query->where('pejabat_origin', $request->pejabat_origin);
        }

        // Filter by study program (untuk Dosen)
        if ($request->filled('study_program')) {
            $query->byProgram($request->study_program);
        }

        // Filter by employment status
        if ($request->filled('employment_status')) {
            $query->byEmploymentStatus($request->employment_status);
        }

        // Filter by academic degree
        if ($request->filled('academic_degree')) {
            $query->where('academic_degree', $request->academic_degree);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('expertise', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('research_interests', 'like', "%{$search}%")
                  ->orWhere('nidn', 'like', "%{$search}%")
                  ->orWhere('structural_position', 'like', "%{$search}%")
                  ->orWhere('courses_taught', 'like', "%{$search}%");
            });
        }

        $lecturers = $query->paginate(12);

        // Data untuk filter dropdown
        $employeeTypes = Lecturer::employeeTypes();
        $staffCategories = Lecturer::staffCategories();
        $pejabatOrigins = Lecturer::pejabatOrigins();
        $studyPrograms = ['Akuntansi', 'Manajemen', 'Magister Manajemen'];
        $academicDegrees = Lecturer::academicDegrees();
        $employmentStatuses = Lecturer::employmentStatuses();

        // Statistik untuk tampilan
        $stats = [
            'total' => Lecturer::visible()->active()->count(),
            'dosen' => Lecturer::visible()->active()->dosen()->count(),
            'pejabat' => Lecturer::visible()->active()->pejabat()->count(),
            'staff' => Lecturer::visible()->active()->staff()->count(),
        ];

        return view('frontend.lecturers.index', compact(
            'lecturers',
            'employeeTypes',
            'staffCategories',
            'pejabatOrigins',
            'studyPrograms', 
            'academicDegrees',
            'employmentStatuses',
            'stats'
        ));
    }

    /**
     * Display employee detail
     */
    public function show($slug)
    {
        $lecturer = Lecturer::visible()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $lecturer->incrementViews();

        // Related employees based on type
        if ($lecturer->isDosen() && $lecturer->study_program) {
            $relatedLecturers = Lecturer::visible()
                ->active()
                ->dosen()
                ->where('study_program', $lecturer->study_program)
                ->where('id', '!=', $lecturer->id)
                ->limit(4)
                ->get();
        } elseif ($lecturer->isStaff() && $lecturer->staff_category) {
            $relatedLecturers = Lecturer::visible()
                ->active()
                ->staff()
                ->where('staff_category', $lecturer->staff_category)
                ->where('id', '!=', $lecturer->id)
                ->limit(4)
                ->get();
        } elseif ($lecturer->isPejabat()) {
            $relatedLecturers = Lecturer::visible()
                ->active()
                ->pejabat()
                ->where('id', '!=', $lecturer->id)
                ->limit(4)
                ->get();
        } else {
            $relatedLecturers = collect();
        }

        $publications = $this->parseTextToArray($lecturer->publications);
        $conferencePapers = $this->parseTextToArray($lecturer->conference_papers);
        $books = $this->parseTextToArray($lecturer->books_hki);
        $communityServices = $this->parseTextToArray($lecturer->community_service);
        $certifications = $this->parseTextToArray($lecturer->certifications);
        $awards = $this->parseTextToArray($lecturer->awards);

        return view('frontend.lecturers.show', compact(
            'lecturer', 
            'relatedLecturers',
            'publications',
            'conferencePapers',
            'books',
            'communityServices',
            'certifications',
            'awards'
        ));
    }

    private function parseTextToArray($text)
    {
        if (empty($text)) {
            return [];
        }
        
        return array_filter(
            array_map('trim', explode("\n", $text)),
            function($item) {
                return !empty($item);
            }
        );
    }

    public function exportPdf($slug)
    {
        $lecturer = Lecturer::visible()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();
        
        return view('frontend.lecturers.pdf', compact('lecturer'));
    }
}