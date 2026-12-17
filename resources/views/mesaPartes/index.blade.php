@extends('adminlte::page')

@section('title', "$rol->nombre_dependencia")

@section('content_header')
    @canany(['documentario.mesapar.index', 'alumno.matricula.index', 'docente.index'])
        <div class="callout callout-danger shadow-lg">
            <section class="content-header p-0">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1><i class="fas fa-sign-in-alt"></i> <i class="fas fa-boxes"></i>
                                - CREAR DOCUMENTO -- - {{ session('dependencia_id') }} {{ Auth::user()->id }} -
                                {{ session('active_role_name') }}</h1>
                            </h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item active">inicio</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>
        </div>
    @endcanany
@stop

@section('content')
    @canany(['documentario.mesapar.index', 'alumno.matricula.index', 'docente.index'])
        {{-- vistas para mesa de partes --}}
        @if ($id_depen == 24)
            @include('mesaPartes.partials.menu_mesa_partes')
        @else
            <div class="container-fluid">
                <!-- Button trigger modal -->
                <div class="row">
                    <div class="col-12 mb-1">
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-success shadow-lg" data-toggle="modal"
                            data-target="#exampleModalCenter">
                            <i class="fas fa-sign-in-alt"></i> Crear nuevo registro
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #736001, #e6b884);">
                                        <h5 class="modal-title" id="exampleModalCenterTitle" style="color: white"><i
                                                class="fas fa-sign-in-alt"></i> <i class="fas fa-paste"></i> Nuevo registro</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <form action="{{ route('documentario.registrarDocu') }}" method="post" id="form_regis_doc"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-body">
                                            <input type="hidden" name="est_firma" value="1">
                                            <input type="hidden" id="emisor" name="emisor" value="{{ $id_depen }}">
                                            <input type="hidden" id="id_usuTrabajador" name="id_usuTrabajador"
                                                value="{{ $id_usuTrabajador }}">

                                            <div class="container-fluid">
                                                <div class="row">
                                                    <div class="col-sm-4">
                                                        <div class="form-group">
                                                            <label for="tipo_documento">
                                                                <i class="fas fa-file-contract text-primary"></i> Tipo
                                                                documento: <span class="text-danger">*</span>
                                                            </label>
                                                            <select id="tipo_documento" class="form-control select2 shadow"
                                                                name="tipo_documento">
                                                                <option value="0">Seleccione tipo documento ...
                                                                </option>
                                                                @if (session('dependencia_id') == 24 ||
                                                                        session('dependencia_id') == 5 ||
                                                                        session('dependencia_id') == 4 ||
                                                                        session('dependencia_id') == 2)
                                                                    <option value="1">Fut</option>
                                                                @endif
                                                                <option value="2">Oficios</option>
                                                                <option value="3">Informe</option>
                                                                @if (session('dependencia_id') != 4 && session('dependencia_id') != 5)
                                                                    <option value="4">Requerimiento</option>
                                                                    <option value="5">Memorándum</option>
                                                                    <option value="6">Memorándum Multi.</option>
                                                                    <option value="7">Resoluciones</option>
                                                                    <option value="8">V.B</option>
                                                                @endif
                                                            </select>
                                                            <span id="tipo_documento_error" class="text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <div class="form-group">
                                                            <label for="fecha_actual">
                                                                <i class="fas fa-calendar-alt text-info"></i> Fecha actual:
                                                            </label>
                                                            <input class="form-control bg-light" type="datetime-local"
                                                                id="fecha_actual" name="fecha_actual" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-2">
                                                        <div class="form-group">
                                                            <label for="folio">
                                                                <i class="fas fa-list-ol text-warning"></i> Folio: <span
                                                                    class="text-danger">*</span>
                                                            </label>
                                                            <input class="form-control shadow" type="number" id="folio"
                                                                name="folio" onkeydown="return bloqueare(event)">
                                                            <span id="folio_error" class="text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-2 shadow"
                                                        style="background: linear-gradient(90deg, #eac096, #ffffff); ">
                                                        <div class="form-group">
                                                            <label for="num_expe">
                                                                <i class="fas fa-fingerprint text-secondary"></i> N° exp.
                                                                local:
                                                            </label>
                                                            <input class="form-control bg-light" type="text"
                                                                style="background: linear-gradient(135deg, #eac096, #ebe6df); "
                                                                id="num_expe" name="num_expe" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                @if (session('dependencia_id') == 5 || session('dependencia_id') == 4)
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            {{-- A) SELECT PARA ELEGIR EL REQUISITO --}}
                                                            <div class="form-group">
                                                                <label for="select_requisito">
                                                                    <i class="fas fa-list-check text-primary"></i>
                                                                        Que trámite desea solicitar?: <span
                                                                        class="text-danger">*</span>
                                                                </label>
                                                                <select id="select_requisito" class="form-control shadow"
                                                                    name="requisito_id">
                                                                    <option value="">-- Seleccione un requisito --
                                                                    </option>
                                                                    @foreach ($requisitos_tramite as $requisito)
                                                                        <option value="{{ $requisito->id }}"
                                                                            data-oficina="{{ $requisito->oficina_emisora_id }}"
                                                                            data-oficina-nom="{{ $requisito->oficina_emisora_nombre }}"
                                                                            data-tipo-archivo="{{ $requisito->tipo_archivo }}">
                                                                            [{{ $requisito->codigo_requisito }}]
                                                                            {{ $requisito->nombre_requisito }}
                                                                            @if ($requisito->oficina_emisora_nombre)
                                                                                {{-- — Emite:
                                                                                {{ $requisito->oficina_emisora_nombre }} --}}
                                                                            @endif
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <span id="requisito_error" class="text-danger"></span>
                                                                <small class="text-muted">
                                                                    Al seleccionar, se mostrarán los pasos a seguir y se
                                                                    prellenará la dependencia destino.
                                                                </small>
                                                            </div>

                                                            {{-- B) PANEL DINÁMICO DE PASOS (se llena con JS) --}}
                                                            <div id="panel_pasos_requisito"
                                                                class="mb-3 p-3 border rounded bg-light"
                                                                style="display:none;">
                                                                <h6 id="titulo_requisito_sel" class="mb-2"></h6>
                                                                <div id="lista_pasos_requisito"></div>
                                                                <input type="hidden" id="oficina_emisora_hidden"
                                                                    name="oficina_emisora_id" value="">
                                                            </div>
                                                        </div>

                                                    </div>
                                                @endif

                                                <div class="row mt-3 mb-3"
                                                    style="background-image: linear-gradient(to right, rgb(236, 217, 185), rgba(255, 255, 255, 0.1));">
                                                    <div class="col-sm-9" id="container_dependencias">
                                                        <div class="form-group">
                                                            <label for="dependencia_enviar">
                                                                <i class="fas fa-map-marker-alt text-success"></i>
                                                                Dependencia(s) a enviar: <span class="text-danger">*</span>
                                                            </label>
                                                            <select id="dependencia_enviar"
                                                                class="form-control select2 shadow"
                                                                name="dependencia_enviar[]" multiple>
                                                            </select>
                                                            {{-- <select id="dependencia_enviar" name="dependencia">
                                                            </select> --}}
                                                            <span id="dependencia_enviar_error" class="text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12" id="container_docentes" style="display: none;">
                                                        <div class="form-group">
                                                            <label class="text-info"><i class="fas fa-users"></i>
                                                                Seleccionar Docente(s)</label>
                                                            <select id="docentes_select" class="form-control select2"
                                                                name="docentes_especificos[]" multiple>
                                                            </select>
                                                            <small class="text-muted">Nota: Al enviar a docentes, no se pueden
                                                                añadir otras dependencias.</small>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12" id="container_egresados" style="display: none;">
                                                        <div class="form-group">
                                                            <label class="text-success"><i class="fas fa-user-graduate"></i>
                                                                Seleccionar Egresado(s)</label>
                                                            <select id="egresados_select" class="form-control select2"
                                                                name="egresados[]" multiple>
                                                            </select>
                                                            <small class="text-muted">Nota: Al enviar a egresados, no se pueden
                                                                añadir otras dependencias.</small>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12" id="container_alumnos" style="display: none;">
                                                        <div class="form-group">
                                                            <label class="text-primary"><i class="fas fa-book-reader"></i>
                                                                Seleccionar Alumno(s)</label>
                                                            <select id="alumnos_select" class="form-control select2"
                                                                name="alumnos[]" multiple>
                                                            </select>
                                                            <small class="text-muted">Nota: Al enviar a alumnos, no se pueden
                                                                añadir otras dependencias.</small>
                                                            <span id="alumnos_select_error" class="text-danger"></span>
                                                        </div>
                                                    </div>

                                                    @if (session('dependencia_id') == 7)
                                                        <div class="col-sm-3 text-center">
                                                            <div class="form-group">
                                                                <label><i class="fas fa-share-all text-muted"></i> ¿A
                                                                    todas?--</label>
                                                                <div class="d-flex justify-content-center pt-1">
                                                                    <div
                                                                        class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                                        <input type="checkbox" class="custom-control-input"
                                                                            id="customSwitch3" name="todasDepenSelects">
                                                                        <label class="custom-control-label"
                                                                            for="customSwitch3"></label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label><i class="fas fa-pen-fancy text-primary"></i> Asunto
                                                                <span class="text-danger">*</span></label>
                                                            <textarea id="asunto" class="form-control shadow" rows="2" placeholder="Escriba el asunto del documento..."
                                                                name="asunto"></textarea>
                                                            <span id="asunto_error" class="text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            @if (session('dependencia_id') == 4 || session('dependencia_id') == 5)
                                                                <input type="hidden" name="para_su" value="1">
                                                            @else
                                                                <label for="para_su">
                                                                    <i class="fas fa-directions" style="color: #6f42c1;"></i>
                                                                    Para su: <span class="text-danger">*</span>
                                                                </label>
                                                                <select id="para_su" class="form-control shadow"
                                                                    name="para_su">
                                                                    <option value="0">Seleccione ...</option>
                                                                    @foreach ($detalle_tramite as $detra)
                                                                        <option value="{{ $detra->iddetalle_tramite }}">
                                                                            {{ $detra->nombre_detalle_tramite }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <span id="para_su_error" class="text-danger"></span>

                                                                
                                                            @endif

                                                            <div class="form-group" id="div-proyecto-vinculado" style="display: none;">
    <label class="text-primary font-weight-bold">
        <i class="fas fa-link mr-1"></i> Vincular a su Proyecto de Investigación *
    </label>
    <select name="id_proyecto_vinculado" id="id_proyecto_vinculado" class="form-control">
        <option value="">-- Seleccione su proyecto pendiente --</option>
        @foreach($misProyectosPendientes as $proy)
            <option value="{{ $proy->id_proyecto }}">
                #{{ $proy->id_proyecto }} - {{ Str::limit($proy->titulo_investigacion, 60) }}
            </option>
        @endforeach
    </select>
    <small class="text-muted">Seleccione el proyecto al que pertenece esta solicitud.</small>
</div>
                                                            
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label><i class="fas fa-comment-dots text-secondary"></i>
                                                                Recomendaciones:</label>
                                                            <textarea id="recomendaciones" class="form-control shadow" rows="2" placeholder="Notas adicionales..."
                                                                name="Recomendaciones"></textarea>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row border-top pt-3 mt-2 bg-light rounded p-2 shadow-sm">
                                                    <div class="col-sm-6 border-right">
                                                        <div class="form-group">
                                                            <div class="custom-control custom-checkbox">
                                                                <input class="custom-control-input" type="checkbox"
                                                                    id="check_fisico" name="con_anexos_fisicos">
                                                                <label for="check_fisico" class="custom-control-label">
                                                                    <i class="fas fa-archive text-warning"></i> ¿Contiene
                                                                    anexos físicos? (Opcional):
                                                                </label>
                                                            </div>
                                                            <input type="text" id="detalle_fisico"
                                                                name="detalle_anexos_fisicos"
                                                                class="form-control mt-2 border-warning"
                                                                placeholder="Ej: 01 CD, Planos..." style="display: none;">
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="archivo_pdf">
                                                                <i class="fas fa-file-pdf text-danger"></i> Subir Documento
                                                                (PDF) ---:
                                                            </label>
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input"
                                                                    id="archivo_pdf" name="archivo_pdf"
                                                                    accept="application/pdf">
                                                                <label class="custom-file-label" for="archivo_pdf">Seleccionar
                                                                    PDF...</label>
                                                            </div>
                                                            <span id="archivo_pdf_error" class="text-danger"></span>
                                                            <button type="button" id="btn_ver_pdf"
                                                                class="btn btn-sm btn-outline-primary mt-2"
                                                                style="display: none;">
                                                                <i class="fas fa-eye mr-1"></i> Ver PDF seleccionado
                                                            </button>
                                                        </div>
                                                    </div>

                                                    @if (session('dependencia_id') != 4 && session('dependencia_id') != 5)
                                                        <div class="col-sm-12 mt-2">
                                                            <button type="button" onclick="descargarWordBorrador()"
                                                                class="btn btn-outline-info btn-block shadow-sm">
                                                                <i class="fas fa-file-word"></i> GENERAR BORRADOR AUTOMÁTICO
                                                                PARA FIRMA
                                                            </button>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-default border" data-dismiss="modal">
                                                <i class="fas fa-times text-danger"></i> Cerrar
                                            </button>
                                            <button type="submit" class="btn btn-success px-4 shadow">
                                                <i class="fas fa-save"></i> REGISTRAR TRÁMITE
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- tipos de documentos -->
                <div class="row justify-content-center pb-2">
                    @if (session('dependencia_id') == 24 ||
                            session('dependencia_id') == 5 ||
                            session('dependencia_id') == 4 ||
                            session('dependencia_id') == 2)
                        <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                            <button data-tipo="1" type="button" class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                    class="far fa-file-alt"></i>
                                Futs</button>
                        </div>
                    @endif
                    <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                        <button data-tipo="2" type="button" class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                class="far fa-file-alt"></i>
                            Oficios</button>
                    </div>
                    <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                        <button data-tipo="3" type="button" class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                class="far fa-file-alt"></i>
                            Informes</button>
                    </div>

                    @if (session('dependencia_id') != 4 && session('dependencia_id') != 5)
                        <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                            <button data-tipo="4" type="button" class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                    class="far fa-file-alt"></i>
                                Requerimientos</button>
                        </div>

                        <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                            <button data-tipo="5" type="button" class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                    class="far fa-file-alt"></i>
                                Memorándum</button>
                        </div>
                        <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                            <button data-tipo="6" type="button" class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                    class="far fa-file-alt"></i>
                                Memorándum Multi.</button>
                        </div>
                        <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                            <button data-tipo="7" type="button" class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                    class="far fa-file-alt"></i>
                                Resoluciones</button>
                        </div>

                        <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                            <button data-tipo="8" type="button" class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                    class="far fa-file-alt"></i>
                                Otros</button>
                        </div>
                    @endif
                </div>

                <!-- tabla documentos -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-danger card-outline">
                            <div class="card-header" style="background-color: #dddddd">
                                <h3 class="card-title"><i class="fas fa-folder-open mr-2 text-danger"></i> <STROng>Tabla
                                        documentos -></STROng></h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table id="datatablesSimple" class="table table-hover">
                                            <thead>
                                                <tr style="background: linear-gradient(90deg, #f19e40, #fddd98);">
                                                    <th style="text-align: center;">
                                                        <i class="fas fa-folder-open"></i> N° Expe.
                                                    </th>
                                                    <th style="text-align: center;">
                                                        <i class="fas fa-file-alt"></i> Contador
                                                    </th>
                                                    <th style="text-align: center;">
                                                        <i class="fas fa-calendar-alt"></i> Fecha y hora
                                                    </th>
                                                    <th style="text-align: center;">
                                                        <i class="fas fa-align-left"></i> Asunto
                                                    </th>
                                                    <th style="text-align: center;">
                                                        <i class="fas fa-building"></i> Para Oficina
                                                    </th>
                                                    <th style="text-align: center;">
                                                        <i class="fas fa-user"></i> Para usuario
                                                    </th>
                                                    <th style="text-align: center;">
                                                        <i class="fas fa-cogs"></i> Acciones
                                                    </th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalPreviewPdf" tabindex="-1" role="dialog"
                aria-labelledby="modalPreviewPdfLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title text-white" id="modalPreviewPdfLabel">
                                <i class="fas fa-file-pdf mr-2"></i> Vista Previa del Documento
                            </h5>
                            <button type="button" class="close text-white" id="btnCerrarPreviewPdf" data-dismiss="modal"
                                aria-label="Close">
                                <span aria-hidden="true" style="font-size: 1.5rem;">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body p-0" style="height: 80vh; background-color: #525659;">
                            <iframe id="iframePreviewPdf" src=""
                                style="width: 100%; height: 100%; border: none;"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <br>
        <br>
        <br>
        <br>
    @endcanany
@stop
{{-- @vite(['resources/js/app.js']) --}}

@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css" />

    <style>
        .select2-container--default .select2-selection--single {
            height: calc(2.25rem + 2px) !important;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-hidden {
            visibility: hidden;
        }

        .select2-selection__choice {
            background-color: #28a745 !important;
            /* verde Bootstrap */
            color: white !important;
            border: 1px solid #1e7e34 !important;
            white-space: normal !important;
            max-width: 100%;
        }

        /* Cambi color de la "x" */
        .select2-selection__choice__remove {
            color: white !important;
            margin-right: 5px;
        }

        /* Cambia el color de la "x" al pasar el mouse */
        .select2-selection__choice__remove:hover {
            color: rgb(246, 102, 102) !important;
        }

        .select2-selection__clear {
            color: rgb(247, 121, 121) !important;
            font-weight: bold;
            padding-left: 5px;
        }

        .select2-selection__clear:hover {
            color: red !important;
            cursor: pointer;
        }
    </style>
    @livewireStyles
@stop

@section('js')
    <script>
        window.dependenciaId = {{ $id_depen }}; // Esto se usa dentro de app.js
    </script>
    @vite('resources/js/app.js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    @livewireScripts

    <script>
        let dependenciaId = {{ $id_depen }};
    </script>

    <script>
        let tabla;
        let tipoActivo = null;

        function bloqueare(event) {
            if (event.key === "e" || event.key === "E" || event.key === "-" || event.key === ".") {
                return false;
            }
        }

        $(document).ready(function() {
            /////////////////////////////////////////////////////////////para DOCUMENTOS DE recepcion
            $('#check_fisico').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#detalle_fisico').fadeIn().attr('required', true);
                } else {
                    $('#detalle_fisico').fadeOut().removeAttr('required').val('');
                }
            });

            // Para mostrar el nombre del archivo seleccionado en el input de AdminLTE
            $('.custom-file-input').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });

            $('#num_ex').hide();
            $('#exampleModalCenter').on('shown.bs.modal', function() {

                var fecha = new Date();
                fecha.setHours(fecha.getHours() - 5);
                var fecha_hora_actu = fecha.toISOString().slice(0, 19);
                $('#fecha_actual').val(fecha_hora_actu);

                $('#dependencia_enviar').select2({
                    language: {
                        noResults: function() {
                            return "No se encontraron resultados";
                        },
                        searching: function() {
                            return "Cargando...";
                        },
                        removeAllItems: function() {
                            return "Quitar todos los elementos";
                        }
                    },
                    placeholder: 'Seleccione dependencia(s):_',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#exampleModalCenter'),
                    ajax: {
                        url: '{{ route('documentario.traerDepen') }}',
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: data.map(function(depens) {
                                    return {
                                        id: depens.iddependencias,
                                        text: depens.nombre_dependencia
                                    }
                                })
                            };
                        },
                        cache: true
                    }
                }).on('select2:open', function(e) {
                    $('#dependencia_enviar').removeClass('select2-hidden');
                    e.stopPropagation();
                });

                $('#customSwitch3').on('change', function() {
                    const activado = $(this).is(':checked');
                    if (activado) {
                        $('#dependencia_enviar').prop('disabled', true).val(null).trigger('change');
                    } else {
                        $('#dependencia_enviar').prop('disabled', false);
                    }
                });
            });

            // Usamos .off('submit') para evitar que el evento se duplique si el script se ejecuta de nuevo
            $('#form_regis_doc').off('submit').on('submit', function(event) {
                event.preventDefault();

                var butonEnviardatos = $('#form_regis_doc button[type="submit"]');

                // Si ya está deshabilitado, evitamos doble envío
                if (butonEnviardatos.prop('disabled')) {
                    return;
                }

                // 1. MOSTRAR PANTALLA DE CARGA BLOQUEANTE (SweetAlert2)
                Swal.fire({
                    title: 'Procesando...',
                    text: 'Registrando y enviando el documento, por favor espere.',
                    allowOutsideClick: false, // Evita que cierren la alerta haciendo clic fuera
                    allowEscapeKey: false, // Evita que la cierren con la tecla ESC
                    didOpen: () => {
                        Swal.showLoading(); // Muestra el spinner giratorio
                    }
                });

                // Deshabilitar botón para doble protección visual
                butonEnviardatos.prop('disabled', true);

                var formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.close(); // Ocultar pantalla de carga

                        setTimeout(() => {
                            document.activeElement.blur();
                            $('body').trigger('focus');
                            $('#exampleModalCenter').modal('hide');
                        }, 50);

                        // Verificar si hay advertencias
                        if (response.warnings && response.warnings.length > 0) {
                            // Construir una lista HTML con las advertencias
                            let warningsHtml =
                                '<ul style="text-align: left; margin-top: 10px;">';
                            response.warnings.forEach(warning => {
                                warningsHtml += `<li>${warning}</li>`;
                            });
                            warningsHtml +=
                                '</ul><p class="mt-2" style="font-size: 0.9em; color: #666;">El documento se registró y envió a las dependencias correctas, pero se omitieron las mencionadas arriba.</p>';

                            Swal.fire({
                                title: "Éxito con Advertencias",
                                html: warningsHtml,
                                icon: "warning",
                                confirmButtonText: "Entendido"
                            }).then(() => {
                                limpiarFormularioYRecargar
                                    (); // Llamamos a una función para no repetir código
                            });
                        } else {
                            // Éxito total, sin advertencias
                            Swal.fire({
                                title: "¡Éxito!",
                                text: response.success,
                                icon: "success"
                            }).then(() => {
                                limpiarFormularioYRecargar();
                            });
                        }

                        // Reactivar botón
                        $('#form_regis_doc button[type="submit"]').prop('disabled', false);
                    },
                    error: function(xhr) {
                        // 1. Ocultar pantalla de carga
                        Swal.close();

                        // 2. Limpiar mensajes de error visuales previos
                        $('.text-danger').text('');

                        if (xhr.responseJSON) {
                            // CASO A: Errores de validación de Laravel (Campos faltantes/inválidos)
                            if (xhr.responseJSON.errors) {
                                var errors = xhr.responseJSON.errors;
                                let errorMsg =
                                    '<ul style="text-align: left; margin-top: 10px; padding-left: 20px;">';

                                // Mapear errores a los spans del formulario Y construir la lista para el modal
                                if (errors.tipo_documento) {
                                    $('#tipo_documento_error').text(errors.tipo_documento[0]);
                                    errorMsg += `<li>${errors.tipo_documento[0]}</li>`;
                                }
                                if (errors.folio) {
                                    $('#folio_error').text(errors.folio[0]);
                                    errorMsg += `<li>${errors.folio[0]}</li>`;
                                }
                                if (errors.asunto) {
                                    $('#asunto_error').text(errors.asunto[0]);
                                    errorMsg += `<li>${errors.asunto[0]}</li>`;
                                }
                                if (errors.para_su) {
                                    $('#para_su_error').text(errors.para_su[0]);
                                    errorMsg += `<li>${errors.para_su[0]}</li>`;
                                }
                                if (errors.dependencia_enviar) {
                                    $('#dependencia_enviar_error').text(errors
                                        .dependencia_enviar[0]);
                                    errorMsg += `<li>${errors.dependencia_enviar[0]}</li>`;
                                }
                                if (errors.docentes_especificos) {
                                    errorMsg += `<li>${errors.docentes_especificos[0]}</li>`;
                                }
                                if (errors.egresados) {
                                    errorMsg += `<li>${errors.egresados[0]}</li>`;
                                }
                                if (errors.alumnos) {
                                    $('#alumnos_select_error').text(errors.alumnos[0]);
                                    errorMsg += `<li>${errors.alumnos[0]}</li>`;
                                }
                                if (errors.archivo_pdf) {
                                    $('#archivo_pdf_error').text(errors.archivo_pdf[0]);
                                    errorMsg += `<li>${errors.archivo_pdf[0]}</li>`;
                                }
                                if (errors.detalle_anexos_fisicos) {
                                    errorMsg += `<li>${errors.detalle_anexos_fisicos[0]}</li>`;
                                }

                                errorMsg += '</ul>';

                                // Mostrar el modal con la lista de errores
                                Swal.fire({
                                    title: "Campos incompletos o inválidos",
                                    html: errorMsg,
                                    icon: "warning",
                                    confirmButtonText: "Entendido",
                                    confirmButtonColor: '#f19e40'
                                });
                            }
                            // CASO B: Errores de lógica del controlador (ej. Asistente sin permiso, o dependencias sin jefe)
                            else if (xhr.responseJSON.error) {
                                let htmlContent =
                                    `<p class="mb-2" style="font-weight: 600;">${xhr.responseJSON.error}</p>`;

                                if (xhr.responseJSON.warnings && xhr.responseJSON.warnings
                                    .length > 0) {
                                    htmlContent +=
                                        '<ul style="text-align: left; margin-top: 10px; color: #dc3545; padding-left: 20px;">';
                                    xhr.responseJSON.warnings.forEach(warning => {
                                        htmlContent +=
                                            `<li style="margin-bottom: 5px;">${warning}</li>`;
                                    });
                                    htmlContent += '</ul>';
                                }

                                Swal.fire({
                                    title: "Error al procesar",
                                    html: htmlContent,
                                    icon: "error",
                                    confirmButtonColor: '#dc3545'
                                });
                            }
                            // CASO C: Otros mensajes de error de Laravel
                            else if (xhr.responseJSON.message) {
                                Swal.fire({
                                    title: "Error",
                                    text: xhr.responseJSON.message,
                                    icon: "error",
                                    confirmButtonColor: '#dc3545'
                                });
                            }
                        } else {
                            // CASO D: Error de red o CSRF token expirado
                            Swal.fire({
                                title: "Error Inesperado",
                                text: "Ocurrió un error de comunicación con el servidor. Por favor, recarga la página e inténtalo de nuevo.",
                                icon: "error",
                                confirmButtonColor: '#dc3545'
                            });
                        }

                        // 3. Reactivar el botón de envío para que el usuario pueda corregir y reintentar
                        $('#form_regis_doc button[type="submit"]').prop('disabled', false);
                    }
                });
            });

            // Variable para controlar si ya se cargó la pestaña de la oficina por primera vez
            let oficinaInicializada = false;

            // Escuchamos el clic en el enlace de la pestaña "De la oficina"
            $('#pills-roles-tab').on('shown.bs.tab', function(e) {

                if (!oficinaInicializada) {
                    let $botonFuts = $('.tipo-btn[data-tipo="2"]');

                    $('.tipo-btn')
                        .removeClass('bg-gradient-primary active')
                        .addClass('bg-gradient-info');

                    // Ahora activamos el de Futs
                    $botonFuts
                        .removeClass('bg-gradient-info')
                        .addClass('bg-gradient-primary active');

                    // 3. Ejecutamos la carga de la tabla
                    cargarTabla(2);

                    // 4. Marcamos como inicializada para que no se recargue cada vez que cambie de pestaña
                    oficinaInicializada = true;
                }
            });

            $('.tipo-btn').on('click', function() {
                let tipo = $(this).data('tipo');
                if (tipoActivo === tipo) return; // si ya está activo, no hace nada
                tipoActivo = tipo;

                // Resetear todos los botones
                $('.tipo-btn')
                    .removeClass('bg-gradient-primary')
                    .addClass('bg-gradient-info')
                    .removeClass('active');

                // Activar el botón presionado
                $(this)
                    .removeClass('bg-gradient-info')
                    .addClass('bg-gradient-primary')
                    .addClass('active');
                cargarTabla(tipo);
            });

            // if (dependenciaId == 24) {
            //     cargarTabla(1);
            //     $('.tipo-btn[data-tipo="1"]').click();
            // } else {
            //     cargarTabla(2);
            //     $('.tipo-btn[data-tipo="2"]').click();
            // }

            if ({{ session('dependencia_id') }} == 24 || {{ session('dependencia_id') }} == 5 ||
                {{ session('dependencia_id') }} == 4 || {{ session('dependencia_id') }} == 2) {
                $('.tipo-btn[data-tipo="1"]').removeClass('bg-gradient-info').addClass(
                    'bg-gradient-primary active');
                cargarTabla(1);
            } else {
                $('.tipo-btn[data-tipo="2"]').removeClass('bg-gradient-info').addClass(
                    'bg-gradient-primary active');
                cargarTabla(2);
            }

            $('#dependencia_enviar').on('change', function() {
                let data = $(this).select2('data'); // Obtenemos los objetos seleccionados

                let esDocente = data.some(item => item.id.trim() === "2");
                let esEgresado = data.some(item => item.id.trim() === "5");
                let esAlumno = data.some(item => item.id.trim() === "4");


                if (esDocente) {
                    // 1. Buscamos el ID exacto que tiene la opción "Docente"
                    let objetoDocente = data.find(item => item.id.trim() === "2");
                    let idDocenteArea = objetoDocente.id;

                    if ($('#input_docente_shadow').length === 0) {
                        $('#form_regis_doc').append(
                            `<input type="hidden" id="input_docente_shadow" name="dependencia_enviar[]" value="${idDocenteArea}">`
                        );
                    }

                    // 2. Limpiamos cualquier otra dependencia que se haya colado y dejamos SOLO "Docente"
                    $(this).val([idDocenteArea]).trigger('change.select2');

                    // 3. Bloqueamos para que no pueda borrar "Docente" ni agregar "Director"
                    $(this).prop('disabled', true);

                    // 4. Mostramos el buscador de la tabla userprofile
                    $('#container_docentes').fadeIn();
                    inicializarBusquedaDocentes();

                    // Agregamos un botón de "X" para resetear si el usuario se equivocó
                    if (!$('#btn-reset').length) {
                        $(this).closest('.form-group').append(
                            '<button type="button" id="btn-reset" class="btn btn-xs btn-outline-danger mt-1">Cambiar a otra dependencia</button>'
                        );
                    }
                } else if (esEgresado) {
                    // 1. Buscamos el ID exacto que tiene la opción "egresado"
                    let objetoEgresado = data.find(item => item.id.trim() === "5");
                    let idEgresadoArea = objetoEgresado.id;

                    if ($('#input_egresado_shadow').length === 0) {
                        $('#form_regis_doc').append(
                            `<input type="hidden" id="input_egresado_shadow" name="dependencia_enviar[]" value="${idEgresadoArea}">`
                        );
                    }

                    // 2. Limpiamos cualquier otra dependencia que se haya colado y dejamos SOLO "Docente"
                    $(this).val([idEgresadoArea]).trigger('change.select2');

                    // 3. Bloqueamos para que no pueda borrar "Docente" ni agregar "Director"
                    $(this).prop('disabled', true);

                    // 4. Mostramos el buscador de la tabla userprofile
                    $('#container_egresados').fadeIn();
                    inicializarBusquedaEgresados();

                    // Agregamos un botón de "X" para resetear si el usuario se equivocó
                    if (!$('#btn-reset-egresados').length) {
                        $(this).closest('.form-group').append(
                            '<button type="button" id="btn-reset-egresados" class="btn btn-xs btn-outline-danger mt-1">Cambiar a otra dependencia</button>'
                        );
                    }
                } else if (esAlumno) {
                    let idAlumnoArea = data.find(item => String(item.id).trim() === "4").id;

                    // Input shadow porque el select queda disabled y no se envía en el POST
                    if ($('#input_alumno_shadow').length === 0) {
                        $('#form_regis_doc').append(
                            `<input type="hidden" id="input_alumno_shadow" name="dependencia_enviar[]" value="${idAlumnoArea}">`
                        );
                    }

                    // Dejamos SOLO "Alumno" y bloqueamos el select
                    $(this).val([idAlumnoArea]).trigger('change.select2');
                    $(this).prop('disabled', true);

                    // Mostramos el buscador de alumnos
                    $('#container_alumnos').fadeIn();
                    inicializarBusquedaAlumnos();

                    if (!$('#btn-reset-alumnos').length) {
                        $(this).closest('.form-group').append(
                            '<button type="button" id="btn-reset-alumnos" class="btn btn-xs btn-outline-danger mt-1">Cambiar a otra dependencia</button>'
                        );
                    }
                }
            });
        });

        $('#tipo_documento').on('change', function() {
            const idTipo = $(this).val();
            const emisor = $('#emisor').val(); // Asegúrate de tener este ID en tu vista

            if (!idTipo) {
                $('#num_ex').hide();
                return;
            }

            // URL con los parámetros dinámicos
            let url = "{{ route('documentario.num_tipo_documento_expe', [':id', ':emi']) }}"
                .replace(':id', idTipo)
                .replace(':emi', emisor);

            $.ajax({
                url: url,
                type: 'GET',
                beforeSend: function() {
                    $('#num_expe').val('Calculando...');
                },
                success: function(response) {
                    // Si no hay documentos previos, response será null o vacío
                    let ultimoNumero = (response && response.numero_de_exp) ? parseInt(response
                        .numero_de_exp) : 0;
                    let proximoNumero = ultimoNumero + 1;

                    $('#num_expe').val(proximoNumero);
                    $('#num_ex').fadeIn();

                    // Opcional: Actualizar fecha automática
                    var fecha_m = new Date();
                    fecha_m.setHours(fecha_m.getHours() - 5);
                    var fecha_hora_actu = fecha_m.toISOString().slice(0, 19);
                    $('#fecha_actual').val(fecha_hora_actu);
                }
            });
        });

        function descargarWordBorrador() {
            // 1. Obtener el formulario original
            let originalForm = document.getElementById('form_regis_doc');
            if (!originalForm) return;

            // 2. Crear un formulario temporal (clon)
            let tempForm = originalForm.cloneNode(true);

            // 3. Configurar el clon
            tempForm.style.display = 'none';
            tempForm.action = "{{ route('documentario.mesaPartes.word') }}";
            tempForm.target = "_blank";
            tempForm.method = "POST";

            // 4. Copiar los valores de los selects (cloneNode no copia los valores seleccionados)
            let selectsOriginales = originalForm.querySelectorAll('select');
            let selectsClonados = tempForm.querySelectorAll('select');
            selectsOriginales.forEach((select, index) => {
                selectsClonados[index].value = select.value;
            });

            // 5. Copiar valores de textareas
            let textsOriginales = originalForm.querySelectorAll('textarea');
            let textsClonados = tempForm.querySelectorAll('textarea');
            textsOriginales.forEach((text, index) => {
                textsClonados[index].value = text.value;
            });

            // 6. Ejecutar el envío y eliminar el clon
            document.body.appendChild(tempForm);
            tempForm.submit();

            setTimeout(() => {
                document.body.removeChild(tempForm);
            }, 500);
        }

        function cargarTabla(tipo) {

            if ($.fn.DataTable.isDataTable('#datatablesSimple')) {
                $('#datatablesSimple').DataTable().clear().destroy(); // destrucción segura
            }

            let ruta_doc_emitidos =
                "{{ route('documentario.mesapar.emitidos', ['idtipo_docu' => ':id', 'emisor' => ':emi']) }}";
            let urlruta_doc_emitidosEmi = ruta_doc_emitidos.replace(':id', tipo);
            let urlruta_doc_emitidosf = urlruta_doc_emitidosEmi.replace(':emi', $('#emisor').val());

            $('#datatablesSimple').DataTable({
                scrollX: true,
                autoWidth: false,
                aaSorting: [],
                language: {
                    lengthMenu: "Mostrar _MENU_ registros por página",
                    zeroRecords: "Ningún valor encontrado",
                    info: "Mostrando de _START_ a _END_ de un total de _TOTAL_ registros",
                    infoEmpty: "Ningún valor encontrado",
                    infoFiltered: "(filtrados desde _MAX_ registros totales)",
                    search: "Buscar:",
                    loadingRecords: "Cargando...",
                    paginate: {
                        first: "Primero",
                        last: "Último",
                        next: "Siguiente",
                        previous: "Anterior"
                    },
                    emptyTable: "Ningun registro en la tabla",
                },
                processing: true,
                serverSide: true,
                ajax: urlruta_doc_emitidosf,
                columns: [{
                        data: "iddocumentos",
                        name: 'iddocumentos',
                        render: function(data, type, row) {
                            return '<div class=""><p class="fw-semibold text-dark" style="text-align: center;">' +
                                '' + data + '</p></div>';
                        }
                    },
                    {
                        data: 'numero_de_exp',
                        name: 'numero_de_exp',
                        render: function(data, type, row) {
                            return '<div class=" bg-success-subtle text-dark-emphasis"><p class="fw-semibold text-dark" style="text-align: center;">' +
                                data + '</p></div>';
                        }
                    },
                    {
                        data: "fecha_ingreso",
                        name: 'fecha_ingreso',
                        render: function(data, type, row) {

                            return '<p>' + data + '</p>';
                        }
                    },
                    {
                        data: "asunto",
                        name: 'asunto',
                        render: function(data, type, row) {
                            return '<p> <i class="fa-solid fa-calendar-days"></i> ' + data + '</p>';
                        }
                    },
                    {
                        data: "nombre_dependencia",
                        name: 'nombre_dependencia',
                        render: function(data, type, row) {
                            return '<p> <i class="fa-solid fa-calendar-days"></i> - ' + data + '</p>';
                        }
                    },
                    {
                        data: "nombre",
                        name: 'nombre',
                        render: function(data, type, row) {
                            if (data != null) {
                                return '<p> <i class="fa-solid fa-calendar-days"></i> ' + data + '</p>';
                            } else {
                                return '<p> <i class="fa-solid fa-calendar-days"></i> ---- </p>';
                            }
                        }
                    },
                    {
                        data: "btn"
                    }
                ],
                columnDefs: [{
                        targets: 0,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css({
                                'background-color': "#f19e40",
                                'white-space': 'nowrap',
                                'overflow': 'hidden',
                                'text-overflow': 'ellipsis',
                                'font-weight': 'bold'
                            });
                        }
                    },
                    {
                        targets: 1,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css({
                                'background-color': "#f19e407f",
                                'font-weight': 'bold'
                            });
                        }
                    },
                    {
                        targets: 2,
                        width: "10%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    },
                    {
                        targets: 3,
                        width: "40%",
                        createdCell: function(td, cellData) {
                            $(td).css('background-color', '#f19e402f');
                        }
                    },
                    {
                        targets: 4,
                        width: "40%",
                        createdCell: function(td, cellData) {
                            $(td).css('background-color', '#f19e402f');
                        }
                    },
                    {
                        targets: 5,
                        width: "40%",
                        createdCell: function(td, cellData) {
                            $(td).css('background-color', '#f19e402f');
                        }
                    },
                    {
                        targets: 6,
                        width: "8%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    }
                ],
                responsive: true
            });

        }

        function inicializarBusquedaDocentes() {
            $('#docentes_select').select2({
                placeholder: "Busque y seleccione uno o varios docentes",
                ajax: {
                    url: '{{ route('documentario.buscarDocentes') }}',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                },
                dropdownParent: $('#exampleModalCenter')
            });
        }

        function inicializarBusquedaEgresados() {
            $('#egresados_select').select2({
                placeholder: "Busque por N° DNI O APELLIDOS/NOMBRES y seleccione uno o varios egresados",
                ajax: {
                    url: '{{ route('documentario.buscarEgresados') }}',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                },
                dropdownParent: $('#exampleModalCenter')
            });
        }

        function inicializarBusquedaAlumnos() {
            if ($('#alumnos_select').data('select2')) return; // evita reinicializar
            $('#alumnos_select').select2({
                placeholder: "Busque por N° DNI o APELLIDOS/NOMBRES y seleccione uno o varios alumnos",
                ajax: {
                    url: '{{ route('documentario.buscarAlumnos') }}',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                },
                dropdownParent: $('#exampleModalCenter')
            });
        }

        function limpiarFormularioYRecargar() {
            $('#form_regis_doc')[0].reset();

            if ($.fn.DataTable.isDataTable('#datatablesSimple')) {
                $('#datatablesSimple').DataTable().ajax.reload();
            }

            $('.text-danger').text('');

            $('#tipo_documento').val('0');
            $('#para_su').val('0').trigger('change');
            $('#dependencia_enviar').val(null).trigger('change');
            $('#docentes_select').val(null).trigger('change');
            $('#egresados_select').val(null).trigger('change');
            $('#alumnos_select').val(null).trigger('change'); // 👈 nuevo

            $('#container_docentes').hide();
            $('#container_egresados').hide();
            $('#container_alumnos').hide(); // 👈 nuevo
            $('#num_expe').val('');
            $('#detalle_fisico').fadeOut().removeAttr('required').val('');

            $('#archivo_pdf').val('');
            $('#archivo_pdf').next('.custom-file-label').html('Seleccionar PDF...');

            $('#btn_ver_pdf').hide();
            $('#iframePreviewPdf').attr('src', '');

            if (pdfObjectUrl) {
                URL.revokeObjectURL(pdfObjectUrl);
                pdfObjectUrl = null;
            }

            $('#input_docente_shadow').remove();
            $('#input_egresado_shadow').remove();
            $('#input_alumno_shadow').remove();
            $('#btn-reset').remove();
            $('#btn-reset-egresados').remove();
            $('#btn-reset-alumnos').remove();

            $('#dependencia_enviar').prop('disabled', false);

            $('#select_requisito').val('').trigger('change');
            $('#panel_pasos_requisito').hide();
            $('#asunto').val('');
        }

        // ==========================================
        // LÓGICA DE PREVISUALIZACIÓN DE PDF
        // ==========================================
        let pdfObjectUrl = null;

        // 1. Detectar cuando se selecciona un archivo
        $('#archivo_pdf').on('change', function(e) {
            var file = e.target.files[0];
            var nextSibling = $(this).next('.custom-file-label');
            var btnVerPdf = $('#btn_ver_pdf');

            if (file && file.type === 'application/pdf') {
                nextSibling.text(file.name);
                if (pdfObjectUrl) {
                    URL.revokeObjectURL(pdfObjectUrl);
                }
                pdfObjectUrl = URL.createObjectURL(file);
                btnVerPdf.show();
            } else {
                nextSibling.text('Elegir archivo...');
                btnVerPdf.hide();
                if (pdfObjectUrl) {
                    URL.revokeObjectURL(pdfObjectUrl);
                    pdfObjectUrl = null;
                }
            }
        });

        // 2. Al hacer clic en el botón, cargar la URL y abrir el modal
        $('#btn_ver_pdf').on('click', function() {
            if (pdfObjectUrl) {
                $('#iframePreviewPdf').attr('src', pdfObjectUrl);
                $('#modalPreviewPdf').modal('show');
            }
        });

        // 3. Al cerrar el modal, limpiar el iframe para liberar memoria
        $('#modalPreviewPdf').on('hidden.bs.modal', function() {
            $('#iframePreviewPdf').attr('src', '');
        });

        $(document).on('click', '#btnCerrarPreviewPdf', function(e) {
            e.preventDefault(); // Evita comportamientos por defecto
            $('#modalPreviewPdf').modal('hide'); // Fuerza el cierre del modal
            $('#iframePreviewPdf').attr('src', ''); // Limpia el iframe para detener la carga/audio
        });

        // También aseguramos que se limpie si se cierra haciendo clic fuera del modal
        $('#modalPreviewPdf').on('hidden.bs.modal', function() {
            $('#iframePreviewPdf').attr('src', '');
        });

        // Botón para desbloquear y volver a elegir dependencias normales
        $(document).on('click', '#btn-reset', function() {
            $('#dependencia_enviar').prop('disabled', false).val(null).trigger('change');
            $('#container_docentes').hide();
            $('#docentes_select').val(null).trigger('change');
            $('#input_docente_shadow').remove();
            $(this).remove();
        });

        $(document).on('click', '#btn-reset-egresados', function() {
            $('#dependencia_enviar').prop('disabled', false).val(null).trigger('change');
            $('#container_egresados').hide();
            $('#egresados_select').val(null).trigger('change');
            $('#input_egresado_shadow').remove();
            $(this).remove();
        });

        $(document).on('click', '#btn-reset-alumnos', function() {
            $('#dependencia_enviar').prop('disabled', false).val(null).trigger('change');
            $('#container_alumnos').hide();
            $('#alumnos_select').val(null).trigger('change');
            $('#input_alumno_shadow').remove();
            $(this).remove();
        });

        const requisitosData = @json($requisitosJs ?? []);

        $('#select_requisito').on('change', function() {
            const reqId = $(this).val();
            const panel = $('#panel_pasos_requisito');

            // 🔹 PASO 0: LIMPIAR SIEMPRE el panel antes de hacer cualquier cosa
            $('#titulo_requisito_sel').empty();
            $('#lista_pasos_requisito').empty();
            $('#oficina_emisora_hidden').val('');

            if (!reqId) {
                panel.fadeOut(200); // Ocultar suavemente si no hay selección
                return;
            }

            const req = requisitosData.find(r => r.id == reqId);
            if (!req) {
                console.warn('Requisito no encontrado en requisitosData:', reqId);
                return;
            }

            // 🔹 PASO 1: Renderizar título
            $('#titulo_requisito_sel').html(
                `<span class="badge badge-primary mr-2">${req.codigo}</span> ${req.nombre}`
            );

            // 🔹 PASO 2: Renderizar los pasos
            let html = '';
            if (req.descripcion) {
                html += `<small class="text-muted font-weight-bold d-block mb-1">
                    <i class="fas fa-list-ol"></i> Pasos para obtener este requisito:
                 </small><ul class="list-unstyled mb-0">`;
                req.descripcion.split(/\r\n|\r|\n/).forEach(parte => {
                    if (parte.trim() !== '') {
                        html += `<li class="text-dark small mb-1">
                            <i class="fas fa-check-circle text-success mr-1"></i> ${parte.trim()}
                         </li>`;
                    }
                });
                html += '</ul>';
            }
            $('#lista_pasos_requisito').html(html);

            // 🔹 PASO 3: Mostrar el panel (usar fadeOut + fadeIn para forzar el refresh visual)
            panel.stop(true, true).fadeOut(100, function() {
                panel.fadeIn(300);
            });

            // 🔹 PASO 4: Pre-llenar el ASUNTO (solo si está vacío o si es el primer cambio)
            const asuntoActual = $('#asunto').val().trim();
            if (!asuntoActual || asuntoActual.startsWith('SOLICITO:')) {
                $('#asunto').val(`SOLICITO: ${req.nombre.toUpperCase()}`);
            }

            // 🔹 PASO 5: Guardar la oficina emisora
            $('#oficina_emisora_hidden').val(req.oficina_id || '');

            // 🔹 PASO 6: Ajustar el accept del PDF
            if (req.tipo_archivo === 'imagen') {
                $('#archivo_pdf').attr('accept', 'image/*');
            } else {
                $('#archivo_pdf').attr('accept', 'application/pdf');
            }

            // 🔹 DEBUG: Descomenta esto si sigue fallando, para ver qué está llegando
            // console.log('Requisito seleccionado:', req);
            // console.log('Oficina emisora ID:', req.oficina_id);
        });
    </script>

    <script>
        function toggleEntidadExterna(checkbox) {
            const fields = document.getElementById('entidadExternaFields');
            fields.style.display = checkbox.checked ? 'block' : 'none';
        }
    </script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectRequisito = document.getElementById('select_requisito');
        const divProyecto = document.getElementById('div-proyecto-vinculado');
        const selectProyecto = document.getElementById('id_proyecto_vinculado');

        console.log('1. ¿Existe el select de requisitos?', selectRequisito);

        if (selectRequisito) {
            selectRequisito.addEventListener('change', function() {
                console.log('2. ¡Evento change disparado!');
                
                let textoOpcion = this.options[this.selectedIndex].text;
                console.log('3. Texto de la opción seleccionada:', textoOpcion);
                
                // Extrae el código que está entre corchetes [ ]
                let match = textoOpcion.match(/\[(.*?)\]/);
                let codigoSeleccionado = match ? match[1].trim() : '';
                console.log('4. Código extraído de los corchetes:', codigoSeleccionado);

                // ⚠️ IMPORTANTE: Cambia 'APROB_PROYECTO' por el código REAL de tu BD
                // Si en tu BD el código es 'e', '5', o 'PROY', ponlo aquí.
                if (codigoSeleccionado === 'APROB_PROYECTO') { 
                    console.log('5. ¡Condición cumplida! Mostrando el div de proyectos.');
                    divProyecto.style.display = 'block';
                    selectProyecto.setAttribute('required', 'required');
                } else {
                    console.log('5. Condición NO cumplida. Ocultando div.');
                    divProyecto.style.display = 'none';
                    selectProyecto.removeAttribute('required');
                    selectProyecto.value = '';
                }
            });
        } else {
            console.error('ERROR CRÍTICO: No se encontró el elemento con id="select_requisito"');
        }
    });
</script>
@stop
