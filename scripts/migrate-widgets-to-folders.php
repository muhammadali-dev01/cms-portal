<?php

/**
 * Migrate single-file widgets to modular folder structure:
 *   widgets/{name}/config/registration.php
 *   widgets/{name}/config/defaults.php
 *   widgets/{name}/config/render.php
 *   widgets/{name}/config/panel.php
 *   widgets/{name}/config/icon.php
 *   widgets/{name}/config/layouts.php (optional)
 *   widgets/{name}/config/scripts.blade.php
 *   resources/js/page-builder/widgets/{name}.js
 */

$basePath = dirname(__DIR__);
$widgetsBladePath = $basePath . '/resources/views/admin/pages/partials/widgets';
$jsPath = $basePath . '/resources/js/page-builder/widgets';
$publicJsPath = $basePath . '/public/js/page-builder/widgets';

$alreadyModular = [
    'accordion', 'button', 'counter', 'form-advanced', 'gallery-grid',
    'heading', 'image-carousel', 'tabs', 'testimonials-grid',
];

function kebabToPascal(string $name): string
{
    return str_replace(' ', '', ucwords(str_replace('-', ' ', $name)));
}

function extractPhpBlocks(string $content): array
{
    preg_match_all('/@php\s*(.*?)\s*@endphp/s', $content, $matches);

    return $matches[1] ?? [];
}

function classifyBlock(string $block): ?string
{
    $block = trim($block);

    if (str_contains($block, 'resource_path') || str_contains($block, 'include $widgetPath')) {
        return 'loader';
    }
    if (preg_match('/\$widgetCategories/', $block)) {
        return 'registration';
    }
    if (preg_match('/\$widgetDefaults/', $block)) {
        return 'defaults';
    }
    if (preg_match('/\$widgetRenders/', $block)) {
        return 'render';
    }
    if (preg_match('/\$widgetPanels/', $block)) {
        return 'panel';
    }
    if (preg_match('/\$widgetIcons/', $block)) {
        return 'icon';
    }
    if (preg_match('/\$widgetLayouts/', $block)) {
        return 'layouts';
    }

    return null;
}

function extractHeaderComment(string $content, string $widgetName): string
{
    if (preg_match('/\{\{--\s*(.*?)\s*--\}\}/s', $content, $m)) {
        $lines = array_filter(array_map('trim', explode("\n", $m[1])));
        $header = implode("\n", array_slice($lines, 0, 6));

        return $header ?: "| Widget: " . kebabToPascal($widgetName);
    }

    return '| Widget: ' . kebabToPascal($widgetName) . ' | Type: ' . $widgetName;
}

function writePhpConfig(string $path, string $content): void
{
    $content = trim($content);
    if (! str_starts_with($content, '<?php')) {
        $content = "<?php\n" . $content;
    }
    if (! str_ends_with($content, "\n")) {
        $content .= "\n";
    }
    file_put_contents($path, $content);
}

