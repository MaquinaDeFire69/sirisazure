<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <!-- Codificación de caracteres  -->
    <meta charset="utf-8">
    <!-- Manejo de la responsividad de bootstrap 5 -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Nombre de la aplicación puesta por variable laravel -->
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Icono Favicon que acompaña al nombre del sistema  -->
    <link rel="icon" href="{{ asset('/favicon.png') }}" type="image/x-icon"/>
    <!-- Fuente o tipo de letra -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts y estilos importados con VITE -->
    @vite([
           'resources/css/app.scss',
           'resources/js/app.js',
           'resources/css/estilos.css',
           'resources/css/my.css',
           'resources/dist/assets/extensions/jquery/jquery.min.js',
           'resources/dist/assets/compiled/css/app.css',
           'resources/dist/assets/compiled/js/app.js',
           'resources/dist/assets/compiled/css/app-dark.css',
           'resources/dist/assets/static/js/components/dark.js',
           'resources/dist/assets/compiled/css/iconly.css',
           'resources/dist/assets/static/js/initTheme.js',
           'resources/dist/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js',
           'resources/dist/assets/extensions/choices.js/public/assets/styles/choices.css',
           'resources/dist/assets/extensions/choices.js/public/assets/scripts/choices.js',
           'resources/dist/assets/static/js/pages/form-element-select.js'
          ])

    <!-- AQUÍ SE CARGARÁN LAS RUTAS A LOS RECURSOS NECESARIOS PARA VITE -->
    @stack('recursosVite')

</head>
<body>
    <div id="app">
        <div id="sidebar">
            @include('partials.sidebarMenu')
        </div>

        <div id="main" class='layout-navbar navbar-fixed'>
            @include('partials.header')

            @yield('content')

            @include('partials.footer')

        </div>
    </div>

    <!-- AQUÍ SE CARGARÁN LOS SCRIPTS JS DE LA VISTA HIJA -->
    @stack('scripts')

    <!-- AQUÍ SE CARGARÁN LOS ESTILOS DE LA VISTA HIJA -->
    @stack('styles')
</body>
<script type="module">
document.addEventListener('DOMContentLoaded', function () {
    window.table = new DataTable('#table1', {
        responsive: true,
        language: {
            "processing": "Procesando...",
            "lengthMenu": "Mostrar _MENU_ registros",
            "zeroRecords": "No se encontraron resultados",
            "emptyTable": "Ningún dato disponible en esta tabla",
            "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
            "infoFiltered": "(filtrado de un total de _MAX_ registros)",
            "search": "Buscar:",
            "paginate": {
                "first": "Primero",
                "last": "Último",
                "next": "Siguiente",
                "previous": "Anterior"
            },
            "aria": {
                "sortAscending": ": Activar para ordenar la columna de manera ascendente",
                "sortDescending": ": Activar para ordenar la columna de manera descendente"
            }
        }
    });
});
</script>
</html>

