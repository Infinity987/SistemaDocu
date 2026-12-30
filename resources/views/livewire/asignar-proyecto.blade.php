<div>
    {{-- Alerta de Error Global --}}
    @if (session()->has('error_global'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error:</strong> {{ session('error_global') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($vistaActual === 'bandeja')
        <!-- =========================================================
             VISTA 1: BANDEJA PRINCIPAL DE PROYECTOS
             ========================================================= -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
                <h5 class="m-0 font-weight-bold text-primary">Bandeja de Proyectos de Investigación</h5>
                <button type="button" wire:click="abrirModalNuevoProyecto" class="btn btn-success btn-icon-split">
                    <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
                    <span class="text">Registrar Nuevo Proyecto</span>
                </button>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" wire:model.live="searchBandeja" class="form-control" placeholder="Buscar por título de investigación...">
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" width="100%" cellspacing="0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th style="width: 5%;">ID</th>
                                <th style="width: 35%;">Título de Investigación</th>
                                <th style="width: 15%;">Tipo de Trámite</th>
                                <th style="width: 20%;">Carrera Profesional</th>
                                <th style="width: 15%;">Integrantes</th>
                                <th style="width: 10%; text-align: center;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($proyectos as $proy)
                                <tr>
                                    <td>{{ $proy->id_proyecto }}</td>
                                    <td class="font-weight-bold text-dark">{{ $proy->titulo_investigacion }}</td>
                                    <td>
                                        <span class="badge {{ $proy->tipo_tramite == 2 ? 'badge-success' : 'badge-info' }}" style="font-size: 0.9rem; padding: 6px 12px;">
                                            {{ $proy->nombre_tramite_texto }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-dark d-block font-weight-bold" style="font-size: 0.85rem;">{{ $proy->nombre_carrera }}</small>
                                    </td>
                                    <td>
                                        @if(count($proy->integrantes_lista) > 0)
                                            <ul class="pl-3 mb-0" style="font-size: 0.85rem;">
                                                @foreach($proy->integrantes_lista as $nombreInt)
                                                    <li>{{ $nombreInt }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-danger font-italic" style="font-size: 0.85rem;">Sin integrantes agregados</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <button wire:click="gestionarProyecto({{ $proy->id_proyecto }})" class="btn btn-primary btn-circle btn-sm" title="Gestionar Alumnos y Autoridades">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No se encontraron proyectos registrados o que coincidan con la búsqueda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">{{ $proyectos->links() }}</div>
            </div>
        </div>

        <!-- MODAL: REGISTRAR NUEVO PROYECTO -->
        <div wire:ignore.self class="modal fade" id="modalNuevoProyecto" tabindex="-1" role="dialog" aria-labelledby="modalNuevoProyectoLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title font-weight-bold" id="modalNuevoProyectoLabel"><i class="fas fa-folder-plus mr-2"></i>Registrar Proyecto de Investigación</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <form wire:submit.prevent="guardarNuevoProyecto">
                        <div class="modal-body bg-light">
                            <div class="row">
                                <div class="col-md-6 form-group mb-3">
                                    <label class="font-weight-bold text-dark">1. Tipo de Trámite:</label>
                                    <select wire:model="tipo_tramite" class="form-control @error('tipo_tramite') is-invalid @enderror">
                                        <option value="">-- SELECCIONE EL TRÁMITE --</option>
                                        <option value="1">TRÁMITE DE BACHILLER</option>
                                        <option value="2">TRÁMITE DE TÍTULO PROFESIONAL</option>
                                    </select>
                                    @error('tipo_tramite') <span class="text-danger font-weight-bold mt-1 d-block" style="font-size: 0.9rem;">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label class="font-weight-bold text-dark">2. Carrera / Escuela Profesional:</label>
                                    <select wire:model="id_carrera" class="form-control @error('id_carrera') is-invalid @enderror">
                                        <option value="">-- SELECCIONE LA CARRERA --</option>
                                        @foreach ($carrerasDisponibles as $carr)
                                            <option value="{{ $carr->idcarreras }}">{{ $carr->nombre_de_carrera }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_carrera') <span class="text-danger font-weight-bold mt-1 d-block" style="font-size: 0.9rem;">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label class="font-weight-bold text-dark">3. Línea de Investigación:</label>
                                    <select wire:model="id_linea_investigacion" class="form-control @error('id_linea_investigacion') is-invalid @enderror">
                                        <option value="">-- SELECCIONE LA LÍNEA DE INVESTIGACIÓN --</option>
                                        @foreach ($lineasInvestigacion as $linea)
                                            <option value="{{ $linea->id }}">{{ $linea->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_linea_investigacion') <span class="text-danger font-weight-bold mt-1 d-block" style="font-size: 0.9rem;">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12 form-group mb-2">
                                    <label class="font-weight-bold text-dark">4. Título de Investigación (Completo):</label>
                                    <textarea wire:model="titulo_investigacion" class="form-control @error('titulo_investigacion') is-invalid @enderror" rows="4" placeholder="Escriba aquí el título completo del proyecto de investigación..."></textarea>
                                    @error('titulo_investigacion') <span class="text-danger font-weight-bold mt-1 d-block" style="font-size: 0.9rem;">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-white d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success px-4 font-weight-bold"><i class="fas fa-save mr-2"></i>Guardar Proyecto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @else
        <!-- =========================================================
             VISTA 2: GESTIÓN INTEGRAL DEL PROYECTO SELECCIONADO
             ========================================================= -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex align-items-center justify-content-between bg-dark text-white">
                <button wire:click="volverALaBandeja" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Volver a la Bandeja</button>
                <h5 class="m-0 font-weight-bold text-white">Ficha Técnica & Gestión de Proyecto</h5>
                <span class="badge badge-light">ID: {{ $proyectoIdSeleccionado }}</span>
            </div>
            
            <div class="card-body">
                {{-- Encabezado de Datos del Proyecto --}}
                <div class="p-3 mb-4" style="background-color: #f8f9fa; border-left: 5px solid #4e73df; border-radius: 4px;">
                    <span class="badge badge-danger mb-2 text-uppercase" style="font-size: 1rem; padding: 6px 12px;">{{ $proyectoSeleccionado->nombre_tramite_texto }}</span>
                    <h4 class="font-weight-bold text-gray-900 mb-1">{{ $proyectoSeleccionado->titulo_investigacion }}</h4>
                    @if($proyectoSeleccionado->nombre_linea_investigacion)
                        <p class="text-primary mb-1 font-weight-bold" style="font-size: 0.9rem;"><i class="fas fa-flask mr-1"></i> Línea de Investigación: {{ $proyectoSeleccionado->nombre_linea_investigacion }}</p>
                    @endif
                    <p class="text-muted mb-0 font-italic" style="font-size: 0.95rem;">
                        <strong>Estado de flujo actual:</strong> 
                        @php
                            $estadoTexto = match((int)$proyectoSeleccionado->estado) {
                                0 => 'PENDIENTE DE REVISIÓN', 1 => 'REGISTRADO', 2 => 'EN EVALUACIÓN',
                                3 => 'APTO SUSTENTACIÓN', 4 => 'APROBADO', 5 => 'OBSERVADO / PENDIENTE DE SUBSANACIÓN', default => 'DESCONOCIDO'
                            };
                        @endphp
                        <span class="font-weight-bold">{{ $estadoTexto }}</span>
                    </p>
                </div>

                                {{-- ✅ BANNER: PROYECTO APROBADO - CUMPLE CON TODO --}}
                @if($proyectoCumpleConTodo)
                    <div class="p-4 mb-4 rounded shadow-sm" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border-left: 6px solid #155724;">
                        <div class="d-flex align-items-center">
                            <div class="mr-3">
                                <i class="fas fa-check-circle fa-3x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h4 class="font-weight-bold mb-1">✅ PROYECTO APROBADO - CUMPLE CON TODOS LOS REQUISITOS</h4>
                                <p class="mb-0 small">
                                    <i class="fas fa-file-alt mr-1"></i> Solicitud del alumno recibida &nbsp;|&nbsp;
                                    <i class="fas fa-stamp mr-1"></i> Resolución Directoral firmada &nbsp;|&nbsp;
                                    <i class="fas fa-file-contract mr-1"></i> Informe de Informantes recepcionado
                                </p>
                                <p class="mb-0 mt-2 small font-weight-bold">
                                    <i class="fas fa-arrow-right mr-1"></i> 
                                    Próximo paso: El alumno puede solicitar fecha y hora de sustentación ante la Unidad Académica.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- SECCIÓN DE ARCHIVOS ADJUNTOS (PROYECTO + SGD) --}}
                <div class="p-3 mb-4 bg-white border rounded shadow-sm">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="fas fa-folder-open text-warning mr-2"></i> Documentos Adjuntos al Expediente</h6>
                    <div class="row">
                        @if($proyectoSeleccionado->ruta_proyecto_pdf)
                            <div class="col-md-12 mb-3">
                                <a href="{{ route('documentario.proyecto.ver-pdf', $proyectoSeleccionado->id_proyecto) }}" target="_blank" class="btn btn-outline-danger btn-block text-left d-flex align-items-center">
                                    <i class="fas fa-file-pdf fa-2x mr-3"></i>
                                    <div><strong>Ver Proyecto de Investigación (PDF)</strong><small class="d-block text-muted">Archivo académico principal subido por el egresado</small></div>
                                </a>
                            </div>
                        @endif

                        @if(count($archivosSgd) > 0)
                            @foreach($archivosSgd as $pdf)
                                <div class="col-md-12 mb-3">
                                    <div class="list-group-item p-3 border rounded shadow-sm bg-light">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <span class="badge badge-secondary me-2">Documento SGD</span>
                                                <span class="badge badge-light text-dark border me-2"><i class="fas fa-file-pdf text-danger"></i> PDF</span>
                                                <strong class="text-dark">Exp. {{ $pdf->exp ?? 'S/N' }}</strong>
                                            </div>
                                            <a href="{{ route('documentario.ver-pdf-sgd', $pdf->id_archivo) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye me-1"></i> Ver PDF</a>
                                        </div>
                                        @if($pdf->recomendacion)
                                            <div class="bg-white p-3 rounded border-start border-4 border-info mt-2">
                                                <small class="text-muted font-weight-bold d-block mb-1"><i class="fas fa-comment-dots me-1"></i> Recomendación / Observación del SGD:</small>
                                                <p class="mb-0 text-dark small" style="white-space: pre-wrap; line-height: 1.5;">{{ $pdf->recomendacion }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12">
                                <div class="alert alert-warning small mb-0"><i class="fas fa-info-circle mr-1"></i> No se encontraron archivos adjuntos en el SGD para este expediente.</div>
                            </div>
                        @endif
                    </div>
                </div>

                 {{-- ✅ SECCIÓN DE RESPUESTA DEL ALUMNO (SUBSANACIÓN) --}}
                @if($ultimaObservacion && $ultimaObservacion->respuesta_alumno)
                    <div class="p-3 mb-4 bg-success bg-opacity-10 border border-success rounded shadow-sm">
                        <h6 class="font-weight-bold text-success mb-3">
                            <i class="fas fa-check-circle mr-2"></i> El alumno ha subsanado esta observación
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <small class="text-muted font-weight-bold d-block mb-1">
                                    <i class="fas fa-reply mr-1"></i> Respuesta del alumno:
                                </small>
                                <div class="bg-white p-3 rounded border-start border-4 border-success">
                                    <p class="mb-0 text-dark" style="white-space: pre-wrap; line-height: 1.5;">
                                        {{ $ultimaObservacion->respuesta_alumno }}
                                    </p>
                                </div>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-calendar mr-1"></i> Subsanado el: {{ \Carbon\Carbon::parse($ultimaObservacion->fecha_observacion)->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>

                        @if($ultimaObservacion->estado == 'subsanado')
                            <div class="alert alert-success small mb-0 mt-2">
                                <i class="fas fa-info-circle mr-1"></i> 
                                <strong>Estado:</strong> La observación ha sido marcada como atendida por el alumno. 
                                Puedes revisar el nuevo PDF (si lo subió) en la sección de "Documentos Adjuntos" y proceder a aprobar el proyecto o realizar una nueva observación si aún no cumple.
                            </div>
                        @endif
                    </div>
                @endif

                            {{-- 5. BOTONES DE ACCIÓN FINAL --}}
            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                @if($proyectoSeleccionado->estado != 4 && $proyectoSeleccionado->estado != 5)
                    <button wire:click="abrirModalObservacion({{ $proyectoSeleccionado->id_proyecto }})" class="btn btn-warning mr-3">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Observar Proyecto (Académico)
                    </button>
                @endif
                
                @if($proyectoSeleccionado->estado == 5)
                    <span class="badge badge-danger p-2 mr-3">
                        <i class="fas fa-clock mr-1"></i> Pendiente de subsanación por el alumno
                    </span>
                @endif

                {{-- ✅ BOTÓN DE RECEPCIONAR: Solo visible si el proyecto no está aprobado/observado Y el movimiento está en estado 1 --}}
                @if($proyectoSeleccionado->estado != 4 && $proyectoSeleccionado->estado != 5 && $puedeRecepcionar)
                    <button wire:click="recepcionarYRegistrar({{ $proyectoSeleccionado->id_proyecto }})" class="btn btn-success mr-3">
                        <i class="fas fa-check-circle mr-1"></i> Recepcionar Documento y Registrar Proyecto
                    </button>
                @elseif($proyectoSeleccionado->estado == 1 || !$puedeRecepcionar)
                    <span class="badge badge-success p-2 mr-3">
                        <i class="fas fa-check mr-1"></i> Documento ya recepcionado y proyecto registrado
                    </span>
                @endif

                 @if($proyectoSeleccionado->estado >= 1 && !$proyectoSeleccionado->iddocumentos_resolucion)
            <button wire:click="prepararEnvioResolucion({{ $proyectoSeleccionado->id_proyecto }})" 
                    wire:loading.attr="disabled"
                    class="btn btn-info text-white mr-2">
                <span wire:loading.remove><i class="fas fa-file-signature mr-1"></i> Redactar y Enviar al Director</span>
                <span wire:loading><i class="fas fa-spinner fa-spin mr-1"></i> Generando...</span>
            </button>
                      {{-- ✅ LÓGICA DINÁMICA PARA LA RESOLUCIÓN FIRMADA --}}
        @elseif($proyectoSeleccionado->iddocumentos_resolucion)
            @php
                $estadoRes = $proyectoSeleccionado->estado_resolucion ?? 0;
                // Usamos el ID del documento firmado por el director (ej: 13). Si no existe, fallback al original (12).
                $idParaDescargar = $proyectoSeleccionado->id_doc_para_descargar ?? $proyectoSeleccionado->iddocumentos_resolucion;
            @endphp

            @if(in_array($estadoRes, [3, 4]))
                <span class="badge badge-success p-2 mr-2 align-self-center">
                    <i class="fas fa-check-circle mr-1"></i> Resolución Firmada por Dirección
                </span>
                
                {{-- ✅ AQUÍ ESTÁ LA CLAVE: Descargamos el documento que referencia al original (el que tiene la firma) --}}
                <a href="{{ route('documentario.ver-pdf-sgd', $idParaDescargar) }}" target="_blank" class="btn btn-success btn-sm mr-2">
                    <i class="fas fa-download mr-1"></i> Descargar Resolución Firmada
                </a>
            @else
                <span class="badge badge-warning p-2 mr-2 align-self-center">
                    <i class="fas fa-clock mr-1"></i> Resolución en Firma (Dirección)
                </span>
            @endif

            {{-- Botón para ver el expediente completo en el SGD (usamos el original para ver el hilo completo) --}}
            <a href="{{ route('documentario.searchDocu.index') }}?doc={{ $proyectoSeleccionado->iddocumentos_resolucion }}" target="_blank" class="btn btn-outline-secondary btn-sm mr-2">
                <i class="fas fa-eye mr-1"></i> Ver Expediente SGD
            </a>
        @endif
            </div>

                <!-- SECCIÓN A: GESTIÓN DE ALUMNOS (INTEGRANTES) -->
                <div class="row mb-5 mt-4">
                    <div class="col-12">
                        <h4 class="text-primary font-weight-bold border-bottom pb-2 mb-3"><i class="fas fa-user-graduate mr-2"></i>1. Integrantes del Proyecto (Alumnos)</h4>
                    </div>
                    <div class="col-xl-5 col-lg-6 mb-4">
                        <div class="card border-left-primary shadow-sm h-100 py-2">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-user-plus mr-1"></i> Añadir Integrante</h6>
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark">Escribe el DNI del Alumno:</label>
                                    <div class="input-group">
                                        <input type="text" wire:model.live="searchDni" class="form-control form-control-lg text-center" placeholder="DNI de 8 dígitos" maxlength="8">
                                        <div class="input-group-append"><span class="input-group-text"><i class="fas fa-search"></i></span></div>
                                    </div>
                                    @if ($searchError) <small class="text-danger font-weight-bold mt-1 d-block">{{ $searchError }}</small> @endif
                                </div>
                                @if ($alumnoEncontrado)
                                    <div class="card border-success bg-light mb-3">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3"><i class="fas fa-user-graduate fa-2x text-success"></i></div>
                                                <div>
                                                    <h6 class="font-weight-bold text-success mb-0">{{ $alumnoEncontrado['nombre_completo'] }}</h6>
                                                    <small class="text-dark d-block"><strong>DNI:</strong> {{ $alumnoEncontrado['dni'] }}</small>
                                                    <small class="text-muted d-block"><strong>Carrera:</strong> {{ $alumnoEncontrado['carrera'] }}</small>
                                                </div>
                                            </div>
                                            <div class="mt-3 text-right">
                                                <button wire:click="agregarAlumnoAlProyecto" class="btn btn-success btn-block font-weight-bold"><i class="fas fa-plus mr-1"></i> Confirmar y Agregar Alumno</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (session()->has('error_alumno')) <div class="alert alert-danger mt-2 font-weight-bold">{{ session('error_alumno') }}</div> @endif
                                @if (session()->has('success_alumno')) <div class="alert alert-success mt-2 font-weight-bold">{{ session('success_alumno') }}</div> @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-6 mb-4">
                        <div class="card border-left-info shadow-sm h-100 py-2">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-info mb-3"><i class="fas fa-users mr-1"></i> Alumnos Registrados</h6>
                                @if (count($alumnosProyectoActual) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm table-hover align-middle">
                                            <thead class="bg-info text-white">
                                                <tr><th>Nombre Completo</th><th class="text-center" style="width: 25%;">DNI</th><th class="text-center" style="width: 20%;">Remover</th></tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($alumnosProyectoActual as $ap)
                                                    <tr>
                                                        <td class="font-weight-bold text-dark p-2">{{ $ap->nombre_completo }}</td>
                                                        <td class="text-center p-2">{{ $ap->id_alumno }}</td>
                                                        <td class="text-center p-2">
                                                            <button wire:click="quitarAlumno({{ $ap->id_alumno_proyecto }})" class="btn btn-danger btn-sm btn-circle" title="Quitar de este proyecto"><i class="fas fa-trash-alt"></i></button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4 text-muted"><i class="fas fa-user-slash fa-2x mb-2 text-gray-400"></i><p class="mb-0 font-italic">Este proyecto aún no tiene asignado ningún alumno.</p></div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

              

                <!-- SECCIÓN B: GESTIÓN DE DOCENTES (AUTORIDADES) -->
                <div class="row">
                    <div class="col-12">
                        <h4 class="text-success font-weight-bold border-bottom pb-2 mb-3"><i class="fas fa-chalkboard-teacher mr-2"></i>2. Autoridades del Proyecto (Asesores & Jurados)</h4>
                    </div>
                    <div class="col-xl-5 col-lg-6 mb-4">
                        <div class="card border-left-success shadow-sm h-100 py-2">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-success mb-3"><i class="fas fa-search-plus mr-1"></i> Asignar Asesor o Jurado</h6>
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark">Escribe el DNI del Docente:</label>
                                    <div class="input-group">
                                        <input type="text" wire:model.live="searchDocenteDni" class="form-control form-control-lg text-center" placeholder="DNI del Docente" maxlength="8">
                                        <div class="input-group-append"><span class="input-group-text bg-success text-white"><i class="fas fa-search"></i></span></div>
                                    </div>
                                    @if ($searchDocenteError) <small class="text-danger font-weight-bold mt-1 d-block">{{ $searchDocenteError }}</small> @endif
                                </div>
                                @if ($docenteEncontrado)
                                    <div class="card border-success bg-light mb-3">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="mr-3"><i class="fas fa-user-tie fa-2x text-success"></i></div>
                                                <div>
                                                    <h6 class="font-weight-bold text-dark mb-0">{{ $docenteEncontrado['nombre'] }}</h6>
                                                    <small class="text-dark d-block"><strong>DNI / ID:</strong> {{ $docenteEncontrado['dni'] }}</small>
                                                    <small class="text-muted d-block"><strong>Correo:</strong> {{ $docenteEncontrado['correo'] }}</small>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="font-weight-bold text-dark mb-1">Selecciona su Rol en el Proyecto:</label>
                                               <select wire:model="id_rol_proyecto" class="form-control @error('id_rol_proyecto') is-invalid @enderror">
                                    <option value="">-- ELEGIR ROL --</option>
                                    <option value="1">ASESOR DE PROYECTO</option>
                                    <option value="3">LECTOR INFORMANTE (Máx. 2)</option> <!-- ✅ AGREGADO -->
                                    <option value="2">JURADO EVALUADOR</option>
                                </select>
                                                                                @error('id_rol_proyecto') <span class="text-danger font-weight-bold d-block mt-1">{{ $message }}</span> @enderror
                                            </div>
                                            <button wire:click="agregarDocenteAlProyecto" class="btn btn-success btn-block font-weight-bold"><i class="fas fa-check-circle mr-1"></i> Asignar al Proyecto</button>
                                        </div>
                                    </div>
                                @endif
                                @if (session()->has('error_docente')) <div class="alert alert-danger mt-2 font-weight-bold">{{ session('error_docente') }}</div> @endif
                                @if (session()->has('success_docente')) <div class="alert alert-success mt-2 font-weight-bold">{{ session('success_docente') }}</div> @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-6 mb-4">
                        <div class="card border-left-warning shadow-sm h-100 py-2">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-warning mb-3"><i class="fas fa-shield-alt mr-1"></i> Plana de Autoridades Registradas</h6>
                                @if (count($autoridadesProyectoActual) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm table-hover align-middle" style="font-size: 0.9rem;">
                                            <thead class="bg-warning text-dark">
                                                <tr><th>Docente / Profesional</th><th class="text-center">Rol</th><th class="text-center">Asignación</th><th class="text-center">Estado</th><th class="text-center">Acciones</th></tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($autoridadesProyectoActual as $aut)
                                                    <tr class="{{ $aut->estado_asignado == 0 ? 'table-secondary text-muted' : '' }}">
                                                        <td class="p-2"><div class="font-weight-bold">{{ $aut->nombre_completo }}</div><small class="text-muted d-block">Contacto: {{ $aut->celular }}</small></td>
                                                        <td class="text-center p-2">
                        @if($aut->id_rol_proyecto == 1)
                            <span class="badge badge-primary">ASESOR</span>
                        @elseif($aut->id_rol_proyecto == 3)
                            <span class="badge badge-info">INFORMANTE</span> <!-- ✅ AGREGADO -->
                        @else
                            <span class="badge badge-dark">JURADO</span>
                        @endif
                    </td>
                                                                            <td class="text-center p-2"><small class="d-block"><strong>Ini:</strong> {{ $aut->fecha_asignacion }}</small>@if($aut->fecha_fin)<small class="text-danger d-block"><strong>Fin:</strong> {{ $aut->fecha_fin }}</small>@endif</td>
                                                        <td class="text-center p-2">@if ($aut->estado_asignado == 1)<span class="badge badge-success">ACTIVO</span>@else<span class="badge badge-danger" title="Motivo: {{ $aut->motivo_cambio }}">INACTIVO</span>@endif</td>
                                                        <td class="text-center p-2">
                                                            @if ($aut->estado_asignado == 1)
                                                                <button onclick="confirmarBaja({{ $aut->id_autoridades_proyecto }})" class="btn btn-danger btn-circle btn-sm" title="Dar de baja o remover"><i class="fas fa-user-slash"></i></button>
                                                            @else
                                                                <button class="btn btn-secondary btn-circle btn-sm" disabled title="Ya dado de baja"><i class="fas fa-ban"></i></button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5 text-muted"><i class="fas fa-user-shield fa-2x mb-2 text-gray-400"></i><p class="mb-0 font-italic">Este proyecto no cuenta con asesores ni jurados registrados.</p></div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                   @if($vistaActual === 'gestionar' && $proyectoSeleccionado)
                    <div class="mt-4 card p-3 shadow-sm border-0">
                        <div class="d-flex justify-content-between align-items-center">
                             <button wire:click="generarResolucionWord({{ $proyectoSeleccionado->id_proyecto }})" 
                             wire:loading.attr="disabled"
                          class="btn btn-info text-white mr-2">
                               <span wire:loading.remove><i class="fas fa-file-word mr-1"></i> Generar Resolución (Word)</span>
                      <span wire:loading><i class="fas fa-spinner fa-spin mr-1"></i> Generando...</span>
                      </button>
                        </div>
                    </div>
                @endif
                                      <!-- ✅ SECCIÓN C: INFORME DE LECTORES INFORMANTES -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h4 class="text-info font-weight-bold border-bottom pb-2 mb-3">
                            <i class="fas fa-file-contract mr-2"></i>3. Informe de Lectores Informantes
                        </h4>
                    </div>
                    <div class="col-12">
                        <div class="card border-left-info shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-1">Informe Conjunto de Lectura</h6>
                                        <p class="text-muted small mb-0">
                                            Remitido por los docentes informantes para su revisión y recepción en la Unidad.
                                        </p>
                                    </div>
                                    <div class="mt-3 mt-md-0 text-right">
                                        {{-- ✅ BOTÓN DE RECEPCIONAR (Solo si está en estado 1 y viene a nuestra dependencia) --}}
                                        @if($puedeRecepcionarInforme)
                                            <button wire:click="recepcionarInformeInformantes({{ $proyectoSeleccionado->id_proyecto }})" class="btn btn-success mr-2 mb-2 mb-md-0">
                                                <i class="fas fa-check-circle mr-1"></i> Recepcionar Informe
                                            </button>
                                        @endif

                                        {{-- ✅ BOTÓN DE DESCARGA / ESTADOS --}}
                                        @if($proyectoSeleccionado->iddocumentos_informe_informantes)
                                            @if(in_array($estado_informe_informantes, [2, 3, 4]))
                                                <a href="{{ route('documentario.ver-pdf-sgd', $id_doc_informe_informantes_para_descargar) }}" target="_blank" class="btn btn-info">
                                                    <i class="fas fa-file-pdf mr-1"></i> Ver/Descargar Informe
                                                </a>
                                            @elseif($estado_informe_informantes == 1 && !$puedeRecepcionarInforme)
                                                <span class="badge badge-warning p-2">
                                                    <i class="fas fa-clock mr-1"></i> Pendiente de recepción en otra dependencia
                                                </span>
                                            @else
                                                <span class="badge badge-secondary p-2">
                                                    <i class="fas fa-hourglass-start mr-1"></i> Pendiente de envío
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge badge-secondary p-2">
                                                <i class="fas fa-hourglass-start mr-1"></i> Pendiente de recepción
                                            </span>
                                        @endif
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- ✅ SECCIÓN DESTACADA: TURNTIN --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm {{ $proyectoSeleccionado->porcentaje_similitud ? 'border-success' : 'border-warning' }}" style="border-left: 5px solid {{ $proyectoSeleccionado->porcentaje_similitud ? '#28a745' : '#ffc107' }} !important;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h5 class="font-weight-bold text-dark mb-1">
                            <i class="fas fa-shield-alt {{ $proyectoSeleccionado->porcentaje_similitud ? 'text-success' : 'text-warning' }} mr-2"></i>
                            Reporte de Originalidad - Turnitin
                        </h5>
                        <p class="text-muted small mb-0">
                            @if($proyectoSeleccionado->porcentaje_similitud)
                                <strong class="text-success">Similitud detectada: {{ $proyectoSeleccionado->porcentaje_similitud }}%</strong>
                                @if($proyectoSeleccionado->porcentaje_similitud <= 20)
                                    <span class="badge badge-success ml-2">✅ Aceptable</span>
                                @elseif($proyectoSeleccionado->porcentaje_similitud <= 30)
                                    <span class="badge badge-warning ml-2">⚠️ Revisar</span>
                                @else
                                    <span class="badge badge-danger ml-2">❌ Alto porcentaje</span>
                                @endif
                            @else
                                <span class="text-warning">⚠️ Pendiente de evaluación por la Oficina de Investigación</span>
                            @endif
                        </p>
                    </div>
                    <div class="mt-3 mt-md-0">
                                                            {{-- ✅ BOTÓN PARA SUBIR TURNTIN --}}
<button wire:click="abrirModalTurnitin({{ $proyectoSeleccionado->id_proyecto }})" class="btn btn-warning mr-2 mb-2">
    <i class="fas fa-shield-alt mr-1"></i> 
    @if($proyectoSeleccionado->porcentaje_similitud)
        Subir/Actualizar Turnitin ({{ $proyectoSeleccionado->porcentaje_similitud }}%)
    @else
        Subir Reporte Turnitin
    @endif
</button>
                        
                        @if($proyectoSeleccionado->archivo_reporte_turnitin)
                            <a href="{{ asset('documentos/documentos_director_pdf/' . $proyectoSeleccionado->archivo_reporte_turnitin) }}" target="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf mr-1"></i> Ver Reporte PDF
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

               
            </div>
        </div>
    @endif

          {{-- ========================================== --}}
    {{-- MODAL DEDICADO: ENVIAR RESOLUCIÓN AL DIRECTOR --}}
    {{-- ========================================== --}}
    @if($showModalEnvioResolucion)
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-paper-plane mr-2"></i> Enviar Resolución a Dirección</h5>
                    <button type="button" class="close text-white" wire:click="$set('showModalEnvioResolucion', false)">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="modal-body">
                    <div class="alert alert-info small">
                        <i class="fas fa-info-circle mr-1"></i> 
                        <strong>Instrucciones:</strong> Descarga el Word, conviértelo a PDF, súbelo abajo y envía.
                    </div>

                    <div class="mb-3 p-3 bg-light rounded border">
                        <a href="{{ $url_word_generado }}" target="_blank" class="btn btn-outline-primary btn-block">
                            <i class="fas fa-file-word mr-2"></i> Descargar Proyecto de Resolución (Word)
                        </a>
                    </div>

                    <form wire:submit.prevent="enviarResolucionAlDirector">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Folio:</label>
                                <input type="number" wire:model="folio_resolucion" class="form-control" min="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Para su:</label>
                                <select wire:model="para_su_resolucion" class="form-control" required>
                                    @foreach($detalle_tramite_opciones as $opcion)
                                        <option value="{{ $opcion->iddetalle_tramite }}">{{ $opcion->nombre_detalle_tramite }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Asunto:</label>
                            <input type="text" wire:model="asunto_prellenado" class="form-control bg-light" readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-danger">Adjuntar Resolución en PDF <span class="text-danger">*</span></label>
                            <input type="file" wire:model="archivo_resolucion_pdf" accept="application/pdf" class="form-control @error('archivo_resolucion_pdf') is-invalid @enderror">
                            @error('archivo_resolucion_pdf') <span class="text-danger small">{{ $message }}</span> @enderror
                            
                            <div wire:loading wire:target="archivo_resolucion_pdf" class="mt-2">
                                <div class="progress"><div class="progress-bar progress-bar-striped progress-bar-animated bg-info" style="width: 100%">Subiendo...</div></div>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" wire:click="$set('showModalEnvioResolucion', false)">Cancelar</button>
                    <button type="button" wire:click="enviarResolucionAlDirector" class="btn btn-info text-white font-weight-bold" wire:loading.attr="disabled">
                        <span wire:loading.remove><i class="fas fa-paper-plane mr-1"></i> Enviar al Director</span>
                        <span wire:loading><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
    {{-- ========================================== --}}
    {{-- MODAL: OBSERVAR PROYECTO ACADÉMICAMENTE --}}
    {{-- ========================================== --}}
    {{-- ✅ AHORA ESTÁ DENTRO DEL <div> RAÍZ PRINCIPAL --}}
    <div wire:ignore.self class="modal fade" id="modalObservacionProyecto" tabindex="-1" role="dialog" aria-labelledby="modalObservacionProyectoLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="modalObservacionProyectoLabel"><i class="fas fa-exclamation-triangle mr-2"></i> Observar Proyecto de Investigación</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning small">
                        <i class="fas fa-info-circle mr-1"></i> Al observar este proyecto, se notificará al alumno para que subsane las inconsistencias académicas. El estado del proyecto cambiará a "Pendiente de Subsanación".
                    </div>
                    <div class="form-group">
                        <label for="observacionTexto" class="font-weight-bold">Motivo de la observación académica <span class="text-danger">*</span></label>
                        <textarea wire:model="observacionTexto" id="observacionTexto" class="form-control @error('observacionTexto') is-invalid @enderror" rows="5" placeholder="Ej: El título no se ajusta a la línea de investigación seleccionada, falta la firma del asesor en la carátula, etc."></textarea>
                        @error('observacionTexto') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-1"></i> Cancelar</button>
                    <button type="button" wire:click="guardarObservacion" class="btn btn-warning text-dark font-weight-bold" wire:loading.attr="disabled">
                        <span wire:loading.remove><i class="fas fa-save mr-1"></i> Registrar Observación</span>
                        <span wire:loading><i class="fas fa-spinner fa-spin mr-1"></i> Guardando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

   {{-- MODAL: GESTIÓN DE TURNITIN --}}
@if($showModalTurnitin)
<div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="fas fa-shield-alt mr-2"></i> Gestión de Originalidad (Turnitin)</h5>
                <button type="button" class="close text-dark" wire:click="$set('showModalTurnitin', false)">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body">
                <form wire:submit.prevent="guardarTurnitin">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Porcentaje de Similitud (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" wire:model="porcentaje_similitud" class="form-control @error('porcentaje_similitud') is-invalid @enderror" min="0" max="100" step="0.01" placeholder="Ej: 17">
                                <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            @error('porcentaje_similitud') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">N° de Reporte</label>
                            <input type="text" wire:model="numero_reporte_turnitin" class="form-control" placeholder="Ej: 006-2025-UI-EESPP 'GBM' PASCO">
                            <small class="text-muted">Opcional. Se genera uno automático si se deja vacío.</small>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Subir Reporte Firmado (PDF) <span class="text-muted font-weight-normal">(Opcional)</span></label>
                        <input type="file" wire:model="archivo_reporte_turnitin" accept="application/pdf" class="form-control @error('archivo_reporte_turnitin') is-invalid @enderror">
                        @error('archivo_reporte_turnitin') <span class="text-danger small">{{ $message }}</span> @enderror
                        
                        @if($proyectoSeleccionado->archivo_reporte_turnitin)
                            <div class="mt-2 p-2 bg-light rounded">
                                <small class="text-muted">Archivo actual:</small>
                                <a href="{{ asset('documentos/documentos_director_pdf/' . $proyectoSeleccionado->archivo_reporte_turnitin) }}" target="_blank" class="btn btn-sm btn-outline-danger ml-2">
                                    <i class="fas fa-file-pdf mr-1"></i> Ver PDF Firmado
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="alert alert-info small mt-3">
                        <i class="fas fa-info-circle mr-1"></i> 
                        <strong>Flujo de trabajo:</strong> 
                        1. Llena el porcentaje y haz clic en <strong>"Generar Reporte Word"</strong>. 
                        2. Imprime, firma y sella el documento. 
                        3. Sube el PDF firmado usando el campo de arriba y guarda.
                    </div>
                </form>
            </div>
            
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" wire:click="$set('showModalTurnitin', false)">Cancelar</button>
                
                <div>
                    {{-- BOTÓN 1: Generar Word --}}
                    <button type="button" wire:click="generarReporteTurnitinWord({{ $proyectoIdSeleccionado }})" class="btn btn-info mr-2" title="Descargar plantilla rellenada para firmar">
                        <i class="fas fa-file-word mr-1"></i> Generar Reporte Word
                    </button>
                    
                    {{-- BOTÓN 2: Guardar PDF --}}
                    <button type="button" wire:click="guardarTurnitin" class="btn btn-warning text-dark font-weight-bold" wire:loading.attr="disabled">
                        <span wire:loading.remove><i class="fas fa-save mr-1"></i> Guardar Cambios / PDF</span>
                        <span wire:loading><i class="fas fa-spinner fa-spin mr-1"></i> Guardando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

    {{-- ✅ SCRIPTS TAMBIÉN DENTRO DEL <div> RAÍZ PRINCIPAL --}}
    @script
    <script>
        $wire.on('abrir-modal-nuevo-proyecto', () => { $('#modalNuevoProyecto').modal('show'); });
        $wire.on('cerrar-modal-nuevo-proyecto', () => { $('#modalNuevoProyecto').modal('hide'); });

        $wire.on('abrir-modal-observacion', () => { $('#modalObservacionProyecto').modal('show'); });
        $wire.on('cerrar-modal-observacion', () => { $('#modalObservacionProyecto').modal('hide'); });

        window.confirmarBaja = function(id) {
            let motivo = prompt("Ingrese el motivo del cambio o baja de la autoridad:", "Cambio de plana docente / Reemplazo");
            if (motivo !== null && motivo.trim() !== "") {
                $wire.call('darDeBajaAutoridad', id, motivo);
            }
        }
    </script>

    
<script>
    // ... tus otros scripts ...

    $wire.on('abrir-y-prellenar-mesa-partes', (data) => {
        const info = data[0];
        
        // 1. Abrir el modal de Mesa de Partes (asegúrate que el ID sea el correcto)
        $('#exampleModalCenter').modal('show');
        
        // 2. Llenar el Tipo de Documento y disparar el cambio para Select2
        $('#tipo_documento').val(info.tipo_documento).trigger('change');
        
        // 3. Llenar la Dependencia (es un array porque es multiple)
        $('#dependencia_enviar').val(info.dependencia_enviar).trigger('change');
        
        // 4. Llenar Asunto y Recomendaciones
        $('#asunto').val(info.asunto);
        $('textarea[name="Recomendaciones"]').val(info.recomendaciones);
        
        // 5. Agregar el campo oculto para vincular la resolución al proyecto
        if (!$('input[name="proyecto_id_resolucion"]').length) {
            $('#form_regis_doc').append('<input type="hidden" name="proyecto_id_resolucion" value="">');
        }
        $('input[name="proyecto_id_resolucion"]').val(info.proyecto_id_resolucion);
        
        // 6. Abrir el documento en una nueva pestaña para que el admin lo tenga a mano
        window.open('/temp_resoluciones/' + info.nombre_archivo_temp, '_blank');
        
        // 7. Mensaje amigable
        Swal.fire({
            title: '¡Formulario Pre-llenado!',
            html: 'Se ha abierto el documento en una nueva pestaña.<br><br>' +
                  '<strong>Instrucciones:</strong><br>' +
                  '1. Revisa el folio y los datos.<br>' +
                  '2. Convierte el Word a PDF (si aún no lo está) y adjúntalo abajo.<br>' +
                  '3. Haz clic en "REGISTRAR TRÁMITE".',
            icon: 'info',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Entendido'
        });
    });
</script>

    
    @endscript

</div> {{-- ✅ ESTE ES EL CIERRE DEL ÚNICO DIV RAÍZ --}}