<div>
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- ========================================== --}}
    {{-- VISTA A: FORMULARIO DE SUBSANACIÓN (Pre-llenado) --}}
    {{-- ========================================== --}}
    @if($proyectoObservado && $observacionAdmin)
        <div class="card shadow-sm border-0 border-danger" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle mr-2"></i> Subsanación Requerida</h5>
            </div>
            <div class="card-body p-4">
                
                {{-- ✅ MENSAJE CLARO DEL ADMINISTRADOR --}}
                <div class="alert alert-danger border-0 mb-4" style="background-color: #f8d7da;">
                    <h6 class="font-weight-bold"><i class="fas fa-comment-dots mr-2"></i> Observación de la Oficina de Investigación:</h6>
                    <p class="mb-0 text-dark" style="white-space: pre-wrap; line-height: 1.5; font-size: 1.05rem;">
                        {{ $observacionAdmin->descripcion_observacion }}
                    </p>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-calendar mr-1"></i> Observado el: {{ \Carbon\Carbon::parse($observacionAdmin->fecha_observacion)->format('d/m/Y H:i') }}
                    </small>
                </div>

                <form wire:submit.prevent="subsanarProyecto">
                    <h6 class="font-weight-bold text-dark mb-3 border-bottom pb-2">Datos del Proyecto (Modifica solo si es necesario):</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold text-dark small">Tipo de Trámite</label>
                            <select wire:model="tipo_tramite" class="form-control form-control-sm">
                                <option value="1">Grado de Bachiller</option>
                                <option value="2">Título Profesional</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold text-dark small">Carrera Profesional</label>
                            <select wire:model="id_carrera" class="form-control form-control-sm">
                                @foreach($carrerasDisponibles as $carrera)
                                    <option value="{{ $carrera->idcarreras }}">{{ $carrera->nombre_de_carrera }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold text-dark small">Línea de Investigación</label>
                            <select wire:model="id_linea_investigacion" class="form-control form-control-sm">
                                @foreach($lineasInvestigacion as $linea)
                                    <option value="{{ $linea->id }}">{{ $linea->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold text-dark small">Título del Proyecto</label>
                            <textarea wire:model="titulo_investigacion" rows="2" class="form-control @error('titulo_investigacion') is-invalid @enderror"></textarea>
                            @error('titulo_investigacion') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <h6 class="font-weight-bold text-dark mb-3 border-bottom pb-2 mt-4">Respuesta y Archivos:</h6>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark">Tu respuesta o aclaración *</label>
                        <textarea wire:model="respuesta_alumno" rows="3" class="form-control @error('respuesta_alumno') is-invalid @enderror" placeholder="Ej: Se adjunta el proyecto con las correcciones solicitadas en la carátula y el índice..."></textarea>
                        @error('respuesta_alumno') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-dark">Subir Proyecto Corregido (PDF) <span class="text-muted font-weight-normal">(Opcional, si solo corregiste el título)</span></label>
                        <div class="custom-file">
                            <input type="file" wire:model="nuevo_proyecto_pdf" accept="application/pdf" class="custom-file-input @error('nuevo_proyecto_pdf') is-invalid @enderror" id="nuevoPdfInput">
                            <label class="custom-file-label" for="nuevoPdfInput">
                                @if ($nuevo_proyecto_pdf) {{ $nuevo_proyecto_pdf->getClientOriginalName() }} @else Seleccionar archivo PDF corregido... @endif
                            </label>
                        </div>
                        @error('nuevo_proyecto_pdf') <span class="text-danger small">{{ $message }}</span> @enderror
                        
                        <div wire:loading wire:target="nuevo_proyecto_pdf" class="mt-2">
                            <div class="progress"><div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" style="width: 100%">Subiendo archivo...</div></div>
                        </div>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-danger btn-lg px-4" wire:loading.attr="disabled">
                            <span wire:loading.remove><i class="fas fa-paper-plane mr-2"></i> Enviar Subsanación</span>
                            <span wire:loading><i class="fas fa-spinner fa-spin mr-2"></i> Enviando...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    {{-- ========================================== --}}
    {{-- VISTA B: FORMULARIO DE REGISTRO NORMAL --}}
    {{-- ========================================== --}}
    @else
        <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-folder-plus mr-2"></i> Registrar Nuevo Proyecto de Investigación</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info border-0" style="background-color: #e3f2fd;">
                    <i class="fas fa-info-circle mr-2"></i> 
                    <strong>Importante:</strong> Registra los datos académicos y sube el PDF. Luego, envía el FUT desde "Enviar Documentos".
                </div>

                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold text-dark">Tipo de Trámite *</label>
                            <select wire:model="tipo_tramite" class="form-control @error('tipo_tramite') is-invalid @enderror">
                                <option value="1">Grado de Bachiller</option>
                                <option value="2">Título Profesional</option>
                            </select>
                            @error('tipo_tramite') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold text-dark">Carrera Profesional *</label>
                            <select wire:model="id_carrera" class="form-control @error('id_carrera') is-invalid @enderror">
                                <option value="">-- Seleccione su carrera --</option>
                                @foreach($carrerasDisponibles as $carrera)
                                    <option value="{{ $carrera->idcarreras }}">{{ $carrera->nombre_de_carrera }}</option>
                                @endforeach
                            </select>
                            @error('id_carrera') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold text-dark">Línea de Investigación Institucional *</label>
                            <select wire:model="id_linea_investigacion" class="form-control @error('id_linea_investigacion') is-invalid @enderror">
                                <option value="">-- Seleccione la línea de investigación --</option>
                                @foreach($lineasInvestigacion as $linea)
                                    <option value="{{ $linea->id }}">{{ $linea->nombre }}</option>
                                @endforeach
                            </select>
                            @error('id_linea_investigacion') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold text-dark">Título del Proyecto de Investigación *</label>
                            <textarea wire:model="titulo_investigacion" rows="3" class="form-control @error('titulo_investigacion') is-invalid @enderror" placeholder="Escriba el título completo y definitivo..."></textarea>
                            @error('titulo_investigacion') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        {{-- ✅ NUEVA SECCIÓN: AGREGAR INTEGRANTES ADICIONALES --}}
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold text-dark border-bottom pb-2 mb-2 d-block">
                                <i class="fas fa-users mr-2"></i> Integrantes del Proyecto (Máximo 3: Tú + 2 compañeros)
                            </label>
                            
                            <!-- Alumno Principal (Solo lectura) -->
                            <div class="d-flex align-items-center p-2 bg-light rounded mb-2 border">
                                <i class="fas fa-user-graduate text-primary mr-3 fa-lg"></i>
                                <div>
                                    <small class="text-muted d-block">Integrante Principal (Tú)</small>
                                    <strong>{{ Auth::user()->name ?? 'Alumno Logueado' }}</strong> 
                                    <span class="badge badge-primary ml-2">DNI: {{ Auth::user()->dni }}</span>
                                </div>
                            </div>

                            <!-- Buscador de compañeros -->
                            <div class="input-group mb-2">
                                <input type="text" wire:model.live="search_dni_add" class="form-control" placeholder="DNI del compañero (8 dígitos)" maxlength="8">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary" wire:click="agregarAlumnoAdicional" :disabled="!$alumno_add_encontrado || count($dnis_adicionales) >= 2">
                                        <i class="fas fa-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <!-- Mensaje de error o éxito de la búsqueda -->
                            @if($alumno_add_encontrado)
                                @if(isset($alumno_add_encontrado['error']))
                                    <small class="text-danger font-weight-bold d-block mb-2"><i class="fas fa-times-circle"></i> {{ $alumno_add_encontrado['error'] }}</small>
                                @else
                                    <div class="alert alert-success py-2 px-3 mb-2 d-flex justify-content-between align-items-center">
                                        <span><i class="fas fa-check-circle"></i> <strong>{{ $alumno_add_encontrado['nombre'] }}</strong> (DNI: {{ $alumno_add_encontrado['dni'] }})</span>
                                    </div>
                                @endif
                            @endif

                            <!-- Lista de compañeros agregados -->
                            @if(count($dnis_adicionales) > 0)
                                <div class="mt-2">
                                    <small class="text-muted font-weight-bold d-block mb-1">Compañeros agregados ({{ count($dnis_adicionales) }}/2):</small>
                                    @foreach($dnis_adicionales as $index => $dni_comp)
                                        <div class="d-flex justify-content-between align-items-center p-2 bg-white border rounded mb-1">
                                            <span><i class="fas fa-user text-success mr-2"></i> DNI: {{ $dni_comp }}</span>
                                            <button type="button" wire:click="quitarAlumnoAdicional({{ $index }})" class="btn btn-sm btn-outline-danger" title="Quitar">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold text-dark">Ejemplar del Proyecto de Investigación (PDF) *</label>
                            <div class="custom-file">
                                <input type="file" wire:model="proyecto_pdf" accept="application/pdf" class="custom-file-input @error('proyecto_pdf') is-invalid @enderror" id="proyectoPdfInput">
                                <label class="custom-file-label" for="proyectoPdfInput">
                                    @if ($proyecto_pdf) {{ $proyecto_pdf->getClientOriginalName() }} @else Seleccionar archivo PDF... @endif
                                </label>
                            </div>
                            @error('proyecto_pdf') <span class="text-danger small">{{ $message }}</span> @enderror
                            <div wire:loading wire:target="proyecto_pdf" class="mt-2">
                                <div class="progress"><div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" style="width: 100%">Subiendo archivo...</div></div>
                            </div>
                        </div>
                    </div>
                    <div class="text-right mt-3">
                        <button type="submit" class="btn btn-success btn-lg px-4" wire:loading.attr="disabled">
                            <span wire:loading.remove><i class="fas fa-save mr-2"></i> Guardar Proyecto</span>
                            <span wire:loading><i class="fas fa-spinner fa-spin mr-2"></i> Procesando...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>