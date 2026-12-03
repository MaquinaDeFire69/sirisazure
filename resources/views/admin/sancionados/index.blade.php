@extends('layouts.master')
{{-- Creado por Arturo Rangel --}} 

@section('content')

<div class="page-title p-4">
    <div class="row">
        <div class="col-12 col-md-8 order-md-1 order-last">
            <h3>Sancionados</h3>
            <p class="text-subtitle text-muted">
                El presente apartado visualiza la información de tipo de sancionados como son servidor público sancionado, persona física y persona moral.
            </p>
        </div>
        <div class="col-12 col-md-4 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Sancionados</a></li>
                    <li class="breadcrumb-item active">Reportes</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content px-4">

    {{-- FILTROS  --}}
    <section class="basic-choices">
    <div class="row match-height">
        <div class="col-12 col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Criterios de búsqueda</h4>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('listadosancionados') }}" id="formFiltros">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Especificar tipo de persona sancionada</h6>
                            <select name="sancionado" id="sancionado" class="form-select text-dark fw-bold">
                                <option value="" disabled selected hidde>Persona sancionada</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo }}" {{ request('sancionado') == $tipo ? 'selected' : '' }}>
                                        {{ $tipo }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <h6>Especificar un periodo informados</h6>
                            <select name="periodo" id="periodo" class="form-select text-dark fw-bold">
                                <option value="" disabled selected hidden>Periodos</option>

                                @foreach($periodos as $periodo)
                                    <option value="{{ $periodo }}" {{ request('periodo') == $periodo ? 'selected' : '' }}>
                                        {{ $periodo }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <h6><span class="text-danger">*</span>Especificar entes públicos proveedor de información</h6>
                            <div class="text-dark fw-bold">
                                <select class="choices form-select" name="ente" id="ente">
                                    <option value="" disabled selected hidde>Ente público</option>
                                    @foreach($entes as $ente)
                                        <option value="{{ $ente }}" {{ request('ente') == $ente ? 'selected' : '' }}>
                                            {{ $ente }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12 d-flex justify-content-center gap-2">
                            <button id="btnGenerar" type="button" class="btn btn-primary btn-sm">
                                <i class="bi bi-search me-2"></i>Buscar sancionados
                            </button>
                            <button id="btnLimpiar" type="button" class="btn btn-light btn-sm">
                                <i class="bi bi-eraser me-2"></i>Limpiar filtros de búsqueda
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
</div>
</div>
    </section>


    {{-- TABLA --}}
    <section class="section">
        <div class="card">
            <div class="card-header"><h5 class="card-title">Listado de sancionados</h5></div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="table1">
                        <thead class="bg-light">
                            <tr>
                                <th>No.</th>
                                <th>Expediente</th>
                                <th>Nombre completo</th>
                                <th>Ente público proveedor de información</th>
                                <th>Falta cometida</th>
                                <th>Tipo sanción</th>
                                <th>Tipo persona sancionada</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($sancionados as $index => $s)
                            <tr class="fs-6">
                                <td><small>{{ $index + 1 }}</small></td>
                                <td>
                                   <a href="{{ route('expedientesancionado', ['tipo' => $s['tipo'], 'id' => $s['id']]) }}" class="text-primary fw-bold">
                                        <small>
                                            {{ $s['expediente'] }}
                                        </small>
                                    </a>
                                </td>
                                <td><small>{{ $s['nombre'] }}</small></td>
                                <td><small>{{ $s['ente'] }}</small></td>
                                <td><small>{{ $s['falta'] }}</small></td>
                                <td><small>{{ $s['sancion'] }}</small></td>
                                <td><small>{{ $s['tipo'] }}</small></td>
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
        const formulario = document.getElementById('formFiltros');
        const btnGenerar = document.getElementById('btnGenerar');
        const btnLimpiar = document.getElementById('btnLimpiar');

        // Referencias a los selects
        const sancionado = document.getElementById('sancionado');
        const periodo = document.getElementById('periodo');
        const filtroProveedor = document.getElementById('ente');

        // BOTÓN GENERAR (Validación)
        btnGenerar.addEventListener('click', function() {
            if (filtroProveedor.value === "") {
                Swal.fire({
                    title: '¡Información requerida!',
                    icon: 'warning',
                    text: 'Debe seleccionar un ente público proveedor de información.',
                    confirmButtonText: '<i class="bi bi-check-circle-fill"></i> Aceptar'
                });
                return;
            }
            formulario.submit();
        });

        // BOTÓN LIMPIAR (Reset visual y de datos)
        btnLimpiar.addEventListener('click', function() {
            Swal.fire({
                icon: 'info',
                title: '¡Inicializando filtros de búsqueda...!',
                timer: 1500,
                showConfirmButton: false,
                willClose: () => {
                    // Redirige a la misma ruta pero sin parámetros GET
                    // Esto asegura que el controlador vuelva a cargar la lista limpia
                    window.location.href = "{{ route('listadosancionados') }}";
                }
            });
        });
    });
</script>

@endpush