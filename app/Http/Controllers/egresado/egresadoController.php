<?php

namespace App\Http\Controllers\egresado;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
            ->where('ap.id_alumno', $usuario->dni)
            ->select(
                'pi.id_proyecto',
                'pi.titulo_investigacion',
                'pi.estado',
                'pi.iddocumentos_vinculado',
                'pi.ruta_proyecto_pdf',
                'pi.iddocumentos_resolucion', // El ID del documento original que enviamos (ej: 12)
                'tt.nombre_tramite as tipo_tramite_nombre'
            )
            ->orderBy('pi.id_proyecto', 'desc')
            ->get();

            foreach ($misProyectos as $proyecto) {
            $idDocOriginal = $proyecto->iddocumentos_resolucion;
            $proyecto->id_doc_para_descargar = $idDocOriginal;
            $proyecto->estado_resolucion = 0;

            if ($idDocOriginal) {
                // 1. Verificar estado del original
                $movOriginal = DB::connection('mysql_documentario')
                    ->table('movimiento')
                    ->where('iddocumentos', $idDocOriginal)
                    ->orderBy('idmovimiento', 'desc')
                    ->first();
                
                if ($movOriginal) {
                    $proyecto->estado_resolucion = $movOriginal->idestado;
                }

                // 2. Si está en 3 o 4, buscar el documento que lo referencia (el firmado por el Director)
                if (in_array($proyecto->estado_resolucion, [3, 4])) {
                    $docFirmado = DB::connection('mysql_documentario')
                        ->table('documentos')
                        ->where('iddocumento_referencia', $idDocOriginal)
                        ->orderBy('iddocumentos', 'desc')
                        ->first();
                    
                    if ($docFirmado) {
                        $proyecto->id_doc_para_descargar = $docFirmado->iddocumentos;
                    }
                }
            }
            }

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
                   5 => 'Observado / Pendiente de Subsanación',
                default => 'Desconocido'
            };
        }

        return view('egresado.bachiller', compact('tramites', 'usuario', 'misProyectos'));
    }

    public function verPdfProyecto($id_proyecto)
{
    $usuario = Auth::user();

    // 1. Verificar que el proyecto existe y obtener la ruta del PDF
    $proyecto = DB::connection('mysql_documentario')
        ->table('proyecto_investigacion')
        ->where('id_proyecto', $id_proyecto)
        ->first();

    if (!$proyecto) {
        return redirect()->back()->with('error', 'El proyecto no existe.');
    }

    // 2. ✅ SEGURIDAD: Verificar que el usuario logueado es integrante del proyecto
    $esIntegrante = DB::connection('mysql_documentario')
        ->table('alumno_proyecto')
        ->where('id_proyecto', $id_proyecto)
        ->where('id_alumno', $usuario->dni)
        ->where('estado_alumno', 1)
        ->exists();

    if (!$esIntegrante) {
        abort(403, 'No tienes permiso para ver este documento.');
    }

    // 3. Verificar que el archivo exista físicamente
    if (!$proyecto->ruta_proyecto_pdf || !Storage::disk('public')->exists($proyecto->ruta_proyecto_pdf)) {
        return redirect()->back()->with('error', 'El archivo PDF no se encuentra disponible.');
    }

    // 4. Servir el archivo (inline = se abre en el navegador, no se descarga)
    $rutaCompleta = storage_path('app/public/' . $proyecto->ruta_proyecto_pdf);
    $nombreArchivo = 'Proyecto_' . $proyecto->id_proyecto . '.pdf';

    return response()->file($rutaCompleta, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $nombreArchivo . '"'
    ]);
}
}
