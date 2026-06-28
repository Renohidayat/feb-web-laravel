<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudyProgramController extends Controller
{
    /**
     * Display a listing of the study programs.
     */
    public function index()
    {
        $studyPrograms = StudyProgram::all();
        return view('admin.study-programs.index', compact('studyPrograms'));
    }

    /**
     * Show the form for editing the specified study program.
     */
    public function edit(StudyProgram $studyProgram)
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    /**
     * Update the specified study program in storage.
     */
    public function update(Request $request, StudyProgram $studyProgram)
    {
        $validated = $request->validate([
            'accreditation' => 'nullable|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'goals' => 'nullable|string',
            'head_name' => 'nullable|string|max:255',
            'head_message' => 'nullable|string',
            'graduate_profile' => 'nullable|string',
            'curriculum_summary' => 'nullable|string',
            'facilities' => 'nullable|string',
            'color_theme' => 'required|string|in:blue,green,purple',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'accreditation_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'head_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'curriculum_file' => 'nullable|mimes:pdf|max:10240',
        ]);

        // Handle File Deletions (if checkbox is checked)
        if ($request->has('delete_hero_image') && $studyProgram->hero_image) {
            Storage::disk('public')->delete($studyProgram->hero_image);
            $validated['hero_image'] = null;
        }
        if ($request->has('delete_accreditation_image') && $studyProgram->accreditation_image) {
            Storage::disk('public')->delete($studyProgram->accreditation_image);
            $validated['accreditation_image'] = null;
        }
        if ($request->has('delete_head_image') && $studyProgram->head_image) {
            Storage::disk('public')->delete($studyProgram->head_image);
            $validated['head_image'] = null;
        }
        if ($request->has('delete_curriculum_file') && $studyProgram->curriculum_file) {
            Storage::disk('public')->delete($studyProgram->curriculum_file);
            $validated['curriculum_file'] = null;
        }

        // Handle File Uploads
        if ($request->hasFile('hero_image')) {
            if ($studyProgram->hero_image && Storage::disk('public')->exists($studyProgram->hero_image)) {
                Storage::disk('public')->delete($studyProgram->hero_image);
            }
            $validated['hero_image'] = $request->file('hero_image')->store('study-programs', 'public');
        }

        if ($request->hasFile('accreditation_image')) {
            if ($studyProgram->accreditation_image && Storage::disk('public')->exists($studyProgram->accreditation_image)) {
                Storage::disk('public')->delete($studyProgram->accreditation_image);
            }
            $validated['accreditation_image'] = $request->file('accreditation_image')->store('study-programs/accreditation', 'public');
        }

        if ($request->hasFile('head_image')) {
            if ($studyProgram->head_image && Storage::disk('public')->exists($studyProgram->head_image)) {
                Storage::disk('public')->delete($studyProgram->head_image);
            }
            $validated['head_image'] = $request->file('head_image')->store('study-programs', 'public');
        }

        if ($request->hasFile('curriculum_file')) {
            if ($studyProgram->curriculum_file && Storage::disk('public')->exists($studyProgram->curriculum_file)) {
                Storage::disk('public')->delete($studyProgram->curriculum_file);
            }
            $validated['curriculum_file'] = $request->file('curriculum_file')->store('study-programs/curriculums', 'public');
        }

        $studyProgram->update($validated);

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Data Program Studi ' . $studyProgram->name . ' berhasil diperbarui!');
    }
}
