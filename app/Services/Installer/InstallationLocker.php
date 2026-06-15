<?php

namespace App\Services\Installer;

use App\Models\Setting;

class InstallationLocker
{
    public function __construct(
        private readonly EnvironmentWriter $environmentWriter
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function lock(array $data): void
    {
        $this->environmentWriter->write($data, true);

        Setting::setValue('site_name', $data['site_name']);
        Setting::setValue('site_description', $data['site_description'] ?? '');
        Setting::setValue('admin_email', $data['admin_email']);
        Setting::setValue('posts_per_page', config('installer.defaults.posts_per_page', 10));
        Setting::setValue('installed_at', now()->toDateTimeString());
        Setting::setValue('installed_version', config('installer.version'));
    }
}
