@extends('layouts.master')

@section('content')

<div class="page-title p-4">
    <div class="row align-items-center">
        <div class="col-12 col-md-6">
            <h3>Expediente: {{ $sancionado->expediente ?? 'S/N' }}</h3>
            <p class="text-subtitle text-muted mb-0">Detalle exhaustivo del registro de sanción administrativa.</p>
        </div>
        <div class="col-12 col-md-6 text-md-end text-start mt-3 mt-md-0">
            <a href="{{ route('enlace.listadosancionados') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="bi bi-arrow-left-short"></i> Volver al listado
            </a>
        </div>
    </div>
</div>

<div class="page-content px-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="card-title text-white mb-0">Ficha Técnica de la Sanción</h5>
            <span class="badge bg-light text-primary fw-bold">{{ $sancionado->tipo_label }}</span>
        </div>
        
        <div class="card-body p-4">
            <div class="row g-4">
                {{-- BLOQUE 1: DATOS PERSONALES / FISCALES --}}
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border">
                        <div class="card-body">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="bi bi-person-fill"></i> Identificación del Sancionado
                            </h6>
                            <p class="mb-2">
                                <small class="text-muted d-block">Nombre o Razón Social:</small> 
                                <strong>{{ $sancionado->nombre_completo }}</strong>
                            </p>
                            <p class="mb-2">
                                <small class="text-muted d-block">RFC (Identificador Fiscal):</small> 
                                <span class="text-dark fw-bold">{{ $sancionado->identificador_fiscal }}</span>
                            </p>
                            
                            {{-- Solo mostramos la CURP si no se trata de una Persona Moral --}}
                            @if($sancionado->tipo_sujeto !== 'persona_moral')
                            <p class="mb-0">
                                <small class="text-muted d-block">CURP:</small> 
                                <span class="text-dark fw-semibold">{{ $sancionado->curp_datos }}</span>
                            </p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- BLOQUE 2: ORIGEN Y ENTE PÚBLICO --}}
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border">
                        <div class="card-body">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="bi bi-briefcase-fill"></i> Origen del Cargo / Adscripción
                            </h6>
                            <p class="mb-2">
                                <small class="text-muted d-block">Dependencia u Organismo (Ente):</small> 
                                <span class="text-dark fw-bold">{{ $sancionado->ente_publico }}</span>
                            </p>
                            <p class="mb-0">
                                <small class="text-muted d-block">Puesto, Cargo o Comisión:</small> 
                                <span class="text-dark">
                                    {{ $sancionado->puesto ?? $sancionado->cargo ?? $sancionado->puesto_cargo ?? 'No aplica / Contratista' }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- BLOQUE 3: DETALLES DE LA RESOLUCIÓN Y SANCIONES --}}
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border">
                        <div class="card-body">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="bi bi-gavel"></i> Detalles de la Penalización
                            </h6>
                            <p class="mb-2">
                                <small class="text-muted d-block">Tipo de Medida Correctiva:</small> 
                                <span class="text-danger fw-bold">{{ $sancionado->tipo_sancion }}</span>
                            </p>
                            <p class="mb-2">
                                <small class="text-muted d-block">Falta o Conducta Cometida:</small> 
                                <span class="badge bg-warning text-dark fw-semibold">{{ $sancionado->falta }}</span>
                            </p>
                            <p class="mb-0">
                                <small class="text-muted d-block">Sustento Jurídico:</small> 
                                <span class="text-dark small fw-bold">{{ $sancionado->articulo_txt }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- NUEVA FILA: CRONOLOGÍA PROCESAL Y METADATOS --}}
            <div class="row g-4 mt-2">
                <div class="col-12">
                    <div class="card shadow-sm border">
                        <div class="card-body">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="bi bi-calendar3"></i> Cronología Procesal del Expediente
                            </h6>
                            <div class="row text-center">
                                <div class="col-6 col-md-3 border-end">
                                    <small class="text-muted d-block">Fecha de Resolución</small>
                                    <span class="text-dark fw-bold">{{ $sancionado->f_resolucion }}</span>
                                </div>
                                <div class="col-6 col-md-3 border-end">
                                    <small class="text-muted d-block">Fecha de Notificación</small>
                                    <span class="text-dark fw-bold">{{ $sancionado->f_notificacion }}</span>
                                </div>
                                <div class="col-6 col-md-3 border-end">
                                    <small class="text-muted d-block">Resolución Firme</small>
                                    <span class="text-success fw-bold">{{ $sancionado->f_firme }}</span>
                                </div>
                                <div class="col-6 col-md-3">
                                    <small class="text-muted d-block">ID de Referencia S3</small>
                                    <code class="text-dark small">{{ $sancionado->referencia_s3 }}</code>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection