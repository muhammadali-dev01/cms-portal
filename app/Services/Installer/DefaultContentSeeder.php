<?php

namespace App\Services\Installer;

use App\Models\FooterTemplate;
use App\Models\HeaderTemplate;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class DefaultContentSeeder
{
    public function seed(User $admin): void
    {
        if (! Schema::hasTable('header_footer_templates')) {
            throw new RuntimeException('The template table is missing.');
        }

        if (! Schema::hasColumns('header_footer_templates', ['content', 'is_default', 'created_by', 'type'])) {
            throw new RuntimeException('The template table is missing required columns.');
        }

        if (! HeaderTemplate::where('is_default', true)->exists()) {
            HeaderTemplate::create([
                'name' => 'Default Header',
                'content' => [
                    'widgets' => [],
                    'settings' => [
                        'backgroundColor' => '#ffffff',
                        'containerWidth' => 'full',
                        'paddingTop' => 10,
                        'paddingBottom' => 10,
                        'paddingLeft' => 20,
                        'paddingRight' => 20,
                    ],
                    'globalStyles' => [],
                ],
                'is_default' => true,
                'created_by' => $admin->id,
            ]);
        }

        if (! FooterTemplate::where('is_default', true)->exists()) {
            FooterTemplate::create([
                'name' => 'Default Footer',
                'content' => [
                    'widgets' => [],
                    'settings' => [
                        'backgroundColor' => '#f3f4f6',
                        'containerWidth' => 'full',
                        'paddingTop' => 24,
                        'paddingBottom' => 24,
                        'paddingLeft' => 20,
                        'paddingRight' => 20,
                    ],
                    'globalStyles' => [],
                ],
                'is_default' => true,
                'created_by' => $admin->id,
            ]);
        }
    }
}
