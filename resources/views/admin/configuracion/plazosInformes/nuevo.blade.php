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
                <div class="col-12 col-md-8 order-md-1 order-last">
                    <h3>Administración</h3>
                    <p class="text-subtitle text-muted">
                        El presente apartado permite el registro del plazo de entrega para los informes quincenales.
                    </p>
                </div>
                <div class="col-12 col-md-4 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Administración</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('configuracion.plazo-informe') }}">Plazos informes</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Registrar plazo</li>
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
                            <h5 class="card-title">Información del plazo</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form name="formulario" id="idformulario" method="post" action="{{ route('registrarplazoinforme') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Ejercicio:</h6>
                                    <input class="form-control" type="number" name="anio_aplicacion" id="anio_aplicacion" value="{{ old('anio_aplicacion') }}" placeholder="Proporcione el ejercicio" required="required" maxlength="4">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Plazo en días:</h6>
                                    <input class="form-control" type="number" name="plazo_dias" id="plazo_dias" value="{{ old('plazo_dias') }}" placeholder="Proporcione plazon en días" required="required" maxlength="2">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Estatus:</h6>
                                    <select class="form-control form-select" id="basicSelect" name="estatus" required="required">
                                        @php
                                        $estatusValorInicial = old('estatus', $estatusDefault ?? null);
                                        @endphp

                                        <option value="" @selected(is_null($estatusValorInicial) || $estatusValorInicial === '')>Seleccionar un estatus</option>
                                        <option value="1" @selected(old('estatus', $estatusDefault ?? null) == '1')>Activo</option>
                                        <option value="0" @selected(old('estatus', $estatusDefault ?? null) == '0')>Inactivo</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <br />
                       <div class="row">
                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12" align="center">
                             <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-plus-square"></i>&nbsp;Registrar plazo</button>
                             <a href="{{ route('configuracion.plazo-informe') }}" class="btn btn-secondary btn-sm"><i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar</a>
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
            title: '¿Está seguro de registar el plazo de entrega para los informes quincenales?',
            text: "¡Verifica que los datos ingresados sean correctos.!",
            icon: 'question',
            theme: 'light', //"dark" modo oscuro, "light" modo normal
            showCancelButton: true,

            //Desactivar estilos predeterminados de sweet alert 2
            buttonsStyling: false,

            //Se presonalizan los botones con las clases de bootstrap 5
            customClass: {
                confirmButton: 'btn btn-primary me-2', // Agregado margen
                cancelButton: 'btn btn-danger'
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
