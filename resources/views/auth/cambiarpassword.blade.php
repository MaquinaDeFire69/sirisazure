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
<div class="page-heading">
    <div class="page-title p-4">
        <div class="row">
            <div class="col-12 col-md-8 order-md-1 order-last">
                <h3>Mi cuenta</h3>
                <p class="text-subtitle text-muted">                    
                    En el presente apartado podrá realizar la acción de modificar la contraseña de la cuenta asignada.
                </p>
            </div>
            <div class="col-12 col-md-4 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active">Mi cuenta</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="page-content px-4">
        <section id="basic-vertical-layouts">
            <div class="row match-height">
                <div class="col-md-6 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Proporcione la información solicitada</h4>
                        </div>                        
                        <div class="card-content">
                            <div class="card-body">                                
                                <form class="form" action="{{ route('actualizarpassworduser') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-body">
                                        <div class="row">

                                            <div class="col-12 form-group mb-3">
                                                <label for="password" class="form-label"> <span class="text-danger">*</span>Nueva contraseña</label>
                                                <input type="password" id="password" class="form-control" name="password" placeholder="Ingrese la nueva contraseña" minlength="8" maxlength="255" required>
                                            </div>

                                            <div class="col-12 form-group mb-3">
                                                <label for="password_confirmation" class="form-label"> <span class="text-danger">*</span>Confirmar contraseña</label>
                                                <input type="password" id="password_confirmation" class="form-control" name="password_confirmation" placeholder="Confirme la nueva contraseña" minlength="8" maxlength="255" required>
                                            </div>

                                            <div class="col-12 d-flex justify-content-center mt-4">
                                                <button type="submit" class="btn btn-primary me-2 mb-1 btn-sm"><i class="bi bi-pencil-square"></i>&nbsp;Actualizar contraseña</button>

                                                @if(auth()->user()->tipo===1)
                                                    <a href="{{ route('panel-informativo') }}" class="btn btn-secondary mb-1 btn-sm"><i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar</a>
                                                @elseif(auth()->user()->tipo===2)
                                                    <a href="{{ route('enlace.panel-informativo') }}" class="btn btn-secondary mb-1 btn-sm"><i class="bi bi-x-circle-fill"></i>&nbsp;Cancelar</a>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>    
@endsection