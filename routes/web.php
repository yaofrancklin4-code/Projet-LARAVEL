<?php

use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FiliereController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes des étudiants
Route::get('etudiants', [EtudiantController::class, 'index'])->name('etudiants.index');
Route::get('etudiants/create', [EtudiantController::class, 'create'])->name('etudiants.create');
Route::post('etudiants', [EtudiantController::class, 'store'])->name('etudiants.store');
Route::get('etudiants/{etudiant}', [EtudiantController::class, 'show'])->name('etudiants.show');
Route::get('etudiants/{etudiant}/edit', [EtudiantController::class, 'edit'])->name('etudiants.edit');
Route::put('etudiants/{etudiant}', [EtudiantController::class, 'update'])->name('etudiants.update');
Route::get('etudiants/{etudiant}/confirm-delete', [EtudiantController::class, 'confirmDelete'])->name('etudiants.confirm-delete');
Route::delete('etudiants/{etudiant}', [EtudiantController::class, 'destroy'])->name('etudiants.destroy');

// Routes des filières
Route::get('filieres/create', [FiliereController::class, 'create'])->name('filieres.create');
Route::post('filieres', [FiliereController::class, 'store'])->name('filieres.store');
