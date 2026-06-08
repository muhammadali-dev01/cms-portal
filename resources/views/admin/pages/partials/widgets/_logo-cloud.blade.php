{{--
| Widget: Logo Cloud | Type: logo-cloud | Category: Content | Icon: fa-building
|
| Modular widget — edit files in widgets/logo-cloud/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads logo-cloud.js
|
| JavaScript: resources/js/page-builder/widgets/logo-cloud.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/logo-cloud/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.logo-cloud.config.scripts')
