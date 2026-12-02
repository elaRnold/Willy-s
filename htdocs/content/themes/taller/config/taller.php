<?php

/**
 * Datos del taller.
 *
 * Los dejamos en un archivo de configuración para no "quemarlos" en las vistas.
 * Desde cualquier lugar puedes leerlos con: $theme->config('taller.telefono')
 * Más adelante (etapa 3) algunos podrían venir del admin de WordPress.
 */
return [
    'nombre' => 'Willy\'s',
    'eslogan' => 'Tu carro o tu moto, revisados y explicados antes de cobrar.',
    'telefono' => '+57 300 000 0000',
    'whatsapp' => '573000000000',
    'email' => 'contacto@taller.test',
    'direccion' => 'Calle 10 # 20-30, Medellín',
    'mapa' => 'Calle 10 20-30 Medellín',
    'horario' => [
        'Lunes a viernes' => '8:00 a.m. - 6:00 p.m.',
        'Sábados' => '8:00 a.m. - 1:00 p.m.',
        'Domingos y festivos' => 'Cerrado',
    ],

    // Servicios: 'tipo' puede ser carro, moto o ambos.
    // 'icono' es el nombre de un archivo de dist/iconos/ (íconos Lucide).
    'servicios' => [
        ['icono' => 'droplet', 'titulo' => 'Cambio de aceite y filtros', 'tipo' => 'ambos',
            'texto' => 'Aceite de la referencia que pide tu motor, filtro de aceite y de aire.'],
        ['icono' => 'disc', 'titulo' => 'Frenos', 'tipo' => 'ambos',
            'texto' => 'Pastillas, discos, bandas y cambio de líquido de frenos.'],
        ['icono' => 'gauge', 'titulo' => 'Mantenimiento por kilometraje', 'tipo' => 'carro',
            'texto' => 'Correas, bujías, suspensión y revisión general según el manual.'],
        ['icono' => 'snowflake', 'titulo' => 'Aire acondicionado', 'tipo' => 'carro',
            'texto' => 'Carga de gas, limpieza del sistema y diagnóstico de fugas.'],
        ['icono' => 'link', 'titulo' => 'Kit de arrastre', 'tipo' => 'moto',
            'texto' => 'Cadena, piñón y corona: cambio, ajuste y lubricación.'],
        ['icono' => 'wrench', 'titulo' => 'Sincronización', 'tipo' => 'moto',
            'texto' => 'Carburador o inyección, válvulas y bujía para que la moto responda.'],
        ['icono' => 'zap', 'titulo' => 'Sistema eléctrico', 'tipo' => 'ambos',
            'texto' => 'Batería, luces, arranque y diagnóstico por escáner.'],
    ],

    // Notas de la sección "Observaciones". Son ejemplos: cámbialas por las reales.
    'razones' => [
        ['titulo' => 'Revisamos y te explicamos', 'texto' => 'Te mostramos la pieza dañada antes de cambiarla.'],
        ['titulo' => 'Cotización sin costo', 'texto' => 'Sabes cuánto vale el trabajo antes de empezar.'],
        ['titulo' => 'Garantía por escrito', 'texto' => 'En mano de obra y en los repuestos que instalamos.'],
    ],
];
