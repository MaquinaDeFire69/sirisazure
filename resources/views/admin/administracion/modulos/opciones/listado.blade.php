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
                    confirmButton: 'btn btn-primary'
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
                    <p class="text-subtitle text-muted">Este apartado fue creado para la administración de las opciones de un módulo del sistema.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('listadomodulos') }}">Administración</a></li>
                            <li class="breadcrumb-item"><a href="#">Módulos</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Opciones</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="row ">
                        <h5 class="card-title"><p class="text-subtitle text-muted text-center"><i class="bi bi-exclamation-circle"></i> Revisando módulo "{{ $modulo->nombre }}"</p></h5>
                    </div>
                    <div class="row">                        
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 align-self-start">
                            <h5 class="card-title">Listado de opciones asignadas al módulo</h5>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 align-self-end text-end">
                            <a href="{{ route('listadomodulos') }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-arrow-left"></i>&nbsp;Regresar
                            </a>
                            <a href="{{ route('nuevaopcion', ['id'=>$id]) }}" class="btn btn-success btn-sm">
                                <i class="bi bi-plus-square"></i>&nbsp;Registrar nueva opción
                            </a>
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
                                    <th>Ámbito</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @php $c=1; @endphp

                                @foreach ($opciones as  $opcion)

                                    @if ($opcion->ambito==1)
                                        @php $ambito='Todos'; @endphp
                                    @elseif ($opcion->ambito==2)
                                        @php $ambito='Enlace'; @endphp
                                    @elseif ($opcion->ambito==3)
                                        @php $ambito='Administrador'; @endphp
                                    @endif

                                    @if ($opcion->estatus==1)
                                        @php $estado='Activo'; $badge='bg-success'; @endphp
                                    @else
                                        @php $estado='Inactivo'; $badge='bg-danger'; @endphp
                                    @endif

                                    <tr class="fs-6">
                                        <td><small>{{ $c }}</small></td>
                                        <td><small>{{ $opcion->nombre }}</small></td>
                                        <td><small>{{ $ambito }}</small></td>
                                        <td><span class="badge {{ $badge }}"><small>{{ $estado }}</small></span></td>
                                        <td>

                                            <a href="{{ route('editaropcion', ['id'=>$opcion->id]) }}" class="btn btn-outline-primary btn-sm">
                                                <small><i class="bi bi-pencil-square"></i>&nbsp;Actualizar</small>
                                            </a>

                                            <form id="delete-form-{{ $opcion->id }}" action="{{ route('eliminaropcion', ['id'=>$opcion->id]) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                            <button type="button" class="btn btn-outline-danger btn-sm btn-delete" data-id="{{ $opcion->id }}">
                                                <small><i class="bi bi-trash3"></i>&nbsp;Eliminar</small>
                                            </button>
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
    document.addEventListener('DOMContentLoaded', function () {
        // Usamos document en lugar de $ para mayor compatibilidad
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();

            // Obtener el formulario asociado
            //const form = $(this).closest('form');
            // Si el form está fuera, mejor usar:
            const form = $('#delete-form-' + $(this).data('id'));

            Swal.fire({
                title: '¿Está seguro de eliminar los datos de la opción?',
                text: "¡La acción no podrá ser revertida!",
                icon: 'warning',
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
                confirmButtonText: '<i class="bi bi-trash3"></i>&nbsp;Sí, Eliminar',
                cancelButtonText: '<i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar',

            }).then((result) => {
                if (result.isConfirmed) {
                    // Enviar el formulario si el usuario confirma
                    //$(this).closest('form').submit();
                    form.submit();
                }
            });
        });
    });
</script>
@endpush