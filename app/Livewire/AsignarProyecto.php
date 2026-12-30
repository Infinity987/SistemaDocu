<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth; 
use PhpOffice\PhpWord\TemplateProcessor; // ✅ Asegúrate de tener esta librería instalada
use Livewire\WithFileUploads;

class AsignarProyecto extends Component
{
    use WithPagination,WithFileUploads;
    protected $paginationTheme = 'bootstrap';

    public $proyectoIdInicial = null;
    // Control de navegación: 'bandeja' o 'gestionar'
    public $vistaActual = 'bandeja';

    // Proyecto seleccionado actualmente para gestionar
    public $proyectoIdSeleccionado = null;
    public $proyectoSeleccionado = null;

    // Buscador para la bandeja principal
    public $searchBandeja = '';

    // Variables para la búsqueda de alumnos
    public $searchDni = '';
    public $alumnoEncontrado = null;
    public $searchError = '';

    // 🚀 VARIABLES PARA LA GESTIÓN DE DOCENTES (AUTORIDADES)
    public $searchDocenteDni = '';         
    public $docenteEncontrado = null;      
    public $searchDocenteError = '';
    public $id_rol_proyecto = '';          
    public $id_linea_investigacion = '';

    // Formulario de creación de proyectos
    public $titulo_investigacion = '';
    public $tipo_tramite = ''; 
    public $id_carrera = '';   
    public $archivosSgd = [];

    public $showObservacionModal = false;
    public $observacionTexto = '';
    public $proyectoIdParaObservar = null;
    public $puedeRecepcionar = false;
    public $ultimaObservacion = null;

    // ✅ NUEVAS PROPIEDADES PÚBLICAS (Necesarias para evitar el error)
    public $alumnosProyectoActual = [];
    public $autoridadesProyectoActual = [];

    // Variables para la Resolución
    public $numExpediente = '';
    public $fechaExpediente = '';
    public $cantidadFolios = '';
    public $listaAlumnosFormateada = '';
    public $nombreAsesorFormateado = 'POR ASIGNAR';
     public $showModalEnvioResolucion = false;
    public $archivo_resolucion_pdf;
    public $id_proyecto_envio = null;
    public $asunto_prellenado = '';
    public $url_word_generado = '';
      public $folio_resolucion = 1;
    public $para_su_resolucion = 1; 
    public $detalle_tramite_opciones = [];
      public $id_doc_informe_informantes_para_descargar = null;
    public $estado_informe_informantes = 0;
        public $puedeRecepcionarInforme = false;
            public $proyectoCumpleConTodo = false;

                // ✅ NUEVO: Variables para Turnitin
    public $porcentaje_similitud = '';
    public $numero_reporte_turnitin = '';
    public $archivo_reporte_turnitin;
    public $showModalTurnitin = false;

      public function mount($proyectoIdInicial = null)
    {
        // 🚨 PRUEBA: Si recibe un ID, lo mostramos en pantalla y detenemos la ejecución
        if ($proyectoIdInicial) {
            // dd("¡ÉXITO! El Livewire recibió el ID del proyecto: " . $proyectoIdInicial);
            
            // Si la prueba funciona, borras el dd() y descomentas la siguiente línea:
            $this->gestionarProyecto($proyectoIdInicial);
        }
    }

    public function updatingSearchBandeja()
    {
        $this->resetPage();
    }

    public function abrirModalNuevoProyecto()
    {
        $this->reset([
            'titulo_investigacion', 'tipo_tramite', 'id_carrera', 'id_linea_investigacion', 
            'searchDni', 'alumnoEncontrado', 'searchError', 'searchDocenteDni',
            'docenteEncontrado', 'searchDocenteError', 'id_rol_proyecto'
        ]);
        $this->dispatch('abrir-modal-nuevo-proyecto');
    }

    public function guardarNuevoProyecto()
    {
        $this->validate([
            'titulo_investigacion' => 'required|string|min:10',
            'tipo_tramite' => 'required|in:1,2',
            'id_carrera' => 'required',
        ]);

        try {
            DB::connection('mysql_documentario')->table('proyecto_investigacion')->insertGetId([
                'titulo_investigacion' => trim($this->titulo_investigacion),
                'tipo_tramite' => (int)$this->tipo_tramite,
                'id_carrera' => (int)$this->id_carrera, 
                'id_linea_investigacion' => (int)$this->id_linea_investigacion,
                'estado' => 1 
            ]);

            $this->dispatch('cerrar-modal-nuevo-proyecto');
            $this->dispatch('swal:success', [
                'title' => '¡Proyecto Registrado!',
                'text' => 'El proyecto se guardó con éxito. Ahora puedes gestionarlo.'
            ]);
            $this->reset(['titulo_investigacion', 'tipo_tramite', 'id_carrera']);

        } catch (\Exception $e) {
            session()->flash('error_global', 'Hubo un error al guardar: ' . $e->getMessage());
        }
    }

    public function updatedSearchDni()
    {
        $this->alumnoEncontrado = null;
        $this->searchError = '';
        $dni = trim($this->searchDni);
        if (strlen($dni) < 8) return;

        $alumno = DB::connection('mysql')->table('postulante as p')
            ->select('p.idpostulante as dni', 'p.nombres_postulante', 'p.apellidos_pater_postulante', 'p.apellidos_mater_postulante', 'p.id_malla')
            ->where('p.idpostulante', $dni)
            ->first();

        if (!$alumno) {
            $this->searchError = 'DNI no encontrado.';
            return;
        }

        $id_carrera_local = null;
        $nombre_carrera_local = 'Sin Carrera';
        if ($alumno->id_malla) {
            $malla = DB::connection('mysql_segunda')->table('malla_curricular')
                ->select('carrera_malla')->where('idmalla_curricular', $alumno->id_malla)->first();
            if ($malla && $malla->carrera_malla) {
                $carreraInfo = DB::connection('mysql')->table('carreras')
                    ->select('idcarreras', 'nombre_de_carrera')->where('idcarreras', $malla->carrera_malla)->first();
                if ($carreraInfo) {
                    $id_carrera_local = $carreraInfo->idcarreras;
                    $nombre_carrera_local = $carreraInfo->nombre_de_carrera;
                }
            }
        }

        $this->alumnoEncontrado = [
            'dni' => $alumno->dni,
            'nombre_completo' => trim("{$alumno->apellidos_pater_postulante} {$alumno->apellidos_mater_postulante}, {$alumno->nombres_postulante}"),
            'id_carrera' => $id_carrera_local,
            'carrera' => $nombre_carrera_local
        ];
    }

