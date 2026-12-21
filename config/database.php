<?php

$sslCa = env('MYSQL_ATTR_SSL_CA');
if ($sslCa) {
    if (! file_exists($sslCa) && file_exists(base_path($sslCa))) {
        $sslCa = base_path($sslCa);
    } elseif (! file_exists($sslCa) && file_exists(base_path('certs/ca.pem'))) {
        $sslCa = base_path('certs/ca.pem');
    }
}

return [
    'default' => env('DB_CONNECTION', 'mysql'),

    'connections' => [
        'mysql' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'netrika'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => $sslCa,
                PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => $sslCa ? true : null,
            ], static fn ($v) => $v !== null && $v !== '') : [],
        ],
    ],

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],
];
