<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\postulantescrontrolador;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\egresado\egresadoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/index', [egresadoController::class, 'index'])->name('index');
Route::get('/bachiller', [egresadoController::class, 'bachiller'])->name('bachiller.index');
// Ruta para ver/descargar el PDF del proyecto del egresado
Route::get('/egresado/proyecto/{id_proyecto}/ver-pdf', [egresadoController::class, 'verPdfProyecto'])->name('proyecto.ver-pdf');
