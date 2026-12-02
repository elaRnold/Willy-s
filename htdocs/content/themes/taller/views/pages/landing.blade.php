{{--
    Landing del taller. La ruta "/" (routes.php del tema) entrega:
      $taller  -> los datos de config/taller.php
--}}
@extends('layouts.taller')

@section('content')

    {{-- HERO --}}
    <section class="hero">
        <div class="contenedor">
            <h1>{{ $taller['eslogan'] }}</h1>
            <p>Diagnóstico, mantenimiento y reparación de carros y motos en un solo lugar.</p>
            <div class="hero__acciones">
                <x-boton href="https://wa.me/{{ $taller['whatsapp'] }}" target="_blank" rel="noopener">
                    Agenda por WhatsApp
                </x-boton>
                <x-boton href="#servicios" variante="secundario">Ver servicios</x-boton>
            </div>
        </div>
    </section>

    {{-- SERVICIOS --}}
    <x-seccion id="servicios" titulo="Servicios" subtitulo="Lo que hacemos por tu carro y tu moto">
        <div class="filtros" role="group" aria-label="Filtrar servicios">
            <button type="button" class="filtro activo" data-filtro="todos">Todos</button>
            <button type="button" class="filtro" data-filtro="carro">Carros</button>
            <button type="button" class="filtro" data-filtro="moto">Motos</button>
        </div>

        <div class="rejilla">
            @foreach($taller['servicios'] as $servicio)
                <x-tarjeta-servicio :icono="$servicio['icono']" :titulo="$servicio['titulo']" :tipo="$servicio['tipo']">
                    {{ $servicio['texto'] }}
                </x-tarjeta-servicio>
            @endforeach
        </div>
    </x-seccion>

    {{-- NOSOTROS --}}
    <x-seccion id="nosotros" titulo="¿Por qué elegirnos?" class="seccion--gris">
        <div class="rejilla rejilla--3">
            @foreach($taller['razones'] as $razon)
                <div class="razon">
                    <strong>{{ $razon['titulo'] }}</strong>
                    <span>{{ $razon['texto'] }}</span>
                </div>
            @endforeach
        </div>
    </x-seccion>

    {{-- UBICACIÓN --}}
    <x-seccion id="ubicacion" titulo="Ubicación y horario">
        <div class="ubicacion">
            <iframe
                title="Mapa del taller"
                src="https://www.google.com/maps?q={{ urlencode($taller['mapa']) }}&output=embed"
                loading="lazy"></iframe>
            <div>
                <p class="direccion">📍 {{ $taller['direccion'] }}</p>
                <table class="horario">
                    @foreach($taller['horario'] as $dias => $horas)
                        <tr><th>{{ $dias }}</th><td>{{ $horas }}</td></tr>
                    @endforeach
                </table>
            </div>
        </div>
    </x-seccion>

    {{-- CONTACTO (el formulario llega en la etapa 5) --}}
    <x-seccion id="contacto" titulo="Contacto" subtitulo="Cuéntanos qué necesita tu vehículo" class="seccion--oscura">
        <div class="contacto">
            <a href="tel:{{ preg_replace('/\s+/', '', $taller['telefono']) }}">📞 {{ $taller['telefono'] }}</a>
            <a href="https://wa.me/{{ $taller['whatsapp'] }}" target="_blank" rel="noopener">💬 WhatsApp</a>
            <a href="mailto:{{ $taller['email'] }}">✉️ {{ $taller['email'] }}</a>
        </div>
    </x-seccion>

@endsection
