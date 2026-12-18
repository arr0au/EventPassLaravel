<?php

use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\AlumneController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConvidatController;
use App\Http\Controllers\EscanejadorController;
use App\Http\Controllers\EsdevenimentController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MatriculacioController;
use App\Http\Controllers\PuntControlController;
use App\Http\Controllers\QRController;
use Illuminate\Support\Facades\Route;

Route::get('/qr/{dni?}', [QRController::class, 'generar'])->name('qr.generar');

Route::redirect('/', '/login');
Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/ranking_clase', [AlumneController::class, 'ranquingClassesPublic'])->name('ranking.clase');

Route::middleware('rol:alumne')->group(function () {
    Route::get('/espai/alumne', [AlumneController::class, 'inici'])->name('alumne.inici');
});

Route::middleware('rol:convidat')->group(function () {
    Route::get('/espai/convidat', [ConvidatController::class, 'inici'])->name('convidat.inici');
});

Route::middleware('rol:escanejador')->group(function () {
    Route::get('/espai/escanejador', [EscanejadorController::class, 'inici'])->name('escanejador.inici');
    Route::post('/espai/escanejador/buscar-alumne', [EscanejadorController::class, 'buscarAlumne'])->name('escanejador.buscar_alumne');
    Route::post('/espai/escanejador/validar', [EscanejadorController::class, 'validarQr'])->name('escanejador.validar');
    Route::post('/espai/escanejador/tornar-admin', [AuthController::class, 'tornarAAdmin'])->name('escanejador.tornar_admin');
});

Route::middleware('rol:admin')->group(function () {
    Route::name('admin.')->group(function () {
        Route::view('/admin', 'admin.menu')->name('menu');
        Route::post('/admin/canviar-a-escanejador', [AuthController::class, 'canviarAEscanejador'])->name('canviar_a_escanejador');
        Route::get('/consultar_assistents', [MatriculacioController::class, 'assistents'])->name('consultar_assistents');
        Route::post('/consultar_assistents', [MatriculacioController::class, 'afegirAssistent'])->name('consultar_assistents.store');
        Route::post('/consultar_assistents/{matriculacio}/validar', [MatriculacioController::class, 'validarAssistent'])->name('consultar_assistents.validar');
        Route::post('/alumne/cercar-qr', [AlumneController::class, 'cercarPerQr'])->name('alumne.cercar_qr');
        Route::get('/modificar_puntuacio', [AlumneController::class, 'modificarPuntuacio'])->name('modificar_puntuacio');
        Route::put('/modificar_puntuacio/{alumne}', [AlumneController::class, 'actualitzarPuntuacio'])->name('modificar_puntuacio.update');
        Route::get('/gestio_punts', [PuntControlController::class, 'index'])->name('gestio_punts');
        Route::put('/gestio_punts', [PuntControlController::class, 'update'])->name('gestio_punts.update');
        Route::post('/gestio_punts', [PuntControlController::class, 'store'])->name('gestio_punts.store');
        Route::delete('/gestio_punts', [PuntControlController::class, 'destroy'])->name('gestio_punts.destroy');
        Route::get('/consultar_registres', [MatriculacioController::class, 'registres'])->name('consultar_registres');
        Route::get('/consultar_ranquing', [AlumneController::class, 'ranquing'])->name('consultar_ranquing');
        Route::get('/configuracio', [AdministradorController::class, 'configuracio'])->name('configuracio');
        Route::put('/configuracio/contrasenya', [AdministradorController::class, 'actualitzarContrasenya'])->name('configuracio.contrasenya');
        Route::put('/configuracio/idioma', [AdministradorController::class, 'actualitzarIdioma'])->name('configuracio.idioma');
        Route::post('/configuracio/tancar_sessio', [AdministradorController::class, 'tancarSessio'])->name('configuracio.tancar_sessio');
        Route::get('/consultar_estadistiques', [AlumneController::class, 'estadistiques'])->name('consultar_estadistiques');
        Route::get('/exportar/assistencia', [ExportController::class, 'assistencia'])->name('exportar.assistencia');
        Route::get('/exportar/ranquing-alumnes', [ExportController::class, 'ranquingAlumnes'])->name('exportar.ranquing_alumnes');
        Route::get('/exportar/ranquing-classes', [ExportController::class, 'ranquingClasses'])->name('exportar.ranquing_classes');
    });

    Route::resources([
        'alumne' => AlumneController::class,
        'administrador' => AdministradorController::class,
        'convidat' => ConvidatController::class,
        'escanejador' => EscanejadorController::class,
        'esdeveniment' => EsdevenimentController::class,
        'matriculacio' => MatriculacioController::class,
    ]);
});
