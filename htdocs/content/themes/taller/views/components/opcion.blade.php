{{--
    <x-opcion nombre="vehiculo" valor="carro" icono="car">Carro</x-opcion>
    Una casilla para marcar (radio o checkbox). Al marcarla se "rellena"
    con una X de tinta, como en un formulario de papel.
--}}
@props(['nombre', 'valor', 'tipo' => 'radio', 'icono' => null, 'marcada' => false])

<label {{ $attributes->merge(['class' => 'opcion']) }}>
    <input type="{{ $tipo }}" name="{{ $nombre }}" value="{{ $valor }}" @if($marcada) checked @endif>
    <span class="opcion__casilla" aria-hidden="true"></span>
    @if($icono)<x-icono :nombre="$icono" :tamano="22" />@endif
    <span class="opcion__texto">{{ $slot }}</span>
</label>
