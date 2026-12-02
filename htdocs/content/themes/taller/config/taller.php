<?php

/**
 * Datos del taller.
 *
 * Los dejamos en un archivo de configuración para no "quemarlos" en las vistas.
 * Desde cualquier lugar puedes leerlos con: $theme->config('taller.telefono')
 * Más adelante (etapa 3) algunos podrían venir del admin de WordPress.
 */
return [
    'nombre' => 'Taller Ruedas',
    'eslogan' => 'Mecánica de confianza para tu carro y tu moto',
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

    // 'tipo' puede ser: carro, moto o ambos
    'servicios' => [
        ['icono' => '🛢️', 'titulo' => 'Cambio de aceite', 'tipo' => 'ambos',
            'texto' => 'Aceite y filtros de la referencia correcta para tu motor.'],
        ['icono' => '🛑', 'titulo' => 'Frenos', 'tipo' => 'ambos',
            'texto' => 'Pastillas, discos, bandas y líquido de frenos.'],
        ['icono' => '🔧', 'titulo' => 'Mantenimiento preventivo', 'tipo' => 'carro',
            'texto' => 'Revisión por kilometraje: correas, bujías, suspensión.'],
        ['icono' => '❄️', 'titulo' => 'Aire acondicionado', 'tipo' => 'carro',
            'texto' => 'Carga de gas, limpieza y diagnóstico del sistema.'],
        ['icono' => '⛓️', 'titulo' => 'Kit de arrastre', 'tipo' => 'moto',
            'texto' => 'Cadena, piñón y corona ajustados y lubricados.'],
        ['icono' => '⚡', 'titulo' => 'Sistema eléctrico', 'tipo' => 'ambos',
            'texto' => 'Batería, luces, arranque y diagnóstico por escáner.'],
    ],

    'razones' => [
        ['titulo' => '+10 años', 'texto' => 'de experiencia en carros y motos.'],
        ['titulo' => 'Garantía', 'texto' => 'en mano de obra y repuestos.'],
        ['titulo' => 'Cotización', 'texto' => 'gratis antes de cualquier trabajo.'],
    ],
];
