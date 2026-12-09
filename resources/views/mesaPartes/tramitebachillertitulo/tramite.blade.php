@extends('adminlte::page')

@section('title', 'Gestión de Trámites Académicos')

@section('content_header')
    <div class="callout callout-info">
        <section class="content-header p-0">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1>
                            <i class="fas fa-graduation-cap"></i> - GESTIÓN DE TRÁMITES ACADÉMICOS
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item active">Trámites Bachiller/Título</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
    </div>
@stop

@section('content')
    <div class="container-fluid">
        
        {{-- Mensajes --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        {{-- Tarjetas de Trámites --}}
        <div class="row">
            @forelse ($tramites as $tramite)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card {{ $tramite->tipo === 'bachiller' ? 'card-primary' : ($tramite->tipo === 'titulo' ? 'card-success' : 'card-info') }} card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas {{ $tramite->tipo === 'bachiller' ? 'fa-graduation-cap' : ($tramite->tipo === 'titulo' ? 'fa-award' : 'fa-file-alt') }}"></i>
                                {{ $tramite->nombre }}
                            </h3>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">{{ Str::limit($tramite->descripcion, 100) }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge badge-info">
                                    <i class="fas fa-list"></i> {{ $tramite->total_requisitos }} Requisitos
                                </span>
                                @if ($tramite->plazo_maximo_dias)
                                    <span class="badge badge-warning">
                                        <i class="fas fa-clock"></i> {{ $tramite->plazo_maximo_dias }} días
                                    </span>
                                @endif
                            </div>

                            <p class="small">
                                <strong>Código:</strong> {{ $tramite->codigo }}<br>
                                <strong>Tipo:</strong> {{ ucfirst($tramite->tipo) }}
                            </p>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('documentario.bachillertitulo.requisitos', $tramite->id) }}" 
                               class="btn btn-primary btn-block">
                                <i class="fas fa-cogs"></i> Gestionar Requisitos
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <h4>No hay trámites académicos registrados</h4>
                        <p class="mb-0">Contacte al administrador del sistema para configurar los trámites disponibles.</p>
                    </div>
                </div>
            @endforelse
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
        .card-info.card-outline {
            border-top-color: #17a2b8;
        }
    </style>
@stop