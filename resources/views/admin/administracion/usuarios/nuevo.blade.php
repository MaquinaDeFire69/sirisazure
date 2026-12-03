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
                        El presente apartado permite registrar un nuevo usuario administrador.
                    </p>
                </div>
                <div class="col-12 col-md-4 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Administración</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('listadousuarios') }}">Usuarios sistema</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Registrar usuario</li>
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
                            <h5 class="card-title">Información del usuario</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form name="formulario" id="idformulario" method="post" action="{{ route('registrarusuario') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Nombre completo del usuario:</h6>
                                    <input class="form-control" type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Proporcione el nombre completo del usuario" required="required" maxlength="255">
                                </div>
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Correo electrónico:</h6>
                                    <input class="form-control" type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Proporcione el correo electrónico" required="required" maxlength="255">
                                    <p><small class="text-muted">El correo electrónico es un dato de acceso al sistema</small></p>
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Contraseña:</h6>
                                    <input class="form-control" type="password" name="password" id="password" value="{{ old('password') }}" placeholder="Proporcione la contraseña" required="required" minlength="8" maxlength="255">
                                    <p><small class="text-muted">La contraseña es un dato de acceso al sistema</small></p>
                                </div>
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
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
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">&nbsp;</div>
                        </div>
                       <br />
                       <div class="row">
                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12" align="center">
                             <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-plus-square"></i>&nbsp;Registrar usuario</button>
                             <a href="{{ route('listadousuarios') }}" class="btn btn-secondary btn-sm"><i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar</a>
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
            title: '¿Está seguro de registar los datos del usuario?',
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
