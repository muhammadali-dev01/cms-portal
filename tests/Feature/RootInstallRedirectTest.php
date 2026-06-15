<?php

namespace Tests\Feature;

use Tests\TestCase;

class RootInstallRedirectTest extends TestCase
{
    public function test_the_root_url_redirects_to_install_when_the_cms_is_not_installed(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/install');
    }
}
