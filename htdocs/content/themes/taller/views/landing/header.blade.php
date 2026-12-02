{{-- Membrete: como el encabezado impreso de una orden de taller --}}
<header class="membrete">
    <div class="membrete__fila">
        <a class="membrete__marca" href="{{ home_url('/') }}">
            <x-icono nombre="wrench" :tamano="22" />
            <span>{{ $taller['nombre'] }}</span>
        </a>

        <nav class="membrete__menu" aria-label="Principal">
            <a href="{{ home_url('/#trabajos') }}">Trabajos</a>
            <a href="{{ home_url('/#observaciones') }}">Cómo trabajamos</a>
            <a href="{{ home_url('/#recepcion') }}">Ubicación</a>
        </nav>

        <x-boton :href="home_url('/#orden')" icono="clipboard-pen" class="membrete__accion">Cotizar</x-boton>
    </div>
</header>
