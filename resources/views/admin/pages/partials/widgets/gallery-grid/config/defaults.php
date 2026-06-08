<?php
$widgetDefaults['gallery-grid'] = function($base) {
    return array_merge($base, [
        'images' => [
            'https://picsum.photos/400/400?random=300',
            'https://picsum.photos/600/400?random=301',
            'https://picsum.photos/400/600?random=302',
            'https://picsum.photos/400/400?random=303',
            'https://picsum.photos/600/400?random=304',
            'https://picsum.photos/400/400?random=305'
        ],
        'columns' => 3,
        'gap' => 12,
        'borderRadius' => 10,
        'lightbox' => true
    ]);
};
