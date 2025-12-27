<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Etudiant\DashboardController as EtudiantDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(
            auth()->user()->role === 'ADMIN'
                ? 'admin.etudiants.index'
                : 'etudiant.dashboard'
        );
    }

    return view('home');
})->name('home');


Route::get('/dashboard', function () {
    $user = auth()->user();
    return $user->role === 'ADMIN'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('etudiant.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth','role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
    Route::resource('etudiants', EtudiantController::class);
});

Route::middleware(['auth','role:ETUDIANT'])->prefix('etudiant')->name('etudiant.')->group(function () {
    Route::get('/dashboard', [EtudiantDashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';