    public function agregarAlumnoAlProyecto()
    {
        if (!$this->alumnoEncontrado) return;
        if (DB::connection('mysql_documentario')->table('alumno_proyecto')->where('id_proyecto', $this->proyectoIdSeleccionado)->where('id_alumno', $this->alumnoEncontrado['dni'])->exists()) {
            session()->flash('error_alumno', 'Este alumno ya está registrado.');
            return;
        }
        if ($this->proyectoSeleccionado->id_carrera && $this->alumnoEncontrado['id_carrera'] !== $this->proyectoSeleccionado->id_carrera) {
            session()->flash('error_alumno', 'Este alumno pertenece a una carrera diferente.');
            return;
        }

        DB::connection('mysql_documentario')->table('alumno_proyecto')->insert([
            'id_proyecto' => $this->proyectoIdSeleccionado,
            'id_alumno' => $this->alumnoEncontrado['dni'],
            'estado_alumno' => '1',
            'fecha_integracion' => now()->toDateString()
        ]);

        $this->reset(['searchDni', 'alumnoEncontrado']);
        session()->flash('success_alumno', 'Alumno agregado correctamente.');
        $this->gestionarProyecto($this->proyectoIdSeleccionado); // Recargar datos
    }

    public function quitarAlumno($id_alumno_proyecto)
    {
        DB::connection('mysql_documentario')->table('alumno_proyecto')->where('id_alumno_proyecto', $id_alumno_proyecto)->delete();
        session()->flash('success_alumno', 'Alumno removido.');
        $this->gestionarProyecto($this->proyectoIdSeleccionado); // Recargar datos
    }

    public function updatedSearchDocenteDni()
    {
        $this->docenteEncontrado = null;
        $this->searchDocenteError = '';
        $dni = trim($this->searchDocenteDni);
        if (strlen($dni) < 8) return;

        $usuarioDocente = DB::connection('mysql')->table('users as u')
            ->join('model_has_roles as mhr', function($join) {
                $join->on('u.id', '=', 'mhr.model_id')->where('mhr.role_id', '=', 2);
            })
            ->select('u.id as user_id', 'u.dni')->where('u.dni', $dni)->first();

        if (!$usuarioDocente) {
            $this->searchDocenteError = 'Docente no encontrado o sin rol asignado.';
            return;
        }

        $perfilDocente = DB::connection('mysql_segunda')->table('userprofile')
            ->select('iduserProfile', 'nombre', 'num_celualr', 'correo')->where('id_users', $usuarioDocente->user_id)->first();

        if (!$perfilDocente) {
            $this->searchDocenteError = 'Perfil no encontrado en BD secundaria.';
            return;
        }

        $this->docenteEncontrado = [
            'id_users' => $usuarioDocente->user_id,
            'dni' => $usuarioDocente->dni,
            'id_perfil' => $perfilDocente->iduserProfile,
            'nombre' => trim($perfilDocente->nombre),
            'celular' => $perfilDocente->num_celualr ?? 'Sin número',
            'correo' => $perfilDocente->correo ?? 'Sin correo'
        ];
    }

        public function agregarDocenteAlProyecto()
    {
        if (!$this->docenteEncontrado) return;
        
        // ✅ ACTUALIZADO: Ahora permite el rol 3 (Informante)
        $this->validate(['id_rol_proyecto' => 'required|in:1,2,3']);

        if (DB::connection('mysql_documentario')->table('autoridades_proyecto')
            ->where('id_proyecto', $this->proyectoIdSeleccionado)
            ->where('id_docente', $this->docenteEncontrado['id_users'])
            ->where('id_rol_proyecto', $this->id_rol_proyecto)
            ->where('estado_asignado', 1)->exists()) {
            session()->flash('error_docente', 'Este docente ya está asignado con este rol.');
            return;
        }

        if ($this->id_rol_proyecto == 1) {
            if (DB::connection('mysql_documentario')->table('autoridades_proyecto')
                ->where('id_proyecto', $this->proyectoIdSeleccionado)
                ->where('id_rol_proyecto', 1)->where('estado_asignado', 1)->exists()) {
                session()->flash('error_docente', 'Ya existe un Asesor activo.');
                return;
            }
        }

        // ✅ NUEVO: Limitar a exactamente 2 Informantes (Rol 3)
        if ($this->id_rol_proyecto == 3) {
            $countInformantes = DB::connection('mysql_documentario')->table('autoridades_proyecto')
                ->where('id_proyecto', $this->proyectoIdSeleccionado)
                ->where('id_rol_proyecto', 3)
                ->where('estado_asignado', 1)
                ->count();
            
            if ($countInformantes >= 2) {
                session()->flash('error_docente', 'Este proyecto ya cuenta con los 2 Lectores Informantes máximos permitidos.');
                return;
            }
        }

        DB::connection('mysql_documentario')->table('autoridades_proyecto')->insert([
            'id_proyecto' => $this->proyectoIdSeleccionado,
            'id_docente' => $this->docenteEncontrado['id_users'],
            'id_rol_proyecto' => (int)$this->id_rol_proyecto,
            'estado_asignado' => 1,
            'fecha_asignacion' => now()->toDateString()
        ]);

        $this->reset(['searchDocenteDni', 'docenteEncontrado', 'id_rol_proyecto']);
        session()->flash('success_docente', 'Autoridad agregada con éxito.');
        $this->gestionarProyecto($this->proyectoIdSeleccionado);
    }

    public function darDeBajaAutoridad($id_autoridades_proyecto, $motivo = 'Reemplazo o cambio')
    {
        DB::connection('mysql_documentario')->table('autoridades_proyecto')
            ->where('id_autoridades_proyecto', $id_autoridades_proyecto)
            ->update(['estado_asignado' => 0, 'fecha_fin' => now()->toDateString(), 'motivo_cambio' => $motivo]);
        
        session()->flash('success_docente', 'Autoridad dada de baja.');
        $this->gestionarProyecto($this->proyectoIdSeleccionado); // Recargar datos
    }

