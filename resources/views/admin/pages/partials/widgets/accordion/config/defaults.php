<?php
/**
 * Widget Defaults
 * Default settings for new accordion instances
 */

$widgetDefaults['accordion'] = function($base) {
    return array_merge($base, [
        'items' => [
            ['title' => 'Section 1', 'content' => '<p>Content here</p>', 'open' => true],
            ['title' => 'Section 2', 'content' => '<p>More content</p>', 'open' => false]
        ],
        'allowMultiple' => false,
        'accentColor' => '#0ea5e9'
    ]);
};
