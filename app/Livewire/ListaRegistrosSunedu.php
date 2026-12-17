<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class ListaRegistrosSunedu extends Component
{
    public $registros = [];
    public $selectedIds = [];

    public function mount()
    {
        $this->cargarRegistros();
    }

    public function cargarRegistros()
    {
        // 1. Obtener los registros de la tabla registro_grados_titulos (conexión mysql_documentario)
        $registrosSunedu = DB::connection('mysql_documentario')
            ->table('registro_grados_titulos')
            ->orderBy('id', 'desc')
            ->get()
            ->keyBy('id');

        if ($registrosSunedu->isEmpty()) {
            $this->registros = [];
            return;
        }

        // 2. Obtener los DNIs únicos de los alumnos
        $dnis = $registrosSunedu->pluck('id_alumno')->unique()->toArray();

        // 3. Buscar los nombres en la tabla postulante (conexión mysql)
        $postulantes = DB::connection('mysql')
            ->table('postulante')
            ->whereIn('idpostulante', $dnis)
            ->select('idpostulante', 'apellidos_pater_postulante', 'apellidos_mater_postulante', 'nombres_postulante')
            ->get()
            ->keyBy('idpostulante');

        // 4. Unir los datos en memoria
        $this->registros = $registrosSunedu->map(function($reg) use ($postulantes) {
            $postulante = $postulantes[$reg->id_alumno] ?? null;
            
            $reg->apellidos_pater = $postulante ? $postulante->apellidos_pater_postulante : 'N/A';
            $reg->apellidos_mater = $postulante ? $postulante->apellidos_mater_postulante : '';
            $reg->nombres = $postulante ? $postulante->nombres_postulante : 'N/A';
            
            return $reg;
        })->values()->toArray();
    }

    public function render()
    {
        return view('livewire.lista-registros-sunedu');
    }
}