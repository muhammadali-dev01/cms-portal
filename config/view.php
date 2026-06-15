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
    | Blade compiles views to PHP files before rendering them. On this Windows
    | setup, repo-local rename operations are restricted, so compiled views are
    | stored in a writable temp directory instead of storage/framework/views.
    |
    */

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        'C:/Users/malik/AppData/Local/Temp/cms-portal-views'
    ),

];
