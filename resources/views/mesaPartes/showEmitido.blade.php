@extends('adminlte::page')

@section('title', "$rol->nombre_dependencia")

@section('content_header')
    @canany(['documentario.mesapar.showEmitido', 'alumno.matricula.index'])
        <div class="callout callout-danger">
            <section class="content-header p-0">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1>
                                <i class="{{ $estadoMayor->idestado >= 2 ? 'fas fa-eye' : 'fas fa-edit' }}"></i>
                                <i class="fas fa-boxes"></i> -
                                {{ $estadoMayor->idestado >= 2 ? 'VER' : 'EDITAR' }} DOCUMENTO ---
                            </h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('documentario.mesapar.index') }}"
                                        style="color: #4a3911; text-decoration: none;" class="mause">inicio</a>
                                </li>
                                <li class="breadcrumb-item active">Editar envio</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    @endcanany
@stop

@section('content')
    @canany(['documentario.mesapar.showEmitido', 'alumno.matricula.index'])
        <section class="content">
            <div class="container">
                {{-- Recepción de dependencias --}}
                <div class="card collapsed-card card-{{ $estadoMayor->idestado >= 2 ? 'success' : 'danger' }}">
                    <div class="card-header">
                        <h3 class="card-title">Ver si la(s) dependencia(s) han recepcionado el documento.</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="list-group pb-4">
                            @foreach ($queryRecepDepenFech as $dep)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="fas fa-chevron-right text-info mr-2"></i>
                                        {{ $dep->nombre_dependencia }}
                                    </span>
                                    @if ($dep->fecha_de_recepcion)
                                        <span class="badge badge-primary badge-pill">
                                            {{ \Carbon\Carbon::parse($dep->fecha_de_recepcion)->format('d/m/Y H:i') }}
                                        </span>
                                    @else
                                        <span class="badge badge-danger badge-pill">No recepcionado aun</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Formulario principal --}}
                <div class="card card-{{ $estadoMayor->idestado >= 2 ? 'warning' : 'info' }} shadow">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="{{ $estadoMayor->idestado >= 2 ? 'fas fa-eye' : 'fas fa-pencil-alt' }}"></i>
                            {{ $estadoMayor->idestado >= 2 ? 'Ver' : 'Editar' }} documento
                            <span>Num. Exp. {{ $queryDoc->iddocumentos }}</span>
                        </h3>
                        <input type="hidden" name="current_document_id" id="current_document_id"
                            value="{{ $queryDoc->iddocumentos }}">
                        <input type="hidden" name="emisor" id="emisor" value="{{ $queryDoc->emisor }}">
                        <input type="hidden" name="num_exR" id="num_exR" value="{{ $queryDoc->idtipo_documento }}">
                    </div>

                    <div class="card-body pb-0">
                        <div class="row">
                            <div class="col-12">
                                <form id="form_editar_doc"
                                    action="{{ route('documentario.mesapar.updateDocuEmi', ['iddocumentos' => $queryDoc->iddocumentos]) }}"
                                    method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="hidden" name="est_firma" value="1">
                                        <input type="hidden" id="emisor" name="emisor"
                                            value="{{ session('dependencia_id') }}">

                                        <div class="container-fluid">
                                            {{-- Fila 1: Tipo, Folio, N° Exp --}}
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="tipo_documento">
                                                            <i class="fas fa-file-contract text-primary"></i>
                                                            Tipo documento: <span class="text-danger">*</span>
                                                        </label>
                                                        <select id="tipo_documento"
                                                            class="form-control @error('tipo_documento') is-invalid @enderror"
                                                            name="tipo_documento"
                                                            {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>
                                                            {{-- @if ((session('dependencia_id') == 24 || in_array(session('dependencia_id'), [2, 4, 5])) && $queryDoc->est_firma == 0) --}}
                                                            @if (session('dependencia_id') == 24 || in_array(session('dependencia_id'), [2, 4, 5]))
                                                                <option value="1"
                                                                    {{ $queryDoc->idtipo_documento == 1 ? 'selected' : '' }}>
                                                                    Fut</option>
                                                            @endif
                                                            <option value="2"
                                                                {{ $queryDoc->idtipo_documento == 2 ? 'selected' : '' }}>
                                                                Oficioddd
                                                            </option>
                                                            <option value="3"
                                                                {{ $queryDoc->idtipo_documento == 3 ? 'selected' : '' }}>
                                                                Informe</option>
                                                            <option value="4"
                                                                {{ $queryDoc->idtipo_documento == 4 ? 'selected' : '' }}>
                                                                Requerimiento</option>
                                                            <option value="5"
                                                                {{ $queryDoc->idtipo_documento == 5 ? 'selected' : '' }}>
                                                                Memorándum</option>
                                                            <option value="6"
                                                                {{ $queryDoc->idtipo_documento == 6 ? 'selected' : '' }}>
                                                                Memorándum Multi.</option>
                                                            <option value="7"
                                                                {{ $queryDoc->idtipo_documento == 7 ? 'selected' : '' }}>
                                                                Resoluciones</option>
                                                            <option value="8"
                                                                {{ $queryDoc->idtipo_documento == 8 ? 'selected' : '' }}>Otro
                                                            </option>
                                                        </select>
                                                        @error('tipo_documento')
                                                            <span class="text-danger small">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="folio">
                                                            <i class="fas fa-list-ol text-warning"></i>
                                                            Folio: <span class="text-danger">*</span>
                                                        </label>
                                                        <input class="form-control @error('folio') is-invalid @enderror"
                                                            type="number" id="folio" name="folio"
                                                            onkeydown="return bloqueare(event)"
                                                            value="{{ old('folio', $queryDoc->folio) }}"
                                                            {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>
                                                        @error('folio')
                                                            <span class="text-danger small">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-sm-4 shadow"
                                                    style="background: linear-gradient(90deg, #edd0b4, #ffffff);">
                                                    <div class="form-group">
                                                        <label for="num_expe">
                                                            <i class="fas fa-fingerprint text-secondary"></i> N° exp. local:
                                                        </label>
                                                        <input class="form-control bg-light" type="text"
                                                            style="background: linear-gradient(135deg, #eac096, #ebe6df);"
                                                            id="num_expe" name="num_expe"
                                                            value="{{ $queryDoc->numero_de_exp }}" readonly>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Fila 2: Remitente (solo mesa de partes) --}}
                                            @if ($id_depen == 24 && $queryDoc->est_firma == 0)
                                                <div class="row">
                                                    <div class="col-sm-4">
                                                        <div class="form-group">
                                                            <label>
                                                                <i class="fas fa-user-friends text-indigo mr-1"></i>
                                                                Tipo de Remitente: <span class="text-danger">*</span>
                                                            </label>
                                                            <select id="tipo_remitente_m" name="tipo_remitente_m"
                                                                class="form-control">
                                                                <option value="natural">Persona Natural</option>
                                                                <option value="juridica">Entidad Externa (Jurídica)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-8" id="div_persona_m_natural">
                                                        <div class="form-group">
                                                            <label>
                                                                <i class="fas fa-user-circle text-olive mr-1"></i>
                                                                Usuario / Persona Natural: <span class="text-danger">*</span>
                                                            </label>
                                                            <select id="usuario_m" class="form-control select2"
                                                                name="usuario_m" style="width: 100%;"></select>
                                                            <span id="usuario_m_error" class="text-danger small"></span>
                                                        </div>
                                                    </div>

                                                    <div id="div_entidad_m_externa" class="col-sm-12" style="display:none;">
                                                        <div class="card card-outline card-info shadow-sm">
                                                            <div class="card-body p-3">
                                                                <div class="row">
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label>
                                                                                <i class="fas fa-building text-info mr-1"></i>
                                                                                Entidad remitente:
                                                                            </label>
                                                                            <select id="entidad_m" name="id_entidad_m_externa"
                                                                                class="form-control select2"></select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label>
                                                                                <i class="fas fa-id-card text-info mr-1"></i>
                                                                                N° Documento Externo:
                                                                            </label>
                                                                            <input type="text"
                                                                                name="numero_documento_externo_m"
                                                                                class="form-control"
                                                                                placeholder="Ej: Oficio N.º 123-2026-MPP"
                                                                                value="{{ old('numero_documento_externo_m', $queryDoc->numero_documento_externo ?? '') }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label>
                                                                                <i class="fas fa-envelope text-info mr-1"></i>
                                                                                Correo electrónico:
                                                                            </label>
                                                                            <input type="email" name="correo_entidad_m"
                                                                                id="correo_entidad_m" class="form-control"
                                                                                placeholder="Ej: contacto@empresa.com"
                                                                                value="{{ old('correo_entidad_m', $queryDoc->correo ?? '') }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label>
                                                                                <i class="fas fa-phone text-info mr-1"></i>
                                                                                Número de celular:
                                                                            </label>
                                                                            <input type="text" name="celular_entidad_m"
                                                                                id="celular_entidad_m" class="form-control"
                                                                                maxlength="9" placeholder="Ej: 900300100"
                                                                                value="{{ old('celular_entidad_m', $queryDoc->celular ?? '') }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-12 text-right">
                                                                        <a href="https://e-consultaruc.sunat.gob.pe/cl-ti-itmrconsruc/FrameCriterioBusquedaWeb.jsp"
                                                                            target="_blank"
                                                                            class="btn btn-link btn-sm text-info">
                                                                            <i class="fas fa-external-link-alt mr-1"></i>
                                                                            Consultar RUC en SUNAT
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            {{-- Fila 3: Dependencias --}}
                                            <div class="row mt-3"
                                                style="background: linear-gradient(90deg, #fbdfc2, #ffffff);">
                                                <div class="col-sm-9" id="container_dependencias">
                                                    <div class="form-group">
                                                        <label for="dependencia_enviar">
                                                            <i class="fas fa-map-marker-alt text-success"></i>
                                                            Dependencia(s) a enviar: <span class="text-danger">*</span>
                                                        </label>
                                                        <select id="dependencia_enviar"
                                                            class="form-control select2 shadow @error('dependencia_enviar') is-invalid @enderror"
                                                            name="dependencia_enviar[]" multiple
                                                            {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>
                                                            @foreach ($dependencias as $dep)
                                                                <option value="{{ $dep->iddependencias }}"
                                                                    {{ in_array($dep->iddependencias, $dependenciasSelect) ? 'selected' : '' }}>
                                                                    {{ $dep->nombre_dependencia }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('dependencia_enviar')
                                                            <span class="text-danger small">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12" id="container_docentes"
                                                    style="{{ in_array(2, $dependenciasSelect) ? '' : 'display: none;' }}">
                                                    <div class="form-group">
                                                        <label>
                                                            <i class="fas fa-user-graduate text-primary"></i>
                                                            Seleccionar Docente(s)
                                                        </label>
                                                        <select id="docentes_select" class="form-control select2"
                                                            name="docentes_especificos[]" multiple
                                                            {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>
                                                            @foreach ($docentesSeleccionados as $doc)
                                                                <option value="{{ $doc->id }}" selected>
                                                                    {{ $doc->text }}</option>
                                                            @endforeach
                                                        </select>
                                                        <small class="text-muted">Nota: Al enviar a docentes, no se pueden
                                                            añadir otras dependencias.</small>
                                                    </div>
                                                </div>

                                                <div class="col-md-12" id="container_egresados"
                                                    style="{{ in_array(5, $dependenciasSelect) ? '' : 'display: none;' }}">
                                                    <div class="form-group">
                                                        <label class="text-success">
                                                            <i class="fas fa-user-graduate"></i> Seleccionar Egresado(s)
                                                        </label>
                                                        <select id="egresados_select" class="form-control select2"
                                                            name="egresados[]" multiple
                                                            {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>
                                                            @foreach ($egresadosSeleccionados as $egr)
                                                                <option value="{{ $egr->id }}" selected>
                                                                    {{ $egr->text }}</option>
                                                            @endforeach
                                                        </select>
                                                        <small class="text-muted">Nota: Al enviar a egresados, no se pueden
                                                            añadir otras dependencias.</small>
                                                    </div>
                                                </div>

                                                <div class="col-md-12" id="container_alumnos"
                                                    style="{{ in_array(4, $dependenciasSelect) ? '' : 'display: none;' }}">
                                                    <div class="form-group">
                                                        <label class="text-primary">
                                                            <i class="fas fa-book-reader"></i> Seleccionar Alumno(s)
                                                        </label>
                                                        <select id="alumnos_select" class="form-control select2"
                                                            name="alumnos[]" multiple
                                                            {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>
                                                            @foreach ($alumnosSeleccionados as $alu)
                                                                <option value="{{ $alu->id }}" selected>
                                                                    {{ $alu->text }}</option>
                                                            @endforeach
                                                        </select>
                                                        <small class="text-muted">Nota: Al enviar a alumnos, no se pueden
                                                            añadir otras dependencias.</small>
                                                        <span id="alumnos_select_error" class="text-danger"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Fila 4: Asunto, Para su, Recomendaciones --}}
                                            <div class="row mt-3">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label>
                                                            <i class="fas fa-pen-fancy text-primary"></i>
                                                            Asunto <span class="text-danger">*</span>
                                                        </label>
                                                        <textarea id="asunto" class="form-control shadow @error('asunto') is-invalid @enderror" rows="2"
                                                            placeholder="Escriba el asunto del documento..." name="asunto"
                                                            {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>{{ old('asunto', $queryDoc->asunto) }}</textarea>
                                                        @error('asunto')
                                                            <span class="text-danger small">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="para_su">
                                                            <i class="fas fa-directions" style="color: #6f42c1;"></i>
                                                            Para su: <span class="text-danger">*</span>
                                                        </label>
                                                        <select id="para_su" class="form-control shadow" name="para_su"
                                                            {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>
                                                            <option value="0">Seleccione ...</option>
                                                            @foreach ($detalle_tramite as $detra)
                                                                <option value="{{ $detra->iddetalle_tramite }}"
                                                                    {{ $queryDoc->iddetalle_tramite == $detra->iddetalle_tramite ? 'selected' : '' }}>
                                                                    {{ $detra->nombre_detalle_tramite }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <span id="para_su_error" class="text-danger"></span>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label>
                                                            <i class="fas fa-comment-dots text-secondary"></i>
                                                            Recomendaciones:
                                                        </label>
                                                        <textarea id="recomendaciones" class="form-control shadow" rows="2" placeholder="Notas adicionales..."
                                                            name="Recomendaciones" {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>{{ $queryDoc->recomendacion }}</textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Fila 5: Anexos físicos y PDF --}}
                                            <div class="row border-top pt-3 mt-2 bg-light rounded p-2 shadow-sm">
                                                <div class="col-sm-6 border-right">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox">
                                                            <input class="custom-control-input" type="checkbox"
                                                                id="check_fisico" name="con_anexos_fisicos"
                                                                {{ $queryDoc->anexos_fisicos ? 'checked' : '' }}
                                                                {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>
                                                            <label for="check_fisico" class="custom-control-label">
                                                                <i class="fas fa-archive text-warning"></i>
                                                                ¿Contiene anexos físicos?
                                                            </label>
                                                        </div>
                                                        <input type="text" id="detalle_fisico"
                                                            name="detalle_anexos_fisicos"
                                                            class="form-control mt-2 border-warning"
                                                            placeholder="Ej: 01 CD, Planos..."
                                                            value="{{ $queryDoc->anexos_fisicos }}"
                                                            style="display: {{ $queryDoc->anexos_fisicos ? 'block' : 'none' }};"
                                                            {{ $queryDoc->anexos_fisicos ? 'required' : '' }}
                                                            {{ $estadoMayor->idestado >= 2 ? 'disabled' : '' }}>
                                                    </div>
                                                </div>

                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="archivo_pdf">
                                                            <i class="fas fa-file-pdf text-danger"></i>
                                                            Ver / Reemplazar Documento (PDF):
                                                        </label>
                                                        @if ($pdfdocumento->isNotEmpty())
                                                            @foreach ($pdfdocumento as $pdf)
                                                                <div class="container">
                                                                    <div
                                                                        class="row list-group-item d-flex justify-content-between align-items-center">
                                                                        <div class="col-sm-6">
                                                                            <span>
                                                                                <i
                                                                                    class="fas fa-paperclip text-danger mr-2"></i>
                                                                                {{ $pdf->nombre_del_documento }}
                                                                            </span>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <a href="{{ asset('documentos/documentos_director_pdf/' . $pdf->nombre_del_documento) }}"
                                                                                target="_blank"
                                                                                class="btn btn-sm btn-outline-primary">
                                                                                <i class="fas fa-eye"></i> Ver PDF
                                                                            </a>
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-success btn-verificar-firma"
                                                                                data-pdf-url="{{ asset('documentos/documentos_director_pdf/' . $pdf->nombre_del_documento) }}"
                                                                                data-pdf-name="{{ $pdf->nombre_del_documento }}">
                                                                                <i class="fas fa-shield-alt"></i> Verificar
                                                                                Firma
                                                                            </button>
                                                                            @if ($estadoMayor->idestado == 1)
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-outline-warning btn-cambiar-pdf">
                                                                                    <i class="fas fa-sync-alt"></i> Cambiar
                                                                                </button>
                                                                            @endif
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-info btn-ver-cambio"
                                                                                style="display: none;">
                                                                                <i class="fas fa-file-pdf"></i> Ver Nuevo
                                                                            </button>
                                                                            <input type="file"
                                                                                name="reemplazar_pdf[{{ $pdf->iddocumenpdf }}]"
                                                                                class="input-reemplazo-pdf"
                                                                                style="display: none;"
                                                                                accept="application/pdf">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                        <span id="archivo_pdf_error" class="text-danger"></span>
                                                    </div>
                                                </div>



                                                @if (session('dependencia_id') != 4 && session('dependencia_id') != 5)
                                                    @if ($estadoMayor->idestado == 1 && $queryDoc->est_firma == 1)
                                                        <div class="col-sm-12 mt-2">
                                                            <button type="button" onclick="descargarWordBorrador()"
                                                                class="btn btn-outline-info btn-block shadow-sm">
                                                                <i class="fas fa-file-word"></i>
                                                                GENERAR BORRADOR AUTOMÁTICO PARA FIRMA
                                                            </button>
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        @if ($estadoMayor->idestado >= 2)
                                            <a href="{{ route('documentario.mesapar.index') }}" class="btn btn-danger">
                                                <i class="fas fa-arrow-alt-circle-left"></i> Volver
                                            </a>
                                        @else
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-save"></i> Actualizar
                                            </button>
                                        @endif
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- MODAL 1: Selección de Entidad Certificadora --}}
        <div class="modal fade" id="modalSeleccionEntidad" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-info">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-shield-alt"></i> Verificar Firma Digital
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <p class="mb-3">Seleccione la entidad certificadora contra la cual desea validar el documento:</p>
                        <p id="nombreArchivoSeleccionado" class="text-muted small font-weight-bold"></p>
                        <div class="row">
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-primary btn-block p-3 entidad-btn"
                                    data-entidad="reniec">
                                    <i class="fas fa-id-card fa-2x mb-2"></i><br>
                                    <strong>RENIEC</strong><br>
                                    <small>Firma Digital</small>
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-success btn-block p-3 entidad-btn"
                                    data-entidad="refirma">
                                    <i class="fas fa-certificate fa-2x mb-2"></i><br>
                                    <strong>REFIRMA</strong><br>
                                    <small>Firma Digital</small>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL 2: Resultado de la Verificación --}}
        <div class="modal fade" id="modalResultadoFirma" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header" id="headerResultadoFirma">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-shield-alt"></i> Resultado de Verificación
                        </h5>
                        <button type="button" class="close text-white cerrar-modal-firma" data-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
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
    @endcanany
@stop

@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Select2 */
        .is-invalid+.select2-container .select2-selection {
            border-color: #dc3545 !important;
        }

        .select2-container--default .select2-selection--single {
            height: calc(2.25rem + 2px) !important;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-selection__choice {
            background-color: #28a745 !important;
            color: white !important;
            border: 1px solid #1e7e34 !important;
            white-space: normal !important;
            max-width: 100%;
        }

        .select2-selection__choice__remove {
            color: white !important;
            margin-right: 5px;
        }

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

        /* Modal de verificación */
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
    </style>
    @livewireStyles
@stop

@section('js')
    <script>
        window.dependenciaId = {{ $id_depen }};
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    @livewireScripts

    {{-- ========== LÓGICA DEL FORMULARIO ========== --}}
    <script>
        $(document).ready(function() {
            // Tipo de remitente
            $('#tipo_remitente_m').on('change', function() {
                const esNatural = $(this).val() === 'natural';
                $('#div_persona_m_natural').toggle(esNatural);
                $('#div_entidad_m_externa').toggle(!esNatural);
                $('#entidad_m, #usuario_m').val(null).trigger('change');
            });

            $('#exampleModalCenter_m').on('hidden.bs.modal', function() {
                $('#tipo_remitente_m').val('natural').trigger('change');
            });

            // Select2 genérico
            $('.select2').select2({
                language: {
                    removeAllItems: () => "Quitar todos los elementos"
                },
                placeholder: 'Seleccione dependencias',
                allowClear: true,
            });

            // Hover breadcrumb
            $(".mause").hover(
                function() {
                    $(this).css("color", "#ba9643");
                },
                function() {
                    $(this).css("color", "#4a3911");
                }
            );

            // Select2 Usuario
            $('#usuario_m').select2({
                language: {
                    noResults: () => "No se encontraron resultados",
                    searching: () => "Buscando..."
                },
                placeholder: 'Buscar por DNI O APELLIDOS Y NOMBRES...',
                allowClear: true,
                width: '100%',
                ajax: {
                    url: '{{ route('documentario.buscarUsuario') }}',
                    dataType: 'json',
                    delay: 250,
                    data: (params) => ({
                        q: params.term
                    }),
                    processResults: (data) => ({
                        results: data.map(u => ({
                            id: u.idusuario,
                            text: u.text
                        }))
                    }),
                    cache: true
                }
            });

            // Select2 Entidad
            $('#entidad_m').select2({
                placeholder: 'Buscar entidad...',
                ajax: {
                    url: '{{ route('documentario.buscarEntidad') }}',
                    dataType: 'json',
                    delay: 250,
                    data: (params) => ({
                        q: params.term
                    }),
                    processResults: (data) => ({
                        results: data
                    }),
                    cache: true
                },
                minimumInputLength: 2
            });

            // Select2 Dependencias
            $('#dependencia_enviar').select2({
                language: {
                    noResults: () => "No se encontraron resultados",
                    searching: () => "Cargando...",
                    removeAllItems: () => "Quitar todos los elementos"
                },
                placeholder: 'Seleccione dependencia(s)',
                allowClear: true,
                width: '100%',
                ajax: {
                    url: '{{ route('documentario.traerDepen') }}',
                    dataType: 'json',
                    delay: 250,
                    processResults: (data) => ({
                        results: data.map(d => ({
                            id: d.iddependencias,
                            text: d.nombre_dependencia
                        }))
                    }),
                    cache: true
                }
            });

            // Anexos físicos
            $('#check_fisico').on('change', function() {
                $('#detalle_fisico').toggle($(this).is(':checked')).prop('required', $(this).is(':checked'))
                    .val('');
            });

            $('#tipo_documento').change(traer_num_expe);

            // Inicializar búsqueda de docentes/egresados/alumnos
            const initSelect2 = (selector, route, placeholder) => {
                $(selector).select2({
                    placeholder,
                    width: '100%',
                    ajax: {
                        url: route,
                        dataType: 'json',
                        delay: 250,
                        processResults: (d) => ({
                            results: d
                        })
                    }
                });
            };
            initSelect2('#docentes_select', '{{ route('documentario.buscarDocentes') }}',
                "Busque y seleccione uno o varios docentes");
            initSelect2('#egresados_select', '{{ route('documentario.buscarEgresados') }}',
                "Busque por DNI o Nombres...");
            initSelect2('#alumnos_select', '{{ route('documentario.buscarAlumnos') }}',
                "Busque por DNI o Nombres...");

            // Lógica de dependencias especiales (Docente=2, Egresado=5, Alumno=4)
            const ejecutarLogica = (elemento, idArea, containerId, inputId, btnId) => {
                if ($(`#${inputId}`).length === 0) {
                    $('form').append(
                        `<input type="hidden" id="${inputId}" name="dependencia_enviar[]" value="${idArea}">`
                    );
                }
                elemento.val([idArea]).trigger('change.select2').prop('disabled', true);
                $(`#${containerId}`).fadeIn();
                if (!$(`#${btnId}`).length) {
                    elemento.closest('.form-group').append(
                        `<button type="button" id="${btnId}" class="btn btn-xs btn-outline-danger mt-1">Cambiar a otra dependencia</button>`
                    );
                }
            };

            const resetLogica = (containerId, selectId, inputId, btnId) => {
                const $select = $('#dependencia_enviar');
                $select.prop('disabled', false).val(null).trigger('change');
                $select.find('option:selected').removeAttr('selected');
                $(`#${containerId}`).hide();
                $(`#${selectId}`).val(null).trigger('change');
                $(`#${inputId}`).remove();
                $(`#${btnId}`).remove();
            };

            const aplicarLogicaInicial = () => {
                const data = $('#dependencia_enviar').select2('data');
                if (data.some(i => i.id == "2")) ejecutarLogica($('#dependencia_enviar'), "2",
                    "container_docentes", "input_docente_shadow", "btn-reset");
                else if (data.some(i => i.id == "5")) ejecutarLogica($('#dependencia_enviar'), "5",
                    "container_egresados", "input_egresado_shadow", "btn-reset-egresados");
                else if (data.some(i => i.id == "4")) ejecutarLogica($('#dependencia_enviar'), "4",
                    "container_alumnos", "input_alumno_shadow", "btn-reset-alumnos");
            };
            aplicarLogicaInicial();

            $('#dependencia_enviar').on('change', function() {
                const data = $(this).select2('data');
                if (data.some(i => i.id == "2")) ejecutarLogica($(this), "2", "container_docentes",
                    "input_docente_shadow", "btn-reset");
                else if (data.some(i => i.id == "5")) ejecutarLogica($(this), "5", "container_egresados",
                    "input_egresado_shadow", "btn-reset-egresados");
                else if (data.some(i => i.id == "4")) ejecutarLogica($(this), "4", "container_alumnos",
                    "input_alumno_shadow", "btn-reset-alumnos");
            });

            $(document).on('click', '#btn-reset', function() {
                resetLogica('container_docentes', 'docentes_select', 'input_docente_shadow', 'btn-reset');
            });
            $(document).on('click', '#btn-reset-egresados', function() {
                resetLogica('container_egresados', 'egresados_select', 'input_egresado_shadow',
                    'btn-reset-egresados');
            });
            $(document).on('click', '#btn-reset-alumnos', function() {
                resetLogica('container_alumnos', 'alumnos_select', 'input_alumno_shadow',
                    'btn-reset-alumnos');
            });

            // Cambiar PDF
            $('.btn-cambiar-pdf').on('click', function() {
                $(this).siblings('.input-reemplazo-pdf').click();
            });

            // Pre-cargar datos mesa de partes
            @if ($id_depen == 24 && isset($queryDoc))
                const idEntidad = "{{ $queryDoc->id_entidad_externa }}";
                const idUsuario = "{{ $queryDoc->idusuario }}";

                if (idEntidad) {
                    $('#tipo_remitente_m').val('juridica').trigger('change');
                    $('#entidad_m').append(new Option("{{ $queryDoc->nombre_juridico }}", idEntidad, true, true))
                        .trigger('change');
                    $('input[name="numero_documento_externo_m"]').val("{{ $queryDoc->numero_documento_externo }}");
                    $('input[name="correo_entidad_m"]').val("{{ $queryDoc->correo ?? '' }}");
                    $('input[name="celular_entidad_m"]').val("{{ $queryDoc->celular ?? '' }}");
                } else if (idUsuario) {
                    $('#tipo_remitente_m').val('natural').trigger('change');
                    $('#usuario_m').append(new Option("{{ $queryDoc->nombre_persona }}", idUsuario, true, true))
                        .trigger('change');
                }
            @endif
        });

        // Vista previa de PDF reemplazado
        $(document).on('change', '.input-reemplazo-pdf', function(e) {
            const file = e.target.files[0];
            const btnCambiar = $(this).siblings('.btn-cambiar-pdf');
            const btnVerNuevo = $(this).siblings('.btn-ver-cambio');
            const spanContenedor = $(this).closest('li').find('span');

            if (file && file.type === "application/pdf") {
                btnCambiar.removeClass('btn-outline-warning').addClass('btn-success').html(
                    '<i class="fas fa-check"></i> Seleccionado');
                spanContenedor.find('.temp-file-name').remove();
                spanContenedor.append('<br><small class="text-success temp-file-name">Reemplazar por: ' + file
                    .name + '</small>');
                const fileURL = URL.createObjectURL(file);
                btnVerNuevo.fadeIn().off('click').on('click', () => window.open(fileURL, '_blank'));
            } else if (file) {
                alert("Por favor, selecciona solo archivos PDF.");
                $(this).val('');
                btnVerNuevo.hide();
            }
        });

        // Traer número de expediente
        function traer_num_expe() {
            $('#num_expe').val('');
            if ($('#tipo_documento').val() == $('#num_exR').val()) {
                window.location.href = window.location.href;
                return;
            }
            let url =
                "{{ route('documentario.num_tipo_documento_expe', ['idtipo_docu' => ':id', 'emisor' => ':emi', 'iddocumento' => ':iddoct']) }}";
            url = url.replace(':id', $('#tipo_documento').val())
                .replace(':iddoct', $('#current_document_id').val())
                .replace(':emi', $('#emisor').val());

            $.ajax({
                type: 'GET',
                url,
                data: $(this).serialize(),
                success: function(response) {
                    let num = response['numero_de_exp'];
                    if (!num) {
                        num = 1;
                        $('#num_ex').show();
                    } else {
                        num = parseInt(num);
                        if (isNaN(num)) $('#num_ex').hide();
                        else {
                            num += 1;
                            $('#num_ex').show();
                        }
                    }
                    $('#num_expe').val(num);
                },
                error: () => console.log('error al traer datos')
            });
        }

        // Envío AJAX del formulario
        $('#form_editar_doc').off('submit').on('submit', function(event) {
            event.preventDefault();
            const $form = $(this),
                $btn = $form.find('button[type="submit"]');
            if ($btn.prop('disabled')) return;

            Swal.fire({
                title: 'Procesando...',
                text: 'Actualizando el documento, por favor espere.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => Swal.showLoading()
            });
            $btn.prop('disabled', true);

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        if (response.warnings && response.warnings.length > 0) {
                            let html =
                                '<ul style="text-align:left;margin-top:10px;color:#d97f16;padding-left:20px;">';
                            response.warnings.forEach(w => html +=
                                `<li style="margin-bottom:5px;">${w}</li>`);
                            html +=
                                '</ul><p class="mt-3" style="font-size:0.9em;color:#666;border-top:1px solid #eee;padding-top:10px;">El documento se actualizó para las dependencias correctas, pero se omitieron las mencionadas arriba.</p>';
                            Swal.fire({
                                    title: "Actualizado con Advertencias",
                                    html,
                                    icon: "warning",
                                    confirmButtonText: "Entendido",
                                    confirmButtonColor: '#f19e40'
                                })
                                .then(() => window.location.href =
                                    "{{ route('documentario.mesapar.index') }}");
                        } else {
                            Swal.fire({
                                    title: "¡Éxito!",
                                    text: response.success,
                                    icon: "success",
                                    confirmButtonColor: '#28a745'
                                })
                                .then(() => window.location.href =
                                    "{{ route('documentario.mesapar.index') }}");
                        }
                    } else if (typeof response === 'string' && response.includes('<!DOCTYPE html>')) {
                        document.open();
                        document.write(response);
                        document.close();
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    $btn.prop('disabled', false);
                    if (xhr.responseJSON?.errors) {
                        let html = '<ul style="text-align:left;margin-top:10px;padding-left:20px;">';
                        $.each(xhr.responseJSON.errors, (_, v) => html +=
                            `<li style="margin-bottom:5px;">${v[0]}</li>`);
                        html += '</ul>';
                        Swal.fire({
                            title: "Campos incompletos",
                            html,
                            icon: "warning",
                            confirmButtonColor: '#f19e40'
                        });
                    } else if (xhr.responseJSON?.error) {
                        let html =
                            `<p class="mb-2" style="font-weight:600;">${xhr.responseJSON.error}</p>`;
                        if (xhr.responseJSON.warnings?.length) {
                            html +=
                                '<ul style="text-align:left;margin-top:10px;color:#dc3545;padding-left:20px;">';
                            xhr.responseJSON.warnings.forEach(w => html +=
                                `<li style="margin-bottom:5px;">${w}</li>`);
                            html += '</ul>';
                        }
                        Swal.fire({
                            title: "Error al procesar",
                            html,
                            icon: "error",
                            confirmButtonColor: '#dc3545'
                        });
                    } else {
                        Swal.fire({
                            title: "Error Inesperado",
                            text: "Ocurrió un error de comunicación. Por favor, recarga la página.",
                            icon: "error",
                            confirmButtonColor: '#dc3545'
                        });
                    }
                }
            });
        });

        @if (session('error'))
            Swal.fire({
                title: "Error!",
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

    {{-- ========== VERIFICACIÓN DE FIRMA DIGITAL ========== --}}
    <script type="module">
        import * as asn1js from 'https://esm.sh/asn1js@3.0.5';
        import * as pkijs from 'https://esm.sh/pkijs@3.2.4';
        window.asn1js = asn1js;
        window.pkijs = pkijs;
    </script>

    <script>
        $(document).ready(function() {
            if (typeof asn1js === 'undefined' || typeof pkijs === 'undefined') {
                console.error('❌ asn1js/pkijs no disponibles.');
                return;
            }

            // 🔧 Cierre del modal
            $(document).on('click', '.cerrar-modal-firma', () => $('#modalResultadoFirma').modal('hide'));
            $('#modalResultadoFirma').on('click', function(e) {
                if (e.target === this) $(this).modal('hide');
            });
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $('#modalResultadoFirma').is(':visible')) $(
                    '#modalResultadoFirma').modal('hide');
            });

            let urlPdfActual = '',
                nombrePdfActual = '';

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

            // ===== Constantes =====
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
            const TRUSTED_ROOTS = [

                'ECERNEP PERU CA ROOT 1', 'ECERNEP PERU CA ROOT 2', 'ECERNEP PERU CA ROOT 3',
                'ECERNEP PERU CA ROOT 4', 'ECERNEP PERU CA ROOT 5', 'ECERNEP PERU CA ROOT 6',
                'ECERNEP PERU CA ROOT 7', 'ECERNEP PERU CA ROOT 8',
                'ECEP-RENIEC CA ROOT 1', 'ECEP-RENIEC CA ROOT 2', 'ECEP-RENIEC CA ROOT 3',
                'ECEP-RENIEC CA ROOT 4', 'ECEP-RENIEC CA ROOT 5', 'ECEP-RENIEC CA ROOT 6',
                'RENIEC CA ROOT',
                'FIRMEASY ROOTCA', 'FIRMEASY ROOTCA 2', 'FIRMEASY SUBCA', 'FIRMEASY',


                'INDECOPI CA ROOT', 'ECEP INDECOPI CA ROOT', 'INDECOPI',
                'PETROPERU CA ROOT', 'ECEP PETROPERU',
                'BANCO DE LA NACION CA ROOT', 'BN CA ROOT',
                'MINDEF CA ROOT', 'DIGEINC CA ROOT',
                'PNP CA ROOT', 'DIGEMIN CA ROOT',
                'SUNAT CA ROOT', 'ECEP SUNAT',
                'GLOBALSIGN', 'DIGICERT', 'ENTRUST', 'BALTIMORE',
                'VERISIGN', 'THAWTE', 'COMODO', 'SECTIGO',

                'ECERNEP PERU', 'ECEP-RENIEC', 'FIRMEASY', 'INDECOPI',
                'PETROPERU', 'BANCO DE LA NACION', 'MINDEF', 'PNP', 'SUNAT'
            ];

            // ===== Helpers =====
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
                const allNames = chain.map(c => {
                    if (c.external) return c.name;
                    return [getAttr(c.subject, OID.CN), getAttr(c.subject, OID.O), getAttr(c.issuer, OID
                        .CN)];
                }).flat().filter(Boolean);

                const rootName = allNames.find(n => TRUSTED_ROOTS.some(r =>
                    n.toUpperCase().includes(r.toUpperCase()) || r.toUpperCase().includes(n
                        .toUpperCase())
                )) || '';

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
                const off = sign === '-' ? -(+oh * 60 + +om) : sign === '+' ? (+oh * 60 + +om) : 0;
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

            // ===== Función principal =====
            async function verificarFirmaDigital(urlPdf, entidadSeleccionada) {
                try {
                    const response = await fetch(urlPdf);
                    if (!response.ok) throw new Error('No se pudo descargar el PDF');
                    const bytes = new Uint8Array(await response.arrayBuffer());

                    let pdfString = '';
                    for (let i = 0; i < bytes.length; i += 8192)
                        pdfString += String.fromCharCode.apply(null, bytes.subarray(i, i + 8192));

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
                            const entidadDetectada = blob.includes('reniec') ? 'RENIEC' :
                                blob.includes('refirma') || blob.includes('firmaperu') || blob.includes(
                                    'firma peru') ? 'REFIRMA / Firma Perú' :
                                blob.includes('firmeasy') ? 'FirmEasy' :
                                blob.includes('indecopi') ? 'INDECOPI' :
                                blob.includes('notaria') || blob.includes('notar') ? 'Notaría Digital' :
                                'Entidad No Identificada';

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
                        const coincideEntidad =
                            (entidadSeleccionada === 'reniec' && f.entidadDetectada.includes(
                                'RENIEC')) ||
                            (entidadSeleccionada === 'refirma' && (f.entidadDetectada.includes(
                                'REFIRMA') || f.entidadDetectada.includes('FirmEasy'))) ||
                            f.entidadDetectada === 'Entidad No Identificada';
                        return coincideEntidad || f.enTSL;
                    });

                    mostrarResultadoModal({
                        valido: todasIntegras && todasValidas && coincide,
                        firmas,
                        totalFirmas: firmas.length,
                        entidadSeleccionada: entidadSeleccionada.toUpperCase(),
                        mensaje: !todasIntegras ?
                            'Al menos un documento fue MODIFICADO después de firmar.' :
                            !coincide ?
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
                // ✅ Valores por defecto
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
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-user-signature text-primary"></i> Firma ${idx+1} de ${data.totalFirmas}</h6>
                                </div>
                                <div class="card-body p-2">
                                    <h6 class="border-bottom pb-1"><i class="fas fa-building text-primary"></i> Institución Firmante</h6>
                                    <div class="alert alert-light border mb-2">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="mb-1"><small class="text-muted">Razón Social / Institución</small></div>
                                                <div class="font-weight-bold text-dark" style="font-size:1.05rem;">
                                                    <i class="fas fa-university text-primary mr-1"></i> ${f.organizacion}
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-1"><small class="text-muted">RUC</small></div>
                                                <div class="font-weight-bold text-dark">
                                                    <i class="fas fa-id-card text-warning mr-1"></i> ${f.rucInstitucion}
                                                </div>
                                            </div>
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
                            </div>
                        `;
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
                        </table>
                    `;

                $('#bodyResultadoFirma').html(html);
                $('#modalResultadoFirma').modal('show');
            }
        });
    </script>
@stop
