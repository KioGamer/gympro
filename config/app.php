<?php
/**
 * GymPro - Configuración General de la Aplicación
 */

return [
    'name'        => 'GymPro',
    'version'     => '1.0.0',
    'url'         => getenv('APP_URL') ?: 'http://localhost',
    'timezone'    => 'America/Tegucigalpa',
    'locale'      => 'es_HN',
    'debug'       => (bool)(getenv('APP_DEBUG') ?: false),
    'currency'    => 'HNL',
    'tax_rate'    => 15.00, // ISV Honduras 15%

    'security' => [
        'max_login_attempts'  => 3,
        'lockout_minutes'     => 15,
        'session_lifetime'    => 3600,  // 1 hora
        'csrf_token_lifetime' => 1800,  // 30 minutos
        'password_min_length' => 8,
    ],

    'upload' => [
        'max_size'    => 2 * 1024 * 1024, // 2MB
        'allowed_ext' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'],
        'path'        => __DIR__ . '/../public/uploads/',
    ],
];
