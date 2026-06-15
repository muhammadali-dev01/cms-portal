<?php

namespace Tests\Unit\Installer;

use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../../../bootstrap/first_run.php';

class FirstRunBootstrapTest extends TestCase
{
    public function test_it_creates_a_missing_env_file_with_a_key(): void
    {
        $basePath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'cms-portal-first-run-'.uniqid('', true);
        mkdir($basePath, 0777, true);
        file_put_contents($basePath.DIRECTORY_SEPARATOR.'.env.example', "APP_NAME=\"CMS Portal\"\nAPP_ENV=production\nAPP_KEY=\nAPP_DEBUG=false\nAPP_URL=http://localhost\nCMS_INSTALLED=false\n");

        $originalAppEnv = getenv('APP_ENV');
        $originalAppKey = getenv('APP_KEY');
        $originalCmsInstalled = getenv('CMS_INSTALLED');
        $originalServerAppEnv = $_SERVER['APP_ENV'] ?? null;
        $originalServerAppKey = $_SERVER['APP_KEY'] ?? null;
        $originalServerCmsInstalled = $_SERVER['CMS_INSTALLED'] ?? null;
        $originalEnvAppEnv = $_ENV['APP_ENV'] ?? null;
        $originalEnvAppKey = $_ENV['APP_KEY'] ?? null;
        $originalEnvCmsInstalled = $_ENV['CMS_INSTALLED'] ?? null;

        try {
            cms_first_run_bootstrap($basePath, 'base64:'.base64_encode(str_repeat('a', 32)));

            $envContents = file_get_contents($basePath.DIRECTORY_SEPARATOR.'.env');

            $this->assertStringContainsString('APP_KEY=base64:'.base64_encode(str_repeat('a', 32)), $envContents);
            $this->assertStringContainsString('CMS_INSTALLED=false', $envContents);
        } finally {
            $this->restoreEnvironmentValue('APP_ENV', $originalAppEnv, $originalServerAppEnv, $originalEnvAppEnv);
            $this->restoreEnvironmentValue('APP_KEY', $originalAppKey, $originalServerAppKey, $originalEnvAppKey);
            $this->restoreEnvironmentValue('CMS_INSTALLED', $originalCmsInstalled, $originalServerCmsInstalled, $originalEnvCmsInstalled);

            unlink($basePath.DIRECTORY_SEPARATOR.'.env');
            unlink($basePath.DIRECTORY_SEPARATOR.'.env.example');
            rmdir($basePath);
        }
    }

    private function restoreEnvironmentValue(string $key, mixed $getenvValue, mixed $serverValue, mixed $envValue): void
    {
        if ($getenvValue === false) {
            putenv($key);
        } else {
            putenv($key.'='.$getenvValue);
        }

        if ($serverValue === null) {
            unset($_SERVER[$key]);
        } else {
            $_SERVER[$key] = $serverValue;
        }

        if ($envValue === null) {
            unset($_ENV[$key]);
        } else {
            $_ENV[$key] = $envValue;
        }
    }
}
