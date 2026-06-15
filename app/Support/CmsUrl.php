<?php

namespace App\Support;

use Illuminate\Http\Request;

class CmsUrl
{
    public static function path(Request $request, string $path = ''): string
    {
        $baseUrl = str_replace('/index.php', '', (string) $request->getBaseUrl());
        $baseUrl = rtrim($baseUrl, '/');

        if ($baseUrl === '' || $baseUrl === '.') {
            $scriptName = str_replace('\\', '/', (string) $request->server('SCRIPT_NAME', ''));

            if ($scriptName !== '') {
                $baseUrl = '/'.trim(str_replace('/index.php', '', dirname($scriptName)), '/');
            }
        }

        $path = ltrim($path, '/');

        $url = $baseUrl === ''
            ? '/'.$path
            : ($path === '' ? $baseUrl : $baseUrl.'/'.$path);

        $url = preg_replace('#(?<!:)//+#', '/', $url) ?? $url;

        if ($baseUrl === '') {
            return $url === '' ? '/' : $url;
        }

        return $url === '' ? '/' : $url;
    }
}
