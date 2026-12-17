<div>
    {{-- Mensajes de éxito/error --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <form wire:submit.prevent="guardarConfiguracion">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-university mr-2"></i> Configuración Institucional - SUNEDU</h4>
                <small>Datos fijos de la EESPP que se usarán en todos los reportes</small>
            </div>
            
            <div class="card-body">
                {{-- SECCIÓN 1: DATOS GENERALES DE LA INSTITUCIÓN --}}
                <h5 class="text-primary border-bottom pb-2 mb-3">
                    <i class="fas fa-info-circle mr-2"></i> 1. Datos Generales de la Institución
                </h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Código SUNEDU (COD_UNIV) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="cod_univ" class="form-control @error('cod_univ') is-invalid @enderror" placeholder="Ej: EESPP001">
                        @error('cod_univ') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Razón Social (RAZ_SOC) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="raz_soc" class="form-control @error('raz_soc') is-invalid @enderror" placeholder="Nombre completo de la institución">
                        @error('raz_soc') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Acreditación SINEACE (PROG_ACREDIT) <span class="text-danger">*</span></label>
                        <select wire:model="prog_acredit" class="form-control @error('prog_acredit') is-invalid @enderror">
                            <option value="SI">SÍ</option>
                            <option value="NO">NO</option>
                        </select>
                        @error('prog_acredit') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Dependencia Verificación (DEP_VER_ORIG) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="dep_ver_orig" class="form-control @error('dep_ver_orig') is-invalid @enderror">
                        @error('dep_ver_orig') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Fecha Inicio Acreditación</label>
                        <input type="date" wire:model="fec_inicio_acredit" class="form-control">
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Fecha Fin Acreditación</label>
                        <input type="date" wire:model="fec_fin_acredit" class="form-control">
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <label class="font-weight-bold">Oficio Base (REG_OFICIO)</label>
                        <input type="text" wire:model="oficio_default" class="form-control" placeholder="Ej: OFICIO Nº 94-2026-SA/EESPP 'GBM'-CP">
                    </div>
                </div>

                <hr class="my-4">

                {{-- SECCIÓN 2: AUTORIDADES --}}
                <h5 class="text-success border-bottom pb-2 mb-3">
                    <i class="fas fa-user-tie mr-2"></i> 2. Autoridades que Firman el Diploma
                </h5>
                
                <div class="row">
                    {{-- Director --}}
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Director General (AUTORIDAD1) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="director_nombre" class="form-control @error('director_nombre') is-invalid @enderror" placeholder="Nombres y apellidos completos">
                        @error('director_nombre') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Cargo Director (CARGO1) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="director_cargo" class="form-control @error('director_cargo') is-invalid @enderror">
                        @error('director_cargo') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    {{-- Jefe Académico --}}
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Jefe Unidad Académica (AUTORIDAD3) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="jefe_academico_nombre" class="form-control @error('jefe_academico_nombre') is-invalid @enderror" placeholder="Nombres y apellidos completos">
                        @error('jefe_academico_nombre') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Cargo Jefe Académico (CARGO3) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="jefe_academico_cargo" class="form-control @error('jefe_academico_cargo') is-invalid @enderror">
                        @error('jefe_academico_cargo') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    {{-- Secretario --}}
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Secretario Académico (AUTORIDAD2) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="secretario_academico_nombre" class="form-control @error('secretario_academico_nombre') is-invalid @enderror" placeholder="Nombres y apellidos completos">
                        @error('secretario_academico_nombre') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">Cargo Secretario (CARGO2) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="secretario_academico_cargo" class="form-control @error('secretario_academico_cargo') is-invalid @enderror">
                        @error('secretario_academico_cargo') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-light">
                <button type="submit" class="btn btn-primary btn-lg" wire:loading.attr="disabled">
                    <span wire:loading.remove><i class="fas fa-save mr-2"></i> Guardar Configuración</span>
                    <span wire:loading><i class="fas fa-spinner fa-spin mr-2"></i> Guardando...</span>
                </button>
                
                @if($configId)
                    <span class="badge badge-success ml-3 p-2">
                        <i class="fas fa-check-circle mr-1"></i> Configuración ya registrada
                    </span>
                @endif
            </div>
        </div>
    </form>
</div>