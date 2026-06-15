<?php

namespace App\Services\Installer;

class RequirementChecker
{
    /**
     * @return array<int, array{key:string,label:string,passed:bool,details:string}>
     */
    public function checks(): array
    {
        $requirements = config('installer.requirements', []);
        $minimumPhpVersion = (string) ($requirements['php_version'] ?? '8.3.0');
        $requiredExtensions = (array) ($requirements['extensions'] ?? []);
        $writablePaths = (array) ($requirements['writable_paths'] ?? []);

        $missingExtensions = array_values(array_filter(
            $requiredExtensions,
            static fn (string $extension): bool => ! extension_loaded($extension)
        ));

        $envPath = config('installer.env_path', base_path('.env'));
        $envWritable = file_exists($envPath)
            ? is_writable($envPath)
            : is_writable(dirname($envPath));

        return [
            [
                'key' => 'php_version',
                'label' => 'PHP version',
                'passed' => version_compare(PHP_VERSION, $minimumPhpVersion, '>='),
                'details' => sprintf('Running %s, requires %s or newer.', PHP_VERSION, $minimumPhpVersion),
            ],
            [
                'key' => 'extensions',
                'label' => 'Required extensions',
                'passed' => $missingExtensions === [],
                'details' => $missingExtensions === []
                    ? 'All required extensions are loaded.'
                    : 'Missing: '.implode(', ', $missingExtensions),
            ],
            [
                'key' => 'storage',
                'label' => 'storage directory writable',
                'passed' => is_writable($writablePaths['storage'] ?? storage_path()),
                'details' => is_writable($writablePaths['storage'] ?? storage_path())
                    ? 'storage/ can be written to.'
                    : 'storage/ is not writable.',
            ],
            [
                'key' => 'bootstrap_cache',
                'label' => 'bootstrap/cache writable',
                'passed' => is_writable($writablePaths['bootstrap_cache'] ?? base_path('bootstrap/cache')),
                'details' => is_writable($writablePaths['bootstrap_cache'] ?? base_path('bootstrap/cache'))
                    ? 'bootstrap/cache can be written to.'
                    : 'bootstrap/cache is not writable.',
            ],
            [
                'key' => 'environment',
                'label' => file_exists($envPath) ? '.env writable' : 'project root writable',
                'passed' => $envWritable,
                'details' => file_exists($envPath)
                    ? ($envWritable ? '.env can be updated in place.' : '.env exists but is not writable.')
                    : ($envWritable ? 'The project root can create .env.' : 'The project root cannot create .env.'),
            ],
        ];
    }

    public function allPass(): bool
    {
        foreach ($this->checks() as $check) {
            if (! $check['passed']) {
                return false;
            }
        }

        return true;
    }

    public function failureMessage(): string
    {
        $failed = array_values(array_filter(
            $this->checks(),
            static fn (array $check): bool => ! $check['passed']
        ));

        if ($failed === []) {
            return '';
        }

        return 'Server requirements are not ready for installation: '
            .implode(', ', array_map(static fn (array $check): string => $check['label'], $failed))
            .'.';
    }
}
