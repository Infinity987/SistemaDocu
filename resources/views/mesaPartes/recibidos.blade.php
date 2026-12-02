@extends('adminlte::page')

@section('title', "$rol->nombre_dependencia")

@section('content_header')
    @canany(['documentario.mesapar.bandeja', 'alumno.matricula.index', 'docente.index'])
        <div class="semaforo-container">
            <div class="semaforo verde">
                <span id="badgeVerde">{{ $cont_fecha[0]->verde == 0 ? '' : $cont_fecha[0]->verde }}</span>
            </div>
            <p>Documentos con un día</p>

            <div class="semaforo amarillo">
                <span id="badgeAmarillo"><span
                        id="badgeVerde">{{ $cont_fecha[0]->amarillo == 0 ? '' : $cont_fecha[0]->amarillo }}</span></span>
            </div>
            <p>Documentos con dos días</p>

            <div class="semaforo rojo">
                <span id="badgeRojo"><span
                        id="badgeVerde">{{ $cont_fecha[0]->rojo == 0 ? '' : $cont_fecha[0]->rojo }}</span></span>
            </div>
            <p>Documentos con más de dos días</p>
        </div>


        <div class="callout callout-danger">
            <section class="content-header p-0">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1><i class="fas fa-sign-in-alt"></i> <i class="fas fa-inbox"></i> --| BANDEJA DOCUMENTARIA</h1>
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
    @canany(['documentario.mesapar.bandeja', 'alumno.matricula.index', 'docente.index'])
        <div class="container-fluid">

            @if (session()->has('gmail_link'))
                {{-- 1. Script para auto-descargar el PDF apenas cargue la página --}}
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
                            }, 500); // Pequeño retraso para asegurar que la página cargó
                        });
                    </script>
                    @php session()->forget('pdf_descargar'); @endphp
                @endif

                {{-- 2. Alerta visual con el botón para abrir Gmail --}}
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
                <input type="hidden" id="emisor" name="emisor" value ="{{ $depen }}">
                {{--    TABLE    --}}
                <div class="col-12">
                    <div class="row">
                        <div class="container-fluid mt-2">
                            <div class="card card-success card-outline">
                                <div class="card-header m-0 p-1" style="background-color: #f0f0f0">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="container">
                                                <div class="row justify-content-center">
                                                    <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                                                        <button data-tipo="1" type="button"
                                                            class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                                                class="fas fa-sign-in-alt"></i>
                                                            Recibidos <span id="badgeNotificaciones1"
                                                                class="badge badge-danger">{{ $cont_est[0]->cont_estado == 0 ? '' : $cont_est[0]->cont_estado }}</span></button>
                                                    </div>
                                                    <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                                                        <button data-tipo="2" type="button"
                                                            class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                                                class="fas fa-user-clock"></i>
                                                            Pendientes <span id="badgeNotificaciones2"
                                                                class="badge badge-danger">{{ $cont_est[1]->cont_estado == 0 ? '' : $cont_est[1]->cont_estado }}</span></button>
                                                    </div>
                                                    <div class="col-lg-2 col-sm-6 pb-1 pt-1">
                                                        <button data-tipo="3" type="button"
                                                            class="btn btn-block bg-gradient-info btn-sm tipo-btn"><i
                                                                class="fas fa-calendar-check"></i>
                                                            Atendidos <span id="badgeNotificaciones3"
                                                                class="badge badge-danger">{{ $cont_est[2]->cont_estado == 0 ? '' : $cont_est[2]->cont_estado }}</span></button>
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
                                                <th class="text-center align-middle"><i class="fas fa-building"></i><br>OFICINA
                                                </th>
                                                <th class="text-center align-middle"><i class="fas fa-folder-open"></i><br>N°
                                                    EXPE.</th>
                                                <th class="text-center align-middle"><i class="fas fa-paper-plane"></i><br>FECHA
                                                    ENVÍO</th>
                                                <th class="text-center align-middle"><i class="fas fa-inbox"></i><br>FECHA
                                                    RECEP.</th>
                                                <th class="text-center align-middle"><i class="fas fa-file-alt"></i><br>ASUNTO
                                                </th>
                                                <th class="text-center align-middle"><i class="fas fa-id-card"></i><br>PARA:
                                                </th>
                                                <th class="text-center align-middle"><i class="fas fa-user"></i><br>DE:</th>
                                                <th class="text-center align-middle"><i class="fas fa-user"></i><br>RECEPCIONADO
                                                    POR:</th>
                                                <th class="text-center align-middle"><i
                                                        class="fas fa-comment-alt"></i><br>MOTIVO</th>
                                                <!-- <th class="text-center align-middle"><i class="fas fa-file-pdf"></i><br>PDF</th> -->
                                                <th class="text-center align-middle"><i
                                                        class="fas fa-paperclip"></i><br>ARCHIVOS</th>
                                                <th class="text-center align-middle"><i class="fas fa-file-pdf"></i><br>ENTREGA:
                                                </th>
                                                <th class="text-center align-middle"><i class="fas fa-cogs"></i><br>ACCIONES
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
    @endcanany

    <!-- Modal -->
    <div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-align-justify"></i> Formulario para
                        Emitir Documentos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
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
                                <label for="folio">Folio: <span style="color: red">*</span></label>
                                <input class="form-control" type="number" id="folio" name="folio">
                                <span id="folio_error" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label>Asunto <span style="color: red">*</span></label>
                                <textarea id="asunto" class="form-control" rows="3" placeholder="Escriba el asunto del documento ..."
                                    name="asunto"></textarea>
                                <span id="asunto_error" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="nombreproceso">Seleccionar la oficina a destino:</label>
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
                            <!-- Este es el área para subir archivos, estará oculta inicialmente -->
                            <div class="form-group" id="subirArchivo" style="display: none;">
                                <label for="archivo">Subir Archivo</label>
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
                                <label for="pagina_firma">¿En qué página deseas que aparezca la
                                    firma?</label>
                                <select multiple class="form-control" id="pagina_firma" name="pagina_firma[]">
                                    <!-- Aquí podrías generar dinámicamente las opciones desde JS -->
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

    <!-- Modal de Historial de Archivos -->
    <div class="modal fade" id="modalHistorialArchivos" tabindex="-1" aria-labelledby="modalHistorialLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalHistorialLabel">
                        <i class="fas fa-history me-2"></i> Historial de Archivos del Expediente
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalHistorialBody">
                    <!-- Aquí se inyectará la lista de PDFs con JS -->
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2">Cargando archivos...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Observación de Documento -->
    <div class="modal fade" id="modalObservacion" tabindex="-1" role="dialog" aria-labelledby="modalObservacionLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="modalObservacionLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i> Observar / Devolver Documento
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('documentario.observacion.registrar') }}" method="POST" id="formObservacion">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning small">
                            <i class="fas fa-info-circle me-1"></i> Al observar este documento, se notificará a la
                            dependencia de origen para que subsane la inconsistencia. El estado del documento se mantendrá
                            sin cambios hasta su corrección.
                        </div>

                        <!-- Campos ocultos que se llenarán con JS -->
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
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-warning text-dark fw-bold">
                            <i class="fas fa-save me-1"></i> Registrar Observación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@stop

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

        #datatablesS td:nth-child(5) {
            max-width: 320px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
    <style>
        .semaforo-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .semaforo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }

        .rojo {
            background-color: red;
        }

        .amarillo {
            background-color: yellow;
            color: black;
        }

        .verde {
            background-color: green;
        }

        .tabla-container {
            border: 1px solid #ccc;
            width: 80%;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
    </style>

    @livewireStyles
@stop


@section('js')

    <script>
        window.dependenciaId = {{ $depen }}; // Esto se usa dentro de app.js
    </script>
    @vite('resources/js/app.js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    @livewireScripts

    <script>
        let dependenciaId = {{ $depen }};

        document.addEventListener('DOMContentLoaded', function() {
            const entregaOpciones = document.getElementById('entregaOpciones');
            const subirArchivoDiv = document.getElementById('subirArchivo');
            const paginaFirmaInput = document.getElementById('pagina_firma');
            const paginaFirmaDiv = paginaFirmaInput.closest('.form-group');

            const mostrarFirma = entregaOpciones.value === '2' || entregaOpciones.value === '3';

            paginaFirmaDiv.style.display = mostrarFirma ? 'block' : 'none';
            paginaFirmaInput.required = mostrarFirma;

            if (subirArchivoDiv) {
                subirArchivoDiv.style.display = mostrarFirma ? 'block' : 'none';
            }

            entregaOpciones.addEventListener('change', function() {
                const opcionSeleccionada = this.value;
                const mostrarFirma = opcionSeleccionada === '2' || opcionSeleccionada === '3';

                paginaFirmaDiv.style.display = mostrarFirma ? 'block' : 'none';
                paginaFirmaInput.required = mostrarFirma;

                if (subirArchivoDiv) {
                    subirArchivoDiv.style.display = mostrarFirma ? 'block' : 'none';
                }
            });

            // ================================
            // Código relacionado al PDF:
            // ================================

            let archivoPDF = null;
            let paginaActual = 1;
            let totalPaginas = 1;
            let coordenadasFirmas = {};

            const archivoInput = document.getElementById('archivo_virtual');
            const canvas = document.getElementById('pdf-canvas');

            archivoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file && file.type === 'application/pdf') {
                    const fileReader = new FileReader();

                    fileReader.onload = function() {
                        const typedarray = new Uint8Array(this.result);
                        pdfjsLib.getDocument(typedarray).promise.then(pdf => {
                            archivoPDF = pdf;
                            totalPaginas = pdf.numPages;

                            paginaActual = parseInt(document.getElementById('pagina_firma')
                                .value || 1);
                            document.getElementById('total-paginas').textContent = totalPaginas;
                            document.getElementById('pagina-actual').textContent = paginaActual;

                            renderizarPagina(paginaActual);
                        });
                    };

                    fileReader.readAsArrayBuffer(file);
                }
            });

            document.getElementById('pagina_firma').addEventListener('change', function() {
                const nuevaPagina = parseInt(this.value || 1);
                if (archivoPDF && nuevaPagina >= 1 && nuevaPagina <= totalPaginas) {
                    paginaActual = nuevaPagina;
                    document.getElementById('pagina-actual').textContent = paginaActual;
                    renderizarPagina(paginaActual);
                }
            });

            canvas.addEventListener('click', function(e) {
                const rect = canvas.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const pagina = paginaActual;
                if (!coordenadasFirmas[pagina]) {
                    coordenadasFirmas[pagina] = [];
                }

                const firmaIndex = coordenadasFirmas[pagina].findIndex(firma => {
                    return x >= firma.x + 105 && x <= firma.x + 120 && y >= firma.y - 5 && y <=
                        firma.y + 10;
                });

                if (firmaIndex !== -1) {
                    coordenadasFirmas[pagina].splice(firmaIndex, 1);
                    renderizarPagina(pagina);
                    return;
                }

                coordenadasFirmas[pagina].push({
                    x,
                    y
                });
                renderizarPagina(pagina);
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
                }).catch(err => {
                    console.error('Página inválida:', err);
                });
            }

            document.getElementById('btn-anterior').addEventListener('click', function() {
                if (paginaActual > 1) {
                    paginaActual--;
                    actualizarPagina();
                }
            });

            document.getElementById('btn-siguiente').addEventListener('click', function() {
                if (paginaActual < totalPaginas) {
                    paginaActual++;
                    actualizarPagina();
                }
            });

            function actualizarPagina() {
                document.getElementById('pagina_firma').value = paginaActual;
                document.getElementById('pagina-actual').textContent = paginaActual;
                renderizarPagina(paginaActual);
            }

            // Enviar formulario
            document.getElementById('form_regis_doc').addEventListener('submit', function() {
                document.getElementById('firmas_json').value = JSON.stringify(coordenadasFirmas);
            });


        });
    </script>


    <script>
        let tipoActivo = null;

        $(document).ready(function() {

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
            $('.tipo-btn[data-tipo="1"]').click();
        });

        function cargarTabla(tipo) {
            if ($.fn.DataTable.isDataTable('#datatablesS')) {
                $('#datatablesS').DataTable().clear().destroy(); // destrucción segura
            }

            let ruta_doc_emitidos =
                "{{ route('documentario.bandeja.bandejaEstado', ['idtipo_estado' => ':id', 'emisor' => ':emi']) }}";
            let urlruta_doc_emitidosEmi = ruta_doc_emitidos.replace(':id', tipo);
            let urlruta_doc_emitidosf = urlruta_doc_emitidosEmi.replace(':emi', $('#emisor').val());

            let tabless = $('#datatablesS').DataTable({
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
                        data: "nom_emiso",
                        name: 'nom_emiso',
                        className: "text-left align-middle",
                        render: function(data, type, row) {
                            let emisor = data ? data.trim() : "";
                            let icono, colorTexto, fontStyle;

                            if (emisor === 'Docente') {
                                icono = "fas fa-chalkboard-teacher";
                                colorTexto = "#0b511b";
                                fontStyle = "font-weight-bold";
                            } else if (emisor === 'Egresado') {
                                icono = "fas fa-user-graduate";
                                colorTexto = "#0b511b";
                                fontStyle = "font-weight-bold";
                            } else {
                                icono = "fas fa-building";
                                colorTexto = "#3e2723";
                                fontStyle = "font-weight-semibold";
                            }

                            return `
                                    <div style="color: ${colorTexto}; display: flex; align-items: center;" class="${fontStyle}">
                                        <span style="width: 25px; display: inline-block; text-align: center;">
                                            <i class="${icono} mr-2"></i>
                                        </span>
                                        <span>${emisor}</span>
                                    </div>
                                `;
                        }
                    },
                    {
                        data: 'iddocument',
                        name: 'iddocument',
                        className: "text-center font-weight-bold",
                    },
                    {
                        data: "fecha_de_envio",
                        className: "text-center",
                    },
                    {
                        data: "fecha_de_recepcion",
                        className: "text-center",
                    },
                    {
                        data: "asunt",
                        className: "text-left",
                    },
                    {
                        data: "nombre_receptor",
                        className: "text-center",
                    },
                    {
                        data: "nombre_doce",
                        className: "text-left",
                    },
                    {
                        data: "nombre_recep_docu",
                        className: "text-left",
                    },
                    {
                        data: "nom_deta_trami",
                        name: 'nom_deta_trami',
                        render: function(data, type, row) {
                            return '<p> ' + data + '</p>';
                        }
                    },
                    // {
                    //  data: "nombrepdf",
                    // name: "nombrepdf",
                    //  render: function(data) {
                    //   if (data) {
                    //    return `
                // <a href="/documentos/documentos_director_pdf/${data}" target="_blank"
                //  class="btn btn-sm btn-outline-danger" title="Ver PDF">
                // <i class="fas fa-file-pdf"></i>
                //</a>`;
                    //  } else {
                    // return `<span class="text-muted">-</span>`;
                    //  }
                    // }
                    // },
                    {
                        data: "historial_pdfs",
                        className: "text-center",
                        render: function(data, type, row) {
                            if (!data) return '<span class="text-muted">-</span>';

                            let pdfs = JSON.parse(data);
                            if (pdfs.length === 0) return '<span class="text-muted">-</span>';

                            // Codificamos los datos para pasarlos de forma segura al botón
                            let filesData = encodeURIComponent(JSON.stringify(pdfs));

                            return `
                            <button type="button" class="btn btn-sm btn-outline-primary btn-ver-historial"
                                    data-pdfs="${filesData}"
                                    data-exp="${row.num_exp}">
                                <i class="fas fa-folder-open me-1"></i> Ver Archivos (${pdfs.length})
                            </button>
                        `;
                        }
                    },
                    {
                        data: "tipo_pdf",
                        name: 'tipo_pdf',
                        render: function(data, type, row) {
                            if (type !== 'display') return data;

                            let opciones = {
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
                    }
                ],
                columnDefs: [{
                        targets: 0,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css({
                                'background-color': "#f19e40",
                                'max-width': '100px',
                                'white-space': 'normal',
                                'word-wrap': 'break-word'
                            });
                        }
                    },
                    {
                        targets: 1,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e407f");
                        }
                    },
                    {
                        targets: 2,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    },
                    {
                        targets: 3,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    },
                    {
                        targets: 4,
                        width: "30%",
                        createdCell: function(td, cellData) {
                            $(td).css('background-color', "#f19e402f");
                            $(td).attr('title', cellData); // 👈 tooltip con el texto completo
                        }
                    },
                    {
                        targets: 5,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    },
                    {
                        targets: 6,
                        width: "25%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    },
                    {
                        targets: 7,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    },
                    {
                        targets: 8,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    },
                    {
                        targets: 9, // si PDF es la 7ª columna (índice base 0)
                        width: "5%",
                        className: "text-center",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    },
                    {
                        targets: 10,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
                    },
                    {
                        targets: 11,
                        width: "5%",
                        createdCell: function(td) {
                            $(td).css('background-color', "#f19e402f");
                        }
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
    <script>
        $('#formModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget); // Botón que activó el modal
            const iddocument = button.data('id'); // Obtiene el valor
            const dependencia = button.data('dependencia');
            // Opcional: asignarlo a un campo oculto dentro del modal
            $(this).find('input[name="iddocument"]').val(iddocument);
        });
    </script>

    <script>
        // Lógica para abrir y llenar el modal de historial
        // Lógica para abrir y llenar el modal de historial
        $(document).on('click', '.btn-ver-historial', function() {
            let pdfs = JSON.parse(decodeURIComponent($(this).data('pdfs')));
            let expActual = $(this).data('exp');

            let html =
                `<p class="text-muted mb-3">Expediente actual: <strong class="text-primary">${expActual}</strong></p>`;
            html += `<div class="list-group">`;

            pdfs.forEach((pdf, index) => {
                // 1. Determinar el color y etiqueta del badge principal
                let badgeClass = (index === 0) ? 'bg-success' : 'bg-secondary';
                let label = (index === 0) ? '📄 Documento Actual' : `📂 Antecedente`;

                // 2. Traducir el tipo de entrega a texto e icono
                let tipoTexto = 'No especificado';
                let tipoIcon = '❓';
                if (pdf.tipo_entrega == 1) {
                    tipoTexto = 'Solo Físico';
                    tipoIcon = '📦';
                } else if (pdf.tipo_entrega == 2) {
                    tipoTexto = 'Solo Virtual';
                    tipoIcon = '💻';
                } else if (pdf.tipo_entrega == 3) {
                    tipoTexto = 'Mixto';
                    tipoIcon = '🔄';
                }

                // 3. Construir el HTML de cada tarjeta
                html += `
                <div class="list-group-item p-3 mb-2 border rounded shadow-sm">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="badge ${badgeClass} me-2">${label}</span>
                            <span class="badge bg-light text-dark border me-2">${tipoIcon} ${tipoTexto}</span>
                            <strong class="text-dark">Exp. ${pdf.exp}</strong>
                        </div>
                        <a href="/documentos/documentos_director_pdf/${pdf.file}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye me-1"></i> Ver PDF
                        </a>
                    </div>

                    <!-- Recuadro de Recomendación -->
                    <div class="bg-light p-3 rounded border-start border-4 border-info">
                        <small class="text-muted fw-bold d-block mb-1">
                            <i class="fas fa-comment-dots me-1"></i> Recomendación / Observación:
                        </small>
                        <p class="mb-0 text-dark small" style="white-space: pre-wrap; line-height: 1.5;">
                            ${pdf.recomendacion}
                        </p>
                    </div>
                </div>
            `;
            });

            html += `</div>`;

            $('#modalHistorialBody').html(html);
            $('#modalHistorialArchivos').modal('show');
        });
    </script>

    <script>
        // Interceptar el clic en el botón de Recepcionar
        $(document).on('click', '.btn-recepcionar', function(e) {
            e.preventDefault(); // Evitamos que vaya directo a la ruta

            // Capturamos los datos del botón
            let iddocument = $(this).data('id');
            let idmovimiento = $(this).data('movimiento');
            let dependencia_emisor = $(this).data('emisor'); // Esta será la dependencia_destino
            let urlRecepcionar = $(this).attr('href'); // La ruta original de tu controlador

            Swal.fire({
                title: '¿Desea recepcionar este documento?',
                text: "Puede recibirlo normalmente o hacer una observación para que lo corrijan.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745', // Verde
                cancelButtonColor: '#dc3545', // Rojo
                confirmButtonText: '✅ Sí, Recepcionar',
                cancelButtonText: '⚠️ No, Observar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // El usuario dijo SÍ: Redirigimos a la ruta original de recepción
                    window.location.href = urlRecepcionar;
                } else {
                    // El usuario dijo NO: Llenamos el modal y lo mostramos
                    $('#obs_iddocumentos').val(iddocument);
                    $('#obs_idmovimiento').val(idmovimiento);
                    $('#obs_dependencia_destino').val(dependencia_emisor);
                    $('#obs_descripcion').val(''); // Limpiamos el textarea por si acaso
                    $('#modalObservacion').modal('show');
                }
            });
        });

        // Manejar el envío del formulario de observación con AJAX (Opcional pero recomendado para no recargar)
        $('#formObservacion').on('submit', function(e) {
            e.preventDefault();
            let formData = $(this).serialize();

            // Deshabilitar botón para evitar doble clic
            let btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('#modalObservacion').modal('hide');
                    btn.prop('disabled', false).html(
                        '<i class="fas fa-save me-1"></i> Registrar Observación');

                    Swal.fire({
                        title: '¡Observación Registrada!',
                        text: 'La dependencia de origen ha sido notificada.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Recargamos la tabla DataTables para reflejar cambios si es necesario
                        $('#datatablesS').DataTable().ajax.reload();
                    });
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html(
                        '<i class="fas fa-save me-1"></i> Registrar Observación');
                    Swal.fire('Error', 'No se pudo registrar la observación. Intente nuevamente.',
                        'error');
                }
            });
        });
    </script>
@stop
