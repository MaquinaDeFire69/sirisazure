@extends('layouts.master')

{{-- Creado por Arturo Rangel --}} 
@section('content')

<div class="page-title p-4">
    {{-- HEADER --}} 
    <div class="row">
        <div class="col-12 col-md-8 order-md-1 order-last">
            <h3>Expediente de la sanción</h3>
        </div>
        <div class="col-12 col-md-4 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('listadosancionados') }}">Sancionados</a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">Reportes</a></li>
                    <li class="breadcrumb-item active">Expediente</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL --}}
    <div class="card border mb-3">
        <div class="card-header text-center fw-bold fs-5">
            Información detallada del expediente de la sanción
        </div>

        <div class="card-body">

            {{-- SECCIÓN: DATOS GENERALES --}}
            <div class="bg-secondary bg-opacity-25 text-dark p-2 mb-3 fw-bold">
                Datos generales del sancionado
                <span class="badge bg-success ms-2">ID BD: {{ $id ?? 'N/A' }}</span>
                <span class="badge bg-primary ms-1">{{ $datosExpediente['tipo'] }}</span>
            </div>

            <div class="row mb-4 px-2">
                <div class="col-12 mb-2">
                    <strong>Expediente:</strong> {{ $datosExpediente['numero'] }}
                </div>
                <div class="col-12 mb-2">
                    <strong>Nombre / Razón Social:</strong> {{ $datosExpediente['nombre'] }}
                </div>
                
                {{-- Ocultar CURP si es Persona Moral --}}
                @if($datosExpediente['tipo'] !== 'Persona Moral')
                    <div class="col-md-4 mb-2">
                        <strong>CURP:</strong> {{ $datosExpediente['curp'] }}
                    </div>
                @endif
                
                <div class="col-md-4 mb-2">
                    <strong>RFC:</strong> {{ $datosExpediente['rfc'] }}
                </div>

                {{-- Mostrar giro comercial si es Persona Moral --}}
                @if($datosExpediente['tipo'] == 'Persona Moral')
                    <div class="col-md-4 mb-2">
                        <strong>Objeto:</strong> {{ $datosExpediente['objeto_social'] }}
                    </div>
                @endif
                
                {{-- Ocultar Sexo si es Persona Moral --}}
                @if($datosExpediente['tipo'] !== 'Persona Moral')
                    <div class="col-md-4 mb-2">
                        <strong>Sexo:</strong> {{ $datosExpediente['sexo'] }}
                    </div>
                @endif
            </div>

            {{-- SECCIÓN: DATOS DEL REPRESENTANTE LEGAL (SOLO PERSONA MORAL) --}}
            @if($datosExpediente['tipo'] === 'Persona Moral')
                <div class="bg-secondary bg-opacity-25 text-dark p-2 mb-3 fw-bold">
                    Datos del representante legal
                </div>

                <div class="row mb-4 px-2">
                    <div class="col-12 mb-2">
                        <strong>Nombre del Representante:</strong> {{ $datosExpediente['rep_nombre'] ?: 'N/A' }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>CURP del Representante:</strong> {{ $datosExpediente['rep_curp'] }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>RFC del Representante:</strong> {{ $datosExpediente['rep_rfc'] }}
                    </div>
                </div>
            @endif

            {{-- SECCIÓN: INFORMACIÓN DE LA SANCIÓN --}}
            <div class="bg-secondary bg-opacity-25 text-dark p-2 mb-3 fw-bold">
                Información de la sanción
            </div>

            <div class="row mb-4 px-2">
                <div class="col-12 mb-2">
                    <strong>Institución que sanciona:</strong> {{ $datosExpediente['institucion'] }}
                </div>
                <div class="col-12 mb-3">
                    <strong>Falta Cometida:</strong> {{ $datosExpediente['falta_cometida'] }}
                </div>

                <div class="col-md-3 mb-3">
                    <strong>Normatividad:</strong> {{ $datosExpediente['normatividad'] }}
                </div>
                <div class="col-md-3 mb-3">
                    <strong>Artículo:</strong> {{ $datosExpediente['articulo'] }}
                </div>
                <div class="col-md-3 mb-3">
                    <strong>Fracción:</strong> {{ $datosExpediente['fraccion'] }}
                </div>
                <div class="col-md-3 mb-3">
                    <strong>Falta:</strong> {{ $datosExpediente['falta'] }}
                </div>

                <div class="col-md-3 mb-3">
                    <strong>Fecha de Resolución:</strong> {{ $datosExpediente['fecha_resolucion'] }}
                </div>
                <div class="col-md-3 mb-3">
                    <strong>Fecha de Notificación:</strong> {{ $datosExpediente['fecha_notificacion'] }}
                </div>
                <div class="col-md-3 mb-3">
                    <strong>Fecha Inicio Inhabilitación:</strong> {{ $datosExpediente['fecha_inicio_inhab'] }}
                </div>
                <div class="col-md-3 mb-3">
                    <strong>Fecha Fin Inhabilitación:</strong> {{ $datosExpediente['fecha_fin_inhab'] }}
                </div>
            </div>

            {{-- SECCIÓN: SANCIONES APLICADAS --}}
            <div class="bg-secondary bg-opacity-25 text-dark p-2 mb-3 fw-bold">
                Sanciones aplicadas:
            </div>

            <div class="row px-4 mb-4">
                <div class="col-12">
                    <ul class="list-group list-group-flush">
                        @forelse($datosExpediente['sanciones'] as $sancion)
                            <li class="list-group-item d-flex align-items-start border-0 px-0 py-1">
                                <i class="bi bi-caret-right-fill text-primary me-2 mt-1" style="font-size: 0.8rem;"></i>
                                <span class="text-dark fw-bold" style="line-height: 1.5;">
                                    {{ $sancion }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted border-0">No hay sanciones registradas.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- BOTONES INFERIORES --}}
            <div class="text-center mt-3 mb-2">
                <a href="{{ route('listadosancionados', request()->except(['id', 'tipo'])) }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Regresar
                </a>
                <a href="{{ route('expedientesancionado.pdf', ['tipo' => $tipo, 'id' => $id]) }}" target="_blank" class="btn btn-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf"></i> Exportar información a PDF
                </a>
            </div>

        </div>
    </div>

</div>
@endsection