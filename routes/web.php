<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\QuestionsController;
use App\Http\Controllers\AnswersController;
use App\Models\User;

Route::get('/', [QuestionsController::class, 'index'])->name('home');
Route::get('/dashboard', [QuestionsController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
Route::resource('questions', QuestionsController::class);

Route::get('/questions/{question}/answers/create', [AnswersController::class, 'create'])->name('answers.create');
Route::post('/questions/{question}/answers/store', [AnswersController::class, 'store'])->name('answers.store');
Route::resource('answers', AnswersController::class);
Route::get('/users/{user}/users/show', [UsersController::class, 'show'])->name('users.show');
Route::get('/users/users/edit', [UsersController::class, 'edit'])->name('users.edit');
Route::put('/users/users/update', [UsersController::class, 'update'])->name('users.update');
});




require __DIR__.'/auth.php';
