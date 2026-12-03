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
                        El presente apartado permite registrar módulos al sistema.
                    </p>                    
                </div>
                <div class="col-12 col-md-4 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Administración</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('listadomodulos') }}">Menú sistema</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('listadoopciones', ['id'=>$id]) }}">Opciones</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Registrar opción</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="row text-center">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 rounded border border-2 border-secondary bg-secondary">
                            <br />
                            <h4 class="text-light"><b>Módulo - {{ $modulo->nombre }}</b></h4>
                            <br />
                        </div>
                    </div>
                    <br />
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 align-self-start">
                            <h5 class="card-title">Registrar opción</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form name="formulario" id="idformulario" method="post" action="{{ route('registraropcion', ['id'=>$id]) }}">
                        @csrf
                        <div class="row">
                            <div class="col-xl-8 col-lg-8 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><b><span class="required color_rojo">*</span>Nombre opción:</b></label>
                                    <input class="form-control" type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" placeholder="Proporcione el nombre de la opción" required="required" maxlength="50">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><b><span class="required color_rojo">*</span>Orden:</b></label>
                                    <input class="form-control" type="text" name="orden" id="orden" value="{{ old('orden') }}" placeholder="Proporcione el orden" required="required">
                                </div>
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><b><span class="required color_rojo">*</span>Vínculo o Ruta de la opción:</b></label>
                                    <input class="form-control" type="text" name="vinculo" id="vinculo" value="{{ old('vinculo') }}" placeholder="Proporcione el vínculo o ruta que abrirá el módulo" required="required" maxlength="255">
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><b><span class="required color_rojo">*</span>Permiso de la opción:</b></label>
                                    <input class="form-control" type="text" name="permiso" id="permiso" value="{{ old('permiso') }}" placeholder="Proporcione el permiso para acceso a la opción" required="required" maxlength="255">
                                    <p><small class="text-muted">El permiso corresponde a una cadena, Ej.&nbsp;<b><u>ver.sancionados.enlace</u></b></small></p>
                                </div>
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><b><span class="required color_rojo">*</span>Ámbito de la opción:</b></label>
                                    <select class="form-control form-select" id="basicSelect" name="ambito" required="required">
                                        @php
                                        $ambitoValorInicial = old('ambito', $ambitoDefault ?? null);
                                        @endphp

                                        <option value="" @selected(is_null($ambitoValorInicial) || $ambitoValorInicial === '')>SELECCIONE EL ÁMBITO...</option>
                                        <option value="1" @selected(old('ambito', $ambitoDefault ?? null) == '1')>TODOS</option>
                                        <option value="2" @selected(old('ambito', $ambitoDefault ?? null) == '2')>ENLACE</option>
                                        <option value="3" @selected(old('ambito', $ambitoDefault ?? null) == '3')>ADMINISTRADOR</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><b><span class="required color_rojo">*</span>Estatus:</b></label>
                                    <select class="form-control form-select" id="basicSelect" name="estatus" required="required">
                                        @php
                                        $estatusValorInicial = old('estatus', $estatusDefault ?? null);
                                        @endphp

                                        <option value="" @selected(is_null($estatusValorInicial) || $estatusValorInicial === '')>SELECCIONE EL ESTATUS...</option>
                                        <option value="1" @selected(old('estatus', $estatusDefault ?? null) == '1')>ACTIVO</option>
                                        <option value="0" @selected(old('estatus', $estatusDefault ?? null) == '0')>INACTIVO</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                       <br />
                       <div class="row">
                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12" align="center">
                             <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-plus-square"></i>&nbsp;Registrar opción</button>
                             <a href="{{ route('listadoopciones',['id'=>$id]) }}" class="btn btn-secondary btn-sm"><i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar</a>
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
            title: '¿Está seguro de registar los datos de la opción?',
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