         public function gestionarProyecto($id_proyecto)
    {
        $this->proyectoIdSeleccionado = $id_proyecto;
        
        $this->proyectoSeleccionado = DB::connection('mysql_documentario')
            ->table('proyecto_investigacion as pi')
            ->leftJoin('tipo_tramite as tt', 'pi.tipo_tramite', '=', 'tt.id_tipo_tramite')
            ->leftJoin('lineas_investigacion as li', 'pi.id_linea_investigacion', '=', 'li.id')
            ->select(
                'pi.*', 
                'tt.nombre_tramite as nombre_tramite_texto', 
                'li.nombre as nombre_linea_investigacion'
            )
            ->where('pi.id_proyecto', $id_proyecto)
            ->first();

        $this->archivosSgd = [];
        $this->puedeRecepcionar = false;

        if ($this->proyectoSeleccionado && $this->proyectoSeleccionado->iddocumentos_vinculado) {
            $originalDocId = $this->proyectoSeleccionado->iddocumentos_vinculado;
            $miDependencia = session('dependencia_id');
            $chainIds = [$originalDocId];
            $currentId = $originalDocId;
            
            for ($i = 0; $i < 5; $i++) {
                $nextDoc = DB::connection('mysql_documentario')->table('documentos')
                    ->where('iddocumento_referencia', $currentId)->orderBy('iddocumentos', 'desc')->first();
                if ($nextDoc) {
                    $chainIds[] = $nextDoc->iddocumentos;
                    $currentId = $nextDoc->iddocumentos;
                } else { break; }
            }

            $movimientoActivo = DB::connection('mysql_documentario')->table('movimiento')
                ->whereIn('iddocumentos', $chainIds)
                ->where('iddependencias_receptor', $miDependencia)
                ->where('idestado', 1)
                ->orderBy('idmovimiento', 'desc')->first();

            $this->puedeRecepcionar = $movimientoActivo ? true : false;
            $docIdParaArchivos = $movimientoActivo ? $movimientoActivo->iddocumentos : $originalDocId;

            $this->archivosSgd = DB::connection('mysql_documentario')
                ->table('documenpdf as dp')
                ->join('documentos as d', 'dp.iddocumentos', '=', 'd.iddocumentos')
                ->where('dp.iddocumentos', $docIdParaArchivos)
                ->select('dp.iddocumenpdf as id_archivo', 'dp.nombre_del_documento', 'dp.token_pdf', 'd.recomendacion', 'd.numero_de_exp as exp')
                ->get();
        }

        $this->ultimaObservacion = DB::connection('mysql_documentario')
            ->table('observaciones_proyecto')
            ->where('id_proyecto', $id_proyecto)
            ->orderBy('id', 'desc')->first();

        // Cargar alumnos y autoridades
        $this->alumnosProyectoActual = DB::connection('mysql_documentario')
            ->table('alumno_proyecto as ap')->where('ap.id_proyecto', $this->proyectoIdSeleccionado)->get();

        foreach ($this->alumnosProyectoActual as $ap) {
            $datosPostulante = DB::connection('mysql')->table('postulante')
                ->select(DB::raw("CONCAT(apellidos_pater_postulante, ' ', apellidos_mater_postulante, ', ', nombres_postulante) as nombre_completo"))
                ->where('idpostulante', $ap->id_alumno)->first();
            $ap->nombre_completo = $datosPostulante ? $datosPostulante->nombre_completo : 'Datos no localizados';
        }

        $this->autoridadesProyectoActual = DB::connection('mysql_documentario')
            ->table('autoridades_proyecto as aut')
            ->where('aut.id_proyecto', $this->proyectoIdSeleccionado)
            ->orderBy('aut.estado_asignado', 'desc')->orderBy('aut.id_rol_proyecto', 'asc')->get();

        foreach ($this->autoridadesProyectoActual as $aut) {
            $perfil = DB::connection('mysql_segunda')->table('userprofile')
                ->select('nombre', 'num_celualr', 'correo')->where('id_users', $aut->id_docente)->first();
            $aut->nombre_completo = $perfil ? $perfil->nombre : 'Docente sin Datos';
            $aut->celular = $perfil ? $perfil->num_celualr : '-';
            $aut->correo = $perfil ? $perfil->correo : '-';
        }

        // Preparar datos para la resolución
        if ($this->proyectoSeleccionado && $this->proyectoSeleccionado->iddocumentos_vinculado) {
            $docVinculado = DB::connection('mysql_documentario')->table('documentos')
                ->where('iddocumentos', $this->proyectoSeleccionado->iddocumentos_vinculado)->first();
            if ($docVinculado) {
                $this->numExpediente = $docVinculado->numero_de_exp ?: 'S/N';
                $this->fechaExpediente = $docVinculado->fecha_ingreso ? \Carbon\Carbon::parse($docVinculado->fecha_ingreso)->format('d \d\e F \d\e Y') : 'fecha pendiente';
                $this->cantidadFolios = $docVinculado->folio ?: '0';
            }
        }

        $this->listaAlumnosFormateada = '';
        $contador = 1;
        foreach ($this->alumnosProyectoActual as $ap) {
            $this->listaAlumnosFormateada .= $contador . ". " . $ap->nombre_completo . "\n";
            $contador++;
        }

        $asesor = collect($this->autoridadesProyectoActual)->firstWhere('id_rol_proyecto', 1);
        if ($asesor) {
            $this->nombreAsesorFormateado = $asesor->nombre_completo; 
        }

        // ✅ ✅ ✅ LÓGICA CORREGIDA Y SIMPLE SEGÚN TU FLUJO REAL ✅ ✅ ✅
        $idDocOriginal = $this->proyectoSeleccionado->iddocumentos_resolucion ?? null;
        $idDocParaDescargar = $idDocOriginal; // Por defecto, usamos el original
        $estadoResolucion = 0;

        if ($idDocOriginal) {
            // 1. Verificamos el estado del documento que nosotros enviamos (ej: ID 12)
            $movOriginal = DB::connection('mysql_documentario')
                ->table('movimiento')
                ->where('iddocumentos', $idDocOriginal)
                ->orderBy('idmovimiento', 'desc')
                ->first();
            
            if ($movOriginal) {
                $estadoResolucion = $movOriginal->idestado;
            }

            // 2. Si el original YA está en estado 3 o 4 (Firmado/Finalizado), buscamos el documento que lo referencia
            if (in_array($estadoResolucion, [3, 4])) {
                $docFirmadoPorDirector = DB::connection('mysql_documentario')
                    ->table('documentos')
                    ->where('iddocumento_referencia', $idDocOriginal)
                    ->orderBy('iddocumentos', 'desc') // Tomamos el más reciente (ej: ID 13, 25, etc.)
                    ->first();
                
                // Si encontramos el documento firmado por el director, ¡ese es el que usamos para descargar!
                if ($docFirmadoPorDirector) {
                    $idDocParaDescargar = $docFirmadoPorDirector->iddocumentos;
                }
            }
        }

        // Inyectamos estos valores en el objeto para la vista
        $this->proyectoSeleccionado->estado_resolucion = $estadoResolucion;
        $this->proyectoSeleccionado->id_doc_para_descargar = $idDocParaDescargar;

          // ✅ ✅ ✅ LÓGICA PARA EL INFORME DE INFORMANTES (ACTUALIZADA) ✅ ✅ ✅
        $idDocInformeOriginal = $this->proyectoSeleccionado->iddocumentos_informe_informantes ?? null;
        $this->id_doc_informe_informantes_para_descargar = $idDocInformeOriginal;
        $this->estado_informe_informantes = 0;
        $this->puedeRecepcionarInforme = false;

        if ($idDocInformeOriginal) {
            // 1. Verificamos si hay un movimiento pendiente DIRIGIDO A NUESTRA DEPENDENCIA
            $movInforme = DB::connection('mysql_documentario')
                ->table('movimiento')
                ->where('iddocumentos', $idDocInformeOriginal)
                ->where('iddependencias_receptor', session('dependencia_id')) // Solo si viene a nosotros
                ->orderBy('idmovimiento', 'desc')
                ->first();
            
            if ($movInforme) {
                $this->estado_informe_informantes = $movInforme->idestado;
                
                // Si está en estado 1, mostramos el botón de recepcionar
                if ($movInforme->idestado == 1) {
                    $this->puedeRecepcionarInforme = true;
                }
            }

            // 2. Si ya está recepcionado (2) o finalizado (3, 4), preparamos la descarga
            if (in_array($this->estado_informe_informantes, [2, 3, 4])) {
                // Buscamos si hay un documento hijo (por si el SGD lo genera al atender)
                $docInformeFirmado = DB::connection('mysql_documentario')
                    ->table('documentos')
                    ->where('iddocumento_referencia', $idDocInformeOriginal)
                    ->orderBy('iddocumentos', 'desc')
                    ->first();
                
                if ($docInformeFirmado) {
                    $this->id_doc_informe_informantes_para_descargar = $docInformeFirmado->iddocumentos;
                } else {
                    // Si no hay hijo, usamos el original (que ya tiene el PDF que subió el docente)
                    $this->id_doc_informe_informantes_para_descargar = $idDocInformeOriginal;
                }
            }
        }

          // ✅ ✅ ✅ INDICADOR: ¿EL PROYECTO CUMPLE CON TODO? ✅ ✅ ✅
        $this->proyectoCumpleConTodo = (
            (int)$this->proyectoSeleccionado->estado === 4 &&
            !empty($this->proyectoSeleccionado->iddocumentos_vinculado) &&
            !empty($this->proyectoSeleccionado->iddocumentos_resolucion) &&
            !empty($this->proyectoSeleccionado->iddocumentos_informe_informantes)
        );

                // ✅ Cargar datos de Turnitin si existen
        $this->porcentaje_similitud = $this->proyectoSeleccionado->porcentaje_similitud ?? '';

        $this->vistaActual = 'gestionar';
        $this->reset(['searchDni', 'alumnoEncontrado', 'searchError', 'searchDocenteDni', 'docenteEncontrado', 'id_rol_proyecto', 'searchDocenteError']);
    }

