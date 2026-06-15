<?php

return [
    'installed' => env('CMS_INSTALLED', false),

    'version' => env('CMS_VERSION', '1.0.0'),

    'env_path' => base_path('.env'),

    'env_example_path' => base_path('.env.example'),

    'requirements' => [
        'php_version' => '8.3.0',
        'extensions' => [
            'pdo',
            'pdo_mysql',
            'mbstring',
            'openssl',
            'tokenizer',
            'xml',
            'ctype',
            'json',
            'fileinfo',
            'curl',
        ],
        'writable_paths' => [
            'storage' => storage_path(),
            'bootstrap_cache' => base_path('bootstrap/cache'),
        ],
    ],

    'defaults' => [
        'site_name' => env('APP_NAME', 'CMS Portal'),
        'site_description' => 'A freshly installed CMS website.',
        'posts_per_page' => 10,
        'database_connection' => 'mysql',
        'database_host' => '127.0.0.1',
        'database_port' => '3306',
    ],

    'database' => [
        'drivers' => ['mysql', 'mariadb'],
        'required_tables' => [
            'users',
            'settings',
            'header_footer_templates',
        ],
    ],
];
