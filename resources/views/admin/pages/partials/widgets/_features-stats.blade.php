{{--
| Widget: Stats Row | Type: features-stats | Category: Features | Icon: fa-chart-bar
|
| Modular widget — edit files in widgets/features-stats/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads features-stats.js
|
| JavaScript: resources/js/page-builder/widgets/features-stats.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/features-stats/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.features-stats.config.scripts')
