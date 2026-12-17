<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <form wire:submit.prevent="guardar">
        
        {{-- SECCIÓN 1: BÚSQUEDA --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-search mr-2"></i> 1. Seleccionar Alumnos (Máx. 3)</h5>
            </div>
            <div class="card-body">
                <input type="text" wire:model.live.debounce.300ms="searchStudent" class="form-control form-control-lg" placeholder="Buscar por DNI o Nombre...">

                @if(count($searchResults) > 0)
                    <div class="list-group mt-3">
                        @foreach($searchResults as $res)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $res->apellidos_pater_postulante }} {{ $res->apellidos_mater_postulante }}, {{ $res->nombres_postulante }}</strong>
                                    <br><small class="text-muted">DNI: {{ $res->dni }}</small>
                                </div>
                                <button type="button" wire:click="addStudent('{{ $res->dni }}', '{{ $res->nombres_postulante }}', '{{ $res->apellidos_pater_postulante }}', '{{ $res->apellidos_mater_postulante }}', '{{ $res->genero_postulante }}', {{ $res->id_proyecto }}, '{{ $res->titulo_investigacion }}')" class="btn btn-sm btn-success">
                                    <i class="fas fa-plus"></i> Agregar
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if(count($selectedStudents) > 0)

        {{-- SECCIÓN 2: DATOS COMPARTIDOS --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-users mr-2"></i> 2. Datos Compartidos (Sustentación Grupal)</h5>
            </div>
            <div class="card-body">
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Título de Investigación (TRAB_INV) *</label>
                    <textarea wire:model="titulo_investigacion" class="form-control" rows="2"></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">URL Repositorio (REG_METADATO)</label>
                        <input type="url" wire:model="url_repositorio" class="form-control" placeholder="https://hdl.handle.net/...">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">% Similitud Turnitin (MEC_UTI)</label>
                        <input type="text" wire:model="turnitin_porcentaje" class="form-control" placeholder="18%">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">Tipo de Programa (PROG_ESTU)</label>
                        <select wire:model="tipo_programa" class="form-control">
                            <option value="CICLO REGULAR">CICLO REGULAR</option>
                            <option value="PROFESIONALIZACIÓN DOCENTE">PROFESIONALIZACIÓN DOCENTE</option>
                            <option value="CONVALIDACIÓN">CONVALIDACIÓN</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">Modalidad Sustentación</label>
                        <select wire:model="modalidad_sustentacion" class="form-control">
                            <option value="PRESENCIAL">PRESENCIAL</option>
                            <option value="VIRTUAL">VIRTUAL</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">Fecha Inicio Trámite</label>
                        <input type="date" wire:model="fecha_inicio_tramite" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">Fecha Resolución (RESO_FEC)</label>
                        <input type="date" wire:model="reso_fec" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">Fecha Diploma Original</label>
                        <input type="date" wire:model="dipl_fec_org" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">Libro (REG_LIBRO)</label>
                        <input type="text" wire:model="reg_libro" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold">Folio (REG_FOLIO)</label>
                        <input type="text" wire:model="reg_folio" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        {{-- SECCIÓN 3: DATOS INDIVIDUALES (TABLA) --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-user-edit mr-2"></i> 3. Datos Individuales por Alumno</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>DNI / Nombre</th>
                                <th>F. Matrícula</th>
                                <th>F. Egreso</th>
                                <th>Créditos</th>
                                <th>Carrera / Programa</th>
                                <th>Procedencia Bachiller</th>
                                <th>N° Resolución</th>
                                <th>N° Diploma</th>
                                <th>N° Registro</th>
                                <th>Etnia (Var/Det)</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($selectedStudents as $dni)
                                @php $data = $selectedStudentsData[$dni]; @endphp
                                <tr>
                                    <td style="min-width: 150px;">
                                        <strong>{{ $data['apellidoP'] }} {{ $data['apellidoM'] }}</strong><br>
                                        <small>{{ $data['nombre'] }}</small><br>
                                        <span class="badge badge-secondary">{{ $dni }}</span>
                                    </td>
                                    <td><input type="date" wire:model="studentIndividualData.{{ $dni }}.fecha_matricula" class="form-control form-control-sm"></td>
                                    <td><input type="date" wire:model="studentIndividualData.{{ $dni }}.fecha_egresado" class="form-control form-control-sm"></td>
                                    <td><input type="number" wire:model="studentIndividualData.{{ $dni }}.numero_creditos" class="form-control form-control-sm" style="width: 60px;"></td>
                                    <td><input type="text" wire:model="studentIndividualData.{{ $dni }}.carrera_programa" class="form-control form-control-sm"></td>
                                    <td><input type="text" wire:model="studentIndividualData.{{ $dni }}.procedencia_bachiller" class="form-control form-control-sm" placeholder="Institución de origen"></td>
                                    <td><input type="text" wire:model="studentIndividualData.{{ $dni }}.reso_num" class="form-control form-control-sm" placeholder="R.D. 937..."></td>
                                    <td><input type="text" wire:model="studentIndividualData.{{ $dni }}.dipl_num" class="form-control form-control-sm" placeholder="271"></td>
                                    <td><input type="text" wire:model="studentIndividualData.{{ $dni }}.reg_registro" class="form-control form-control-sm" placeholder="271"></td>
                                    <td>
                                        <input type="text" wire:model="studentIndividualData.{{ $dni }}.var_etnica" class="form-control form-control-sm mb-1" placeholder="Var (a/b/c)" style="width: 60px;">
                                        <input type="text" wire:model="studentIndividualData.{{ $dni }}.det_etnico" class="form-control form-control-sm" placeholder="Detalle" style="width: 80px;">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" wire:click="removeStudent('{{ $dni }}')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <small class="text-muted">* Los campos de Lengua Indígena (LENGUA_IND, DET_LENGUA) se pueden agregar si es necesario, o dejar vacíos por defecto.</small>
            </div>
        </div>

        {{-- BOTÓN GUARDAR --}}
        <div class="text-right mb-5">
            <button type="submit" class="btn btn-primary btn-lg px-5" wire:loading.attr="disabled">
                <span wire:loading.remove><i class="fas fa-save mr-2"></i> Guardar Fichas SUNEDU</span>
                <span wire:loading><i class="fas fa-spinner fa-spin mr-2"></i> Guardando...</span>
            </button>
        </div>

        @endif
    </form>
</div>