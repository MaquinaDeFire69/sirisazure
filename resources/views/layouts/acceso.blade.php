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
           'resources/dist/assets/compiled/css/app.css',
           'resources/dist/assets/compiled/css/app-dark.css',
           'resources/dist/assets/static/js/initTheme.js'
          ])

    <!-- AQUÍ SE CARGARÁN LOS ESTILOS DE LA VISTA HIJA -->
    @stack('styles')

</head>
<body>

    @yield('content')

    <!-- AQUÍ SE CARGARÁN LOS SCRIPTS JS DE LA VISTA HIJA -->
    @stack('scripts')
</body>
</html>
