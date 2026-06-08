<?php
$widgetDefaults['counter'] = function($base) {
    return array_merge($base, [
        'start' => 0,
        'end' => 100,
        'prefix' => '',
        'suffix' => '+',
        'label' => 'Happy Clients',
        'color' => '#0ea5e9',
        'fontSize' => 48,
        'duration' => 2000
    ]);
};
