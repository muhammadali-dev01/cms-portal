<?php

namespace App\Http\Middleware;

use App\Support\Installation;
use App\Support\CmsUrl;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCmsIsInstalled
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldBypass($request)) {
            return $next($request);
        }

        if (! Installation::complete()) {
            return redirect()->to(CmsUrl::path($request, 'install'));
        }

        return $next($request);
    }

    private function shouldBypass(Request $request): bool
    {
        return app()->runningUnitTests()
            || $request->is('install')
            || $request->is('install/*')
            || $request->is('up')
            || $request->is('build/*')
            || $request->is('favicon.ico')
            || $request->is('robots.txt');
    }
}
