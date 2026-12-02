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
    <meta name="theme-color" content="#2a2e33">
    <link rel="preload" href="{{ app('wp.theme')->getUrl('dist/fonts/archivo-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    @head
</head>
<body @php(body_class())>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    @include('landing.header')

    <main id="contenido">
        @yield('content')
    </main>

    @include('landing.footer')

@footer
</body>
</html>
