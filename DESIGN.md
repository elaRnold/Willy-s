# DESIGN.md · Sistema de diseño "Orden de trabajo"

Guía viva: **http://localhost:8080/sistema-de-diseno/**

## La idea

Todo taller trabaja con una **orden de servicio** en papel: un formulario impreso, con folio en rojo,
que el cliente llena con bolígrafo y el taller sella. El sitio *es* esa orden:

| En el papel                  | En el sitio                                         |
|------------------------------|-----------------------------------------------------|
| Texto impreso del formulario | Lo que dice el taller (Archivo, condensada en títulos) |
| Bolígrafo azul               | Lo que escribe el cliente y la acción principal (Kalam, `--tinta-azul`) |
| Folio, placa, horas          | Datos con letra de máquina (IBM Plex Mono)           |
| Sello de caucho rojo         | Lo que el taller garantiza, y los errores (`--sello`) |
| Copia amarilla               | Secciones de apoyo (`--papel-copia`)                 |
| El mesón de recepción        | Fondo oscuro detrás de la hoja (`--mesa`)            |

El primer pantallazo no es un "hero" decorativo: es el formulario real para pedir cotización.

## Tokens

Definidos en `htdocs/content/themes/taller/dist/css/tokens.css` (y en `design-tokens.json`).

- **Color:** papel `#f6f1e4`, copia `#f4e7a6`, mesa `#2a2e33`, tinta impresa `#1d1c1a`,
  tinta gris `#5b574f` (6.1:1 sobre papel), tinta azul `#1f3fa8`, sello `#b8322a`, renglón `#b7c9dc`.
- **Letras:** `--letra-impresa` (Archivo variable, eje de ancho 62–125 %), `--letra-mano` (Kalam),
  `--letra-folio` (IBM Plex Mono). Todas incluidas en `dist/fonts/`, sin depender de Google.
- **Tamaños:** `--t-xs` a `--t-xxl`, fluidos con `clamp()`.
- **Espacio:** escala de 4 px, `--e-1` (4 px) a `--e-9` (96 px).
- **Forma:** radio de 2 px (el papel no es redondeado), bordes de celda compartidos.
- **Movimiento:** `--salida` (ease-out exponencial). Un solo momento: el sello que cae sobre la orden al
  cargar, y la X de tinta al marcar una casilla. Todo se apaga con `prefers-reduced-motion`.

## Capas de CSS (en este orden)

1. `tokens.css`: variables y fuentes.
2. `base.css`: etiquetas HTML, selección, foco, cursor, barra de scroll.
3. `componentes.css`: un bloque por componente Blade.
4. `landing.css`: composición de la portada.
5. `guia.css`: solo la página de la guía.

## Componentes (views/components/)

| Componente               | Props                                   | Uso |
|--------------------------|-----------------------------------------|-----|
| `<x-boton>`              | `href`, `variante` (primario, secundario, enlace), `icono`, `tipo` | Acciones |
| `<x-campo>`              | `etiqueta`, `nombre`, `tipo` (text, tel, area), `ayuda` | Casillas de formulario |
| `<x-opcion>`             | `nombre`, `valor`, `tipo` (radio, checkbox), `icono`, `marcada` | Casillas para marcar con X |
| `<x-sello>`              | `tono` (rojo, azul)                     | Garantías, avisos |
| `<x-seccion>`            | `id`, `titulo`, `nota`, `fondo` (papel, copia, mesa) | Bloques de página |
| `<x-renglon-servicio>`   | `servicio` (array de config/taller.php) | Línea de la lista de trabajos |
| `<x-icono>`              | `nombre`, `tamano`                      | Íconos Lucide en línea |

## Reglas

- Kalam solo para lo "escrito a mano". Nunca en títulos ni botones.
- El azul es del cliente y de la acción principal. El rojo es del taller (sello, folio) y de los errores.
- Nada de emojis como íconos: usa `<x-icono>` (Lucide, trazo 2 px).
- Nada de tarjetas iguales con ícono + título + texto como estructura: los servicios son renglones de la orden.
- Contraste mínimo 4.5:1 para texto normal.
