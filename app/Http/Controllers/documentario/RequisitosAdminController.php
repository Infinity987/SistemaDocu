<?php

namespace App\Http\Controllers\documentario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;      // ✅ AGREGAR ESTA LÍNEA
use Illuminate\Support\Facades\Storage; 

class RequisitosAdminController extends Controller
{
    /**
     * Muestra la lista de requisitos de un trámite específico
     */
    public function index($tramite_id)
    {
        $tramite = DB::connection('mysql_documentario')
            ->table('tramites_academicos')
            ->where('id', $tramite_id)
            ->first();

        if (!$tramite) {
            return redirect()->route('documentario.bachillertitulo.index')
                ->with('error', 'Trámite no encontrado');
        }

        $requisitos = DB::connection('mysql_documentario')
            ->table('requisitos_tramite as r')
            ->leftJoin('dependencias as d', 'r.oficina_emisora_id', '=', 'd.iddependencias')
            ->where('r.tramite_id', $tramite_id)
            ->select('r.*', 'd.nombre_dependencia as oficina_emisora_nombre')
            ->orderBy('r.orden')
            ->get();

        $dependencias = DB::connection('mysql_documentario')
            ->table('dependencias')
            ->orderBy('nombre_dependencia')
            ->get();

        return view('mesaPartes.tramitebachillertitulo.index', 
            compact('tramite', 'tramite_id', 'requisitos', 'dependencias'));
    }

