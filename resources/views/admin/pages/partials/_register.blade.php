<!-- {{--
|--------------------------------------------------------------------------
| Widget Registry — ALL WIDGETS
| Path: resources/views/admin/pages/partials/widgets/_register.blade.php
|--------------------------------------------------------------------------
| @include this file ONCE before _scripts.blade.php loads.
|
| TO ADD A NEW WIDGET:
|   1. Create: resources/views/admin/pages/partials/widgets/_my-widget.blade.php
|   2. Add:    @include('admin.pages.partials.widgets._my-widget')  here
|   Done — widget appears automatically in panel, canvas, and settings.
|--------------------------------------------------------------------------
--}}

{{-- Initialize arrays --}}
@php
$widgetCategories = $widgetCategories ?? [];
$widgetDefaults   = $widgetDefaults   ?? [];
$widgetRenders    = $widgetRenders    ?? [];
$widgetPanels     = $widgetPanels     ?? [];
$widgetIcons      = $widgetIcons      ?? [];
$widgetLayouts    = $widgetLayouts    ?? [];
@endphp

{{-- ── LAYOUT ── --}}
@include('admin.pages.partials.widgets._section')
@include('admin.pages.partials.widgets._container')
@include('admin.pages.partials.widgets._columns')
@include('admin.pages.partials.widgets._grid')
@include('admin.pages.partials.widgets._spacer')
@include('admin.pages.partials.widgets._divider')

{{-- ── BASIC ── --}}
@include('admin.pages.partials.widgets._heading')
@include('admin.pages.partials.widgets._paragraph')
@include('admin.pages.partials.widgets._button')
@include('admin.pages.partials.widgets._image')
@include('admin.pages.partials.widgets._video')
@include('admin.pages.partials.widgets._icon')
@include('admin.pages.partials.widgets._icon-list')

{{-- ── HERO ── --}}
@include('admin.pages.partials.widgets._hero-default')
@include('admin.pages.partials.widgets._hero-split')
@include('admin.pages.partials.widgets._hero-centered')
@include('admin.pages.partials.widgets._hero-gradient')
@include('admin.pages.partials.widgets._hero-video')
@include('admin.pages.partials.widgets._hero-minimal')
@include('admin.pages.partials.widgets._hero-form')

{{-- ── FEATURES ── --}}
@include('admin.pages.partials.widgets._features-grid')
@include('admin.pages.partials.widgets._features-stats')
@include('admin.pages.partials.widgets._features-timeline')

{{-- ── CONTENT ── --}}
@include('admin.pages.partials.widgets._content-text')
@include('admin.pages.partials.widgets._content-quote')
@include('admin.pages.partials.widgets._content-faq')
@include('admin.pages.partials.widgets._testimonial')
@include('admin.pages.partials.widgets._team-member')
@include('admin.pages.partials.widgets._pricing')
@include('admin.pages.partials.widgets._accordion')
@include('admin.pages.partials.widgets._tabs')
@include('admin.pages.partials.widgets._counter')
@include('admin.pages.partials.widgets._progress-bar')
@include('admin.pages.partials.widgets._circle-progress')
@include('admin.pages.partials.widgets._countdown')
@include('admin.pages.partials.widgets._logo-cloud')
@include('admin.pages.partials.widgets._process-steps')
@include('admin.pages.partials.widgets._pricing-table')

{{-- ── CARDS ── --}}
@include('admin.pages.partials.widgets._card-basic')
@include('admin.pages.partials.widgets._card-blog')
@include('admin.pages.partials.widgets._card-profile')
@include('admin.pages.partials.widgets._card-product')
@include('admin.pages.partials.widgets._card-testimonial')
@include('admin.pages.partials.widgets._card-overlay')
@include('admin.pages.partials.widgets._card-pricing')

{{-- ── CTA ── --}}
@include('admin.pages.partials.widgets._cta-strip')
@include('admin.pages.partials.widgets._cta-newsletter')

