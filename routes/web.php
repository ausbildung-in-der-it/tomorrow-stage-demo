<?php

use App\Http\Controllers\LearningSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LearningSessionController::class, 'index'])->name('home');
Route::get('/sessions/{session}', [LearningSessionController::class, 'show'])->name('sessions.show');
