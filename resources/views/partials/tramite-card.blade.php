{{-- resources/views/egresado/partials/tramite-card.blade.php --}}

<div class="card tramite-card">
    <div class="card-header bg-{{ $color }} text-white d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0 !important;">
        <h4 class="card-title mb-0">
            <i class="fas {{ $icon }} mr-2"></i> {{ $tramite->nombre }}
        </h4>
        @if ($tramite->solicitud)
            @php
                $estadoClass = match($tramite->solicitud->estado) {
                    'pendiente' => 'bg-warning text-dark',
                    'en_proceso' => 'bg-info',
                    'observado' => 'bg-danger',
                    'finalizado' => 'bg-success',
                    'cancelado' => 'bg-secondary',
                };
            @endphp
            <span class="badge badge-estado {{ $estadoClass }}">
                {{ strtoupper(str_replace('_', ' ', $tramite->solicitud->estado)) }}
            </span>
        @else
            <span class="badge badge-estado bg-secondary">NO INICIADO</span>
        @endif
    </div>
    
    <div class="card-body p-4">
        <p class="text-muted mb-4" style="line-height: 1.6;">{{ $tramite->descripcion }}</p>
        
        @if ($tramite->plazo_maximo_dias)
            <div class="alert alert-{{ $color }} bg-opacity-10 border-0 mb-4" style="background-color: rgba(0,0,0,0.03);">
                <i class="fas fa-clock mr-2"></i> 
                <strong>Plazo máximo de atención:</strong> {{ $tramite->plazo_maximo_dias }} días hábiles
            </div>
        @endif

        <h6 class="font-weight-bold text-dark mb-3">
            <i class="fas fa-list-check text-{{ $color }} mr-2"></i> Requisitos Obligatorios:
        </h6>
        
        <div class="mb-4">
            @foreach ($tramite->requisitos as $requisito)
                <div class="requisito-item d-flex align-items-start">
                    <span class="badge bg-{{ $color }} text-white mr-3 mt-1" style="min-width: 30px;">{{ $requisito->codigo_requisito }}</span>
                    <div>
                        <strong class="text-dark d-block mb-1">{{ $requisito->nombre_requisito }}</strong>
                        @if ($requisito->descripcion)
                            <small class="text-muted" style="line-height: 1.4;">
                                <i class="fas fa-info-circle mr-1"></i> {{ $requisito->descripcion }}
                            </small>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <hr class="my-4">

        {{-- Botón de Acción --}}
        <div class="text-right">
            @if ($tramite->solicitud)
                @if ($tramite->solicitud->estado === 'finalizado')
                    <button class="btn btn-success btn-lg px-4" disabled>
                        <i class="fas fa-check-circle mr-2"></i> Trámite Finalizado
                    </button>
                @elseif ($tramite->solicitud->estado === 'observado')
                    <a href="{{ route('documentario.observaciones.index') }}" class="btn btn-warning btn-lg px-4">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Ver Observación y Subsanar
                    </a>
                @else
                    <button class="btn btn-info btn-lg px-4" disabled>
                        <i class="fas fa-spinner fa-spin mr-2"></i> En Proceso de Evaluación
                    </button>
                @endif
            @else
                <button class="btn btn-{{ $color }} btn-lg px-4 shadow-sm btn-iniciar-tramite" 
                        data-tramite-id="{{ $tramite->id }}"
                        data-tramite-nombre="{{ $tramite->nombre }}">
                    <i class="fas fa-play-circle mr-2"></i> Iniciar Trámite
                </button>
            @endif
        </div>
    </div>
</div>