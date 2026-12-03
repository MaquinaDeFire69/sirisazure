@extends('layouts.master')

@section('content')
    @if (Session::has('flash_message'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: '¡ERROR 403!',
                    icon: 'error',
                    theme: 'light', //"dark" modo oscuro, "light" modo normal
                    text: '{{ Session::get('flash_message') }}',

                    //Desactivar estilos predeterminados de sweet alert 2
                    buttonsStyling: false,

                    //Se presonalizan los botones con las clases de bootstrap 5
                    customClass: {
                    confirmButton: 'btn btn-outline-danger'
                    },

                    //Se egregan los iconos al texto del botón
                    confirmButtonText: '<i class="bi bi-check-circle-fill"></i>&nbsp;Aceptar'
                });
            });
        </script>
    @endif

    <div class="page-content p-4">
        <section class="section">
            <div class="card">
                <div class="card-body text-center">
                    <h2>¡Bienvenid@!</h2>
                </div>
            </div>
        </section>
    </div>
@endsection
