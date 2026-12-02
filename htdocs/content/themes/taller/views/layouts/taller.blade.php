{{--
    Layout principal del sitio del taller.
    Las páginas lo usan con @extends('layouts.taller') y rellenan @section('content').
    @head y @footer son directivas de Themosis: ejecutan wp_head() y wp_footer(),
    que es donde WordPress imprime los CSS/JS registrados.
--}}
<!doctype html>
<html {!! get_language_attributes() !!}>
<head>
    <meta charset="{{ get_bloginfo('charset') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @head
</head>
<body @php(body_class())>

    @include('landing.header')

    <main id="contenido">
        @yield('content')
    </main>

    @include('landing.footer')

@footer
</body>
</html>
