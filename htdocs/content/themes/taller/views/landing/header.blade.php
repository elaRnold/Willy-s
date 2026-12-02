<header class="cabecera">
    <div class="contenedor cabecera__fila">
        <a class="logo" href="{{ home_url('/') }}">🔧 {{ $taller['nombre'] }}</a>
        <nav class="menu">
            <a href="#servicios">Servicios</a>
            <a href="#nosotros">Nosotros</a>
            <a href="#ubicacion">Ubicación</a>
            <x-boton href="#contacto">Contacto</x-boton>
        </nav>
    </div>
</header>
