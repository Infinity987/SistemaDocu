@extends('adminlte::page')

@section('title', 'Bachiller y Titulación')

@section('content_header')
    <div class="callout callout-info border-left-0 border-right-0 border-top-0"
        style="border-bottom: 3px solid #17a2b8; border-radius: 0;">
        <section class="content-header p-0">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">
                            <i class="fas fa-graduation-cap text-primary mr-2"></i> Trámites de Grados y Títulos
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="{{ route('egresado.index') }}"
                                    class="text-muted">Inicio</a></li>
                            <li class="breadcrumb-item active text-primary font-weight-bold">Grados y Títulos</li>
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
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
        @endif

        {{-- ========================================== --}}
        {{-- SISTEMA DE PESTAÑAS (TABS) --}}
        {{-- ========================================== --}}
        <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist" style="margin-bottom: -1px;">
            <li class="nav-item">
                <a class="nav-link active font-weight-bold" id="tab-bachiller" data-toggle="pill" href="#content-bachiller"
                    role="tab" aria-controls="content-bachiller" aria-selected="true">
                    <i class="fas fa-user-graduate mr-1"></i> Grado de Bachiller
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold" id="tab-titulo" data-toggle="pill" href="#content-titulo"
                    role="tab" aria-controls="content-titulo" aria-selected="false">
                    <i class="fas fa-award mr-1"></i> Título Profesional
                </a>
            </li>
            {{-- ✅ NUEVA PESTAÑA: PROYECTOS DE INVESTIGACIÓN --}}
            <li class="nav-item">
                <a class="nav-link font-weight-bold" id="tab-proyectos" data-toggle="pill" href="#content-proyectos"
                    role="tab" aria-controls="content-proyectos" aria-selected="false">
                    <i class="fas fa-flask mr-1"></i> Mis Proyectos de Investigación
                </a>
            </li>
        </ul>

        <div class="card-body p-4" style="background-color: #f8f9fa;">
            <div class="tab-content" id="custom-tabs-one-tabContent">

                {{-- ========================================== --}}
                {{-- PESTAÑA 1: BACHILLER --}}
                {{-- ========================================== --}}
                @php $tramiteBachiller = $tramites->firstWhere('tipo', 'bachiller'); @endphp
                <div class="tab-pane fade show active" id="content-bachiller" role="tabpanel"
                    aria-labelledby="tab-bachiller">
                    @if ($tramiteBachiller)
                        @include('partials.tramite-card', [
                            'tramite' => $tramiteBachiller,
                            'color' => 'primary',
                            'icon' => 'fa-user-graduate',
                        ])
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-info-circle fa-3x mb-3 text-gray-400"></i>
                            <h5>No hay trámites de Bachiller disponibles en este momento.</h5>
                        </div>
                    @endif
                </div>

                {{-- ========================================== --}}
                {{-- PESTAÑA 2: TÍTULO PROFESIONAL --}}
                {{-- ========================================== --}}
                @php $tramiteTitulo = $tramites->firstWhere('tipo', 'titulo'); @endphp
                <div class="tab-pane fade" id="content-titulo" role="tabpanel" aria-labelledby="tab-titulo">
                    @if ($tramiteTitulo)
                        @include('partials.tramite-card', [
                            'tramite' => $tramiteTitulo,
                            'color' => 'success',
                            'icon' => 'fa-award',
                        ])
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-info-circle fa-3x mb-3 text-gray-400"></i>
                            <h5>No hay trámites de Título disponibles en este momento.</h5>
                        </div>
                    @endif
                </div>

               {{-- ✅ NUEVO CONTENIDO: PESTAÑA DE PROYECTOS --}}
<div class="tab-pane fade" id="content-proyectos" role="tabpanel" aria-labelledby="tab-proyectos">
            <div class="p-2">
                
                {{-- Botón para alternar entre "Ver mis proyectos" y "Solicitar nuevo" --}}
                <<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="text-primary font-weight-bold mb-0"><i class="fas fa-flask mr-2"></i> Mis Proyectos de Investigación</h5>
    <button class="btn btn-success" data-toggle="modal" data-target="#modalSolicitarProyecto">
        <i class="fas fa-plus-circle mr-1"></i> Registrar Nuevo Proyecto
    </button>
