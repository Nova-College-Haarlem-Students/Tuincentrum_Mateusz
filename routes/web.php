<?php

use App\Http\Controllers\AfdelingController;
use App\Http\Controllers\KwekerController;
use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/planten');

// Planten: overzicht, detail, toevoegen, aanpassen, verwijderen (US1, 2, 7, 8, 9)
Route::resource('planten', PlantController::class)->parameters(['planten' => 'plant']);

// Afdelingen: overzicht en een pagina per afdeling (US3)
Route::get('/afdelingen', [AfdelingController::class, 'index'])->name('afdelingen.index');
Route::get('/afdelingen/{afdeling}', [AfdelingController::class, 'show'])->name('afdelingen.show');

// Kwekers: een pagina per kweker (US4)
Route::get('/kwekers/{kweker}', [KwekerController::class, 'show'])->name('kwekers.show');