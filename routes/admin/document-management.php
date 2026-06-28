<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DocumentManagementController;

/*
|--------------------------------------------------------------------------
| Document Management Routes
|--------------------------------------------------------------------------
| Sistem manajemen dokumen dengan kategori prodi (folder & file upload)
*/

// Main index - show all categories
Route::get('/document-management', [DocumentManagementController::class, 'index'])->name('document-management.index');

// Category view - show folders & files in category
Route::get('/document-management/category/{category}', [DocumentManagementController::class, 'showCategory'])->name('document-management.category');

// Folder view - show subfolders & files in folder
Route::get('/document-management/folder/{folder}', [DocumentManagementController::class, 'showFolder'])->name('document-management.folder');

// Folder CRUD
Route::post('/document-management/folder/store', [DocumentManagementController::class, 'storeFolder'])->name('document-management.folder.store');
Route::put('/document-management/folder/{folder}', [DocumentManagementController::class, 'updateFolder'])->name('document-management.folder.update');
Route::delete('/document-management/folder/{folder}', [DocumentManagementController::class, 'destroyFolder'])->name('document-management.folder.destroy');

// File CRUD
Route::post('/document-management/file/upload', [DocumentManagementController::class, 'uploadFile'])->name('document-management.file.upload');
Route::put('/document-management/file/{file}', [DocumentManagementController::class, 'updateFile'])->name('document-management.file.update');
Route::delete('/document-management/file/{file}', [DocumentManagementController::class, 'destroyFile'])->name('document-management.file.destroy');
Route::get('/document-management/file/{file}/download', [DocumentManagementController::class, 'downloadFile'])->name('document-management.file.download');

// Bulk actions
Route::post('/document-management/bulk-delete', [DocumentManagementController::class, 'bulkDelete'])->name('document-management.bulk-delete');