</div>

                {{-- Lista de Proyectos Existentes (Solo Lectura) --}}
                @if ($misProyectos->isEmpty())
                    <div class="card border-0 shadow-sm text-center p-5">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aún no tienes proyectos de investigación registrados.</h5>
                        <p class="text-muted small">Haz clic en el botón "Solicitar / Subsanar Proyecto" para iniciar tu trámite o atender una observación.</p>
                    </div>
                @else
                  <div class="table-responsive bg-white rounded shadow-sm p-3">
    <table class="table table-hover align-middle">
        <thead class="bg-light">
            <tr>
                <th style="width: 4%">ID</th>
                <th style="width: 20%">Título de Investigación</th>
                <th style="width: 10%">Tipo</th>
                <th style="width: 12%">Asesor</th>
                <th style="width: 10%" class="text-center">Estado</th>
                <th style="width: 8%" class="text-center">Proyecto</th>
                <th style="width: 10%" class="text-center">Informe Informantes</th>
                <th style="width: 10%" class="text-center">Turnitin</th>
                <th style="width: 10%" class="text-center">Resolución</th>
                <th style="width: 6%" class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($misProyectos as $proy)
                <tr>
                    <td class="font-weight-bold text-muted">#{{ $proy->id_proyecto }}</td>
                    <td class="font-weight-bold text-dark">{{ Str::limit($proy->titulo_investigacion, 50) }}</td>
                    <td>
                        <span class="badge {{ $proy->tipo_tramite_nombre == 'TÍTULO PROFESIONAL' ? 'badge-success' : 'badge-info' }}">
                            {{ $proy->tipo_tramite_nombre }}
                        </span>
                    </td>
                    <td>
                        <i class="fas fa-user-tie text-primary mr-1"></i> {{ $proy->nombre_asesor }}
                    </td>
                    
                    {{-- ESTADO --}}
                    <td class="text-center">
                        @if ($proy->estado == 0)
                            <span class="badge badge-warning p-2">EN REVISIÓN</span>
                        @elseif ($proy->estado == 1)
                            <span class="badge badge-info p-2">REGISTRADO</span>
                        @elseif ($proy->estado == 2)
                            <span class="badge badge-primary p-2">EN EVALUACIÓN</span>
                        @elseif ($proy->estado == 3)
                            <span class="badge badge-info p-2">APTO SUSTENTACIÓN</span>
                        @elseif ($proy->estado == 4)
                            <span class="badge badge-success p-2">APROBADO</span>
                        @elseif ($proy->estado == 5)
                            <span class="badge badge-danger p-2">OBSERVADO</span>
                        @else
                            <span class="badge badge-secondary p-2">{{ strtoupper($proy->estado_texto) }}</span>
                        @endif
                    </td>

                    {{-- PROYECTO PDF --}}
                    <td class="text-center">
                        @if($proy->ruta_proyecto_pdf)
                            <a href="{{ route('egresado.proyecto.ver-pdf', $proy->id_proyecto) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Ver Proyecto PDF">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                        @else
                            <span class="text-muted small"><i class="fas fa-minus-circle"></i></span>
                        @endif
                    </td>

                    {{-- ✅ NUEVO: INFORME DE INFORMANTES --}}
                    <td class="text-center">
                        @if($proy->iddocumentos_informe_informantes)
                            @php
                                $estadoInf = $proy->estado_informe ?? 0;
                                $idDocInforme = $proy->id_doc_informe_para_descargar ?? $proy->iddocumentos_informe_informantes;
                            @endphp

                            @if(in_array($estadoInf, [2, 3, 4]))
                                <a href="{{ route('documentario.ver-pdf-sgd', $idDocInforme) }}" target="_blank" class="btn btn-sm btn-info" title="Descargar Informe de Informantes">
                                    <i class="fas fa-file-contract mr-1"></i> Ver
                                </a>
                            @elseif($estadoInf == 1)
                                <span class="badge badge-warning p-1" title="Informe enviado, en proceso de recepción">
                                    <i class="fas fa-clock mr-1"></i> En proceso
                                </span>
                            @else
                                <span class="text-muted small"><i class="fas fa-hourglass-start mr-1"></i> Pendiente</span>
                            @endif
                        @else
                            <span class="text-muted small"><i class="fas fa-hourglass-start mr-1"></i> Pendiente</span>
                        @endif
                    </td>

                    {{-- ✅ NUEVO: TURNITIN --}}
                    <td class="text-center">
                        @if($proy->porcentaje_similitud !== null && $proy->porcentaje_similitud !== '')
                            <div class="d-flex flex-column align-items-center">
                                <span class="badge {{ $proy->porcentaje_similitud <= 20 ? 'badge-success' : ($proy->porcentaje_similitud <= 30 ? 'badge-warning' : 'badge-danger') }} p-1" style="font-size: 0.8rem;">
                                    {{ $proy->porcentaje_similitud }}%
                                </span>
                                @if($proy->archivo_reporte_turnitin)
                                    <a href="{{ asset('documentos/documentos_director_pdf/' . $proy->archivo_reporte_turnitin) }}" target="_blank" class="btn btn-sm btn-outline-warning mt-1 p-0 px-1" title="Ver Reporte Turnitin" style="font-size: 0.7rem;">
                                        <i class="fas fa-file-pdf"></i> Reporte
                                    </a>
                                @endif
                            </div>
                        @else
                            <span class="text-muted small"><i class="fas fa-hourglass-start mr-1"></i> Pendiente</span>
                        @endif
                    </td>

                    {{-- RESOLUCIÓN --}}
                    <td class="text-center">
                        @if($proy->iddocumentos_resolucion)
                            @php
                                $estadoRes = $proy->estado_resolucion ?? 0;
                                $idParaDescargar = $proy->id_doc_resolucion_para_descargar ?? $proy->iddocumentos_resolucion;
                            @endphp

                            @if(in_array($estadoRes, [3, 4]))
                                <a href="{{ route('documentario.ver-pdf-sgd', $idParaDescargar) }}" target="_blank" class="btn btn-sm btn-success font-weight-bold" title="Descargar Resolución Firmada">
                                    <i class="fas fa-file-signature mr-1"></i> Descargar
                                </a>
                            @else
                                <span class="badge badge-warning p-1" title="En proceso de firma por el Director">
                                    <i class="fas fa-clock mr-1"></i> En Firma
                                </span>
                            @endif
                        @else
                            <span class="text-muted small"><i class="fas fa-hourglass-start mr-1"></i> Pendiente</span>
                        @endif
                    </td>

                    {{-- ACCIONES --}}
                    <td class="text-center">
                        @if($proy->estado == 5)
                            <button class="btn btn-sm btn-warning text-dark font-weight-bold" data-toggle="modal" data-target="#modalSolicitarProyecto" title="Atender la observación">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Subsanar
                            </button>
                        @elseif($proy->estado == 0 || $proy->estado == 1)
                            @if($proy->iddocumentos_vinculado)
                                <a href="{{ route('documentario.searchDocu.index') }}?doc={{ $proy->iddocumentos_vinculado }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Ver expediente en SGD">
                                    <i class="fas fa-eye"></i>
                                </a>
                            @else
                                <span class="text-muted small">Pendiente</span>
                            @endif
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
                @endif

            </div>
        </div>

        {{-- MODAL PARA SOLICITAR O SUBSANAR PROYECTO --}}
        <div wire:ignore.self class="modal fade" id="modalSolicitarProyecto" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-file-signature mr-2"></i> Gestión de Proyecto de Investigación</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-0">
                        {{-- Aquí se cargará dinámicamente el formulario de registro o el de subsanación --}}
                        @livewire('solicitar-proyecto-egresado')
                    </div>
                </div>
            </div>
        </div>

