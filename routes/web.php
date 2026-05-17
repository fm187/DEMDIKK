<?php

use Illuminate\Support\Facades\Route;

// Controllers Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VehiculeController;
use App\Http\Controllers\Admin\LigneController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\ReceveurController;
 use App\Http\Controllers\Admin\RapportController;

// Controllers Receveur
use App\Http\Controllers\Receveur\CaisseController;
use App\Http\Controllers\Receveur\TicketController;
use App\Http\Controllers\Receveur\JournalController;

// ─── Accueil ──────────────────────────────────────────────────
Route::get('/', function () {
    return redirect(route('login', absolute: false));
});

// Bloquer register
Route::get('/register', function () {
    return redirect(route('login', absolute: false));
});

// ─── Dashboard (requis par Breeze) ────────────────────────────
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('receveur.ticket.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// ══════════════════════════════════════════════════════════════
//  ADMIN
// ══════════════════════════════════════════════════════════════

// Dashboard
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.dashboard');

// ─── Véhicules ────────────────────────────────────────────────
Route::get('/admin/vehicules', [VehiculeController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.vehicules.index');

Route::get('/admin/vehicules/create', [VehiculeController::class, 'create'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.vehicules.create');

Route::post('/admin/vehicules', [VehiculeController::class, 'store'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.vehicules.store');

Route::get('/admin/vehicules/{vehicules}/edit', [VehiculeController::class, 'edit'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.vehicules.edit');

Route::put('/admin/vehicules/{vehicules}', [VehiculeController::class, 'update'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.vehicules.update');

Route::delete('/admin/vehicules/{vehicules}', [VehiculeController::class, 'destroy'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.vehicules.destroy');

// ─── Lignes ───────────────────────────────────────────────────
Route::get('/admin/lignes', [LigneController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.lignes.index');

Route::get('/admin/lignes/create', [LigneController::class, 'create'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.lignes.create');

Route::post('/admin/lignes', [LigneController::class, 'store'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.lignes.store');

Route::get('/admin/lignes/{lignes}/edit', [LigneController::class, 'edit'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.lignes.edit');

Route::put('/admin/lignes/{lignes}', [LigneController::class, 'update'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.lignes.update');

Route::delete('/admin/lignes/{lignes}', [LigneController::class, 'destroy'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.lignes.destroy');

// ─── Sections ─────────────────────────────────────────────────
Route::get('/admin/sections', [SectionController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.sections.index');

Route::get('/admin/sections/create', [SectionController::class, 'create'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.sections.create');

Route::post('/admin/sections', [SectionController::class, 'store'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.sections.store');

Route::get('/admin/sections/{sections}/edit', [SectionController::class, 'edit'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.sections.edit');

Route::put('/admin/sections/{sections}', [SectionController::class, 'update'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.sections.update');

Route::delete('/admin/sections/{sections}', [SectionController::class, 'destroy'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.sections.destroy');

// ─── Receveurs ────────────────────────────────────────────────
Route::get('/admin/receveurs', [ReceveurController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.receveurs.index');

Route::get('/admin/receveurs/create', [ReceveurController::class, 'create'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.receveurs.create');

Route::post('/admin/receveurs', [ReceveurController::class, 'store'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.receveurs.store');

Route::delete('/admin/receveurs/{id}', [ReceveurController::class, 'destroy'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.receveurs.destroy');


   

Route::get('/admin/rapports', [RapportController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.rapports.index');

// ══════════════════════════════════════════════════════════════
//  RECEVEUR
// ══════════════════════════════════════════════════════════════

// ─── Caisse ───────────────────────────────────────────────────
Route::get('/receveur/caisse/ouvrir', [CaisseController::class, 'create'])
    ->middleware(['auth', 'verified', 'role:receveur'])
    ->name('receveur.caisse.ouvrir');

Route::post('/receveur/caisse/ouvrir', [CaisseController::class, 'store'])
    ->middleware(['auth', 'verified', 'role:receveur'])
    ->name('receveur.caisse.store');

Route::post('/receveur/caisse/cloture', [CaisseController::class, 'cloture'])
    ->middleware(['auth', 'verified', 'role:receveur'])
    ->name('receveur.caisse.cloture');

// ─── Ticket ───────────────────────────────────────────────────
Route::get('/receveur/ticket', [TicketController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:receveur'])
    ->name('receveur.ticket.index');

Route::post('/receveur/ticket', [TicketController::class, 'store'])
    ->middleware(['auth', 'verified', 'role:receveur'])
    ->name('receveur.ticket.store');

// ─── Journal ──────────────────────────────────────────────────
Route::get('/receveur/journal', [JournalController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:receveur'])
    ->name('receveur.journal.index');

// ══════════════════════════════════════════════════════════════
//  PROFILE
// ══════════════════════════════════════════════════════════════
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';