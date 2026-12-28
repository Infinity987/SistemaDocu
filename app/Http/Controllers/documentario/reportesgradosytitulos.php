<?php

namespace App\Http\Controllers\documentario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class reportesgradosytitulos extends Controller
{
    public function index() 
    {
        // 1. TARJETAS KPI (Resumen General)
        $totalProyectos = DB::connection('mysql_documentario')->table('proyecto_investigacion')->count();
        $totalBachiller = DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('tipo_tramite', 1)->count();
        $totalTitulo    = DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('tipo_tramite', 2)->count();
        $totalAprobados = DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('estado', 4)->count();

        // 2. DATOS PARA GRÁFICO: Proyectos por Carrera
        $conteoPorCarrera = DB::connection('mysql_documentario')
            ->table('proyecto_investigacion')
            ->select('id_carrera', DB::raw('count(id_proyecto) as total'))
            ->whereNotNull('id_carrera')
            ->groupBy('id_carrera')
            ->get()
            ->pluck('total', 'id_carrera');

        $carreras = DB::connection('mysql')->table('carreras')->get();
        $proyectosPorCarrera = collect();
        foreach ($carreras as $carrera) {
            $total = $conteoPorCarrera[$carrera->idcarreras] ?? 0;
            if ($total > 0) {
                $proyectosPorCarrera->push((object)[
                    'nombre_de_carrera' => $carrera->nombre_de_carrera,
                    'total' => $total
                ]);
            }
        }

        // 3. ✅ TABLA DETALLADA: Desglose por Asesor y Proyecto
        
        // Paso A: Obtener datos crudos desde mysql_documentario
        $detalleProyectosRaw = DB::connection('mysql_documentario')
            ->table('autoridades_proyecto as ap')
            ->join('proyecto_investigacion as pi', 'ap.id_proyecto', '=', 'pi.id_proyecto')
            ->leftJoin('sublineas_investigacion as sub', 'pi.id_sublinea_investigacion', '=', 'sub.id')
            ->leftJoin('lineas_investigacion as lin', function($join) {
                $join->on('lin.id', '=', 'sub.id_linea')
                     ->orOn('lin.id', '=', 'pi.id_linea_investigacion');
            })
            ->where('ap.id_rol_proyecto', 1)
            ->where('ap.estado_asignado', 1)
            ->select(
                'ap.id_docente',
                'pi.titulo_investigacion',
                DB::raw("CASE WHEN pi.tipo_tramite = 1 THEN 'Bachiller' ELSE 'Título Profesional' END as tipo_grado"),
                'lin.nombre as nombre_linea',
                'sub.nombre as nombre_sublinea',
                'pi.estado'
            )
            ->get();

        // Paso B: Enriquecer con el nombre del docente desde mysql_segunda
        $detalleProyectos = collect();
        foreach ($detalleProyectosRaw as $proy) {
            $nombreDocente = DB::connection('mysql_segunda')
                ->table('userprofile')
                ->where('id_users', $proy->id_docente)
                ->value('nombre');
            
            $detalleProyectos->push((object) [
                'nombre_asesor' => $nombreDocente ? trim($nombreDocente) : 'Docente no identificado (ID: ' . $proy->id_docente . ')',
                'titulo_investigacion' => $proy->titulo_investigacion,
                'tipo_grado' => $proy->tipo_grado,
                'nombre_linea' => $proy->nombre_linea ?? 'No especificada',
                'nombre_sublinea' => $proy->nombre_sublinea ?? 'No especificada',
                'estado' => $proy->estado
            ]);
        }
        
        // Ordenar la colección final por nombre del asesor
        $detalleProyectos = $detalleProyectos->sortBy('nombre_asesor')->values();

        // ✅ Paso C: Agrupar los proyectos por asesor para la vista expandible (AHORA SÍ FUNCIONA)
        $docentesAgrupados = $detalleProyectos->groupBy('nombre_asesor')->map(function($proyectos, $nombre) {
            return [
                'nombre' => $nombre,
                'total' => $proyectos->count(),
                'bachiller' => $proyectos->where('tipo_grado', 'Bachiller')->count(),
                'titulo' => $proyectos->where('tipo_grado', 'Título Profesional')->count(),
                'proyectos' => $proyectos
            ];
        })->values();

        // ✅ ENVÍO DE VARIABLES (Solo enviamos docentesAgrupados, ya contiene todo lo necesario)
        return view('mesaPartes.tramitebachillertitulo.indexreportetramite', compact(
            'totalProyectos', 
            'totalBachiller', 
            'totalTitulo', 
            'totalAprobados',
            'proyectosPorCarrera', 
            'docentesAgrupados' 
        ));
    }
}