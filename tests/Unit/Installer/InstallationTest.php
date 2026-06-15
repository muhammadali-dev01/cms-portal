<?php

namespace Tests\Unit\Installer;

use App\Models\Setting;
use App\Models\User;
use App\Support\Installation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstallationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_does_not_trust_the_installed_flag_without_install_markers(): void
    {
        config(['installer.installed' => true]);

        $this->assertFalse(Installation::complete());
    }

    public function test_it_detects_a_completed_installation_from_settings(): void
    {
        Setting::create([
            'key' => 'installed_at',
            'value' => now()->toDateTimeString(),
        ]);

        $this->assertTrue(Installation::complete());
    }

    public function test_it_reports_incomplete_when_no_install_signals_exist(): void
    {
        $this->assertFalse(Installation::complete());
    }

    public function test_it_does_not_treat_an_admin_user_as_a_completed_installation_by_itself(): void
    {
        User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertFalse(Installation::complete());
    }
}
