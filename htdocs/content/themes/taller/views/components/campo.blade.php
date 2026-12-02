{{--
    <x-campo etiqueta="Placa" nombre="placa" />
    <x-campo etiqueta="¿Qué le pasa?" nombre="detalle" tipo="area" />

    Una casilla de formulario impreso: la etiqueta va arriba en letra pequeña y
    lo que escribe el visitante aparece "a mano", en tinta azul.
    Los demás atributos (required, placeholder, maxlength...) pasan al input.
--}}
@props(['etiqueta', 'nombre', 'tipo' => 'text', 'ayuda' => null])

@php($id = 'campo-'.$nombre)

<div class="campo {{ $tipo === 'area' ? 'campo--area' : '' }}" data-campo="{{ $nombre }}">
    <label class="campo__etiqueta" for="{{ $id }}">{{ $etiqueta }}</label>

    @if($tipo === 'area')
        <textarea id="{{ $id }}" name="{{ $nombre }}" rows="3" {{ $attributes->merge(['class' => 'campo__tinta']) }}></textarea>
    @else
        <input id="{{ $id }}" name="{{ $nombre }}" type="{{ $tipo }}" {{ $attributes->merge(['class' => 'campo__tinta']) }}>
    @endif

    <p class="campo__error" id="{{ $id }}-error" role="alert" hidden></p>
    @if($ayuda)
        <p class="campo__ayuda">{{ $ayuda }}</p>
    @endif
</div>
