@extends('layouts.master')

@section('content')
<div class="page-heading">
    <div class="page-title p-4 pb-2">
        <div class="row align-items-center">
            <div class="col-12 col-md-8">
                <h3 class="text-gray-800 fw-bold m-0">Informe quincenal</h3>
                <p class="text-muted small mb-0">
                    Presenta la información de las personas registradas en la herramienta de captura del Sistema 3 
                </p>
            </div>
            <div class="col-12 col-md-4">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('enlace.informe_quincenal') }}">Informe quincenal</a></li>
                        <li class="breadcrumb-item d-none" id="breadcrumb-iniciar"><a>Iniciar informe</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="page-content px-4">

    {{-- CAMPOS OCULTOS DE ESTADO --}}
    <input type="hidden" name="section_state" id="section_state" value="{{ old('section_state', request('section_state', 'hidden')) }}">
    <input type="hidden" name="period_text" id="period_text" value="{{ old('period_text', request('period_text', $periodoActual->texto_rango ?? '')) }}">
    <input type="hidden" name="period_id" id="period_id" value="{{ old('period_id', request('period_id', $periodoActual->id ?? '')) }}">

    <div id="contenedor-principal">
        
        {{-- VISTA INICIAL DIVIDIDA POR PESTAÑAS --}}
        <div class="{{ request('section_state') == 'visible' ? 'd-none' : '' }}" id="bloques-estados">
            
            @php
                $periodosCollection = collect($listaPeriodos);
                $pendientes = $periodosCollection->filter(fn($p) => !$p['completado'] && !$p['bloqueado']);
                $enviados = $periodosCollection->filter(fn($p) => $p['completado']);
                $bloqueados = $periodosCollection->filter(fn($p) => $p['bloqueado']);
            @endphp

            {{-- NAVEGACIÓN DE PESTAÑAS --}}
            <ul class="nav nav-tabs nav-fill mb-4 border-bottom-0 gap-2" id="periodosTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill fw-bold py-3 shadow-sm" id="pendientes-tab" data-bs-toggle="tab" data-bs-target="#pendientes" type="button" role="tab">
                        <i class="bi bi-clock-history me-2"></i> Informe Vigente 
                        <span class="badge bg-danger rounded-pill ms-1">{{ $pendientes->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill fw-bold py-3 shadow-sm" id="enviados-tab" data-bs-toggle="tab" data-bs-target="#enviados" type="button" role="tab">
                        <i class="bi bi-check-circle-fill me-2"></i> Informes Enviados 
                        <span class="badge bg-success rounded-pill ms-1">{{ $enviados->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill fw-bold py-3 shadow-sm" id="bloqueados-tab" data-bs-toggle="tab" data-bs-target="#bloqueados" type="button" role="tab">
                        <i class="bi bi-lock-fill me-2"></i> Informes Pendientes 
                        <span class="badge bg-secondary rounded-pill ms-1">{{ $bloqueados->count() }}</span>
                    </button>
                </li>
            </ul>

            {{-- CONTENIDO DE LAS PESTAÑAS --}}
            <div class="tab-content" id="periodosTabsContent">
                
                {{-- 1. PESTAÑA: PENDIENTES / VIGENTES --}}
                <div class="tab-pane fade show active" id="pendientes" role="tabpanel">
                    <div class="row">
                        @forelse($pendientes as $periodo)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-0 shadow-sm overflow-hidden card-hover">
                                    <div class="card-body p-0 d-flex flex-column text-center">
                                        <div class="{{ $periodo['es_vigente'] ? 'bg-primary' : 'bg-danger' }} p-4 text-white">
                                            <i class="bi {{ $periodo['es_vigente'] ? 'bi-calendar-check' : 'bi-clock-history' }}" style="font-size: 2.5rem;"></i>
                                            <h5 class="text-white mt-2 mb-0 fw-bold">
                                                {{ $periodo['es_vigente'] ? 'Periodo Vigente' : 'Pendiente de envío' }}
                                            </h5>
                                        </div>
                                        <div class="p-5 flex-grow-1 d-flex flex-column justify-content-center">
                                            <p class="text-muted mb-1 small text-uppercase fw-semibold">Periodo Correspondiente</p>
                                            <h4 class="fw-bold text-dark mb-4">{{ $periodo['texto_rango'] }}</h4>
                                            <button type="button" class="btn {{ $periodo['es_vigente'] ? 'btn-primary' : 'btn-danger' }} btn-lg rounded-pill shadow-sm py-3 fw-bold btn-animate"
                                                    onclick="mostrarTablas('{{ $periodo['id'] }}', '{{ $periodo['texto_rango'] }}')">
                                                <i class="bi bi-pencil-square me-2"></i> Iniciar reporte
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm">
                                <i class="bi bi-emoji-smile text-success fs-1"></i>
                                <p class="text-muted mt-2 mb-0 fw-semibold">¡Al día! No tienes quincenas pendientes por reportar.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- 2. PESTAÑA: CONCLUIDAS / ENVIADAS --}}
                <div class="tab-pane fade" id="enviados" role="tabpanel">
                    <div class="row">
                        @forelse($enviados as $periodo)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-0 shadow-sm overflow-hidden card-hover">
                                    <div class="card-body p-0 d-flex flex-column text-center">
                                        <div class="bg-success p-4 text-white">
                                            <i class="bi bi-check-circle-fill" style="font-size: 2.5rem;"></i>
                                            <h5 class="text-white mt-2 mb-0 fw-bold">Periodo Concluido</h5>
                                        </div>
                                        <div class="p-5 flex-grow-1 d-flex flex-column justify-content-center">
                                            <p class="text-muted mb-1 small text-uppercase fw-semibold">Periodo correspondiente</p>
                                            <h4 class="fw-bold text-dark mb-4">{{ $periodo['texto_rango'] }}</h4>
                                            <div class="text-success">
                                                <i class="bi bi-send-check fs-2"></i>
                                                <p class="mb-0 fw-semibold mt-2">Reporte enviado con éxito</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm">
                                <i class="bi bi-inbox text-muted fs-1"></i>
                                <p class="text-muted mt-2 mb-0">Aún no has enviado reportes en el ejercicio actual.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- 3. PESTAÑA: BLOQUEADAS --}}
                <div class="tab-pane fade" id="bloqueados" role="tabpanel">
                    <div class="row">
                        @forelse($bloqueados as $periodo)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-0 shadow-sm overflow-hidden card-hover">
                                    <div class="card-body p-0 d-flex flex-column text-center">
                                        <div class="bg-secondary p-4 text-white">
                                            <i class="bi bi-lock-fill" style="font-size: 2.5rem;"></i>
                                            <h5 class="text-white mt-2 mb-0 fw-bold">Informe Pendiente</h5>
                                        </div>
                                        <div class="p-5 flex-grow-1 d-flex flex-column justify-content-center">
                                            <p class="text-muted mb-1 small text-uppercase fw-semibold">Periodo correspondiente</p>
                                            <h4 class="fw-bold text-dark mb-4">{{ $periodo['texto_rango'] }}</h4>
                                            <button type="button" class="btn btn-light-secondary disabled btn-lg rounded-pill py-3 fw-bold">
                                                <i class="bi bi-lock-fill me-2"></i> Completa los periodos anteriores
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm">
                                <i class="bi bi-unlock text-muted fs-1"></i>
                                <p class="text-muted mt-2 mb-0">No hay periodos bloqueados.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

        {{-- SECCIÓN DETALLADA DE LAS TABLAS (PERMANECE EXACTAMENTE IGUAL) --}}
        <div id="seccion-tablas" class="{{ request('section_state') == 'visible' ? '' : 'd-none' }} animate__animated animate__fadeIn">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h4 class="fw-bold text-primary mb-0">Información detallada de sanciones reportadas</h4>
                    <p class="mb-0 fw-bold" id="periodo-tabla">
                        Información registrada {{ request('period_text', $periodoActual->texto_rango ?? '') }}
                    </p>
                </div>
                <button type="button" class="btn btn-light px-3 btn-sm rounded-pill fw-semibold" onclick="regresarAlInicio()">
                    <i class="bi bi-arrow-left me-1"></i> Cancelar informe
                </button>
            </div>

            {{-- TABLA SERVIDORES PÚBLICOS --}}
            <div class="card border-0 shadow-sm mb-4 bg-white">
                <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape rounded-circle me-3 d-flex align-items-center justify-content-center" style="background-color: #435ebe15; color: #435ebe; width: 40px; height: 40px;">
                            <i class="bi bi-person-badge fs-5"></i>
                        </div>
                        <h5 class="mb-0 text-dark fw-bold" style="font-size: 1.05rem;">Personas servidoras públicas</h5>
                    </div>
                    <span class="badge bg-light-primary text-primary border border-primary-subtle rounded-pill px-3 py-2">
                        Total: {{ $servidoresPublicos->count() }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4 py-3 text-muted fw-bold small">Expediente</th>
                                    <th class="text-muted fw-bold small">Nombre Completo</th>
                                    <th class="text-muted fw-bold small">CURP / RFC</th>
                                    <th class="text-muted fw-bold small">Falta</th>
                                    <th class="text-end pe-4 text-muted fw-bold small">Institución</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($servidoresPublicos as $sancion)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark text-nowrap">
                                        <code>{{ data_get($sancion, 'expedienteFalta', data_get($sancion, 'expediente', 'N/A')) }}</code>
                                    </td>
                                    <td class="text-dark fw-semibold">
                                        {{ trim(data_get($sancion, 'nombresSancionado', '') . ' ' . data_get($sancion, 'primerApellidoSancionado', '') . ' ' . data_get($sancion, 'segundoApellidoSansionado', data_get($sancion, 'segundoApellidoSancionado', ''))) ?: data_get($sancion, 'nombre_completo', 'N/A') }}
                                    </td>
                                    <td>
                                        @php
                                            $curpRfc = data_get($sancion, 'curpSancionado') 
                                                ?? data_get($sancion, 'rfcSancionado') 
                                                ?? data_get($sancion, 'curp') 
                                                ?? data_get($sancion, 'rfc');
                                        @endphp

                                        @if($curpRfc)
                                            <span class="badge border text-dark fw-medium px-2 py-1" style="background-color: #f8f9fa;">
                                                {{ $curpRfc }}
                                            </span>
                                        @else
                                            <span class="text-muted small">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $esFaltaGrave ? 'bg-light-danger text-danger border-danger-subtle' : 'bg-light-warning text-warning border-warning-subtle' }} border px-2 py-1">
                                            {{ data_get($sancion, 'faltaCometida', data_get($sancion, 'falta', $esFaltaGrave ? 'Falta Grave' : 'Falta No Grave')) }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 text-muted small">
                                        {{ data_get($sancion, 'entePublicoFalta', data_get($sancion, 'entePublicoPropietario', data_get($sancion, 'institucion', 'N/A'))) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted small">No hay servidores públicos registrados para enviar en este periodo.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TABLAS EXCLUSIVAS PARA FALTAS GRAVES (TJA) --}}
            @if($esFaltaGrave)
            
            {{-- TABLA PERSONAS FÍSICAS --}}
            <div class="card border-0 shadow-sm mb-4 bg-white">
                <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape rounded-circle me-3 d-flex align-items-center justify-content-center" style="background-color: #25a6bb15; color: #25a6bb; width: 40px; height: 40px;">
                            <i class="bi bi-person-vcard fs-5"></i>
                        </div>
                        <h5 class="mb-0 text-dark fw-bold" style="font-size: 1.05rem;">Personas Físicas</h5>
                    </div>
                    <span class="badge bg-light-info text-info border border-info-subtle rounded-pill px-3 py-2">
                        Total: {{ $personasFisicas->count() }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4 py-3 text-muted fw-bold small" style="width: 20%;">Expediente</th>
                                    <th class="text-muted fw-bold small" style="width: 30%;">Nombre Completo</th>
                                    <th class="text-muted fw-bold small" style="width: 20%;">CURP / RFC</th>
                                    <th class="text-muted fw-bold small" style="width: 15%;">Falta</th>
                                    <th class="text-end pe-4 text-muted fw-bold small" style="width: 15%;">Institución</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($personasFisicas as $sancion)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark text-nowrap">
                                        <code>{{ data_get($sancion, 'expedienteFalta', data_get($sancion, 'expediente', 'N/A')) }}</code>
                                    </td>
                                    <td class="text-dark fw-semibold">
                                        {{ trim(data_get($sancion, 'nombresSancionado', '') . ' ' . data_get($sancion, 'primerApellidoSancionado', '') . ' ' . data_get($sancion, 'segundoApellidoSansionado', data_get($sancion, 'segundoApellidoSancionado', ''))) ?: data_get($sancion, 'nombre_completo', 'N/A') }}
                                    </td>
                                    <td>
                                        @php
                                            $curpRfcPF = data_get($sancion, 'curpSancionado') 
                                                ?? data_get($sancion, 'rfcSancionado') 
                                                ?? data_get($sancion, 'curp') 
                                                ?? data_get($sancion, 'rfc');
                                        @endphp

                                        @if($curpRfcPF)
                                            <span class="badge border text-dark fw-medium px-2 py-1" style="background-color: #f8f9fa;">
                                                {{ $curpRfcPF }}
                                            </span>
                                        @else
                                            <span class="text-muted small">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light-danger text-danger border border-danger-subtle px-2 py-1">
                                            {{ data_get($sancion, 'faltaCometida', 'Falta Grave') }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 text-muted small">
                                        {{ data_get($sancion, 'entePublicoFalta', data_get($sancion, 'entePublicoPropietario', data_get($sancion, 'institucion', 'N/A'))) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted small">No hay personas físicas registradas para este periodo.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TABLA PERSONAS MORALES --}}
            <div class="card border-0 shadow-sm mb-4 bg-white">
                <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape rounded-circle me-3 d-flex align-items-center justify-content-center" style="background-color: #1d997215; color: #1d9972; width: 40px; height: 40px;">
                            <i class="bi bi-building fs-5"></i>
                        </div>
                        <h5 class="mb-0 text-dark fw-bold" style="font-size: 1.05rem;">Personas Morales</h5>
                    </div>
                    <span class="badge bg-light-success text-success border border-success-subtle rounded-pill px-3 py-2">
                        Total: {{ $personasMorales->count() }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4 py-3 text-muted fw-bold small">Expediente</th>
                                    <th class="text-muted fw-bold small">Razón Social</th>
                                    <th class="text-muted fw-bold small">RFC</th>
                                    <th class="text-muted fw-bold small">Falta</th>
                                    <th class="text-end pe-4 text-muted fw-bold small">Institución</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($personasMorales as $sancion)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark text-nowrap">
                                        <code>{{ data_get($sancion, 'expedienteFalta', data_get($sancion, 'expediente', 'N/A')) }}</code>
                                    </td>
                                    <td class="text-dark fw-semibold">
                                        {{ data_get($sancion, 'razonSocial', data_get($sancion, 'razon_social', data_get($sancion, 'nombre', 'N/A'))) }}
                                    </td>
                                    <td>
                                        @php
                                            $rfcPM = data_get($sancion, 'rfcSancionado') 
                                                ?? data_get($sancion, 'rfc');
                                        @endphp

                                        @if($rfcPM)
                                            <span class="badge border text-dark fw-medium px-2 py-1" style="background-color: #f8f9fa;">
                                                {{ $rfcPM }}
                                            </span>
                                        @else
                                            <span class="text-muted small">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light-danger text-danger border border-danger-subtle px-2 py-1">
                                            {{ data_get($sancion, 'faltaCometida', 'Falta Grave') }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 text-muted small">
                                        {{ data_get($sancion, 'entePublicoFalta', data_get($sancion, 'entePublicoPropietario', data_get($sancion, 'institucion', 'N/A'))) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted small">No hay personas morales registradas para este periodo.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            {{-- BOTÓN Y ADVERTENCIA FINAL --}}
            <div class="text-center pb-1 mt-3">
                <div class="p-3 d-inline-block rounded-pill mb-3 px-4 shadow-sm" style="background-color: #fff3cd; color: #000000; border: 1px solid #ffeeba;">
                    <i class="bi bi-exclamation-triangle-fill me-2" style="color: #ffc107;"></i>
                    <span class="small fw-bold">Por favor, revisa la información antes de realizar el envío definitivo</span>
                </div>
                <br>
                <button type="button" class="btn btn-lg px-5 rounded-pill shadow py-3 fw-bold btn-animate"
                        style="background-color: #435ebe; border-color: #435ebe; color: white;"
                        onclick="enviarInforme()">
                    <i class="bi bi-send-check me-2"></i> Finalizar y enviar reporte
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function mostrarTablas(periodoId, periodo) {
        const url = new URL("{{ route('enlace.informe_quincenal') }}", window.location.origin);
        url.searchParams.set('periodo_id', periodoId);
        url.searchParams.set('period_text', periodo);
        url.searchParams.set('section_state', 'visible');
        window.location.href = url.toString();
    }

    function regresarAlInicio() {
        window.location.href = "{{ route('enlace.informe_quincenal') }}";
    }

    function enviarInforme() {
        const pId = document.getElementById('period_id').value;
        const pText = document.getElementById('period_text').value;

        if (!pId) {
            Swal.fire('Atención', 'No se ha seleccionado ningún periodo válido.', 'warning');
            return;
        }

        Swal.fire({
            title: '¿Confirmar envío?',
            text: "Se enviará el informe correspondiente al periodo: " + pText + ". Esta acción registrará formalmente el periodo en la plataforma.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#435ebe',
            cancelButtonColor: '#dc3545',
            confirmButtonText: 'Sí, finalizar y enviar',
            cancelButtonText: 'Revisar información',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Procesando e instalando reporte...',
                    text: 'Por favor espera un momento.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch("{{ route('enlace.informe_quincenal.enviar') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        periodo_id: pId,
                        total_sp_no_graves: {{ $esFaltaGrave ? 0 : $servidoresPublicos->count() }},
                        total_sp_graves: {{ $esFaltaGrave ? $servidoresPublicos->count() : 0 }},
                        total_pf_graves: {{ $esFaltaGrave ? $personasFisicas->count() : 0 }},
                        total_pm_graves: {{ $esFaltaGrave ? $personasMorales->count() : 0 }},
                        total_registros: {{ $servidoresPublicos->count() + ($esFaltaGrave ? ($personasFisicas->count() + $personasMorales->count()) : 0) }}
                    })
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw new Error(data.message || 'Error en el servidor al enviar informe');
                    }
                    return data;
                })
                .then(data => {
                    if (data.status === 'success' || data.success) {
                        // 1. Abrir acuse PDF en una nueva pestaña si viene la URL en la respuesta
                        if (data.pdf_url) {
                            window.open(data.pdf_url, '_blank');
                        }

                        // 2. Alerta de confirmación de éxito con opción de redirección
                        Swal.fire({
                            title: '¡Informe Enviado Correctamente!',
                            text: 'El acuse en formato PDF con su código de validación SHA-256 ha sido generado.',
                            icon: 'success',
                            showCancelButton: true,
                            confirmButtonText: 'Ir al listado de sancionados',
                            cancelButtonText: 'Permanecer aquí',
                            confirmButtonColor: '#435ebe',
                            cancelButtonColor: '#6c757d'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('enlace.listadosancionados') }}";
                            }
                        });
                    } else {
                        Swal.fire('Error', data.message || 'No se pudo guardar el informe.', 'error');
                    }
                })
                .catch(error => {
                    Swal.fire('Error', error.message || 'Ocurrió un fallo al procesar la solicitud.', 'error');
                });
            }
        });
    }
</script>
@endpush