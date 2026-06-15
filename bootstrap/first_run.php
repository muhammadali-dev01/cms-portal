<?php

if (! function_exists('cms_first_run_bootstrap')) {
    function cms_first_run_bootstrap(string $basePath, ?string $generatedKey = null): void
    {
        $envPath = $basePath.DIRECTORY_SEPARATOR.'.env';
        $examplePath = $basePath.DIRECTORY_SEPARATOR.'.env.example';

        $contents = file_exists($envPath)
            ? (string) file_get_contents($envPath)
            : (file_exists($examplePath) ? (string) file_get_contents($examplePath) : cms_first_run_default_environment());

        $contents = cms_first_run_set_value($contents, 'APP_KEY', cms_first_run_normalize_key(
            cms_first_run_existing_value($contents, 'APP_KEY'),
            $generatedKey
        ));
        $contents = cms_first_run_set_value($contents, 'CMS_INSTALLED', cms_first_run_existing_value($contents, 'CMS_INSTALLED', 'false') ?: 'false');
        $contents = cms_first_run_set_value($contents, 'APP_NAME', cms_first_run_existing_value($contents, 'APP_NAME', 'CMS Portal'));
        $contents = cms_first_run_set_value($contents, 'APP_ENV', cms_first_run_existing_value($contents, 'APP_ENV', 'production'));
        $contents = cms_first_run_set_value($contents, 'APP_DEBUG', cms_first_run_existing_value($contents, 'APP_DEBUG', 'false'));
        $contents = cms_first_run_set_value($contents, 'APP_URL', cms_first_run_detect_application_url(
            cms_first_run_existing_value($contents, 'APP_URL', 'http://localhost')
        ));

        if (! cms_first_run_env_ready($envPath, $contents)) {
            cms_first_run_inject_runtime_environment($contents);
            return;
        }

        file_put_contents($envPath, $contents);
        cms_first_run_inject_runtime_environment($contents);
    }

    function cms_first_run_env_ready(string $envPath, string $contents): bool
    {
        if (file_exists($envPath) && ! is_writable($envPath)) {
            return false;
        }

        if (! file_exists($envPath) && ! is_writable(dirname($envPath))) {
            return false;
        }

        return $contents !== '';
    }

    function cms_first_run_normalize_key(?string $key, ?string $generatedKey): string
    {
        $key = trim((string) $key);

        if ($key !== '') {
            return $key;
        }

        if (is_string($generatedKey) && $generatedKey !== '') {
            return $generatedKey;
        }

        return 'base64:'.base64_encode(random_bytes(32));
    }

    function cms_first_run_existing_value(string $contents, string $key, string $default = ''): string
    {
        if (preg_match('/^'.preg_quote($key, '/').'=(.*)$/m', $contents, $matches) !== 1) {
            return $default;
        }

        $value = trim($matches[1]);

        if ($value === '') {
            return $default;
        }

        if (str_starts_with($value, '"') && str_ends_with($value, '"')) {
            $value = substr($value, 1, -1);
        }

        return $value;
    }

    function cms_first_run_set_value(string $contents, string $key, string $value): string
    {
        $encodedValue = cms_first_run_encode_value($value);
        $pattern = '/^'.preg_quote($key, '/').'=.*/m';

        if (preg_match($pattern, $contents) === 1) {
            return (string) preg_replace($pattern, $key.'='.$encodedValue, $contents);
        }

        return rtrim($contents).PHP_EOL.$key.'='.$encodedValue.PHP_EOL;
    }

    function cms_first_run_encode_value(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (preg_match('/\s|#|"|\'/', $value) === 1) {
            return '"'.str_replace('"', '\\"', $value).'"';
        }

        return $value;
    }

    function cms_first_run_default_environment(): string
    {
        return "APP_NAME=\"CMS Portal\"\nAPP_ENV=production\nAPP_KEY=\nAPP_DEBUG=false\nAPP_URL=http://localhost\nCMS_INSTALLED=false\nDB_CONNECTION=mysql\nDB_HOST=127.0.0.1\nDB_PORT=3306\nDB_DATABASE=cms_portal\nDB_USERNAME=root\nDB_PASSWORD=\n";
    }

    function cms_first_run_detect_application_url(string $fallback): string
    {
        $scheme = cms_first_run_detect_request_scheme();
        $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';
        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $basePath = trim(str_replace('/index.php', '', dirname($scriptName)), '/');

        if ($host === '') {
            return $fallback;
        }

        $detected = $scheme.'://'.$host;

        if ($basePath !== '' && $basePath !== '.') {
            $detected .= '/'.$basePath;
        }

        $detected = preg_replace('#(?<!:)//+#', '/', $detected) ?? $detected;

        return rtrim($detected !== '' ? $detected : $fallback, "/\\");
    }

    function cms_first_run_detect_request_scheme(): string
    {
        if (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return 'https';
        }

        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return 'https';
        }

        return 'http';
    }

    function cms_first_run_inject_runtime_environment(string $contents): void
    {
        foreach (preg_split('/\r\n|\r|\n/', $contents) ?: [] as $line) {
            if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $value = trim($value);

            if (str_starts_with($value, '"') && str_ends_with($value, '"')) {
                $value = substr($value, 1, -1);
            }

            putenv($key.'='.$value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}
