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
                    <p class="text-subtitle text-muted">El presente apartado permite gestionar el límite del plazo de entrega de los informes quincenales.</p>
                </div>
                <div class="col-12 col-md-4 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Configuración</a></li>
                            <li class="breadcrumb-item active">Plazos informes</li>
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
                            <h5 class="card-title">Listado de plazos</h5>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 align-self-end text-end">
                            <a href="{{ route('nuevoplazoinforme') }}" class="btn btn-success btn-sm"><i class="bi bi-plus-square"></i>&nbsp;Registrar nuevo plazo</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="table1">
                            <thead class="bg-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Ejercicio</th>
                                    <th>Plazo en días</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @php $c=1; @endphp

                                @foreach ($plazos as  $plazo)

                                    @if ($plazo->estatus==1)
                                        @php $estado='Activo'; $badge='bg-success'; $desabilitado=''; @endphp
                                    @else
                                        @php $estado='Inactivo'; $badge='bg-danger'; $desabilitado='disabled'; @endphp
                                    @endif

                                    <tr class="fs-6">
                                        <td align="center"><small>{{ $c }}</small></td>
                                        <td align="center"><small>{{ $plazo->anio_aplicacion }}</small></td>
                                        <td align="center"><small>{{ $plazo->plazo_dias }}</small></td>
                                        <td align="center"><span class="badge {{ $badge }}"><small>{{ $estado }}</small></span></td>
                                        <td>
                                            <a href="{{ route('editarplazoinforme', ['id'=>$plazo->id]) }}" class="btn btn-outline-primary btn-sm {{ $desabilitado }}"><small><i class="bi bi-pencil-square"></i>&nbsp;Actualizar</small></a>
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