    /**
     * Guarda un nuevo requisito
     */
    public function store(Request $request, $tramite_id)
    {
        try {
            // ✅ 1. VALIDACIÓN CON CONEXIÓN EXPLÍCITA (mysql_documentario)
            $validated = $request->validate([
                'codigo_requisito' => [
                    'required',
                    'string',
                    'max:10',
                    Rule::unique('mysql_documentario.requisitos_tramite', 'codigo_requisito') // ✅ CONEXIÓN AGREGADA
                        ->where('tramite_id', $tramite_id)
                ],
                'nombre_requisito' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('mysql_documentario.requisitos_tramite', 'nombre_requisito') // ✅ CONEXIÓN AGREGADA
                        ->where('tramite_id', $tramite_id)
                ],
                'descripcion' => 'nullable|string',
                'es_obligatorio' => 'required|in:0,1',
                'tipo_archivo' => 'required|in:pdf,imagen,cualquiera,no_aplica',
                'tipo_requisito' => 'required|in:archivo_alumno,documento_interno,pago,condicion',
                'oficina_emisora_id' => 'nullable|integer|exists:mysql_documentario.dependencias,iddependencias',
                'descripcion_corta' => 'nullable|string|max:100',
                'orden' => [
                    'required',
                    'numeric',
                    'min:0',
                    Rule::unique('mysql_documentario.requisitos_tramite', 'orden') // ✅ CONEXIÓN AGREGADA
                        ->where('tramite_id', $tramite_id)
                ],
            ], [
                'codigo_requisito.required' => 'El código es obligatorio.',
                'codigo_requisito.unique' => 'Ya existe un requisito con este código en este trámite.',
                'nombre_requisito.required' => 'El nombre del requisito es obligatorio.',
                'nombre_requisito.unique' => 'Ya existe un requisito con este nombre en este trámite.',
                'es_obligatorio.required' => 'Debe indicar si es obligatorio.',
                'es_obligatorio.in' => 'El valor de obligatorio debe ser 0 o 1.',
                'tipo_archivo.required' => 'Debe seleccionar el tipo de archivo.',
                'tipo_requisito.required' => 'Debe seleccionar el tipo de requisito.',
                'orden.required' => 'El orden es obligatorio.',
                'orden.unique' => 'Ya existe un requisito con este número de orden en este trámite.',
            ]);

            // ✅ 2. Preparar los datos a insertar
            $datosInsertar = [
                'tramite_id' => $tramite_id,
                'codigo_requisito' => $validated['codigo_requisito'],
                'nombre_requisito' => $validated['nombre_requisito'],
                'descripcion' => !empty($validated['descripcion']) ? trim($validated['descripcion']) : null,
                'es_obligatorio' => (int) $validated['es_obligatorio'],
                'tipo_archivo' => $validated['tipo_archivo'],
                'tipo_requisito' => $validated['tipo_requisito'],
                'oficina_emisora_id' => !empty($validated['oficina_emisora_id']) ? (int) $validated['oficina_emisora_id'] : null,
                'descripcion_corta' => !empty($validated['descripcion_corta']) ? $validated['descripcion_corta'] : null,
                'orden' => (int) $validated['orden'],
                'created_at' => now(),
            ];

            // ✅ 3. Insertar en la base de datos
            $resultado = DB::connection('mysql_documentario')
                ->table('requisitos_tramite')
                ->insert($datosInsertar);

            if (!$resultado) {
                Log::error('❌ INSERT RETORNÓ FALSE en requisitos_tramite', ['datos' => $datosInsertar]);
                return back()->with('error', 'No se pudo guardar el requisito.');
            }

            return redirect()->route('documentario.bachillertitulo.requisitos', $tramite_id)
                ->with('success', 'Requisito agregado correctamente');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ ERROR DE VALIDACIÓN en store requisitos', [
                'errors' => $e->errors(),
                'request_data' => $request->all(),
            ]);
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            Log::error('❌ ERROR GENERAL en store requisitos: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza un requisito existente
     */
    public function update(Request $request, $tramite_id, $requisito_id)
    {
        try {
            // ✅ 1. VALIDACIÓN CON CONEXIÓN EXPLÍCITA E IGNORE
            $validated = $request->validate([
                'codigo_requisito' => [
                    'required',
                    'string',
                    'max:10',
                    Rule::unique('mysql_documentario.requisitos_tramite', 'codigo_requisito') // ✅ CONEXIÓN AGREGADA
                        ->where('tramite_id', $tramite_id)
                        ->ignore($requisito_id)
                ],
                'nombre_requisito' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('mysql_documentario.requisitos_tramite', 'nombre_requisito') // ✅ CONEXIÓN AGREGADA
                        ->where('tramite_id', $tramite_id)
                        ->ignore($requisito_id)
                ],
                'descripcion' => 'nullable|string',
                'es_obligatorio' => 'required|in:0,1',
                'tipo_archivo' => 'required|in:pdf,imagen,cualquiera,no_aplica',
                'tipo_requisito' => 'required|in:archivo_alumno,documento_interno,pago,condicion',
                'oficina_emisora_id' => 'nullable|integer|exists:mysql_documentario.dependencias,iddependencias',
                'descripcion_corta' => 'nullable|string|max:100',
                'orden' => [
                    'required',
                    'numeric',
                    'min:0',
                    Rule::unique('mysql_documentario.requisitos_tramite', 'orden') // ✅ CONEXIÓN AGREGADA
                        ->where('tramite_id', $tramite_id)
                        ->ignore($requisito_id)
                ],
            ], [
                'codigo_requisito.required' => 'El código es obligatorio.',
                'codigo_requisito.unique' => 'Ya existe un requisito con este código en este trámite.',
                'nombre_requisito.required' => 'El nombre del requisito es obligatorio.',
                'nombre_requisito.unique' => 'Ya existe un requisito con este nombre en este trámite.',
                'es_obligatorio.required' => 'Debe indicar si es obligatorio.',
                'es_obligatorio.in' => 'El valor de obligatorio debe ser 0 o 1.',
                'tipo_archivo.required' => 'Debe seleccionar el tipo de archivo.',
                'tipo_requisito.required' => 'Debe seleccionar el tipo de requisito.',
                'orden.required' => 'El orden es obligatorio.',
                'orden.unique' => 'Ya existe un requisito con este número de orden en este trámite.',
            ]);

            // ✅ 2. Actualizar en la base de datos
            DB::connection('mysql_documentario')
                ->table('requisitos_tramite')
                ->where('id', $requisito_id)
                ->where('tramite_id', $tramite_id)
                ->update([
                    'codigo_requisito'   => $validated['codigo_requisito'],
                    'nombre_requisito'   => $validated['nombre_requisito'],
                    'descripcion'        => !empty($validated['descripcion']) ? trim($validated['descripcion']) : null,
                    'es_obligatorio'     => (int) $validated['es_obligatorio'],
                    'tipo_archivo'       => $validated['tipo_archivo'],
                    'tipo_requisito'     => $validated['tipo_requisito'],
                    'oficina_emisora_id' => !empty($validated['oficina_emisora_id']) ? (int) $validated['oficina_emisora_id'] : null,
                    'descripcion_corta'  => !empty($validated['descripcion_corta']) ? $validated['descripcion_corta'] : null,
                    'orden'              => (int) $validated['orden'],
                    'updated_at'         => now(),
                ]);

            return redirect()->route('documentario.bachillertitulo.requisitos', $tramite_id)
                ->with('success', 'Requisito actualizado correctamente');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ ERROR DE VALIDACIÓN en update requisitos', [
                'errors' => $e->errors(),
                'request_data' => $request->all(),
            ]);
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            Log::error('❌ ERROR GENERAL en update requisitos: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    /**
     * Elimina un requisito
     */
    public function destroy($tramite_id, $requisito_id)
    {
        try {
            DB::connection('mysql_documentario')
                ->table('requisitos_tramite')
                ->where('id', $requisito_id)
                ->where('tramite_id', $tramite_id)
                ->delete();

            return redirect()->route('documentario.bachillertitulo.requisitos', $tramite_id)
                ->with('success', 'Requisito eliminado correctamente');

        } catch (\Exception $e) {
            Log::error('❌ ERROR GENERAL en destroy requisitos: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }

    /**
     * Muestra la lista de todos los trámites
     */
    public function indexTramites()
    {
        $tramites = DB::connection('mysql_documentario')
            ->table('tramites_academicos')
            ->where('activo', 1)
            ->orderBy('orden')
            ->get();

        foreach ($tramites as $tramite) {
            $tramite->total_requisitos = DB::connection('mysql_documentario')
                ->table('requisitos_tramite')
                ->where('tramite_id', $tramite->id)
                ->count();
        }

        return view('mesaPartes.tramitebachillertitulo.tramite', compact('tramites'));
    }
    
  public function verPdfSgd($id)
{
    // ✅ CORRECCIÓN: Buscar por 'iddocumentos', no por 'iddocumenpdf'
    $archivo = DB::connection('mysql_documentario')
        ->table('documenpdf')
        ->where('iddocumentos', $id) 
        ->first();
    
    if (!$archivo) {
        abort(404, 'Archivo no encontrado en la base de datos para el documento ID: ' . $id);
    }

    // 2. Ruta del archivo
    $rutaCompleta = public_path('documentos/documentos_director_pdf/' . $archivo->nombre_del_documento);

    if (!file_exists($rutaCompleta)) {
        abort(404, 'El archivo físico no existe en el servidor: ' . $archivo->nombre_del_documento);
    }

    // 3. Servir el archivo
    return response()->file($rutaCompleta, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $archivo->nombre_del_documento . '"'
    ]);
}

public function verPdfProyecto($id_proyecto)
{
    // 1. Buscar el proyecto por su ID
    $proyecto = DB::connection('mysql_documentario')
        ->table('proyecto_investigacion')
        ->where('id_proyecto', $id_proyecto)
        ->first();

    // 2. Verificar que exista y tenga una ruta de PDF registrada
    if (!$proyecto || !$proyecto->ruta_proyecto_pdf) {
        abort(404, 'El proyecto o el archivo PDF no están registrados.');
    }

    // 3. Verificar que el archivo exista físicamente en el servidor
    if (!Storage::disk('public')->exists($proyecto->ruta_proyecto_pdf)) {
        abort(404, 'El archivo PDF no se encuentra físicamente en el servidor.');
    }

    // 4. Servir el archivo (inline = se abre en el navegador)
    $rutaCompleta = storage_path('app/public/' . $proyecto->ruta_proyecto_pdf);
    $nombreArchivo = 'Proyecto_' . $proyecto->id_proyecto . '.pdf';

    return response()->file($rutaCompleta, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $nombreArchivo . '"'
    ]);
}
}