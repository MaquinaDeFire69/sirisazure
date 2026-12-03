@extends('layouts.master')

@section('content')
<div class="page-title p-4">
    <div class="row">
        <div class="col-12 col-md-8">
            <h3>Panel informativo</h3>
            <p class="text-subtitle text-muted">Resumen de la situación actual de los informes quincenales.</p>
        </div>
    </div>
</div>

<div class="page-content px-4">
    <section class="section">
        <div class="row mt-4">
            <div class="col-12 col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-start border-info border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">                        
                        <h3 class="display-6 fw-bold text-primary mb-3">Informe quincenal vigente</h3>
                        <h5 class="display-7 fw-bold mb-2 text-warning">
                            <i class="bi bi-exclamation-triangle"></i> Periodo a informar: {{ $periodoVigente }}
                        </h5>
                        <h5 class="display-7 fw-bold mb-0">
                            <span class="fw-bold text-success"><i class="bi bi-check-circle"></i> Fecha vencimiento:</span>
                            <span class="fw-bold text-secondary">{{ $fechaVencimiento }}</span>
                        </h5>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-start border-warning border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <p class="card-text fw-bold text-dark mb-2">Informes no reportados</p>
                        <h1 class="display-3 fw-bold text-danger mb-0">{{ $informesNoReportados }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="card">
            <div class="card-header"><h5 class="card-title">Reportes de informes quincenales</h5></div>
            <div class="card-body">
                <div class="table-responsive">
                    {{-- ID table1 para que DataTables lo detecte --}}
                    <table class="table" id="table1">
                        <thead class="bg-light">
                            <tr>
                                <th>Informe quincenal</th>
                                <th>Estatus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($periodos as $periodo)
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark">{{ $periodo->descripcion }}</span><br>
                                    <span class="text-muted">Fecha de envío: {{ $periodo->fecha_envio_real }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">Estado de cumplimiento</span><br>
                                    <span class="badge bg-{{ $periodo->estatus_color }}">{{ $periodo->estatus_texto }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center">No existen periodos registrados.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection