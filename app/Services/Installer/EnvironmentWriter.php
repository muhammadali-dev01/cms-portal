<?php

namespace App\Services\Installer;

use RuntimeException;

class EnvironmentWriter
{
    /**
     * @param array<string, mixed> $data
     */
    public function write(array $data, bool $installed): void
    {
        $path = config('installer.env_path');
        $contents = file_exists($path)
            ? (string) file_get_contents($path)
            : $this->defaultEnvironment();
        $appUrl = $this->detectApplicationUrl();

        $values = [
            'APP_NAME' => $data['site_name'],
            'APP_ENV' => config('app.env', 'production'),
            'APP_KEY' => config('app.key') ?: 'base64:'.base64_encode(random_bytes(32)),
            'APP_DEBUG' => config('app.debug', false) ? 'true' : 'false',
            'APP_URL' => $appUrl,
            'CMS_INSTALLED' => $installed ? 'true' : 'false',
            'CMS_VERSION' => config('installer.version'),
            'DB_CONNECTION' => $data['db_connection'],
            'DB_HOST' => $data['db_host'],
            'DB_PORT' => (string) $data['db_port'],
            'DB_DATABASE' => $data['db_database'],
            'DB_USERNAME' => $data['db_username'],
            'DB_PASSWORD' => $data['db_password'] ?? '',
        ];

        foreach ($values as $key => $value) {
            $contents = $this->setEnvironmentValue($contents, $key, (string) $value);
        }

        $targetDirectory = dirname($path);

        if (! file_exists($path) && ! is_writable($targetDirectory)) {
            throw new RuntimeException('The project root is not writable, so .env cannot be created.');
        }

        if (file_exists($path) && ! is_writable($path)) {
            throw new RuntimeException('.env exists but is not writable.');
        }

        if (file_put_contents($path, $contents) === false) {
            throw new RuntimeException('Unable to write the environment file.');
        }
    }

    private function defaultEnvironment(): string
    {
        $examplePath = config('installer.env_example_path');

        if (file_exists($examplePath)) {
            return (string) file_get_contents($examplePath);
        }

        return "APP_NAME=\"CMS Portal\"\nAPP_ENV=production\nAPP_KEY=\nAPP_DEBUG=false\nAPP_URL=http://localhost\nCMS_INSTALLED=false\nDB_CONNECTION=mysql\nDB_HOST=127.0.0.1\nDB_PORT=3306\nDB_DATABASE=cms_portal\nDB_USERNAME=root\nDB_PASSWORD=\nSESSION_DRIVER=file\nSESSION_LIFETIME=120\nQUEUE_CONNECTION=sync\nCACHE_STORE=file\n";
    }

    private function setEnvironmentValue(string $contents, string $key, string $value): string
    {
        $encodedValue = $this->encodeEnvironmentValue($value);
        $pattern = '/^'.preg_quote($key, '/').'=.*/m';

        if (preg_match($pattern, $contents) === 1) {
            return (string) preg_replace($pattern, $key.'='.$encodedValue, $contents);
        }

        return rtrim($contents).PHP_EOL.$key.'='.$encodedValue.PHP_EOL;
    }

    private function encodeEnvironmentValue(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (preg_match('/\s|#|"|\'/', $value) === 1) {
            return '"'.str_replace('"', '\\"', $value).'"';
        }

        return $value;
    }

    private function detectApplicationUrl(): string
    {
        $scheme = $this->detectRequestScheme();
        $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';
        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $basePath = trim(str_replace('/index.php', '', dirname($scriptName)), '/');

        if ($host === '') {
            $configuredUrl = config('app.url');

            return is_string($configuredUrl) && $configuredUrl !== ''
                ? $configuredUrl
                : 'http://localhost';
        }

        $detected = $scheme.'://'.$host;

        if ($basePath !== '' && $basePath !== '.') {
            $detected .= '/'.$basePath;
        }

        return $detected;
    }

    private function detectRequestScheme(): string
    {
        if (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return 'https';
        }

        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return 'https';
        }

        return 'http';
    }
}
