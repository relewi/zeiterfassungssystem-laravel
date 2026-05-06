<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZeitController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UrlaubsantragController;
use App\Http\Controllers\Admin\UserController;

// Öffentliche Startseite
Route::get('/', function () {
    return view('welcome');
});

// Such
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


// Dashboard für eingeloggte & verifizierte Nutzer
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Authentifizierte Benutzer-Routen
Route::middleware('auth')->group(function () {

    // Zeiterfassung (Start/Stop, Pausen)
    Route::resource('zeit', ZeitController::class);
    Route::get('/zeit/create', [ZeitController::class, 'create'])->name('zeit.create');
    // Route::post('/zeit/store', [ZeitController::class, 'store'])->name('zeit.store');

    Route::post('/zeit/start', [ZeitController::class, 'startZeit'])->name('zeit.start');
    Route::post('/zeit/stop', [ZeitController::class, 'stopZeit'])->name('zeit.stop');

    Route::post('/pause/start', [ZeitController::class, 'startPause'])->name('pause.start');
    Route::post('/pause/stop', [ZeitController::class, 'stopPause'])->name('pause.stop');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/profile/export-times', [ProfileController::class, 'export'])->name('profile.export-times');

    // Urlaubsanträge (eigener)
    Route::get('/urlaub/beantragen', [UrlaubsantragController::class, 'create'])->name('urlaub.create');
    Route::post('/urlaub/speichern', [UrlaubsantragController::class, 'store'])->name('urlaub.store');
    Route::get('/meine-urlaubsantraege', [UrlaubsantragController::class, 'meineAntraege'])->name('urlaub.meine');

    // Admin/Manager: alle Anträge anzeigen & bearbeiten
    Route::get('/urlaub/antraege', [UrlaubsantragController::class, 'index'])->name('urlaub.index');
    Route::post('/urlaub/{antrag}/status', [UrlaubsantragController::class, 'updateStatus'])
        ->middleware(['auth', 'is_admin'])
        ->name('urlaub.updateStatus');

        
});

    // Zeit aktualisieren
    // Route::put('/zeit/{id}', [ZeitController::class, 'update'])->name('zeit.update');

    // Admin-Routen
    Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin-Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Benutzerliste anzeigen
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    // Benutzer bearbeiten
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');

    // Admin-Rechte umschalten
    Route::post('/users/{user}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('users.toggleAdmin');

    // Einzelnen Benutzer anzeigen inkl. Zeiterfassungen
    Route::get('/users/{id}', [AdminController::class, 'showUser'])->name('users.show');

    // CSV-Export aller Zeiten
    Route::get('/zeiten/export', [ZeitController::class, 'export'])->name('zeiten.export');
});

require __DIR__.'/auth.php';