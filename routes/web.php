<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', fn() => redirect()->route('students.index'));

Route::get('students/export/pdf', [StudentController::class, 'exportPdf'])->name('students.exportPdf');
Route::get('students/export/excel', [StudentController::class, 'exportExcel'])->name('students.exportExcel');
Route::resource('students', StudentController::class);
