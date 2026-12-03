@extends('layouts.master')

@section('content')
    <!-- INICIO Mensaje sweetalert2, cuando el controlador retorna mensaje de operaciones realizadas exitosamente (success) -->
    @if (Session::has('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: '¡Operación exitosa!',
                    icon: 'success',
                    theme: 'light', //"dark" modo oscuro, "light" modo normal
                    text: '{{ Session::get('success') }}',

                    //Desactivar estilos predeterminados de sweet alert 2
                    buttonsStyling: false,

                    //Se presonalizan los botones con las clases de bootstrap 5
                    customClass: {
                    confirmButton: 'btn btn-outline-info'
                    },

                    //Se egregan los iconos al texto del botón
                    confirmButtonText: '<i class="bi bi-check-circle-fill"></i>&nbsp;Aceptar'
                });
            });
        </script>
    @endif
    <!-- FIN Mensaje sweetalert2, cuando el controlador retorna mensaje de operaciones realizadas exitosamente (success) -->

        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Configuración</h3>
                    <p class="text-subtitle text-muted">
                        El presente apartado permite gestionar los módulos que serán asignados a los diferentes usuarios.
                    </p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Configuración</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('listadousersenlaces') }}">Usuarios enlaces</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Módulos sistema</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-6 col-sm-6 rounded border border-2 border-secondary bg-secondary">
                            <h4 class="text-light"><b>Usuario: </b>{{ $usuario->name }}</h4>
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <h5 class="card-title">Seleccionar los módulos para el usuario</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form name="formulario" id="idformulario" method="post" action="{{ route('registrarmodulosenlace', ['id'=>$usuario->id]) }}">
                    @csrf
                        @foreach ($modulos as  $modulo)
                            <div class="row mb-3">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="card">
                                        <div class="card-header border border-secondary bg-secondary text-white">
                                            <div class="form-check">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="checkModulos[]" value="{{ $modulo->id }}" class="form-check-input form-check-dark" @checked(in_array($modulo->id, old('checkModulos', $usuario->modulos->pluck('id')->toArray())))>
                                                    <label class="form-check-label">&nbsp;<b>{{ $modulo->nombre }}</b></label>
                                                </div>
                                            </div>
                                        </div>

                                        @foreach ($modulo->opciones as $opcion)
                                            <div class="card-body border border-secondary">
                                                <div class="form-check">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="checkOpciones[]" value="{{ $opcion->id }}" class="form-check-input form-check-info" @checked(in_array($opcion->id, old('checkOpciones', $usuario->opciones->pluck('id')->toArray())))>
                                                        <label class="form-check-label">&nbsp;<b>{{ $opcion->nombre }}</b></label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        @endforeach
                       <div class="row">
                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12" align="center">
                             <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-plus-square"></i>&nbsp;Registrar permisos</button>
                             <a href="{{ route('listadousersenlaces') }}" class="btn btn-secondary btn-sm"><i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar</a>
                          </div>
                       </div>
                    </form>
                </div>
            </div>
        </section>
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
            title: '¿Está seguro de asignar permiso de acceso a los módulos y opciones seleccionadas para el usuario enlace?',
            text: "¡Verifique que su selección de módulos y opciones sea la correcta.!",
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