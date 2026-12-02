<?php

namespace Theme\Providers;

use Illuminate\Support\ServiceProvider;
use Themosis\Core\ThemeManager;
use Themosis\Support\Facades\Asset;

class AssetServiceProvider extends ServiceProvider
{
    /**
     * Theme Assets
     *
     * Here we define the loaded assets from our previously defined
     * "dist" directory. Assets sources are located under the root "assets"
     * directory and are then compiled, thanks to Laravel Mix, to the "dist"
     * folder.
     *
     * @see https://laravel-mix.com/
     */
    public function register()
    {
        /** @var ThemeManager $theme */
        $theme = $this->app->make('wp.theme');

        // Sistema de diseño "Orden de trabajo" (archivos planos en dist/).
        // El orden importa: tokens -> base -> componentes -> landing.
        // ->to('front') significa: cargarlos solo en el sitio público, no en el admin.
        $v = $theme->getHeader('version');
        Asset::add('taller_tokens', 'css/tokens.css', [], $v)->to('front');
        Asset::add('taller_base', 'css/base.css', ['taller_tokens'], $v)->to('front');
        Asset::add('taller_componentes', 'css/componentes.css', ['taller_base'], $v)->to('front');
        Asset::add('taller_landing', 'css/landing.css', ['taller_componentes'], $v)->to('front');
        Asset::add('taller_guia', 'css/guia.css', ['taller_landing'], $v)->to('front');
        Asset::add('taller_orden', 'js/orden.js', [], $v, true)->to('front');
    }
}
