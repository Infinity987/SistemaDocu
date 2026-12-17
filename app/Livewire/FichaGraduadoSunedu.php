<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class FichaGraduadoSunedu extends Component
{
    // Búsqueda
    public $searchStudent = '';
    public $searchResults = [];
    public $selectedStudents = []; 
    public $studentProjects = [];  
    public $selectedStudentsData = []; 

    // ✅ DATOS INDIVIDUALES POR ALUMNO (key = DNI)
    public $studentIndividualData = [];

    // ✅ DATOS COMPARTIDOS (Se aplican a todos los seleccionados)
    public $titulo_investigacion = '';
    public $url_repositorio = '';
    public $turnitin_porcentaje = '';
    public $turnitin_originalidad = 'SÍ (TURNITIN)';
    public $modalidad_sustentacion = 'PRESENCIAL';
    public $tipo_programa = 'PROFESIONALIZACIÓN DOCENTE';
    public $fecha_inicio_tramite = '';
    
    // Fechas compartidas (usualmente la resolución se emite en bloque)
    public $reso_fec = '';
    public $dipl_fec_org = '';
    
    // Datos fijos de libro/folio (compartidos)
    public $reg_libro = '7';
    public $reg_folio = '55';

    public function mount()
    {
        // Pre-llenar fechas de hoy por defecto
        $this->reso_fec = date('Y-m-d');
        $this->dipl_fec_org = date('Y-m-d');
    }

    public function updatedSearchStudent()
    {
        if (strlen($this->searchStudent) < 2) {
            $this->searchResults = [];
            return;
        }

        $search = $this->searchStudent;
        
        $this->searchResults = DB::connection('mysql')
            ->table('postulante as p')
            ->whereNotIn('p.idpostulante', $this->selectedStudents)
            ->where(function($q) use ($search) {
                $q->where('p.idpostulante', 'like', "%{$search}%")
                  ->orWhere(DB::raw("CONCAT(p.apellidos_pater_postulante, ' ', p.apellidos_mater_postulante, ' ', p.nombres_postulante)"), 'like', "%{$search}%");
            })
            ->select('p.idpostulante as dni', 'p.nombres_postulante', 'p.apellidos_pater_postulante', 'p.apellidos_mater_postulante', 'p.genero_postulante')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $asignacion = DB::connection('mysql_documentario')
                    ->table('alumno_proyecto')
                    ->where('id_alumno', $item->dni)
                    ->first();

                $item->id_proyecto = $asignacion ? $asignacion->id_proyecto : 1;
                $titulo = 'SIN PROYECTO (MODO PRUEBA)';
                if ($asignacion) {
                    $tituloDb = DB::connection('mysql_documentario')
                        ->table('proyecto_investigacion')
                        ->where('id_proyecto', $item->id_proyecto)
                        ->value('titulo_investigacion');
                    if ($tituloDb) $titulo = $tituloDb;
                }
                $item->titulo_investigacion = $titulo;
                return $item;
            })
            ->toArray();
    }

    public function addStudent($dni, $nombre, $apellidoP, $apellidoM, $sexo, $projectId, $titulo)
    {
        if (count($this->selectedStudents) >= 3) {
            session()->flash('error', '⚠️ Máximo 3 alumnos por sustentación grupal.');
            return;
        }

        $this->selectedStudents[] = $dni;
        $this->studentProjects[$dni] = $projectId;
        
        $this->selectedStudentsData[$dni] = [
            'nombre' => $nombre, 'apellidoP' => $apellidoP, 'apellidoM' => $apellidoM, 'sexo' => $sexo
        ];
        
        // ✅ Inicializar datos individuales
        $this->studentIndividualData[$dni] = [
            'fecha_matricula' => '',
            'fecha_egresado' => '',
            'numero_creditos' => '',
            'carrera_programa' => 'EDUCACIÓN PRIMARIA INTERCULTURAL BILINGÜE', // Default
            'procedencia_bachiller' => '',
            'reso_num' => '',
            'dipl_num' => '',
            'reg_registro' => '',
            'var_etnica' => '',
            'det_etnico' => '',
            'lengua_ind' => '',
            'det_lengua' => ''
        ];

        if (count($this->selectedStudents) === 1 && empty($this->titulo_investigacion)) {
            $this->titulo_investigacion = $titulo;
        }

        $this->searchStudent = '';
        $this->searchResults = [];
    }

    public function removeStudent($dni)
    {
        $this->selectedStudents = array_values(array_filter($this->selectedStudents, fn($d) => $d !== $dni));
        unset($this->studentProjects[$dni], $this->selectedStudentsData[$dni], $this->studentIndividualData[$dni]);
    }

    public function guardar()
    {
        $this->validate([
            'selectedStudents' => 'required|min:1',
            'titulo_investigacion' => 'required|string|min:10',
            'reso_fec' => 'required|date',
        ]);

        // Obtener autoridades de la configuración institucional
        $config = DB::connection('mysql_documentario')->table('configuracion_institucional')->first();

        try {
            DB::connection('mysql_documentario')->beginTransaction();

            foreach ($this->selectedStudents as $dni) {
                $projectId = $this->studentProjects[$dni];
                $indData = $this->studentIndividualData[$dni];

                // 1. Actualizar título en proyecto_investigacion
                if ($projectId > 0) {
                    DB::connection('mysql_documentario')
                        ->table('proyecto_investigacion')
                        ->where('id_proyecto', $projectId)
                        ->update(['titulo_investigacion' => $this->titulo_investigacion]);
                }

                // 2. Insertar en registro_grados_titulos
                DB::connection('mysql_documentario')
                    ->table('registro_grados_titulos')
                    ->insert([
                        'id_proyecto' => $projectId,
                        'id_alumno' => $dni,
                        
                        // Individuales
                        'fecha_matricula' => $indData['fecha_matricula'],
                        'fecha_egresado' => $indData['fecha_egresado'],
                        'numero_creditos' => $indData['numero_creditos'],
                        'carrera_programa' => $indData['carrera_programa'],
                        'procedencia_bachiller' => $indData['procedencia_bachiller'],
                        'reso_num' => $indData['reso_num'],
                        'dipl_num' => $indData['dipl_num'],
                        'reg_registro' => $indData['reg_registro'],
                        'var_etnica' => $indData['var_etnica'],
                        'det_etnico' => $indData['det_etnico'],
                        'lengua_ind' => $indData['lengua_ind'],
                        'det_lengua' => $indData['det_lengua'],

                        // Compartidos
                        'titulo_investigacion_sunedu' => $this->titulo_investigacion,
                        'url_repositorio' => $this->url_repositorio,
                        'mecanismo_verificacion' => $this->turnitin_porcentaje,
                        'originalidad_investigacion' => $this->turnitin_originalidad,
                        'modalidad_sustentacion' => $this->modalidad_sustentacion,
                        'tipo_programa' => $this->tipo_programa,
                        'fecha_inicio_tramite' => $this->fecha_inicio_tramite,
                        'reso_fec' => $this->reso_fec,
                        'dipl_fec_org' => $this->dipl_fec_org,
                        'reg_libro' => $this->reg_libro,
                        'reg_folio' => $this->reg_folio,
                        'denominacion_grado' => 'BACHILLER EN EDUCACIÓN',
                        'modalidad_estudios' => 'P',

                        // Autoridades (desde config)
                        'director_cargo' => $config->director_cargo ?? 'DIRECTOR GENERAL',
                        'director_nombre' => $config->director_nombre ?? '',
                        'secretario_cargo' => $config->secretario_academico_cargo ?? 'SECRETARIO ACADÉMICO',
                        'secretario_nombre' => $config->secretario_academico_nombre ?? '',
                        'jefe_cargo' => $config->jefe_academico_cargo ?? 'JEFE DE UNIDAD ACADÉMICA',
                        'jefe_nombre' => $config->jefe_academico_nombre ?? '',

                        'estado_registro' => 1,
                        'fecha_creacion' => now(),
                    ]);
            }

            DB::connection('mysql_documentario')->commit();
            session()->flash('success', '✅ Fichas guardadas correctamente.');
            
            $this->selectedStudents = [];
            $this->studentProjects = [];
            $this->selectedStudentsData = [];
            $this->studentIndividualData = [];
            $this->reset(['titulo_investigacion', 'url_repositorio', 'turnitin_porcentaje']);

        } catch (\Exception $e) {
            DB::connection('mysql_documentario')->rollBack();
            session()->flash('error', '❌ Error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.ficha-graduado-sunedu');
    }
}