@extends('adminlte::page')

@section('title', 'Gestión de Requisitos - ' . $tramite->nombre)

@section('css')
    {{-- Estilos de DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    
    {{-- ✅ ESTILOS PERSONALIZADOS PARA LOOK FORMAL --}}
    <style>
        /* Contenedor de la tarjeta con sombra suave y bordes redondeados */
        .card {
            border: none;
            box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.05);
            border-radius: 0.5rem;
            overflow: hidden;
        }

        /* Encabezado de la tabla: Formal y profesional */
        #tablaRequisitos thead th {
            background-color: #2c3e50; /* Azul oscuro institucional */
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #1a252f;
            padding: 14px 15px;
        }

        /* Celdas del cuerpo: Espaciado limpio y tipografía legible */
        #tablaRequisitos tbody td {
            padding: 12px 15px;
            vertical-align: middle;
            font-size: 0.9rem;
            color: #343a40;
            border-bottom: 1px solid #e9ecef;
        }

        /* Efecto hover elegante y sutil */
        #tablaRequisitos tbody tr:hover {
            background-color: #f1f5f9 !important;
            transition: background-color 0.2s ease-in-out;
        }

        /* Filas alternas para mejor lectura */
        #tablaRequisitos tbody tr:nth-of-type(even) {
            background-color: #fafbfc;
        }

        /* Estilizar controles de DataTables (Búsqueda, Mostrar) */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #ced4da;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 0.875rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        /* Paginación moderna y limpia */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 6px 12px;
            margin-left: 4px;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            color: #495057 !important;
            background: #ffffff;
            transition: all 0.2s;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #007bff !important;
            color: #ffffff !important;
            border-color: #007bff;
            font-weight: 600;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #e9ecef !important;
            border-color: #ced4da;
            color: #007bff !important;
        }

        /* Badges más limpios y compactos */
        #tablaRequisitos .badge {
            font-weight: 500;
            padding: 5px 10px;
            font-size: 0.75rem;
            border-radius: 4px;
        }

        /* Botones de acción más compactos */
        #tablaRequisitos .btn-sm {
            padding: 4px 8px;
            font-size: 0.8rem;
            border-radius: 4px;
        }
        
        /* Quitar borde derecho de la última columna para un look más limpio */
        #tablaRequisitos thead th:last-child,
        #tablaRequisitos tbody td:last-child {
            border-right: none;
        }
    </style>
@stop