function buildLoaderBlade(string $widgetName, string $header): string
{
    $pascal = kebabToPascal($widgetName);

    return <<<BLADE
{{--
{$header}
|
| Modular widget — edit files in widgets/{$widgetName}/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads {$widgetName}.js
|
| JavaScript: resources/js/page-builder/widgets/{$widgetName}.js
--}}

@php
\$widgetPath = resource_path('views/admin/pages/partials/widgets/{$widgetName}/config');
include \$widgetPath . '/registration.php';
include \$widgetPath . '/defaults.php';
include \$widgetPath . '/render.php';
include \$widgetPath . '/panel.php';
include \$widgetPath . '/icon.php';
if (file_exists(\$widgetPath . '/layouts.php')) {
    include \$widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.{$widgetName}.config.scripts')

BLADE;
}

function buildScriptsBlade(string $widgetName): string
{
    $pascal = kebabToPascal($widgetName);

    return <<<BLADE
{{-- Widget JavaScript: resources/js/page-builder/widgets/{$widgetName}.js --}}
@push('widget-scripts')
<script type="module">
  import { {$pascal}Widget } from '/js/page-builder/widgets/{$widgetName}.js';

  window.init{$pascal} = (element, settings) => {
    new {$pascal}Widget(element, settings);
  };
</script>
@endpush

BLADE;
}

function buildStubJs(string $widgetName): string
{
    $pascal = kebabToPascal($widgetName);

    return <<<JS
/**
 * {$pascal} Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/{$widgetName}.js
 *
 * Edit ONLY this file to change {$widgetName} behavior.
 */

export class {$pascal}Widget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add {$widgetName}-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.init{$pascal} = function (element, settings) {
  return new {$pascal}Widget(element, settings);
};

JS;
}

function cleanModularBlade(string $bladeFile, string $widgetName, string $header): void
{
    file_put_contents($bladeFile, buildLoaderBlade($widgetName, $header));
}

$migrated = 0;
$skipped = 0;
$cleaned = 0;

foreach (glob($widgetsBladePath . '/_*.blade.php') as $bladeFile) {
    $filename = basename($bladeFile);
    $widgetName = str_replace(['_', '.blade.php'], '', $filename);
    $configDir = $widgetsBladePath . '/' . $widgetName . '/config';

    $content = file_get_contents($bladeFile);
    $header = extractHeaderComment($content, $widgetName);

    if (in_array($widgetName, $alreadyModular, true) && is_dir($configDir)) {
        cleanModularBlade($bladeFile, $widgetName, $header);
        $cleaned++;

        $scriptsFile = $configDir . '/scripts.blade.php';
        if (! file_exists($scriptsFile) || str_contains(file_get_contents($scriptsFile), 'No JavaScript needed')) {
            file_put_contents($scriptsFile, buildScriptsBlade($widgetName));
        }

        $jsFile = $jsPath . '/' . $widgetName . '.js';
        if (! file_exists($jsFile)) {
            file_put_contents($jsFile, buildStubJs($widgetName));
        }

        continue;
    }

    if (is_dir($configDir) && file_exists($configDir . '/registration.php')) {
        $skipped++;
        continue;
    }

    $blocks = extractPhpBlocks($content);
    $parsed = [];

    foreach ($blocks as $block) {
        $type = classifyBlock($block);
        if ($type && $type !== 'loader') {
            $parsed[$type] = ($parsed[$type] ?? '') . "\n" . trim($block);
        }
    }

    if (empty($parsed['registration'])) {
        echo "SKIP (no registration): {$widgetName}\n";
        $skipped++;
        continue;
    }

    if (! is_dir($configDir)) {
        mkdir($configDir, 0755, true);
    }

    foreach (['registration', 'defaults', 'render', 'panel', 'icon', 'layouts'] as $type) {
        if (! empty($parsed[$type])) {
            writePhpConfig($configDir . '/' . $type . '.php', $parsed[$type]);
        }
    }

    file_put_contents($configDir . '/scripts.blade.php', buildScriptsBlade($widgetName));
    file_put_contents($bladeFile, buildLoaderBlade($widgetName, $header));

    $jsFile = $jsPath . '/' . $widgetName . '.js';
    if (! file_exists($jsFile)) {
        file_put_contents($jsFile, buildStubJs($widgetName));
    }

    $migrated++;
    echo "MIGRATED: {$widgetName}\n";
}

if (! is_dir($publicJsPath)) {
    mkdir($publicJsPath, 0755, true);
}

foreach (glob($jsPath . '/*.js') as $jsFile) {
    copy($jsFile, $publicJsPath . '/' . basename($jsFile));
}

echo "\nDone: migrated={$migrated}, cleaned={$cleaned}, skipped={$skipped}\n";
echo 'JS files in public: ' . count(glob($publicJsPath . '/*.js')) . "\n";
