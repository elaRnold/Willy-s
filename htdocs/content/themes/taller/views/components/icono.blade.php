{{--
    <x-icono nombre="car" />
    Inserta en línea un SVG de dist/iconos/. Al ir en línea hereda el color del
    texto (stroke="currentColor") y se puede animar con CSS.
--}}
@props(['nombre', 'tamano' => 20])

@php
    $archivo = app('wp.theme')->getPath('dist/iconos/'.$nombre.'.svg');
    $svg = is_file($archivo) ? file_get_contents($archivo) : '';
    $svg = preg_replace(
        '/<svg /',
        '<svg width="'.$tamano.'" height="'.$tamano.'" aria-hidden="true" focusable="false" class="icono '.e($attributes->get('class')).'" ',
        $svg,
        1
    );
@endphp

{!! $svg !!}
