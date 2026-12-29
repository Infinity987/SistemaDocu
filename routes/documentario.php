<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController; //para los roles

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;


use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\documentario\mesaPartes;
use App\Http\Controllers\documentario\bandeja;
use App\Http\Controllers\documentario\searchDocu;
use App\Http\Controllers\documentario\reportes;
use App\Http\Controllers\documentario\enviardocumentos;
use App\Http\Controllers\documentario\pagos;
use App\Http\Controllers\documentario\resoluciones;
use App\Http\Controllers\Admin\OficinaController;
use App\Http\Controllers\ReporteUsuariosController;
use App\Http\Controllers\documentario\ObservacionesController;
use App\Http\Controllers\documentario\RequisitosAdminController;
use App\Http\Controllers\documentario\reportesgradosytitulos;

Route::resource('users', UserController::class)->names('admin.users');
route::post('/admin/registerUser', [RegisterController::class, 'register'])->name('admin.registerUser');

route::get('/Docu', [mesaPartes::class, 'index'])->name('mesapar.index');
route::get('/Docu/num_tipo_documento_expe/{idtipo_docu}/{emisor}/{iddocumento?}', [mesaPartes::class, 'num_tipo_documento_expe'])->name('num_tipo_documento_expe'); //trae el ultimo id del ducu, para sumarlo
route::get('/Docu/num_tipo_documento_expe_m/{idtipo_docu}/{emisor}', [mesaPartes::class, 'num_tipo_documento_expe_m'])->name('num_tipo_documento_expe_m'); //trae el ultimo id del ducu, PARA MESA DE PARTES
route::get('/buscarUsuario', [mesaPartes::class, 'buscarUsuario'])->name('buscarUsuario');
Route::post('/docu/generar-word', [mesaPartes::class, 'generarWordBorrador'])->name('mesaPartes.word');
route::post('/Docu/registrarDocu', [mesaPartes::class, 'registrarDocu'])->name('registrarDocu');
route::post('/Docu/registrarDocu_m', [mesaPartes::class, 'registrarDocu_m'])->name('registrarDocu_m');
route::get('/Docu/emitidos/{idtipo_docu}/{emisor}', [mesaPartes::class, 'emitidos'])->name('mesapar.emitidos');
route::get('/Docu/emitidos_m/{idtipo_docu}/{emisor}', [mesaPartes::class, 'emitidos_m'])->name('mesapar.emitidos_m');
route::get('/Docu/showEmitido/{id}', [mesaPartes::class, 'showEmitido'])->name('mesapar.showEmitido');
route::post('/Docu/updateDocuEmi/{iddocumentos}', [mesaPartes::class, 'updateDocuEmi'])->name('mesapar.updateDocuEmi');
route::get('/traerDepen', [mesaPartes::class, 'traerDepen'])->name('traerDepen');
route::get('/traerDepen_m', [mesaPartes::class, 'traerDepen_m'])->name('traerDepen_m');
route::get('/buscarDocentes', [mesaPartes::class, 'buscarDocentes'])->name('buscarDocentes');
route::get('/buscarEgresados', [mesaPartes::class, 'buscarEgresados'])->name('buscarEgresados');
Route::get('/documentario/buscar-alumnos', [mesaPartes::class, 'buscarAlumnos'])->name('buscarAlumnos');
Route::get('/buscar-entidad', [mesaPartes::class, 'buscarEntidad'])->middleware('auth')->name('buscarEntidad');
route::post('/enviardocumentos/responder', [enviardocumentos::class, 'responder'])->name('enviardocumentos.responder');
route::post('/enviardocumentos/responderoficinas', [enviardocumentos::class, 'responderoficinas'])->name('enviardocumentos.responderoficinas');
route::get('/enviardocumentos/solucionar/{id}', [enviardocumentos::class, 'solucionar'])->name('enviardocumentos.solucionar');
Route::post('/enviardocumentos/derivar-director/{id}', [enviardocumentos::class, 'derivarDirector'])->name('enviardocumentos.derivarDirector');

route::get('/recibidos/responder/{iddocument}', [enviardocumentos::class, 'responderDocumento'])->middleware('auth')->name('enviardocumentos.responderDocumento');
//pdf de director
Route::post('/enviardocumentos/generar-pdf', [enviardocumentos::class, 'generarPDF'])->name('emitirdirector.generarPDF');

