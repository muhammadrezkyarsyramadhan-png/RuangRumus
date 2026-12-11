<?php

use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\SubtopicController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LearningController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('classes/import', [ClassController::class, 'import'])->name('classes.import');
    Route::put('classes/{class}/students/{student}/nis', [ClassController::class, 'updateStudentNis'])->name('classes.students.nis.update');
    Route::resource('classes', ClassController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('subtopics', SubtopicController::class);
    Route::resource('slides', SlideController::class)->only(['store', 'update', 'destroy']);
    Route::post('subjects/{subject}/quizzes', [QuizController::class, 'store'])->name('subjects.quizzes.store');
    Route::put('subjects/{subject}/quizzes/{quiz}', [QuizController::class, 'update'])->name('subjects.quizzes.update');
    Route::delete('subjects/{subject}/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('subjects.quizzes.destroy');

    // BENAR — di dalam group → nama: admin.export.subjects-csv
    Route::get('export/subjects-csv', [ExportController::class, 'subjectsCsv'])
        ->name('export.subjects-csv');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [LearningController::class, 'home'])->name('dashboard');
    Route::get('/kelas/{slug}', [LearningController::class, 'subjects'])->name('classes.show');
    Route::get('/materi/{slug}', [LearningController::class, 'subtopics'])->name('subjects.show');
    Route::get('/submateri/{slug}', [LearningController::class, 'topics'])->name('subtopics.show');
    Route::get('/belajar/{slug}', [LearningController::class, 'slide'])->name('slides.show');
    Route::get('/slide-images/{slide}/{kind}', [LearningController::class, 'slideImage'])
        ->where('kind', 'formula|illustration')
        ->name('slides.image');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::view('/tentang', 'learning.about')->name('about');
