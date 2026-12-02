{{--
    <x-boton href="#orden">Pedir cotización</x-boton>
    <x-boton variante="secundario" icono="phone" href="tel:...">Llamar</x-boton>
    <x-boton tipo="submit">Enviar</x-boton>   (sin href se dibuja un <button>)

    Variantes: primario (tinta azul), secundario (borde impreso), enlace.
--}}
@props(['href' => null, 'variante' => 'primario', 'icono' => null, 'tipo' => 'button'])

@php($clases = 'boton boton--'.$variante)

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $clases]) }}>
        @if($icono)<x-icono :nombre="$icono" :tamano="18" />@endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="{{ $tipo }}" {{ $attributes->merge(['class' => $clases]) }}>
        @if($icono)<x-icono :nombre="$icono" :tamano="18" />@endif
        <span>{{ $slot }}</span>
    </button>
@endif
