<?php

namespace App\Services;

class WidgetRegistry
{
    private static array $categories = [];
    private static array $defaults = [];
    private static array $renders = [];
    private static array $panels = [];
    private static array $icons = [];
    private static array $layouts = [];

    public static function reset(): void
    {
        self::$categories = [];
        self::$defaults = [];
        self::$renders = [];
        self::$panels = [];
        self::$icons = [];
        self::$layouts = [];
    }

    public static function setAll(
        array $categories,
        array $defaults,
        array $renders,
        array $panels,
        array $icons,
        array $layouts = []
    ): void {
        self::$categories = $categories;
        self::$defaults = $defaults;
        self::$renders = $renders;
        self::$panels = $panels;
        self::$icons = $icons;
        self::$layouts = self::normalizeLayouts($categories, $layouts);
    }

    public static function getAll(): array
    {
        return [
            'categories' => self::$categories,
            'defaults' => self::$defaults,
            'renders' => self::$renders,
            'panels' => self::$panels,
            'icons' => self::$icons,
            'layouts' => self::$layouts,
        ];
    }

    private static function normalizeLayouts(array $categories, array $layouts): array
    {
        $parentTypes = ['section', 'container', 'columns', 'grid'];
        $allTypes = [];

        foreach ($categories as $widgets) {
            foreach ($widgets as $widget) {
                if (! empty($widget['type'])) {
                    $allTypes[] = $widget['type'];
                }
            }
        }

        foreach (array_unique($allTypes) as $type) {
            $layouts[$type] = array_merge([
                'supportsChildren' => in_array($type, $parentTypes, true),
                'allowedChildren' => [],
                'layoutControls' => in_array($type, $parentTypes, true)
                    ? ['flex', 'grid', 'spacing']
                    : ['spacing'],
            ], $layouts[$type] ?? []);
        }

        return $layouts;
    }
}
