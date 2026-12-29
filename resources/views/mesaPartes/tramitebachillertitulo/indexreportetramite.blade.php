@extends('adminlte::page')

@section('title', 'Reportes de Grados y Títulos')

@section('content_header')
    <div class="callout callout-info border-left-0 border-right-0 border-top-0" style="border-bottom: 3px solid #17a2b8; border-radius: 0;">
        <section class="content-header p-0">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark"><i class="fas fa-chart-line text-primary mr-2"></i> Reportes de Grados y Títulos</h1>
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
        
        {{-- 1. TARJETAS KPI --}}
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner"><h3>{{ $totalProyectos }}</h3><p>Total Proyectos</p></div>
                    <div class="icon"><i class="fas fa-folder-open"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner"><h3>{{ $totalBachiller }}</h3><p>Grado de Bachiller</p></div>
                    <div class="icon"><i class="fas fa-user-graduate"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner"><h3>{{ $totalTitulo }}</h3><p>Título Profesional</p></div>
                    <div class="icon"><i class="fas fa-award"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner"><h3>{{ $totalAprobados }}</h3><p>Proyectos Aprobados</p></div>
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>

        {{-- 2. GRÁFICO --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline">
                    <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Proyectos por Carrera</h3></div>
                    <div class="card-body">
                        <canvas id="chartCarrera" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

                {{-- 3. ✅ TABLA DETALLADA CON DATATABLES EXPANDIBLE (SIN ERRORES) --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chalkboard-teacher mr-1"></i> Desglose Detallado: Asesores y sus Proyectos</h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table id="tablaDetallada" class="table table-hover table-bordered table-striped" style="width: 100%;">
                            <thead class="bg-info">
                                <tr>
                                    <th class="text-center" style="width: 40px;"></th>
                                    <th>Docente Asesor</th>
                                    <th class="text-center">Total Proyectos</th>
                                    <th class="text-center">Bachiller</th>
                                    <th class="text-center">Título Profesional</th>
                                </tr>
                            </thead>
                                                        <tbody>
                                @foreach($docentesAgrupados as $index => $docente)
                                    {{-- ✅ Pasamos los datos como JSON seguro para que JS los lea --}}
                                    <tr data-proyectos='@json($docente['proyectos'])'>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-info btn-detalle">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </td>
                                        <td><i class="fas fa-user-tie text-primary mr-1"></i> {{ $docente['nombre'] }}</td>
                                        <td class="text-center"><span class="badge badge-primary p-2">{{ $docente['total'] }}</span></td>
                                        <td class="text-center"><span class="badge badge-success p-2">{{ $docente['bachiller'] }}</span></td>
                                        <td class="text-center"><span class="badge badge-warning p-2">{{ $docente['titulo'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
@stop

@section('js')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

       <script>
        $(document).ready(function() {
            // 1. Inicializar DataTable
            var table = $('#tablaDetallada').DataTable({
                "columnDefs": [{ "orderable": false, "targets": 0 }],
                "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
                "pageLength": 10
            });

            // 2. ✅ Lógica para expandir/contraer con COLORES, CARRERA y BOTONES CLICKEABLES
            $('#tablaDetallada tbody').on('click', 'button.btn-detalle', function () {
                var tr = $(this).closest('tr');
                var row = table.row(tr);
                var icon = $(this).find('i');

                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                    icon.removeClass('fa-minus').addClass('fa-plus');
                } else {
                    var proyectos = tr.data('proyectos');
                    
                    var detailHtml = '<div class="p-2"><h6 class="text-muted mb-2"><i class="fas fa-folder-open mr-1"></i> Proyectos asignados:</h6><ul class="list-group list-group-flush">';
                    
                    proyectos.forEach(function(proy) {
                        // 1. Color según tipo de grado
                        var tipoBadge = proy.tipo_grado === 'Bachiller' ? 'badge-success' : 'badge-warning';
                        
                        // 2. Botón de Resolución (🟣 Morado si tiene, ⚪ Gris si no)
                        var resolucionBtn = proy.tiene_resolucion 
                            ? '<a href="/documentario/resoluciones/' + proy.id_proyecto + '" class="btn btn-sm text-white mr-2 mb-1" style="background-color: #6f42c1; text-decoration: none;" title="Ir al panel de gestión de este proyecto"><i class="fas fa-file-signature mr-1"></i> Ver Resolución</a>' 
                            : '<span class="badge badge-secondary mr-2 mb-1" style="padding: 6px 10px;"><i class="fas fa-clock mr-1"></i> Resolución: Pendiente</span>';
                        
                        // 3. Botón de Turnitin (🟠 Naranja si tiene %, ⚪ Gris si no)
                        var turnitinBtn = (proy.porcentaje_turnitin !== null && proy.porcentaje_turnitin !== '') 
                            ? '<a href="/documentario/resoluciones/' + proy.id_proyecto + '" class="btn btn-sm btn-warning text-dark mr-2 mb-1" title="Ir al panel de gestión de este proyecto"><i class="fas fa-shield-alt mr-1"></i> Ver Turnitin (' + proy.porcentaje_turnitin + '%)</a>' 
                            : '<span class="badge badge-secondary mr-2 mb-1" style="padding: 6px 10px;"><i class="fas fa-clock mr-1"></i> Turnitin: Pendiente</span>';
                        
                        // 4. Sublínea (solo si existe)
                        var sublineaHtml = (proy.nombre_sublinea && proy.nombre_sublinea !== 'No especificada') 
                            ? '<span class="badge badge-light text-dark border mr-1 mb-1"><i class="fas fa-tag mr-1"></i>' + proy.nombre_sublinea + '</span>' 
                            : '';
                        
                        // --- CONSTRUCCIÓN DEL HTML ---
                        detailHtml += '<li class="list-group-item bg-transparent border-0 pl-0 mb-3">';
                        detailHtml += '<div class="font-weight-bold text-dark mb-2">' + proy.titulo_investigacion + '</div>';
                        detailHtml += '<div class="d-flex flex-wrap">';
                        
                        // Grado
                        detailHtml += '<span class="badge ' + tipoBadge + ' mr-2 mb-1"><i class="fas fa-award mr-1"></i>' + proy.tipo_grado + '</span>';
                        // Carrera
                        detailHtml += '<span class="badge badge-primary mr-2 mb-1"><i class="fas fa-university mr-1"></i>' + proy.carrera + '</span>';
                        // Línea
                        detailHtml += '<span class="badge badge-info mr-2 mb-1"><i class="fas fa-layer-group mr-1"></i>' + proy.nombre_linea + '</span>';
                        
                        // Sublínea (si existe)
                        if (sublineaHtml) {
                            detailHtml += sublineaHtml;
                        }
                        
                        detailHtml += '</div>'; // Cierra d-flex de líneas
                        
                        // --- NUEVA FILA PARA BOTONES DE RESOLUCIÓN Y TURNITIN ---
                        detailHtml += '<div class="d-flex flex-wrap mt-2 pt-2 border-top">';
                        detailHtml += resolucionBtn;
                        detailHtml += turnitinBtn;
                        detailHtml += '</div>';
                        
                        detailHtml += '</li>';
                    });
                    
                    detailHtml += '</ul></div>';
                    
                    row.child(detailHtml).show();
                    tr.addClass('shown');
                    icon.removeClass('fa-plus').addClass('fa-minus');
                }
            });

            // 3. Gráfico de Barras: Por Carrera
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
        });
    </script>
@stop