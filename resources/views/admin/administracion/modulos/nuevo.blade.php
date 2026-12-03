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

<div class="page-title p-4">
    <div class="row">
        <div class="col-12 col-md-8 order-md-1 order-last">
            <h3>Administración</h3>
            <p class="text-subtitle text-muted">
                El presente apartado permite registrar módulos al sistema.
            </p>
        </div>
        <div class="col-12 col-md-4 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Administración</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('listadomodulos') }}">Módulos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Registrar módulo</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
    
    <div class="page-content p-4">

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 align-self-start">
                            <h5 class="card-title">Registrar información del módulo</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form name="formulario" id="idformulario" method="post" action="{{ route('registrarmodulo') }}">
                        @csrf
                        <div class="row">
                            <div class="col-xl-8 col-lg-8 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Nombre módulo:</h6>
                                    <input class="form-control" type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" placeholder="Proporcione el nombre del módulo" required="required" maxlength="25">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Orden:</h6>
                                    <input class="form-control" type="text" name="orden" id="orden" value="{{ old('orden') }}" placeholder="Proporcione el orden" required="required">
                                </div>
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Vínculo o ruta del módulo:</h6>
                                    <input class="form-control" type="text" name="vinculo" id="vinculo" value="{{ old('vinculo') }}" placeholder="Proporcione el vínculo o ruta que abrirá el módulo" maxlength="255">
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Icono:</h6>
                                    <input class="form-control" type="text" name="icono" id="icono" value="{{ old('icono') }}" placeholder="Proporcione el icono" required="required" maxlength="100">
                                    <p><small class="text-muted">Proporcione solo la parte subrayada y en negritas, Ej.&nbsp;&lt;i class="<b><u>bi bi-android2</u></b>"&gt;&lt;/i&gt;</small></p>
                                </div>
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="col-xl66 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Tipo de módulo:</h6>
                                    <select class="form-control form-select" id="basicSelect" name="tipo" required="required">
                                        @php
                                        $tipoValorInicial = old('tipo', $tipoDefault ?? null);
                                        @endphp

                                        <option value="" @selected(is_null($tipoValorInicial) || $tipoValorInicial === '')>Seleccione el tipo de módulo</option>
                                        <option value="1" @selected(old('tipo', $tipoDefault ?? null) == '1')>Con opciones</option>
                                        <option value="2" @selected(old('tipo', $tipoDefault ?? null) == '2')>Sin opciones</option>
                                        <option value="2" @selected(old('tipo', $tipoDefault ?? null) == '3')>Título en menú</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Ámbito del módulo:</h6>                                    
                                    <select class="form-control form-select" id="basicSelect" name="ambito" required="required">
                                        @php
                                        $ambitoValorInicial = old('ambito', $ambitoDefault ?? null);
                                        @endphp

                                        <option value="" @selected(is_null($ambitoValorInicial) || $ambitoValorInicial === '')>Seleccione el ámbito</option>
                                        <option value="1" @selected(old('ambito', $ambitoDefault ?? null) == '1')>Todos</option>
                                        <option value="2" @selected(old('ambito', $ambitoDefault ?? null) == '2')>Enlace</option>
                                        <option value="3" @selected(old('ambito', $ambitoDefault ?? null) == '3')>Administrador</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Permiso del módulo:</h6>
                                    <input class="form-control" type="text" name="permiso" id="permiso" value="{{ old('permiso') }}" placeholder="Proporcione el permiso para acceso al módulo" maxlength="255">
                                    <p><small class="text-muted">El permiso corresponde a una cadena, Ej.&nbsp;<b><u>gestionar.usuarios.sistema.administrador</u></b></small></p>
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <h6><span class="text-danger">*</span>Estatus:</h6>
                                    <select class="form-control form-select" id="basicSelect" name="estatus" required="required">
                                        @php
                                        $estatusValorInicial = old('estatus', $estatusDefault ?? null);
                                        @endphp

                                        <option value="" @selected(is_null($estatusValorInicial) || $estatusValorInicial === '')>Seleccione el estatus</option>
                                        <option value="1" @selected(old('estatus', $estatusDefault ?? null) == '1')>Activo</option>
                                        <option value="0" @selected(old('estatus', $estatusDefault ?? null) == '0')>Inactivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                       <br />
                       <div class="row">
                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12" align="center">
                             <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-plus-square"></i>&nbsp;Registrar módulo</button>
                             <a href="{{ route('listadomodulos') }}" class="btn btn-secondary btn-sm"><i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar</a>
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
            title: '¿Está seguro de registar los datos del módulo?',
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