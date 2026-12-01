@extends('adminlte::page')

@section('title', "Observaciones - $rol->nombre_dependencia")

@section('content_header')
    <div class="callout callout-warning">
        <section class="content-header p-0">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1>
                            <i class="fas fa-exclamation-triangle"></i>
                            <i class="fas fa-eye"></i> -- OBSERVACIONES RECIBIDAS
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('documentario.mesapar.bandeja') }}">Bandeja</a></li>
                            <li class="breadcrumb-item active">Observaciones</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
    </div>
@stop

@section('content')
    <div class="container-fluid">

        {{-- Mensajes Flash --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Resumen Rápido --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card card-warning card-outline">
                    <div class="card-body text-center">
                        <h3 class="fw-bold text-warning mb-0">{{ count($observaciones) }}</h3>
                        <p class="text-muted mb-0"><i class="fas fa-clock me-1"></i> Observaciones Pendientes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-info card-outline">
                    <div class="card-body text-center">
                        <h3 class="fw-bold text-info mb-0">{{ $rol->nombre_dependencia }}</h3>
                        <p class="text-muted mb-0"><i class="fas fa-building me-1"></i> Su Dependencia</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-success card-outline">
                    <div class="card-body text-center">
                        <h3 class="fw-bold text-success mb-0">{{ Auth::user()->name }}</h3>
                        <p class="text-muted mb-0"><i class="fas fa-user me-1"></i> Sesión Activa</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabla de Observaciones --}}
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Documentos Observados (Pendientes de Subsanación)
                </h3>
            </div>
            <div class="card-body p-0">
                @if (count($observaciones) === 0)
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-muted">¡Excelente trabajo!</h4>
                        <p class="text-muted">No tienes observaciones pendientes por resolver.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead>
                                <tr style="background-color: #fff3cd; text-transform: uppercase;">
                                    <th class="text-center align-middle"><i class="fas fa-calendar"></i><br>FECHA OBS.</th>
                                    <th class="text-center align-middle"><i class="fas fa-building"></i><br>QUIEN OBSERVÓ</th>
                                    <th class="text-center align-middle"><i class="fas fa-folder-open"></i><br>N° EXPEDIENTE</th>
                                    <th class="text-center align-middle"><i class="fas fa-file-alt"></i><br>ASUNTO</th>
                                    <th class="text-center align-middle"><i class="fas fa-comment-dots"></i><br>MOTIVO DE OBSERVACIÓN</th>
                                    <th class="text-center align-middle"><i class="fas fa-paperclip"></i><br>ARCHIVOS</th>
                                    <th class="text-center align-middle">
    <i class="fas fa-cogs"></i><br>ACCIONES
    <br>
    <small class="text-muted" style="font-size: 0.65rem;">
        <i class="fas fa-edit text-primary"></i> Corregir &nbsp;|&nbsp; 
        <i class="fas fa-check-double text-warning"></i> Subsanar
    </small>
</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($observaciones as $obs)
                                    <tr>
                                        <td class="text-center align-middle">
                                            <small class="text-muted d-block">{{ \Carbon\Carbon::parse($obs->fecha_observacion)->format('d/m/Y') }}</small>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($obs->fecha_observacion)->format('H:i') }}</small>
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="badge badge-warning px-3 py-2">
                                                <i class="fas fa-building me-1"></i>
                                                {{ $obs->dependencia_que_observo }}
                                            </span>
                                        </td>
                                        <td class="text-center align-middle">
                                            <strong class="text-primary">{{ $obs->numero_de_exp }}</strong>
                                        </td>
                                        <td class="align-middle" style="max-width: 250px;">
                                            <span title="{{ $obs->asunto }}">{{ Str::limit($obs->asunto, 60) }}</span>
                                        </td>
                                        <td class="align-middle" style="max-width: 300px;">
                                            <div class="bg-light p-2 rounded border-start border-4 border-danger">
                                                <small class="text-dark">{{ Str::limit($obs->obs_descripcion, 100) }}</small>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            @if ($obs->nombrepdf)
                                                <a href="/documentos/documentos_director_pdf/{{ $obs->nombrepdf }}" 
                                                   target="_blank" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   title="Ver PDF del documento">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
    <div class="d-flex justify-content-center gap-1">
        {{-- ✅ NUEVO BOTÓN: Editar Documento (lleva a showEmitido) --}}
        <a href="{{ route('documentario.mesapar.showEmitido', $obs->iddocumentos) }}" 
           class="btn btn-sm btn-primary" 
           title="Editar documento para corregir la observación">
            <i class="fas fa-edit"></i>
        </a>

        {{-- Botón existente: Subsanar --}}
        <button type="button" 
                class="btn btn-sm btn-warning btn-subsanar" 
                data-bs-toggle="modal" 
                data-bs-target="#modalSubsanar"
                data-obs-id="{{ $obs->obs_id }}"
                data-iddocumentos="{{ $obs->iddocumentos }}"
                data-descripcion="{{ htmlspecialchars($obs->obs_descripcion) }}"
                data-expediente="{{ $obs->numero_de_exp }}"
                title="Marcar observación como resuelta">
            <i class="fas fa-check-double"></i>
        </button>
    </div>
