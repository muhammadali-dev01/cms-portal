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

        if ($baseUrl === '') {
            return '/'.$path;
        }

        return $path === '' ? $baseUrl : $baseUrl.'/'.$path;
    }
}