{{-- MODAL PARA SOLICITAR NUEVO PROYECTO --}}
<div wire:ignore.self class="modal fade" id="modalSolicitarProyecto" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-file-signature mr-2"></i> Solicitar Aprobación de Proyecto</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                {{-- Aquí incrustamos el Livewire que acabamos de crear --}}
                @livewire('solicitar-proyecto-egresado')
            </div>
        </div>
    </div>
</div>

            </div>
        </div>
    </div>
    </div>
@stop

@section('css')
    <style>
        /* Estilos para las pestañas */
        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #6c757d;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            color: #007bff;
            border-bottom-color: #cce5ff;
        }

        .nav-tabs .nav-link.active {
            color: #007bff;
            border-bottom: 3px solid #007bff;
            background-color: transparent;
            font-weight: 700;
        }

        /* Estilos para la tarjeta del trámite */
        .tramite-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .tramite-card:hover {
            transform: translateY(-3px);
        }

        .requisito-item {
            background-color: #ffffff;
            border-left: 4px solid #007bff;
            border-radius: 6px;
            padding: 12px 15px;
            margin-bottom: 10px;
            transition: all 0.2s;
        }

        .requisito-item:hover {
            background-color: #f1f5f9;
            border-left-color: #0056b3;
        }

        .badge-estado {
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
    </style>
@stop

@section('js')
    <script>
        // Manejar clic en "Iniciar Trámite" o "Iniciar Requisito"
        $(document).on('click', '.btn-iniciar-tramite', function() {
            let tramiteId = $(this).data('tramite-id');
            let tramiteNombre = $(this).data('tramite-nombre');
            let requisitoId = $(this).data('requisito-id');
            let requisitoNombre = $(this).data('requisito-nombre');

            let mensaje = requisitoId ?
                `<p class="mb-2">Vas a solicitar el requisito:</p>
               <p class="alert alert-info py-2 mb-3"><strong>${requisitoNombre}</strong></p>
               <p class="text-muted small mb-0">Se abrirá el formulario de creación de documento pre-llenado.</p>` :
                `<p class="mb-3">Estás a punto de iniciar el proceso de <strong>${tramiteNombre}</strong>.</p>
               <p class="text-muted small mb-0">Primero deberás completar todos los requisitos individuales.</p>`;

            Swal.fire({
                title: '¿Confirmar inicio?',
                html: mensaje,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-check mr-1"></i> Sí, continuar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirigir al formulario de creación de documento con parámetros
                    let url = "{{ route('documentario.mesapar.index') }}";
                    let params = [];
                    if (tramiteId) params.push(`tramite_id=${tramiteId}`);
                    if (requisitoId) params.push(`requisito_id=${requisitoId}`);

                    if (params.length > 0) {
                        url += '?' + params.join('&');
                    }

                    window.location.href = url;
                }
            });
        });

        // Manejar clic en "Subsanar" (cuando está observado)
        $(document).on('click', '.btn-subsanar', function() {
            let solicitudId = $(this).data('solicitud-id');
            let requisitoId = $(this).data('requisito-id');

            Swal.fire({
                title: 'Subsanar requisito',
                html: `<p>Se abrirá el formulario para corregir las observaciones.</p>
                   <p class="text-danger small"><i class="fas fa-exclamation-triangle"></i> Revisa las observaciones antes de reenviar.</p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-edit mr-1"></i> Subsanar ahora',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('documentario.mesapar.index') }}?requisito_id=" +
                        requisitoId + "&subsanar=" + solicitudId;
                }
            });
        });

        document.addEventListener('livewire:load', function () {
        Livewire.on('swal:success', (data) => {
            Swal.fire({
                title: data[0].title,
                text: data[0].text,
                icon: 'success',
                confirmButtonColor: '#28a745'
            });
            $('#modalSolicitarProyecto').modal('hide');
            
            // Opcional: Recargar la página para mostrar el nuevo proyecto en la tabla
            setTimeout(() => { window.location.reload(); }, 1500);
        });
    });
    </script>
    
@stop
