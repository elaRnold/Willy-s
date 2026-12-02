{{--
    Componente <x-seccion>: envuelve cada bloque de la landing con el mismo
    espaciado y encabezado.
    Uso: <x-seccion id="servicios" titulo="Servicios" subtitulo="...">contenido</x-seccion>
--}}
@props(['id', 'titulo', 'subtitulo' => null])

<section id="{{ $id }}" {{ $attributes->merge(['class' => 'seccion']) }}>
    <div class="contenedor">
        <header class="seccion__encabezado">
            <h2>{{ $titulo }}</h2>
            @if($subtitulo)
                <p>{{ $subtitulo }}</p>
            @endif
        </header>

        {{ $slot }}
    </div>
</section>
