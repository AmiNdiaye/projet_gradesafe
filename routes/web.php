<?php

use App\Http\Controllers\Export\ExportController;
use App\Http\Controllers\Scan\ScanFileController;
use App\Livewire\Academic\AnneesIndex;
use App\Livewire\Academic\DepartementsIndex;
use App\Livewire\Academic\FilieresIndex;
use App\Livewire\Academic\ModulesIndex;
use App\Livewire\Admin\AuditsIndex;
use App\Livewire\Admin\UsersIndex;
use App\Livewire\Exports\ExportsIndex;
use App\Livewire\Jurys\JurysIndex;
use App\Livewire\Notes\NotesIndex;
use App\Livewire\Portal\MesNotes;
use App\Livewire\Scan\CorrectOcr;
use App\Livewire\Scan\ScanIndex;
use App\Livewire\Students\EtudiantsIndex;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth'])->prefix('academique')->name('academique.')->group(function () {
    Route::redirect('/', '/academique/modules')->name('index');

    Route::get('/modules', ModulesIndex::class)
        ->middleware('permission:modules.manage')
        ->name('modules');

    Route::get('/filieres', FilieresIndex::class)
        ->middleware('permission:filieres.manage')
        ->name('filieres');

    Route::get('/departements', DepartementsIndex::class)
        ->middleware('permission:departements.manage')
        ->name('departements');

    Route::get('/annees', AnneesIndex::class)
        ->middleware('permission:annees.manage')
        ->name('annees');
});

Route::middleware(['auth', 'permission:etudiants.manage'])->group(function () {
    Route::get('/etudiants', EtudiantsIndex::class)->name('etudiants.index');
});

Route::middleware(['auth', 'permission:notes.submit|notes.validate-filiere|notes.reject|notes.lock'])->group(function () {
    Route::get('/notes', NotesIndex::class)->name('notes.index');
});

Route::middleware(['auth', 'permission:jurys.start'])->group(function () {
    Route::get('/jurys', JurysIndex::class)->name('jurys.index');
});

Route::middleware(['auth', 'permission:users.manage'])->group(function () {
    Route::get('/admin/utilisateurs', UsersIndex::class)->name('admin.users');
});

Route::middleware(['auth', 'permission:audits.read'])->group(function () {
    Route::get('/admin/audits', AuditsIndex::class)->name('admin.audits');
});

Route::middleware(['auth', 'permission:notes.view-own'])->group(function () {
    Route::get('/mes-notes', MesNotes::class)->name('portal.mes-notes');
});

Route::middleware(['auth'])->prefix('exports')->name('exports.')->group(function () {
    // Index + exports agrégés : réservés admin / scolarité / chef filière.
    Route::middleware('permission:exports.bulletins|exports.raw-data')->group(function () {
        Route::get('/', ExportsIndex::class)->name('index');
        Route::get('/pv/{promotion}/{semestre}', [ExportController::class, 'pvDeliberation'])->name('pv');
        Route::get('/notes/{promotion}/{semestre}', [ExportController::class, 'notesBrutes'])->name('notes-brutes');
    });

    // Bulletin individuel : accessible à tout authentifié ; le contrôleur
    // vérifie en détail exports.bulletins OU (bulletins.download-own + owner).
    Route::get('/bulletin/{deliberation}', [ExportController::class, 'bulletin'])->name('bulletin');
});

Route::middleware(['auth'])->prefix('scan')->name('scan.')->group(function () {
    Route::get('/', ScanIndex::class)
        ->middleware('permission:notes.scan')
        ->name('index');

    Route::get('/correct/{feuille}', CorrectOcr::class)
        ->middleware('permission:notes.correct-ocr')
        ->name('correct');

    Route::get('/file/{feuille}', [ScanFileController::class, 'show'])
        ->name('file');
});

require __DIR__.'/auth.php';
