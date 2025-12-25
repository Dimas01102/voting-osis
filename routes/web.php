<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\VotingController;
use Illuminate\Support\Facades\Route;

// Redirect root to siswa login
Route::get('/', function () {
    return redirect()->route('login');
});

// ========================================
// SISWA ROUTES
// ========================================
Route::prefix('')->group(function () {
    // Auth routes
    Route::get('/login', [AuthController::class, 'showSiswaLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'siswaLogin'])->name('siswa.login.submit');

    // Protected siswa routes
    Route::middleware(['auth', 'siswa'])->group(function () {
        Route::get('/voting', [VotingController::class, 'index'])->name('siswa.voting');
        Route::post('/voting/submit', [VotingController::class, 'vote'])->name('siswa.vote.submit');
        Route::get('/results', [SiswaController::class, 'results'])->name('siswa.results');
    });
});

// ========================================
// ADMIN ROUTES
// ========================================
Route::prefix('admin')->group(function () {
    // Auth routes
    Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');

    // Protected admin routes
    Route::middleware(['auth', 'admin'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/toggle-voting', [AdminController::class, 'toggleVoting'])->name('admin.toggle-voting');
        Route::get('/results', [AdminController::class, 'results'])->name('admin.results');
        Route::post('/announcement-date', [AdminController::class, 'updateAnnouncementDate'])->name('admin.announcement-date');
        Route::post('/reset-voting', [AdminController::class, 'resetVoting'])->name('admin.reset-voting');

        // Candidate CRUD
        Route::resource('candidates', CandidateController::class)->names([
            'index' => 'admin.candidates.index',
            'create' => 'admin.candidates.create',
            'store' => 'admin.candidates.store',
            'edit' => 'admin.candidates.edit',
            'update' => 'admin.candidates.update',
            'destroy' => 'admin.candidates.destroy',
        ]);

        // Siswa CRUD
        Route::resource('siswa', SiswaController::class)->names([
            'index' => 'admin.siswa.index',
            'create' => 'admin.siswa.create',
            'store' => 'admin.siswa.store',
            'edit' => 'admin.siswa.edit',
            'update' => 'admin.siswa.update',
            'destroy' => 'admin.siswa.destroy'
        ]);
        
        // Siswa Actions
        Route::post('/siswa/{siswa}/reset-vote', [SiswaController::class, 'resetVote'])->name('admin.siswa.reset-vote');
        Route::delete('/siswa-delete-all', [SiswaController::class, 'deleteAll'])->name('admin.siswa.delete-all');
        
        // Siswa Import
        Route::get('/siswa-import', [SiswaController::class, 'showImport'])->name('admin.siswa.import');
        Route::post('/siswa-import', [SiswaController::class, 'import'])->name('admin.siswa.import.process');
        Route::get('/siswa-template', [SiswaController::class, 'downloadTemplate'])->name('admin.siswa.template');
    });
});

// ========================================
// LOGOUT ROUTE (shared)
// ========================================
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');