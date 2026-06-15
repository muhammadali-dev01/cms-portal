<?php

namespace Database\Seeders;

use App\Models\ActiveThemeAssignment;
use App\Models\Theme;
use App\Services\ThemeNormalizer;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $normalizer = app(ThemeNormalizer::class);
        $currentActiveSlug = Theme::where('is_active', true)->value('slug');

        $themes = [
            [
                'name' => 'Default',
                'slug' => 'default',
                'description' => 'Clean, neutral theme. Good starting point.',
                'tokens' => [
                    'color_primary' => '#6366f1',
                    'color_secondary' => '#8b5cf6',
                    'color_accent' => '#f59e0b',
                    'color_bg' => '#ffffff',
                    'color_surface' => '#f8fafc',
                    'color_text' => '#1e293b',
                    'color_text_muted' => '#64748b',
                    'color_border' => '#e2e8f0',
                    'font_heading' => 'Inter',
                    'font_body' => 'Inter',
                    'font_size_base' => '16px',
                    'border_radius' => '8px',
                    'border_radius_lg' => '16px',
                    'spacing_unit' => '1rem',
                    'shadow' => '0 1px 3px rgba(0,0,0,0.1)',
                ],
                'widgets' => [
                    'hero_bg' => '#6366f1',
                    'hero_text' => '#ffffff',
                    'card_radius' => '12px',
                    'button_style' => 'filled',
                    'button_radius' => '8px',
                ],
                'assets' => [
                    'css' => [],
                    'js' => [],
                    'fonts' => ['https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap'],
                ],
            ],
            [
                'name' => 'Aura',
                'slug' => 'aura',
                'description' => 'Premium violet theme with soft surfaces and refined typography.',
                'tokens' => [
                    'color_primary' => '#7c3aed',
                    'color_secondary' => '#a855f7',
                    'color_accent' => '#f59e0b',
                    'color_bg' => '#faf9ff',
                    'color_surface' => '#f3f0ff',
                    'color_text' => '#1e1b4b',
                    'color_text_muted' => '#6d6a8a',
                    'color_border' => '#ddd6fe',
                    'font_heading' => 'Playfair Display',
                    'font_body' => 'Inter',
                    'font_size_base' => '16px',
                    'border_radius' => '10px',
                    'border_radius_lg' => '20px',
                    'spacing_unit' => '1rem',
                    'shadow' => '0 4px 16px rgba(124,58,237,0.12)',
                ],
                'widgets' => [
                    'hero_bg' => '#7c3aed',
                    'hero_text' => '#ffffff',
                    'card_radius' => '16px',
                    'button_style' => 'filled',
                    'button_radius' => '10px',
                ],
                'assets' => [
                    'css' => [],
                    'js' => [],
                    'fonts' => ['https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap'],
                ],
            ],
            [
                'name' => 'Obsidian',
                'slug' => 'obsidian',
                'description' => 'Dark, bold theme with orange highlights.',
                'tokens' => [
                    'color_primary' => '#f97316',
                    'color_secondary' => '#fb923c',
                    'color_accent' => '#fbbf24',
                    'color_bg' => '#0f0f0f',
                    'color_surface' => '#1a1a1a',
                    'color_text' => '#f1f5f9',
                    'color_text_muted' => '#94a3b8',
                    'color_border' => '#2d2d2d',
                    'font_heading' => 'Space Grotesk',
                    'font_body' => 'Inter',
                    'font_size_base' => '16px',
                    'border_radius' => '6px',
                    'border_radius_lg' => '12px',
                    'spacing_unit' => '1rem',
                    'shadow' => '0 4px 20px rgba(0,0,0,0.5)',
                ],
                'widgets' => [
                    'hero_bg' => '#1a1a1a',
                    'hero_text' => '#f97316',
                    'card_radius' => '8px',
                    'button_style' => 'outlined',
                    'button_radius' => '6px',
                ],
                'assets' => [
                    'css' => [],
                    'js' => [],
                    'fonts' => ['https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500&display=swap'],
                ],
            ],
            [
                'name' => 'Ember',
                'slug' => 'ember',
                'description' => 'Warm red and amber theme for editorial and business sites.',
                'tokens' => [
                    'color_primary' => '#dc2626',
                    'color_secondary' => '#ea580c',
                    'color_accent' => '#f59e0b',
                    'color_bg' => '#fffbf5',
                    'color_surface' => '#fef3e2',
                    'color_text' => '#1c1917',
                    'color_text_muted' => '#78716c',
                    'color_border' => '#fde68a',
                    'font_heading' => 'Merriweather',
                    'font_body' => 'Source Sans 3',
                    'font_size_base' => '16px',
                    'border_radius' => '4px',
                    'border_radius_lg' => '8px',
                    'spacing_unit' => '1rem',
                    'shadow' => '0 2px 8px rgba(220,38,38,0.1)',
                ],
                'widgets' => [
                    'hero_bg' => '#dc2626',
                    'hero_text' => '#ffffff',
                    'card_radius' => '6px',
                    'button_style' => 'filled',
                    'button_radius' => '4px',
                ],
                'assets' => [
                    'css' => [],
                    'js' => [],
                    'fonts' => ['https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Source+Sans+3:wght@400;600&display=swap'],
                ],
            ],
        ];

        foreach ($themes as $themeData) {
            $config = [
                'meta' => [
                    'name' => $themeData['name'],
                    'version' => '1.0',
                    'source_type' => 'builtin',
                ],
                'tokens' => $themeData['tokens'],
                'layout' => [
                    'header_template_id' => null,
                    'footer_template_id' => null,
                    'max_width' => '1280px',
                    'sidebar' => 'none',
                ],
                'widgets' => $themeData['widgets'],
                'assets' => $themeData['assets'],
            ];

            $isActive = $currentActiveSlug
                ? $themeData['slug'] === $currentActiveSlug
                : $themeData['slug'] === 'default';

            Theme::updateOrCreate(
                ['slug' => $themeData['slug']],
                [
                    'name' => $themeData['name'],
                    'description' => $themeData['description'],
                    'version' => '1.0.0',
                    'author' => 'CMS Portal',
                    'screenshot' => 'themes/'.$themeData['slug'].'/screenshot.png',
                    'settings' => $normalizer->legacySettingsFromContract($config),
                    'draft_config' => $config,
                    'published_config' => $config,
                    'is_builtin' => true,
                    'is_active' => $isActive,
                    'source_type' => 'builtin',
                    'status' => 'published',
                    'theme_path' => 'themes/'.$themeData['slug'],
                ]
            );
        }

        $active = Theme::where('is_active', true)->first();
        if ($active) {
            ActiveThemeAssignment::updateOrCreate(
                ['scope' => 'site'],
                [
                    'theme_id' => $active->id,
                    'activated_by' => 0,
                    'activated_at' => now(),
                    'is_active' => true,
                ]
            );
        }
    }
}
