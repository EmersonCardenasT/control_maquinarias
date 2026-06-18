<?php

use App\Http\Controllers\CargaController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Volquetes\Index as VolquetesIndex;
use App\Livewire\Cargas\Index as ControlCargasVolquetes;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('/volquetes', VolquetesIndex::class)
        ->name('volquetes.index');

    Route::get('/cargas', ControlCargasVolquetes::class)
        ->name('cargas.index');

    Route::get(
                '/cargas/exportar',
                [CargaController::class, 'exportar']
            )->name('cargas.exportar');
});

require __DIR__.'/settings.php';
