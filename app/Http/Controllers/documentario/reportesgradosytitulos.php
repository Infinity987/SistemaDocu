<?php

namespace App\Http\Controllers\documentario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class reportesgradosytitulos extends Controller
{
    public function index()
    {
        // 1. TARJETAS KPI (Resumen General) - Todo desde mysql_documentario
        $totalProyectos = DB::connection('mysql_documentario')->table('proyecto_investigacion')->count();
        $totalBachiller = DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('tipo_tramite', 1)->count();
        $totalTitulo    = DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('tipo_tramite', 2)->count();
        $totalAprobados = DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('estado', 4)->count();
        $totalEvaluacion= DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('estado', 2)->count();

        // 2. DATOS PARA GRÁFICO: Proyectos por Carrera (✅ CORREGIDO: Sin JOIN entre bases de datos)
        // Paso A: Obtener el conteo agrupado por id_carrera desde la BD documentario
        $conteoPorCarrera = DB::connection('mysql_documentario')
            ->table('proyecto_investigacion')
            ->select('id_carrera', DB::raw('count(id_proyecto) as total'))
            ->whereNotNull('id_carrera')
            ->groupBy('id_carrera')
            ->get()
            ->pluck('total', 'id_carrera'); // Resultado: [1 => 10, 2 => 5, etc.]

        // Paso B: Obtener los nombres de las carreras desde la primera conexión (mysql)
        $carreras = DB::connection('mysql')->table('carreras')->get();

        // Paso C: Unir los datos en una colección para el gráfico
        $proyectosPorCarrera = collect();
        foreach ($carreras as $carrera) {
            $total = $conteoPorCarrera[$carrera->idcarreras] ?? 0;
            // Solo agregamos al gráfico si tiene al menos 1 proyecto (opcional, puedes quitar el if si quieres ver las que tienen 0)
            if ($total > 0) {
                $proyectosPorCarrera->push((object)[
                    'nombre_de_carrera' => $carrera->nombre_de_carrera,
                    'total' => $total
                ]);
            }
        }

        // 3. DATOS PARA GRÁFICO: Proyectos por Estado
        $proyectosPorEstado = DB::connection('mysql_documentario')
            ->table('proyecto_investigacion')
            ->select('estado', DB::raw('count(id_proyecto) as total'))
            ->groupBy('estado')
            ->get()
            ->map(function($item) {
                $estados = [
                    0 => 'Pendiente Revisión',
                    1 => 'Registrado',
                    2 => 'En Evaluación',
                    3 => 'Apto Sustentación',
                    4 => 'Aprobado',
                    5 => 'Observado'
                ];
                $item->nombre_estado = $estados[$item->estado] ?? 'Desconocido';
                return $item;
            });

        // 4. TABLA DETALLADA: Carga de Docentes Asesores (Rol 1) (✅ CORREGIDO: Sin JOIN entre bases de datos)
        // Paso A: Obtener el resumen de proyectos por docente desde mysql_documentario
        $docentesResumen = DB::connection('mysql_documentario')
            ->table('autoridades_proyecto as ap')
            ->join('proyecto_investigacion as pi', 'ap.id_proyecto', '=', 'pi.id_proyecto')
            ->where('ap.id_rol_proyecto', 1) // 1 = Asesor
            ->where('ap.estado_asignado', 1)
            ->select(
                'ap.id_docente',
                DB::raw('count(pi.id_proyecto) as total_proyectos'),
                DB::raw('SUM(CASE WHEN pi.tipo_tramite = 1 THEN 1 ELSE 0 END) as total_bachiller'),
                DB::raw('SUM(CASE WHEN pi.tipo_tramite = 2 THEN 1 ELSE 0 END) as total_titulo')
            )
            ->groupBy('ap.id_docente')
            ->orderByDesc('total_proyectos')
            ->get();

        // Paso B: Enriquecer con el nombre del docente desde la segunda conexión (mysql_segunda)
        foreach ($docentesResumen as $docente) {
            $perfil = DB::connection('mysql_segunda')
                ->table('userprofile')
                ->where('id_users', $docente->id_docente)
                ->value('nombre');
            
            $docente->nombre = $perfil ? trim($perfil) : 'Docente no identificado (ID: ' . $docente->id_docente . ')';
        }

        $docentesAsesores = $docentesResumen;

        return view('mesaPartes.tramitebachillertitulo.indexreportetramite', compact(
            'totalProyectos', 'totalBachiller', 'totalTitulo', 'totalAprobados', 'totalEvaluacion',
            'proyectosPorCarrera', 'proyectosPorEstado', 'docentesAsesores'
        ));
    }
}