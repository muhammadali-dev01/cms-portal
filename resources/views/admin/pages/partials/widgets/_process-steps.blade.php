{{--
| Widget: Process Steps | Type: process-steps | Category: Content | Icon: fa-list-ol
|
| Modular widget — edit files in widgets/process-steps/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads process-steps.js
|
| JavaScript: resources/js/page-builder/widgets/process-steps.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/process-steps/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.process-steps.config.scripts')
