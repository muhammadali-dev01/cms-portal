<?php
$widgetDefaults['testimonials-grid'] = function($base) {
    return array_merge($base, [
        'headline' => 'What Our Customers Say',
        'subtext' => 'Join thousands of happy users.',
        'bgColor' => '#f8fafc',
        'columns' => 3,
        'pt' => 80,
        'pb' => 80,
        'items' => [
            ['quote' => 'Absolutely incredible product.', 'author' => 'Alice M.', 'role' => 'CEO, TechCo', 'photo' => 'https://i.pravatar.cc/80?img=1', 'rating' => 5],
            ['quote' => 'Setup was a breeze.', 'author' => 'Bob K.', 'role' => 'CTO, Startup', 'photo' => 'https://i.pravatar.cc/80?img=2', 'rating' => 5],
            ['quote' => 'Best investment this year.', 'author' => 'Carol L.', 'role' => 'Founder', 'photo' => 'https://i.pravatar.cc/80?img=3', 'rating' => 5]
        ]
    ]);
};
