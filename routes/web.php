<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SondageController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;

// ==========================================
// ROUTES PUBLIQUES
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ==========================================
// ROUTES AUTHENTIFICATION (Breeze)
// ==========================================
require __DIR__.'/auth.php';

// ==========================================
// ROUTES PROTÉGÉES (utilisateur connecté)
// ==========================================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Sondages
    Route::resource('sondages', SondageController::class);

    // Votes
    Route::post('/sondages/{sondage}/voter', [VoteController::class, 'store'])->name('votes.store');
    Route::get('/sondages/{sondage}/resultats', [VoteController::class, 'resultats'])->name('votes.resultats');

});

// ==========================================
// ROUTES ADMIN
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gestion utilisateurs
    Route::get('/utilisateurs', [AdminController::class, 'utilisateurs'])->name('utilisateurs');
    Route::delete('/utilisateurs/{user}', [AdminController::class, 'deleteUser'])->name('utilisateurs.delete');

    // Gestion sondages
    Route::get('/sondages', [AdminController::class, 'sondages'])->name('sondages');
    Route::delete('/sondages/{sondage}', [AdminController::class, 'deleteSondage'])->name('sondages.delete');
    Route::patch('/sondages/{sondage}/cloturer', [AdminController::class, 'cloturerSondage'])->name('sondages.cloturer');

});