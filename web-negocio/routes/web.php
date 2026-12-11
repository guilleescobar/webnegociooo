<?php

use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas web - Café del Estrecho
|--------------------------------------------------------------------------
| Cada ruta tiene nombre para poder usar route('...') en las vistas.
*/

Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::get('/carta', 'carta')->name('carta');
    Route::get('/nosotros', 'nosotros')->name('nosotros');
    Route::get('/contacto', 'contacto')->name('contacto');
});