@section('content_header')
    <div class="callout callout-warning">
        <section class="content-header p-0">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1>
                            <i class="fas fa-cogs"></i> - GESTIONAR REQUISITOS
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('documentario.bachillertitulo.index') }}">Trámites</a>
                            </li>
                            <li class="breadcrumb-item active">{{ $tramite->nombre }}</li>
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

        {{-- Información del Trámite --}}
        <div class="card card-primary card-outline mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle"></i> Trámite: {{ $tramite->nombre }}
                </h3>
            </div>
            <div class="card-body">
                <p class="text-muted">{{ $tramite->descripcion }}</p>
                <p><strong>Código:</strong> {{ $tramite->codigo }}</p>
                <p><strong>Tipo:</strong> {{ ucfirst($tramite->tipo) }}</p>
            </div>
        </div>

        {{-- Botón Agregar Nuevo Requisito --}}
        <div class="mb-3">
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalAgregarRequisito">
                <i class="fas fa-plus-circle"></i> Agregar Nuevo Requisito
            </button>
        </div>

        {{-- Tabla de Requisitos --}}
       {{-- Tabla de Requisitos con DataTables --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-list"></i> Requisitos Configurados
        </h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table id="tablaRequisitos" class="table table-hover table-striped display" style="width:100%">
            <thead>
                <tr>
                    <th style="width: 5%">Orden</th>
                    <th style="width: 8%">Código</th>
                    <th style="width: 20%">Nombre</th>
                    <th style="width: 12%">Tipo</th>
                    <th style="width: 15%">Oficina Emisora</th>
                    <th style="width: 8%">Obligatorio</th>
                    <th style="width: 23%">Requisitos (Partes)</th>
                    <th style="width: 9%" class="no-sort">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requisitos as $req)
                    <tr>
                        <td class="text-center">{{ $req->orden }}</td>
                        <td><span class="badge badge-primary">{{ $req->codigo_requisito }}</span></td>
                        <td>
                            <strong>{{ $req->nombre_requisito }}</strong>
                            @if ($req->descripcion_corta)
                                <br><small class="text-muted">{{ $req->descripcion_corta }}</small>
                            @endif
                        </td>
                        <td>
                            @php
                                $tipoClass = match($req->tipo_requisito) {
                                    'archivo_alumno' => 'badge-info',
                                    'documento_interno' => 'badge-warning',
                                    'pago' => 'badge-success',
                                    'condicion' => 'badge-secondary',
                                    default => 'badge-secondary',
                                };
                            @endphp
                            <span class="badge {{ $tipoClass }}">
                                {{ str_replace('_', ' ', ucfirst($req->tipo_requisito)) }}
                            </span>
                        </td>
                        <td>
                            @if ($req->oficina_emisora_id)
                                <span class="text-primary">
                                    <i class="fas fa-building"></i> {{ $req->oficina_emisora_nombre }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($req->es_obligatorio)
                                <i class="fas fa-check-circle text-success"></i>
                            @else
                                <i class="fas fa-times-circle text-muted"></i>
                            @endif
                        </td>
                        <td>
                            @if ($req->descripcion)
                                <div class="small">
                                    <ul class="list-unstyled mb-0 pl-2">
                                        @foreach (explode("\n", $req->descripcion) as $parte)
                                            @if (trim($parte) !== '')
                                                <li class="text-dark mb-1">
                                                    <i class="fas fa-check-circle text-success mr-1" style="font-size: 0.7rem;"></i>
                                                    {{ trim($parte) }}
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <span class="text-muted small"><i class="fas fa-info-circle"></i> Sin partes</span>
                            @endif
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary btn-editar" 
                                    data-id="{{ $req->id }}"
                                    data-codigo="{{ $req->codigo_requisito }}"
                                    data-nombre="{{ $req->nombre_requisito }}"
                                    data-descripcion="{{ $req->descripcion }}"
                                    data-tipo-archivo="{{ $req->tipo_archivo }}"
                                    data-tipo-requisito="{{ $req->tipo_requisito }}"
                                    data-oficina="{{ $req->oficina_emisora_id }}"
                                    data-descripcion-corta="{{ $req->descripcion_corta }}"
                                    data-orden="{{ $req->orden }}"
                                    data-obligatorio="{{ $req->es_obligatorio }}"
                                    data-toggle="modal" 
                                    data-target="#modalEditarRequisito">
                                <i class="fas fa-edit"></i>
                            </button>

                            <button type="button" class="btn btn-sm btn-danger btn-eliminar-requisito" 
                                    data-id="{{ $req->id }}"
                                    data-nombre="{{ $req->nombre_requisito }}">
                                <i class="fas fa-trash"></i>
                            </button>

                            <form action="{{ route('documentario.bachillertitulo.destroy', [$tramite_id, $req->id]) }}" 
                                  method="POST" class="d-none" id="form-eliminar-{{ $req->id }}">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No hay requisitos configurados para este trámite.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
    </div>

    {{-- ========================================== --}}
    {{-- MODAL: Agregar Requisito --}}
    {{-- ========================================== --}}
    <div class="modal fade" id="modalAgregarRequisito" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('documentario.bachillertitulo.store', $tramite_id) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Agregar Nuevo Requisito</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Orden *</label>
                                    <input type="number" name="orden" class="form-control" required min="0" value="0">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Código *</label>
                                    <input type="text" name="codigo_requisito" class="form-control" required maxlength="10" placeholder="Ej: a, b, c">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tipo de Requisito *</label>
                                    <select name="tipo_requisito" class="form-control" required>
                                        <option value="archivo_alumno">Archivo del Alumno</option>
                                        <option value="documento_interno">Documento Interno (Oficina)</option>
                                        <option value="pago">Pago</option>
                                        <option value="condicion">Condición</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tipo de Archivo *</label>
                                    <select name="tipo_archivo" class="form-control" required>
                                        <option value="pdf">PDF</option>
                                        <option value="imagen">Imagen</option>
                                        <option value="cualquiera">Cualquiera</option>
                                        <option value="no_aplica">No Aplica</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Nombre del Requisito *</label>
                            <input type="text" name="nombre_requisito" class="form-control" required maxlength="255" placeholder="Ej: Constancia de No Adeudar">
                        </div>

                        <div class="form-group">
                            <label>Descripción Corta</label>
                            <input type="text" name="descripcion_corta" class="form-control" maxlength="100" placeholder="Ej: Constancia de No Adeudar de Tesorería">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fas fa-list-ol text-primary"></i> Partes / Pasos del Requisito
                                <small class="text-muted d-block">Agrega cada paso o sub-requisito por separado. Se mostrarán como lista numerada al alumno.</small>
                            </label>
                            <div id="partes-container" class="border rounded p-2 bg-light"></div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="btn-agregar-parte">
                                <i class="fas fa-plus-circle"></i> Agregar parte
                            </button>
                            <input type="hidden" name="descripcion" id="descripcion_concatenada">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Oficina Emisora</label>
                                    <select name="oficina_emisora_id" class="form-control">
                                        <option value="">-- Ninguna (Alumno lo sube) --</option>
                                        @foreach ($dependencias as $dep)
                                            <option value="{{ $dep->iddependencias }}">{{ $dep->nombre_dependencia }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Si es documento interno, selecciona la oficina que lo emite</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>¿Obligatorio? *</label>
                                    <select name="es_obligatorio" class="form-control" required>
                                        <option value="1">Sí, es obligatorio</option>
                                        <option value="0">No, es opcional</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Guardar Requisito</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- MODAL: Editar Requisito --}}
    {{-- ========================================== --}}
    <div class="modal fade" id="modalEditarRequisito" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('documentario.bachillertitulo.update', [$tramite_id, '__ID__']) }}" method="POST" id="formEditarRequisito">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-edit"></i> Editar Requisito</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Orden *</label>
                                    <input type="number" name="orden" id="edit_orden" class="form-control" required min="0">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Código *</label>
                                    <input type="text" name="codigo_requisito" id="edit_codigo" class="form-control" required maxlength="10">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tipo de Requisito *</label>
                                    <select name="tipo_requisito" id="edit_tipo_requisito" class="form-control" required>
                                        <option value="archivo_alumno">Archivo del Alumno</option>
                                        <option value="documento_interno">Documento Interno (Oficina)</option>
                                        <option value="pago">Pago</option>
                                        <option value="condicion">Condición</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tipo de Archivo *</label>
                                    <select name="tipo_archivo" id="edit_tipo_archivo" class="form-control" required>
                                        <option value="pdf">PDF</option>
                                        <option value="imagen">Imagen</option>
                                        <option value="cualquiera">Cualquiera</option>
                                        <option value="no_aplica">No Aplica</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Nombre del Requisito *</label>
                            <input type="text" name="nombre_requisito" id="edit_nombre" class="form-control" required maxlength="255">
                        </div>

                        <div class="form-group">
                            <label>Descripción Corta</label>
                            <input type="text" name="descripcion_corta" id="edit_descripcion_corta" class="form-control" maxlength="100">
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-list-ol text-primary"></i> Partes / Pasos del Requisito</label>
                            <div id="partes-container-editar" class="border rounded p-2 bg-light"></div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="btn-agregar-parte-editar">
                                <i class="fas fa-plus-circle"></i> Agregar parte
                            </button>
                            <input type="hidden" name="descripcion" id="descripcion_concatenada_editar">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Oficina Emisora</label>
                                    <select name="oficina_emisora_id" id="edit_oficina" class="form-control">
                                        <option value="">-- Ninguna (Alumno lo sube) --</option>
                                        @foreach ($dependencias as $dep)
                                            <option value="{{ $dep->iddependencias }}">{{ $dep->nombre_dependencia }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>¿Obligatorio? *</label>
                                    <select name="es_obligatorio" id="edit_obligatorio" class="form-control" required>
                                        <option value="1">Sí, es obligatorio</option>
                                        <option value="0">No, es opcional</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar Requisito</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

       <script>
        $(document).ready(function() {
            $('#tablaRequisitos').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" // Traducción al español
                },
                "pageLength": 10, // Mostrar 10 registros por página
                "order": [[0, "asc"]], // Ordenar por la columna "Orden" (índice 0) de forma ascendente
                "columnDefs": [
                    { "orderable": false, "targets": [7] }, // Desactivar ordenamiento en la columna "Acciones" (índice 7)
                    { "searchable": false, "targets": [7] } // Desactivar búsqueda en la columna "Acciones"
                ],
                "responsive": true // Hace que la tabla se adapte a móviles
            });
        });
    </script>
    <script>
        // ============================================
        // 1. LLENAR MODAL DE EDICIÓN
        // ============================================
        $(document).on('click', '.btn-editar', function() {
            let id = $(this).data('id');
            let codigo = $(this).data('codigo');
            let nombre = $(this).data('nombre');
            let descripcion = $(this).data('descripcion');
            let tipoArchivo = $(this).data('tipo-archivo');
            let tipoRequisito = $(this).data('tipo-requisito');
            let oficina = $(this).data('oficina');
            let descripcionCorta = $(this).data('descripcion-corta');
            let orden = $(this).data('orden');
            let obligatorio = $(this).data('obligatorio');

            // Actualizar action del formulario
            let action = $('#formEditarRequisito').attr('action').replace('__ID__', id);
            $('#formEditarRequisito').attr('action', action);

            // Llenar campos
            $('#edit_orden').val(orden);
            $('#edit_codigo').val(codigo);
            $('#edit_nombre').val(nombre);
            $('#edit_tipo_archivo').val(tipoArchivo);
            $('#edit_tipo_requisito').val(tipoRequisito);
            $('#edit_oficina').val(oficina);
            $('#edit_descripcion_corta').val(descripcionCorta);
            $('#edit_obligatorio').val(obligatorio);

            // ✅ CORREGIDO: Limpiar y llenar el contenedor de edición (no el de agregar)
            $('#partes-container-editar').empty();
            contadorPartesEditar = 0;
            
            if (descripcion) {
                let lineas = descripcion.split('\n');
                lineas.forEach(function(linea) {
                    let valor = linea.replace(/^\d+\.\s*/, '').trim();
                    if (valor !== '') {
                        agregarParteEditar(valor); // ✅ Usar la función correcta
                    }
                });
                concatenarPartesEditar(); // Actualizar el campo oculto
            } else {
                $('#descripcion_concatenada_editar').val('');
            }
        });

        // ============================================
        // 2. CAMPOS DINÁMICOS PARA "AGREGAR"
        // ============================================
        let contadorPartes = 0;

        function agregarParte(valor = '') {
            contadorPartes++;
            const html = `
                <div class="input-group mb-2 parte-item" data-index="${contadorPartes}">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-primary text-white font-weight-bold">${contadorPartes}.</span>
                    </div>
                    <input type="text" class="form-control parte-input" placeholder="Ej: FUT debidamente llenado" value="${valor}">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-danger btn-eliminar-parte"><i class="fas fa-trash"></i></button>
                    </div>
                </div>`;
            $('#partes-container').append(html);
            actualizarNumeracion();
        }

        $(document).on('click', '.btn-eliminar-parte', function() {
            $(this).closest('.parte-item').remove();
            actualizarNumeracion();
            concatenarPartes();
        });

        function actualizarNumeracion() {
            let numero = 1;
            $('.parte-item').each(function() {
                $(this).find('.input-group-text').text(numero + '.');
                numero++;
            });
        }

        function concatenarPartes() {
            let partes = [];
            let numero = 1;
            $('.parte-input').each(function() {
                let valor = $(this).val().trim();
                if (valor !== '') {
                    partes.push(numero + '. ' + valor);
                    numero++;
                }
            });
            $('#descripcion_concatenada').val(partes.join('\n'));
        }

        $(document).on('input', '.parte-input', function() { concatenarPartes(); });
        $('#btn-agregar-parte').on('click', function() { agregarParte(); });
        $('#modalAgregarRequisito form').on('submit', function() { concatenarPartes(); });

        // ============================================
        // 3. CAMPOS DINÁMICOS PARA "EDITAR"
        // ============================================
        let contadorPartesEditar = 0;

        function agregarParteEditar(valor = '') {
            contadorPartesEditar++;
            const html = `
                <div class="input-group mb-2 parte-item-editar" data-index="${contadorPartesEditar}">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-primary text-white font-weight-bold">${contadorPartesEditar}.</span>
                    </div>
                    <input type="text" class="form-control parte-input-editar" placeholder="Ej: FUT debidamente llenado" value="${valor}">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-danger btn-eliminar-parte-editar"><i class="fas fa-trash"></i></button>
                    </div>
                </div>`;
            $('#partes-container-editar').append(html);
            actualizarNumeracionEditar();
        }

        $(document).on('click', '.btn-eliminar-parte-editar', function() {
            $(this).closest('.parte-item-editar').remove();
            actualizarNumeracionEditar();
            concatenarPartesEditar();
        });

        function actualizarNumeracionEditar() {
            let numero = 1;
            $('.parte-item-editar').each(function() {
                $(this).find('.input-group-text').text(numero + '.');
                numero++;
            });
        }

        function concatenarPartesEditar() {
            let partes = [];
            let numero = 1;
            $('.parte-input-editar').each(function() {
                let valor = $(this).val().trim();
                if (valor !== '') {
                    partes.push(numero + '. ' + valor);
                    numero++;
                }
            });
            $('#descripcion_concatenada_editar').val(partes.join('\n'));
        }

        $(document).on('input', '.parte-input-editar', function() { concatenarPartesEditar(); });
        $('#btn-agregar-parte-editar').on('click', function() { agregarParteEditar(); });
        $('#modalEditarRequisito form').on('submit', function() { concatenarPartesEditar(); });

        // ============================================
        // 4. PREVENCIÓN DE DOBLE ENVÍO Y SWEETALERT
        // ============================================
        $('#modalAgregarRequisito form').on('submit', function() {
            let btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');
        });

        $('#modalEditarRequisito form').on('submit', function() {
            let btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Actualizando...');
        });

        $(document).on('click', '.btn-eliminar-requisito', function(e) {
            e.preventDefault();
            let reqId = $(this).data('id');
            let nombreRequisito = $(this).data('nombre');
            let form = $(`#form-eliminar-${reqId}`);
            
            Swal.fire({
                title: '¿Eliminar requisito?',
                html: `Estás a punto de eliminar el requisito:<br><strong>${nombreRequisito}</strong><br><br>Esta acción no se puede deshacer.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        @if ($errors->any())
            let errores = @json($errors->all());
            Swal.fire({
                title: 'Errores de validación',
                html: '<ul style="text-align: left;">' + errores.map(e => `<li>${e}</li>`).join('') + '</ul>',
                icon: 'error',
                confirmButtonText: 'Entendido'
            });
        @endif

        @if (session('success'))
            Swal.fire({ title: '¡Éxito!', text: "{{ session('success') }}", icon: 'success', timer: 2500, showConfirmButton: false });
        @endif

        @if (session('error'))
            Swal.fire({ title: 'Error', text: "{{ session('error') }}", icon: 'error' });
        @endif
    </script>
@stop