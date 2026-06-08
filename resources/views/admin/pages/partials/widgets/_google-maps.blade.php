{{--
| Widget: Google Maps | Type: google-maps | Category: Media | Icon: fa-map-marker-alt
|
| Modular widget — edit files in widgets/google-maps/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads google-maps.js
|
| JavaScript: resources/js/page-builder/widgets/google-maps.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/google-maps/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.google-maps.config.scripts')
