# 🎨 Widget Architecture Plan - Complete Isolation Strategy

## Project Structure (Proposed)

```
resources/
├── views/admin/pages/partials/
│   ├── widgets/                          # ALL Widget UI Templates
│   │   ├── _accordion.blade.php          # Self-contained widget
│   │   ├── _button.blade.php             # Self-contained widget
│   │   ├── _card-basic.blade.php         # Self-contained widget
│   │   └── ... (70 total widgets)
│   │
│   ├── _register.blade.php               # Registration hub
│   ├── _scripts.blade.php                # Slim core logic only
│   ├── _canvas.blade.php
│   ├── _panel_left.blade.php
│   └── _panel_right.blade.php
│
├── js/
│   ├── page-builder/
│   │   ├── core.js                       # Main Alpine component
│   │   ├── mixins/                       # Shared functionality
│   │   │   ├── history.js                # Undo/redo logic
│   │   │   ├── storage.js                # LocalStorage logic
│   │   │   ├── clipboard.js              # Copy/paste logic
│   │   │   └── validation.js             # Common validation
│   │   │
│   │   └── widgets/                      # WIDGET-SPECIFIC JS
│   │       ├── accordion.js              # Only accordion logic
│   │       ├── button.js                 # Only button logic
│   │       ├── card-basic.js             # Only card logic
│   │       ├── form-advanced.js          # Only form logic
│   │       ├── gallery-grid.js           # Only gallery logic
│   │       ├── hero-default.js           # Only hero logic
│   │       ├── image-carousel.js         # Only carousel logic
│   │       └── ... (70 total widgets)
│   │
│   └── utils/
│       ├── helpers.js                    # Global helpers
│       └── constants.js                  # Global constants
│
└── css/
    └── page-builder/
        ├── core.css                      # Base styles
        └── widgets/                      # Optional widget styles
            ├── accordion.css
            ├── button.css
            └── ... (if needed)

app/
├── Services/
│   └── WidgetRegistry.php                # Centralized registration
│
└── Http/Controllers/
    └── WidgetController.php              # Handle widget operations
```

---

## 📋 Widget File Structure (Each Widget is Independent)

### File: `resources/views/admin/pages/partials/widgets/_accordion.blade.php`

```blade
{{--
| Widget: Accordion
| Type: accordion
| Category: Content
| Icon: fa-list
| 
| This file is COMPLETELY SELF-CONTAINED.
| Add here, remove here, modify here = ZERO impact on other widgets.
--}}

@php
// ══════════════════════════════════════════════════════════════════
// 1️⃣ REGISTRATION — Tell the system this widget exists
// ══════════════════════════════════════════════════════════════════
$widgetCategories['Content'][] = [
    'type'  => 'accordion',
    'label' => 'Accordion',
    'icon'  => 'fa-list',
];

// ══════════════════════════════════════════════════════════════════
// 2️⃣ DEFAULTS — What settings does this widget have?
// ══════════════════════════════════════════════════════════════════
$widgetDefaults['accordion'] = function($base) {
    return array_merge($base, [
        'items'          => [
            ['title' => 'Item 1', 'content' => 'Content 1', 'open' => true],
            ['title' => 'Item 2', 'content' => 'Content 2', 'open' => false],
        ],
        'allowMultiple'  => false,
        'backgroundColor' => '#ffffff',
        'borderColor'    => '#e5e7eb',
        'borderWidth'    => 1,
    ]);
};

// ══════════════════════════════════════════════════════════════════
// 3️⃣ RENDER — How does this widget look in the canvas?
// ══════════════════════════════════════════════════════════════════
$widgetRenders['accordion'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const itemsHtml = (s.items || []).map((item, idx) => `
    <div style="border-bottom: ${s.borderWidth}px solid ${s.borderColor};">
      <button style="width: 100%; padding: 12px; background: ${s.backgroundColor}; 
                     border: none; text-align: left; font-weight: 600; cursor: pointer;">
        ${item.title}
      </button>
      <div style="padding: 12px; display: ${item.open ? 'block' : 'none'};">
        ${item.content}
      </div>
    </div>
  `).join('');
  
  return `<div ${id} class="${cls}" style="${wrapStyle}">${itemsHtml}</div>`;
}
JSFN;

// ══════════════════════════════════════════════════════════════════
// 4️⃣ SETTINGS PANEL — What controls appear in the right sidebar?
// ══════════════════════════════════════════════════════════════════
$widgetPanels['accordion'] = <<<'JSFN'
(field, w) => `
  <div class="space-y-3">
    ${field('Items JSON', 'items', 'textarea')}
    ${field('Allow Multiple', 'allowMultiple', 'toggle')}
    ${field('Background Color', 'backgroundColor', 'color')}
    ${field('Border Color', 'borderColor', 'color')}
    ${field('Border Width', 'borderWidth', 'range', '0,5,1')}
  </div>
