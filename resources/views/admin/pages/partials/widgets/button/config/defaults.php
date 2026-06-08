<?php
/**
 * Widget Defaults
 * Default settings for new button instances
 */

$widgetDefaults['button'] = function($base) {
    return array_merge($base, [
        'text' => 'Click Me',
        'link' => '#',
        'bgColor' => '#0ea5e9',
        'textColor' => '#ffffff',
        'borderRadius' => 8,
        'size' => 'md',
        'alignment' => 'left'
    ]);
};
