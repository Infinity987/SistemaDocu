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

    // ✅ NUEVO MÉTODO: Vista de Bachiller/Título
    public function bachiller()
    {
        $usuario = Auth::user();
        
        // Obtener todos los trámites activos (Bachiller y Título)
        $tramites = DB::connection('mysql_documentario')
            ->table('tramites_academicos')
            ->where('activo', 1)
            ->orderBy('orden')
            ->get();

        // Para cada trámite, obtener sus requisitos
        foreach ($tramites as $tramite) {
            $tramite->requisitos = DB::connection('mysql_documentario')
                ->table('requisitos_tramite')
                ->where('tramite_id', $tramite->id)
                ->orderBy('orden')
                ->get();

            // Verificar si el usuario ya tiene una solicitud para este trámite
            $tramite->solicitud = DB::connection('mysql_documentario')
                ->table('solicitudes_tramite')
                ->where('tramite_id', $tramite->id)
                ->where('id_user', $usuario->id)
                ->orderBy('fecha_solicitud', 'desc')
                ->first();
        }

        return view('egresado.bachiller', compact('tramites', 'usuario'));
    }
}