<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\LecturerController;
use App\Http\Controllers\Frontend\ScholarshipController as FrontendScholarshipController;
use App\Http\Controllers\Frontend\GalleryController as FrontendGalleryController;
use App\Http\Controllers\Frontend\OrganizationalStructureController as FrontendOrgController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\ProfileController as FrontendProfile;
use App\Http\Controllers\Frontend\FrontendAccreditationController;
use App\Http\Controllers\Frontend\FacilityController as FrontendFacility;
use App\Http\Controllers\Frontend\AcademicController;
use App\Http\Controllers\Admin\AcademicFileController;
use App\Http\Controllers\Frontend\JournalController;
use App\Http\Controllers\Frontend\DocumentController as FrontendDocumentController;
use App\Http\Controllers\Frontend\DocumentFolderController;

/*
|--------------------------------------------------------------------------
| Homepage
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

use App\Http\Controllers\Frontend\StudyProgramController;

/*
|--------------------------------------------------------------------------
| Static Pages
|--------------------------------------------------------------------------
*/
Route::view('/kontak', 'frontend.contact')->name('contact');

Route::prefix('program-studi')->name('study-programs.')->group(function () {
    Route::get('/', [StudyProgramController::class, 'index'])->name('index');
    Route::get('/{slug}', [StudyProgramController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| News Routes
|--------------------------------------------------------------------------
*/
Route::prefix('news')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/archive', [NewsController::class, 'archive'])->name('archive');
    Route::get('/category/{category:slug}', [NewsController::class, 'category'])->name('category');
    Route::get('/{slug}', [NewsController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Lecturers Routes
|--------------------------------------------------------------------------
*/
Route::prefix('dosen')->name('lecturers.')->group(function () {
    Route::get('/', [LecturerController::class, 'index'])->name('index');
    Route::get('/{slug}', [LecturerController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Academic Routes
|--------------------------------------------------------------------------
*/
Route::prefix('academic')->name('academic.')->group(function () {
    // Academic Files (Download)
    Route::get('/kalender-akademik', [AcademicFileController::class, 'kalender'])->name('kalender');
    Route::get('/jadwal-perkuliahan', [AcademicFileController::class, 'jadwal'])->name('jadwal');
    Route::get('/files/{id}/download', [AcademicFileController::class, 'download'])->name('files.download');
    
    // Academic Pages
    Route::get('/schedule', [AcademicController::class, 'schedule'])->name('schedule');
    Route::get('/calendar', [AcademicController::class, 'calendar'])->name('calendar');
    Route::get('/akademik', [AcademicController::class, 'akademik'])->name('akademik');
});

/*
|--------------------------------------------------------------------------
| Facilities Routes
|--------------------------------------------------------------------------
*/
Route::prefix('fasilitas')->name('facilities.')->group(function () {
    Route::get('/', [FrontendFacility::class, 'index'])->name('index');
    Route::get('/{id}', [FrontendFacility::class, 'show'])->name('show');
    
    // API endpoint untuk AJAX
    Route::get('/api/{id}', [FrontendFacility::class, 'getFacilityData'])->name('data');
});

/*
|--------------------------------------------------------------------------
| Events Routes
|--------------------------------------------------------------------------
*/
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/calendar', [EventController::class, 'calendar'])->name('calendar');
    Route::get('/{event:slug}', [EventController::class, 'show'])->name('show');
    
    // API endpoint untuk AJAX
    Route::get('/api/by-date', [EventController::class, 'getByDate'])->name('api.by-date');
});

/*
|--------------------------------------------------------------------------
| Scholarships Routes
|--------------------------------------------------------------------------
*/
Route::prefix('beasiswa')->name('scholarships.')->group(function () {
    Route::get('/', [FrontendScholarshipController::class, 'index'])->name('index');
    Route::get('/{scholarship}', [FrontendScholarshipController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::prefix('profil')->name('profile.')->group(function () {
    Route::get('/sejarah', [FrontendProfile::class, 'sejarah'])->name('history');
    Route::get('/sambutan-dekan', [FrontendProfile::class, 'deanGreeting'])->name('dean');
    Route::get('/visi-misi', [FrontendProfile::class, 'visiMisi'])->name('visi-misi');
    Route::get('/keunggulan-kompetitif', [FrontendProfile::class, 'keunggulanKompetitif'])->name('keunggulan');
    Route::get('/struktur-organisasi', [FrontendProfile::class, 'strukturOrganisasi'])->name('struktur');
    Route::get('/sarana-prasarana', [FrontendProfile::class, 'saranaPrasarana'])->name('sarana');
    Route::get('/kemahasiswaan', [FrontendProfile::class, 'kemahasiswaan'])->name('kemahasiswaan');

    // Accreditation Routes
    Route::prefix('akreditasi')->name('accreditation.')->group(function () {
        Route::get('/', [FrontendAccreditationController::class, 'index'])->name('index');
        Route::get('/perguruan-tinggi', [FrontendAccreditationController::class, 'institution'])->name('institution');
        Route::get('/program-studi', [FrontendAccreditationController::class, 'programs'])->name('programs');
        Route::get('/riwayat', [FrontendAccreditationController::class, 'history'])->name('history');
        Route::get('/{accreditation:slug}/download', [FrontendAccreditationController::class, 'download'])->name('download');
    });
});

/*
|--------------------------------------------------------------------------
| Gallery Routes
|--------------------------------------------------------------------------
*/
Route::prefix('galeri')->name('galleries.')->group(function () {
    Route::get('/', [FrontendGalleryController::class, 'index'])->name('index');
    Route::get('/media', [FrontendGalleryController::class, 'allMedia'])->name('all-media');
    Route::get('/{slug}', [FrontendGalleryController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Journals Routes
|--------------------------------------------------------------------------
*/
Route::prefix('journals')->name('journals.')->group(function () {
    Route::get('/', [JournalController::class, 'index'])->name('index');
    Route::get('/{slug}', [JournalController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Documents Routes
|--------------------------------------------------------------------------
*/
// Dokumen Biasa (Simple Documents)
Route::prefix('dokumen')->name('documents.')->group(function () {
    Route::get('/', [FrontendDocumentController::class, 'index'])->name('index');
    Route::get('/{document}/download', [FrontendDocumentController::class, 'download'])->name('download');
});

// Dokumen Folder (Hierarchical Documents)
Route::prefix('dokumen-folder')->name('document-folders.')->group(function () {
    Route::get('/', [DocumentFolderController::class, 'index'])->name('index');
    Route::get('/kategori/{category:slug}', [DocumentFolderController::class, 'category'])->name('category');
    Route::get('/folder/{folder}', [DocumentFolderController::class, 'folder'])->name('folder');
    Route::get('/file/{file}/download', [DocumentFolderController::class, 'download'])->name('download');
    Route::get('/file/{file}/preview', [DocumentFolderController::class, 'preview'])->name('preview');
});

/*
|--------------------------------------------------------------------------
| Organizational Structure
|--------------------------------------------------------------------------
*/
Route::get('/organizational-structure', [FrontendOrgController::class, 'index'])
    ->name('organizational-structure');

/*
|--------------------------------------------------------------------------
| Legal Pages
|--------------------------------------------------------------------------
*/
Route::view('/privacy-policy', 'legal.privacy-policy')->name('privacy.policy');
Route::view('/terms-of-service', 'legal.terms-of-service')->name('terms.service');