{{-- resources/views/partials/tramite-card.blade.php --}}
@props(['tramite', 'color', 'icon'])

<div class="card tramite-card shadow-sm">
    {{-- Header del trámite --}}
    <div class="card-header bg-{{ $color }} text-white" style="border-radius: 12px 12px 0 0;">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas {{ $icon }} mr-2"></i> {{ $tramite->nombre }}
            </h4>
            @if($tramite->solicitud)
                @php
                    $badgeClass = match($tramite->solicitud->estado) {
                        'finalizado' => 'badge-success',
                        'en_proceso' => 'badge-info',
                        'observado'  => 'badge-danger',
                        'cancelado'  => 'badge-secondary',
                        default      => 'badge-warning'
                    };
                @endphp
                <span class="badge badge-estado {{ $badgeClass }}">
                    {{ strtoupper(str_replace('_', ' ', $tramite->solicitud->estado)) }}
                </span>
            @else
                <span class="badge badge-estado badge-warning">NO INICIADO</span>
            @endif
        </div>
        @if($tramite->descripcion)
            <p class="mb-0 mt-2 small opacity-75">{{ $tramite->descripcion }}</p>
        @endif
    </div>

    {{-- Body con requisitos --}}
    <div class="card-body p-4">
        <h6 class="text-muted mb-3">
            <i class="fas fa-clipboard-list mr-1"></i> Requisitos del trámite:
        </h6>

        @forelse($tramite->requisitos as $requisito)
            @php
                // Buscar si el usuario ya tiene solicitud para este requisito
                $sol = $tramite->solicitudesPorRequisito[$requisito->id] ?? null;

                // Definir estado visual según la solicitud
                if ($sol) {
                    $estadoClase = match($sol->estado) {
                        'finalizado' => 'list-group-item-success',
                        'en_proceso' => 'list-group-item-info',
                        'observado'  => 'list-group-item-danger',
                        'cancelado'  => 'list-group-item-secondary',
                        default      => 'list-group-item-warning'
                    };
                    $iconoEstado = match($sol->estado) {
                        'finalizado' => 'fa-check-circle text-success',
                        'en_proceso' => 'fa-spinner fa-spin text-info',
                        'observado'  => 'fa-exclamation-triangle text-danger',
                        'cancelado'  => 'fa-times-circle text-secondary',
                        default      => 'fa-clock text-warning'
                    };
                    $textoEstado = strtoupper(str_replace('_', ' ', $sol->estado));
                } else {
                    $estadoClase = 'list-group-item-light';
                    $iconoEstado = 'fa-circle text-muted';
                    $textoEstado = 'PENDIENTE DE INICIAR';
                }
            @endphp

            <div class="list-group-item {{ $estadoClase }} border-left-0 border-right-0 border-top-0 rounded mb-2 px-3 py-3"
                 style="transition: all 0.2s;">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h6 class="mb-1 font-weight-bold">
                            <i class="fas {{ $iconoEstado }} mr-2"></i>
                            <span class="badge badge-{{ $color }} mr-2">{{ $requisito->codigo_requisito }}</span>
                            {{ $requisito->nombre_requisito }}
                        </h6>

                        @if($requisito->descripcion)
                            <small class="text-muted d-block mt-1">
                                <i class="fas fa-info-circle mr-1"></i>
                                {{ Str::limit($requisito->descripcion, 120) }}
                            </small>
                        @endif

                        {{-- Información extra si ya hay solicitud --}}
                        @if($sol)
                            <div class="mt-2 small">
                                @if($sol->fecha_solicitud)
                                    <span class="text-muted mr-3">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        Solicitado: {{ \Carbon\Carbon::parse($sol->fecha_solicitud)->format('d/m/Y') }}
                                    </span>
                                @endif
                                @if($sol->fecha_finalizacion)
                                    <span class="text-success">
                                        <i class="fas fa-check-double mr-1"></i>
                                        Finalizado: {{ \Carbon\Carbon::parse($sol->fecha_finalizacion)->format('d/m/Y') }}
                                    </span>
                                @endif
                                @if($sol->observaciones && $sol->estado === 'observado')
                                    <div class="alert alert-danger mt-2 mb-0 py-1 px-2 small">
                                        <i class="fas fa-comment-alt mr-1"></i>
                                        <strong>Observación:</strong> {{ $sol->observaciones }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Badge de estado --}}
                    <div class="ml-3 text-right">
                        <span class="badge badge-estado {{ $sol ? str_replace('list-group-item-', 'badge-', $estadoClase) : 'badge-light text-muted' }}">
                            {{ $textoEstado }}
                        </span>

                        {{-- Botón para iniciar si no existe solicitud --}}
                        @if(!$sol)
                            <br>
                            <button type="button"
                                    class="btn btn-sm btn-outline-{{ $color }} mt-2 btn-iniciar-tramite"
                                    data-tramite-id="{{ $tramite->id }}"
                                    data-tramite-nombre="{{ $tramite->nombre }}"
                                    data-requisito-id="{{ $requisito->id }}"
                                    data-requisito-nombre="{{ $requisito->nombre_requisito }}">
                                <i class="fas fa-play mr-1"></i> Iniciar
                            </button>
                        @elseif($sol->estado === 'observado')
                            <br>
                            <button type="button"
                                    class="btn btn-sm btn-outline-danger mt-2 btn-subsanar"
                                    data-solicitud-id="{{ $sol->id }}"
                                    data-requisito-id="{{ $requisito->id }}">
                                <i class="fas fa-edit mr-1"></i> Subsanar
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="fas fa-inbox fa-2x mb-2"></i>
                <p>No hay requisitos configurados para este trámite.</p>
            </div>
        @endforelse

        {{-- Botón general para iniciar el trámite completo (si no existe ninguna solicitud) --}}
        @if(!$tramite->solicitud)
            <div class="text-center mt-4">
                <button type="button"
                        class="btn btn-lg btn-{{ $color }} btn-iniciar-tramite shadow"
                        data-tramite-id="{{ $tramite->id }}"
                        data-tramite-nombre="{{ $tramite->nombre }}">
                    <i class="fas fa-play-circle mr-2"></i> Iniciar Trámite de {{ class_basename($tramite->nombre) }}
                </button>
            </div>
        @endif
    </div>
</div>
