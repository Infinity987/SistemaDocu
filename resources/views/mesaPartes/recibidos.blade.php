@extends('adminlte::page')

@section('title', "$rol->nombre_dependencia")

@section('content_header')
    @canany(['documentario.mesapar.bandeja', 'alumno.matricula.index', 'docente.index'])
        <div class="callout callout-danger shadow">
            <section class="content-header p-0">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1><i class="fas fa-sign-in-alt"></i> <i class="fas fa-inbox"></i> --| BANDEJA DOCUMENTARIA</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item active">inicio</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    @endcanany
@stop

@section('content')
    @canany(['documentario.mesapar.bandeja', 'alumno.matricula.index', 'docente.index'])
        <div class="row mb-3">
            <div class="col-lg-4 col-6">
                <div class="small-box bg-success shadow">
                    <div class="inner">
                        <h3 class="mb-0">{{ $cont_fecha[0]->verde ?: '0' }}</h3>
                        <p class="mb-0"><i class="fas fa-clock mr-1"></i> Documentos con 1 día</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <a href="#" class="small-box-footer" data-tipo="1" onclick="filtrarPorTipo(1)">
                        <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-warning shadow">
                    <div class="inner">
                        <h3 class="mb-0">{{ $cont_fecha[0]->amarillo ?: '0' }}</h3>
                        <p class="mb-0"><i class="fas fa-hourglass-half mr-1"></i> Documentos con 2 días</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <a href="#" class="small-box-footer" data-tipo="2" onclick="filtrarPorTipo(2)">
                        <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-danger shadow">
                    <div class="inner">
                        <h3 class="mb-0">{{ $cont_fecha[0]->rojo ?: '0' }}</h3>
                        <p class="mb-0"><i class="fas fa-exclamation-circle mr-1"></i> Documentos con más de 2 días</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <a href="#" class="small-box-footer" data-tipo="3" onclick="filtrarPorTipo(3)">
                        <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            @if (session()->has('gmail_link'))
                @if (session()->has('pdf_descargar') && file_exists(session('pdf_descargar')))
                    <script>
                        window.addEventListener('load', function() {
                            setTimeout(function() {
                                const link = document.createElement('a');
                                link.href =
                                    "{{ asset('documentos/documentos_director_pdf/' . basename(session('pdf_descargar'))) }}";
                                link.download = "{{ basename(session('pdf_descargar')) }}";
                                document.body.appendChild(link);
                                link.click();
                                document.body.removeChild(link);
                            }, 500);
                        });
                    </script>
                    @php session()->forget('pdf_descargar'); @endphp
                @endif

                <div class="alert alert-success border-success shadow-sm mb-4" role="alert">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <h5 class="alert-heading mb-1 text-success">
                                <i class="fas fa-check-circle me-2"></i> ¡Documento Registrado con Éxito!
                            </h5>
                            <p class="mb-0 text-dark">
                                El sistema ha guardado el documento y descargado el PDF automáticamente.
                                Ahora haz clic en el botón para abrir Gmail, <strong>arrastra el archivo PDF descargado</strong>
                                y presiona Enviar.
                            </p>
                        </div>
                        <a href="{{ session('gmail_link') }}" target="_blank" class="btn btn-danger btn-lg shadow-sm">
                            <i class="fab fa-google me-2"></i> Abrir Gmail y Enviar
                        </a>
                    </div>
                </div>
            @endif

            <div class="row">
                <input type="hidden" id="emisor" value="{{ $depen }}">
                <div class="col-12">
                    <div class="card card-success card-outline">
                        <div class="card-header m-0 p-1" style="background-color: #f0f0f0">
                            <div class="row justify-content-center">
                                <div class="col-lg-12">
                                    <div class="container">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                                                <button data-tipo="1" type="button"
                                                    class="btn btn-block bg-gradient-info btn-sm tipo-btn">
                                                    <i class="fas fa-sign-in-alt"></i> Recibidos
                                                    <span
                                                        class="badge badge-danger">{{ $cont_est[0]->cont_estado ?: '' }}</span>
                                                </button>
                                            </div>
                                            <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                                                <button data-tipo="2" type="button"
                                                    class="btn btn-block bg-gradient-info btn-sm tipo-btn">
                                                    <i class="fas fa-user-clock"></i> Pendientes
                                                    <span
                                                        class="badge badge-danger">{{ $cont_est[1]->cont_estado ?: '' }}</span>
                                                </button>
                                            </div>
                                            <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                                                <button data-tipo="3" type="button"
                                                    class="btn btn-block bg-gradient-info btn-sm tipo-btn">
                                                    <i class="fas fa-calendar-check"></i> Atendidos
                                                    <span
                                                        class="badge badge-danger">{{ $cont_est[2]->cont_estado ?: '' }}</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body" style="overflow-x: auto;">
                            <table id="datatablesS" class="table table-hover">
                                <thead>
                                    <tr style="background-color:#f19e40; text-transform: uppercase;">
                                        <th class="text-center align-middle"><i class="fas fa-building"></i><br>OFICINA</th>
                                        <th class="text-center align-middle"><i class="fas fa-folder-open"></i><br>N° EXPE.</th>
                                        <th class="text-center align-middle"><i class="fas fa-paper-plane"></i><br>FECHA ENVÍO
                                        </th>
                                        <th class="text-center align-middle"><i class="fas fa-inbox"></i><br>FECHA RECEP.</th>
                                        <th class="text-center align-middle"><i class="fas fa-file-alt"></i><br>ASUNTO</th>
                                        <th class="text-center align-middle"><i class="fas fa-id-card"></i><br>PARA:</th>
                                        <th class="text-center align-middle"><i class="fas fa-user"></i><br>DE:</th>
                                        <th class="text-center align-middle"><i class="fas fa-user"></i><br>RECEPCIONADO POR:
                                        </th>
                                        <th class="text-center align-middle"><i class="fas fa-comment-alt"></i><br>MOTIVO</th>
                                        <th class="text-center align-middle"><i class="fas fa-paperclip"></i><br>ARCHIVOS</th>
                                        <th class="text-center align-middle"><i class="fas fa-file-pdf"></i><br>ENTREGA:</th>
                                        <th class="text-center align-middle"><i class="fas fa-cogs"></i><br>ACCIONES</th>
                                        <th class="text-center align-middle"><i class="fas fa-cogs"></i><br>OBSERVACION:</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endcanany

    {{-- MODAL: Formulario para Emitir Documentos --}}
    <div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-align-justify"></i> Formulario para Emitir Documentos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('documentario.enviardocumentos.responder') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="iddocument" value="">
                        <input type="hidden" name="dependencia" value="{{ $rol->iddependencias }}">
                        <input type="hidden" name="firma_x" id="firma_x">
                        <input type="hidden" name="firma_y" id="firma_y">
                        <input type="hidden" name="firmas_json" id="firmas_json">

                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="folio">Folio: <span class="text-danger">*</span></label>
                                <input class="form-control" type="number" id="folio" name="folio">
                                <span id="folio_error" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label>Asunto <span class="text-danger">*</span></label>
                                <textarea id="asunto" class="form-control" rows="3" placeholder="Escriba el asunto del documento ..."
                                    name="asunto"></textarea>
                                <span id="asunto_error" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="oficina_destino">Seleccionar la oficina a destino:</label>
                                <select id="oficina_destino" name="oficina_destino"
                                    class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger"
                                    style="width: 100%;">
                                    <option>Seleccione la oficina</option>
                                    @foreach ($dependencias as $oficinas)
                                        <option value="{{ $oficinas->iddependencias }}">
                                            {{ $oficinas->nombre_dependencia }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @if ($id_depen == 2)
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="tramite_documento">Seleccionar que se hara con el documento:</label>
                                    <select id="tramite_documento" name="tramite_documento"
                                        class="form-control select2 select2-danger"
                                        data-dropdown-css-class="select2-danger" style="width: 100%;">
                                        <option>Seleccione la opcion</option>
                                        @foreach ($detalledocumento as $detalle)
                                            <option value="{{ $detalle->iddetalle_tramite }}">
                                                {{ $detalle->nombre_detalle_tramite }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="recomendaciones">RECOMENDACIONES</label>
                                <textarea class="form-control" id="recomendaciones" name="recomendaciones" rows="4" required></textarea>
                            </div>
                        </div>

                        @if ($id_depen == 2)
                            <button type="button" id="generarPdfBtn" class="btn btn-info"><i
                                    class="fas fa-file-pdf"></i> Generar PDF</button>
                            <div id="pdfViewer" style="margin-top: 20px;"></div>
                        @endif

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="entregaOpciones">Modo de Entrega</label>
                                <select class="form-control" id="entregaOpciones" name="entregaOpciones">
                                    <option>Seleccione la opcion</option>
                                    <option value="1">Entregar documentos en físico</option>
                                    <option value="2">Entregar documentos virtual</option>
                                    <option value="3">Entregar documentos virtual y fisico</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group" id="subirArchivo" style="display: none;">
                                <label for="archivo_virtual">Subir Archivo</label>
                                <input type="file" class="form-control" id="archivo_virtual" name="archivo_virtual">
                                <canvas id="pdf-canvas" width="600" height="800"
                                    style="border: 1px solid #ccc;"></canvas>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center align-items-center my-2">
                            <button type="button" id="btn-anterior"
                                class="btn btn-sm btn-secondary mr-2">Anterior</button>
                            <span>Página <span id="pagina-actual">1</span> de <span id="total-paginas">1</span></span>
                            <button type="button" id="btn-siguiente"
                                class="btn btn-sm btn-secondary ml-2">Siguiente</button>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="pagina_firma">¿En qué página deseas que aparezca la firma?</label>
                                <select multiple class="form-control" id="pagina_firma" name="pagina_firma[]">
                                    @for ($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i
                                    class="fas fa-window-close"></i> Cerrar</button>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL: Historial de Archivos --}}
    <div class="modal fade" id="modalHistorialArchivos" tabindex="-1" aria-labelledby="modalHistorialLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-history me-2"></i> Historial de Archivos del Expediente</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body" id="modalHistorialBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2">Cargando archivos...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL: Observación de Documento --}}
    <div class="modal fade" id="modalObservacion" tabindex="-1" role="dialog" aria-labelledby="modalObservacionLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i> Observar / Devolver Documento
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <form action="{{ route('documentario.observacion.registrar') }}" method="POST" id="formObservacion">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning small">
                            <i class="fas fa-info-circle me-1"></i> Al observar este documento, se notificará a la
                            dependencia de origen para que subsane la inconsistencia. El estado del documento se mantendrá
                            sin cambios hasta su corrección.
                        </div>
                        <input type="hidden" name="iddocumentos" id="obs_iddocumentos">
                        <input type="hidden" name="idmovimiento" id="obs_idmovimiento">
                        <input type="hidden" name="dependencia_destino_id" id="obs_dependencia_destino">
                        <input type="hidden" name="dependencia_observa_id" value="{{ $depen }}">
                        <input type="hidden" name="id_user_observa" value="{{ Auth::user()->id }}">

                        <div class="form-group">
                            <label for="obs_descripcion" class="fw-bold">Motivo de la observación <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="obs_descripcion" name="descripcion" rows="4"
                                placeholder="Ej: Falta adjuntar el DNI del solicitante, el monto no coincide con la solicitud, etc." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i
                                class="fas fa-times me-1"></i> Cancelar</button>
                        <button type="submit" class="btn btn-warning text-dark fw-bold"><i class="fas fa-save me-1"></i>
                            Registrar Observación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL: Selección de Entidad Certificadora --}}
    <div class="modal fade" id="modalSeleccionEntidad" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title text-white"><i class="fas fa-shield-alt"></i> Verificar Firma Digital</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body text-center">
                    <p class="mb-3">Seleccione la entidad certificadora contra la cual desea validar el documento:</p>
                    <p id="nombreArchivoSeleccionado" class="text-muted small font-weight-bold"></p>
                    <div class="row">
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-primary btn-block p-3 entidad-btn"
                                data-entidad="reniec">
                                <i class="fas fa-id-card fa-2x mb-2"></i><br><strong>RENIEC</strong><br><small>Firma
                                    Digital</small>
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-success btn-block p-3 entidad-btn"
                                data-entidad="refirma">
                                <i class="fas fa-certificate fa-2x mb-2"></i><br><strong>REFIRMA</strong><br><small>Firma
                                    Digital</small>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL: Resultado de la Verificación --}}
    <div class="modal fade" id="modalResultadoFirma" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header" id="headerResultadoFirma">
                    <h5 class="modal-title text-white"><i class="fas fa-shield-alt"></i> Resultado de Verificación</h5>
                    <button type="button" class="close text-white cerrar-modal-firma" data-dismiss="modal"
                        aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body" id="bodyResultadoFirma"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary cerrar-modal-firma"
                        data-dismiss="modal">Cerrar</button>
                    <a href="https://apps.firmaperu.gob.pe/web/validador.xhtml" target="_blank"
                        class="btn btn-outline-info">
                        <i class="fas fa-external-link-alt"></i> Validar en web oficial de RENIEC
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css" />
    @livewireStyles

    <style>
        /* ===== Select2 ===== */
        .select2-container--default .select2-selection--single {
            height: calc(2.25rem + 2px) !important;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        .select2-container {
            width: 100% !important;
        }

        #datatablesS td:nth-child(5) {
            max-width: 320px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ===== Modal de verificación ===== */
        #modalResultadoFirma .modal-content {
            max-height: 90vh;
            display: flex;
            flex-direction: column;
        }

        #modalResultadoFirma .modal-body {
            overflow-y: auto;
            flex: 1 1 auto;
            -webkit-overflow-scrolling: touch;
        }

        #modalResultadoFirma .modal-header,
        #modalResultadoFirma .modal-footer {
            flex-shrink: 0;
        }

        #modalResultadoFirma .modal-header .close {
            position: relative;
            z-index: 1050;
            cursor: pointer;
            font-size: 1.6rem;
            opacity: 1;
        }

        #modalResultadoFirma .modal-header .close:hover {
            opacity: 0.7;
        }

        #modalResultadoFirma .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        #modalResultadoFirma .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        #modalResultadoFirma .modal-body::-webkit-scrollbar-thumb {
            background: #b0b0b0;
            border-radius: 4px;
        }

        #modalResultadoFirma .modal-body::-webkit-scrollbar-thumb:hover {
            background: #888;
        }

        /* ===== Múltiples modales simultáneos ===== */
        .modal-backdrop {
            z-index: 1040 !important;
        }

        #modalHistorialArchivos {
            z-index: 1050 !important;
        }

        #modalSeleccionEntidad {
            z-index: 1060 !important;
        }

        #modalResultadoFirma {
            z-index: 1070 !important;
        }

        /* Asegurar que los botones de cierre estén por encima */
        #modalHistorialArchivos .modal-header .close,
        #modalHistorialArchivos .modal-footer .btn {
            position: relative;
            z-index: 1060;
        }
    </style>
