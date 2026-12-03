@extends('layouts.master')

@section('content')
    <!-- INICIO Mensaje sweetalert2, cuando el controlador retorna advertencia de la validación de datos del request -->
    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: '¡Advertencia: error en la validación de datos!',
                    icon: 'warning',
                    theme: 'light', //"dark" modo oscuro, "light" modo normal
                    html:
                          `<ul style="text-align: left; display: inline-block;">
                           @foreach ($errors->all() as $error)
                               <li>{{ $error }}</li>
                           @endforeach
                           </ul>`,
                    confirmButtonText: 'Aceptar'
                });
            });
        </script>
    @endif
    <!-- FIN Mensaje sweetalert2, cuando el controlador retorna advertencia de la validación de datos del request -->

    <div class="page-heading p-4">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Administración</h3>
                    <p class="text-subtitle text-muted">
                        El presente apartado permite la actualización de la información de un periodo quincenal.
                    </p>
                </div>
                <br />
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Administración</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('configuracion.periodo-informe') }}">Periodos informes</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Actualizar periodo</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 align-self-start">
                            <h5 class="card-title">Información del periodo</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border border-secondary bg-secondary text-white">
                                    {{ $periodo->descripcion }}
                                </div>
                                <div class="card-body border border-secondary">
                                    <div class="row">
                                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4"><label><b>Fecha inicio del periodo:</b>&nbsp;{{ $periodo->fecha_inicial }}</label></div>
                                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4"><label><b>Fecha fin del periodo:</b>&nbsp;{{ $periodo->fecha_final }}</label></div>
                                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4"><label><b>Fecha inicio del reporte:</b>&nbsp;{{ $periodo->fecha_reporte_inicial }}</label></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form name="formulario" id="idformulario" method="post" action="{{ route('actualizarperiodoinforme', ['id'=>$periodo->id]) }}">
                        @method('PUT')
                        @csrf

                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><b><span class="required color_rojo">*</span>Fecha de finalización del reporte:</b></label>
                                    <input class="form-control" type="date" name="fecha_reporte_final" id="fecha_reporte_final" value="{{ $periodo->fecha_reporte_final }}" placeholder="Proporcione finalización del reporte" required="required">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><b><span class="required color_rojo">*</span>Estatus:</b></label>
                                    <select class="form-control form-select" id="basicSelect" name="estatus" required="required">
                                        <option value="" selected>SELECCIONE EL ESTATUS...</option>
                                        <option value="1" @selected(isset($periodo->estatus) && $periodo->estatus==1)>ACTIVO</option>
                                        <option value="0" @selected(isset($periodo->estatus) && $periodo->estatus==0)>INACTIVO</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <br />
                       <div class="row">
                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12" align="center">
                             <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i>&nbsp;Actualizar</button>
                             <a href="{{ route('configuracion.periodo-informe') }}" class="btn btn-secondary btn-sm"><i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar</a>
                          </div>
                       </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formulario = document.getElementById('idformulario');

        formulario.addEventListener('submit', function (e) {
        //Detenemos el submit del botón registrar para preguntar si esta seguro de registrar los datos.
        e.preventDefault();

        //Realizamos la pregunta
        Swal.fire({
            title: '¿Está seguro de actualizar la información del periodo quincenal?',
            text: "¡Verifica que los datos ingresados sean correctos.!",
            icon: 'question',
            theme: 'light', //"dark" modo oscuro, "light" modo normal
            showCancelButton: true,

            //Desactivar estilos predeterminados de sweet alert 2
            buttonsStyling: false,

            //Se presonalizan los botones con las clases de bootstrap 5
            customClass: {
                confirmButton: 'btn btn-outline-info me-2', // Agregado margen
                cancelButton: 'btn btn-secondary'
            },

            //Se egregan los iconos al texto del botón
            confirmButtonText: '<i class="bi bi-check-circle-fill"></i>&nbsp;Sí, Aceptar',
            cancelButtonText: '<i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar',

        }).then((result) => {
            //Si el usuario confirma, enviar el formulario
            if (result.isConfirmed) {
                formulario.submit();
            }
        });
    });
});
</script>
@endpush
