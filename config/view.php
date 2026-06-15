<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Storage Paths
    |--------------------------------------------------------------------------
    |
    | Most templating systems load templates from disk and cache compiled
    | versions for performance. Here you may specify an array of paths that
    | should be checked for your views. We keep the app views directory and
    | the default Laravel package view location.
    |
    */

    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | Blade compiles views to PHP files before rendering them. Use a writable
    | temp directory so the project stays portable across machines and fresh
    | installs, while avoiding repo-local rename issues on Windows.
    |
    */

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        sys_get_temp_dir().DIRECTORY_SEPARATOR.'cms-portal-views'
    ),

];
