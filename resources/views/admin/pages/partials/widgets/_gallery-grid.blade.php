{{--
| Widget: Image Gallery | Type: gallery-grid | Category: Gallery | Icon: fa-images
|
| This widget is COMPLETELY MODULAR:
| - Each configuration is in a separate file in the /config folder
| - Easy to customize individual parts without touching others
| - Change ONLY the file you need to modify
|
| Modular widget — edit files in widgets/gallery-grid/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads gallery-grid.js
|
| JavaScript: resources/js/page-builder/widgets/gallery-grid.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/gallery-grid/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.gallery-grid.config.scripts')
