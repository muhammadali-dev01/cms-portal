# Widget System Architecture Diagram

## Complete System Flow

```
┌─────────────────────────────────────────────────────────────────────┐
│                     PAGE LOAD (One-time Setup)                      │
└─────────────────────────────────────────────────────────────────────┘

┌──────────────────────────┐
│   _register.blade.php    │  (Registration Hub)
│                          │
│ @include _accordion      │
│ @include _button         │
│ @include _card-basic     │
│ @include ... (70 widgets)│
└────────┬─────────────────┘
         │
         ├─→ Each widget file sets PHP arrays:
         │   • $widgetCategories[]
         │   • $widgetDefaults[]
         │   • $widgetRenders[]
         │   • $widgetPanels[]
         │   • $widgetIcons[]
         │
         └─→ Each widget file queues JS:
             • @push('scripts')
             • import MyWidgetClass

         
┌──────────────────────────┐
│   _scripts.blade.php     │  (Serializer & Core)
│                          │
│ Collects all PHP arrays  │
│ Converts to JS:          │
│ • __WB_CATEGORIES        │
│ • __WB_DEFAULTS          │
│ • __WB_RENDERS           │
│ • __WB_PANELS            │
│ • __WB_ICONS             │
│                          │
│ Creates Alpine component │
│ Initializes builder UI   │
└──────────────────────────┘


┌─────────────────────────────────────────────────────────────────────┐
│             RUNTIME (When User Interacts with Builder)              │
└─────────────────────────────────────────────────────────────────────┘

  USER CLICKS "Add Accordion"
         │
         ↓
  ┌──────────────────────────┐
  │  Alpine.js Component     │
  │  (pageBuilderV5)         │
  │                          │
  │  createWidget('accordion')
  └────────┬─────────────────┘
           │
           ├─→ Finds: __WB_DEFAULTS['accordion']
           ├─→ Creates component with defaults
           │
           ↓
  ┌──────────────────────────┐
  │  Render to Canvas        │
  │                          │
  │  execRender(            │
  │    __WB_RENDERS[accordion],
  │    component            │
  │  )                       │
  └────────┬─────────────────┘
           │
           ├─→ Executes render function
           ├─→ Returns HTML
           │
           ↓
  ┌──────────────────────────┐
  │  HTML on Canvas          │
  │  <div class="accordion">│
  │    <button>Item 1</button>
  │    <div>Content</div>    │
  │  </div>                  │
  └────────┬─────────────────┘
           │
           ├─→ User interacts (clicks expand)
           │
           ↓
  ┌──────────────────────────┐
  │  accordion.js (Isolated!)│
  │                          │
  │  AccordionWidget.init()  │
  │  - Add click handlers    │
  │  - Manage state         │
  │  - Handle animations    │
  └──────────────────────────┘


┌─────────────────────────────────────────────────────────────────────┐
│        DEVELOPER WORKFLOW: Add Feature to Accordion Widget          │
└─────────────────────────────────────────────────────────────────────┘

STEP 1: Add Setting to Widget
┌──────────────────────────────────────────┐
│ _accordion.blade.php                     │
│                                          │
│ $widgetDefaults['accordion'] = fn($base) │
│   return [..., 'newSetting' => value];   │
│                                          │
│ $widgetPanels['accordion'] = ...         │
│   field('New Setting', 'newSetting', ...) │
└──────────────────────────────────────────┘

STEP 2: Update Render
┌──────────────────────────────────────────┐
│ _accordion.blade.php                     │
│                                          │
│ $widgetRenders['accordion'] = ...        │
│   (comp, id, cls, wrapStyle, s, self) => │
│     return `<div>                        │
│       Use s.newSetting in HTML           │
│     </div>`;                             │
└──────────────────────────────────────────┘

STEP 3: Add Behavior
┌──────────────────────────────────────────┐
│ accordion.js                             │
│                                          │
│ export class AccordionWidget {           │
│   static init(element, settings) {       │
│     const newVal = settings.newSetting;  │
│     // Handle new behavior               │
│   }                                      │
│ }                                        │
└──────────────────────────────────────────┘

RESULT: Other widgets completely unaffected! ✅


┌─────────────────────────────────────────────────────────────────────┐
│                    ISOLATION GUARANTEE                              │
└─────────────────────────────────────────────────────────────────────┘

BEFORE (Old System):
┌─────────────────────────────────────┐
│  _scripts.blade.php (2000+ lines)   │
│  ├─ Accordion logic                 │
│  ├─ Button logic                    │
│  ├─ Card logic                      │
│  ├─ Form logic                      │
│  ├─ Gallery logic                   │
│  └─ ... (70 widget logics mixed)    │
└─────────────────────────────────────┘
❌ Change one = risk breaking others
❌ Hard to find code
❌ Difficult to test


AFTER (New System):
┌──────────────────────────────────────────┐
│  _accordion.blade.php (100 lines)        │ ← Only accordion
├─ accordion.js (50 lines)                 │ ← Only accordion
└──────────────────────────────────────────┘

┌──────────────────────────────────────────┐
│  _button.blade.php (100 lines)           │ ← Only button
├─ button.js (50 lines)                    │ ← Only button
└──────────────────────────────────────────┘

┌──────────────────────────────────────────┐
│  _card-basic.blade.php (100 lines)       │ ← Only card
├─ card-basic.js (50 lines)                │ ← Only card
└──────────────────────────────────────────┘

... (70 total, each isolated)

✅ Change accordion = only accordion files
✅ Easy to find code
✅ Easy to test
✅ Easy to delete
✅ Easy to reuse


┌─────────────────────────────────────────────────────────────────────┐
│              FILE ORGANIZATION BY RESPONSIBILITY                     │
└─────────────────────────────────────────────────────────────────────┘

FILE: resources/views/admin/pages/partials/_register.blade.php
PURPOSE: Widget discovery
CONTAINS: List of @include for each widget
RESPONSIBILITY: Register widgets
⚠️  EDIT WHEN: Adding/removing a widget
🚫 DON'T EDIT: Widget-specific logic

FILE: resources/views/admin/pages/partials/widgets/_accordion.blade.php
PURPOSE: Self-contained widget
CONTAINS: 
  - Registration data
  - Default settings
  - Render function
  - Settings panel UI
  - Import JS behavior
RESPONSIBILITY: Complete widget definition
⚠️  EDIT WHEN: Change widget appearance/settings
🚫 DON'T EDIT: Core builder logic

FILE: resources/js/page-builder/widgets/accordion.js
PURPOSE: Widget behavior
CONTAINS:
  - Event handlers
  - Animation logic
  - State management
  - DOM manipulation
RESPONSIBILITY: Widget interactivity
⚠️  EDIT WHEN: Change widget behavior
🚫 DON'T EDIT: Other widget behavior

FILE: resources/views/admin/pages/partials/_scripts.blade.php
PURPOSE: Core builder engine
CONTAINS:
  - Alpine component definition
  - Universal widget rendering system
  - Undo/redo logic
  - Canvas management
RESPONSIBILITY: Page builder core
⚠️  EDIT WHEN: Fixing core bugs / adding universal features
🚫 DON'T EDIT: Widget-specific logic

FILE: resources/views/admin/pages/partials/_canvas.blade.php
PURPOSE: Render canvas area
RESPONSIBILITY: Display widgets on canvas
🚫 DON'T EDIT: Widget logic here

FILE: resources/views/admin/pages/partials/_panel_right.blade.php
PURPOSE: Settings panel UI
RESPONSIBILITY: Display settings panel
🚫 DON'T EDIT: Widget logic here


┌─────────────────────────────────────────────────────────────────────┐
│                   DEVELOPER RESPONSIBILITIES                         │
└─────────────────────────────────────────────────────────────────────┘

Dev A: Working on Accordion
├─ Edit _accordion.blade.php
├─ Edit accordion.js
└─ Changes isolated ✅

Dev B: Working on Button
├─ Edit _button.blade.php
├─ Edit button.js
└─ No conflicts with Dev A ✅

Dev C: Adding new hero widget
├─ Create _hero-new.blade.php
├─ Create hero-new.js
├─ Add line to _register.blade.php
└─ No merge conflicts with Dev A/B ✅


┌─────────────────────────────────────────────────────────────────────┐
│                       PERFORMANCE MODEL                              │
└─────────────────────────────────────────────────────────────────────┘

PAGE LOAD:
- _register.blade.php runs (collect widget definitions)
- _scripts.blade.php runs (initialize Alpine)
- Widget JS files queued but NOT loaded yet
- ✅ Fast initial load

WHEN USER ADDS ACCORDION:
- accordion.js is loaded (lazy)
- AccordionWidget.init() runs
- ✅ Only accordion.js loaded

WHEN USER ADDS BUTTON:
- button.js is loaded (lazy)
- ButtonWidget.init() runs
- ✅ Only button.js loaded

RESULT:
- User only downloads JS for widgets they use
- Smaller bundle size
- Faster page load
- Better performance ✅
