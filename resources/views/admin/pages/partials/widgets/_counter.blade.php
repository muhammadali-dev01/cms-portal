{{--
| Widget: Counter | Type: counter | Category: Content | Icon: fa-sort-numeric-up
|
| This widget is COMPLETELY MODULAR:
| - Each configuration is in a separate file in the /config folder
| - Easy to customize individual parts without touching others
| - Change ONLY the file you need to modify
|
| Modular widget — edit files in widgets/counter/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads counter.js
|
| JavaScript: resources/js/page-builder/widgets/counter.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/counter/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.counter.config.scripts')
