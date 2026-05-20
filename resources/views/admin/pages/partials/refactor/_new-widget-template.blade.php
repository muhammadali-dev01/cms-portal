{{--
|--------------------------------------------------------------------------
| Widget Template — Copy this file to create a new widget
| Example: _my-widget.blade.php
|--------------------------------------------------------------------------
| STEPS TO ADD A NEW WIDGET:
|   1. Copy this file → widgets/_my-widget.blade.php
|   2. Replace all MY-WIDGET / my-widget / My Widget with your widget name
|   3. Add @include('...widgets._my-widget') in _register.blade.php
|   Done — no other files to touch!
|--------------------------------------------------------------------------
--}}

{{-- PART 1: Register in left panel sidebar --}}
@php
$widgetCategories['My Category'][] = [
    'type'  => 'my-widget',
    'label' => 'My Widget',
    'icon'  => 'fa-puzzle-piece',  // Font Awesome icon class
];
@endphp

{{-- PART 2: Default settings (merged with base styles) --}}
@php
$widgetDefaults['my-widget'] = function($base) {
    return array_merge($base, [
        // Add your widget-specific settings here
        'title'   => 'My Widget Title',
        'text'    => 'Some content here.',
        'color'   => '#0ea5e9',
        'bgColor' => '#ffffff',
    ]);
};
@endphp

{{-- PART 3: Render function (JavaScript) --}}
{{-- This renders the widget HTML on the canvas --}}
{{-- Available variables: comp, id, cls, wrapStyle, s (settings), self (Alpine component) --}}
@php
$widgetRenders['my-widget'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
    // s = widget settings, id = CSS id attr, cls = CSS classes, wrapStyle = computed styles
    return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};padding:24px;border-radius:12px;">
        <h3 style="font-weight:700;color:${s.color||'#0ea5e9'};margin:0 0 8px;">${s.title||'Title'}</h3>
        <p style="color:#64748b;margin:0;">${s.text||'Content'}</p>
    </div>`;
}
JSFN;
@endphp

{{-- PART 4: Settings panel (Content tab only — Style+Advanced auto-provided) --}}
{{-- Use field(label, key, type, options) helper --}}
@php
$widgetPanels['my-widget'] = <<<'JSFN'
(field, w) => `
${field('Title', 'title', 'text', 'Enter title')}
${field('Content', 'text', 'textarea')}
${field('Color', 'color', 'color')}
${field('BG Color', 'bgColor', 'color')}
`
JSFN;
@endphp

{{-- PART 5: Icon in widget toolbar --}}
@php $widgetIcons['my-widget'] = 'fa-puzzle-piece'; @endphp
