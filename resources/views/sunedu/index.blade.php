@extends('adminlte::page')

@section('title', 'Configuración SUNEDU')

@section('content_header')
    <div class="callout callout-primary border-left-0 border-right-0 border-top-0" style="border-bottom: 3px solid #007bff; border-radius: 0;">
        <section class="content-header p-0">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">
                            <i class="fas fa-university text-primary mr-2"></i> Gestión SUNEDU - Grados y Títulos
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="#" class="text-muted">Inicio</a></li>
                            <li class="breadcrumb-item active text-primary font-weight-bold">Configuración SUNEDU</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
    </div>
@stop

@section('content')
    <div class="container-fluid">
        
        {{-- ========================================== --}}
        {{-- PESTAÑAS DE NAVEGACIÓN --}}
        {{-- ========================================== --}}
        <ul class="nav nav-tabs" id="suneduTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="config-tab" data-toggle="tab" href="#configuracion" role="tab" aria-controls="configuracion" aria-selected="true">
                    <i class="fas fa-university mr-1"></i> 1. Configuración Institucional
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="ficha-tab" data-toggle="tab" href="#ficha" role="tab" aria-controls="ficha" aria-selected="false">
                    <i class="fas fa-user-graduate mr-1"></i> 2. Ficha de Graduado SUNEDU
                </a>
            </li>
                        <li class="nav-item">
                <a class="nav-link" id="excel-tab" data-toggle="tab" href="#excel" role="tab" aria-controls="excel" aria-selected="false">
                    <i class="fas fa-file-excel mr-1"></i> 3. Generar Excel SUNEDU
                </a>
            </li>
        </ul>

        {{-- ========================================== --}}
        {{-- CONTENIDO DE LAS PESTAÑAS --}}
        {{-- ========================================== --}}
        <div class="tab-content" id="suneduTabsContent">
            
            {{-- PESTAÑA 1: CONFIGURACIÓN INSTITUCIONAL --}}
            <div class="tab-pane fade show active" id="configuracion" role="tabpanel" aria-labelledby="config-tab">
                <div class="p-4">
                    @livewire('configuracion-institucional')
                </div>
            </div>

            {{-- PESTAÑA 2: FICHA DE GRADUADO SUNEDU --}}
            <div class="tab-pane fade" id="ficha" role="tabpanel" aria-labelledby="ficha-tab">
                <div class="p-4">
                    {{-- Aquí cargaremos el nuevo Livewire que crearemos --}}
                    @livewire('ficha-graduado-sunedu')
                </div>
            </div>

            {{-- PESTAÑA 3: GENERAR EXCEL (Deshabilitada por ahora) --}}
                        {{-- PESTAÑA 3: GENERAR EXCEL --}}
            <div class="tab-pane fade" id="excel" role="tabpanel" aria-labelledby="excel-tab">
                <div class="p-4">
                    @livewire('lista-registros-sunedu')
                </div>
            </div>

        </div>

    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('bs-stepper/css/bs-stepper.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('select2/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('select2-bootstrap4-theme/select2-bootstrap4.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}" />
    @livewireStyles
    
    <style>
        /* Estilos personalizados para las pestañas */
        .nav-tabs .nav-link {
            font-weight: 600;
            color: #6c757d;
            border: 1px solid #dee2e6;
            border-bottom: none;
            margin-right: 2px;
            padding: 12px 20px;
        }
        
        .nav-tabs .nav-link.active {
            color: #007bff;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
        }
        
        .nav-tabs .nav-link:hover:not(.disabled) {
            border-color: #e9ecef #e9ecef #dee2e6;
            color: #007bff;
        }
        
        .nav-tabs .nav-link.disabled {
            color: #adb5bd;
            cursor: not-allowed;
        }
        
        .tab-content {
            border: 1px solid #dee2e6;
            border-top: none;
            background-color: #fff;
            min-height: 500px;
        }
    </style>
@stop

@section('js')
    <script src="{{ asset('bs-stepper/js/bs-stepper.min.js') }}"></script>
    <script src="{{ asset('select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('sweetalert2/sweetalert2.min.js') }}"></script>
    @livewireScripts
    
    <script>
        @if (session('success'))
            Swal.fire({
                title: "¡BUEN TRABAJO!",
                text: "{{ session('success') }}",
                icon: "success"
            });
        @endif

        @if (session('error'))
            Swal.fire({
                title: "Error!",
                text: "{{ session('error') }}",
                icon: "error"
            });
        @endif
    </script>
@stop