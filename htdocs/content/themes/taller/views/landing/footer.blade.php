{{-- Pie: el talón "copia del cliente" que se desprende de la orden --}}
<footer class="talon">
    <div class="talon__corte" aria-hidden="true">
        <x-icono nombre="scissors" :tamano="18" />
    </div>
    <div class="talon__fila">
        <p class="talon__marca">{{ $taller['nombre'] }} <span>Copia del cliente</span></p>
        <ul class="talon__datos">
            <li><x-icono nombre="map-pin" :tamano="16" /> {{ $taller['direccion'] }}</li>
            <li><x-icono nombre="phone" :tamano="16" /> <a href="tel:{{ preg_replace('/\s+/', '', $taller['telefono']) }}">{{ $taller['telefono'] }}</a></li>
            <li><x-icono nombre="mail" :tamano="16" /> <a href="mailto:{{ $taller['email'] }}">{{ $taller['email'] }}</a></li>
        </ul>
        <p class="talon__legal">&copy; {{ date('Y') }} {{ $taller['nombre'] }}</p>
    </div>
</footer>
