<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\DocumentCategory;
use App\Models\Folder;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DocumentFolderController extends Controller
{
    /**
     * Display all document categories (Landing page)
     */
    public function index()
    {
        $categories = DocumentCategory::where('is_active', true)
            ->orderBy('order')
            ->withCount(['folders', 'files'])
            ->get();

        // Calculate stats per category (only public items)
        foreach ($categories as $category) {
            $category->public_folders_count = $category->folders()
                ->where('is_public', true)
                ->count();
            
            $category->public_files_count = $category->files()
                ->where('is_public', true)
                ->count();
            
            $category->total_size = $category->files()
                ->where('is_public', true)
                ->sum('file_size');
        }

        return view('frontend.document-folders.index', compact('categories'));
    }

    /**
     * Show category with public root folders & files
     */
    public function category(DocumentCategory $category)
    {
        // Check if category is active
        if (!$category->is_active) {
            abort(404, 'Kategori tidak ditemukan');
        }

        // Get only public root folders (no parent)
        $folders = $category->rootFolders()
            ->where('is_public', true)
            ->withCount(['files', 'children'])
            ->get();

        // Get only public root files (no folder)
        $files = $category->rootFiles()
            ->where('is_public', true)
            ->get();

        // Build breadcrumb
        $breadcrumb = [
            ['name' => 'Dokumen', 'url' => route('document-folders.index')],
            ['name' => $category->name, 'url' => null],
        ];

        return view('frontend.document-folders.category', compact('category', 'folders', 'files', 'breadcrumb'));
    }

    /**
     * Show folder with public subfolders & files
     */
    public function folder(Folder $folder)
    {
        // Check if folder is public
        if (!$folder->is_public) {
            abort(403, 'Folder ini tidak dapat diakses publik');
        }

        // Check if category is active
        if (!$folder->category->is_active) {
            abort(404, 'Kategori tidak ditemukan');
        }

        // Get only public subfolders
        $subfolders = $folder->children()
            ->where('is_public', true)
            ->withCount(['files', 'children'])
            ->get();

        // Get only public files in this folder
        $files = $folder->files()
            ->where('is_public', true)
            ->latest()
            ->get();

        // Build breadcrumb dynamically
        $breadcrumb = [
            ['name' => 'Dokumen', 'url' => route('document-folders.index')],
            ['name' => $folder->category->name, 'url' => route('document-folders.category', $folder->category->slug)],
        ];

        // Add parent folders to breadcrumb
        foreach ($folder->breadcrumb as $item) {
            $breadcrumb[] = [
                'name' => $item->name,
                'url' => $item->id === $folder->id ? null : route('document-folders.folder', $item)
            ];
        }

        return view('frontend.document-folders.folder', compact('folder', 'subfolders', 'files', 'breadcrumb'));
    }

    /**
     * Download public file
     */
    public function download(File $file)
    {
        // Check if file is public
        if (!$file->is_public) {
            abort(403, 'File ini tidak dapat diakses publik');
        }

        // Check if category is active
        if (!$file->category->is_active) {
            abort(404, 'File tidak ditemukan');
        }

        // Check if file exists in storage
        if (!$file->file_path || !Storage::disk('public')->exists($file->file_path)) {
            Log::warning('File not found for download', [
                'file_id' => $file->id,
                'file_name' => $file->original_name,
                'file_path' => $file->file_path,
                'ip' => request()->ip(),
            ]);

            return back()->with('error', 'File tidak ditemukan di server');
        }

        try {
            // Increment download count (with session check to prevent spam)
            $file->incrementDownloads();

            // Get physical file path
            $path = Storage::disk('public')->path($file->file_path);

            // Log download activity
            Log::info('File downloaded', [
                'file_id' => $file->id,
                'file_name' => $file->original_name,
                'category' => $file->category->name,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // Return file download response
            return response()->download($path, $file->original_name);

        } catch (\Exception $e) {
            Log::error('Error downloading file', [
                'file_id' => $file->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat mengunduh file. Silakan coba lagi.');
        }
    }

    /**
     * Preview file (for images and PDFs)
     */
    public function preview(File $file)
    {
        // Check if file is public
        if (!$file->is_public) {
            abort(403, 'File ini tidak dapat diakses publik');
        }

        // Check if category is active
        if (!$file->category->is_active) {
            abort(404, 'File tidak ditemukan');
        }

        // Check if file exists in storage
        if (!$file->file_path || !Storage::disk('public')->exists($file->file_path)) {
            Log::warning('File not found for preview', [
                'file_id' => $file->id,
                'file_name' => $file->original_name,
                'file_path' => $file->file_path,
            ]);

            abort(404, 'File tidak ditemukan di server');
        }

        // Only allow preview for certain file types
        $previewableTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
        
        if (!in_array($file->file_type, $previewableTypes)) {
            // Redirect to download if file type is not previewable
            return redirect()->route('document-folders.download', $file);
        }

        try {
            // Get physical file path
            $path = Storage::disk('public')->path($file->file_path);
            $mimeType = $file->mime_type;

            // Log preview activity
            Log::info('File previewed', [
                'file_id' => $file->id,
                'file_name' => $file->original_name,
                'file_type' => $file->file_type,
                'ip' => request()->ip(),
            ]);

            // Return file for inline display (preview in browser)
            return response()->file($path, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . $file->original_name . '"',
                'Cache-Control' => 'public, max-age=3600', // Cache for 1 hour
            ]);

        } catch (\Exception $e) {
            Log::error('Error previewing file', [
                'file_id' => $file->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat membuka preview file');
        }
    }

    /**
     * Search files across all categories (Optional - bonus feature)
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (empty($query)) {
            return redirect()->route('document-folders.index');
        }

        $files = File::where('is_public', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('original_name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->with(['category', 'folder'])
            ->latest()
            ->paginate(20);

        return view('frontend.document-folders.search', compact('files', 'query'));
    }
}