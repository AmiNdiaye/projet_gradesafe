<?php

use App\Livewire\Academic\AnneesIndex;
use App\Livewire\Academic\DepartementsIndex;
use App\Livewire\Academic\FilieresIndex;
use App\Livewire\Academic\ModulesIndex;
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

require __DIR__.'/auth.php';
