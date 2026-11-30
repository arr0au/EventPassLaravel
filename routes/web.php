<?php

use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\AlumneController;
use App\Http\Controllers\ConvidatController;
use App\Http\Controllers\EscanejadorController;
use App\Http\Controllers\EsdevenimentController;
use App\Http\Controllers\MatriculacioController;
use App\Http\Controllers\PuntControlController;
use Illuminate\Support\Facades\Route;

Route::name('admin.')->group(function () {
    Route::view('/', 'admin.menu')->name('menu');
    Route::get('/consultar_assistents', [MatriculacioController::class, 'assistents'])->name('consultar_assistents');
    Route::get('/gestio_punts', [PuntControlController::class, 'index'])->name('gestio_punts');
    Route::put('/gestio_punts', [PuntControlController::class, 'update'])->name('gestio_punts.update');
    Route::post('/gestio_punts', [PuntControlController::class, 'store'])->name('gestio_punts.store');
    Route::delete('/gestio_punts', [PuntControlController::class, 'destroy'])->name('gestio_punts.destroy');
    Route::view('/consultar_registres', 'admin.consultar_registres')->name('consultar_registres');
    Route::get('/consultar_ranquing', [AlumneController::class, 'ranquing'])->name('consultar_ranquing');
    Route::view('/configuracio', 'admin.configuracio')->name('configuracio');
    Route::get('/consultar_estadistiques', [AlumneController::class, 'estadistiques'])->name('consultar_estadistiques');
    Route::get('/alumnes/{alumne}/qr', [AlumneController::class, 'show'])->name('alumnes.qr');
    Route::get('/gestionar_alumnes', [AlumneController::class, 'index'])->name('gestionar_alumnes');
});
Route::view('/login', 'user.form_login')->name('login');

Route::resources([
    'alumne' => AlumneController::class,
    'administrador' => AdministradorController::class,
    'convidat' => ConvidatController::class,
    'escanejador' => EscanejadorController::class,
    'esdeveniment' => EsdevenimentController::class,
    'matriculacio' => MatriculacioController::class,
]);
