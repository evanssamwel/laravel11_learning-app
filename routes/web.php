<?php

use App\Http\Controllers\LearningController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LearningController::class, 'index'])->name('dashboard');
Route::get('/learn', [LearningController::class, 'index'])->name('learn.index');
Route::get('/bookmarks', [LearningController::class, 'bookmarks'])
    ->middleware('auth')
    ->name('learn.bookmarks');
Route::get('/quiz-history', [LearningController::class, 'quizHistory'])
    ->middleware('auth')
    ->name('learn.quiz-history');
Route::get('/certificate', [LearningController::class, 'certificate'])
    ->middleware('auth')
    ->name('learn.certificate');
Route::get('/learn/{lesson:slug}', [LearningController::class, 'show'])->name('learn.show');
Route::post('/learn/{lesson:slug}/complete', [LearningController::class, 'complete'])
    ->middleware('auth')
    ->name('learn.complete');
Route::post('/learn/{lesson:slug}/quiz', [LearningController::class, 'submitQuiz'])->name('learn.quiz');
Route::post('/learn/{lesson:slug}/discussions', [LearningController::class, 'storeQuestion'])
    ->middleware('auth')
    ->name('learn.discussions.store');
Route::post('/learn/{lesson:slug}/discussions/{discussion}/replies', [LearningController::class, 'storeReply'])
    ->middleware('auth')
    ->name('learn.discussions.reply');
Route::post('/learn/{lesson:slug}/bookmark', [LearningController::class, 'bookmark'])
    ->middleware('auth')
    ->name('learn.bookmark');
Route::delete('/learn/{lesson:slug}/bookmark', [LearningController::class, 'removeBookmark'])
    ->middleware('auth')
    ->name('learn.bookmark.destroy');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('note', NoteController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