{{-- ── GALLERY & MEDIA ── --}}
@include('admin.pages.partials.widgets._gallery-grid')
@include('admin.pages.partials.widgets._image-carousel')
@include('admin.pages.partials.widgets._before-after')
@include('admin.pages.partials.widgets._media-video')
@include('admin.pages.partials.widgets._lottie')
@include('admin.pages.partials.widgets._google-maps')

{{-- ── SOCIAL & PROOF ── --}}
@include('admin.pages.partials.widgets._social-icons')
@include('admin.pages.partials.widgets._testimonials-grid')

{{-- ── DYNAMIC ── --}}
@include('admin.pages.partials.widgets._post-loop')
@include('admin.pages.partials.widgets._post-meta')
@include('admin.pages.partials.widgets._author-box')
@include('admin.pages.partials.widgets._custom-field')

{{-- ── FORMS ── --}}
@include('admin.pages.partials.widgets._contact-form')
@include('admin.pages.partials.widgets._subscribe-form')
@include('admin.pages.partials.widgets._search-form')
@include('admin.pages.partials.widgets._form-login')
@include('admin.pages.partials.widgets._form-advanced')
@include('admin.pages.partials.widgets._raw-html')

{{-- ── UI ELEMENTS ── --}}
@include('admin.pages.partials.widgets._alert-box')
@include('admin.pages.partials.widgets._breadcrumbs')
@include('admin.pages.partials.widgets._table')
@include('admin.pages.partials.widgets._modal-trigger')

{{-- 
    CRITICAL FIX: Blade @include isolation.
    We manually include the compiled widgets into this scope to capture the $widget* variables.
--}}
@php
$widgetCategories = [];
$widgetDefaults   = [];
$widgetRenders    = [];
$widgetPanels     = [];
$widgetIcons      = [];
$widgetLayouts    = [];

$__registerSource = file_get_contents(app('view')->getFinder()->find('admin.pages.partials._register'));
preg_match_all("/@include\('([^']*admin\.pages\.partials\.widgets\.[^']+)'\)/", $__registerSource, $__widgetIncludes);

$__bladeCompiler = app('blade.compiler');
$__viewFinder = app('view')->getFinder();

foreach (array_unique($__widgetIncludes[1] ?? []) as $__widgetView) {
    try {
        $__widgetPath = $__viewFinder->find($__widgetView);
    } catch (Throwable $__e) {
        continue;
    }

    if ($__bladeCompiler->isExpired($__widgetPath)) {
        $__bladeCompiler->compile($__widgetPath);
    }

    include $__bladeCompiler->getCompiledPath($__widgetPath);
}

// Commit collected widgets to singleton Registry
\App\Services\WidgetRegistry::setAll(
    $widgetCategories ?? [],
    $widgetDefaults   ?? [],
    $widgetRenders    ?? [],
    $widgetPanels     ?? [],
    $widgetIcons      ?? [],
    $widgetLayouts    ?? []
);
@endphp -->


{{--
|--------------------------------------------------------------------------
| Widget Registry — ALL WIDGETS
| Path: resources/views/admin/pages/partials/widgets/_register.blade.php
|--------------------------------------------------------------------------
| @include this file ONCE before _scripts.blade.php loads.
|
| TO ADD A NEW WIDGET:
|   1. Create: resources/views/admin/pages/partials/widgets/_my-widget.blade.php
|   2. Add:    @include('admin.pages.partials.widgets._my-widget')  here
|   Done — widget appears automatically in panel, canvas, and settings.
|--------------------------------------------------------------------------
--}}

{{-- Initialize arrays --}}
@php
$widgetCategories = $widgetCategories ?? [];
$widgetDefaults   = $widgetDefaults   ?? [];
$widgetRenders    = $widgetRenders    ?? [];
$widgetPanels     = $widgetPanels     ?? [];
$widgetIcons      = $widgetIcons      ?? [];
@endphp

{{-- ── LAYOUT ── --}}
@include('admin.pages.partials.widgets._section')
@include('admin.pages.partials.widgets._container')
@include('admin.pages.partials.widgets._columns')
@include('admin.pages.partials.widgets._grid')
@include('admin.pages.partials.widgets._spacer')
@include('admin.pages.partials.widgets._divider')

