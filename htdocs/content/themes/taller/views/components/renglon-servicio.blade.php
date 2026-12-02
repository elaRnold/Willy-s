{{--
    <x-renglon-servicio :servicio="$servicio" />
    Una línea de la lista "Trabajos": casilla para agregarlo a la orden,
    ícono, nombre, detalle y para qué vehículo aplica.
--}}
@props(['servicio'])

@php
    $para = ['carro' => 'Carros', 'moto' => 'Motos', 'ambos' => 'Carros y motos'][$servicio['tipo']] ?? $servicio['tipo'];
@endphp

<li class="renglon" data-tipo="{{ $servicio['tipo'] }}">
    <label class="renglon__fila">
        <input type="checkbox" name="trabajos[]" value="{{ $servicio['titulo'] }}" form="orden" class="renglon__check">
        <span class="opcion__casilla" aria-hidden="true"></span>
        <x-icono :nombre="$servicio['icono']" :tamano="24" class="renglon__icono" />
        <span class="renglon__titulo">{{ $servicio['titulo'] }}</span>
        <span class="renglon__detalle">{{ $servicio['texto'] }}</span>
        <span class="renglon__para renglon__para--{{ $servicio['tipo'] }}">{{ $para }}</span>
    </label>
</li>
