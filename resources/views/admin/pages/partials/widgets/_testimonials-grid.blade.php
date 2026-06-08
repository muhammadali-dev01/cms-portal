{{--
| Widget: Testimonials Grid | Type: testimonials-grid | Category: Social Proof | Icon: fa-star
|
| This widget is COMPLETELY MODULAR:
| - Each configuration is in a separate file in the /config folder
| - Easy to customize individual parts without touching others
| - Change ONLY the file you need to modify
|
| Modular widget — edit files in widgets/testimonials-grid/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads testimonials-grid.js
|
| JavaScript: resources/js/page-builder/widgets/testimonials-grid.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/testimonials-grid/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.testimonials-grid.config.scripts')
