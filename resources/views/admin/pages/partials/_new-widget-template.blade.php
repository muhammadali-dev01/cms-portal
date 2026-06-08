{{--
|--------------------------------------------------------------------------
| NEW WIDGET TEMPLATE — Modular folder structure
|--------------------------------------------------------------------------
|
| STEP 1: Copy folder
|   widgets/widget-template/  →  widgets/my-widget/
|
| STEP 2: Create loader blade
|   Copy any _lottie.blade.php → _my-widget.blade.php
|   Replace "lottie" with "my-widget" in paths
|
| STEP 3: Create JavaScript
|   resources/js/page-builder/widgets/my-widget.js
|   Then run: php artisan widgets:sync-js
|
| STEP 4: Customize config files in widgets/my-widget/config/
|   registration.php  — left panel entry
|   defaults.php      — default settings
|   render.php        — canvas HTML
|   panel.php         — right sidebar controls
|   icon.php          — picker icon
|   scripts.blade.php — loads my-widget.js
|
| Auto-discovered by WidgetLoader — no _register edit needed.
|--------------------------------------------------------------------------
--}}
