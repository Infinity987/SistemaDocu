<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SolicitarProyectoEgresado extends Component
{
    use WithFileUploads;

    // Propiedades del formulario
    public $titulo_investigacion = '';
    public $tipo_tramite = '1';
    public $id_carrera = '';
    public $id_linea_investigacion = '';
    public $proyecto_pdf;
    
    // ✅ NUEVAS Propiedades para Alumnos Adicionales
    public $dnis_adicionales = [];
    public $search_dni_add = '';
    public $alumno_add_encontrado = null;

    // Propiedades específicas para subsanación
    public $proyectoObservado = null;
    public $observacionAdmin = null;
    public $respuesta_alumno = '';
    public $nuevo_proyecto_pdf;

    public $carrerasDisponibles;
    public $lineasInvestigacion;

    public function mount()
    {
        $usuario = Auth::user();

        $this->carrerasDisponibles = DB::connection('mysql')->table('carreras')
            ->select('idcarreras', 'nombre_de_carrera')
            ->orderBy('nombre_de_carrera', 'asc')
            ->get();

        $this->lineasInvestigacion = DB::connection('mysql_documentario')->table('lineas_investigacion')
            ->where('activo', 1)
            ->orderBy('nombre', 'asc')
            ->get();

        // ✅ 1. VERIFICAR SI EL ALUMNO TIENE UN PROYECTO OBSERVADO (Estado 5)
        $this->proyectoObservado = DB::connection('mysql_documentario')
            ->table('proyecto_investigacion as pi')
            ->join('alumno_proyecto as ap', 'pi.id_proyecto', '=', 'ap.id_proyecto')
            ->where('ap.id_alumno', $usuario->dni)
            ->where('pi.estado', 5) 
            ->select('pi.*')
            ->first();

        // ✅ 2. SI EXISTE, PRE-LLENAMOS EL FORMULARIO Y CARGAMOS LOS INTEGRANTES
        if ($this->proyectoObservado) {
            $this->titulo_investigacion = $this->proyectoObservado->titulo_investigacion;
            $this->tipo_tramite = $this->proyectoObservado->tipo_tramite;
            $this->id_carrera = $this->proyectoObservado->id_carrera;
            $this->id_linea_investigacion = $this->proyectoObservado->id_linea_investigacion;

            // Cargar los DNIs de los compañeros (excluyendo al alumno principal)
            $this->dnis_adicionales = DB::connection('mysql_documentario')
                ->table('alumno_proyecto')
                ->where('id_proyecto', $this->proyectoObservado->id_proyecto)
                ->where('id_alumno', '!=', $usuario->dni)
                ->pluck('id_alumno')
                ->toArray();

            $this->observacionAdmin = DB::connection('mysql_documentario')
                ->table('observaciones_proyecto')
                ->where('id_proyecto', $this->proyectoObservado->id_proyecto)
                ->where('estado', 'pendiente_subsanacion')
                ->orderBy('id', 'desc')
                ->first();
        }
    }

    // ==========================================
    // ✅ LÓGICA PARA AGREGAR ALUMNOS ADICIONALES
    // ==========================================
    public function updatedSearchDniAdd()
    {
        $this->alumno_add_encontrado = null;
        $dni = trim($this->search_dni_add);
        if (strlen($dni) != 8) return;

        $alumno = DB::connection('mysql')->table('postulante')
            ->select('idpostulante as dni', 'nombres_postulante', 'apellidos_pater_postulante', 'apellidos_mater_postulante')
            ->where('idpostulante', $dni)
            ->first();

        if (!$alumno) {
            $this->alumno_add_encontrado = ['error' => 'DNI no encontrado en el sistema.'];
            return;
        }

        $usuario = Auth::user();
        if ($alumno->dni == $usuario->dni) {
            $this->alumno_add_encontrado = ['error' => 'No puedes agregarte a ti mismo como integrante adicional.'];
            return;
        }

        if (in_array($alumno->dni, $this->dnis_adicionales)) {
            $this->alumno_add_encontrado = ['error' => 'Este alumno ya fue agregado a la lista.'];
            return;
        }

        $this->alumno_add_encontrado = [
            'dni' => $alumno->dni,
            'nombre' => trim("{$alumno->apellidos_pater_postulante} {$alumno->apellidos_mater_postulante}, {$alumno->nombres_postulante}")
        ];
    }

    public function agregarAlumnoAdicional()
    {
        if (!$this->alumno_add_encontrado || isset($this->alumno_add_encontrado['error'])) return;
        
        if (count($this->dnis_adicionales) >= 2) {
            session()->flash('error', 'Máximo 2 alumnos adicionales permitidos (Total 3 integrantes).');
            return;
        }

        $this->dnis_adicionales[] = $this->alumno_add_encontrado['dni'];
        $this->search_dni_add = '';
        $this->alumno_add_encontrado = null;
    }

    public function quitarAlumnoAdicional($index)
    {
        unset($this->dnis_adicionales[$index]);
        $this->dnis_adicionales = array_values($this->dnis_adicionales); // Reindexar el array
    }

    // ==========================================
    // LÓGICA A: REGISTRAR PROYECTO NUEVO
    // ==========================================
    public function submit()
    {
        if ($this->proyectoObservado) {
            session()->flash('error', 'Tienes un proyecto pendiente de subsanación. Atiéndelo primero.');
            return;
        }

        $usuario = Auth::user();
        $this->validate([
            'titulo_investigacion' => 'required|string|min:15|max:500',
            'tipo_tramite' => 'required|in:1,2',
            'id_carrera' => 'required|exists:mysql.carreras,idcarreras',
            'id_linea_investigacion' => 'required|exists:mysql_documentario.lineas_investigacion,id',
            'proyecto_pdf' => 'required|file|mimes:pdf|max:30720',
        ]);

        try {
            DB::connection('mysql_documentario')->beginTransaction();
            $rutaArchivo = $this->proyecto_pdf->store('proyectos_investigacion', 'public');
            
            $idProyecto = DB::connection('mysql_documentario')->table('proyecto_investigacion')->insertGetId([
                'titulo_investigacion' => trim($this->titulo_investigacion),
                'tipo_tramite' => (int) $this->tipo_tramite,
                'id_carrera' => (int) $this->id_carrera,
                'id_linea_investigacion' => (int) $this->id_linea_investigacion,
                'estado' => 0,
                'ruta_proyecto_pdf' => $rutaArchivo,
                'iddocumentos_vinculado' => null,
            ]);

            // 1. Agregar al alumno principal
            DB::connection('mysql_documentario')->table('alumno_proyecto')->insert([
                'id_proyecto' => $idProyecto,
                'id_alumno' => $usuario->dni,
                'estado_alumno' => 1,
                'fecha_integracion' => Carbon::now()->toDateString()
            ]);

            // ✅ 2. Agregar a los alumnos adicionales
            foreach ($this->dnis_adicionales as $dni_adicional) {
                DB::connection('mysql_documentario')->table('alumno_proyecto')->insert([
                    'id_proyecto' => $idProyecto,
                    'id_alumno' => $dni_adicional,
                    'estado_alumno' => 1,
                    'fecha_integracion' => Carbon::now()->toDateString()
                ]);
            }

            DB::connection('mysql_documentario')->commit();
            
            $this->reset(['titulo_investigacion', 'tipo_tramite', 'id_carrera', 'id_linea_investigacion', 'proyecto_pdf', 'dnis_adicionales', 'search_dni_add']);
            
            $this->dispatch('swal:success', ['title' => '¡Proyecto Registrado!', 'text' => 'Tu proyecto y sus integrantes se guardaron correctamente.']);
            $this->dispatch('proyecto-creado');
        } catch (\Exception $e) {
            DB::connection('mysql_documentario')->rollBack();
            session()->flash('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    // ==========================================
    // LÓGICA B: SUBSANAR PROYECTO OBSERVADO
    // ==========================================
    public function subsanarProyecto()
    {
        $this->validate([
            'respuesta_alumno' => 'required|string|min:10|max:1000',
            'titulo_investigacion' => 'required|string|min:15|max:500',
            'nuevo_proyecto_pdf' => 'nullable|file|mimes:pdf|max:30720',
        ]);

        try {
            DB::connection('mysql_documentario')->beginTransaction();

            $idProyecto = $this->proyectoObservado->id_proyecto;
            $rutaFinalPdf = $this->proyectoObservado->ruta_proyecto_pdf;

            if ($this->nuevo_proyecto_pdf) {
                $rutaFinalPdf = $this->nuevo_proyecto_pdf->store('proyectos_investigacion', 'public');
            }

            // ✅ 1. Sincronizar integrantes: Borramos los anteriores y volvemos a insertar (Principal + Adicionales)
            DB::connection('mysql_documentario')->table('alumno_proyecto')
                ->where('id_proyecto', $idProyecto)
                ->delete();

            $usuario = Auth::user();
            // Re-insertar principal
            DB::connection('mysql_documentario')->table('alumno_proyecto')->insert([
                'id_proyecto' => $idProyecto,
                'id_alumno' => $usuario->dni,
                'estado_alumno' => 1,
                'fecha_integracion' => Carbon::now()->toDateString()
            ]);
            // Re-insertar adicionales
            foreach ($this->dnis_adicionales as $dni_adicional) {
                DB::connection('mysql_documentario')->table('alumno_proyecto')->insert([
                    'id_proyecto' => $idProyecto,
                    'id_alumno' => $dni_adicional,
                    'estado_alumno' => 1,
                    'fecha_integracion' => Carbon::now()->toDateString()
                ]);
            }

            // 2. Actualizar datos del proyecto
            DB::connection('mysql_documentario')
                ->table('proyecto_investigacion')
                ->where('id_proyecto', $idProyecto)
                ->update([
                    'titulo_investigacion' => trim($this->titulo_investigacion),
                    'tipo_tramite' => (int) $this->tipo_tramite,
                    'id_carrera' => (int) $this->id_carrera,
                    'id_linea_investigacion' => (int) $this->id_linea_investigacion,
                    'ruta_proyecto_pdf' => $rutaFinalPdf,
                    'estado' => 0
                ]);

            // 3. Marcar observación como subsanada
            DB::connection('mysql_documentario')
                ->table('observaciones_proyecto')
                ->where('id_proyecto', $idProyecto)
                ->where('estado', 'pendiente_subsanacion')
                ->update([
                    'respuesta_alumno' => trim($this->respuesta_alumno),
                    'estado' => 'subsanado'
                ]);

            DB::connection('mysql_documentario')->commit();

            $this->reset(['proyectoObservado', 'observacionAdmin', 'respuesta_alumno', 'nuevo_proyecto_pdf', 'dnis_adicionales', 'search_dni_add']);
            
            $this->dispatch('swal:success', [
                'title' => '¡Subsanación Enviada!',
                'text' => 'Tus correcciones e integrantes actualizados han sido enviados.'
            ]);
            
            $this->dispatch('proyecto-creado');

        } catch (\Exception $e) {
            DB::connection('mysql_documentario')->rollBack();
            session()->flash('error', 'Error al enviar la subsanación: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.solicitar-proyecto-egresado');
    }
}