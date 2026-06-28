<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentCategory;
use App\Models\Folder;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DocumentManagementController extends Controller
{
    /**
     * Display all categories
     */
    public function index()
    {
        $categories = DocumentCategory::where('is_active', true)
            ->orderBy('order')
            ->withCount(['folders', 'files'])
            ->get();

        // Calculate total size per category
        foreach ($categories as $category) {
            $category->total_size = $category->files()->sum('file_size');
        }

        return view('admin.document-management.index', compact('categories'));
    }

    /**
     * Show category with root folders & files
     */
    public function showCategory(DocumentCategory $category)
    {
        $folders = $category->rootFolders()->withCount(['files', 'children'])->get();
        $files = $category->rootFiles()->get();

        $breadcrumb = [
            ['name' => 'Document Management', 'url' => route('admin.document-management.index')],
            ['name' => $category->name, 'url' => null],
        ];

        return view('admin.document-management.category', compact('category', 'folders', 'files', 'breadcrumb'));
    }

    /**
     * Show folder with subfolders & files
     */
    public function showFolder(Folder $folder)
    {
        $subfolders = $folder->children()->withCount(['files', 'children'])->get();
        $files = $folder->files()->get();

        // Build breadcrumb
        $breadcrumb = [
            ['name' => 'Document Management', 'url' => route('admin.document-management.index')],
            ['name' => $folder->category->name, 'url' => route('admin.document-management.category', $folder->category)],
        ];

        foreach ($folder->breadcrumb as $item) {
            $breadcrumb[] = [
                'name' => $item->name,
                'url' => $item->id === $folder->id ? null : route('admin.document-management.folder', $item)
            ];
        }

        return view('admin.document-management.folder', compact('folder', 'subfolders', 'files', 'breadcrumb'));
    }

    /**
     * Store new folder
     */
    public function storeFolder(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:document_categories,id',
            'parent_id' => 'nullable|exists:folders,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_public' => 'boolean',
        ], [
            'category_id.required' => 'Kategori wajib dipilih',
            'name.required' => 'Nama folder wajib diisi',
            'name.max' => 'Nama folder maksimal 255 karakter',
        ]);

        $validated['is_public'] = $request->has('is_public');

        try {
            $folder = Folder::create($validated);

            Log::info('Folder created', [
                'folder_id' => $folder->id,
                'name' => $folder->name,
                'category_id' => $folder->category_id,
                'parent_id' => $folder->parent_id,
                'user_id' => auth()->id(),
            ]);

            return back()->with('success', 'Folder berhasil dibuat!');

        } catch (\Exception $e) {
            Log::error('Error creating folder', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['error' => 'Terjadi kesalahan saat membuat folder'])->withInput();
        }
    }

    /**
     * Update folder
     */
    public function updateFolder(Request $request, Folder $folder)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_public' => 'boolean',
        ]);

        $validated['is_public'] = $request->has('is_public');

        try {
            $folder->update($validated);

            Log::info('Folder updated', [
                'folder_id' => $folder->id,
                'user_id' => auth()->id(),
            ]);

            return back()->with('success', 'Folder berhasil diupdate!');

        } catch (\Exception $e) {
            Log::error('Error updating folder', [
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengupdate folder']);
        }
    }

    /**
     * Delete folder
     */
    public function destroyFolder(Folder $folder)
    {
        DB::beginTransaction();

        try {
            $folderName = $folder->name;
            $folder->delete();

            DB::commit();

            Log::info('Folder deleted', [
                'folder_id' => $folder->id,
                'name' => $folderName,
                'user_id' => auth()->id(),
            ]);

            return back()->with('success', "Folder '$folderName' berhasil dihapus!");

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error deleting folder', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat menghapus folder');
        }
    }

    /**
     * Upload file
     */
    public function uploadFile(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:document_categories,id',
            'folder_id' => 'nullable|exists:folders,id',
            'file' => 'required|file|max:10240', // 10MB
            'description' => 'nullable|string|max:1000',
            'is_public' => 'boolean',
        ], [
            'category_id.required' => 'Kategori wajib dipilih',
            'file.required' => 'File wajib diupload',
            'file.max' => 'Ukuran file maksimal 10MB',
        ]);

        $validated['is_public'] = $request->has('is_public');

        try {
            $uploadedFile = $request->file('file');

            // Validate file
            if (!$uploadedFile->isValid()) {
                return back()->withErrors(['file' => 'File tidak valid atau corrupt'])->withInput();
            }

            // Get file info
            $originalName = $uploadedFile->getClientOriginalName();
            $extension = strtolower($uploadedFile->getClientOriginalExtension());
            $mimeType = $uploadedFile->getMimeType();
            $fileSize = $uploadedFile->getSize();

            // Generate unique filename
            $category = DocumentCategory::findOrFail($validated['category_id']);
            $filename = $category->code . '_' .
                        Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '_' .
                        time() . '_' .
                        uniqid() . '.' .
                        $extension;

            // Store file
            $path = $uploadedFile->storeAs('documents', $filename, 'public');

            if (!$path) {
                throw new \Exception('Gagal menyimpan file ke storage');
            }

            // Verify file saved
            if (!Storage::disk('public')->exists($path)) {
                throw new \Exception('File tidak ditemukan setelah upload');
            }

            // Create database record
            $file = File::create([
                'category_id' => $validated['category_id'],
                'folder_id' => $validated['folder_id'],
                'name' => pathinfo($originalName, PATHINFO_FILENAME),
                'original_name' => $originalName,
                'file_path' => $path,
                'file_type' => $extension,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'description' => $validated['description'] ?? null,
                'is_public' => $validated['is_public'],
            ]);

            Log::info('File uploaded successfully', [
                'file_id' => $file->id,
                'filename' => $filename,
                'size' => $fileSize,
                'category_id' => $validated['category_id'],
                'folder_id' => $validated['folder_id'],
                'user_id' => auth()->id(),
            ]);

            return back()->with('success', 'File berhasil diupload!');

        } catch (\Exception $e) {
            // Cleanup uploaded file if database insert fails
            if (isset($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            Log::error('Error uploading file', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['file' => 'Terjadi kesalahan saat mengupload file: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Update file
     */
    public function updateFile(Request $request, File $file)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_public' => 'boolean',
        ]);

        $validated['is_public'] = $request->has('is_public');

        try {
            $file->update($validated);

            Log::info('File updated', [
                'file_id' => $file->id,
                'user_id' => auth()->id(),
            ]);

            return back()->with('success', 'File berhasil diupdate!');

        } catch (\Exception $e) {
            Log::error('Error updating file', [
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengupdate file']);
        }
    }

    /**
     * Delete file
     */
    public function destroyFile(File $file)
    {
        try {
            $fileName = $file->original_name;
            $file->delete();

            Log::info('File deleted', [
                'file_id' => $file->id,
                'name' => $fileName,
                'user_id' => auth()->id(),
            ]);

            return back()->with('success', "File '$fileName' berhasil dihapus!");

        } catch (\Exception $e) {
            Log::error('Error deleting file', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat menghapus file');
        }
    }

    /**
     * Download file
     */
    public function downloadFile(File $file)
    {
        if (!$file->file_path || !Storage::disk('public')->exists($file->file_path)) {
            Log::warning('File not found for download', [
                'file_id' => $file->id,
                'file_path' => $file->file_path,
            ]);

            return back()->with('error', 'File tidak ditemukan di storage');
        }

        try {
            // Increment download count
            $file->incrementDownloads();

            $path = Storage::disk('public')->path($file->file_path);

            return response()->download($path, $file->original_name);

        } catch (\Exception $e) {
            Log::error('Error downloading file', [
                'file_id' => $file->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat mengunduh file');
        }
    }

    /**
     * Bulk delete
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'type' => 'required|in:folder,file',
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        DB::beginTransaction();

        try {
            $count = 0;

            if ($request->type === 'folder') {
                $count = Folder::whereIn('id', $request->ids)->delete();
            } else {
                $count = File::whereIn('id', $request->ids)->delete();
            }

            DB::commit();

            $type = $request->type === 'folder' ? 'folder' : 'file';
            return back()->with('success', "$count $type berhasil dihapus!");

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Bulk delete error', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat menghapus');
        }
    }
}