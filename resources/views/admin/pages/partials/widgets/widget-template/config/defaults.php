<?php
$widgetDefaults['my-widget'] = function ($base) {
    return array_merge($base, [
        'title' => 'My Widget Title',
        'text' => 'Some content here.',
        'color' => '#0ea5e9',
    ]);
};
