{{--
| Widget: Alert Box | Type: alert-box | Category: UI Elements | Icon: fa-exclamation-circle
|
| Modular widget — edit files in widgets/alert-box/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads alert-box.js
|
| JavaScript: resources/js/page-builder/widgets/alert-box.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/alert-box/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.alert-box.config.scripts')
