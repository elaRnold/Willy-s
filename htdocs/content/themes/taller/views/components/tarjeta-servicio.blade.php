{{--
    Componente <x-tarjeta-servicio>: una tarjeta por cada servicio.
    Uso: <x-tarjeta-servicio icono="🔧" titulo="Frenos" tipo="moto">Texto</x-tarjeta-servicio>
--}}
@props(['icono', 'titulo', 'tipo' => 'ambos'])

@php
    $etiquetas = ['carro' => 'Carros', 'moto' => 'Motos', 'ambos' => 'Carros y motos'];
@endphp

<article class="tarjeta" data-tipo="{{ $tipo }}">
    <span class="tarjeta__icono" aria-hidden="true">{{ $icono }}</span>
    <h3>{{ $titulo }}</h3>
    <p>{{ $slot }}</p>
    <span class="etiqueta etiqueta--{{ $tipo }}">{{ $etiquetas[$tipo] ?? $tipo }}</span>
</article>
