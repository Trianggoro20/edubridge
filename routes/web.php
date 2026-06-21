<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/auth/login');

Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/materi', [AdminController::class, 'materiIndex'])->name('materi.index');
    Route::delete('/materi/{materi}', [AdminController::class, 'destroyMateri'])->name('materi.destroy');
    Route::get('/tugas', [AdminController::class, 'tugasIndex'])->name('tugas.index');
    Route::delete('/tugas/{tugas}', [AdminController::class, 'destroyTugas'])->name('tugas.destroy');
    Route::get('/kuis', [AdminController::class, 'kuisIndex'])->name('kuis.index');

    // Materi
Route::get('/materi/create', [AdminController::class, 'createMateri'])
    ->name('materi.create');

Route::post('/materi/store', [AdminController::class, 'storeMateri'])
    ->name('materi.store');

Route::get('/materi/{materi}/edit', [AdminController::class, 'editMateri'])
    ->name('materi.edit');

Route::put('/materi/{materi}', [AdminController::class, 'updateMateri'])
    ->name('materi.update');


// Tugas
Route::get('/tugas/create', [AdminController::class, 'createTugas'])
    ->name('tugas.create');

Route::post('/tugas/store', [AdminController::class, 'storeTugas'])
    ->name('tugas.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
    Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
});

Route::middleware(['auth', 'pemateri'])->prefix('pemateri')->name('pemateri.')->group(function () {
    Route::get('/dashboard', [MateriController::class, 'dashboard'])->name('dashboard');
    Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
    Route::get('/materi/create', [MateriController::class, 'create'])->name('materi.create');
    Route::post('/materi', [MateriController::class, 'store'])->name('materi.store');
    Route::get('/materi/{materi}/edit', [MateriController::class, 'edit'])->name('materi.edit');
    Route::put('/materi/{materi}', [MateriController::class, 'update'])->name('materi.update');
    Route::delete('/materi/{materi}', [MateriController::class, 'destroy'])->name('materi.destroy');
    Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
    Route::get('/tugas/create', [TugasController::class, 'create'])->name('tugas.create');
    Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
    Route::get('/tugas/{tugas}/submissions', [TugasController::class, 'submissions'])->name('tugas.submissions');
    Route::patch('/submissions/{submission}/status', [TugasController::class, 'updateSubmissionStatus'])->name('submissions.status');
});

Route::middleware(['auth'])->prefix('siswa')->name('siswa.')->group(function () {

    Route::get('/dashboard', [TugasController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/materi', [MateriController::class, 'index'])
        ->name('materi');

    Route::get('/materi/{id}', [MateriController::class, 'show'])
        ->name('materi.show');

    Route::get('/tugas', [TugasController::class, 'index'])
        ->name('tugas');

    Route::view('/kuis', 'pages.kuis')
        ->name('kuis');

    Route::get('/tugas/{tugas}/upload', [TugasController::class, 'upload'])
        ->name('tugas.upload');

    Route::post('/tugas/{tugas}/upload', [TugasController::class, 'storeSubmission'])
        ->name('tugas.upload.store');

    Route::post('/premium', [ProfilController::class, 'buyPremium'])
        ->name('premium');
});
