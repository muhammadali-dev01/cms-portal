<?php

$basePath = dirname(__DIR__);
$widgetsPath = $basePath . '/resources/views/admin/pages/partials/widgets';
$jsPath = $basePath . '/resources/js/page-builder/widgets';

$required = ['registration.php', 'defaults.php', 'render.php', 'panel.php', 'icon.php', 'scripts.blade.php'];
$blades = glob($widgetsPath . '/_*.blade.php') ?: [];

$ok = 0;
$issues = [];

foreach ($blades as $bladeFile) {
    $name = str_replace(['_', '.blade.php'], '', basename($bladeFile));
    $configDir = $widgetsPath . '/' . $name . '/config';

    if (! is_dir($configDir)) {
        $issues[] = "{$name}: missing config folder";
        continue;
    }

    foreach ($required as $file) {
        if (! file_exists($configDir . '/' . $file)) {
            $issues[] = "{$name}: missing {$file}";
        }
    }

    if (! file_exists($jsPath . '/' . $name . '.js')) {
        $issues[] = "{$name}: missing resources/js/page-builder/widgets/{$name}.js";
    }

    $content = file_get_contents($bladeFile);
    if (preg_match('/\$widget(?:Categories|Defaults|Renders|Panels|Icons|Layouts)/', $content)) {
        $issues[] = "{$name}: blade still has inline widget logic";
    }

    if (! str_contains($content, "widgets/{$name}/config")) {
        $issues[] = "{$name}: blade loader does not reference config folder";
    }

    if (empty(array_filter($issues, fn ($i) => str_starts_with($i, "{$name}:")))) {
        $ok++;
    }
}

echo "Widgets checked: " . count($blades) . PHP_EOL;
echo "Complete: {$ok}" . PHP_EOL;
echo "Issues: " . count($issues) . PHP_EOL;

if ($issues) {
    echo implode(PHP_EOL, $issues) . PHP_EOL;
    exit(1);
}

echo "All widget folders are complete." . PHP_EOL;
