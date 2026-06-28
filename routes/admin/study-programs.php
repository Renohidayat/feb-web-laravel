<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\StudyProgramController;

Route::get('/study-programs', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/study-programs/{studyProgram}/edit', [StudyProgramController::class, 'edit'])->name('study-programs.edit');
Route::put('/study-programs/{studyProgram}', [StudyProgramController::class, 'update'])->name('study-programs.update');