    public function volverALaBandeja()
    {
        $this->vistaActual = 'bandeja';
        $this->proyectoIdSeleccionado = null;
        $this->proyectoSeleccionado = null;
    }

    public function abrirModalObservacion($id_proyecto)
    {
        $this->proyectoIdParaObservar = $id_proyecto;
        $this->observacionTexto = '';
        $this->dispatch('abrir-modal-observacion'); 
    }

    public function guardarObservacion()
    {
        $this->validate([
            'observacionTexto' => 'required|string|min:10|max:1000',
            'proyectoIdParaObservar' => 'required|integer|exists:mysql_documentario.proyecto_investigacion,id_proyecto'
        ]);

        try {
            DB::connection('mysql_documentario')->beginTransaction();
            DB::connection('mysql_documentario')->table('observaciones_proyecto')->insert([
                'id_proyecto' => $this->proyectoIdParaObservar,
                'id_user_admin' => Auth::id(),
                'descripcion_observacion' => trim($this->observacionTexto),
                'respuesta_alumno' => null,
                'fecha_observacion' => now(),
                'estado' => 'pendiente_subsanacion'
            ]);

            DB::connection('mysql_documentario')->table('proyecto_investigacion')
                ->where('id_proyecto', $this->proyectoIdParaObservar)->update(['estado' => 5]);

            DB::connection('mysql_documentario')->commit();
            $this->observacionTexto = '';
            $this->proyectoIdParaObservar = null;
            $this->dispatch('cerrar-modal-observacion');
            $this->volverALaBandeja();
            session()->flash('success_docente', 'Observación registrada. Proyecto marcado para subsanación.');
        } catch (\Exception $e) {
            DB::connection('mysql_documentario')->rollBack();
            session()->flash('error_global', 'Error: ' . $e->getMessage());
        }
    }

