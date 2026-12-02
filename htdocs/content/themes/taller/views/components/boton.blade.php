{{--
    Componente <x-boton>
    Uso: <x-boton href="#contacto">Escríbenos</x-boton>
         <x-boton href="..." variante="secundario">...</x-boton>

    @props declara los "parámetros" del componente y sus valores por defecto.
    $slot es lo que va entre la etiqueta de apertura y la de cierre.
    $attributes son los demás atributos HTML (class, target...), que se
    mezclan con merge().
--}}
@props(['href' => '#', 'variante' => 'primario'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'boton boton--'.$variante]) }}>
    {{ $slot }}
</a>