`
JSFN;

// ══════════════════════════════════════════════════════════════════
// 5️⃣ ICON — What icon shows in the widget picker?
// ══════════════════════════════════════════════════════════════════
$widgetIcons['accordion'] = 'fa-list';
@endphp

{{-- 
══════════════════════════════════════════════════════════════════
6️⃣ COMPLEX INTERACTIVITY (Optional)
If accordion needs special JavaScript behavior, import it.
This JS file is ONLY loaded when accordion widget is used.
══════════════════════════════════════════════════════════════════
--}}
@push('scripts')
<script type="module">
  // This only loads when needed
  import { AccordionWidget } from '/js/page-builder/widgets/accordion.js';
  window.__accordionWidget = AccordionWidget;
</script>
@endpush
```

---

## 🚀 Separate Widget JavaScript File

### File: `resources/js/page-builder/widgets/accordion.js`

```javascript
/**
 * Accordion Widget - Isolated JavaScript Logic
 * 
 * This file ONLY handles accordion-specific behavior:
 * - Click to expand/collapse
 * - Animation
 * - Event handling
 * 
 * ✅ Completely separate from other widgets
 * ✅ Easy to debug
 * ✅ Can be tested independently
 */

export class AccordionWidget {
  /**
   * Initialize accordion behavior
   * @param {HTMLElement} element - The accordion container
   * @param {Object} settings - Widget settings
   */
  static init(element, settings) {
    const buttons = element.querySelectorAll('button');
    
    buttons.forEach((btn) => {
      btn.addEventListener('click', function() {
        const content = this.nextElementSibling;
        
        // Close other items if allowMultiple is false
        if (!settings.allowMultiple) {
          buttons.forEach((b) => {
            if (b !== btn) {
              b.nextElementSibling.style.display = 'none';
            }
          });
        }
        
        // Toggle current item
        content.style.display = 
          content.style.display === 'none' ? 'block' : 'none';
      });
    });
  }

  /**
   * Destroy accordion behavior (cleanup)
   */
  static destroy(element) {
    const buttons = element.querySelectorAll('button');
    buttons.forEach((btn) => {
      btn.replaceWith(btn.cloneNode(true));
    });
  }

  /**
   * Update accordion dynamically
   */
  static update(element, newSettings) {
    this.destroy(element);
    this.init(element, newSettings);
  }
}
```

---

## 📝 Workflow: Adding a New Feature to Accordion

### Scenario: "Add smooth animation when expanding/collapsing"

```
BEFORE: Widget in old system
├── Have to edit _scripts.blade.php (affects all widgets!)
├── Have to find accordion logic among 2000 lines
├── Risk breaking something else
└── Hard to test

AFTER: Widget in new system
├── Step 1: Open ONLY resources/views/admin/pages/partials/widgets/_accordion.blade.php
├── Step 2: Update the render function (add animation styles)
├── Step 3: Open ONLY resources/js/page-builder/widgets/accordion.js
├── Step 4: Add animation logic (setTimeout, requestAnimationFrame, etc)
├── Step 5: Test accordion alone
└── DONE - Other widgets untouched!
```

### Example Change:

**File: `_accordion.blade.php`** (Add transition)
```blade
@php
$widgetDefaults['accordion'] = function($base) {
    return array_merge($base, [
        'items' => [...],
        'allowMultiple' => false,
        'animationDuration' => 300,  // ← NEW
        'backgroundColor' => '#ffffff',
    ]);
};
@endphp
```

**File: `accordion.js`** (Add animation)
```javascript
export class AccordionWidget {
  static init(element, settings) {
    const duration = settings.animationDuration || 300;
    const buttons = element.querySelectorAll('button');
    
    buttons.forEach((btn) => {
      btn.addEventListener('click', function() {
        const content = this.nextElementSibling;
        
        // Smooth animation
        content.style.transition = `all ${duration}ms ease`;
        content.style.maxHeight = content.style.maxHeight === 'none' 
          ? '0px' 
          : 'none';
      });
    });
  }
}
```

---

## 📊 Isolation Benefits

| Scenario | Before | After |
|----------|--------|-------|
| **Add feature** | Edit `_scripts.blade.php` (2000+ lines) | Edit only widget file (100 lines) |
| **Debug issue** | Search through entire file | Open specific widget file |
| **Change styling** | Careful about CSS conflicts | Widget CSS is isolated |
| **Delete widget** | Remove from `_scripts.blade.php`, clean up JS | Delete ONE file |
| **Reuse widget** | Copy-paste from `_scripts.blade.php` + cleanup | Copy ONE file to new project |
| **Team work** | Merge conflicts in `_scripts.blade.php` | Each dev works on own widget file |
| **Test widget** | Test entire builder | Test widget in isolation |

---

## 🔄 How It All Works Together

### Step 1: Registration (One-time on page load)
```
User opens page builder
     ↓
_register.blade.php runs
     ↓
@include('widgets._accordion')
@include('widgets._button')
@include('widgets._card-basic')
... (70 total)
     ↓
Each widget file sets PHP arrays:
  - $widgetCategories
  - $widgetDefaults
  - $widgetRenders
  - $widgetPanels
  - $widgetIcons
```

