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
<div class="page-content px-4">
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Administración</h3>
                    <p class="text-subtitle text-muted">Este apartado fue creado para la administración de los módulos que corresponden al menú del sistema</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Administración</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Módulos del sistema</li>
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
                            <h5 class="card-title">Listado de módulos del sistema</h5>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 align-self-end text-end">
                            <a href="{{ route('nuevomodulo') }}" class="btn btn-success btn-sm"><i class="bi bi-plus-square"></i>&nbsp;Registrar nuevo módulo</a>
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
                                    <th>Tipo</th>
                                    <th>Ámbito</th>
                                    <th>Icono</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @php $c=1; @endphp

                                @foreach ($modulos as  $modulo)

                                    @if( count($modulo->opciones) > 0 )
                                        @php
                                            $totalOpciones=count($modulo->opciones);
                                            $estadoBtnEliminar='disabled';
                                        @endphp
                                    @else
                                        @php
                                            $totalOpciones=0;
                                            $estadoBtnEliminar='';
                                        @endphp
                                    @endif

                                    @if ($modulo->tipo==1)
                                        @php $tipo='Con opciones'; $estadoBtnOpciones=''; @endphp
                                    @elseif($modulo->tipo==2)
                                        @php $tipo='Sin opciones'; $estadoBtnOpciones='disabled'; @endphp
                                    @elseif($modulo->tipo==3)
                                        @php $tipo='Título en menú'; $estadoBtnOpciones='disabled'; @endphp
                                    @endif

                                    @if ($modulo->ambito==1)
                                        @php $ambito='Todos'; @endphp
                                    @elseif($modulo->ambito==2)
                                        @php $ambito='Enlace'; @endphp
                                    @elseif($modulo->ambito==3)
                                        @php $ambito='Administrador'; @endphp
                                    @endif

                                    @if ($modulo->estatus==1)
                                        @php $estado='Activo'; $badge='bg-success'; @endphp
                                    @else
                                        @php $estado='Inactivo'; $badge='bg-danger'; @endphp
                                    @endif

                                    <tr class="fs-6">
                                        <td align="center"><small>{{ $c }}</small></td>
                                        <td align="justify"><small>{{ $modulo->nombre }}</small></td>
                                        <td align="center"><small>{{ $tipo }}</small></td>
                                        <td align="center"><small>{{ $ambito }}</small></td>
                                        <td align="center"><i class="{{ $modulo->icono }}"></i></td>
                                        <td align="center"><span class="badge {{ $badge }}"><small>{{ $estado }}</small></span></td>
                                        <td>

                                            <a href="{{ route('listadoopciones', ['id'=>$modulo->id]) }}" class="btn btn-outline-dark btn-sm {{ $estadoBtnOpciones }}">
                                                <small>
                                                    <i class="bi bi-card-list"></i>&nbsp;Opciones&nbsp;<span class="badge bg-dark">{{ $totalOpciones }}</span>
                                                </small>
                                            </a>

                                            <a href="{{ route('editarmodulo', ['id'=>$modulo->id]) }}" class="btn btn-outline-primary btn-sm"><small><i class="bi bi-pencil-square"></i>&nbsp;Actualizar</small></a>

                                            <form id="delete-form-{{ $modulo->id }}" action="{{ route('eliminarmodulo', ['id'=>$modulo->id]) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                            <button type="button" class="btn btn-outline-danger btn-sm btn-delete {{ $estadoBtnEliminar }}" data-id="{{ $modulo->id }}">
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
                title: '¿Está seguro de eliminar los datos del módulo?',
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