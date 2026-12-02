{{--
    <x-seccion id="servicios" titulo="Trabajos que hacemos" nota="Marca los que necesitas">
        ...
    </x-seccion>

    Cada bloque de la página es una "hoja" con una banda de encabezado,
    igual que los bloques de una orden de trabajo.
    fondo: papel | copia (amarillo) | mesa (oscuro)
--}}
@props(['id', 'titulo', 'nota' => null, 'fondo' => 'papel'])

<section id="{{ $id }}" {{ $attributes->merge(['class' => 'seccion seccion--'.$fondo]) }} aria-labelledby="{{ $id }}-titulo">
    <div class="hoja">
        <header class="hoja__banda">
            <h2 id="{{ $id }}-titulo">{{ $titulo }}</h2>
            @if($nota)
                <p>{{ $nota }}</p>
            @endif
        </header>

        <div class="hoja__cuerpo">
            {{ $slot }}
        </div>
    </div>
</section>
