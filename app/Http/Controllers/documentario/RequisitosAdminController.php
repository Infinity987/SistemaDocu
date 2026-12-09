<?php

namespace App\Http\Controllers\documentario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        // ✅ Cargar TODOS los requisitos (sin filtrar por padre)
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
        $request->validate([
            'codigo_requisito' => 'required|string|max:10',
            'nombre_requisito' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'es_obligatorio' => 'required|boolean',
            'tipo_archivo' => 'required|in:pdf,imagen,cualquiera,no_aplica',
            'tipo_requisito' => 'required|in:archivo_alumno,documento_interno,pago,condicion',
            'oficina_emisora_id' => 'nullable|integer|exists:mysql_documentario.dependencias,iddependencias',
            'descripcion_corta' => 'nullable|string|max:100',
            'orden' => 'required|integer|min:0',
        ]);

        try {
            DB::connection('mysql_documentario')->table('requisitos_tramite')->insert([
                'tramite_id' => $tramite_id,
                'codigo_requisito' => $request->codigo_requisito,
                'nombre_requisito' => $request->nombre_requisito,
                'descripcion' => $request->descripcion,
                'es_obligatorio' => $request->es_obligatorio,
                'tipo_archivo' => $request->tipo_archivo,
                'tipo_requisito' => $request->tipo_requisito,
                'oficina_emisora_id' => $request->oficina_emisora_id,
                'descripcion_corta' => $request->descripcion_corta,
                'orden' => $request->orden,
                'requisito_padre_id' => null, // ✅ Forzamos null para mantener simple
                'created_at' => now(),
            ]);

            return redirect()->route('documentario.bachillertitulo.requisitos', $tramite_id)
                ->with('success', 'Requisito agregado correctamente');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza un requisito existente
     */
    public function update(Request $request, $tramite_id, $requisito_id)
    {
        $request->validate([
            'codigo_requisito' => 'required|string|max:10',
            'nombre_requisito' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'es_obligatorio' => 'required|boolean',
            'tipo_archivo' => 'required|in:pdf,imagen,cualquiera,no_aplica',
            'tipo_requisito' => 'required|in:archivo_alumno,documento_interno,pago,condicion',
            'oficina_emisora_id' => 'nullable|integer|exists:mysql_documentario.dependencias,iddependencias',
            'descripcion_corta' => 'nullable|string|max:100',
            'orden' => 'required|integer|min:0',
        ]);

        try {
            DB::connection('mysql_documentario')
                ->table('requisitos_tramite')
                ->where('id', $requisito_id)
                ->where('tramite_id', $tramite_id)
                ->update([
                    'codigo_requisito' => $request->codigo_requisito,
                    'nombre_requisito' => $request->nombre_requisito,
                    'descripcion' => $request->descripcion,
                    'es_obligatorio' => $request->es_obligatorio,
                    'tipo_archivo' => $request->tipo_archivo,
                    'tipo_requisito' => $request->tipo_requisito,
                    'oficina_emisora_id' => $request->oficina_emisora_id,
                    'descripcion_corta' => $request->descripcion_corta,
                    'orden' => $request->orden,
                    'updated_at' => now(),
                ]);

            return redirect()->route('documentario.bachillertitulo.requisitos', $tramite_id)
                ->with('success', 'Requisito actualizado correctamente');

        } catch (\Exception $e) {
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
}