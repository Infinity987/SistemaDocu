<div>
    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-file-excel mr-2"></i> Registros Guardados para SUNEDU</h5>
            
            @if(count($selectedIds) > 0)
                <a href="{{ route('sunedu.excel', ['ids' => implode(',', $selectedIds)]) }}" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel mr-1"></i> Generar Excel ({{ count($selectedIds) }} seleccionados)
                </a>
            @else
                <button class="btn btn-secondary btn-sm" disabled>Selecciona alumnos para exportar</button>
            @endif
        </div>
        <div class="card-body">
            @if(count($registros) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 40px;">
                                    <input type="checkbox" wire:click="$set('selectedIds', @js(collect($registros)->pluck('id')->toArray()))">
                                </th>
                                <th>DNI</th>
                                <th>Apellidos y Nombres</th>
                                <th>N° Resolución</th>
                                <th>Fecha Registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registros as $reg)
                                <tr>
                                    <td>
                                        <input type="checkbox" value="{{ $reg->id }}" wire:model="selectedIds">
                                    </td>
                                    <td>{{ $reg->id_alumno }}</td>
                                    <td>{{ $reg->apellidos_pater }} {{ $reg->apellidos_mater }}, {{ $reg->nombres }}</td>
                                    <td>{{ $reg->reso_num }}</td>
                                    <td>{{ \Carbon\Carbon::parse($reg->fecha_creacion)->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-4">Aún no hay registros guardados. Ve a la Pestaña 2 para agregar alumnos.</div>
            @endif
        </div>
    </div>
</div>