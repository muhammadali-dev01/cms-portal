<?php

namespace Tests\Feature;

use Tests\TestCase;

class InstallPageTest extends TestCase
{
    public function test_the_install_page_shows_server_requirements(): void
    {
        $response = $this->get('/install');

        $response->assertOk();
        $response->assertSeeText('Server requirements');
        $response->assertSeeText('Install CMS');
    }
}
