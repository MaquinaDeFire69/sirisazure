@extends('layouts.master')

@section('content')

<div class="page-title p-4">
    <div class="row">
        <div class="col-12 col-md-8 order-md-1 order-last">
            <h3>Consultar informes</h3>
            <p class="text-subtitle text-muted">
                El presente apartado muestra el historial de reportes quincenales reportados por el ente público proveedor de información.
            </p>
        </div>
        <div class="col-12 col-md-4 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a>Consultar informes</a></li>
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

                {{-- Usamos url()->current() para evitar el error de RouteNotFound --}}
                <form method="GET" action="{{ url()->current() }}">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Especificar ejercicio</h6>
                            <select name="ejercicio" class="form-select text-dark fw-bold">
                                <option value="">Todos</option>
                                @foreach($ejercicios_disponibles as $anio)
                                    <option value="{{ $anio }}" {{ request('ejercicio') == $anio ? 'selected' : '' }}>
                                        {{ $anio }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <h6>Especificar periodo</h6>
                            <select name="periodo" class="form-select text-dark fw-bold">
                                <option value="">Todos</option>
                                @foreach($meses_disponibles as $mes)
                                    <option value="{{ $mes }}" {{ request('periodo') == $mes ? 'selected' : '' }}>
                                        {{ $mes }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Buscar
                            </button>
                            <a href="{{ url()->current() }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <br>

    {{-- TABLA DE RESULTADOS --}}
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="table1">
                        <thead class="bg-light">
                            <tr>
                                <th>No. reporte</th>
                                <th>Ente Público</th>
                                <th>Periodo informe quincenal</th>
                                <th>Fecha de envío</th>
                                <th>Estatus</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        {{-- DataTables manejará el estado vacío automáticamente, quitamos el @empty --}}
                        <tbody>
                            @foreach($informes as $informe)
                            <tr class="fs-6">
                                <td align="center"><small>{{ $informe->id }}</small></td>
                                
                                <td align="justify">
                                    <small>{{ $informe->institucion->nombre ?? 'N/A' }}</small>
                                </td>

                                <td align="justify">
                                    <small>{{ $informe->periodo->descripcion ?? 'Sin periodo' }}</small>
                                </td>
                                
                                <td align="center">
                                    <small>{{ \Carbon\Carbon::parse($informe->created_at)->translatedFormat('j \d\e F \d\e\l Y') }}</small>
                                </td>
                                
                                <td align="center">
                                    @if($informe->estado_reporte_acuse == 1)
                                        <span class="badge bg-success">
                                            <small>NORMAL</small>
                                        </span>
                                    @elseif($informe->estado_reporte_acuse == 2)
                                        <span class="badge bg-warning text-dark">
                                            <small>EXTEMPORÁNEO</small>
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <small>OTRO</small>
                                        </span>
                                    @endif
                                </td>
                                
                                <td align="center">
                                    <button class="btn btn-outline-primary btn-sm" {{ $informe->estado_reporte_acuse == 2 ? 'disabled' : '' }}>
                                        <small><i class="bi bi-download"></i> Acuse</small>
                                    </button>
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