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

    <!-- INICIO Mensaje sweetalert2, cuando el controlador retorna mensaje informativo (info) -->
    @if (Session::has('info'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: '¡Información Importante!',
                    icon: 'info',
                    theme: 'light', //"dark" modo oscuro, "light" modo normal
                    text: '{{ Session::get('info') }}',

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
    <!-- FIN Mensaje sweetalert2, cuando el controlador retorna mensaje informativo (info) -->

    <!-- INICIO Mensaje sweetalert2, cuando el controlador retorna mensaje de precaución de operaciones (warning) -->
    @if (Session::has('warning'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: '¡Precaución, verifique la operación o proceso!',
                    icon: 'warning',
                    theme: 'light', //"dark" modo oscuro, "light" modo normal
                    text: '{{ Session::get('warning') }}',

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
    <!-- FIN Mensaje sweetalert2, cuando el controlador retorna mensaje de precaución de operaciones (warning) -->

    <!-- INICIO Mensaje sweetalert2, cuando el controlador retorna mensaje de error de operaciones (error) -->
    @if (Session::has('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: '¡Error de operación!',
                    icon: 'error',
                    theme: 'light', //"dark" modo oscuro, "light" modo normal
                    text: '{{ Session::get('error') }}',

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
    <!-- FIN Mensaje sweetalert2, cuando el controlador retorna mensaje de error de operaciones (error) -->

    <div class="page-content p-4">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-8 order-md-1 order-last">
                    <h3>Configuración</h3>
                    <p class="text-subtitle text-muted">Este apartado gestiona la administración de los usuarios enlaces de los entes públicos proveedores de información que insumen información en la Herramienta de Captura del Sistema 3 "SHCS3".</p>
                </div>
                <div class="col-12 col-md-4 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Configuración</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Usuarios enlaces</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 align-self-start">
                            <h5 class="card-title">Listado de usuarios enlaces de SHCS3</h5>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 align-self-end text-end">
                            <button type="button" data-url="{{ route('importaruserenlace') }}" id="btn-importar-apis3" class="btn btn-success btn-sm">
                                <i class="bi bi-database-add"></i>&nbsp;Importar usuarios enlaces
                            </button>
                            <button type="button" data-url="{{ route('validaruserenlace') }}" id="btn-validar-apis3" class="btn btn-warning btn-sm">
                                <i class="bi bi-check2-square"></i>&nbsp;Validar usuarios enlaces
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="table1">
                            <thead class="bg-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Nombre</th>
                                    <th>Ente público proveedores de información</th>
                                    <th>Correo electrónico</th>
                                    <th>Perfil</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @php $c=1; @endphp

                                @foreach ($usuarios as  $usuario)

                                    @if ($usuario->subtipo==1)
                                        @php $subtipo='Faltas Graves'; @endphp
                                    @elseif ($usuario->subtipo==2)
                                        @php $subtipo='Faltas No Graves'; @endphp
                                    @endif

                                    @if ($usuario->estatus==1)
                                        @php $estado='Activo'; $badge='bg-success'; @endphp
                                    @else
                                        @php $estado='Inactivo'; $badge='bg-danger'; @endphp
                                    @endif

                                    <tr class="fs-6">
                                        <td><small>{{ $c }}</small></td>
                                        <td><small>{{ $usuario->name }}</small></td>
                                        <td><small>{{ $usuario->institucion->nombre }}</small></td>
                                        <td><small>{{ $usuario->email }}</small></td>
                                        <td><small>{{ $subtipo }}</small></td>
                                        <td><span class="badge {{ $badge }}"><small>{{ $estado }}</small></span></td>
                                        <td>

                                            <a href="{{ route('mostrarmodulosenlace', ['id'=>$usuario->id]) }}" class="btn btn-outline-danger btn-sm"><small><i class="bi bi-person-lines-fill"></i>&nbsp;Permisos</small></a>
                                            <a href="{{ route('editaruserenlace', ['id'=>$usuario->id]) }}" class="btn btn-outline-primary btn-sm"><small><i class="bi bi-pencil-square"></i>&nbsp;Actualizar</small></a>

                                        </td>
                                    </tr>

                                   @php $c++; @endphp

                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('btn-importar-apis3').addEventListener('click', function(event) {
        //Detenemos el comportamiento por default que tiene el vínculo al hacer click en el enlace.
        event.preventDefault();

        //Obtenemos la ruta al metodo del controlador guardado en el atributo data-url
        const urlDestino = this.getAttribute('data-url');

        //Abrimos la ventana de la alerta de SweetAlert2
        Swal.fire({
            title: '¿Desea realizar la importación de usuarios?',
            text: "Esta acción procesará los nuevos registros.",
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
            //Si el usuario hace clic en "Sí"
            if (result.isConfirmed) {
                // Mostrar una alerta de "Procesando importación" mientras se realiza el proceso en el controlador
                Swal.fire({
                    title: 'Procesando la validación de usuarios...',
                    text: 'Por favor espere un momento.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                //Redireccionar a la ruta del controlador
                window.location.href = urlDestino;
            }
        });
    });

    document.getElementById('btn-validar-apis3').addEventListener('click', function(event) {
        //Detenemos el comportamiento por default que tiene el vínculo al hacer click en el enlace.
        event.preventDefault();

        //Obtenemos la ruta al metodo del controlador guardado en el atributo data-url
        const urlDestino = this.getAttribute('data-url');

        //Abrimos la ventana de la alerta de SweetAlert2
        Swal.fire({
            title: '¿Desea realizar la validación de usuarios?',
            text: "Esta acción procesará los nuevos registros.",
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
            //Si el usuario hace clic en "Sí"
            if (result.isConfirmed) {
                // Mostrar una alerta de "Procesando validación" mientras se realiza el proceso en el controlador
                Swal.fire({
                    title: 'Procesando la validación de usuarios...',
                    text: 'Por favor espere un momento.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                //Redireccionar a la ruta del controlador
                window.location.href = urlDestino;
            }
        });
    });
</script>
@endpush