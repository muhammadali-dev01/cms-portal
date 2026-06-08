<?php
$widgetDefaults['tabs'] = function($base) {
    return array_merge($base, [
        'activeTab' => 0,
        'accentColor' => '#0ea5e9',
        'items' => [
            ['label' => 'Tab 1', 'content' => '<p>Content for tab 1</p>'],
            ['label' => 'Tab 2', 'content' => '<p>Content for tab 2</p>']
        ]
    ]);
};
