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

    <div class="page-heading p-4">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Administración</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('listadousuarios') }}">Usuarios sistemas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Menú</li>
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
                            <h4 class="text-light"><b>Usuario - {{ $usuario->name }}</b></h4>
                            <br />
                        </div>
                    </div>
                    <br />
                    <div class="row text-center">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <h5 class="card-title">Seleccione o deseleccione los módulos y las opciones deseadas</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form name="formulario" id="idformulario" method="post" action="{{ route('registrarmodulos', ['id'=>$usuario->id]) }}">
                    @csrf
                        @foreach ($modulos as  $modulo)
                            <div class="row">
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
                             <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-plus-square"></i>&nbsp;Registrar</button>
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
            title: '¿Está seguro de asignar los módulos y opciones seleccionadas al usuario?',
            text: "¡Verifique que su selección sea la correcta.!",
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