<?php
$widgetDefaults['form-advanced'] = function($base) {
    return array_merge($base, [
        'title' => 'Contact Form',
        'fields' => [
            ['type' => 'text', 'label' => 'Full Name', 'required' => true],
            ['type' => 'email', 'label' => 'Email Address', 'required' => true],
            ['type' => 'textarea', 'label' => 'Message', 'required' => true]
        ],
        'submitText' => 'Submit',
        'successMsg' => 'Message sent!',
        'bgColor' => '#f8fafc'
    ]);
};
