{{--
    <x-sello>Cotización gratis</x-sello>
    Un sello de caucho: borde doble, tinta roja, ligeramente girado.
    tono: rojo | azul
--}}
@props(['tono' => 'rojo'])

<span {{ $attributes->merge(['class' => 'sello sello--'.$tono]) }}>{{ $slot }}</span>
