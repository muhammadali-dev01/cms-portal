{{--
| Widget: Pricing Card | Type: card-pricing | Category: Cards | Icon: fa-tag
|
| Modular widget — edit files in widgets/card-pricing/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads card-pricing.js
|
| JavaScript: resources/js/page-builder/widgets/card-pricing.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/card-pricing/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.card-pricing.config.scripts')
