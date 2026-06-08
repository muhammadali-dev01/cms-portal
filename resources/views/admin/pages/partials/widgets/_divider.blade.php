{{--
| Widget: Divider | Type: divider | Category: Layout | Icon: fa-minus
| PLUG & PLAY — add to _register.blade.php and it just works.
|
| Modular widget — edit files in widgets/divider/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads divider.js
|
| JavaScript: resources/js/page-builder/widgets/divider.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/divider/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.divider.config.scripts')
