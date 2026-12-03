@extends('layouts.master')

@section('content')

{{-- Siempre debe estar presente --}}
<div class="page-title p-4">
    <div class="row">
        <div class="col-12 col-md-8 order-md-1 order-last">
            <h3>Sancionados</h3>
            <p class="text-subtitle text-muted">
                El presente apartado muestra registros oficiales de sanciones correspondientes al periodo seleccionado.
            </p>
        </div>
        <div class="col-12 col-md-4 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">Reportes</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<br>

<div class="page-content px-4">

    {{-- FILTROS --}}
    <section class="basic-choices">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">Criterios de búsqueda</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Especificar ejercicio:</h6>
                        <select class="form-select text-dark fw-bold" id="filtroEjercicio">
                            <option value="" selected>Todos</option>
                            <option value="2026">2026</option>
                            <option value="2025">2025</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <h6>Especificar un mes:</h6>
                        <select class="form-select text-dark fw-bold" id="filtroPeriodo">
                            <option value="">Todos los meses</option>
                            <option value="ENERO">Enero</option>
                            <option value="FEBRERO">Febrero</option>
                            <option value="MARZO">Marzo</option>
                            <option value="ABRIL">Abril</option>
                            <option value="MAYO">Mayo</option>
                            <option value="JUNIO">Junio</option>
                            <option value="JULIO">Julio</option>
                            <option value="AGOSTO">Agosto</option>
                            <option value="SEPTIEMBRE">Septiembre</option>
                            <option value="OCTUBRE">Octubre</option>
                            <option value="NOVIEMBRE">Noviembre</option>
                            <option value="DICIEMBRE">Diciembre</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6>Buscar</h6>
                        <input type="text" id="inputBusquedaReal" class="form-control text-dark fw-bold" placeholder="Nombre, expediente o ente...">
                    </div>
                </div>

                <div class="row mt-3 justify-content-center">
                    <div class="col-md-6 mb-2 text-center">
                        <button id="btnBuscar" class="btn btn-primary me-1 btn-sm">
                            <i class="bi bi-search me-2"></i>
                            Buscar información
                        </button>

                        <button id="btnLimpiar" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-2"></i>
                            Limpiar filtros de búsqueda
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>

        {{-- TABLA DE SANCIONADOS --}}
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title m-0">
                    Listado de sancionados reportados
                </h5>
                <span class="badge bg-secondary">Total: {{ $sancionados->count() }}</span>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="table1">
                        <thead class="bg-light">
                            <tr>
                                <th>Expediente / Folio</th>
                                <th>Nombre completo</th>
                                <th>Ente público</th>
                                <th class="text-center">Falta cometida</th>
                                <th>Tipo sanción</th>
                                <th>Tipo sancionado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($sancionados as $sancionado)
                                <tr class="fs-6" 
                                    data-ejercicio="{{ $sancionado->ejercicio_fila }}" 
                                    data-mes="{{ strtoupper($sancionado->mes_fila) }}">
                                    <td>
                                        <small>
                                            <a href="{{ route('sancionados.pdf', ['tipo' => $sancionado->tipo_sujeto, 'id' => $sancionado->id]) }}" 
                                            target="_blank" 
                                            class="text-decoration-none fw-bold text-primary d-inline-flex align-items-center">
                                                <i class="bi bi-file-earmark-pdf text-danger me-1"></i>
                                                {{ $sancionado->expediente }}
                                            </a>
                                        </small>
                                    </td>
                                    
                                    <td><small class="fw-semibold">{{ $sancionado->nombre_completo }}</small></td>
                                    <td><small>{{ $sancionado->ente_publico }}</small></td>
                                    
                                    <td class="text-center">
                                        <span class="badge {{ $sancionado->tipo_sujeto == 'acuse' ? 'bg-secondary' : 'bg-danger' }}">
                                            <small>{{ $sancionado->falta }}</small>
                                        </span>
                                    </td>
                                    
                                    <td><small>{{ $sancionado->tipo_sancion }}</small></td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <small>{{ $sancionado->tipo_label }}</small>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('sancionados.show', ['tipo' => $sancionado->tipo_sujeto, 'id' => $sancionado->id]) }}" 
                                            class="btn btn-sm btn-outline-primary py-0 px-2" title="Ver detalles">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>

                                            @if($sancionado->tipo_sujeto === 'acuse')
                                                <a href="{{ route('sancionados.acuse.pdf', ['id' => $sancionado->id]) }}" 
                                                target="_blank" 
                                                class="btn btn-sm btn-outline-danger py-0 px-2" title="Ver PDF Acuse">
                                                    <i class="bi bi-file-pdf-fill"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('sancionados.pdf', ['tipo' => $sancionado->tipo_sujeto, 'id' => $sancionado->id]) }}" 
                                                target="_blank" 
                                                class="btn btn-sm btn-outline-danger py-0 px-2" title="Ver PDF Expediente">
                                                    <i class="bi bi-file-pdf-fill"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Esperar un momento a que el master haya instanciado la tabla
    setTimeout(function() {
        const selectEjercicio = document.getElementById('filtroEjercicio');
        const selectPeriodo   = document.getElementById('filtroPeriodo');
        const inputBusqueda   = document.getElementById('inputBusquedaReal');
        const btnBuscar       = document.getElementById('btnBuscar');
        const btnLimpiar      = document.getElementById('btnLimpiar');
        const tabla           = document.getElementById('table1');

        if (!tabla) return;

        function aplicarFiltros() {
            const valAnio  = selectEjercicio ? selectEjercicio.value.trim() : '';
            const valMes   = selectPeriodo ? selectPeriodo.value.trim().toUpperCase() : '';
            const valTexto = inputBusqueda ? inputBusqueda.value.trim().toLowerCase() : '';

            // Si la librería soporta el método search directo:
            if (window.table && typeof window.table.search === 'function') {
                window.table.search(valTexto).draw();
            }

            // Filtrado por tr en el DOM para Ejercicio y Mes
            const filas = tabla.querySelectorAll('tbody tr');

            filas.forEach(fila => {
                const anioFila  = (fila.getAttribute('data-ejercicio') || '').trim();
                const mesFila   = (fila.getAttribute('data-mes') || '').trim().toUpperCase();
                const textoFila = fila.textContent.toLowerCase();

                const cumpleAnio  = (valAnio === '')  || (anioFila === valAnio);
                const cumpleMes   = (valMes === '')   || (mesFila.includes(valMes));
                const cumpleTexto = (valTexto === '') || (textoFila.includes(valTexto));

                if (cumpleAnio && cumpleMes && cumpleTexto) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        }

        // Eventos para Botones
        if (btnBuscar) {
            btnBuscar.addEventListener('click', function(e) {
                e.preventDefault();
                aplicarFiltros();
            });
        }

        if (btnLimpiar) {
            btnLimpiar.addEventListener('click', function(e) {
                e.preventDefault();
                if (selectEjercicio) selectEjercicio.value = '';
                if (selectPeriodo)   selectPeriodo.value = '';
                if (inputBusqueda)   inputBusqueda.value = '';
                aplicarFiltros();
            });
        }

        // Eventos dinámicos en los controles
        if (selectEjercicio) selectEjercicio.addEventListener('change', aplicarFiltros);
        if (selectPeriodo)   selectPeriodo.addEventListener('change', aplicarFiltros);
        if (inputBusqueda)   inputBusqueda.addEventListener('input', aplicarFiltros);

    }, 200);
});
</script>
@endpush