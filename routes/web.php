<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\NoteController;

Route::redirect('/', '/tasks', 301);

Route::resource('tasks', TaskController::class);
Route::post('notes', [NoteController::class, 'store'])->name('notes.store');
Route::delete('notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');