<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\LessonVideoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Setelah login, arahkan sesuai role
Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect('/admin/courses')
        : redirect('/courses');
})->middleware('auth')->name('dashboard');

// Route profil bawaan Breeze (dibutuhkan menu navigasi)
Route::middleware('auth')->group(function () {
    Route::get('/courses', [StudentCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [StudentCourseController::class, 'show'])->name('courses.show');
    Route::get('/courses/{course}/lessons/{lesson}/video', [StudentCourseController::class, 'video'])->name('courses.lessons.video');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Streaming video: otorisasi dicek di controller
    Route::get('/lessons/{lesson}/video', [LessonVideoController::class, 'show'])
        ->name('lessons.video');
});

// Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('courses', CourseController::class)->except('show');
        Route::post('courses/{course}/lessons/reorder', [LessonController::class, 'reorder'])
            ->name('courses.lessons.reorder');
        Route::resource('courses.lessons', LessonController::class)->shallow()->except('show');
        Route::post('lessons/{lesson}/move/{direction}', [LessonController::class, 'move'])
            ->whereIn('direction', ['up', 'down'])
            ->name('lessons.move');
    });

require __DIR__.'/auth.php';