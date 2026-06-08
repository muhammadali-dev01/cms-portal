# Widget Modular Structure Guide

## What Changed?

Instead of having everything in one blade file, each widget is now organized into **small, focused files** in a `/config` folder.

## New Structure

```
widgets/
├── _accordion.blade.php          ← Main loader (small & clean)
└── accordion/
    └── config/
        ├── registration.php      ← Register widget in system
        ├── defaults.php          ← Default settings/values
        ├── render.php            ← How widget looks on canvas
        ├── panel.php             ← Editor controls (sidebar)
        ├── icon.php              ← Widget icon
        └── scripts.blade.php     ← JavaScript initialization
```

## Benefits

✅ **Easier Customization** - Edit only the file you need  
✅ **Smaller Files** - Each file ~20-40 lines (easier to understand)  
✅ **No Conflicts** - Changes to one widget don't affect others  
✅ **Reusable** - Copy folder structure for new widgets  
✅ **Maintainable** - Each file has one clear purpose  

## How to Create a New Widget (Following This Pattern)

### Step 1: Create Folder Structure
```bash
mkdir resources/views/admin/pages/partials/widgets/my-widget/config
```

### Step 2: Create Config Files

**registration.php**
```php
<?php
$widgetCategories['Category'][] = [
    'type' => 'my-widget',
    'label' => 'My Widget',
    'icon' => 'fa-icon'
];
```

**defaults.php**
```php
<?php
$widgetDefaults['my-widget'] = function($base) {
    return array_merge($base, [
        'title' => 'Default Title',
        'color' => '#0ea5e9'
    ]);
};
```

**render.php**
```php
<?php
$widgetRenders['my-widget'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle}">${s.title}</div>`;
}
JSFN;
```

**panel.php**
```php
<?php
$widgetPanels['my-widget'] = <<<'JSFN'
(field, w) => `
<div class="mb-3">
  <label class="text-xs font-bold">Title</label>
  <input x-model="getSelectedWidget().settings.title" @change="pushHistory()" class="w-full border rounded px-2 py-1 text-xs">
</div>
`
JSFN;
```

**icon.php**
```php
<?php
$widgetIcons['my-widget'] = 'fa-icon';
```

**scripts.blade.php**
```blade
@push('widget-scripts')
<script type="module">
  import { MyWidgetClass } from '/js/page-builder/widgets/my-widget.js';
  
  window.initMyWidget = (element, settings) => {
    new MyWidgetClass(element, settings);
  };
</script>
@endpush
```

### Step 3: Create Main Blade File

**_my-widget.blade.php**
```blade
{{-- Widget: My Widget --}}

@php
include __DIR__ . '/my-widget/config/registration.php';
include __DIR__ . '/my-widget/config/defaults.php';
include __DIR__ . '/my-widget/config/render.php';
include __DIR__ . '/my-widget/config/panel.php';
include __DIR__ . '/my-widget/config/icon.php';
@endphp

@include('admin.pages.partials.widgets.my-widget.config.scripts')
```

## Quick Reference

| File | Purpose | What Goes Here |
|------|---------|-----------------|
| `registration.php` | Register widget | Widget category, type, label, icon |
| `defaults.php` | Default values | Initial settings for new widgets |
| `render.php` | Canvas display | HTML/CSS for preview |
| `panel.php` | Editor controls | Form fields for editing |
| `icon.php` | Widget picker | Icon for widget selector |
| `scripts.blade.php` | JS loading | Import and initialize widget JS |

## Customization Examples

**To change how widget looks?**  
Edit: `config/render.php`

**To add new setting?**  
Edit: `config/defaults.php` + `config/panel.php`

**To add new icon?**  
Edit: `config/icon.php`

**To change JavaScript behavior?**  
Edit: `resources/js/page-builder/widgets/my-widget.js`

## Converting Existing Widgets

To convert an existing widget to this structure:
1. Copy this structure
2. Move the corresponding sections from old blade file into new config files
3. Update the main blade file
4. Test it works

Done! Now you have a modular, easy-to-customize widget.