    public function recepcionarYRegistrar($id_proyecto)
    {
        $proyecto = DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('id_proyecto', $id_proyecto)->first();
        if (!$proyecto || !$proyecto->iddocumentos_vinculado) {
            session()->flash('error_global', 'Este proyecto no tiene un documento vinculado.');
            return;
        }
        if ($proyecto->estado >= 1) {
            session()->flash('error_global', 'Este proyecto ya fue recepcionado.');
            return;
        }

        $originalDocId = $proyecto->iddocumentos_vinculado;
        $idDependenciaActual = session('dependencia_id');

        try {
            DB::connection('mysql_documentario')->beginTransaction();
            $chainIds = [$originalDocId];
            $currentId = $originalDocId;
            for ($i = 0; $i < 10; $i++) {
                $nextDoc = DB::connection('mysql_documentario')->table('documentos')->where('iddocumento_referencia', $currentId)->orderBy('iddocumentos', 'desc')->first();
                if ($nextDoc) { $chainIds[] = $nextDoc->iddocumentos; $currentId = $nextDoc->iddocumentos; } else { break; }
            }

            $movimiento = DB::connection('mysql_documentario')->table('movimiento')
                ->whereIn('iddocumentos', $chainIds)
                ->where('iddependencias_receptor', $idDependenciaActual)
                ->where('idestado', 1)->orderBy('idmovimiento', 'desc')->first();

            if (!$movimiento) {
                DB::connection('mysql_documentario')->rollBack();
                session()->flash('error_global', 'No se encontró movimiento pendiente (estado 1) en su dependencia.');
                return;
            }

            $fechaHoraActual = now();
            $userId = Auth::id();
            $documentoActivoId = $movimiento->iddocumentos;

            DB::connection('mysql_documentario')->table('movimiento')->where('idmovimiento', $movimiento->idmovimiento)->update([
                'idestado' => 2, 'id_user_recep_docu' => $userId, 'fecha_de_recepcion' => $fechaHoraActual
            ]);

            DB::connection('mysql_documentario')->table('documentos')->where('iddocumentos', $documentoActivoId)->update(['estado_actu' => 2]);
            DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('id_proyecto', $id_proyecto)->update(['estado' => 1]);

            DB::connection('mysql_documentario')->commit();
            session()->flash('success_docente', 'Documento recepcionado y proyecto registrado.');
            $this->gestionarProyecto($id_proyecto);
        } catch (\Throwable $th) {
            DB::connection('mysql_documentario')->rollBack();
            session()->flash('error_global', 'Error: ' . $th->getMessage());
        }
    }
    public function recepcionarInformeInformantes($id_proyecto)
    {
        $proyecto = DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('id_proyecto', $id_proyecto)->first();
        
        if (!$proyecto || !$proyecto->iddocumentos_informe_informantes) {
            session()->flash('error_global', 'Este proyecto no tiene un informe de informantes vinculado.');
            return;
        }

        $idDocInforme = $proyecto->iddocumentos_informe_informantes;
        $idDependenciaActual = session('dependencia_id');

        try {
            DB::connection('mysql_documentario')->beginTransaction();

            // Buscar el movimiento pendiente dirigido a nuestra dependencia
            $movimiento = DB::connection('mysql_documentario')->table('movimiento')
                ->where('iddocumentos', $idDocInforme)
                ->where('iddependencias_receptor', $idDependenciaActual)
                ->where('idestado', 1)
                ->orderBy('idmovimiento', 'desc')
                ->first();

            if (!$movimiento) {
                DB::connection('mysql_documentario')->rollBack();
                session()->flash('error_global', 'No se encontró un movimiento pendiente de recepción para este informe.');
                return;
            }

            $fechaHoraActual = now();
            $userId = Auth::id();

            // 1. Actualizar el movimiento a estado 2 (Recepcionado)
            DB::connection('mysql_documentario')->table('movimiento')->where('idmovimiento', $movimiento->idmovimiento)->update([
                'idestado' => 2, 
                'id_user_recep_docu' => $userId,
                'fecha_de_recepcion' => $fechaHoraActual
            ]);

            // 2. Actualizar el documento a estado 3 (Finalizado/Atendido), ya que el trámite termina aquí
            DB::connection('mysql_documentario')->table('documentos')->where('iddocumentos', $idDocInforme)->update([
                'estado_actu' => 3 
            ]);

            // 3. (OPCIONAL) Si deseas que el proyecto avance de estado automáticamente al recibir el informe, descomenta la siguiente línea:
            // DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('id_proyecto', $id_proyecto)->update(['estado' => 3]);

            DB::connection('mysql_documentario')->commit();
            
            session()->flash('success_docente', '✅ Informe de informantes recepcionado exitosamente.');
            $this->gestionarProyecto($id_proyecto); // Recargar para ocultar el botón y mostrar el de descarga
            
        } catch (\Throwable $th) {
            DB::connection('mysql_documentario')->rollBack();
            session()->flash('error_global', 'Error al recepcionar el informe: ' . $th->getMessage());
        }
    }


            public function abrirModalTurnitin($id_proyecto)
    {
        $this->proyectoIdSeleccionado = $id_proyecto;
        
        $proyecto = DB::connection('mysql_documentario')
            ->table('proyecto_investigacion')
            ->where('id_proyecto', $id_proyecto)
            ->first();
        
        if ($proyecto) {
            $this->porcentaje_similitud = $proyecto->porcentaje_similitud ?? '';
            $this->numero_reporte_turnitin = $proyecto->numero_reporte_turnitin ?? ''; // ✅ Agregado
        }
        
        $this->showModalTurnitin = true;
    }

