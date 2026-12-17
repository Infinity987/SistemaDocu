@extends('adminlte::page')

@section('title', 'Mis Proyectos Asignados')

@section('content_header')
    <div class="callout callout-primary border-left-0 border-right-0 border-top-0" style="border-bottom: 3px solid #007bff; border-radius: 0;">
        <section class="content-header p-0">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">
                            <i class="fas fa-chalkboard-teacher text-primary mr-2"></i> Mis Proyectos de Investigación 
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="#" class="text-muted">Inicio</a></li>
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
        
        @if($misProyectos->isEmpty())
            <div class="card border-0 shadow-sm text-center p-5">
                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Actualmente no tienes proyectos de investigación asignados como asesor.</h5>
                <p class="text-muted small">Cuando la administración te designe como asesor de un proyecto, aparecerá aquí con los detalles de los alumnos integrantes.</p>
            </div>
        @else
            <div class="row">
                @foreach($misProyectos as $proy)
                    <div class="col-md-12 mb-4">
                        <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0 !important;">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-book-reader mr-2"></i> {{ $proy->titulo_investigacion }}
                                </h5>
                                <span class="badge badge-light text-primary font-weight-bold px-3 py-2" style="border-radius: 20px;">
                                    {{ $proy->estado_texto }}
                                </span>
                            </div>
                            
                            <div class="card-body p-4">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p class="text-muted mb-1"><strong>Tipo de Trámite:</strong></p>
                                        <p class="font-weight-bold text-dark">
                                            <span class="badge {{ $proy->tipo_tramite_nombre == 'TÍTULO PROFESIONAL' ? 'badge-success' : 'badge-info' }}">
                                                {{ $proy->tipo_tramite_nombre }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-muted mb-1"><strong>Fecha de Asignación:</strong></p>
                                        <p class="font-weight-bold text-dark">
                                            <i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($proy->fecha_asignacion)->format('d/m/Y') }}
                                        </p>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <h6 class="font-weight-bold text-dark mb-3">
                                    <i class="fas fa-user-graduate text-primary mr-2"></i> Alumnos Integrantes del Proyecto:
                                </h6>
                                
                                @if(count($proy->alumnos) > 0)
                                    <div class="row">
                                        @foreach($proy->alumnos as $alumno)
                                            <div class="col-md-6 mb-2">
                                                <div class="d-flex align-items-center p-2 bg-light rounded" style="border-left: 4px solid #28a745;">
                                                    <i class="fas fa-user text-success mr-3 fa-lg"></i>
                                                    <span class="font-weight-bold text-dark">{{ $alumno }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle mr-2"></i> Este proyecto aún no tiene alumnos integrantes registrados.
                                    </div>
                                @endif

                                  {{-- ✅ NUEVA SECCIÓN: DOCUMENTO DEL PROYECTO --}}
                                <div class="row align-items-center bg-light p-3 rounded mb-3">
                                    <div class="col-md-8">
                                        <h6 class="font-weight-bold text-dark mb-1">
                                            <i class="fas fa-file-pdf text-danger mr-2"></i> Ejemplar del Proyecto de Investigación
                                        </h6>
                                        <small class="text-muted">Revisa el archivo adjunto por los alumnos para brindar tu asesoría.</small>
                                    </div>
                                    <div class="col-md-4 text-md-right mt-2 mt-md-0">
                                        @if($proy->ruta_proyecto_pdf)
                                            <a href="{{ route('documentario.proyecto.ver-pdf', $proy->id_proyecto) }}" target="_blank" class="btn btn-danger btn-block shadow-sm">
                                                <i class="fas fa-eye mr-1"></i> Ver Proyecto (PDF)
                                            </a>
                                        @else
                                            <span class="badge badge-secondary p-2 font-weight-normal">
                                                <i class="fas fa-minus-circle mr-1"></i> Sin archivo adjunto
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                                                {{-- ✅ NUEVA SECCIÓN: RESOLUCIÓN DIRECTORAL --}}
                                <div class="row align-items-center bg-light p-3 rounded mb-3 mt-3">
                                    <div class="col-md-8">
                                        <h6 class="font-weight-bold text-dark mb-1">
                                            <i class="fas fa-stamp text-success mr-2"></i> Resolución Directoral
                                        </h6>
                                        <small class="text-muted">Documento oficial de aprobación del proyecto.</small>
                                    </div>
                                    <div class="col-md-4 text-md-right mt-2 mt-md-0">
                                        @if($proy->iddocumentos_resolucion)
                                            @php
                                                $estadoRes = $proy->estado_resolucion ?? 0;
                                                $idParaDescargar = $proy->id_doc_para_descargar ?? $proy->iddocumentos_resolucion;
                                            @endphp

                                            @if(in_array($estadoRes, [3, 4]))
                                                <a href="{{ route('documentario.ver-pdf-sgd', $idParaDescargar) }}" target="_blank" class="btn btn-success btn-block shadow-sm">
                                                    <i class="fas fa-download mr-1"></i> Descargar Firmada
                                                </a>
                                            @else
                                                <span class="badge badge-warning p-2 font-weight-normal">
                                                    <i class="fas fa-clock mr-1"></i> En proceso de firma
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge badge-secondary p-2 font-weight-normal">
                                                <i class="fas fa-minus-circle mr-1"></i> No generada
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <hr class="my-4">

                                                               {{-- ✅ SECCIÓN: ACCIÓN PARA LECTORES INFORMANTES --}}
                                @if($proy->id_rol_proyecto == 3) {{-- Solo si es Informante --}}
                                    <div class="row align-items-center bg-light p-3 rounded mb-3 mt-3 border-left border-info" style="border-left-width: 4px !important;">
                                        <div class="col-md-8">
                                            <h6 class="font-weight-bold text-dark mb-1">
                                                <i class="fas fa-file-signature text-info mr-2"></i> Tu Rol: Lector Informante
                                            </h6>
                                            <small class="text-muted">Remite el informe de lectura consensuado a la Unidad de Investigación.</small>
                                        </div>
                                        <div class="col-md-4 text-md-right mt-2 mt-md-0">
                                            {{-- Llamamos al componente Livewire que acabamos de crear --}}
                                            @livewire('enviar-informe-informantes', ['proyectoId' => $proy->id_proyecto], key($proy->id_proyecto))
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@stop

@section('css')
    <style>
        .card:hover {
            transform: translateY(-3px);
            transition: transform 0.2s ease-in-out;
        }
    </style>
@stop