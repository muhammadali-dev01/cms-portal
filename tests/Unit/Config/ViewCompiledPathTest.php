<?php

namespace Tests\Unit\Config;

use Tests\TestCase;

class ViewCompiledPathTest extends TestCase
{
    public function test_it_uses_the_portable_storage_view_cache_path(): void
    {
        $this->assertSame(
            sys_get_temp_dir().DIRECTORY_SEPARATOR.'cms-portal-views',
            config('view.compiled')
        );
    }
}
