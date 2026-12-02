# Taller: sitio de carros y motos con Themosis + Blade

Proyecto de aprendizaje: un sitio para un taller de carros y motos, hecho con
**WordPress + Themosis 3.1** (framework que trae Laravel a WordPress) y vistas **Blade**.

## Etapas

1. Instalar Themosis con Docker y entender su estructura  ← [docs/01-instalacion.md](docs/01-instalacion.md)
2. Tema con layouts y componentes Blade, incluida la landing del taller  ← [docs/02-tema-blade.md](docs/02-tema-blade.md)
   - Sistema de diseño "Orden de trabajo"  ← [docs/03-sistema-de-diseno.md](docs/03-sistema-de-diseno.md) · [DESIGN.md](DESIGN.md)
3. Tipo de contenido **Vehículo** (carro o moto, marca, precio, motor)
4. Rutas y controladores para el listado (filtrable) y la ficha
5. Formulario de contacto con validación

## Arranque rápido

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan salts:generate
```

- Sitio: http://localhost:8080
- Admin de WordPress: http://localhost:8080/cms/wp-admin
- Guía del sistema de diseño: http://localhost:8080/sistema-de-diseno/
- phpMyAdmin: http://localhost:8081
