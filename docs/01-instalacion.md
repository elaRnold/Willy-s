# Etapa 1: instalar Themosis con Docker

## 1. Qué hay en Docker

`docker-compose.yml` levanta tres contenedores:

| Servicio     | Qué es                                   | URL                    |
|--------------|------------------------------------------|------------------------|
| `app`        | PHP 8.3 + Apache, ejecuta el sitio       | http://localhost:8080  |
| `db`         | MariaDB (base de datos `taller`)         | (interno, host `db`)   |
| `phpmyadmin` | Para mirar las tablas de la base         | http://localhost:8081  |

Tu carpeta se monta dentro del contenedor en `/var/www/html`, así que lo que
edites en VS Code se ve al instante en el navegador. `vendor/` y el núcleo de
WordPress (`htdocs/cms/`) viven en volúmenes de Docker: son miles de archivos y
así no se sincronizan con OneDrive ni hacen lento el sitio.

## 2. Pasos (en una terminal dentro de la carpeta del proyecto)

```bash
# 1) Construye la imagen de PHP y arranca los contenedores
docker compose up -d --build

# 2) Instala las dependencias de PHP (Themosis, Laravel, WordPress)
docker compose exec app composer install

# 3) Genera las claves secretas en tu .env (la de Laravel y las de WordPress)
docker compose exec app php artisan key:generate
docker compose exec app php artisan salts:generate
```

4) Abre http://localhost:8080. WordPress te mostrará su instalador:
   elige idioma, pon el título "Taller", un usuario y una contraseña.

5) Vuelve a http://localhost:8080 y deberías ver la página de bienvenida de
   Themosis. Esa página la dibuja una **ruta** (`routes/web.php`) que devuelve una
   **vista Blade** (`resources/views/welcome.blade.php`).

## 3. La estructura, carpeta por carpeta

Themosis separa **tu aplicación** (al estilo Laravel) de **WordPress**:

```
app/            Código PHP de la aplicación (clases con namespace App\)
  Http/Controllers/   Controladores (etapa 4)
  Hooks/              Clases que se enganchan a acciones/filtros de WordPress
  Providers/          Service providers: dónde se "registra" todo al arrancar
config/         Configuración. wordpress.php reemplaza al wp-config clásico
routes/web.php  Rutas globales: URL -> función o controlador
resources/views Vistas Blade globales (welcome.blade.php)
htdocs/         Carpeta pública (lo único que Apache sirve)
  cms/            Núcleo de WordPress (lo instala Composer, no se toca)
  content/        Equivale a wp-content
    themes/taller/  Nuestro tema (etapa 2)
    plugins/        Plugins
  wp-config.php   Arranca Laravel/Themosis y luego WordPress
vendor/         Dependencias de Composer (no se toca, no va a Git)
.env            Claves y datos de conexión (no va a Git)
```

Ideas clave:

- **`.env`**: las variables de entorno. `DATABASE_HOST=db` apunta al contenedor
  de MariaDB; `APP_URL` es la URL del sitio y `WP_URL` la del núcleo (`/cms`).
- **Rutas antes que plantillas**: en WordPress clásico, la URL decide qué archivo
  PHP del tema se usa (`single.php`, `page.php`...). En Themosis puedes declarar
  rutas como en Laravel y devolver una vista Blade. Si ninguna ruta coincide,
  WordPress sigue funcionando como siempre.
- **Blade**: el motor de plantillas de Laravel. `{{ $variable }}` imprime
  escapando HTML, `@if`, `@foreach`, `@extends`, `@section`, `@include`...
- **Tema `taller`**: ya está instalado en `htdocs/content/themes/taller` (con
  `php artisan theme:install taller`). Tiene su propio `routes.php`, `views/` y
  `config/`. Lo trabajamos en la etapa 2.

## 4. Prueba tú mismo

Abre `routes/web.php` y agrega:

```php
Route::get('hola', function () {
    return 'Hola desde Themosis';
});
```

Visita http://localhost:8080/hola. Luego cambia la ruta para que devuelva una
vista: crea `resources/views/hola.blade.php` con

```blade
<h1>Hola, {{ $nombre }}</h1>
```

y en la ruta usa `return view('hola', ['nombre' => 'Arnaldo']);`.

## Comandos útiles

```bash
docker compose ps                     # ver contenedores
docker compose logs -f app            # ver errores de Apache/PHP
docker compose exec app php artisan   # lista de comandos de Themosis/Laravel
docker compose down                   # apagar (los datos se conservan)
```
