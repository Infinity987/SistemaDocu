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
        $usuario = Auth::user();

        // 1. Obtener todos los trámites activos
        $tramites = DB::connection('mysql_documentario')
            ->table('tramites_academicos')
            ->where('activo', 1)
            ->orderBy('orden')
            ->get();

        foreach ($tramites as $tramite) {
            $tramite->requisitos = DB::connection('mysql_documentario')
                ->table('requisitos_tramite')
                ->where('tramite_id', $tramite->id)
                ->orderBy('orden')
                ->get();

            $tramite->solicitudesPorRequisito = DB::connection('mysql_documentario')
                ->table('solicitudes_tramite')
                ->where('tramite_id', $tramite->id)
                ->where('id_user', $usuario->id)
                ->get()
                ->keyBy('requisito_id');

            $tramite->solicitud = DB::connection('mysql_documentario')
                ->table('solicitudes_tramite')
                ->where('tramite_id', $tramite->id)
                ->where('id_user', $usuario->id)
                ->orderBy('fecha_solicitud', 'desc')
                ->first();
        }

        // 2. ✅ ACTUALIZADO: Obtener proyectos con informe de informantes y Turnitin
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
                'pi.iddocumentos_resolucion',
                'pi.iddocumentos_informe_informantes', // ✅ NUEVO
                'pi.porcentaje_similitud',              // ✅ NUEVO: Turnitin
                'pi.archivo_reporte_turnitin',          // ✅ NUEVO: PDF Turnitin
                'tt.nombre_tramite as tipo_tramite_nombre'
            )
            ->orderBy('pi.id_proyecto', 'desc')
            ->get();

        // 3. Enriquecer cada proyecto con Resolución, Informe e Informantes
        foreach ($misProyectos as $proyecto) {
            
            // --- A. Lógica de la Resolución Directoral ---
            $idDocOriginalRes = $proyecto->iddocumentos_resolucion;
            $proyecto->id_doc_resolucion_para_descargar = $idDocOriginalRes;
            $proyecto->estado_resolucion = 0;

            if ($idDocOriginalRes) {
                $movOriginalRes = DB::connection('mysql_documentario')
                    ->table('movimiento')
                    ->where('iddocumentos', $idDocOriginalRes)
                    ->orderBy('idmovimiento', 'desc')
                    ->first();
                
                if ($movOriginalRes) {
                    $proyecto->estado_resolucion = $movOriginalRes->idestado;
                }

                if (in_array($proyecto->estado_resolucion, [3, 4])) {
                    $docFirmadoRes = DB::connection('mysql_documentario')
                        ->table('documentos')
                        ->where('iddocumento_referencia', $idDocOriginalRes)
                        ->orderBy('iddocumentos', 'desc')
                        ->first();
                    
                    if ($docFirmadoRes) {
                        $proyecto->id_doc_resolucion_para_descargar = $docFirmadoRes->iddocumentos;
                    }
                }
            }

            // --- B. ✅ NUEVO: Lógica del Informe de Informantes ---
            $idDocOriginalInforme = $proyecto->iddocumentos_informe_informantes;
            $proyecto->id_doc_informe_para_descargar = $idDocOriginalInforme;
            $proyecto->estado_informe = 0;

            if ($idDocOriginalInforme) {
                $movOriginalInforme = DB::connection('mysql_documentario')
                    ->table('movimiento')
                    ->where('iddocumentos', $idDocOriginalInforme)
                    ->orderBy('idmovimiento', 'desc')
                    ->first();
                
                if ($movOriginalInforme) {
                    $proyecto->estado_informe = $movOriginalInforme->idestado;
                }

                // Si está recepcionado (2) o finalizado (3, 4), buscar el documento hijo
                if (in_array($proyecto->estado_informe, [2, 3, 4])) {
                    $docFirmadoInforme = DB::connection('mysql_documentario')
                        ->table('documentos')
                        ->where('iddocumento_referencia', $idDocOriginalInforme)
                        ->orderBy('iddocumentos', 'desc')
                        ->first();
                    
                    if ($docFirmadoInforme) {
                        $proyecto->id_doc_informe_para_descargar = $docFirmadoInforme->iddocumentos;
                    }
                }
            }

            // --- C. Nombre del Asesor ---
            $idDocenteAsesor = DB::connection('mysql_documentario')
                ->table('autoridades_proyecto')
                ->where('id_proyecto', $proyecto->id_proyecto)
                ->where('id_rol_proyecto', 1)
                ->where('estado_asignado', 1)
                ->value('id_docente');

            $proyecto->nombre_asesor = 'Por asignar';
            if ($idDocenteAsesor) {
                $nombreAsesor = DB::connection('mysql_segunda')
                    ->table('userprofile')
                    ->where('id_users', $idDocenteAsesor)
                    ->value('nombre');
                if ($nombreAsesor) {
                    $proyecto->nombre_asesor = trim($nombreAsesor);
                }
            }

            // --- D. Traducir estado ---
            $proyecto->estado_texto = match ((int)$proyecto->estado) {
                0 => 'Pendiente de Revisión',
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
