<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Models\Lecturer;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    /**
     * Display listing of study programs.
     */
    public function index()
    {
        $studyPrograms = StudyProgram::all();
        return view('frontend.study-programs.index', compact('studyPrograms'));
    }

    /**
     * Display the specified study program.
     */
    public function show($slug)
    {
        $studyProgram = StudyProgram::where('slug', $slug)->firstOrFail();
        
        // Fetch lecturers that belong to this study program. 
        // We use lecturer_category which matches the typo in db if necessary (e.g. 'Akutansi').
        $lecturers = Lecturer::dosen()
            ->visible()
            ->where(function($q) use ($studyProgram) {
                $q->where('study_program', $studyProgram->name);
                if ($studyProgram->lecturer_category) {
                    $q->orWhere('study_program', $studyProgram->lecturer_category);
                }
            })
            ->get();

        return view('frontend.study-programs.show', compact('studyProgram', 'lecturers'));
    }
}
