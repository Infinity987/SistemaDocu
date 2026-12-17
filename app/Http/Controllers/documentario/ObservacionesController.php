<?php

namespace App\Http\Controllers\documentario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Events\DocumentoRecibido;

use function Laravel\Prompts\table;

class ObservacionesController extends Controller
{
    /**
     * Muestra la lista de documentos observados dirigidos a la dependencia del usuario
     */
    public function index()
    {
        $depen = session('dependencia_id');
        $usuario = Auth::user();
        $rol = DB::connection('mysql_documentario')->table('dependencias')
            ->where('iddependencias', $depen)
            ->first();

        // Consulta base
        $query = DB::connection('mysql_documentario')
            ->table('observaciones_documentos as obs')
            ->join('documentos as doc', 'obs.iddocumentos', '=', 'doc.iddocumentos')
            ->join('dependencias as dep_obs', 'obs.dependencia_observa_id', '=', 'dep_obs.iddependencias')
            ->join('dependencias as dep_dest', 'obs.dependencia_destino_id', '=', 'dep_dest.iddependencias')
            ->leftJoin('documenpdf as pdf', 'doc.iddocumentos', '=', 'pdf.iddocumentos')
            ->where('obs.dependencia_destino_id', $depen)
            ->where('obs.estado_resolucion', 0);

        // ✅ FILTRO INTELIGENTE: Si es dependencia personal, filtrar por usuario específico
        if (in_array($depen, [2, 4, 5])) {
            $query->where('obs.id_user_destino', $usuario->id);
        }

        //     dd([
        //     'depen' => $depen,
        //     'usuario_auth_id' => $usuario->id,
        //     'usuario_auth_name' => $usuario->name,
        //     'observaciones_count' => $query->count(),
        //     'sql_query' => $query->toSql(),
        //     'bindings' => $query->getBindings()
        // ]);

        $observaciones = $query
            ->select(
                'obs.id as obs_id',
                'obs.iddocumentos',
                'obs.idmovimiento',
                'obs.descripcion as obs_descripcion',
                'obs.fecha_observacion',
                'dep_obs.nombre_dependencia as dependencia_que_observo',
                'doc.numero_de_exp',
                'doc.asunto',
                'doc.fecha_ingreso',
                'pdf.nombre_del_documento as nombrepdf'
            )
            ->orderBy('obs.fecha_observacion', 'desc')
            ->get();

        return view('mesaPartes.observaciones.index', compact('observaciones', 'rol', 'depen'));
    }
    /**
     * Muestra el detalle de una observación específica
     */
    public function detalle($id)
    {
        $observacion = DB::connection('mysql_documentario')
            ->table('observaciones_documentos as obs')
            ->join('documentos as doc', 'obs.iddocumentos', '=', 'doc.iddocumentos')
            ->join('dependencias as dep_obs', 'obs.dependencia_observa_id', '=', 'dep_obs.iddependencias')
            ->leftJoin('documenpdf as pdf', 'doc.iddocumentos', '=', 'pdf.iddocumentos')
            ->where('obs.id', $id)
            ->select(
                'obs.*',
                'doc.*',
                'dep_obs.nombre_dependencia as dependencia_que_observo',
                'pdf.nombre_del_documento as nombrepdf'
            )
            ->first();

        if (!$observacion) {
            return redirect()->route('documentario.observaciones.index')
                ->with('error', 'La observación no existe.');
        }

        return view('mesaPartes.observaciones.detalle', compact('observacion'));
    }

    /**
     * Permite al usuario subsanar (resolver) una observación
     */
    public function subsanar(Request $request)
    {
        $request->validate([
            'obs_id' => [
                'required',
                'integer',
                \Illuminate\Validation\Rule::exists('mysql_documentario.observaciones_documentos', 'id')
            ],
            'iddocumentos' => 'required|integer',
            'comentario_subsanacion' => 'nullable|string|max:500',
        ]);

        $datos = DB::connection('mysql_documentario')->table('observaciones_documentos')->where('id', $request->obs_id)->get();
        $depen_observador = $datos[0]->dependencia_observa_id;
        $usu_observador = $datos[0]->id_user_observa;



        try {
            DB::connection('mysql_documentario')->beginTransaction();

            // Marcar la observación como resuelta y guardar el comentario
            DB::connection('mysql_documentario')
                ->table('observaciones_documentos')
                ->where('id', $request->obs_id)
                ->update([
                    'estado_resolucion' => 1,
                    'fecha_resolucion' => now(),
                    'id_user_destino' => Auth::id(),
                    'comentario_subsanacion' => $request->comentario_subsanacion ?? null, // ✅ NUEVO
                ]);

            DB::connection('mysql_documentario')->commit();

            if ($depen_observador == 2 || $depen_observador == 4 || $depen_observador == 5) {
                $cont_estados = DB::connection('mysql_documentario')->select('SELECT estado.idestado, COALESCE(COUNT(movimiento.iddocumentos), 0) as cont_estado
                            FROM estado
                            LEFT JOIN movimiento ON movimiento.idestado = estado.idestado
                            AND movimiento.id_user_receptor = ?
                            WHERE estado.idestado IN (1,2,3)
                            GROUP BY estado.idestado;', [$usu_observador]);
                event(new DocumentoRecibido($usu_observador, $cont_estados, 'personal'));
            } else {
                $cont_estados = DB::connection('mysql_documentario')->select('SELECT estado.idestado, COALESCE(COUNT(movimiento.iddocumentos), 0) as cont_estado
                        FROM estado
                        LEFT JOIN movimiento ON movimiento.idestado = estado.idestado
                        AND movimiento.iddependencias_receptor = ?
                        WHERE estado.idestado IN (1,2,3)
                        GROUP BY estado.idestado
                    ', [$depen_observador]);

                    event(new DocumentoRecibido($depen_observador, $cont_estados, 'dependencia'));
            }

            return redirect()->route('documentario.observaciones.index')
                ->with('success', 'Observación subsanada correctamente.');
        } catch (\Exception $e) {
            DB::connection('mysql_documentario')->rollBack();
            Log::error('Error al subsanar observación: ' . $e->getMessage());
            return back()->with('error', 'Error al subsanar: ' . $e->getMessage());
        }
    }
}
