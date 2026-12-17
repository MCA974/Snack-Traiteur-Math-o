<?php
declare(strict_types=1);

use Cake\Database\Driver\Postgres;
use function Cake\Core\env;

$databaseUrl = env('DATABASE_URL', null);
if (is_string($databaseUrl) && str_starts_with($databaseUrl, 'postgresql://')) {
    $databaseUrl = 'postgres://' . substr($databaseUrl, 13);
}

return [
    'debug' => filter_var(env('DEBUG', false), FILTER_VALIDATE_BOOLEAN),

    'App' => [
        'fullBaseUrl' => env('APP_FULL_BASE_URL', env('RENDER_EXTERNAL_URL', false)),
    ],

    'Security' => [
        'salt' => env('SECURITY_SALT'),
    ],

    'Datasources' => [
        'default' => [
            'driver' => Postgres::class,
            'encoding' => 'utf8',
            'timezone' => 'UTC',
            'url' => $databaseUrl,
        ],
    ],
];