{{-- ── BASIC ── --}}
@include('admin.pages.partials.widgets._heading')
@include('admin.pages.partials.widgets._paragraph')
@include('admin.pages.partials.widgets._button')
@include('admin.pages.partials.widgets._image')
@include('admin.pages.partials.widgets._video')
@include('admin.pages.partials.widgets._icon')
@include('admin.pages.partials.widgets._icon-list')

{{-- ── HERO ── --}}
@include('admin.pages.partials.widgets._hero-default')
@include('admin.pages.partials.widgets._hero-split')
@include('admin.pages.partials.widgets._hero-centered')
@include('admin.pages.partials.widgets._hero-gradient')
@include('admin.pages.partials.widgets._hero-video')
@include('admin.pages.partials.widgets._hero-minimal')
@include('admin.pages.partials.widgets._hero-form')

{{-- ── FEATURES ── --}}
@include('admin.pages.partials.widgets._features-grid')
@include('admin.pages.partials.widgets._features-stats')
@include('admin.pages.partials.widgets._features-timeline')

{{-- ── CONTENT ── --}}
@include('admin.pages.partials.widgets._content-text')
@include('admin.pages.partials.widgets._content-quote')
@include('admin.pages.partials.widgets._content-faq')
@include('admin.pages.partials.widgets._testimonial')
@include('admin.pages.partials.widgets._team-member')
@include('admin.pages.partials.widgets._pricing')
@include('admin.pages.partials.widgets._accordion')
@include('admin.pages.partials.widgets._tabs')
@include('admin.pages.partials.widgets._counter')
@include('admin.pages.partials.widgets._progress-bar')
@include('admin.pages.partials.widgets._circle-progress')
@include('admin.pages.partials.widgets._countdown')
@include('admin.pages.partials.widgets._logo-cloud')
@include('admin.pages.partials.widgets._process-steps')
@include('admin.pages.partials.widgets._pricing-table')

{{-- ── CARDS ── --}}
@include('admin.pages.partials.widgets._card-basic')
@include('admin.pages.partials.widgets._card-blog')
@include('admin.pages.partials.widgets._card-profile')
@include('admin.pages.partials.widgets._card-product')
@include('admin.pages.partials.widgets._card-testimonial')
@include('admin.pages.partials.widgets._card-overlay')
@include('admin.pages.partials.widgets._card-pricing')

{{-- ── CTA ── --}}
@include('admin.pages.partials.widgets._cta-strip')
@include('admin.pages.partials.widgets._cta-newsletter')

{{-- ── GALLERY & MEDIA ── --}}
@include('admin.pages.partials.widgets._gallery-grid')
@include('admin.pages.partials.widgets._image-carousel')
@include('admin.pages.partials.widgets._before-after')
@include('admin.pages.partials.widgets._media-video')
@include('admin.pages.partials.widgets._lottie')
@include('admin.pages.partials.widgets._google-maps')

{{-- ── SOCIAL & PROOF ── --}}
@include('admin.pages.partials.widgets._social-icons')
@include('admin.pages.partials.widgets._testimonials-grid')

{{-- ── DYNAMIC ── --}}
@include('admin.pages.partials.widgets._post-loop')
@include('admin.pages.partials.widgets._post-meta')
@include('admin.pages.partials.widgets._author-box')
@include('admin.pages.partials.widgets._custom-field')

{{-- ── FORMS ── --}}
@include('admin.pages.partials.widgets._contact-form')
@include('admin.pages.partials.widgets._subscribe-form')
@include('admin.pages.partials.widgets._search-form')
@include('admin.pages.partials.widgets._form-login')
@include('admin.pages.partials.widgets._form-advanced')
@include('admin.pages.partials.widgets._raw-html')

{{-- ── UI ELEMENTS ── --}}
@include('admin.pages.partials.widgets._alert-box')
@include('admin.pages.partials.widgets._breadcrumbs')
@include('admin.pages.partials.widgets._table')
@include('admin.pages.partials.widgets._modal-trigger')