<?php

namespace Tests\Unit\Support;

use App\Support\CmsUrl;
use Illuminate\Http\Request;
use Tests\TestCase;

class CmsUrlTest extends TestCase
{
    public function test_it_builds_a_subfolder_aware_path(): void
    {
        $request = Request::create(
            '/cms-portal/',
            'GET',
            [],
            [],
            [],
            [
                'SCRIPT_NAME' => '/cms-portal/index.php',
                'PHP_SELF' => '/cms-portal/index.php',
                'REQUEST_URI' => '/cms-portal/',
            ]
        );

        $this->assertSame('/cms-portal/install', CmsUrl::path($request, 'install'));
    }

    public function test_it_builds_a_root_path_when_the_application_is_served_from_web_root(): void
    {
        $request = Request::create('/', 'GET');

        $this->assertSame('/install', CmsUrl::path($request, 'install'));
    }
}
