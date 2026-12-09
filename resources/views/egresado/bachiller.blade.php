@extends('adminlte::page')

@section('title', 'Bachiller/Titulación')

@section('content_header')
    <div class="callout callout-info">
        <section class="content-header p-0">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1>
                            <i class="fas fa-graduation-cap"></i> - TRÁMITES DE GRADOS Y TÍTULOS
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('egresado.index') }}">Inicio</a></li>
                            <li class="breadcrumb-item active">Bachiller/Titulación</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
    </div>
@stop

@section('content')
    <div class="container-fluid">
        
        {{-- Mensajes de sesión --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Tarjetas de Trámites --}}
        <div class="row">
            @foreach ($tramites as $tramite)
                <div class="col-md-6 mb-4">
                    <div class="card {{ $tramite->tipo === 'bachiller' ? 'card-primary' : 'card-success' }} card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas {{ $tramite->tipo === 'bachiller' ? 'fa-graduation-cap' : 'fa-award' }}"></i>
                                {{ $tramite->nombre }}
                            </h3>
                            <div class="card-tools">
                                @if ($tramite->solicitud)
                                    @php
                                        $estadoClass = match($tramite->solicitud->estado) {
                                            'pendiente' => 'badge-warning',
                                            'en_proceso' => 'badge-info',
                                            'observado' => 'badge-danger',
                                            'finalizado' => 'badge-success',
                                            'cancelado' => 'badge-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $estadoClass }}">{{ strtoupper(str_replace('_', ' ', $tramite->solicitud->estado)) }}</span>
                                @else
                                    <span class="badge badge-secondary">NO INICIADO</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">{{ $tramite->descripcion }}</p>
                            
                            @if ($tramite->plazo_maximo_dias)
                                <p class="small">
                                    <i class="fas fa-clock text-info"></i> 
                                    <strong>Plazo máximo:</strong> {{ $tramite->plazo_maximo_dias }} días hábiles
                                </p>
                            @endif

                            {{-- Lista de Requisitos --}}
                            <h6 class="mt-3 mb-2">
                                <i class="fas fa-list-check"></i> Requisitos:
                            </h6>
                            <ul class="list-group list-group-flush">
                                @foreach ($tramite->requisitos as $requisito)
                                    <li class="list-group-item d-flex align-items-start px-0">
                                        <span class="badge badge-primary mr-2">{{ $requisito->codigo_requisito }}</span>
                                        <div>
                                            <strong>{{ $requisito->nombre_requisito }}</strong>
                                            @if ($requisito->descripcion)
                                                <br>
                                                <small class="text-muted">{{ $requisito->descripcion }}</small>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            {{-- Botón de Acción --}}
                            <div class="mt-3">
                                @if ($tramite->solicitud)
                                    @if ($tramite->solicitud->estado === 'finalizado')
                                        <button class="btn btn-success btn-block" disabled>
                                            <i class="fas fa-check-circle"></i> Trámite Finalizado
                                        </button>
                                    @elseif ($tramite->solicitud->estado === 'observado')
                                        <a href="{{ route('documentario.observaciones.index') }}" class="btn btn-warning btn-block">
                                            <i class="fas fa-exclamation-triangle"></i> Ver Observación
                                        </a>
                                    @else
                                        <button class="btn btn-info btn-block" disabled>
                                            <i class="fas fa-spinner fa-spin"></i> En Proceso
                                        </button>
                                    @endif
                                @else
                                    <button class="btn btn-primary btn-block btn-iniciar-tramite" 
                                            data-tramite-id="{{ $tramite->id }}"
                                            data-tramite-nombre="{{ $tramite->nombre }}">
                                        <i class="fas fa-play-circle"></i> Iniciar Trámite
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@stop

@section('css')
    <style>
        .card-outline {
            border-top: 3px solid;
        }
        .card-primary.card-outline {
            border-top-color: #007bff;
        }
        .card-success.card-outline {
            border-top-color: #28a745;
        }
        .list-group-item {
            border: none;
            border-bottom: 1px solid #f0f0f0;
        }
        .badge-primary {
            background-color: #007bff;
            min-width: 25px;
        }
    </style>
@stop

@section('js')
    <script>
        // Manejar clic en "Iniciar Trámite"
        $(document).on('click', '.btn-iniciar-tramite', function() {
            let tramiteId = $(this).data('tramite-id');
            let tramiteNombre = $(this).data('tramite-nombre');

            Swal.fire({
                title: '¿Iniciar trámite?',
                html: `<p>Estás a punto de iniciar el trámite de <strong>${tramiteNombre}</strong>.</p>
                       <p class="text-muted small">Se te solicitarán los documentos requeridos.</p>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, iniciar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Aquí redirigiremos al formulario de solicitud
                    // Por ahora, mostramos un mensaje
                    Swal.fire({
                        title: 'Próximamente',
                        text: 'El formulario de solicitud estará disponible en la siguiente fase.',
                        icon: 'info',
                        timer: 3000,
                        showConfirmButton: false
                    });
                }
            });
        });
    </script>
@stop