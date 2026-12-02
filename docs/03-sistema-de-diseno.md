# Sistema de diseño: "Orden de trabajo"

Lee primero [DESIGN.md](../DESIGN.md) (la idea y las reglas) y abre la guía viva en
http://localhost:8080/sistema-de-diseno/

## Qué es un sistema de diseño

Un conjunto de **decisiones reutilizables**: colores, letras, espacios (los *tokens*) y piezas
(los *componentes*) que se combinan para armar cualquier página. Si mañana el taller cambia de
azul a verde, se cambia **un** token y cambia todo el sitio.

## Cómo está armado en Themosis

```
htdocs/content/themes/taller/
  dist/css/tokens.css        variables CSS (colores, letras, espacios)
  dist/css/base.css          etiquetas HTML sueltas
  dist/css/componentes.css   un bloque por componente
  dist/css/landing.css       composición de la portada
  dist/fonts/                tipografías propias
  dist/iconos/               íconos SVG (Lucide)
  views/components/*.blade.php  los componentes <x-...>
  views/pages/landing.blade.php la portada
  views/pages/sistema.blade.php la guía viva
  resources/Providers/AssetServiceProvider.php  registra los CSS/JS en orden
```

## Conceptos nuevos de Blade en esta etapa

- **Componente que usa otro componente:** `<x-boton icono="phone">` usa `<x-icono>` por dentro.
- **Props con valores PHP:** `:servicio="$servicio"` (con dos puntos) pasa el array completo.
- **Props booleanas:** `:marcada="true"` y dentro `@if($marcada) checked @endif`.
- **`$attributes->merge()`**: cualquier atributo extra (`required`, `placeholder`, `class`) llega
  al `<input>` o al `<a>` correcto.
- **Destructuring en `@foreach`:** `@foreach($colores as [$var, $nombre, $uso])`.
- **Ruta nueva del tema:** `Route::get('sistema-de-diseno', ...)` en `routes.php`.

> Ojo: en Themosis, `Route::get('/')` es especial: significa "la portada de WordPress"
> (`is_front_page`). Para que otras rutas como `/sistema-de-diseno` funcionen, en el admin ve a
> **Ajustes > Enlaces permanentes** y elige **Nombre de la entrada**.

## La orden (formulario)

`dist/js/orden.js` hace tres cosas:
1. Filtra los trabajos por Carro o Moto (y sigue al vehículo marcado en la orden).
2. Copia los trabajos marcados a la casilla "Trabajos" de la orden.
3. Valida (vehículo, qué le pasa, nombre, celular), muestra errores en cada casilla y abre WhatsApp
   con la orden escrita. En la **etapa 5** la enviaremos a un controlador con validación en el servidor.

## Ejercicios

1. Cambia `--tinta-azul` en `tokens.css` por otro color y mira cómo cambia todo (y la guía).
2. Agrega una variante `variante="sello"` a `<x-boton>` (fondo rojo) en `componentes.css` y muéstrala en la guía.
3. Crea `<x-aviso>` (un renglón amarillo con ícono `clock`) para "Hoy cerramos a la 1 p.m." y úsalo
   arriba de la orden.
