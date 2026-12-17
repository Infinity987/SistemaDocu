<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class ConfiguracionInstitucional extends Component
{
    // Propiedades del formulario (sin FAC_NOM ni NUM_CRED)
    public $configId = null;
    public $cod_univ = '';
    public $raz_soc = '';
    public $prog_acredit = 'SI';
    public $fec_inicio_acredit = '';
    public $fec_fin_acredit = '';
    public $dep_ver_orig = 'UNIDAD DE INVESTIGACIÓN';
    
    public $director_nombre = '';
    public $director_cargo = 'DIRECTOR GENERAL';
    
    public $jefe_academico_nombre = '';
    public $jefe_academico_cargo = 'JEFE DE UNIDAD ACADÉMICA';
    
    public $secretario_academico_nombre = '';
    public $secretario_academico_cargo = 'SECRETARIO ACADÉMICO';
    
    public $oficio_default = '';

    public function mount()
    {
        // Cargar configuración existente si hay
        $config = DB::connection('mysql_documentario')
            ->table('configuracion_institucional')
            ->first();
        
        if ($config) {
            $this->configId = $config->id;
            $this->cod_univ = $config->cod_univ;
            $this->raz_soc = $config->raz_soc;
            $this->prog_acredit = $config->prog_acredit;
            $this->fec_inicio_acredit = $config->fec_inicio_acredit;
            $this->fec_fin_acredit = $config->fec_fin_acredit;
            $this->dep_ver_orig = $config->dep_ver_orig;
            $this->director_nombre = $config->director_nombre;
            $this->director_cargo = $config->director_cargo;
            $this->jefe_academico_nombre = $config->jefe_academico_nombre;
            $this->jefe_academico_cargo = $config->jefe_academico_cargo;
            $this->secretario_academico_nombre = $config->secretario_academico_nombre;
            $this->secretario_academico_cargo = $config->secretario_academico_cargo;
            $this->oficio_default = $config->oficio_default;
        }
    }

    public function guardarConfiguracion()
    {
        $this->validate([
            'cod_univ' => 'required|string|max:50',
            'raz_soc' => 'required|string|max:255',
            'prog_acredit' => 'required|in:SI,NO',
            'fec_inicio_acredit' => 'nullable|date',
            'fec_fin_acredit' => 'nullable|date',
            'dep_ver_orig' => 'required|string|max:255',
            'director_nombre' => 'required|string|max:255',
            'director_cargo' => 'required|string|max:100',
            'jefe_academico_nombre' => 'required|string|max:255',
            'jefe_academico_cargo' => 'required|string|max:100',
            'secretario_academico_nombre' => 'required|string|max:255',
            'secretario_academico_cargo' => 'required|string|max:100',
            'oficio_default' => 'nullable|string|max:100',
        ]);

        try {
            $data = [
                'cod_univ' => $this->cod_univ,
                'raz_soc' => $this->raz_soc,
                'prog_acredit' => $this->prog_acredit,
                'fec_inicio_acredit' => $this->fec_inicio_acredit,
                'fec_fin_acredit' => $this->fec_fin_acredit,
                'dep_ver_orig' => $this->dep_ver_orig,
                'director_nombre' => $this->director_nombre,
                'director_cargo' => $this->director_cargo,
                'jefe_academico_nombre' => $this->jefe_academico_nombre,
                'jefe_academico_cargo' => $this->jefe_academico_cargo,
                'secretario_academico_nombre' => $this->secretario_academico_nombre,
                'secretario_academico_cargo' => $this->secretario_academico_cargo,
                'oficio_default' => $this->oficio_default,
            ];

            if ($this->configId) {
                DB::connection('mysql_documentario')
                    ->table('configuracion_institucional')
                    ->where('id', $this->configId)
                    ->update($data);
            } else {
                $this->configId = DB::connection('mysql_documentario')
                    ->table('configuracion_institucional')
                    ->insertGetId($data);
            }

            session()->flash('success', '✅ Configuración institucional guardada exitosamente.');

        } catch (\Exception $e) {
            session()->flash('error', '❌ Error al guardar: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.configuracion-institucional');
    }
}