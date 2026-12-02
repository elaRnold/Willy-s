# Etapa 2: tema, layouts y componentes Blade (landing del taller)

> Nota: después de esta etapa rediseñamos todo con el sistema "Orden de trabajo" ([03-sistema-de-diseno.md](03-sistema-de-diseno.md)). `tarjeta-servicio` y `taller.css` se reemplazaron por `renglon-servicio` y los CSS por capas; los conceptos de esta guía siguen igual.

Abre http://localhost:8080: ahora ves la landing del taller en vez de la
bienvenida de Themosis. Todo vive en el tema `htdocs/content/themes/taller/`.

## 1. ¿Quién decide qué se muestra en "/"? La ruta

`htdocs/content/themes/taller/routes.php`

```php
Route::get('/', function () {
    $theme = app('wp.theme');
    return view('pages.landing', [
        'taller' => $theme->config('taller'),
    ]);
});
```

- `Route::get('/')` atiende la portada. Las rutas del tema tienen prioridad
  sobre las de `routes/web.php`, por eso ya no sale la bienvenida.
- `view('pages.landing', [...])` busca `views/pages/landing.blade.php`
  (el punto equivale a una carpeta) y le pasa la variable `$taller`.
- `$theme->config('taller')` lee `config/taller.php`: nombre, teléfono,
  horario, servicios... Los datos están separados de la vista. Cambia el
  teléfono ahí y recarga.

## 2. El layout: el "marco" de todas las páginas

`views/layouts/taller.blade.php` tiene el `<html>`, `<head>`, la cabecera y el pie.
En el medio hay un hueco:

```blade
<main>@yield('content')</main>
```

Y la página lo rellena:

```blade
@extends('layouts.taller')      {{-- usa ese marco --}}
@section('content')             {{-- esto va en el hueco "content" --}}
   ...
@endsection
```

`@include('landing.header')` inserta otro archivo Blade (un "parcial").
`@head` y `@footer` son directivas de Themosis que llaman a `wp_head()` y
`wp_footer()`: ahí WordPress imprime el CSS y JS registrados.

## 3. Componentes Blade: piezas reutilizables

Están en `views/components/`. Cada archivo es una etiqueta `<x-...>`:

| Archivo                     | Se usa como                 |
|-----------------------------|-----------------------------|
| `boton.blade.php`           | `<x-boton href="#">Texto</x-boton>` |
| `seccion.blade.php`         | `<x-seccion id="..." titulo="...">...</x-seccion>` |
| `tarjeta-servicio.blade.php`| `<x-tarjeta-servicio :icono="..." :titulo="..." :tipo="...">` |

Dentro de un componente:

- `@props(['href' => '#', 'variante' => 'primario'])` declara sus parámetros
  y valores por defecto.
- `{{ $slot }}` es lo que pusiste entre la etiqueta de apertura y la de cierre.
- `$attributes->merge(['class' => '...'])` junta las clases propias con
  cualquier atributo extra que le pases (`target`, `class`...).
- `titulo="Frenos"` pasa texto fijo; `:titulo="$servicio['titulo']"` (con dos
  puntos) pasa una **expresión PHP**.

## 4. Sintaxis Blade usada en la landing

```blade
{{ $variable }}            imprime escapando HTML (seguro)
{!! $html !!}              imprime sin escapar (solo con HTML de confianza)
@foreach($lista as $item) ... @endforeach
@if($x) ... @endif
@php ... @endphp           PHP suelto (úsalo poco)
{{-- comentario --}}       no aparece en el HTML
```

## 5. CSS y JS

- `dist/css/taller.css` y `dist/js/taller.js`: archivos planos, sin compilar.
- Se registran en `resources/Providers/AssetServiceProvider.php` con
  `Asset::add(...)->to('front')`, que es la forma Themosis de `wp_enqueue_style`.
- El JS hace funcionar los filtros "Carros / Motos" de los servicios, leyendo el
  atributo `data-tipo` de cada tarjeta.

## 6. Ejercicios

1. En `config/taller.php` agrega un servicio de motos, por ejemplo
   "Sincronización" con `'tipo' => 'moto'`, y pruébalo con el filtro.
2. Crea el componente `views/components/alerta.blade.php` que reciba
   `@props(['tipo' => 'info'])` y muestre `{{ $slot }}` dentro de un `<div>`.
   Úsalo en la landing: `<x-alerta>Abrimos el sábado festivo</x-alerta>`.
3. Agrega `'eslogan'` distinto y una sección nueva con `<x-seccion>`.
