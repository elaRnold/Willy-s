<?php

/**
 * Rutas del tema.
 *
 * Las rutas que declares aquí tienen prioridad sobre las de routes/web.php
 * (la ruta "/" de la bienvenida de Themosis queda reemplazada por esta).
 */

use Themosis\Support\Facades\Route;

// Landing del taller
Route::get('/', function () {
    $theme = app('wp.theme');

    return view('pages.landing', [
        'taller' => $theme->config('taller'),
    ]);
});
