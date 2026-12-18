<?php

use Illuminate\Support\Str;

return [
    'driver' => env('SESSION_DRIVER', 'file'),
    'lifetime' => (int) env('SESSION_LIFETIME', 120),
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => storage_path('framework/sessions'),
    'cookie' => Str::slug(env('APP_NAME', 'netrika'), '_') . '_session',
    'path' => '/',
    'http_only' => true,
    'same_site' => 'lax',
];

