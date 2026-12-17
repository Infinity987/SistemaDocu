<div>
    @if (session()->has('success_docente'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success_docente') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if (session()->has('error_global'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error_global') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <!-- Botón que se muestra en la tarjeta del proyecto -->
    <button wire:click="abrirModal" class="btn btn-info btn-block shadow-sm">
        <i class="fas fa-paper-plane mr-1"></i> Enviar Informe de Lectura a Investigación
    </button>

    <!-- Modal -->
    @if($showModal)
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-file-contract mr-2"></i> Enviar Informe de Lectura</h5>
                    <button type="button" class="close text-white" wire:click="$set('showModal', false)">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="modal-body">
                    <div class="alert alert-info small">
                        <i class="fas fa-info-circle mr-1"></i> 
                        <strong>Instrucciones:</strong> Los 2 informantes deben consensuar este documento. Adjunte el PDF final del informe para remitirlo a la Unidad de Investigación.
                    </div>

                    <form wire:submit.prevent="enviarInforme">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Asunto:</label>
                            <input type="text" wire:model="asunto_prellenado" class="form-control bg-light" readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Para su:</label>
                            <select wire:model="para_su" class="form-control" required>
                                @foreach($detalle_tramite_opciones as $opcion)
                                    <option value="{{ $opcion->iddetalle_tramite }}">{{ $opcion->nombre_detalle_tramite }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-danger">Adjuntar Informe en PDF <span class="text-danger">*</span></label>
                            <input type="file" wire:model="archivo_pdf" accept="application/pdf" class="form-control @error('archivo_pdf') is-invalid @enderror">
                            @error('archivo_pdf') <span class="text-danger small">{{ $message }}</span> @enderror
                            
                            <div wire:loading wire:target="archivo_pdf" class="mt-2">
                                <div class="progress"><div class="progress-bar progress-bar-striped progress-bar-animated bg-info" style="width: 100%">Subiendo...</div></div>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)">Cancelar</button>
                    <button type="button" wire:click="enviarInforme" class="btn btn-info text-white font-weight-bold" wire:loading.attr="disabled">
                        <span wire:loading.remove><i class="fas fa-paper-plane mr-1"></i> Enviar a Investigación</span>
                        <span wire:loading><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>