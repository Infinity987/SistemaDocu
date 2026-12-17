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

        // 1. Obtener los proyectos donde este docente es ASESOR (1) O INFORMANTE (3) ACTIVO
        $misProyectos = DB::connection('mysql_documentario')
            ->table('autoridades_proyecto as aut')
            ->join('proyecto_investigacion as pi', 'aut.id_proyecto', '=', 'pi.id_proyecto')
            ->leftJoin('tipo_tramite as tt', 'pi.tipo_tramite', '=', 'tt.id_tipo_tramite')
            ->where('aut.id_docente', $userId)
            ->whereIn('aut.id_rol_proyecto', [1, 3]) // ✅ Trae Asesores (1) e Informantes (3)
            ->where('aut.estado_asignado', 1)
            ->select(
                'pi.id_proyecto',
                'pi.titulo_investigacion',
                'pi.estado',
                'pi.id_carrera',
                'pi.ruta_proyecto_pdf',
                'pi.iddocumentos_resolucion',
                'pi.iddocumentos_informe_informantes', // ✅ Necesario para el informe
                'aut.id_rol_proyecto',                 // ✅ ESTA ES LA COLUMNA QUE FALTABA
                'tt.nombre_tramite as tipo_tramite_nombre',
                'aut.fecha_asignacion'
            )
            ->orderBy('pi.id_proyecto', 'desc')
            ->get();

        // 2. Enriquecer con la lógica de documentos (Resolución e Informe)
        foreach ($misProyectos as $proyecto) {
            
            // A. Lógica para la Resolución Directoral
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

            // B. Lógica para el Informe de Informantes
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

                if (in_array($proyecto->estado_informe, [3, 4])) {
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

            // C. Obtener nombres de alumnos
            $alumnosIds = DB::connection('mysql_documentario')
                ->table('alumno_proyecto')
                ->where('id_proyecto', $proyecto->id_proyecto)
                ->pluck('id_alumno')
                ->toArray();

            $nombresAlumnos = [];
            if (count($alumnosIds) > 0) {
                $nombresAlumnos = DB::connection('mysql')
                    ->table('postulante')
                    ->select(DB::raw("CONCAT(apellidos_pater_postulante, ' ', apellidos_mater_postulante, ', ', nombres_postulante) as nombre_completo"))
                    ->whereIn('idpostulante', $alumnosIds)
                    ->pluck('nombre_completo')
                    ->toArray();
            }
            $proyecto->alumnos = $nombresAlumnos;

            // D. Traducir estados
            $proyecto->estado_texto = match((int)$proyecto->estado) {
                0 => 'Pendiente de Revisión',
                1 => 'Registrado',
                2 => 'En Evaluación',
                3 => 'Apto para Sustentación',
                4 => 'Aprobado',
                5 => 'Observado / Pendiente de Subsanación',
                default => 'Desconocido'
            };

            $proyecto->rol_docente_texto = ($proyecto->id_rol_proyecto == 3) ? 'Lector Informante' : 'Asesor';
        }

        return view('docente.tramitegrados.index', compact('misProyectos', 'usuario'));
    }
}