@stop

@section('js')
    <script>
        window.dependenciaId = {{ $depen }};
    </script>
    @vite('resources/js/app.js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    @livewireScripts

    {{-- ========== LÓGICA DEL FORMULARIO (PDF + Firma) ========== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const entregaOpciones = document.getElementById('entregaOpciones');
            const subirArchivoDiv = document.getElementById('subirArchivo');
            const paginaFirmaInput = document.getElementById('pagina_firma');
            const paginaFirmaDiv = paginaFirmaInput.closest('.form-group');
            const archivoInput = document.getElementById('archivo_virtual');
            const canvas = document.getElementById('pdf-canvas');

            let archivoPDF = null,
                paginaActual = 1,
                totalPaginas = 1,
                coordenadasFirmas = {};

            const toggleFirmaFields = (mostrar) => {
                paginaFirmaDiv.style.display = mostrar ? 'block' : 'none';
                paginaFirmaInput.required = mostrar;
                if (subirArchivoDiv) subirArchivoDiv.style.display = mostrar ? 'block' : 'none';
            };

            toggleFirmaFields(entregaOpciones.value === '2' || entregaOpciones.value === '3');

            entregaOpciones.addEventListener('change', function() {
                toggleFirmaFields(this.value === '2' || this.value === '3');
            });

            archivoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file && file.type === 'application/pdf') {
                    const fileReader = new FileReader();
                    fileReader.onload = function() {
                        const typedarray = new Uint8Array(this.result);
                        pdfjsLib.getDocument(typedarray).promise.then(pdf => {
                            archivoPDF = pdf;
                            totalPaginas = pdf.numPages;
                            paginaActual = parseInt(paginaFirmaInput.value || 1);
                            document.getElementById('total-paginas').textContent = totalPaginas;
                            document.getElementById('pagina-actual').textContent = paginaActual;
                            renderizarPagina(paginaActual);
                        });
                    };
                    fileReader.readAsArrayBuffer(file);
                }
            });

            paginaFirmaInput.addEventListener('change', function() {
                const nuevaPagina = parseInt(this.value || 1);
                if (archivoPDF && nuevaPagina >= 1 && nuevaPagina <= totalPaginas) {
                    paginaActual = nuevaPagina;
                    document.getElementById('pagina-actual').textContent = paginaActual;
                    renderizarPagina(paginaActual);
                }
            });

            canvas.addEventListener('click', function(e) {
                const rect = canvas.getBoundingClientRect();
                const x = e.clientX - rect.left,
                    y = e.clientY - rect.top;
                if (!coordenadasFirmas[paginaActual]) coordenadasFirmas[paginaActual] = [];

                const firmaIndex = coordenadasFirmas[paginaActual].findIndex(f =>
                    x >= f.x + 105 && x <= f.x + 120 && y >= f.y - 5 && y <= f.y + 10
                );

                if (firmaIndex !== -1) {
                    coordenadasFirmas[paginaActual].splice(firmaIndex, 1);
                } else {
                    coordenadasFirmas[paginaActual].push({
                        x,
                        y
                    });
                }
                renderizarPagina(paginaActual);
            });

            function renderizarPagina(pagina) {
                archivoPDF.getPage(pagina).then(page => {
                    const scale = 0.7;
                    const viewport = page.getViewport({
                        scale
                    });
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;
                    const context = canvas.getContext('2d');

                    page.render({
                        canvasContext: context,
                        viewport
                    }).promise.then(() => {
                        if (coordenadasFirmas[pagina]) {
                            coordenadasFirmas[pagina].forEach(({
                                x,
                                y
                            }) => {
                                context.fillStyle = 'rgba(255,0,0,0.3)';
                                context.fillRect(x, y, 120, 40);
                                context.strokeStyle = 'red';
                                context.lineWidth = 2;
                                context.strokeRect(x, y, 120, 40);
                                context.fillStyle = 'black';
                                context.font = '12px Arial';
                                context.fillText('Aquí irá la firma', x + 10, y + 25);
                                context.fillStyle = 'white';
                                context.fillRect(x + 105, y - 5, 15, 15);
                                context.fillStyle = 'red';
                                context.fillText('✖', x + 107, y + 7);
                            });
                        }
                    });
                }).catch(err => console.error('Página inválida:', err));
            }

            const actualizarPagina = (delta) => {
                paginaActual = Math.max(1, Math.min(totalPaginas, paginaActual + delta));
                paginaFirmaInput.value = paginaActual;
                document.getElementById('pagina-actual').textContent = paginaActual;
                renderizarPagina(paginaActual);
            };

            document.getElementById('btn-anterior').addEventListener('click', () => actualizarPagina(-1));
            document.getElementById('btn-siguiente').addEventListener('click', () => actualizarPagina(1));

            const formRegis = document.getElementById('form_regis_doc');
            if (formRegis) {
                formRegis.addEventListener('submit', function() {
                    document.getElementById('firmas_json').value = JSON.stringify(coordenadasFirmas);
                });
            }
        });
    </script>

    {{-- ========== DATATABLE + BOTONES ========== --}}
    <script>
        let tipoActivo = null;

        $(document).ready(function() {
            $('.tipo-btn').on('click', function() {
                const tipo = $(this).data('tipo');
                if (tipoActivo === tipo) return;
                tipoActivo = tipo;

                $('.tipo-btn').removeClass('bg-gradient-primary active').addClass('bg-gradient-info');
                $(this).removeClass('bg-gradient-info').addClass('bg-gradient-primary active');
                cargarTabla(tipo);
            });
            $('.tipo-btn[data-tipo="1"]').click();
        });

        function cargarTabla(tipo) {
            if ($.fn.DataTable.isDataTable('#datatablesS')) {
                $('#datatablesS').DataTable().clear().destroy();
            }

            let ruta = "{{ route('documentario.bandeja.bandejaEstado', ['idtipo_estado' => ':id', 'emisor' => ':emi']) }}";
            let url = ruta.replace(':id', tipo).replace(':emi', $('#emisor').val());

            const tabless = $('#datatablesS').DataTable({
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
                ajax: url,
                columns: [{
                        data: "nom_emiso",
                        name: 'nom_emiso',
                        className: "text-left align-middle",
                        render: function(data) {
                            const emisor = data ? data.trim() : "";
                            const config = {
                                'Docente': {
                                    icono: "fas fa-chalkboard-teacher",
                                    color: "#0b511b",
                                    font: "font-weight-bold"
                                },
                                'Egresado': {
                                    icono: "fas fa-user-graduate",
                                    color: "#0b511b",
                                    font: "font-weight-bold"
                                }
                            };
                            const c = config[emisor] || {
                                icono: "fas fa-building",
                                color: "#3e2723",
                                font: "font-weight-semibold"
                            };
                            return `<div style="color: ${c.color}; display: flex; align-items: center;" class="${c.font}">
                                <span style="width: 25px; display: inline-block; text-align: center;"><i class="${c.icono} mr-2"></i></span>
                                <span>${emisor}</span>
                            </div>`;
                        }
                    },
                    {
                        data: 'iddocument',
                        name: 'iddocument',
                        className: "text-center font-weight-bold"
                    },
                    {
                        data: "fecha_de_envio",
                        className: "text-center"
                    },
                    {
                        data: "fecha_de_recepcion",
                        className: "text-center"
                    },
                    {
                        data: "asunt",
                        className: "text-left"
                    },
                    {
                        data: "nombre_receptor",
                        className: "text-center"
                    },
                    {
                        data: "nombre_doce",
                        className: "text-left"
                    },
                    {
                        data: "nombre_recep_docu",
                        className: "text-left"
                    },
                    {
                        data: "nom_deta_trami",
                        name: 'nom_deta_trami',
                        render: (data) => '<p> ' + data + '</p>'
                    },
                    {
                        data: "historial_pdfs",
                        className: "text-center",
                        render: function(data, type, row) {
                            if (!data) return '<span class="text-muted">-</span>';
                            const pdfs = JSON.parse(data);
                            if (pdfs.length === 0) return '<span class="text-muted">-</span>';
                            const filesData = encodeURIComponent(JSON.stringify(pdfs));
                            return `<button type="button" class="btn btn-sm btn-outline-primary btn-ver-historial" data-pdfs="${filesData}" data-exp="${row.num_exp}">
                                <i class="fas fa-folder-open me-1"></i> Ver Archivos (${pdfs.length})
                            </button>`;
                        }
                    },
                    {
                        data: "tipo_pdf",
                        name: 'tipo_pdf',
                        render: function(data, type) {
                            if (type !== 'display') return data;
                            const opciones = {
                                1: '<span class="badge badge-warning">📦 Solo Físico</span>',
                                2: '<span class="badge badge-info">💻 Solo Virtual</span>',
                                3: '<span class="badge badge-success">🔄 Mixto</span>'
                            };
                            return opciones[data] ??
                                '<span class="badge badge-secondary">Sin especificar</span>';
                        }
                    },
                    {
                        data: "btn"
                    },
                    { // ✅ COLUMNA DE HISTORIAL DE OBSERVACIONES
                        data: "historial_observaciones",
                        className: "text-center align-middle",
                        render: function(data, type, row) {
                            if (!data || data === '[]' || data === 'null' || data === null) {
                                return '<span class="badge badge-secondary shadow-sm"><i class="fas fa-minus-circle mr-1"></i> Sin obs.</span>';
                            }
                            try {
                                const historial = JSON.parse(data);
                                const ultima = historial[historial.length -
                                    1]; // Tomamos la más reciente para el badge

                                if (ultima.estado == 1) {
                                    return `<span class="badge badge-success shadow-sm btn-toggle-obs" style="cursor: pointer;" title="Clic para ver historial completo">
                            <i class="fas fa-check-circle mr-1"></i> Subsanado (${historial.length}) <i class="fas fa-chevron-down ml-1"></i>
                        </span>`;
                                } else {
                                    return `<span class="badge badge-danger shadow-sm btn-toggle-obs" style="cursor: pointer;" title="Clic para ver historial completo">
                            <i class="fas fa-exclamation-circle mr-1"></i> Pendiente (${historial.length}) <i class="fas fa-chevron-down ml-1"></i>
                        </span>`;
                                }
                            } catch (e) {
                                return '<span class="badge badge-warning shadow-sm">Error</span>';
                            }
                        }
                    }
                ],
                columnDefs: [{
                        targets: 0,
                        width: "5%",
                        createdCell: (td) => $(td).css({
                            'background-color': "#f19e40",
                            'max-width': '100px',
                            'white-space': 'normal',
                            'word-wrap': 'break-word'
                        })
                    },
                    {
                        targets: [1, 2, 3, 5, 7, 8, 9, 10, 11, 12],
                        width: "5%",
                        createdCell: (td) => $(td).css('background-color', "#f19e402f")
                    },
                    {
                        targets: 4,
                        width: "30%",
                        createdCell: (td, cellData) => {
                            $(td).css('background-color', "#f19e402f");
                            $(td).attr('title', cellData);
                        }
                    },
                    {
                        targets: 6,
                        width: "25%",
                        createdCell: (td) => $(td).css('background-color', "#f19e402f")
                    }
                ],
                responsive: true
            });

            if (tipo == 1) {
                tabless.column(3).visible(false);
                tabless.column(7).visible(false);
                tabless.draw();
            }
        }

        $(document).on('click', '#datatablesS .btn-toggle-obs', function() {
            let tr = $(this).closest('tr');
            let table = $('#datatablesS').DataTable();

            // Fallback por si DataTables Responsive modifica la estructura
            if (table.row(tr).length === 0) {
                tr = tr.prev();
            }

            let row = table.row(tr);

            if (row.child.isShown()) {
                // Si ya está abierto, lo cerramos
                row.child.hide();
                tr.removeClass('shown');
                $(this).find('.fa-chevron-up').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            } else {
                // Si está cerrado, lo abrimos con los detalles
                let data = row.data();

                // ✅ CORRECCIÓN: Usar 'historial_observaciones' en lugar de 'detalle_observacion'
                if (data && data.historial_observaciones && data.historial_observaciones !== 'null' && data
                    .historial_observaciones !== null && data.historial_observaciones !== '[]') {
                    row.child(formatObsDetails(data.historial_observaciones)).show();
                    tr.addClass('shown');
                    $(this).find('.fa-chevron-down').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                }
            }
        });

        function formatObsDetails(data) {
            try {
                const historial = JSON.parse(data);
                if (!historial || historial.length === 0) {
                    return '<div class="p-3 text-muted m-2 text-center"><i class="fas fa-info-circle fa-2x mb-2"></i><br>No hay registros de observaciones para este documento.</div>';
                }

                let html = '<div class="p-3 m-2">';
                html +=
                    '<h6 class="text-primary mb-3"><i class="fas fa-history mr-1"></i> Historial de Observaciones y Subsanaciones</h6>';

                historial.forEach((obs, index) => {
                    const colorClass = obs.estado == 1 ? 'success' : 'danger';
                    const icon = obs.estado == 1 ? 'fa-check-circle' : 'fa-exclamation-triangle';
                    const statusText = obs.estado == 1 ? 'Subsanado' : 'Pendiente de subsanación';

                    html += `
                                <div class="mb-3 p-3 bg-light rounded border border-${colorClass}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="text-${colorClass} mb-0">
                                            <i class="fas ${icon} mr-1"></i> Iteración ${index + 1}: ${statusText}
                                        </h6>
                                        <small class="text-muted"><i class="fas fa-calendar-alt mr-1"></i> ${obs.fecha_obs}</small>
                                    </div>
                                    <hr class="my-2">
                                    <div class="mb-2">
                                        <small class="text-muted d-block">
                                            <i class="fas fa-exclamation-triangle text-warning mr-1"></i> Observación enviada:
                                        </small>
                                        <p class="mb-0 bg-white p-2 rounded border text-dark">${obs.descripcion}</p>
                                    </div>
                            `;

                    if (obs.estado == 1) {
                        html += `
                                <div class="mt-2">
                                    <small class="text-muted d-block">
                                        <i class="fas fa-check-circle text-success mr-1"></i> Fecha de Resolución:
                                    </small>
                                    <p class="mb-1 text-success font-weight-bold">${obs.fecha_res}</p>
                                    <small class="text-muted d-block">
                                        <i class="fas fa-comment-alt text-info mr-1"></i> Comentario de subsanación:
                                    </small>
                                    <p class="mb-0 bg-success text-white p-2 rounded">${obs.comentario}</p>
                                </div>
                            `;
                    } else {
                        html += `
                                <div class="mt-2">
                                    <small class="text-muted d-block">
                                        <i class="fas fa-hourglass-half text-danger mr-1"></i> Estado actual:
                                    </small>
                                    <p class="mb-0 text-danger font-weight-bold">Aún no ha sido subsanado</p>
                                </div>
                            `;
                    }

                    html += '</div>'; // Cierra la tarjeta de esta iteración
                });

                html += '</div>'; // Cierra el contenedor principal
                return html;
            } catch (e) {
                return `<div class="p-3 text-danger m-2"><i class="fas fa-exclamation-circle mr-1"></i> Error al cargar el historial de observaciones.</div>`;
            }
        }

        @if (session('error'))
            Swal.fire({
                title: "ERROR!",
                text: "{{ session('error') }}",
                icon: "error"
            });
        @endif
        @if (session('success'))
            Swal.fire({
                title: "BUEN TRABAJO!",
                text: "{{ session('success') }}",
                icon: "success"
            });
        @endif
    </script>

    {{-- ========== MODAL FORM + HISTORIAL + OBSERVACIÓN ========== --}}
    <script>
        // Modal formulario
        $('#formModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            $(this).find('input[name="iddocument"]').val(button.data('id'));
        });

        // Forzar cierre del modal de historial
        $(document).on('click', '#modalHistorialArchivos .close, #modalHistorialArchivos [data-dismiss="modal"]', function(
            e) {
            e.preventDefault();
            $('#modalHistorialArchivos').modal('hide');
        });

        // Cerrar al hacer clic fuera
        $('#modalHistorialArchivos').on('click', function(e) {
            if (e.target === this) {
                $(this).modal('hide');
            }
        });

        // Modal historial
        $(document).on('click', '.btn-ver-historial', function() {
            const pdfs = JSON.parse(decodeURIComponent($(this).data('pdfs')));
            const expActual = $(this).data('exp');

            let html =
                `<p class="text-muted mb-3">Expediente actual: <strong class="text-primary">${expActual}</strong></p><div class="list-group">`;

            pdfs.forEach((pdf, index) => {
                const badgeClass = (index === 0) ? 'bg-success' : 'bg-secondary';
                const label = (index === 0) ? '📄 Documento Actual' : '📂 Antecedente';
                const tipos = {
                    1: ['Solo Físico', '📦'],
                    2: ['Solo Virtual', '💻'],
                    3: ['Mixto', '🔄']
                };
                const [tipoTexto, tipoIcon] = tipos[pdf.tipo_entrega] || ['No especificado', '❓'];
                const pdfUrl = `/documentos/documentos_director_pdf/${pdf.file}`;

                html += `
                    <div class="list-group-item p-3 mb-2 border rounded shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="badge ${badgeClass} me-2">${label}</span>
                                <span class="badge bg-light text-dark border me-2">${tipoIcon} ${tipoTexto}</span>
                                <strong class="text-dark">Exp. ${pdf.exp}</strong>
                            </div>
                            <div class="btn-group" role="group">
                                <a href="${pdfUrl}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye me-1"></i> Ver PDF</a>
                                <button type="button" class="btn btn-sm btn-outline-success btn-verificar-firma-historial" data-pdf-url="${pdfUrl}" data-pdf-name="${pdf.file}">
                                    <i class="fas fa-shield-alt me-1"></i> Verificar Firma
                                </button>
                            </div>
                        </div>
                        <div class="bg-light p-3 rounded border-start border-4 border-info">
                            <small class="text-muted fw-bold d-block mb-1"><i class="fas fa-comment-dots me-1"></i> Recomendación / Observación:</small>
                            <p class="mb-0 text-dark small" style="white-space: pre-wrap; line-height: 1.5;">${pdf.recomendacion}</p>
                        </div>
                    </div>`;
            });

            html += `</div>`;
            $('#modalHistorialBody').html(html);
            $('#modalHistorialArchivos').modal('show');
        });

        // Modal observación
        $(document).on('click', '.btn-recepcionar', function(e) {
            e.preventDefault();
            const iddocument = $(this).data('id');
            const idmovimiento = $(this).data('movimiento');
            const dependencia_emisor = $(this).data('emisor');
            const urlRecepcionar = $(this).attr('href');

            Swal.fire({
                title: '¿Desea recepcionar este documento?',
                text: "Puede recibirlo normalmente o hacer una observación para que lo corrijan.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#dc3545',
                confirmButtonText: '✅ Sí, Recepcionar',
                cancelButtonText: '⚠️ No, Observar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // ✅ Mostrar spinner de carga antes de redirigir
                    Swal.fire({
                        title: 'Recepcionando documento...',
                        html: `
                    <div class="my-3">
                        <i class="fas fa-file-signature fa-3x text-success mb-3"></i>
                        <p class="text-muted">Por favor espere, estamos procesando el documento.</p>
                    </div>
                `,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Redirigir después de 800ms (para que se vea la animación)
                    setTimeout(() => {
                        window.location.href = urlRecepcionar;
                    }, 800);

                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // Solo se abre si fue clic explícito en "No, Observar"
                    $('#obs_iddocumentos').val(iddocument);
                    $('#obs_idmovimiento').val(idmovimiento);
                    $('#obs_dependencia_destino').val(dependencia_emisor);
                    $('#obs_descripcion').val('');
                    $('#modalObservacion').modal('show');
                }
                // Si fue backdrop o escape, no hace nada
            });
        });

        $('#formObservacion').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();

            // ✅ Mostrar SweetAlert de carga con spinner
            Swal.fire({
                title: 'Registrando observación...',
                html: `
                        <div class="my-3">
                            <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                            <p class="text-muted">Enviando la observación a la dependencia de origen.</p>
                        </div>
                    `,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                success: function(response) {
                    // ✅ Cerrar el modal de observación
                    $('#modalObservacion').modal('hide');

                    // ✅ Cerrar el spinner y mostrar éxito
                    Swal.fire({
                        title: '¡Observación Registrada!',
                        html: `
                                <div class="my-2">
                                    <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                                    <p class="text-muted">La dependencia de origen ha sido notificada.</p>
                                </div>
                            `,
                        icon: 'success',
                        timer: 2500,
                        showConfirmButton: false
                    }).then(() => {
                        $('#datatablesS').DataTable().ajax.reload();
                    });
                },
                error: function(xhr) {
                    // ✅ Manejar errores de validación de Laravel
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let erroresHtml = '<ul class="text-left mb-0" style="padding-left: 20px;">';
                        $.each(xhr.responseJSON.errors, function(campo, mensajes) {
                            $.each(mensajes, function(_, mensaje) {
                                erroresHtml +=
                                    `<li class="text-danger mb-1"><i class="fas fa-exclamation-circle mr-1"></i>${mensaje}</li>`;
                            });
                        });
                        erroresHtml += '</ul>';

                        Swal.fire({
                            title: '⚠️ Campos incompletos',
                            html: `
                                <div class="my-2">
                                    <i class="fas fa-edit fa-3x text-warning mb-2"></i>
                                    <p class="text-muted mb-2">Por favor corrige los siguientes errores:</p>
                                    ${erroresHtml}
                                </div>
                            `,
                            icon: 'warning',
                            confirmButtonColor: '#f19e40',
                            confirmButtonText: 'Entendido'
                        });
                        // ✅ El modal de observación permanece abierto para corregir
                    } else {
                        // ✅ Error genérico de servidor
                        Swal.fire({
                            title: 'Error al registrar',
                            html: `
                                <div class="my-2">
                                    <i class="fas fa-times-circle fa-3x text-danger mb-2"></i>
                                    <p class="text-muted">No se pudo registrar la observación. Intente nuevamente.</p>
                                </div>
                            `,
                            icon: 'error',
                            confirmButtonColor: '#dc3545',
                            confirmButtonText: 'Entendido'
                        });
                    }
                }
            });
        });
    </script>

    {{-- ========== VERIFICACIÓN DE FIRMA DIGITAL ========== --}}
    <script type="module">
        import * as asn1js from 'https://esm.sh/asn1js@3.0.5';
        import * as pkijs from 'https://esm.sh/pkijs@3.2.4';
        window.asn1js = asn1js;
        window.pkijs = pkijs;
    </script>

    <script>
        var urlPdfActual = '';
        var nombrePdfActual = '';

        $(document).ready(function() {
            if (typeof asn1js === 'undefined' || typeof pkijs === 'undefined') {
                console.error('❌ asn1js/pkijs no disponibles.');
                return;
            }

            // Cierre del modal
            $(document).on('click', '.cerrar-modal-firma', () => $('#modalResultadoFirma').modal('hide'));
            $('#modalResultadoFirma').on('click', function(e) {
                if (e.target === this) $(this).modal('hide');
            });
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $('#modalResultadoFirma').is(':visible')) $(
                    '#modalResultadoFirma').modal('hide');
            });

            // Handler historial
            $(document).on('click', '.btn-verificar-firma-historial', function() {
                const pdfUrl = $(this).data('pdf-url');
                const pdfName = $(this).data('pdf-name');
                $(this).blur();

                // ✅ NO cerrar el modal de historial, solo ajustar z-index
                $('#nombreArchivoSeleccionado').text('Archivo: ' + pdfName);
                urlPdfActual = pdfUrl;
                nombrePdfActual = pdfName;

                // Mostrar modal de selección con z-index mayor
                setTimeout(() => {
                    $('#modalSeleccionEntidad').css('z-index', '1060').modal('show');
                }, 100);
            });

            // Handler edición
            $(document).on('click', '.btn-verificar-firma', function() {
                urlPdfActual = $(this).data('pdf-url');
                nombrePdfActual = $(this).data('pdf-name');
                $('#nombreArchivoSeleccionado').text('Archivo: ' + nombrePdfActual);
                $('#modalSeleccionEntidad').modal('show');
            });

            $('.entidad-btn').on('click', function() {
                const entidad = $(this).data('entidad');
                $('#modalSeleccionEntidad').modal('hide');
                Swal.fire({
                    title: 'Analizando documento...',
                    text: 'Extrayendo certificado digital del PDF',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                verificarFirmaDigital(urlPdfActual, entidad);
            });

            // Constantes
            const OID = {
                CN: '2.5.4.3',
                SN: '2.5.4.4',
                GN: '2.5.4.42',
                serialNumber: '2.5.4.5',
                OU: '2.5.4.11',
                O: '2.5.4.10',
                C: '2.5.4.6',
                L: '2.5.4.7',
                ST: '2.5.4.8',
                NTRPE: '2.5.4.97',
                E: '1.2.840.113549.1.9.1',
                signingTime: '1.2.840.113549.1.9.5',
                messageDigest: '1.2.840.113549.1.9.4',
                sigTimeStamp: '1.2.840.113549.1.9.16.2.14'
            };
            const HASH_MAP = {
                '1.2.840.113549.2.3': 'SHA-1',
                '1.2.840.113549.2.8': 'SHA-224',
                '1.2.840.113549.2.9': 'SHA-256',
                '1.2.840.113549.2.10': 'SHA-384',
                '1.2.840.113549.2.11': 'SHA-512',
                '2.16.840.1.101.3.4.2.1': 'SHA-256',
                '2.16.840.1.101.3.4.2.2': 'SHA-384',
                '2.16.840.1.101.3.4.2.3': 'SHA-512'
            };
            const KEY_MAP = {
                '1.2.840.113549.1.1.1': 'RSA',
                '1.2.840.113549.1.1.5': 'RSA',
                '1.2.840.113549.1.1.14': 'RSA',
                '1.2.840.113549.1.1.12': 'RSA',
                '1.2.840.113549.1.1.15': 'RSA',
                '1.2.840.113549.1.1.11': 'RSA-PSS',
                '1.2.840.10045.4.3.2': 'ECDSA',
                '1.2.840.10045.4.3.3': 'ECDSA',
                '1.2.840.10045.4.3.4': 'ECDSA',
                '1.2.840.10040.4.3': 'DSA'
            };
            const TRUSTED_ROOTS = ['ECERNEP PERU CA ROOT 1', 'ECERNEP PERU CA ROOT 2', 'ECERNEP PERU CA ROOT 3',
                'ECERNEP PERU CA ROOT 4', 'ECERNEP PERU CA ROOT 5', 'ECERNEP PERU CA ROOT 6',
                'ECERNEP PERU CA ROOT 7', 'ECERNEP PERU CA ROOT 8', 'ECEP-RENIEC CA ROOT 1',
                'ECEP-RENIEC CA ROOT 2', 'ECEP-RENIEC CA ROOT 3', 'ECEP-RENIEC CA ROOT 4',
                'ECEP-RENIEC CA ROOT 5', 'ECEP-RENIEC CA ROOT 6', 'RENIEC CA ROOT', 'FIRMEASY ROOTCA',
                'FIRMEASY ROOTCA 2', 'FIRMEASY SUBCA', 'FIRMEASY', 'INDECOPI CA ROOT', 'ECEP INDECOPI CA ROOT',
                'INDECOPI', 'PETROPERU CA ROOT', 'ECEP PETROPERU', 'BANCO DE LA NACION CA ROOT', 'BN CA ROOT',
                'MINDEF CA ROOT', 'DIGEINC CA ROOT', 'PNP CA ROOT', 'DIGEMIN CA ROOT', 'SUNAT CA ROOT',
                'ECEP SUNAT', 'GLOBALSIGN', 'DIGICERT', 'ENTRUST', 'BALTIMORE', 'VERISIGN', 'THAWTE', 'COMODO',
                'SECTIGO', 'ECERNEP PERU', 'ECEP-RENIEC', 'FIRMEASY', 'INDECOPI', 'PETROPERU',
                'BANCO DE LA NACION', 'MINDEF', 'PNP', 'SUNAT'
            ];

            // Helpers
            const getAttr = (list, oid) => {
                if (!list) return '';
                const arr = list.typesAndValues || list;
                if (!Array.isArray(arr)) return '';
                const atv = arr.find(a => a.type === oid);
                try {
                    return atv?.value?.valueBlock?.value || '';
                } catch {
                    return '';
                }
            };

            const rdnKey = (name) => {
                const arr = name.typesAndValues || name;
                if (!Array.isArray(arr)) return '';
                return arr.map(a => {
                    let v = '';
                    try {
                        v = a.value.valueBlock.value;
                    } catch {}
                    return a.type + '=' + v;
                }).sort().join(',');
            };

            const buildCertChain = (certs, leaf) => {
                const chain = [leaf];
                const used = new Set([leaf]);
                let cur = leaf;
                while (true) {
                    const iss = rdnKey(cur.issuer),
                        sub = rdnKey(cur.subject);
                    if (iss === sub) break;
                    const next = certs.find(c => !used.has(c) && rdnKey(c.subject) === iss);
                    if (!next) {
                        chain.push({
                            external: true,
                            name: getAttr(cur.issuer, OID.CN) || iss
                        });
                        break;
                    }
                    chain.push(next);
                    used.add(next);
                    cur = next;
                }
                const allNames = chain.map(c => c.external ? c.name : [getAttr(c.subject, OID.CN), getAttr(c
                    .subject, OID.O), getAttr(c.issuer, OID.CN)]).flat().filter(Boolean);
                const rootName = allNames.find(n => TRUSTED_ROOTS.some(r => n.toUpperCase().includes(r
                    .toUpperCase()) || r.toUpperCase().includes(n.toUpperCase()))) || '';
                return {
                    ruta: chain.map(e => e.external ? e.name : (getAttr(e.subject, OID.CN) || getAttr(e.subject,
                        OID.O) || 'Certificado')),
                    rootName,
                    enTSL: !!rootName
                };
            };

            const detectarNivelPAdES = (s) => /\/DSS\b|\/VRI\b/.test(s) ? 'PAdES_BASELINE_LT' : 'PAdES_BASELINE_B';

            const parsearFechaPdf = (m) => {
                const [_, y, mo, d, h, mi, s, sign, oh, om] = m;
                const off = sign === '-' ? -(+oh * 60 + +om) : sign === '+' ? (+oh * 60 + +om) :
                    0;
                return new Date(Date.UTC(+y, +mo - 1, +d || 1, +h || 0, +mi || 0, +s || 0) - off * 60000);
            };

            const formatearFechaPdf = (m) => {
                const p = (n, l = 2) => String(n).padStart(l, '0');
                return `${p(m[3])}/${p(m[2])}/${m[1]} ${p(m[4])}:${p(m[5])}:${p(m[6])}${m[7]==='Z'?'+0000':m[7]+p(m[8])+p(m[9])}`;
            };

            const formatearFecha = (date, offsetStr = '-0500') => {
                if (!date) return 'No disponible';
                const p = (n, l = 2) => String(n).padStart(l, '0');
                const sign = offsetStr.charAt(0),
                    oh = +offsetStr.slice(1, 3),
                    om = +offsetStr.slice(3, 5);
                const off = sign === '-' ? -(oh * 60 + om) : (oh * 60 + om);
                const a = new Date(date.getTime() + off * 60000);
                return `${p(a.getUTCDate())}/${p(a.getUTCMonth()+1)}/${a.getUTCFullYear()} ${p(a.getUTCHours())}:${p(a.getUTCMinutes())}:${p(a.getUTCSeconds())}${offsetStr}`;
            };

            // Función principal
            async function verificarFirmaDigital(urlPdf, entidadSeleccionada) {
                try {
                    const response = await fetch(urlPdf);
                    if (!response.ok) throw new Error('No se pudo descargar el PDF');
                    const bytes = new Uint8Array(await response.arrayBuffer());

                    let pdfString = '';
                    for (let i = 0; i < bytes.length; i += 8192) pdfString += String.fromCharCode.apply(null,
                        bytes.subarray(i, i + 8192));

                    const matches = [...pdfString.matchAll(
                        /\/ByteRange\s*\[\s*(\d+)\s+(\d+)\s+(\d+)\s+(\d+)\s*\]/g)];
                    Swal.close();

                    if (matches.length === 0) {
                        mostrarResultadoModal({
                            valido: false,
                            mensaje: 'El documento NO contiene firma digital (sin /ByteRange).'
                        });
                        return;
                    }

                    const contentsMatches = [...pdfString.matchAll(/\/Contents\s*<([0-9a-fA-F\s]+)>/gi)];
                    if (contentsMatches.length === 0) {
                        mostrarResultadoModal({
                            valido: false,
                            mensaje: 'No se encontró /Contents en el PDF.'
                        });
                        return;
                    }

                    const totalFirmas = Math.min(matches.length, contentsMatches.length);
                    const nivelPAdES = detectarNivelPAdES(pdfString);
                    const firmas = [];

                    for (let i = 0; i < totalFirmas; i++) {
                        const match = matches[i];
                        const contentsMatch = contentsMatches[i];
                        const br = [parseInt(match[1]), parseInt(match[2]), parseInt(match[3]), parseInt(match[
                            4])];
                        const hex = contentsMatch[1].replace(/\s/g, '');
                        if (hex.length % 2 !== 0) continue;

                        const der = new Uint8Array(hex.length / 2);
                        for (let j = 0; j < der.length; j++) der[j] = parseInt(hex.substr(j * 2, 2), 16);

                        let derLen = der.length;
                        if (der[0] === 0x30 && der[1] === 0x82) derLen = 4 + (der[2] << 8) + der[3];
                        else if (der[0] === 0x30 && der[1] === 0x81) derLen = 3 + der[2];
                        else if (der[0] === 0x30 && der[1] < 0x80) derLen = 2 + der[1];

                        const derRecortado = der.slice(0, derLen);
                        if (derRecortado.length < 100 || derRecortado[0] !== 0x30) continue;

                        const signedContent = new Uint8Array(br[1] + br[3]);
                        signedContent.set(bytes.subarray(br[0], br[0] + br[1]), 0);
                        signedContent.set(bytes.subarray(br[2], br[2] + br[3]), br[1]);

                        try {
                            if (!pkijs.engine) pkijs.setEngine('newEngine', new pkijs.CryptoEngine({
                                name: 'crypto',
                                crypto,
                                subtle: crypto.subtle
                            }));
                            const cleanBuffer = new ArrayBuffer(derRecortado.length);
                            new Uint8Array(cleanBuffer).set(derRecortado);

                            const asn1 = asn1js.fromBER(cleanBuffer);
                            if (asn1.offset === -1) continue;

                            const signedData = new pkijs.SignedData({
                                schema: new pkijs.ContentInfo({
                                    schema: asn1.result
                                }).content
                            });
                            const cert = signedData.certificates[0];
                            if (!cert) continue;

                            const subj = cert.subject.typesAndValues;
                            const issuer = cert.issuer.typesAndValues;

                            const cn = getAttr(subj, OID.CN),
                                gn = getAttr(subj, OID.GN),
                                sn = getAttr(subj, OID.SN);
                            const firmante = (gn || sn) ? (gn + ' ' + sn).trim() : cn.replace(
                                /\s*FAU\s+\d+.*$/i, '').replace(/\s*soft$/i, '').trim() || 'No especificado';

                            const serial = getAttr(subj, OID.serialNumber),
                                ntrpe = getAttr(subj, OID.NTRPE);
                            const subjFull = subj.map(a => a.value.valueBlock.value).join(' ');
                            const mDni = (serial + ' ' + subjFull).match(/\b(\d{8})\b/);
                            const mRuc = (ntrpe + ' ' + subjFull).match(/\b(\d{11})\b/);
                            const [identificacion, tipoIdent] = mDni ? [mDni[1], 'DNI'] : mRuc ? [mRuc[1],
                                'RUC'
                            ] : serial ? [serial, 'Código RENIEC'] : ['No disponible', ''];

                            const o = getAttr(subj, OID.O);
                            const ou = getAttr(subj, OID.OU);
                            const organizacion = o || ou.split(';').find(x => !/EREP|SOLICITUD/i.test(x)) ||
                                'No disponible';

                            const issuerCN = getAttr(issuer, OID.CN),
                                issuerO = getAttr(issuer, OID.O);
                            const blob = ((issuerCN + ' ' + issuerO) + ' ' + ou + ' ' + subjFull).toLowerCase();
                            const entidadDetectada = blob.includes('reniec') ? 'RENIEC' : blob.includes(
                                    'refirma') || blob.includes('firmaperu') || blob.includes('firma peru') ?
                                'REFIRMA / Firma Perú' : blob.includes('firmeasy') ? 'FirmEasy' : blob.includes(
                                    'indecopi') ? 'INDECOPI' : blob.includes('notaria') || blob.includes(
                                    'notar') ? 'Notaría Digital' : 'Entidad No Identificada';

                            let fechaFirma = null,
                                fechaFirmaStr = null,
                                fechaFirmaOffset = '-0500';
                            const mMatch = pdfString.match(
                                /\/M\s*\(D:(\d{4})(\d{2})(\d{2})(\d{2})?(\d{2})?(\d{2})?([+\-Z])(\d{2})?'?(\d{2})?'?\)/
                            );
                            if (mMatch) {
                                fechaFirma = parsearFechaPdf(mMatch);
                                fechaFirmaStr = formatearFechaPdf(mMatch);
                                fechaFirmaOffset = mMatch[7] === 'Z' ? '+0000' :
                                    `${mMatch[7]}${String(mMatch[8]).padStart(2,'0')}${String(mMatch[9]).padStart(2,'0')}`;
                            } else {
                                const si = signedData.signerInfos[0];
                                const stAttr = (si.signedAttrs?.attributes || []).find(a => a.type === OID
                                    .signingTime);
                                if (stAttr?.values?.[0]) {
                                    const tv = stAttr.values[0];
                                    fechaFirma = typeof tv.toDate === 'function' ? tv.toDate() : tv
                                        .value instanceof Date ? tv.value : null;
                                }
                            }

                            const si = signedData.signerInfos[0];
                            const digestAlg = si.digestAlgorithm.algorithmId;
                            const sigAlg = si.signatureAlgorithm.algorithmId;
                            const algoritmoFirma = (KEY_MAP[sigAlg] || 'Desconocido') + ' with ' + (HASH_MAP[
                                digestAlg] || 'Desconocido').replace('-', '');

                            const {
                                ruta: rutaCert,
                                rootName,
                                enTSL
                            } = buildCertChain(signedData.certificates, cert);
                            const tsaPresente = !!(si.unsignedAttrs?.attributes || []).find(a => a.type === OID
                                .sigTimeStamp);

                            let integridadOk = false;
                            const mdAttr = (si.signedAttrs?.attributes || []).find(a => a.type === OID
                                .messageDigest);
                            if (mdAttr && HASH_MAP[digestAlg]) {
                                try {
                                    const vb = mdAttr.values[0].valueBlock;
                                    const expected = new Uint8Array(vb.valueHexView || vb.valueHex);
                                    const calc = new Uint8Array(await crypto.subtle.digest(HASH_MAP[digestAlg],
                                        signedContent.buffer));
                                    integridadOk = expected.length === calc.length && expected.every((b, j) =>
                                        b === calc[j]);
                                } catch {}
                            }

                            let firmaOk = false;
                            try {
                                firmaOk = await signedData.verify({
                                    data: signedContent.buffer,
                                    signer: 0
                                });
                            } catch {
                                firmaOk = integridadOk;
                            }

                            firmas.push({
                                integridadOk,
                                firmaOk,
                                firmante,
                                identificacion,
                                tipoIdent,
                                organizacion,
                                rucInstitucion: ntrpe || 'No disponible',
                                entidadDetectada,
                                validTo: cert.notAfter.value,
                                serialCertificado: cert.serialNumber,
                                fechaFirma,
                                fechaFirmaStr,
                                fechaFirmaOffset,
                                algoritmoFirma,
                                rutaCert,
                                enTSL,
                                tsaPresente,
                                nivelPAdES
                            });
                        } catch (e) {
                            console.error(`Fallo parseando firma ${i+1}:`, e);
                        }
                    }

                    if (firmas.length === 0) {
                        mostrarResultadoModal({
                            valido: false,
                            mensaje: 'No se pudo leer el certificado (revisa consola F12).'
                        });
                        return;
                    }

                    const todasIntegras = firmas.every(f => f.integridadOk);
                    const todasValidas = firmas.every(f => f.firmaOk);
                    const coincide = firmas.every(f => {
                        const coincideEntidad = (entidadSeleccionada === 'reniec' && f
                                .entidadDetectada
                                .includes('RENIEC')) || (entidadSeleccionada === 'refirma' && (f
                                .entidadDetectada.includes('REFIRMA') || f.entidadDetectada
                                .includes('FirmEasy'))) || f
                            .entidadDetectada ===
                            'Entidad No Identificada';
                        return coincideEntidad || f.enTSL;
                    });

                    mostrarResultadoModal({
                        valido: todasIntegras && todasValidas && coincide,
                        firmas,
                        totalFirmas: firmas.length,
                        entidadSeleccionada: entidadSeleccionada.toUpperCase(),
                        documento: nombrePdfActual,
                        mensaje: !todasIntegras ?
                            'Al menos un documento fue MODIFICADO después de firmar.' : !coincide ?
                            `Al menos un certificado no es de ${entidadSeleccionada.toUpperCase()}.` :
                            firmas.some(f => !f.entidadDetectada.includes(entidadSeleccionada
                                .toUpperCase()) && f.enTSL) ?
                            `Todas las ${firmas.length} firma(s) son válidas (certificados en TSL oficial).` :
                            `Todas las ${firmas.length} firma(s) digital(es) del documento son válidas.`
                    });
                } catch (error) {
                    Swal.close();
                    console.error(error);
                    Swal.fire('Error', 'No se pudo analizar el documento: ' + error.message, 'error');
                }
            }

            function mostrarResultadoModal(data) {
                data.firmas = data.firmas || [];
                data.totalFirmas = data.totalFirmas || 0;

                const colorHeader = data.valido ? 'bg-success' : 'bg-danger';
                const icono = data.valido ? 'fa-check-circle' : 'fa-times-circle';
                const titulo = data.valido ? 'FIRMA VÁLIDA' : 'FIRMA NO VÁLIDA';
                $('#headerResultadoFirma').removeClass('bg-success bg-danger').addClass(colorHeader);

                let firmasHtml = '';
                if (data.firmas.length > 0) {
                    data.firmas.forEach((f, idx) => {
                        const ruta = (f.rutaCert || []).map(n =>
                            `<div class="mb-1"><i class="fas fa-arrow-down text-muted mr-1"></i><small>${n}</small></div>`
                        ).join('') || '<small class="text-muted">No disponible</small>';
                        const fechaFirma = f.fechaFirmaStr || (f.fechaFirma ? formatearFecha(f.fechaFirma, f
                            .fechaFirmaOffset) : 'No disponible');
                        const firmaValida = f.integridadOk && f.firmaOk;

                        firmasHtml += `
                                        <div class="card mb-3 ${idx > 0 ? 'mt-3' : ''}">
                                            <div class="card-header bg-light"><h6 class="mb-0"><i class="fas fa-user-signature text-primary"></i> Firma ${idx+1} de ${data.totalFirmas}</h6></div>
                                            <div class="card-body p-2">
                                                <h6 class="border-bottom pb-1"><i class="fas fa-building text-primary"></i> Institución Firmante</h6>
                                                <div class="alert alert-light border mb-2">
                                                    <div class="row">
                                                        <div class="col-md-8"><div class="mb-1"><small class="text-muted">Razón Social / Institución</small></div><div class="font-weight-bold text-dark" style="font-size:1.05rem;"><i class="fas fa-university text-primary mr-1"></i> ${f.organizacion}</div></div>
                                                        <div class="col-md-4"><div class="mb-1"><small class="text-muted">RUC</small></div><div class="font-weight-bold text-dark"><i class="fas fa-id-card text-warning mr-1"></i> ${f.rucInstitucion}</div></div>
                                                    </div>
                                                </div>
                                                <h6 class="border-bottom pb-1"><i class="fas fa-file-signature text-primary"></i> Información de la firma</h6>
                                                <table class="table table-bordered table-sm mb-2">
                                                    <tr><th width="45%">Estado</th><td class="${firmaValida?'text-success':'text-danger'} font-weight-bold">${firmaValida?'VÁLIDA':'NO VÁLIDA'}</td></tr>
                                                    <tr><th>Formato y nivel</th><td>${f.nivelPAdES||'PAdES_BASELINE_B'}</td></tr>
                                                    <tr><th>Fecha y hora</th><td>${fechaFirma}</td></tr>
                                                    <tr><th>Algoritmo</th><td>${f.algoritmoFirma||'No disponible'}</td></tr>
                                                    <tr><th>Firmado por</th><td><strong>${f.firmante}</strong></td></tr>
                                                    <tr><th>${f.tipoIdent||'Identificación'}</th><td><strong class="text-primary">${f.identificacion}</strong></td></tr>
                                                </table>
                                                <h6 class="border-bottom pb-1"><i class="fas fa-shield-virus text-info"></i> Información de confianza</h6>
                                                <table class="table table-bordered table-sm mb-2">
                                                    <tr><th width="45%">Certificado raíz en TSL</th><td class="${f.enTSL?'text-success':'text-danger'} font-weight-bold">${f.enTSL?'Sí':'No'}</td></tr>
                                                    <tr><th>Entidad detectada</th><td>${f.entidadDetectada}</td></tr>
                                                    <tr><th>Notas del sello de tiempo</th><td><small class="text-muted">${f.tsaPresente?'Sello de tiempo presente (requiere backend).':'(*) No se utilizó sello de tiempo.'}</small></td></tr>
                                                </table>
                                                <h6 class="border-bottom pb-1"><i class="fas fa-certificate text-success"></i> Certificado</h6>
                                                <table class="table table-bordered table-sm mb-0">
                                                    <tr><th width="45%">N° Serie</th><td><code>${f.serialCertificado}</code></td></tr>
                                                    <tr><th>Validez hasta</th><td>${f.validTo.toLocaleString('es-PE')}</td></tr>
                                                    <tr><th>Ruta de certificación</th><td>${ruta}</td></tr>
                                                </table>
                                            </div>
                                        </div>`;
                    });
                } else {
                    firmasHtml =
                        '<div class="alert alert-warning text-center"><i class="fas fa-info-circle"></i> No hay firmas digitales que mostrar.</div>';
                }

                const todasIntegras = data.firmas.length > 0 && data.firmas.every(f => f.integridadOk);

                const html = `
                                <div class="alert ${data.valido?'alert-success':'alert-danger'} text-center">
                                    <i class="fas ${icono} fa-3x mb-2"></i>
                                    <h5 class="font-weight-bold">${titulo}</h5>
                                    <p class="mb-0">${data.mensaje}</p>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-12"><div class="alert ${todasIntegras?'alert-success':'alert-warning'} py-2 text-center">
                                        <i class="fas ${todasIntegras?'fa-lock':'fa-exclamation-triangle'}"></i>
                                        ${todasIntegras ? 'Todos los documentos ÍNTEGROS' : (data.firmas.length === 0 ? 'Documento sin firma digital' : 'Al menos un documento ALTERADO')}
                                    </div></div>
                                </div>
                                ${firmasHtml}
                                <h6 class="border-bottom pb-1 mt-4"><i class="fas fa-clipboard-check text-warning"></i> Indicaciones del proceso de validación</h6>
                                <table class="table table-bordered table-sm mb-3">
                                    <tr><th width="45%">Fecha de validación</th><td>${new Date().toLocaleString('es-PE')}</td></tr>
                                    <tr><th>Documento validado</th><td><small>${data.documento||'-'}</small></td></tr>
                                    <tr><th>Total de firmas</th><td>${data.totalFirmas}</td></tr>
                                    <tr><th>Integridad</th><td>${todasIntegras ? 'La integridad de todas las firmas se mantiene.' : (data.firmas.length === 0 ? 'No hay firmas que verificar.' : '⚠️ Al menos una firma fue alterada.')}</td></tr>
                                    <tr><th>Observaciones</th><td>${data.valido?'Todas las firmas digitales del documento son válidas.':'Existen observaciones en las firmas (ver estado arriba).'}</td></tr>
                                </table>`;

                $('#bodyResultadoFirma').html(html);
                $('#modalResultadoFirma').modal('show');
            }
        });
    </script>
@stop
