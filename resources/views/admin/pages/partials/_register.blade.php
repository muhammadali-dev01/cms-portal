{{--
|--------------------------------------------------------------------------
| Widget Registry — ALL WIDGETS
| Path: resources/views/admin/pages/partials/_register.blade.php
|--------------------------------------------------------------------------
| @include this file ONCE before _scripts.blade.php loads.
|
| TO ADD A NEW WIDGET:
|   1. Create: resources/views/admin/pages/partials/widgets/_my-widget.blade.php
|   2. Widget is auto-discovered by WidgetLoader
|   3. (Optional) Add: resources/js/page-builder/widgets/my-widget.js
|   Done — widget appears in panel, canvas, and settings.
|--------------------------------------------------------------------------
--}}

@php
    $loaded = app(\App\Services\WidgetLoader::class)->load();

    \App\Services\WidgetRegistry::setAll(
        $loaded['widgetCategories'],
        $loaded['widgetDefaults'],
        $loaded['widgetRenders'],
        $loaded['widgetPanels'],
        $loaded['widgetIcons'],
        $loaded['widgetLayouts'],
    );
@endphp
