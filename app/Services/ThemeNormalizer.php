<?php

namespace App\Services;

use App\Models\Theme;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ThemeNormalizer
{
    public function resolveFromBuiltIn(Theme $theme): array
    {
        return $this->normalizeContract(
            $theme->published_config ?: $theme->settings ?: [],
            [
                'name' => $theme->name,
                'version' => $theme->version,
                'source_type' => $theme->source_type ?? 'builtin',
            ]
        );
    }

    public function resolveFromZip(string $extractPath, array $meta = []): array
    {
        $json = $this->readThemeJson($extractPath);
        $contract = $this->normalizeContract($json, $meta);

        $cssFile = $this->findMainCss($extractPath);
        if ($cssFile) {
            $contract['tokens'] = array_replace(
                $contract['tokens'],
                $this->extractCssVariables($cssFile),
                $this->extractCommonCssTokens($cssFile)
            );

            $relativeCss = $this->relativePath($extractPath, $cssFile);
            if (! in_array($relativeCss, $contract['assets']['css'], true)) {
                array_unshift($contract['assets']['css'], $relativeCss);
            }
        }

        foreach ($this->findAssetFiles($extractPath, ['js']) as $jsFile) {
            $relative = $this->relativePath($extractPath, $jsFile);
            if (! in_array($relative, $contract['assets']['js'], true)) {
                $contract['assets']['js'][] = $relative;
            }
        }

        foreach ($this->findAssetFiles($extractPath, ['woff', 'woff2', 'ttf', 'otf', 'eot']) as $fontFile) {
            $relative = $this->relativePath($extractPath, $fontFile);
            if (! in_array($relative, $contract['assets']['fonts'], true)) {
                $contract['assets']['fonts'][] = $relative;
            }
        }

        return $contract;
    }

    public function resolveFromBuilder(Theme $theme, array $builderChanges): array
    {
        return array_replace_recursive(
            $this->normalizeContract($theme->published_config ?: $theme->settings ?: [], [
                'name' => $theme->name,
                'version' => $theme->version,
                'source_type' => $theme->source_type ?? 'custom',
            ]),
            $builderChanges
        );
    }

    public function defaults(array $meta = []): array
    {
        return [
            'meta' => array_replace([
                'name' => 'Untitled Theme',
                'version' => '1.0.0',
                'source_type' => 'imported',
            ], array_filter($meta, fn ($value) => $value !== null && $value !== '')),
            'tokens' => [
                'color_primary' => '#0ea5e9',
                'color_secondary' => '#8b5cf6',
                'color_accent' => '#f59e0b',
                'color_bg' => '#ffffff',
                'color_text' => '#1e293b',
                'font_heading' => 'Inter, sans-serif',
                'font_body' => 'Inter, sans-serif',
                'font_size_base' => '16px',
                'border_radius' => '8px',
                'spacing_unit' => '1rem',
            ],
            'layout' => [
                'header_template_id' => null,
                'footer_template_id' => null,
                'max_width' => '1280px',
                'sidebar' => 'none',
            ],
            'widgets' => [
                'hero_default_bg' => '#0ea5e9',
                'card_border_radius' => '12px',
                'button_style' => 'filled',
            ],
            'assets' => [
                'css' => [],
                'js' => [],
                'fonts' => [],
            ],
        ];
    }

    public function legacySettingsFromContract(array $contract): array
    {
        $tokens = $contract['tokens'] ?? [];

        return [
            'colors' => [
                'primary' => $tokens['color_primary'] ?? '#0ea5e9',
                'secondary' => $tokens['color_secondary'] ?? '#8b5cf6',
                'accent' => $tokens['color_accent'] ?? '#f59e0b',
                'background' => $tokens['color_bg'] ?? '#ffffff',
                'text' => $tokens['color_text'] ?? '#1e293b',
                'header_bg' => $tokens['color_header_bg'] ?? ($tokens['color_bg'] ?? '#ffffff'),
                'footer_bg' => $tokens['color_footer_bg'] ?? '#f8fafc',
            ],
            'fonts' => [
                'heading' => $tokens['font_heading'] ?? 'Inter, sans-serif',
                'body' => $tokens['font_body'] ?? 'Inter, sans-serif',
                'heading_weight' => $tokens['font_heading_weight'] ?? '700',
                'body_size' => $tokens['font_size_base'] ?? '16px',
            ],
            'layout' => [
                'container' => (($contract['layout']['max_width'] ?? '1280px') === '100%') ? 'full-width' : 'boxed',
                'sidebar' => $contract['layout']['sidebar'] ?? 'none',
                'header_style' => $contract['layout']['header_style'] ?? 'centered',
                'footer_columns' => $contract['layout']['footer_columns'] ?? 4,
            ],
            'theme_contract' => $contract,
        ];
    }

    public function resolveFromVersionContent(array $content, Theme $theme): array
    {
        $meta = [
            'name' => $theme->name,
            'version' => $theme->version,
            'source_type' => $theme->source_type ?? 'custom',
        ];

        if (isset($content['tokens']) || isset($content['meta'])) {
            return $this->normalizeContract($content, $meta);
        }

        foreach (['published_config', 'draft_config'] as $key) {
            if (! empty($content[$key]) && is_array($content[$key])) {
                $nested = $content[$key];
                if (isset($nested['tokens']) || isset($nested['meta'])) {
                    return $this->normalizeContract($nested, $meta);
                }
            }
        }

        if (! empty($content['settings']) && is_array($content['settings'])) {
            return $this->normalizeContract(['settings' => $content['settings']], $meta);
        }

        return $this->normalizeContract($content, $meta);
    }

    public function resolveWithParent(Theme $theme, ?array $config = null): array
    {
        $source = $config ?? $theme->published_config ?? $theme->settings ?? [];
        $source = is_array($source) ? $source : [];

        $meta = [
            'name' => $theme->name,
            'version' => $theme->version,
            'source_type' => $theme->source_type ?? 'custom',
        ];

        $parentSlug = $source['meta']['parent_slug'] ?? null;
        if ($parentSlug && $parentSlug !== $theme->slug) {
            $parent = Theme::where('slug', $parentSlug)->first();
            if ($parent) {
                $parentContract = $this->normalizeContract(
                    $parent->published_config ?? $parent->settings ?? [],
                    [
                        'name' => $parent->name,
                        'version' => $parent->version,
                        'source_type' => $parent->source_type ?? 'builtin',
                    ]
                );

                $overrides = [];
                foreach (['meta', 'tokens', 'layout', 'widgets', 'assets'] as $section) {
                    if (! empty($source[$section]) && is_array($source[$section])) {
                        $overrides[$section] = $source[$section];
                    }
                }

                if ($overrides !== []) {
                    return array_replace_recursive($parentContract, $overrides);
                }

                return array_replace_recursive(
                    $parentContract,
                    $this->normalizeContract($source, $meta)
                );
            }
        }

        return $this->normalizeContract($source, $meta);
    }

    private function normalizeContract(array $input, array $meta = []): array
    {
        $contract = $this->defaults($meta);

        if (isset($input['meta']) || isset($input['tokens']) || isset($input['layout']) || isset($input['widgets']) || isset($input['assets'])) {
            return array_replace_recursive($contract, Arr::only($input, ['meta', 'tokens', 'layout', 'widgets', 'assets']));
        }

        $colors = $input['settings']['colors'] ?? $input['colors'] ?? [];
        $fonts = $input['settings']['fonts'] ?? $input['fonts'] ?? [];
        $layout = $input['settings']['layout'] ?? $input['layout'] ?? [];

        $contract['meta'] = array_replace($contract['meta'], array_filter([
            'name' => $input['name'] ?? null,
            'version' => $input['version'] ?? null,
            'source_type' => $input['source_type'] ?? null,
        ]));

        $contract['tokens'] = array_replace($contract['tokens'], array_filter([
            'color_primary' => $colors['primary'] ?? null,
            'color_secondary' => $colors['secondary'] ?? null,
            'color_accent' => $colors['accent'] ?? null,
            'color_bg' => $colors['background'] ?? null,
            'color_text' => $colors['text'] ?? null,
            'color_header_bg' => $colors['header_bg'] ?? null,
            'color_footer_bg' => $colors['footer_bg'] ?? null,
            'font_heading' => $fonts['heading'] ?? null,
            'font_body' => $fonts['body'] ?? null,
            'font_heading_weight' => $fonts['heading_weight'] ?? null,
            'font_size_base' => $fonts['body_size'] ?? null,
        ]));

        $contract['layout'] = array_replace($contract['layout'], array_filter([
            'sidebar' => $layout['sidebar'] ?? null,
            'header_style' => $layout['header_style'] ?? null,
            'footer_columns' => $layout['footer_columns'] ?? null,
        ], fn ($value) => $value !== null));

        return $contract;
    }

    private function readThemeJson(string $extractPath): array
    {
        foreach ($this->allFiles($extractPath) as $file) {
            if (strtolower(basename($file)) === 'theme.json') {
                return json_decode(file_get_contents($file), true) ?: [];
            }
        }

        return [];
    }

    private function findMainCss(string $extractPath): ?string
    {
        $candidates = $this->findAssetFiles($extractPath, ['css']);
        if ($candidates === []) {
            return null;
        }

        usort($candidates, function (string $a, string $b) use ($extractPath): int {
            return $this->assetScore($extractPath, $b) <=> $this->assetScore($extractPath, $a);
        });

        return $candidates[0];
    }

    private function extractCssVariables(string $cssPath): array
    {
        $css = file_get_contents($cssPath) ?: '';
        $tokens = [];

        if (preg_match_all('/--([a-zA-Z0-9_-]+)\s*:\s*([^;]+);/', $css, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $key = $this->mapCssVariableToToken($match[1]);
                if ($key) {
                    $tokens[$key] = trim($match[2]);
                }
            }
        }

        return $tokens;
    }

    private function extractCommonCssTokens(string $cssPath): array
    {
        $css = file_get_contents($cssPath) ?: '';
        $tokens = [];

        if (preg_match_all('/#[0-9a-fA-F]{6}\b/', $css, $matches)) {
            $colors = array_values(array_unique($matches[0]));
            if (isset($colors[0])) {
                $tokens['color_primary'] = $colors[0];
            }
            if (isset($colors[1])) {
                $tokens['color_secondary'] = $colors[1];
            }
            if (isset($colors[2])) {
                $tokens['color_accent'] = $colors[2];
            }
        }

        if (preg_match('/font-family\s*:\s*([^;]+);/i', $css, $match)) {
            $tokens['font_body'] = trim($match[1], " \t\n\r\0\x0B\"'");
        }

        return $tokens;
    }

    private function mapCssVariableToToken(string $variable): ?string
    {
        $normalized = Str::of($variable)->lower()->replace(['_', ' '], '-')->toString();

        return match (true) {
            str_contains($normalized, 'primary') => 'color_primary',
            str_contains($normalized, 'secondary') => 'color_secondary',
            str_contains($normalized, 'accent') => 'color_accent',
            str_contains($normalized, 'background'), str_ends_with($normalized, 'bg') => 'color_bg',
            str_contains($normalized, 'text'), str_contains($normalized, 'body-color') => 'color_text',
            str_contains($normalized, 'heading-font') => 'font_heading',
            str_contains($normalized, 'body-font'), str_contains($normalized, 'font-family') => 'font_body',
            str_contains($normalized, 'radius') => 'border_radius',
            str_contains($normalized, 'spacing') => 'spacing_unit',
            default => null,
        };
    }

    private function findAssetFiles(string $extractPath, array $extensions): array
    {
        return array_values(array_filter($this->allFiles($extractPath), function (string $file) use ($extensions): bool {
            return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $extensions, true)
                && ! str_contains(strtolower(str_replace('\\', '/', $file)), '/documentation/');
        }));
    }

    private function allFiles(string $path): array
    {
        if (! is_dir($path)) {
            return [];
        }

        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $files[] = $file->getPathname();
            }
        }

        return $files;
    }

    private function relativePath(string $basePath, string $file): string
    {
        return str_replace('\\', '/', ltrim(substr($file, strlen($basePath)), DIRECTORY_SEPARATOR));
    }

    private function assetScore(string $extractPath, string $file): int
    {
        $relative = strtolower($this->relativePath($extractPath, $file));
        $score = 0;

        if (str_contains($relative, 'documentation/')) {
            $score -= 100;
        }
        if (str_contains($relative, 'assets/css/')) {
            $score += 30;
        }
        if (str_contains($relative, 'css/')) {
            $score += 20;
        }
        if (str_contains($relative, 'style.css')) {
            $score += 40;
        }
        if (str_contains($relative, 'main.css')) {
            $score += 30;
        }
        if (str_contains($relative, 'bootstrap')) {
            $score -= 10;
        }
        if (str_contains($relative, 'fontawesome') || str_contains($relative, 'font-awesome')) {
            $score -= 20;
        }

        return $score;
    }
}