<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LetterTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LetterTemplateController extends Controller
{
    public function index()
    {
        $templates = LetterTemplate::withCount('submissions')->latest()->paginate(20);
        return view('admin.letter-templates.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.letter-templates.create');
    }

    public function store(Request $request)
    {
        // Debug - lihat apa yang dikirim
        Log::info('Request Data:', $request->all());

        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'content_template' => 'required|string|min:10',  // ← PENTING: sesuai model
            'form_fields' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'requires_approval_signature' => 'nullable|boolean',
            'approval_title' => 'nullable|string|max:255',
            'approval_name' => 'nullable|string|max:255',
            'approval_nip' => 'nullable|string|max:50',
            'institution_name' => 'nullable|string|max:255',
            'faculty_name' => 'nullable|string|max:255',
            'letter_number_prefix' => 'nullable|string|max:100',
        ], [
            'content_template.required' => 'Isi surat wajib diisi',
            'content_template.min' => 'Isi surat terlalu pendek',
        ]);

        // Decode JSON form_fields
        if (isset($validated['form_fields']) && is_string($validated['form_fields'])) {
            $decoded = json_decode($validated['form_fields'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $validated['form_fields'] = $decoded;
            } else {
                $validated['form_fields'] = [];
            }
        }

        // Handle checkboxes
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $validated['requires_approval_signature'] = $request->has('requires_approval_signature') ? 1 : 0;

        // Debug sebelum save
        Log::info('Validated Data:', [
            'title' => $validated['title'],
            'content_length' => strlen($validated['content_template']),
            'form_fields_count' => is_array($validated['form_fields']) ? count($validated['form_fields']) : 0
        ]);

        try {
            $template = LetterTemplate::create($validated);
            
            Log::info('Template Created:', ['id' => $template->id]);

            return redirect()->route('admin.letter-templates.index')
                ->with('success', 'Template surat berhasil dibuat!');
                
        } catch (\Exception $e) {
            Log::error('Error creating template:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->withInput()
                ->with('error', 'Gagal menyimpan template: ' . $e->getMessage());
        }
    }

    public function show(LetterTemplate $letterTemplate)
    {
        $letterTemplate->load('submissions');
        return view('admin.letter-templates.show', compact('letterTemplate'));
    }

    public function edit(LetterTemplate $letterTemplate)
    {
        return view('admin.letter-templates.edit', compact('letterTemplate'));
    }

    public function update(Request $request, LetterTemplate $letterTemplate)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'content_template' => 'required|string|min:10',
            'form_fields' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'requires_approval_signature' => 'nullable|boolean',
            'approval_title' => 'nullable|string|max:255',
            'approval_name' => 'nullable|string|max:255',
            'approval_nip' => 'nullable|string|max:50',
            'institution_name' => 'nullable|string|max:255',
            'faculty_name' => 'nullable|string|max:255',
            'letter_number_prefix' => 'nullable|string|max:100',
        ]);

        if (isset($validated['form_fields']) && is_string($validated['form_fields'])) {
            $decoded = json_decode($validated['form_fields'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $validated['form_fields'] = $decoded;
            } else {
                $validated['form_fields'] = [];
            }
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $validated['requires_approval_signature'] = $request->has('requires_approval_signature') ? 1 : 0;

        $letterTemplate->update($validated);

        return redirect()->route('admin.letter-templates.index')
            ->with('success', 'Template surat berhasil diupdate!');
    }

    public function destroy(LetterTemplate $letterTemplate)
    {
        $letterTemplate->delete();

        return redirect()->route('admin.letter-templates.index')
            ->with('success', 'Template surat berhasil dihapus!');
    }
}