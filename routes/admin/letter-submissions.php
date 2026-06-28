<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LetterSubmissionController as AdminLetterSubmissionController;

/*
|--------------------------------------------------------------------------
| Letter Submissions Management Routes
|--------------------------------------------------------------------------
*/

Route::prefix('letter-submissions')->name('letter-submissions.')->group(function () {
    
    // List & Show
    Route::get('/', [AdminLetterSubmissionController::class, 'index'])
        ->name('index')
        ->middleware('throttle:60,1');
    
    Route::get('/{letterSubmission}', [AdminLetterSubmissionController::class, 'show'])
        ->name('show')
        ->middleware('throttle:60,1');
    
    // Actions
    Route::post('/{letterSubmission}/approve', [AdminLetterSubmissionController::class, 'approve'])
        ->name('approve')
        ->middleware('throttle:30,1');
    
    Route::delete('/{letterSubmission}', [AdminLetterSubmissionController::class, 'destroy'])
        ->name('destroy')
        ->middleware('throttle:30,1');
    
    // Bulk Actions
    Route::post('/bulk/approve', [AdminLetterSubmissionController::class, 'bulkApprove'])
        ->name('bulk-approve')
        ->middleware('throttle:30,1');
    
    Route::post('/bulk/delete', [AdminLetterSubmissionController::class, 'bulkDelete'])
        ->name('bulk-delete')
        ->middleware('throttle:30,1');
    
    // Print Preview
    Route::get('/{letterSubmission}/print', [AdminLetterSubmissionController::class, 'print'])
        ->name('print')
        ->middleware('throttle:60,1');
});