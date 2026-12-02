{{--
    Guía del sistema de diseño "Orden de trabajo".
    Es una página más del sitio (ruta /sistema-de-diseno) que usa los mismos
    componentes que la landing, así que si cambias un componente lo ves aquí.
--}}
@extends('layouts.taller')

@php
    $colores = [
        ['--papel', 'Papel', 'Fondo de la hoja original'],
        ['--papel-copia', 'Copia amarilla', 'Secciones de apoyo'],
        ['--papel-sombra', 'Papel sombra', 'Talón y celdas'],
        ['--mesa', 'Mesa', 'Fondo detrás de la hoja, membrete'],
        ['--tinta-impresa', 'Tinta impresa', 'Texto principal'],
        ['--tinta-gris', 'Tinta gris', 'Texto secundario'],
        ['--tinta-azul', 'Tinta azul', 'Lo que escribe el cliente, acción principal'],
        ['--sello', 'Sello', 'Sellos, folio y errores'],
        ['--renglon', 'Renglón', 'Líneas de cuaderno'],
    ];
    $espacios = ['--e-1', '--e-2', '--e-3', '--e-4', '--e-5', '--e-6', '--e-7', '--e-8'];
@endphp

@section('content')
    <section class="mesa">
        <div class="orden">
            <header class="orden__cabecera">
                <p class="orden__tipo">Sistema de diseño</p>
                <p class="orden__folio">v1.1</p>
            </header>
            <h1 class="orden__titulo">Orden de trabajo</h1>
            <p class="orden__bajada">El sitio es la orden de servicio del taller: papel, tinta impresa para lo que dice el taller, bolígrafo azul para lo que escribe el cliente y sello rojo para lo que el taller garantiza.</p>
        </div>
    </section>

    <x-seccion id="color" titulo="Color" nota="dist/css/tokens.css">
        <ul class="guia-colores">
            @foreach($colores as [$var, $nombre, $uso])
                <li>
                    <span class="guia-colores__muestra" style="background: var({{ $var }})"></span>
                    <strong>{{ $nombre }}</strong>
                    <code>{{ $var }}</code>
                    <span>{{ $uso }}</span>
                </li>
            @endforeach
        </ul>
    </x-seccion>

    <x-seccion id="tipografia" titulo="Tipografía" nota="Archivo · Kalam · IBM Plex Mono" fondo="copia">
        <div class="guia-tipos">
            <p class="orden__titulo" style="margin:0">Archivo condensada</p>
            <p class="guia-tipos__nota"><code>--letra-impresa</code> con <code>font-stretch</code> al 68–72 %: títulos y etiquetas, como un formulario impreso.</p>
            <p style="font-size: var(--t-l)">Archivo al 100 % para leer: párrafos, botones y menús.</p>
            <p class="nota__titulo">Kalam: la letra a mano del cliente y del mecánico</p>
            <p class="guia-tipos__nota"><code>--letra-mano</code>: solo para lo "escrito", nunca para títulos.</p>
            <p class="orden__folio">Nº 000124 · ABC123 · 8:00 a.m.</p>
            <p class="guia-tipos__nota"><code>--letra-folio</code>: folios, placas y horas (datos, no decoración).</p>
        </div>
    </x-seccion>

    <x-seccion id="espacio" titulo="Espacio" nota="Escala de 4 px">
        <ul class="guia-espacios">
            @foreach($espacios as $e)
                <li><span style="width: var({{ $e }})"></span><code>{{ $e }}</code></li>
            @endforeach
        </ul>
    </x-seccion>

    <x-seccion id="componentes" titulo="Componentes" nota="views/components/">
        <div class="guia-comp">
            <h3><code>&lt;x-boton&gt;</code></h3>
            <div class="guia-fila">
                <x-boton href="#" icono="message-circle">Primario</x-boton>
                <x-boton href="#" variante="secundario" icono="phone">Secundario</x-boton>
                <x-boton href="#" variante="enlace">Enlace</x-boton>
                <x-boton disabled>Deshabilitado</x-boton>
            </div>

            <h3><code>&lt;x-opcion&gt;</code></h3>
            <div class="guia-fila">
                <x-opcion nombre="demo" valor="1" icono="car" :marcada="true">Marcada</x-opcion>
                <x-opcion nombre="demo" valor="2" icono="motorbike">Sin marcar</x-opcion>
            </div>

            <h3><code>&lt;x-campo&gt;</code></h3>
            <div class="orden__rejilla guia-campos">
                <x-campo etiqueta="Normal" nombre="demo-1" placeholder="Texto de ayuda impreso" />
                <x-campo etiqueta="Con tinta" nombre="demo-2" value="Escrito por el cliente" />
                <x-campo etiqueta="Placa" nombre="demo-3" value="XYZ98F" class="campo__tinta--placa" />
                <div class="campo" data-error>
                    <label class="campo__etiqueta" for="demo-4">Con error</label>
                    <input id="demo-4" class="campo__tinta" aria-invalid="true" value="12">
                    <p class="campo__error">Escribe un celular válido, solo números.</p>
                </div>
            </div>

            <h3><code>&lt;x-sello&gt;</code></h3>
            <div class="guia-fila">
                <x-sello>Cotización sin costo</x-sello>
                <x-sello tono="azul">Garantía</x-sello>
            </div>

            <h3><code>&lt;x-renglon-servicio&gt;</code></h3>
            <ul class="renglones">
                <x-renglon-servicio :servicio="$taller['servicios'][0]" />
                <x-renglon-servicio :servicio="$taller['servicios'][4]" />
            </ul>

            <h3><code>&lt;x-icono&gt;</code></h3>
            <div class="guia-fila">
                @foreach(['car','motorbike','wrench','disc','droplet','gauge','snowflake','link','zap','phone','map-pin','clock','check','stamp'] as $i)
                    <span class="guia-icono"><x-icono :nombre="$i" :tamano="24" /><code>{{ $i }}</code></span>
                @endforeach
            </div>
        </div>
    </x-seccion>
@endsection
