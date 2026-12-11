<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('descripcion', 'Café del Estrecho: cafetería de especialidad y obrador en Algeciras.')">
    <title>@yield('titulo') | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('partials.header')

    <main>
        @yield('contenido')
    </main>

    @include('partials.footer')
</body>
</html>
