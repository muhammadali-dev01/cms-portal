{{--
| Widget: Image Carousel | Type: image-carousel | Category: Media | Icon: fa-images
|
| This widget is COMPLETELY MODULAR:
| - Each configuration is in a separate file in the /config folder
| - Easy to customize individual parts without touching others
| - Change ONLY the file you need to modify
|
| Modular widget — edit files in widgets/image-carousel/config/
|   registration.php  — panel listing
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — sidebar controls
|   icon.php          — picker icon
|   layouts.php       — child layout rules (layout widgets only)
|   scripts.blade.php — loads image-carousel.js
|
| JavaScript: resources/js/page-builder/widgets/image-carousel.js
--}}

@php
$widgetPath = resource_path('views/admin/pages/partials/widgets/image-carousel/config');
include $widgetPath . '/registration.php';
include $widgetPath . '/defaults.php';
include $widgetPath . '/render.php';
include $widgetPath . '/panel.php';
include $widgetPath . '/icon.php';
if (file_exists($widgetPath . '/layouts.php')) {
    include $widgetPath . '/layouts.php';
}
@endphp

@include('admin.pages.partials.widgets.image-carousel.config.scripts')