### Step 2: Serialization (One-time on page load)
```
_scripts.blade.php runs
     ↓
Collects all PHP arrays
     ↓
Converts to JavaScript:
  - __WB_CATEGORIES
  - __WB_DEFAULTS
  - __WB_RENDERS
  - __WB_PANELS
  - __WB_ICONS
     ↓
Injects into Alpine.js component
```

### Step 3: Runtime (When user uses widget)
```
User clicks "Add Accordion"
     ↓
Alpine finds accordion render function
     ↓
executes __WB_RENDERS['accordion']
     ↓
HTML renders on canvas
     ↓
Alpine component calls:
  window.__accordionWidget.init(element, settings)
     ↓
accordion.js runs (isolated interactivity)
```

---

## ✅ Implementation Checklist

### Phase 1: Setup (Do once)
- [ ] Create `resources/js/page-builder/` directory
- [ ] Create `resources/js/page-builder/widgets/` directory
- [ ] Create widget template file (below)
- [ ] Update `_scripts.blade.php` to lazy-load widget JS

### Phase 2: Migrate Existing Widgets (Do for each widget)
- [ ] Extract widget JS logic from `_scripts.blade.php`
- [ ] Create `resources/js/page-builder/widgets/[widget-name].js`
- [ ] Update widget blade file with `@push('scripts')` to load JS
- [ ] Test widget works
- [ ] Delete old JS from `_scripts.blade.php`

### Phase 3: New Widgets (Going forward)
- [ ] Copy widget template
- [ ] Rename and customize blade file
- [ ] Create separate JS file if needed
- [ ] Add to `_register.blade.php` with one @include
- [ ] Done!

---

## 🎯 Widget Template (Use This For New Widgets)

### New Widget: `_my-widget.blade.php`

```blade
{{--
| Widget: My Widget
| Type: my-widget
| Category: Category Name
| Icon: fa-icon-name
--}}

@php
// Registration
$widgetCategories['Category Name'][] = [
    'type'  => 'my-widget',
    'label' => 'My Widget',
    'icon'  => 'fa-icon-name',
];

// Defaults
$widgetDefaults['my-widget'] = function($base) {
    return array_merge($base, [
        'propName' => 'defaultValue',
    ]);
};

// Render
$widgetRenders['my-widget'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle}">
    Your HTML here
  </div>`;
}
JSFN;

// Settings Panel
$widgetPanels['my-widget'] = <<<'JSFN'
(field, w) => `
  ${field('Field Label', 'propName', 'fieldType')}
`
JSFN;

// Icon
$widgetIcons['my-widget'] = 'fa-icon-name';
@endphp

@push('scripts')
<script type="module">
  import { MyWidget } from '/js/page-builder/widgets/my-widget.js';
  window.__myWidget = MyWidget;
</script>
@endpush
```

### Corresponding JS: `widgets/my-widget.js`

```javascript
export class MyWidget {
  static init(element, settings) {
    // Your logic here
  }

  static destroy(element) {
    // Cleanup
  }

  static update(element, newSettings) {
    this.destroy(element);
    this.init(element, newSettings);
  }
}
```

---

## 🎓 Key Principles

| Principle | Why | How |
|-----------|-----|-----|
| **One Widget = One Blade File** | Single responsibility | All blade code in `_accordion.blade.php` |
| **One Widget = One JS File** | Isolation | All JS in `accordion.js` |
| **Never Edit `_scripts.blade.php` for Widget Logic** | Scalability | Only core builder logic there |
| **Never Cross-Reference Widget Data** | Independence | Each widget is standalone |
| **Register = Include** | Simplicity | Just add `@include('widgets._my-widget')` |

---

## 📌 File Editing Reference

### To FIX a widget: Open
```
resources/views/admin/pages/partials/widgets/_accordion.blade.php
resources/js/page-builder/widgets/accordion.js
```

### To ADD a feature: Open
```
resources/views/admin/pages/partials/widgets/_accordion.blade.php
resources/js/page-builder/widgets/accordion.js
```

### To DELETE a widget: Delete
```
resources/views/admin/pages/partials/widgets/_accordion.blade.php
resources/js/page-builder/widgets/accordion.js
```

### Then remove from _register.blade.php:
```
// Remove this line:
@include('admin.pages.partials.widgets._accordion')
```

---

## ⚡ Performance Notes

✅ **Lazy Loading**: Widget JS only loads when widget is used
✅ **Caching**: PHP arrays cached in JS object
✅ **No Global Pollution**: Each widget namespace isolated
✅ **Tree-Shakeable**: Remove unused widgets = smaller bundle

---

## 🚦 Ready to Implement?

Would you like me to:
1. ✅ Create the directory structure
2. ✅ Migrate existing widgets to this system
3. ✅ Create the widget template generator
4. ✅ Set up lazy loading in `_scripts.blade.php`
