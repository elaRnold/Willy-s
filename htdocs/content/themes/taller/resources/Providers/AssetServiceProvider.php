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

        // Estilos y JS propios del taller (archivos en dist/, sin compilar).
        // ->to('front') significa: cargarlos solo en el sitio público, no en el admin.
        Asset::add('taller_css', 'css/taller.css', [], $theme->getHeader('version'))->to('front');
        Asset::add('taller_js', 'js/taller.js', [], $theme->getHeader('version'), true)->to('front');
    }
}
