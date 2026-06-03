# Quick Reference: Widget Workflow

## 📁 File Locations at a Glance

```
🟢 WIDGET UI TEMPLATE
resources/views/admin/pages/partials/widgets/_widget-name.blade.php
  - Registration
  - Defaults
  - Render (HTML)
  - Settings Panel
  - Icon

🟢 WIDGET LOGIC (if complex)
resources/js/page-builder/widgets/widget-name.js
  - Interactivity
  - Event handling
  - Animations

🟡 REGISTRATION HUB (add new widget here only!)
resources/views/admin/pages/partials/_register.blade.php
  - @include('admin.pages.partials.widgets._widget-name')

🔵 CORE BUILDER (never edit for widget logic)
resources/views/admin/pages/partials/_scripts.blade.php
  - Already handles everything
  - Just serializes widget data
```

---

## ✨ Common Tasks

### ➕ Add New Widget
1. Copy template → `_my-widget.blade.php`
2. Customize blade file
3. Create JS file if needed → `my-widget.js`
4. Add one line to `_register.blade.php`:
   ```blade
   @include('admin.pages.partials.widgets._my-widget')
   ```
5. Done ✅

### 🔧 Add Feature to Existing Widget
1. Open widget blade file: `_accordion.blade.php`
2. Update `$widgetDefaults`, `$widgetRenders`, `$widgetPanels`
3. Open widget JS file: `accordion.js`
4. Add feature logic
5. Test accordion alone
6. Done ✅

### 🐛 Fix Bug in Widget
1. Open widget blade file: `_button.blade.php`
2. Find issue in render or panel
3. Open widget JS file: `button.js`
4. Find issue in behavior
5. Fix it
6. Test widget
7. Done ✅ (no impact on other widgets)

### 🗑️ Delete Widget
1. Delete file: `_accordion.blade.php`
2. Delete file: `accordion.js`
3. Remove line from `_register.blade.php`
4. Done ✅

---

## 🎯 Decision Matrix

| Need to | Open File | Why |
|---------|-----------|-----|
| **Add widget** | `_register.blade.php` | One-line inclusion |
| **Change widget appearance** | `_accordion.blade.php` | Render function |
| **Change widget defaults** | `_accordion.blade.php` | Defaults function |
| **Change widget settings UI** | `_accordion.blade.php` | Panel function |
| **Add widget behavior** | `accordion.js` | Interactivity |
| **Fix widget bug** | Widget blade + JS files | Isolated widget |
| **Update core logic** | `_scripts.blade.php` | Only if affecting all widgets |

---

## 🚫 What NOT to Do

❌ **Don't edit `_scripts.blade.php` for widget logic**
→ Edit widget blade file instead

❌ **Don't hardcode widget data in multiple places**
→ Keep it in ONE widget file

❌ **Don't mix widgets in same JS file**
→ Each widget gets its own JS file

❌ **Don't forget to add @include in _register.blade.php**
→ Widget won't appear if not registered

---

## 📊 File Relationships

```
_register.blade.php (Hub)
├── @include _accordion.blade.php      → Registers accordion
│   └── @push('scripts') → accordion.js  → Accordion behavior
│
├── @include _button.blade.php         → Registers button
│   └── @push('scripts') → button.js     → Button behavior
│
├── @include _card-basic.blade.php     → Registers card
│   └── @push('scripts') → card-basic.js → Card behavior
│
└── ... (70 total)

↓

_scripts.blade.php (Serializer)
- Collects all PHP arrays
- Converts to JS constants
- Injects into Alpine
```

---

## ✅ Implementation Order

### Week 1: Setup Infrastructure
- [ ] Create `/resources/js/page-builder/` structure
- [ ] Create widget template files
- [ ] Document workflow

### Week 2-3: Migrate Complex Widgets
- [ ] Extract form-advanced.js
- [ ] Extract image-carousel.js
- [ ] Extract hero-default.js
- [ ] Extract gallery-grid.js

### Week 4: Migrate Simple Widgets
- [ ] Extract remaining widget JS

### Ongoing: New Development
- [ ] All new widgets follow isolated pattern
- [ ] Each dev works on own widget files
- [ ] Zero merge conflicts in core files

