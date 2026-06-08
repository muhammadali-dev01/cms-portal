<?php
$widgetDefaults['paragraph'] = function($base) {
    return array_merge($base, [
        'content' => '<p>Click to edit this paragraph.</p>',
        'alignment' => 'left',
        'color' => '#334155',
        'fontSize' => 16
    ]);
};