</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ✅ MODAL DE SUBSANACIÓN --}}
    <div class="modal fade" id="modalSubsanar" tabindex="-1" aria-labelledby="modalSubsanarLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalSubsanarLabel">
                        <i class="fas fa-check-double me-2"></i> Subsanar Observación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('documentario.observaciones.subsanar') }}" method="POST" id="formSubsanar">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-1"></i>
                            Al subsanar esta observación, se registrará que usted ya atendió la solicitud de la dependencia que la emitió.
                        </div>

                        <input type="hidden" name="obs_id" id="sub_obs_id">
                        <input type="hidden" name="iddocumentos" id="sub_iddocumentos">

                        {{-- Resumen de la observación --}}
                        <div class="card mb-3">
                            <div class="card-body bg-light">
                                <h6 class="card-title text-muted">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Observación Recibida:
                                </h6>
                                <p class="mb-1"><strong>Expediente:</strong> <span id="sub_expediente"></span></p>
                                <p class="mb-0"><strong>Motivo:</strong> <span id="sub_descripcion" class="text-dark"></span></p>
                            </div>
                        </div>

                        {{-- Campo de comentario --}}
                        <div class="form-group">
                            <label for="comentario_subsanacion" class="fw-bold">
                                Comentario de Subsanación <small class="text-muted">(opcional)</small>
                            </label>
                            <textarea class="form-control" 
                                      id="comentario_subsanacion" 
                                      name="comentario_subsanacion" 
                                      rows="4" 
                                      placeholder="Ej: Se adjuntó el documento faltante y se corrigió el monto."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-success fw-bold">
                            <i class="fas fa-check-circle me-1"></i> Confirmar Subsanación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@stop

@section('css')
    <style>
        .table-hover tbody tr:hover {
            background-color: #fff9e6 !important;
        }
        .card-outline.card-warning {
            border-top-color: #ffc107;
        }
        .btn-subsanar {
            transition: all 0.3s;
        }
        .btn-subsanar:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(255, 193, 7, 0.3);
        }
    </style>
@stop

@section('js')

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Llenar el modal de subsanación con los datos de la observación seleccionada
        $(document).on('click', '.btn-subsanar', function() {
            let obsId = $(this).data('obs-id');
            let iddocumentos = $(this).data('iddocumentos');
            let descripcion = $(this).data('descripcion');
            let expediente = $(this).data('expediente');

            $('#sub_obs_id').val(obsId);
            $('#sub_iddocumentos').val(iddocumentos);
            $('#sub_expediente').text(expediente);
            $('#sub_descripcion').text(descripcion);
            $('#comentario_subsanacion').val('');
        });

        // Confirmación antes de enviar
        $('#formSubsanar').on('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: '¿Confirmar subsanación?',
                text: 'Esta acción marcará la observación como resuelta.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, subsanar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#formSubsanar').off('submit').trigger('submit.native');
                }
            });
        });

        // Alertas de sesión
        @if (session('success'))
            Swal.fire({
                title: "¡Excelente!",
                text: "{{ session('success') }}",
                icon: "success",
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                title: "Error",
                text: "{{ session('error') }}",
                icon: "error"
            });
        @endif
    </script>
@stop