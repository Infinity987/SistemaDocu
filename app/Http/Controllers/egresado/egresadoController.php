<?php

namespace App\Http\Controllers\egresado;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class egresadoController extends Controller
{
    public function index()
    {
        return view('egresado.index');
    }

    public function bachiller()
    {
        // ⚠️ IMPORTANTE: Para que esto no falle, tu modelo App\Models\User
        // debe tener: protected $connection = 'mysql'; (o el nombre de tu BD principal)
        $usuario = Auth::user();

        // 1. Obtener todos los trámites activos (Bachiller y Título)
        $tramites = DB::connection('mysql_documentario')
            ->table('tramites_academicos')
            ->where('activo', 1)
            ->orderBy('orden')
            ->get();

        foreach ($tramites as $tramite) {
            // Requisitos del trámite
            $tramite->requisitos = DB::connection('mysql_documentario')
                ->table('requisitos_tramite')
                ->where('tramite_id', $tramite->id)
                ->orderBy('orden')
                ->get();

            // ✅ NUEVO: Solicitudes del usuario para CADA requisito de este trámite
            $tramite->solicitudesPorRequisito = DB::connection('mysql_documentario')
                ->table('solicitudes_tramite')
                ->where('tramite_id', $tramite->id)
                ->where('id_user', $usuario->id)
                ->get()
                ->keyBy('requisito_id'); // Indexa por requisito_id para acceso rápido

            // Solicitud global (la más reciente) para mostrar estado general del trámite
            $tramite->solicitud = DB::connection('mysql_documentario')
                ->table('solicitudes_tramite')
                ->where('tramite_id', $tramite->id)
                ->where('id_user', $usuario->id)
                ->orderBy('fecha_solicitud', 'desc')
                ->first();
        }

        // 2. ✅ NUEVO: Obtener los proyectos de investigación del alumno logueado
        // Asumimos que $usuario->dni coincide con el id_alumno en la tabla alumno_proyecto
        $misProyectos = DB::connection('mysql_documentario')
            ->table('proyecto_investigacion as pi')
            ->join('alumno_proyecto as ap', 'pi.id_proyecto', '=', 'ap.id_proyecto')
            ->leftJoin('tipo_tramite as tt', 'pi.tipo_tramite', '=', 'tt.id_tipo_tramite')
            ->where('ap.id_alumno', $usuario->dni) // Ajusta 'dni' si tu campo en la tabla users se llama diferente (ej: username, documento)
            ->select(
                'pi.id_proyecto',
                'pi.titulo_investigacion',
                'pi.estado',
                'tt.nombre_tramite as tipo_tramite_nombre'
            )
            ->orderBy('pi.id_proyecto', 'desc')
            ->get();

        // 3. Enriquecemos cada proyecto con el nombre de su asesor activo (CONSULTA EN DOS PASOS)
        foreach ($misProyectos as $proyecto) {

            // Paso A: Obtener solo el ID del docente asesor activo en este proyecto
            $idDocenteAsesor = DB::connection('mysql_documentario')
                ->table('autoridades_proyecto')
                ->where('id_proyecto', $proyecto->id_proyecto)
                ->where('id_rol_proyecto', 1) // 1 = Asesor
                ->where('estado_asignado', 1)
                ->value('id_docente');

            $proyecto->nombre_asesor = 'Por asignar';

            // Paso B: Si existe un ID, buscamos su nombre en la base de datos correcta
            if ($idDocenteAsesor) {
                $nombreAsesor = DB::connection('mysql_segunda') // <-- Usa la conexión donde esté tu tabla userprofile
                    ->table('userprofile')
                    ->where('id_users', $idDocenteAsesor)
                    ->value('nombre');

                if ($nombreAsesor) {
                    $proyecto->nombre_asesor = trim($nombreAsesor);
                }
            }

            // Traducir estado a texto legible
            $proyecto->estado_texto = match ((int)$proyecto->estado) {
                1 => 'Registrado',
                2 => 'En Evaluación',
                3 => 'Apto para Sustentación',
                4 => 'Aprobado',
                default => 'Desconocido'
            };
        }

        return view('egresado.bachiller', compact('tramites', 'usuario', 'misProyectos'));
    }
}
