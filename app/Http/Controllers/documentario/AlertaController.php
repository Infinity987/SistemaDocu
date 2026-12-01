<?php

namespace App\Http\Controllers\documentario;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Controllers\Controller;

class AlertaController extends Controller
{
    public function verificarAlertas()
    {
        try {
            if (!Auth::check()) {
                return response()->json(['recepcion' => [], 'finalizar' => []]);
            }

            $userId = Auth::id();
            $fechaLimite = now()->subDays(9);
            $alertasRecepcion = [];
            $alertasFinalizar = [];

            // 1. Pendientes de recepción
            $pendientesRecepcion = DB::connection('mysql_documentario')
                ->table('movimiento')
                ->select('iddocumentos', 'fecha_de_envio')
                ->where('id_user_receptor', $userId)
                ->where('idestado', 1)
                ->whereNotNull('fecha_de_envio')
                ->where('fecha_de_envio', '<=', $fechaLimite)
                ->get();

            foreach ($pendientesRecepcion as $mov) {
                if ($this->contarDiasHabiles($mov->fecha_de_envio, now()) > 7) {
                    $alertasRecepcion[] = $mov->iddocumentos;
                }
            }

            // 2. Pendientes de finalizar
            $pendientesFinalizar = DB::connection('mysql_documentario')
                ->table('movimiento')
                ->select('iddocumentos', 'fecha_de_recepcion')
                ->where('id_user_recep_docu', $userId)
                ->where('idestado', 2)
                ->whereNotNull('fecha_de_recepcion')
                ->where('fecha_de_recepcion', '<=', $fechaLimite)
                ->get();

            foreach ($pendientesFinalizar as $mov) {
                if ($this->contarDiasHabiles($mov->fecha_de_recepcion, now()) > 7) {
                    $alertasFinalizar[] = $mov->iddocumentos;
                }
            }

            return response()->json([
                'recepcion' => $alertasRecepcion,
                'finalizar' => $alertasFinalizar
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    private function contarDiasHabiles($fechaInicio, $fechaFin): int
    {
        try {
            $inicio = Carbon::parse($fechaInicio)->startOfDay();
            $fin = Carbon::parse($fechaFin)->startOfDay();

            if ($inicio->greaterThan($fin)) return 0;

            $diasHabiles = 0;
            $feriados = ['2024-07-28', '2024-07-29', '2024-12-25', '2025-01-01'];

            while ($inicio->lte($fin)) {
                if (!$inicio->isWeekend() && !in_array($inicio->toDateString(), $feriados)) {
                    $diasHabiles++;
                }
                $inicio->addDay();
            }
            return $diasHabiles;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
