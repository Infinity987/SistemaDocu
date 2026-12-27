@extends('adminlte::page')

@section('title', 'Gestión de Trámites Académicos')

@section('content_header')
    <div class="callout callout-info border-left-0 border-right-0 border-top-0" style="border-bottom: 3px solid #17a2b8; border-radius: 0;">
        <section class="content-header p-0">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">
                            <i class="fas fa-chart-line text-primary mr-2"></i> Reportes de Grados y Títulos
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="#" class="text-muted">Inicio</a></li>
                            <li class="breadcrumb-item active text-primary font-weight-bold">Reportes</li>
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
        {{-- 1. TARJETAS KPI (RESUMEN) --}}
        {{-- ========================================== --}}
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $totalProyectos }}</h3>
                        <p>Total Proyectos</p>
                    </div>
                    <div class="icon"><i class="fas fa-folder-open"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $totalBachiller }}</h3>
                        <p>Grado de Bachiller</p>
                    </div>
                    <div class="icon"><i class="fas fa-user-graduate"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $totalTitulo }}</h3>
                        <p>Título Profesional</p>
                    </div>
                    <div class="icon"><i class="fas fa-award"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $totalAprobados }}</h3>
                        <p>Proyectos Aprobados</p>
                    </div>
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- 2. GRÁFICOS --}}
        {{-- ========================================== --}}
        <div class="row">
            <div class="col-md-6">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Proyectos por Carrera</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="chartCarrera" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-success card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i> Proyectos por Estado</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="chartEstado" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- 3. TABLA DETALLADA: CARGA DOCENTE --}}
        {{-- ========================================== --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chalkboard-teacher mr-1"></i> Carga de Trabajo: Docentes Asesores</h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover table-bordered text-nowrap">
                            <thead class="bg-info">
                                <tr>
                                    <th>N°</th>
                                    <th>Nombre del Docente Asesor</th>
                                    <th class="text-center">Total Proyectos</th>
                                    <th class="text-center">De Bachiller</th>
                                    <th class="text-center">De Título</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($docentesAsesores as $index => $docente)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><i class="fas fa-user-tie text-primary mr-1"></i> {{ $docente->nombre }}</td>
                                        <td class="text-center"><span class="badge badge-primary p-2">{{ $docente->total_proyectos }}</span></td>
                                        <td class="text-center"><span class="badge badge-success p-2">{{ $docente->total_bachiller }}</span></td>
                                        <td class="text-center"><span class="badge badge-warning p-2">{{ $docente->total_titulo }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No hay docentes asesores registrados aún.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
@stop

@section('js')
    <!-- Chart.js (Ya incluido en AdminLTE, pero por si acaso) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // 1. Gráfico de Barras: Por Carrera
        const ctxCarrera = document.getElementById('chartCarrera').getContext('2d');
        new Chart(ctxCarrera, {
            type: 'bar',
            data: {
                labels: @json($proyectosPorCarrera->pluck('nombre_de_carrera')),
                datasets: [{
                    label: 'Cantidad de Proyectos',
                    data: @json($proyectosPorCarrera->pluck('total')),
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // 2. Gráfico de Pastel: Por Estado
        const ctxEstado = document.getElementById('chartEstado').getContext('2d');
        new Chart(ctxEstado, {
            type: 'doughnut',
            data: {
                labels: @json($proyectosPorEstado->pluck('nombre_estado')),
                datasets: [{
                    data: @json($proyectosPorEstado->pluck('total')),
                    backgroundColor: [
                        '#6c757d', // Pendiente
                        '#17a2b8', // Registrado
                        '#ffc107', // En Evaluación
                        '#007bff', // Apto Sustentación
                        '#28a745', // Aprobado
                        '#dc3545'  // Observado
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
@stop