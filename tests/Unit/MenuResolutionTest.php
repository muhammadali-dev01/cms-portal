<?php

namespace Tests\Unit;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuResolutionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_prefers_a_dynamic_navigation_menu_for_the_current_page(): void
    {
        $user = User::factory()->create();
        $page = Page::create([
            'user_id' => $user->id,
            'title' => 'Departments',
            'slug' => 'departments',
            'content' => '',
            'status' => 'published',
        ]);

        $staticMenu = Menu::create([
            'name' => 'Main Navigation',
            'slug' => 'main-navigation',
            'kind' => 'navigation',
            'scope' => 'static',
            'is_default' => true,
        ]);

        MenuItem::create([
            'menu_id' => $staticMenu->id,
            'title' => 'Home',
            'label' => 'Home',
            'url' => '/home',
            'order' => 1,
            'sort_order' => 1,
        ]);

        $dynamicMenu = Menu::create([
            'name' => 'Departments Navigation',
            'slug' => 'departments-navigation',
            'kind' => 'navigation',
            'scope' => 'dynamic',
            'page_id' => $page->id,
        ]);

        MenuItem::create([
            'menu_id' => $dynamicMenu->id,
            'title' => 'Cardiology',
            'label' => 'Cardiology',
            'url' => '/pages/cardiology',
            'order' => 1,
            'sort_order' => 1,
        ]);

        $resolved = Menu::resolveForPage($page, 'navigation');

        $this->assertNotNull($resolved);
        $this->assertSame($dynamicMenu->id, $resolved->id);
        $this->assertStringContainsString('Cardiology', $resolved->renderNavigation($page));
    }

    public function test_it_falls_back_to_the_static_default_breadcrumb_menu(): void
    {
        $user = User::factory()->create();
        Page::create([
            'user_id' => $user->id,
            'title' => 'About Us',
            'slug' => 'about-us',
            'content' => '',
            'status' => 'published',
        ]);

        $breadcrumb = Menu::create([
            'name' => 'Default Breadcrumbs',
            'slug' => 'default-breadcrumbs',
            'kind' => 'breadcrumb',
            'scope' => 'static',
            'is_default' => true,
        ]);

        MenuItem::create([
            'menu_id' => $breadcrumb->id,
            'title' => 'Home',
            'label' => 'Home',
            'url' => '/',
            'order' => 1,
            'sort_order' => 1,
        ]);

        $resolved = Menu::resolveForPage(null, 'breadcrumb');

        $this->assertNotNull($resolved);
        $this->assertSame($breadcrumb->id, $resolved->id);
        $this->assertStringContainsString('aria-label="Breadcrumb"', $resolved->renderBreadcrumbs());
    }
}