       public function guardarTurnitin()
    {
        $this->validate([
            'porcentaje_similitud' => 'required|numeric|min:0|max:100',
            'numero_reporte_turnitin' => 'nullable|string|max:100', // ✅ Agregado
            'archivo_reporte_turnitin' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        try {
            DB::connection('mysql_documentario')->beginTransaction();

            $dataUpdate = [
                'porcentaje_similitud' => $this->porcentaje_similitud,
                'numero_reporte_turnitin' => $this->numero_reporte_turnitin, // ✅ Agregado
            ];

            if ($this->archivo_reporte_turnitin) {
                $nombreArchivo = time() . '_Turnitin_Report_' . $this->proyectoIdSeleccionado . '.pdf';
                $destino = public_path('documentos/documentos_director_pdf');
                
                if (!is_dir($destino)) { mkdir($destino, 0777, true); }

                $contenido = file_get_contents($this->archivo_reporte_turnitin->getRealPath());
                file_put_contents($destino . DIRECTORY_SEPARATOR . $nombreArchivo, $contenido);

                $dataUpdate['archivo_reporte_turnitin'] = $nombreArchivo;
            }

            DB::connection('mysql_documentario')
                ->table('proyecto_investigacion')
                ->where('id_proyecto', $this->proyectoIdSeleccionado)
                ->update($dataUpdate);

            DB::connection('mysql_documentario')->commit();
            
            $this->showModalTurnitin = false;
            $this->archivo_reporte_turnitin = null;
            session()->flash('success_docente', '✅ Reporte de Turnitin guardado exitosamente.');
            $this->gestionarProyecto($this->proyectoIdSeleccionado);

        } catch (\Exception $e) {
            DB::connection('mysql_documentario')->rollBack();
            session()->flash('error_global', '❌ Error al guardar Turnitin: ' . $e->getMessage());
        }
    }

        public function generarReporteTurnitinWord($id_proyecto)
    {
        // ✅ ELIMINAMOS $this->gestionarProyecto() para NO sobrescribir el porcentaje que el usuario acaba de escribir
        
        // Por seguridad, si por alguna razón no está cargado, lo cargamos sin pisar el formulario:
        if (!$this->proyectoSeleccionado || $this->proyectoSeleccionado->id_proyecto != $id_proyecto) {
            $this->proyectoSeleccionado = DB::connection('mysql_documentario')
                ->table('proyecto_investigacion as pi')
                ->leftJoin('tipo_tramite as tt', 'pi.tipo_tramite', '=', 'tt.id_tipo_tramite')
                ->select('pi.*', 'tt.nombre_tramite as nombre_tramite_texto')
                ->where('pi.id_proyecto', $id_proyecto)
                ->first();
                
            $this->alumnosProyectoActual = DB::connection('mysql_documentario')
                ->table('alumno_proyecto as ap')->where('ap.id_proyecto', $id_proyecto)->get();
                
            foreach ($this->alumnosProyectoActual as $ap) {
                $datosPostulante = DB::connection('mysql')->table('postulante')
                    ->select(DB::raw("CONCAT(apellidos_pater_postulante, ' ', apellidos_mater_postulante, ', ', nombres_postulante) as nombre_completo"))
                    ->where('idpostulante', $ap->id_alumno)->first();
                $ap->nombre_completo = $datosPostulante ? $datosPostulante->nombre_completo : 'Datos no localizados';
            }
        }

        if (!$this->proyectoSeleccionado) {
            session()->flash('error_global', 'Proyecto no encontrado.');
            return;
        }

        // ✅ Ahora SÍ validará el porcentaje que el usuario escribió en el input
        if (empty($this->porcentaje_similitud)) {
            session()->flash('error_global', 'Primero debe ingresar el porcentaje de similitud en el formulario antes de generar el reporte.');
            return;
        }

        $rutaPlantilla = storage_path('app/templates/plantilla_informe_turnitin.docx');

        if (!file_exists($rutaPlantilla)) {
            session()->flash('error_global', 'No se encontró la plantilla en: ' . $rutaPlantilla);
            return;
        }

        try {
            $template = new TemplateProcessor($rutaPlantilla);

            // 1. Formatear lista de alumnos
            $listaAlumnos = '';
            $contador = 1;
            foreach ($this->alumnosProyectoActual as $ap) {
                $listaAlumnos .= $contador . ". " . strtoupper($ap->nombre_completo) . "\n";
                $contador++;
            }

            // 2. Obtener nombre de la carrera
            $nombreCarrera = $this->proyectoSeleccionado->id_carrera 
                ? DB::connection('mysql')->table('carreras')->where('idcarreras', $this->proyectoSeleccionado->id_carrera)->value('nombre_de_carrera') 
                : 'PROGRAMA DE ESTUDIOS';

            // 3. Formatear fecha
            setlocale(LC_TIME, 'es_ES.UTF-8');
            $dia = now()->format('d');
            $mes = ucfirst(strftime('%B', now()->timestamp));
            $anio = now()->format('Y');
            $fechaFormateada = "{$dia} de {$mes} del {$anio}";

            // 4. Número de reporte
            $numReporte = $this->numero_reporte_turnitin ?: '000-' . $anio . '-UI-EESPP "GBM" PASCO';

            // 5. Reemplazar variables en la plantilla
            $template->setValue('NUMERO_REPORTE', $numReporte);
            $template->setValue('TITULO_TESIS', strtoupper($this->proyectoSeleccionado->titulo_investigacion));
            $template->setValue('NOMBRES_ALUMNOS', $listaAlumnos);
            $template->setValue('PROGRAMA_ESTUDIOS', strtoupper($nombreCarrera));
            $template->setValue('INDICE_SIMILITUD', $this->porcentaje_similitud . '%');
            $template->setValue('FECHA_REPORTE', $fechaFormateada);

            // 6. Generar y descargar
            $nombreArchivo = 'Informe_Turnitin_' . $this->proyectoSeleccionado->id_proyecto . '_' . time() . '.docx';
            $tempFile = tempnam(sys_get_temp_dir(), 'turnitin_');
            $rutaFinalDescarga = $tempFile . '.docx';
            
            $template->saveAs($rutaFinalDescarga);

            return response()->download($rutaFinalDescarga, $nombreArchivo)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            session()->flash('error_global', 'Error al generar el reporte: ' . $e->getMessage());
        }
    }

         public function generarResolucionWord($id_proyecto)
    {
        // 1. Asegurarnos de tener los datos actualizados
        $this->gestionarProyecto($id_proyecto);

        if (!$this->proyectoSeleccionado) {
            session()->flash('error_global', 'Proyecto no encontrado.');
            return;
        }

        // 2. Definir la ruta de la plantilla
        $rutaPlantilla = storage_path('app/templates/plantilla_resolucion_aprobacion.docx');

        if (!file_exists($rutaPlantilla)) {
            session()->flash('error_global', 'No se encontró la plantilla en: ' . $rutaPlantilla);
            return;
        }

        try {
            // 3. Cargar la plantilla
            $template = new TemplateProcessor($rutaPlantilla);

            // 4. Determinar el texto según el tipo de trámite
            $tipoTramiteTexto = ($this->proyectoSeleccionado->tipo_tramite == 1) ? 'Proyecto de Trabajo de Investigación' : 'Proyecto de Tesis';
            $gradoAcademico = ($this->proyectoSeleccionado->tipo_tramite == 1) ? 'Grado de Bachiller en Educación' : 'Título de Licenciado en Educación Inicial';

            // 5. Fecha actual formateada
            setlocale(LC_TIME, 'es_ES.UTF-8');
            $dia = now()->format('d');
            $mes = ucfirst(strftime('%B', now()->timestamp));
            $anio = now()->format('Y');

            // ✅ 6. REEMPLAZAR TODAS LAS VARIABLES EN EL WORD
            $template->setValue('NUMERO_RESOLUCION', '___-2026-JUI/DG/EESPP "GBM"-CP');
            $template->setValue('DIA', $dia);
            $template->setValue('MES', $mes);
            $template->setValue('ANIO', $anio);
            
            $template->setValue('NUM_EXPEDIENTE', $this->numExpediente);
            $template->setValue('FECHA_EXPEDIENTE', $this->fechaExpediente);
            $template->setValue('CANTIDAD_FOLIOS', $this->cantidadFolios);
            
            $template->setValue('TIPO_TRAMITE_TEXTO', $tipoTramiteTexto);
            $template->setValue('TITULO_INVESTIGACION', strtoupper($this->proyectoSeleccionado->titulo_investigacion));
            $template->setValue('GRADO_ACADEMICO', $gradoAcademico);
            $template->setValue('LISTA_ALUMNOS', $this->listaAlumnosFormateada);
            $template->setValue('NOMBRE_ASESOR', strtoupper($this->nombreAsesorFormateado));

            // ✅ 7. GENERAR EL ARCHIVO Y FORZAR DESCARGA (LÓGICA INFALIBLE)
            $nombreArchivo = 'Resolucion_' . $this->proyectoSeleccionado->id_proyecto . '_' . time() . '.docx';
            
            // Creamos un archivo temporal en el servidor
            $tempFile = tempnam(sys_get_temp_dir(), 'resolucion_');
            $rutaFinalDescarga = $tempFile . '.docx';
            
            // Guardamos el Word procesado en ese archivo temporal
            $template->saveAs($rutaFinalDescarga);

            // Forzamos la descarga directamente y borramos el archivo temporal después
            return response()->download($rutaFinalDescarga, $nombreArchivo)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            session()->flash('error_global', 'Error al generar la resolución: ' . $e->getMessage());
        }
    }

        /**
     * 1. Genera el Word y abre el modal dedicado
     */
        public function prepararEnvioResolucion($id_proyecto)
    {
        $this->gestionarProyecto($id_proyecto);
        if (!$this->proyectoSeleccionado) return;

        // 1. Generar Word (tu lógica que ya funciona)
        $rutaPlantilla = storage_path('app/templates/plantilla_resolucion_aprobacion.docx');
        if (!file_exists($rutaPlantilla)) {
            session()->flash('error_global', 'No se encontró la plantilla.');
            return;
        }

        $template = new \PhpOffice\PhpWord\TemplateProcessor($rutaPlantilla);
        $tipoTramiteTexto = ($this->proyectoSeleccionado->tipo_tramite == 1) ? 'Proyecto de Trabajo de Investigación' : 'Proyecto de Tesis';
        $gradoAcademico = ($this->proyectoSeleccionado->tipo_tramite == 1) ? 'Grado de Bachiller en Educación' : 'Título de Licenciado en Educación Inicial';
        
        setlocale(LC_TIME, 'es_ES.UTF-8');
        $template->setValue('NUMERO_RESOLUCION', '___-2026-JUI/DG/EESPP "GBM"-CP');
        $template->setValue('DIA', now()->format('d'));
        $template->setValue('MES', ucfirst(strftime('%B', now()->timestamp)));
        $template->setValue('ANIO', now()->format('Y'));
        $template->setValue('NUM_EXPEDIENTE', $this->numExpediente);
        $template->setValue('FECHA_EXPEDIENTE', $this->fechaExpediente);
        $template->setValue('CANTIDAD_FOLIOS', $this->cantidadFolios);
        $template->setValue('TIPO_TRAMITE_TEXTO', $tipoTramiteTexto);
        $template->setValue('TITULO_INVESTIGACION', strtoupper($this->proyectoSeleccionado->titulo_investigacion));
        $template->setValue('GRADO_ACADEMICO', $gradoAcademico);
        $template->setValue('LISTA_ALUMNOS', $this->listaAlumnosFormateada);
        $template->setValue('NOMBRE_ASESOR', strtoupper($this->nombreAsesorFormateado));

        $nombreArchivo = 'Resolucion_Previa_' . $this->proyectoSeleccionado->id_proyecto . '.docx';
        $rutaPublica = public_path('temp_resoluciones/' . $nombreArchivo);
        if (!is_dir(public_path('temp_resoluciones'))) mkdir(public_path('temp_resoluciones'), 0777, true);
        $template->saveAs($rutaPublica);

        // 2. Preparar datos para el modal
        $this->id_proyecto_envio = $this->proyectoSeleccionado->id_proyecto;
        $this->asunto_prellenado = "Remito Proyecto de Resolución Directoral para su aprobación - " . strtoupper($this->proyectoSeleccionado->titulo_investigacion);
        $this->url_word_generado = asset('temp_resoluciones/' . $nombreArchivo);

        // ✅ 3. Cargar opciones válidas de "para_su" para evitar errores de validación
        $this->detalle_tramite_opciones = DB::connection('mysql_documentario')
            ->table('detalle_tramite')
            ->select('iddetalle_tramite', 'nombre_detalle_tramite')
            ->get();

        // Buscar un valor por defecto válido (ej: "Firma" o "Conocimiento")
        $defaultParaSu = $this->detalle_tramite_opciones->firstWhere('nombre_detalle_tramite', 'like', '%firma%') 
                       ?? $this->detalle_tramite_opciones->firstWhere('nombre_detalle_tramite', 'like', '%conocimiento%')
                       ?? $this->detalle_tramite_opciones->first();
        
        $this->para_su_resolucion = $defaultParaSu ? $defaultParaSu->iddetalle_tramite : 1;

        // 4. Abrir modal
        $this->showModalEnvioResolucion = true;
    }

    /**
     * 2. Procesa el envío real al crear el documento en el SGD
     */
                  public function enviarResolucionAlDirector()
    {
        // 1. Validación estricta
        $this->validate([
            'archivo_resolucion_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        // 2. Validación de restricciones del sistema (Jefes/Asistentes)
        $es_jefe_o_usuario = 0;
        $esAsistente = DB::connection('mysql_documentario')->table('dependencia_user')
            ->where('user_id', Auth::id())
            ->where('dependencia_id', session('dependencia_id'))
            ->where('tipo_usuario', 1)
            ->where('estado', 1)
            ->exists();

        if ($esAsistente) {
            $jefeDioPermiso = DB::connection('mysql_documentario')->table('dependencia_user')
                ->where('dependencia_id', session('dependencia_id'))
                ->where('tipo_usuario', 2)
                ->where('dar_permiso', 1)
                ->where('estado', 1)
                ->exists();

            if (!$jefeDioPermiso) {
                session()->flash('error_global', '🚫 Acción denegada: El Jefe del Área no ha habilitado el permiso.');
                $this->showModalEnvioResolucion = false;
                return;
            } else {
                $es_jefe_o_usuario = 1;
                $idJefe = DB::connection('mysql_documentario')
                    ->table('dependencia_user')
                    ->where('dependencia_id', session('dependencia_id'))
                    ->where('tipo_usuario', 2)
                    ->where('estado', 1)
                    ->value('user_id');
            }
        }

        // ⚠️ AJUSTA ESTOS IDs CON LOS DE TU BASE DE DATOS:
        $idTipoDocumento = 2; // ID de "Oficio" o "Resolución"
        $idDependenciaDireccion = 7; // ID de "Dirección General" (ajustado según tu mensaje)
        $emisor_id = session('dependencia_id');
        $fecha_actual = now()->format('Y-m-d H:i:s');
        
        $usuario_id_sistema = ($es_jefe_o_usuario == 1) ? $idJefe : Auth::id();

        // 3. Calcular el correlativo
        $ultimoNumero = DB::connection('mysql_documentario')
            ->table('documentos')
            ->where('idtipo_documento', $idTipoDocumento)
            ->where('emisor', $emisor_id)
            ->max('numero_de_exp');
        
        $nuevoNumeroExp = $ultimoNumero ? (int)$ultimoNumero + 1 : 1;

        try {
            DB::connection('mysql_documentario')->beginTransaction();

            // 4. Insertar en `documentos`
            $iddocumento = DB::connection('mysql_documentario')->table('documentos')->insertGetId([
                'numero_de_exp'      => $nuevoNumeroExp,
                'fecha_ingreso'      => $fecha_actual,
                'asunto'             => $this->asunto_prellenado,
                'folio'              => $this->folio_resolucion,
                'idtipo_documento'   => $idTipoDocumento,
                'emisor'             => $emisor_id,
                'id_user'            => $usuario_id_sistema,
                'iddetalle_tramite'  => $this->para_su_resolucion,
                'recomendacion'      => 'Se adjunta el proyecto de resolución generado para su revisión y firma por el Director.',
                'estado_actu'        => 1,
                'est_firma'          => 1 
            ]);

            // 5. Validar jefe en dependencia receptora
            $jefes_count = DB::connection('mysql_documentario')->table('dependencia_user')
                ->where('dependencia_id', $idDependenciaDireccion)
                ->where('tipo_usuario', 2)
                ->where('estado', 1)
                ->count();

            if ($jefes_count === 0 || $jefes_count > 1) {
                DB::connection('mysql_documentario')->rollBack();
                session()->flash('error_global', '🚫 Error: La dependencia receptora no tiene exactamente un jefe activo.');
                $this->showModalEnvioResolucion = false;
                return;
            }

            $id_user_receptor = DB::connection('mysql_documentario')->table('dependencia_user')
                ->where('dependencia_id', $idDependenciaDireccion)
                ->where('tipo_usuario', 2)
                ->where('estado', 1)
                ->value('user_id');

            // 6. Crear el movimiento
            DB::connection('mysql_documentario')->table('movimiento')->insert([
                'iddocumentos'            => $iddocumento,
                'iddependencias_emior'    => $emisor_id,
                'iddependencias_receptor' => $idDependenciaDireccion,
                'id_user_receptor'        => $id_user_receptor,
                'fecha_de_envio'          => $fecha_actual,
                'idestado'                => 1
            ]);

            // 7. Guardar el PDF 
               // 7. ✅ Guardar el PDF (Método 100% seguro en Windows usando storeAs)
            if ($this->archivo_resolucion_pdf) {
                // Generamos el nombre único
                $nombreArchivoPdf = time() . '_' . $this->archivo_resolucion_pdf->getClientOriginalName();
                
                // storeAs maneja automáticamente las rutas, los slashes (/ vs \) y los permisos en Windows
                $this->archivo_resolucion_pdf->storeAs(
                    'documentos/documentos_director_pdf', // Carpeta dentro del disco 'public'
                    $nombreArchivoPdf,                    // Nombre del archivo
                    'public'                              // Usamos el disco 'public' de Laravel
                );

                // Guardamos el registro en la base de datos
                DB::connection('mysql_documentario')->table('documenpdf')->insert([
                    'nombre_del_documento' => $nombreArchivoPdf,
                    'fecha_subida'         => now(),
                    'iddocumentos'         => $iddocumento,
                    'token_pdf'            => \Illuminate\Support\Str::uuid(),
                    'tipo_pdf'             => 1,
                    'usuario_id'           => $usuario_id_sistema
                ]);
            }

            // 8. Vincular este documento al proyecto
            DB::connection('mysql_documentario')
                ->table('proyecto_investigacion')
                ->where('id_proyecto', $this->id_proyecto_envio)
                ->update([
                    'iddocumentos_resolucion' => $iddocumento
                ]);

            DB::connection('mysql_documentario')->commit();

            // Limpiar y cerrar
            $this->showModalEnvioResolucion = false;
            $this->archivo_resolucion_pdf = null;
            $this->id_proyecto_envio = null;
            $this->folio_resolucion = 1;
            
            session()->flash('success_docente', '✅ Resolución enviada exitosamente a Dirección General.');
            $this->gestionarProyecto($this->proyectoIdSeleccionado);

        } catch (\Throwable $th) {
            DB::connection('mysql_documentario')->rollBack();
            
            // 🔍 DD #2: CAPTURAR EL ERROR EXACTO SI EL MOVE FALLA
            // dd(
            //     '❌ ERROR CAPTURADO EN EL CATCH',
            //     'Mensaje: ' . $th->getMessage(),
            //     'Archivo: ' . $th->getFile(),
            //     'Línea: ' . $th->getLine()
            // );
        }
    }

    public function render()
    {
        $proyectos = [];
        $carrerasDisponibles = DB::connection('mysql')->table('carreras')->select('idcarreras', 'nombre_de_carrera')->orderBy('nombre_de_carrera', 'asc')->get();
        $lineasInvestigacion = DB::connection('mysql_documentario')->table('lineas_investigacion')->where('activo', 1)->orderBy('nombre', 'asc')->get();

        if ($this->vistaActual === 'bandeja') {
            $query = DB::connection('mysql_documentario')->table('proyecto_investigacion as pi')
                ->leftJoin('tipo_tramite as tt', 'pi.tipo_tramite', '=', 'tt.id_tipo_tramite')
                ->leftJoin('lineas_investigacion as li', 'pi.id_linea_investigacion', '=', 'li.id')
                ->whereNotNull('pi.iddocumentos_vinculado')
                ->select('pi.id_proyecto', 'pi.titulo_investigacion', 'pi.tipo_tramite', 'tt.nombre_tramite as nombre_tramite_texto', 'pi.id_carrera', 'pi.estado', 'pi.iddocumentos_vinculado', 'pi.ruta_proyecto_pdf', 'li.nombre as nombre_linea_investigacion');

            if (!empty(trim($this->searchBandeja))) {
                $query->where('pi.titulo_investigacion', 'LIKE', '%' . trim($this->searchBandeja) . '%');
            }

            $proyectos = $query->orderBy('pi.id_proyecto', 'desc')->paginate(10);

            foreach ($proyectos as $proyecto) {
                $integrantesIds = DB::connection('mysql_documentario')->table('alumno_proyecto')->where('id_proyecto', $proyecto->id_proyecto)->pluck('id_alumno')->toArray();
                $nombresIntegrantes = [];
                if (count($integrantesIds) > 0) {
                    $nombresIntegrantes = DB::connection('mysql')->table('postulante')
                        ->select(DB::raw("CONCAT(apellidos_pater_postulante, ' ', apellidos_mater_postulante, ', ', nombres_postulante) as nombre_completo"))
                        ->whereIn('idpostulante', $integrantesIds)->pluck('nombre_completo')->toArray();
                }
                $proyecto->integrantes_lista = $nombresIntegrantes;
                $proyecto->nombre_carrera = $proyecto->id_carrera ? (DB::connection('mysql')->table('carreras')->where('idcarreras', $proyecto->id_carrera)->value('nombre_de_carrera') ?? 'Carrera no identificada') : 'Sin Carrera';

                $proyecto->estado_texto = match((int)$proyecto->estado) {
                    0 => 'PENDIENTE DE REVISIÓN', 1 => 'REGISTRADO', 2 => 'EN EVALUACIÓN',
                    3 => 'APTO SUSTENTACIÓN', 4 => 'APROBADO', 5 => 'OBSERVADO / SUBSANAR', default => 'DESCONOCIDO'
                };
            }
        }

        return view('livewire.asignar-proyecto', [
            'proyectos' => $proyectos,
            'alumnosProyectoActual' => $this->alumnosProyectoActual, // Usamos la propiedad de clase
            'autoridadesProyectoActual' => $this->autoridadesProyectoActual, // Usamos la propiedad de clase
            'carrerasDisponibles' => $carrerasDisponibles,
            'lineasInvestigacion' => $lineasInvestigacion
        ]);
    }
}