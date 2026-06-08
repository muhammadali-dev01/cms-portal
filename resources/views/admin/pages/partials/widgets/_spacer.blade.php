{{--
| Widget: Spacer | Type: spacer | Category: Layout | Icon: fa-arrows-alt-v
| PLUG & PLAY — add to _register.blade.php and it just works.
|
| Modular widget — edit files in widgets/spacer/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads spacer.js
|
| JavaScript: resources/js/page-builder/widgets/spacer.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/spacer/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.spacer.config.scripts')
