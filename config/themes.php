<?php

return [
    'upload_max_mb' => (int) env('THEME_UPLOAD_MAX_MB', 100),
    'upload_max_kb' => (int) env('THEME_UPLOAD_MAX_MB', 100) * 1024,
];