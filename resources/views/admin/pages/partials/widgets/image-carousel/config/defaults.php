<?php
$widgetDefaults['image-carousel'] = function($base) {
    return array_merge($base, [
        'images' => [
            'https://picsum.photos/800/400?random=11',
            'https://picsum.photos/800/400?random=12',
            'https://picsum.photos/800/400?random=13'
        ],
        'autoplay' => true,
        'autoplayInterval' => 5000,
        'borderRadius' => 8
    ]);
};
