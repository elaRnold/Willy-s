{{--
    Landing del taller. La ruta "/" (routes.php del tema) entrega:
      $taller  -> los datos de config/taller.php

    Dirección visual: "Orden de trabajo". La página es la orden de servicio
    del taller: el visitante la llena (vehículo, placa, qué le pasa, trabajos)
    y la envía por WhatsApp. En la etapa 5 la enviaremos al servidor con validación.
--}}
@extends('layouts.taller')

@section('content')

    {{-- 1. LA ORDEN: el primer pantallazo es el formulario real --}}
    <section class="mesa" aria-labelledby="orden-titulo">
        <form id="orden" class="orden" action="#orden" novalidate
              data-whatsapp="{{ $taller['whatsapp'] }}">

            <header class="orden__cabecera">
                <p class="orden__tipo">Orden de servicio</p>
                <p class="orden__folio">Nº <span data-folio>000124</span></p>
            </header>

            <h1 id="orden-titulo" class="orden__titulo">{{ $taller['eslogan'] }}</h1>
            <p class="orden__bajada">Llena la orden y te respondemos por WhatsApp con la cotización. Carros y motos.</p>

            <div class="orden__rejilla">
                <fieldset class="campo campo--vehiculo">
                    <legend class="campo__etiqueta">Vehículo</legend>
                    <div class="campo__opciones">
                        <x-opcion nombre="vehiculo" valor="Carro" icono="car">Carro</x-opcion>
                        <x-opcion nombre="vehiculo" valor="Moto" icono="motorbike">Moto</x-opcion>
                    </div>
                    <p class="campo__error" id="campo-vehiculo-error" role="alert" hidden></p>
                </fieldset>

                <x-campo etiqueta="Placa" nombre="placa" maxlength="7" autocomplete="off"
                         class="campo__tinta--placa" placeholder="ABC123" />

                <x-campo etiqueta="Marca y modelo" nombre="modelo" placeholder="Ej. Mazda 3 2018" />

                <div class="campo campo--trabajos">
                    <span class="campo__etiqueta">Trabajos</span>
                    <p class="campo__lista" data-trabajos-lista>
                        <a href="#trabajos">Marca los trabajos en la lista de abajo</a>
                    </p>
                </div>

                <x-campo etiqueta="¿Qué le pasa?" nombre="detalle" tipo="area" required
                         placeholder="Cuéntanos qué notas: ruidos, testigos encendidos, cuándo pasa…" />

                <x-campo etiqueta="Tu nombre" nombre="nombre" required autocomplete="name" />
                <x-campo etiqueta="Celular" nombre="celular" tipo="tel" required autocomplete="tel" inputmode="tel" />
            </div>

            <footer class="orden__pie">
                <x-boton tipo="submit" icono="message-circle">Enviar orden por WhatsApp</x-boton>
                <p class="orden__nota">Abre WhatsApp con tu orden escrita. No cobramos por cotizar.</p>
                <x-sello class="orden__sello">Cotización<br>sin costo</x-sello>
            </footer>
        </form>
    </section>

    {{-- 2. TRABAJOS: la lista de servicios, se marcan y pasan a la orden --}}
    <x-seccion id="trabajos" titulo="Trabajos que hacemos" nota="Marca los que necesitas y quedan en tu orden">
        <div class="filtro" role="radiogroup" aria-label="Mostrar trabajos para">
            <x-opcion nombre="filtro" valor="todos" :marcada="true" class="opcion--filtro">Todos</x-opcion>
            <x-opcion nombre="filtro" valor="carro" icono="car" class="opcion--filtro">Carros</x-opcion>
            <x-opcion nombre="filtro" valor="moto" icono="motorbike" class="opcion--filtro">Motos</x-opcion>
        </div>

        <ul class="renglones">
            @foreach($taller['servicios'] as $servicio)
                <x-renglon-servicio :servicio="$servicio" />
            @endforeach
        </ul>

        <div class="trabajos__resumen" data-resumen hidden>
            <p><strong data-resumen-n>0</strong> trabajos marcados en tu orden</p>
            <x-boton href="#orden" variante="secundario" icono="arrow-up">Completar la orden</x-boton>
        </div>
    </x-seccion>

    {{-- 3. OBSERVACIONES: cómo trabajamos, escrito "a mano" por el mecánico --}}
    <x-seccion id="observaciones" titulo="Observaciones del taller" fondo="copia">
        <ol class="notas">
            @foreach($taller['razones'] as $razon)
                <li class="nota">
                    <x-icono nombre="check" :tamano="28" class="nota__check" />
                    <p class="nota__titulo">{{ $razon['titulo'] }}</p>
                    <p class="nota__texto">{{ $razon['texto'] }}</p>
                </li>
            @endforeach
        </ol>
        <x-sello tono="azul" class="notas__sello">Garantía</x-sello>
    </x-seccion>

    {{-- 4. RECEPCIÓN: ubicación y horario --}}
    <x-seccion id="recepcion" titulo="Recepción de vehículos" nota="{{ $taller['direccion'] }}">
        <div class="recepcion">
            <div class="recepcion__mapa">
                <iframe title="Mapa: cómo llegar a {{ $taller['nombre'] }}"
                        src="https://www.google.com/maps?q={{ urlencode($taller['mapa']) }}&output=embed"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div class="recepcion__datos">
                <table class="horario">
                    <caption>Horario</caption>
                    @foreach($taller['horario'] as $dias => $horas)
                        <tr>
                            <th scope="row">{{ $dias }}</th>
                            <td>{{ $horas }}</td>
                        </tr>
                    @endforeach
                </table>

                <div class="recepcion__acciones">
                    <x-boton href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($taller['mapa']) }}"
                             icono="navigation" target="_blank" rel="noopener">Cómo llegar</x-boton>
                    <x-boton href="tel:{{ preg_replace('/\s+/', '', $taller['telefono']) }}"
                             variante="secundario" icono="phone">{{ $taller['telefono'] }}</x-boton>
                </div>
            </div>
        </div>
    </x-seccion>

@endsection
