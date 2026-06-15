<?php

namespace Tests\Unit\Installer;

use App\Services\Installer\RequirementChecker;
use Tests\TestCase;

class RequirementCheckerTest extends TestCase
{
    public function test_it_returns_a_structured_requirement_list(): void
    {
        $checker = new RequirementChecker();
        $requirements = $checker->checks();

        $this->assertNotEmpty($requirements);
        $this->assertArrayHasKey('key', $requirements[0]);
        $this->assertArrayHasKey('label', $requirements[0]);
        $this->assertArrayHasKey('passed', $requirements[0]);
        $this->assertArrayHasKey('details', $requirements[0]);
        $this->assertIsBool($checker->allPass());
    }
}
