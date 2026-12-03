@extends('layouts.master')

@section('content')

{{-- Título de página --}}
<div class="page-title p-4">
    <div class="row">
        <div class="col-12 col-md-8 order-md-1 order-last">
            <h3>Informe quincenal</h3>
            <p class="text-subtitle text-muted">
                El presente apartado visualiza la información del estatus de cumplimiento de un ente público proveedor de información en un periodo específico.
            </p>
        </div>
        <div class="col-12 col-md-4 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Informe quincenal</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Entes públicos</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content px-4">

    {{-- FILTROS --}}
    <section class="basic-choices">
        <div class="row match-height">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Criterios de búsqueda</h4>
                    </div>
                    <div class="card-body">
                        <form method="GET" name="formulario" id="formulario" action="{{ route('informe-ente') }}">
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <h6>Especificar un ejercicio</h6>
                                    <select class="form-select text-dark fw-bold" name="anio" id="filtroAnio">
                                        <option value="" disabled selected>Ejercicio</option>
                                        @foreach($anios as $anio)
                                            <option value="{{ $anio }}" {{ request('anio') == $anio ? 'selected' : '' }}>{{ $anio }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <h6>Especificar mes</h6>
                                    <select class="form-select text-dark fw-bold" name="mes" id="filtroMes">
                                        <option value="" disabled selected>Mes</option>
                                        @foreach($meses as $key => $mes)
                                            <option value="{{ $key }}" {{ request('mes') == $key ? 'selected' : '' }}>{{ $mes }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <h6><span class="text-danger">*</span>Especificar ente público proveedor de información</h6>
                                    <select class="choices form-select" name="proveedor" id="filtroProveedor" required>
                                        <option value="" disabled selected hidden>Ente público</option>
                                        @foreach($proveedores as $prov)
                                            <option value="{{ $prov->id }}" {{ request('proveedor') == $prov->id ? 'selected' : '' }}>
                                                {{ $prov->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center">
                                <div class="col-md-8 mb-2 text-center">
                                    <button id="btnGenerar" type="button" class="btn btn-primary btn-sm me-2">
                                        <i class="bi bi-check-circle-fill me-2"></i>Consultar informe quincenal
                                    </button>
                                    <button id="btnLimpiar" type="button" class="btn btn-light btn-sm me-2">
                                        <i class="bi bi-eraser me-2"></i>Restablecer criterios de búsqueda
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CARDS DINÁMICAS --}}
    <section class="section">
        <div class="row mt-4">
            @foreach($cards as $card)
            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm h-100 border-start border-{{ $card['color'] }} border-4">
                    <div class="card-body text-center">
                        <p class="card-text fw-bold text-dark mb-2 small">{{ $card['label'] }}</p>
                        <h1 class="display-3 fw-bold text-{{ $card['color'] }}">{{ $card['valor'] }}</h1>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- TABLA --}}
    <section class="section">
        <div class="card">
            <div class="card-header"><h5 class="card-title">Listado de informes quincenales reportados</h5></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="table1">
                        <thead class="bg-light">
                            <tr>
                                <th>No.</th>
                                <th>Periodo del informe</th>
                                <th>Registros reportados</th>
                                <th>Fecha envío reporte</th>
                                <th>Estatus</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($informes as $index => $inf)
                            <tr class="fs-6">
                                <td align="center"><small>{{ $index + 1 }}</small></td>
                                <td align="center"><small>{{ $inf['periodo'] }}</small></td>
                                <td align="center"><small>{{ $inf['registros'] }}</small></td>
                                <td align="center"><small>{{ $inf['fecha'] }}</small></td>
                                <td align="center">
                                    <small>
                                        <span class="badge {{ $inf['estatus'] == 'Normal' ? 'bg-success' : 'bg-warning' }}">
                                            {{ $inf['estatus'] }}
                                        </span>
                                    </small>
                                </td>
                                <td align="center">
                                    <small>
                                        <a href="#" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-download"></i>&nbsp;Acuse
                                        </a>
                                    </small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No se encontraron informes para los criterios seleccionados.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-4">
                    <a href="#" class="btn btn-danger btn-sm">
                        <i class="bi bi-file-earmark-pdf"></i> Exportar información a PDF
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const formulario = document.getElementById('formulario');
        const btnGenerar = document.getElementById('btnGenerar');
        const btnLimpiar = document.getElementById('btnLimpiar');

        btnGenerar.addEventListener('click', function() {
            if (document.getElementById('filtroProveedor').value === "") {
                Swal.fire({
                    title: '¡Información requerida!',
                    icon: 'warning',
                    text: 'Debe seleccionar un ente público proveedor de información.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }
            formulario.submit();
        });

        btnLimpiar.addEventListener('click', function() {
            window.location.href = "{{ route('informe-ente') }}";
        });
    });
</script>
@endpush