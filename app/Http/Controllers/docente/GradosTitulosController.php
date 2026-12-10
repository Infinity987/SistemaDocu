<?php

namespace App\Http\Controllers\docente;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GradosTitulosController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();
        $userId = $usuario->id;

        // 1. Obtener los proyectos donde este docente es ASESOR ACTIVO (id_rol_proyecto = 1)
        $misProyectos = DB::connection('mysql_documentario')
            ->table('autoridades_proyecto as aut')
            ->join('proyecto_investigacion as pi', 'aut.id_proyecto', '=', 'pi.id_proyecto')
            ->leftJoin('tipo_tramite as tt', 'pi.tipo_tramite', '=', 'tt.id_tipo_tramite')
            ->where('aut.id_docente', $userId)
            ->where('aut.id_rol_proyecto', 1) // 1 = Asesor
            ->where('aut.estado_asignado', 1) // Solo activos
            ->select(
                'pi.id_proyecto',
                'pi.titulo_investigacion',
                'pi.estado',
                'pi.id_carrera',
                'tt.nombre_tramite as tipo_tramite_nombre',
                'aut.fecha_asignacion'
            )
            ->orderBy('pi.id_proyecto', 'desc')
            ->get();

        // 2. Enriquecer cada proyecto con los nombres de los alumnos integrantes
        foreach ($misProyectos as $proyecto) {
            $alumnosIds = DB::connection('mysql_documentario')
                ->table('alumno_proyecto')
                ->where('id_proyecto', $proyecto->id_proyecto)
                ->pluck('id_alumno')
                ->toArray();

            $nombresAlumnos = [];
            if (count($alumnosIds) > 0) {
                // Asumiendo que la tabla 'postulante' está en la conexión 'mysql'
                $nombresAlumnos = DB::connection('mysql')
                    ->table('postulante')
                    ->select(DB::raw("CONCAT(apellidos_pater_postulante, ' ', apellidos_mater_postulante, ', ', nombres_postulante) as nombre_completo"))
                    ->whereIn('idpostulante', $alumnosIds)
                    ->pluck('nombre_completo')
                    ->toArray();
            }
            $proyecto->alumnos = $nombresAlumnos;

            // Traducir estado a texto legible
            $proyecto->estado_texto = match((int)$proyecto->estado) {
                1 => 'Registrado',
                2 => 'En Evaluación',
                3 => 'Apto para Sustentación',
                4 => 'Aprobado',
                default => 'Desconocido'
            };
        }

        return view('docente.tramitegrados.index', compact('misProyectos', 'usuario'));
    }
}