route::get('/bandeja', [bandeja::class, 'index'])->name('mesapar.bandeja');
route::get('/bandeja/{idtipo_estado}/{emisor}', [bandeja::class, 'bandejaEstado'])->name('bandeja.bandejaEstado');
route::get('/bandeja/recibir/{idtipo_estado}/{iddocument}/{movimient}/{iddependencias_emior}', [bandeja::class, 'bandejaEstado_upda'])->name('bandeja.recibir');

route::get('/searchDocu', [searchDocu::class, 'index'])->name('searchDocu.index');
route::get('/searchDocu/search', [searchDocu::class, 'search'])->name('searchDocu.numex');

route::get('/reporDepen', [reportes::class, 'index'])->name('reporDepen.index');
route::post('/reporDepen/chartLine/tasa', [reportes::class, 'mostrarTasaSla'])->name('chart.line.tasa');

Route::get('/preview-pdf/{filename}', function ($filename) {
    // Buscamos en el disco temporal de Livewire
    $path = 'livewire-tmp/' . $filename;

    if (!Storage::disk('local')->exists($path)) {
        abort(404);
    }

    $file = Storage::disk('local')->get($path);

    return response($file, 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $filename . '"'
    ]);
})->name('pdf.preview')->middleware('auth');
// pagos ver
route::get('/pagos', [pagos::class, 'index'])->name('pagos.index');
//resoluciones
// ✅ MODIFICADA: Ahora acepta un ID opcional al final
Route::get('/resoluciones/{id?}', [resoluciones::class, 'index'])->name('resoluciones.index');
Route::get('/resoluciones/generar/{id_proyecto}', [resoluciones::class, 'generarWord'])->name('resoluciones.generar');
Route::resource('oficinas', OficinaController::class)->names('admin.oficinas');

Route::get('/admin/usuarios-activos', [ReporteUsuariosController::class, 'index'])->name('usuarios_activos');
Route::get('/datos', [mesaPartes::class, 'datos'])->name('datos.docu');
Route::post('/usuario/toggle-permiso-asistentes', [mesaPartes::class, 'togglePermisoAsistentes'])->name('usuario.togglePermiso');
Route::post('/usuario/actualizar-logo-depen', [mesaPartes::class, 'actualizarLogoDependencia'])->name('usuario.actualizarLogo');
// Route::get('/buscarPersonalPorDependencia/{id_dependencia}', [mesaPartes::class, 'buscarPersonalPorDependencia'])->name('documentario.buscarPersonalDependencia');
Route::post('/observacion/registrar', [bandeja::class, 'registrarObservacion'])->name('observacion.registrar');

// Rutas de Observaciones

Route::get('/observaciones-totales', [ObservacionesController::class, 'index'])->name('observaciones.index');
Route::get('/detalle/{id}', [ObservacionesController::class, 'detalle'])->name('observaciones.detalle');
Route::post('/subsanar', [ObservacionesController::class, 'subsanar'])->name('observaciones.subsanar');

//rutas de tramite
// Ruta 1: Listar TODOS los trámites (para el menú principal)
Route::get('/tramites', [RequisitosAdminController::class, 'indexTramites'])->name('bachillertitulo.index');

// Ruta 2: Ver/Gestionar requisitos de UN trámite específico
Route::get('/tramite/{tramite_id}', [RequisitosAdminController::class, 'index'])->name('bachillertitulo.requisitos');
Route::post('/tramite/{tramite_id}', [RequisitosAdminController::class, 'store'])->name('bachillertitulo.store');
Route::put('/tramite/{tramite_id}/{requisito_id}', [RequisitosAdminController::class, 'update'])->name('bachillertitulo.update');
Route::delete('/tramite/{tramite_id}/{requisito_id}', [RequisitosAdminController::class, 'destroy'])->name('bachillertitulo.destroy');
Route::get('/documentos/ver-pdf-sgd/{id}', [RequisitosAdminController::class, 'verPdfSgd'])->name('ver-pdf-sgd');
Route::get('/documentos/proyecto/{id_proyecto}/ver-pdf', [RequisitosAdminController::class, 'verPdfProyecto'])->name('proyecto.ver-pdf');

//reporte de grados y titulos 
Route::get('/reportegrados', [reportesgradosytitulos::class, 'index'])->name('reportebachillertitulo.index');
