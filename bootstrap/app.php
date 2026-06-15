<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminMiddleware;   // <-- Import your middleware
use App\Http\Middleware\EnsureCmsIsInstalled;
use App\Http\Middleware\LogUserActivity;
use App\Http\Middleware\PermissionMiddleware;

foreach ([
    'APP_SERVICES_CACHE' => sys_get_temp_dir().DIRECTORY_SEPARATOR.'cms-portal-services.php',
    'APP_PACKAGES_CACHE' => sys_get_temp_dir().DIRECTORY_SEPARATOR.'cms-portal-packages.php',
    'VIEW_COMPILED_PATH' => sys_get_temp_dir().DIRECTORY_SEPARATOR.'cms-portal-views',
] as $cacheKey => $cachePath) {
    if ($cacheKey === 'VIEW_COMPILED_PATH' && ! is_dir($cachePath)) {
        @mkdir($cachePath, 0777, true);
    }

    putenv($cacheKey.'='.$cachePath);
    $_SERVER[$cacheKey] = $cachePath;
    $_ENV[$cacheKey] = $cachePath;
}

 $app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(EnsureCmsIsInstalled::class);

        $middleware->alias([
            'admin.auth' => AdminMiddleware::class,   // <-- Register alias
            'activity' => LogUserActivity::class,
            'permission' => PermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();

$app->addAbsoluteCachePathPrefix('C:');

return $app;
