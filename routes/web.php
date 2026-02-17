<?php

use App\Http\Controllers\AppController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AppController::class, 'dashboard'])->name('dashboard');
Route::get('/sessions', [AppController::class, 'sessions'])->name('sessions');
Route::get('/sessions/new', [AppController::class, 'newSession'])->name('sessions.new');
Route::get('/sessions/{session}', [AppController::class, 'session'])->name('sessions.show');
Route::get('/reports', [AppController::class, 'reports'])->name('reports');
Route::get('/reports/{report}', [AppController::class, 'report'])->name('reports.show');
