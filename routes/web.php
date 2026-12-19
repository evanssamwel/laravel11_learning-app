<?php

use App\Http\Controllers\LearningController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LearningController::class, 'index'])->name('dashboard');
Route::get('/learn', [LearningController::class, 'index'])->name('learn.index');
Route::get('/learn/{lesson:slug}', [LearningController::class, 'show'])->name('learn.show');
Route::post('/learn/{lesson:slug}/complete', [LearningController::class, 'complete'])
    ->middleware('auth')
    ->name('learn.complete');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('note', NoteController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
