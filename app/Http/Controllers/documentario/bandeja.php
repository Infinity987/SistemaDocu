<?php

namespace App\Http\Controllers\documentario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Events\noEditarDocumento;
use App\Events\ObservacionRecibida;

class bandeja extends Controller
{
    public function index()
    {
        $usuario = Auth::user();
        $depen = session('dependencia_id');
        $id_depen = session('dependencia_id');
        $rol = DB::connection('mysql_documentario')->table('dependencias')->where('iddependencias', $depen)->first();
        $dependencias = DB::connection('mysql_documentario')->select('SELECT * FROM dependencias');
        $detalledocumento = DB::connection('mysql_documentario')->select('SELECT * FROM detalle_tramite');

        $id_usuTrabajador = $usuario->id;
        $cont_fecha = DB::connection('mysql_documentario')->select('SELECT SUM(CASE WHEN DATEDIFF(NOW(), fecha_de_envio) = 0 THEN 1 ELSE 0 END) AS verde,
                        SUM(CASE WHEN DATEDIFF(NOW(), fecha_de_envio) = 1 THEN 1 ELSE 0 END) AS amarillo,
                        SUM(CASE WHEN DATEDIFF(NOW(), fecha_de_envio) > 1 THEN 1 ELSE 0 END) AS rojo FROM movimiento
                        WHERE iddependencias_receptor = ? AND idestado= 1', [$depen]);

        $cont_est = DB::connection('mysql_documentario')->select('SELECT estado.idestado, COALESCE(COUNT(movimiento.iddocumentos), 0) as cont_estado
                            FROM estado
                            LEFT JOIN movimiento ON movimiento.idestado = estado.idestado
                            AND movimiento.iddependencias_receptor = ?
                            WHERE estado.idestado IN (1,2,3)
                            GROUP BY estado.idestado;', [$depen]);
        return view('mesaPartes.recibidos', compact('depen', 'usuario', 'rol', 'cont_est', 'id_depen', 'dependencias', 'detalledocumento', 'cont_fecha'));
    }

    public function bandejaEstado($idtipo_estado, $emisor)
    {
        $q1 = 'SELECT
                    u.dni,
                    movimiento.idmovimiento AS movimient,
                    movimiento.iddocumentos AS iddocument,
                    iddependencias_emior,
                    dependencias.nombre_dependencia AS nom_emiso,
                    iddependencias_receptor,
                    fecha_de_envio,
                    fecha_de_recepcion,
                    documentos.numero_de_exp AS num_exp,
                    documentos.asunto AS asunt,
                    documentos.folio AS foli,
                    documentos.idtipo_documento AS tipo_docu,
                    documentos.iddetalle_tramite AS deta_trami,
                    detalle_tramite.nombre_detalle_tramite AS nom_deta_trami,
                    documentos.recomendacion AS recomend,
                    movimiento.idestado AS estado,
                    documenpdf.nombre_del_documento AS nombrepdf,
                    documenpdf.tipo_pdf AS tipo_pdf,


                    -- Si encuentra el nombre en userprofile lo usa, si no, concatena los campos de postulante
                    COALESCE(
                        up.nombre,
                        CONCAT_WS(" ", pos.nombres_postulante, pos.apellidos_pater_postulante, pos.apellidos_mater_postulante)
                    ) AS nombre_doce,
                    COALESCE(
                        up2.nombre,
                        CONCAT_WS(" ", pos2.nombres_postulante, pos2.apellidos_pater_postulante, pos2.apellidos_mater_postulante)
                    ) AS nombre_receptor,
                    COALESCE(
                        up3.nombre,
                        CONCAT_WS(" ", pos3.nombres_postulante, pos3.apellidos_pater_postulante, pos3.apellidos_mater_postulante)
                    ) AS nombre_recep_docu

                FROM movimiento
                INNER JOIN documentos ON movimiento.iddocumentos = documentos.iddocumentos
                LEFT JOIN documenpdf ON documentos.iddocumentos = documenpdf.iddocumentos
                LEFT JOIN dependencias ON movimiento.iddependencias_emior = dependencias.iddependencias
                LEFT JOIN detalle_tramite ON documentos.iddetalle_tramite = detalle_tramite.iddetalle_tramite

                -- Camino 1: Docentes y Administrativos (SIA)
                LEFT JOIN gamnielb_sia.userprofile up ON documentos.id_user = up.id_users

                -- Camino 2: Postulantes (Admisión)
                LEFT JOIN gamnielb_admision.users u ON documentos.id_user = u.id
                LEFT JOIN gamnielb_admision.postulante pos ON u.dni = pos.idpostulante

                -- Camino 1 PARA QUIEN: docentes/administrativos
                LEFT JOIN gamnielb_sia.userprofile up2 ON movimiento.id_user_receptor = up2.id_users

                -- Camino 2 PARA QUIEN: postulantes/alumnos/egresados
                LEFT JOIN gamnielb_admision.users u2 ON movimiento.id_user_receptor = u2.id
                LEFT JOIN gamnielb_admision.postulante pos2 ON u2.dni = pos2.idpostulante

                -- Camino 1 QUIEN RECEPCIONO: docentes/administrativos
                LEFT JOIN gamnielb_sia.userprofile up3 ON movimiento.id_user_recep_docu = up3.id_users

                -- Camino 2 QUIEN RECEPCIONO: postulantes/alumnos/egresados
                LEFT JOIN gamnielb_admision.users u3 ON movimiento.id_user_recep_docu = u3.id
                LEFT JOIN gamnielb_admision.postulante pos3 ON u3.dni = pos3.idpostulante

                WHERE iddependencias_receptor = ? AND idestado = ?';

        $q2 = 'SELECT
                    u.dni,
                    movimiento.idmovimiento AS movimient,
                    movimiento.iddocumentos AS iddocument,
                    iddependencias_emior,
                    dependencias.nombre_dependencia AS nom_emiso,
                    iddependencias_receptor,
                    fecha_de_envio,
                    fecha_de_recepcion,
                    documentos.numero_de_exp AS num_exp,
                    documentos.asunto AS asunt,
                    documentos.folio AS foli,
                    documentos.idtipo_documento AS tipo_docu,
                    documentos.iddetalle_tramite AS deta_trami,
                    detalle_tramite.nombre_detalle_tramite AS nom_deta_trami,
                    documentos.recomendacion AS recomend,
                    movimiento.idestado AS estado,
                    documenpdf.nombre_del_documento AS nombrepdf,
                    documenpdf.tipo_pdf AS tipo_pdf,


                    -- Si encuentra el nombre en userprofile lo usa, si no, concatena los campos de postulante
                    COALESCE(
                        up.nombre,
                        CONCAT_WS(" ", pos.nombres_postulante, pos.apellidos_pater_postulante, pos.apellidos_mater_postulante)
                    ) AS nombre_doce,
                    COALESCE(
                        up2.nombre,
                        CONCAT_WS(" ", pos2.nombres_postulante, pos2.apellidos_pater_postulante, pos2.apellidos_mater_postulante)
                    ) AS nombre_receptor,
                    COALESCE(
                        up3.nombre,
                        CONCAT_WS(" ", pos3.nombres_postulante, pos3.apellidos_pater_postulante, pos3.apellidos_mater_postulante)
                    ) AS nombre_recep_docu

                FROM movimiento
                INNER JOIN documentos ON movimiento.iddocumentos = documentos.iddocumentos
                LEFT JOIN documenpdf ON documentos.iddocumentos = documenpdf.iddocumentos
                LEFT JOIN dependencias ON movimiento.iddependencias_emior = dependencias.iddependencias
                LEFT JOIN detalle_tramite ON documentos.iddetalle_tramite = detalle_tramite.iddetalle_tramite

                -- Camino 1: Docentes y Administrativos (SIA)
                LEFT JOIN gamnielb_sia.userprofile up ON documentos.id_user = up.id_users

                -- Camino 2: Postulantes (Admisión)
                LEFT JOIN gamnielb_admision.users u ON documentos.id_user = u.id
                LEFT JOIN gamnielb_admision.postulante pos ON u.dni = pos.idpostulante

                -- Camino 1 PARA QUIEN: docentes/administrativos
                LEFT JOIN gamnielb_sia.userprofile up2 ON movimiento.id_user_receptor = up2.id_users

                -- Camino 2 PARA QUIEN: postulantes/alumnos/egresados
                LEFT JOIN gamnielb_admision.users u2 ON movimiento.id_user_receptor = u2.id
                LEFT JOIN gamnielb_admision.postulante pos2 ON u2.dni = pos2.idpostulante

                -- Camino 1 QUIEN RECEPCIONO: docentes/administrativos
                LEFT JOIN gamnielb_sia.userprofile up3 ON movimiento.id_user_recep_docu = up3.id_users

                -- Camino 2 QUIEN RECEPCIONO: postulantes/alumnos/egresados
                LEFT JOIN gamnielb_admision.users u3 ON movimiento.id_user_recep_docu = u3.id
                LEFT JOIN gamnielb_admision.postulante pos3 ON u3.dni = pos3.idpostulante

                WHERE iddependencias_receptor = ? AND idestado = ?';

        if (session('dependencia_id') == 2 || session('dependencia_id') == 4 || session('dependencia_id') == 5) {
            // dd(session('dependencia_id'));

            $id_users = Auth::user()->id;
            $depen = session('dependencia_id');
            $rol = DB::connection('mysql_documentario')->table('dependencias')->where('iddependencias', $depen)->first();

            $qc1 = $q1 . ' AND movimiento.id_user_receptor = ? ORDER BY movimiento.fecha_de_envio ASC';
            $qc2 = $q2 . ' AND movimiento.id_user_receptor = ? ORDER BY movimiento.fecha_de_recepcion ASC';

            if ($idtipo_estado == 1) {
                $query = DB::connection('mysql_documentario')->select($qc1, [session('dependencia_id'), $idtipo_estado, Auth::user()->id]);
            } else {
                $query = DB::connection('mysql_documentario')->select($qc2, [session('dependencia_id'), $idtipo_estado, Auth::user()->id]);
            }
        }

        if (session('dependencia_id') != 2 and session('dependencia_id') != 4 and session('dependencia_id') != 5) {
            $usuario = Auth::user();
            $depen = session('dependencia_id');
            $rol = DB::connection('mysql_documentario')->table('dependencias')->where('iddependencias', $depen)->first();

            if ($idtipo_estado == 1) {
                $query = DB::connection('mysql_documentario')->select($q1 . ' ORDER BY movimiento.fecha_de_envio ASC', [session('dependencia_id'), $idtipo_estado]);
            } else {
                $query = DB::connection('mysql_documentario')->select($q2 . ' ORDER BY movimiento.fecha_de_recepcion ASC', [session('dependencia_id'), $idtipo_estado]);
            }
        }


        if (request()->ajax()) {
            return DataTables::of($query)
                ->addColumn('historial_pdfs', function ($row) {
                    $pdfs = [];
                    $currentId = $row->iddocument;

                    // Rastreamos hacia atrás hasta 5 niveles (suficiente para cualquier flujo)
                    for ($i = 0; $i < 5; $i++) {
                        $doc = DB::connection('mysql_documentario')->table('documentos')
                            ->leftJoin('documenpdf', 'documentos.iddocumentos', '=', 'documenpdf.iddocumentos')
                            ->where('documentos.iddocumentos', $currentId)
                            ->select('documentos.numero_de_exp', 'documentos.iddocumento_referencia', 'documentos.recomendacion', 'documenpdf.nombre_del_documento', 'documenpdf.tipo_pdf')
                            ->first();

                        if ($doc && $doc->nombre_del_documento) {
                            $pdfs[] = [
                                'exp'   => $doc->numero_de_exp ?? 'S/N',
                                'file'  => $doc->nombre_del_documento,
                                'label' => ($i === 0) ? 'Documento Actual' : 'Antecedente',
                                'recomendacion' => $doc->recomendacion ?? 'Sin recomendaciones registradas para este paso.', // ✅ ¡AQUÍ ESTABA EL FALTANTE!
                                'tipo_entrega'  => $doc->tipo_pdf ?? 1 // ✅ ¡Y AQUÍ TAMBIÉN!

                            ];
                        }

                        // Si no hay más referencias, rompemos el bucle
                        if (!$doc || !$doc->iddocumento_referencia) {
                            break;
                        }
                        $currentId = $doc->iddocumento_referencia;
                    }

                    return json_encode($pdfs);
                })
                ->addColumn('btn', 'mesaPartes.butons_bandeja')
                ->rawColumns(['btn', 'historial_pdfs']) // ✅ Agregamos la nueva columna aquí
                ->toJson();
        }
    }

    public function bandejaEstado_upda($idtipo_estado, $iddocument, $movimient, $iddependencias_emior)
    {
        $fechaHoraActual = Carbon::now();
        try {
            DB::connection('mysql_documentario')->beginTransaction();
            $query = DB::connection('mysql_documentario')->update('UPDATE movimiento SET idestado = ?, id_user_recep_docu = ?, fecha_de_recepcion = ?  WHERE iddocumentos = ? AND idmovimiento = ?', [$idtipo_estado, Auth::user()->id, $fechaHoraActual, $iddocument, $movimient]);

            $query2 = DB::connection('mysql_documentario')->update('UPDATE documentos SET estado_actu = ? WHERE iddocumentos = ?', [$idtipo_estado, $iddocument]);

            DB::connection('mysql_documentario')->commit();

            //para ver si es personal o dependencia
            if ($iddependencias_emior == 2 || $iddependencias_emior == 4 || $iddependencias_emior == 5) {
                $tipo = 'personal';
                $usu = DB::connection('mysql_documentario')->table('documentos')
                    ->where('iddocumentos', $iddocument)
                    ->value('id_user');
                $iddependencias_emior = $usu;
            } else {
                $tipo = 'dependencia';
            }

            event(new noEditarDocumento($iddependencias_emior, $tipo, $iddocument));
            event(new noEditarDocumento(session('dependencia_id'), $tipo, $iddocument));
            return redirect()->back()->with('success', 'Documento recibido...-');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Error al recibir documento,---' . $th->getMessage());
        }
    }

    public function registrarObservacion(Request $request)
    {
        $request->validate([
            'iddocumentos' => 'required|integer',
            'idmovimiento' => 'required|integer',
            'dependencia_destino_id' => 'required|integer',
            'dependencia_observa_id' => 'required|integer',
            'id_user_observa' => 'required|integer',
            'descripcion' => 'required|string|min:10',
        ]);

        try {
            // Detectar si es una dependencia personal (Docentes=2, Alumnos=4, Egresados=5)
            $dependenciaDestino = $request->dependencia_destino_id;
            $esDependenciaPersonal = in_array($dependenciaDestino, [2, 4, 5]);

            $id_user_destino = null;

            if ($esDependenciaPersonal) {
                // ✅ Buscar el usuario directamente en la tabla documentos
                $id_user_destino = DB::connection('mysql_documentario')
                    ->table('documentos')
                    ->where('iddocumentos', $request->iddocumentos)
                    ->value('id_user');

                if (!$id_user_destino) {
                    Log::warning("No se pudo determinar el usuario destino para la observación. DocID: {$request->iddocumentos}, DepID: {$dependenciaDestino}");
                }
            }

            DB::connection('mysql_documentario')->table('observaciones_documentos')->insert([
                'iddocumentos'           => $request->iddocumentos,
                'idmovimiento'           => $request->idmovimiento,
                'id_user_observa'        => $request->id_user_observa,
                'dependencia_observa_id' => $request->dependencia_observa_id,
                'dependencia_destino_id' => $dependenciaDestino,
                'id_user_destino'        => $id_user_destino,
                'descripcion'            => $request->descripcion,
                'fecha_observacion'      => now(),
                'estado_resolucion'      => 0,
            ]);

            // ✅ CORRECCIÓN: Usar ->value() para obtener el número directamente
            if ($esDependenciaPersonal) {
                $contObservados = DB::connection('mysql_documentario')
                    ->table('observaciones_documentos')
                    ->where('dependencia_destino_id', $dependenciaDestino)
                    ->where('id_user_destino', $id_user_destino)
                    ->where('estado_resolucion', 0)
                    ->count(); // Esto devuelve un entero directamente

                event(new ObservacionRecibida(
                    $id_user_destino,
                    'personal',
                    $contObservados // Ahora sí es un número entero
                ));
            } else {
                $contObservados = DB::connection('mysql_documentario')
                    ->table('observaciones_documentos')
                    ->where('dependencia_destino_id', $dependenciaDestino)
                    ->where('estado_resolucion', 0)
                    ->count();

                event(new ObservacionRecibida(
                    $dependenciaDestino,
                    'dependencia',
                    $contObservados
                ));
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error al registrar observación: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
