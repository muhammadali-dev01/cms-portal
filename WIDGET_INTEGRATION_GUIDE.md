# Widget Integration Guide

## 🔗 How the New Widget System Works

### Current State
```
Widget Blade File → Data Arrays → _scripts.blade.php → Alpine Component → Canvas
  ↓
  Registration + Render Function + Panel
  ↓
  Serialized to JS
  ↓
  Executed in Canvas
```

### New State With Isolated JS
```
Widget Blade File → Data Arrays → _scripts.blade.php → Alpine Component → Canvas
  ↓                                                                          ↓
  Registration +                                                      Auto-Detect init() function
  Render Function +                                                   ↓
  Panel                                                         Load widget JS (lazy)
  ↓                                                             ↓
  Widget-specific JS File                                  Call window.initWidgetName()
  ↓
  Exported class with methods
```

---

## 🛠️ Integration Steps

### Step 1: Update _scripts.blade.php

Find the `renderWidget()` method and add widget initialization logic:

```javascript
renderWidget(comp) {
  // ... existing render code ...

  // NEW: Auto-initialize widget if JS exists
  const html = __execRender(fnStr, comp, id, cls, wrapStyle, s, this);
  
  this.$nextTick(() => {
    const widgetElement = document.querySelector(`[data-widget-id="${comp.id}"]`);
    if (widgetElement) {
      // Try to initialize widget
      this.initializeWidget(comp.type, widgetElement, s);
    }
  });

  return html;
}

// NEW: Widget initialization method
initializeWidget(widgetType, element, settings) {
  const initFunctionName = 'init' + this.capitalize(widgetType);
  
  if (window[initFunctionName] && typeof window[initFunctionName] === 'function') {
    try {
      window[initFunctionName](element, settings);
      console.log(`Initialized widget: ${widgetType}`);
    } catch (e) {
      console.error(`Error initializing ${widgetType}:`, e);
    }
  }
}

// Helper to convert string to PascalCase
capitalize(str) {
  return str
    .split('-')
    .map(word => word.charAt(0).toUpperCase() + word.slice(1))
    .join('');
}
```

### Step 2: Ensure @push('widget-scripts') Works

The _scripts.blade.php already includes @push('widget-scripts') section. When rendering the page, make sure the scripts are executed:

```blade
{{-- In your layout or page view --}}
@stack('widget-scripts')
```

### Step 3: Verify Data Attributes

Make sure widget render functions use data attributes instead of inline onclick:

```javascript
// ✅ GOOD - Uses data attributes
<button data-accordion-toggle="0">Click</button>

// ❌ BAD - Uses inline onclick
<button onclick="someFunction()">Click</button>
```

---

## 📝 Widget Initialization Flow

```
1. User adds widget to canvas
   ↓
2. Alpine component calls renderWidget(comp)
   ↓
3. Widget blade render function returns HTML
   ↓
4. HTML is inserted into DOM
   ↓
5. Alpine calls $nextTick()
   ↓
6. Widget element is now in DOM
   ↓
7. initializeWidget() checks for window.initWidgetName()
   ↓
8. If exists, calls window.initWidgetName(element, settings)
   ↓
9. Widget JS class initializes
   ↓
10. Event listeners attached
   ↓
11. Widget fully functional!
```

---

## 🧪 Testing Widget Integration

### Test 1: Accordion Widget
```javascript
// 1. Open page with accordion widget
// 2. Click expand button
// Expected: Item expands smoothly, icon rotates
// 3. Click collapse button
// Expected: Item collapses smoothly, icon rotates back
// 4. Edit accordion settings (add item)
// Expected: New item appears without page reload
```

### Test 2: Image Carousel Widget
```javascript
// 1. Open page with carousel
// 2. Check console for: "Initialized widget: image-carousel"
// 3. Click next/prev buttons
// Expected: Smooth scroll to next/prev image
// 4. Hover over carousel
// Expected: Autoplay pauses (if enabled)
// 5. Move mouse away
// Expected: Autoplay resumes
```

### Test 3: Form Advanced Widget
```javascript
// 1. Open form widget
// 2. Try to submit empty
// Expected: Validation errors show
// 3. Fill in valid data
// 4. Submit form
// Expected: Form hides, success message shows
// 5. After 3 seconds
// Expected: Form resets and appears again
```

### Test 4: Gallery Grid Widget
```javascript
// 1. Open gallery widget
// 2. Click on image
// Expected: Lightbox opens
// 3. Click next/prev arrows
// Expected: Navigate through images
// 4. Press Escape key
// Expected: Lightbox closes
// 5. Click outside lightbox
// Expected: Lightbox closes
```

---

## 🔍 Debugging Widget Issues

### Issue: Widget JS not loading

**Check:**
1. Is @push('widget-scripts') in blade file?
2. Is window.initWidgetName registered?
3. Check browser console for errors

```javascript
// Check if initializer is registered
console.log(window.initAccordion); // Should not be undefined
console.log(window.initImageCarousel); // Should not be undefined
```

### Issue: Events not firing

**Check:**
1. Are data attributes correct? `[data-accordion-toggle]`
2. Is addEventListener working? Check browser console
3. Is element in DOM? Use `console.log(element)`

```javascript
// Debug in widget JS
attachEventListeners() {
  console.log('Attaching listeners to:', this.element);
  console.log('Found buttons:', this.buttons);
  
  this.buttons.forEach((btn, idx) => {
    console.log(`Attaching listener to button ${idx}`);
    btn.addEventListener('click', () => {
      console.log(`Button ${idx} clicked`);
      // Handle click
    });
  });
}
```

### Issue: Settings not updating

**Check:**
1. Is update() method called?
2. Are settings being passed correctly?
3. Check console.log in update()

```javascript
// Add logging
update(newSettings) {
  console.log('Updating widget with:', newSettings);
  this.settings = { ...this.settings, ...newSettings };
  console.log('New settings:', this.settings);
}
```

---

## 📋 Checklist for New Widget Migration

- [ ] Create blade file `_widget-name.blade.php`
- [ ] Add registration (category, label, icon)
- [ ] Add defaults function
- [ ] Add render function with data attributes
- [ ] Add settings panel
- [ ] Create JS file `resources/js/page-builder/widgets/widget-name.js`
- [ ] Export widget class
- [ ] Implement init() method
- [ ] Implement attachEventListeners()
- [ ] Implement destroy()
- [ ] Implement update()
- [ ] Register global initializer: `window.initWidgetName = ...`
- [ ] Add @push('widget-scripts') in blade file
- [ ] Test widget rendering
- [ ] Test all interactivity
- [ ] Test settings updates
- [ ] Test in preview mode
- [ ] Test data persistence
- [ ] No console errors
- [ ] No impact on other widgets

---

## 🎓 Common Patterns

### Pattern 1: Event Delegation
```javascript
// ❌ Don't attach to individual elements (breaks with dynamic content)
element.querySelectorAll('.item').forEach(item => {
  item.addEventListener('click', handler);
});

// ✅ Do use event delegation
element.addEventListener('click', (e) => {
  if (e.target.matches('.item')) {
    handler(e.target);
  }
});
```

### Pattern 2: Widget State
```javascript
// ❌ Don't use global state
let currentIndex = 0; // Global - bad!

// ✅ Do use instance state
class CarouselWidget {
  constructor(element, settings) {
    this.currentIndex = 0; // Instance - good!
  }
}
```

### Pattern 3: Cleanup
```javascript
// ✅ Always remove listeners on destroy
destroy() {
  this.buttons.forEach(btn => {
    btn.replaceWith(btn.cloneNode(true)); // Removes all listeners
  });
}
```

### Pattern 4: Settings
```javascript
// ❌ Don't mutate settings
this.settings.value = newValue;

// ✅ Do merge new settings
this.settings = { ...this.settings, ...newSettings };
```

---

## 🚀 Performance Tips

1. **Lazy Load JS**: Only load widget JS when widget is added
2. **Debounce Events**: Use debounce for frequent events
3. **Throttle Scroll**: Use throttle for scroll handlers
4. **Remove Listeners**: Always clean up on destroy()
5. **Cache Selectors**: Don't query DOM repeatedly

```javascript
// ✅ Good - cached selector
class MyWidget {
  constructor(element) {
    this.element = element;
    this.button = element.querySelector('button'); // Cache
  }
  
  handleClick() {
    this.button.style.color = 'red'; // Use cache
  }
}

// ❌ Bad - repeated query
class MyWidget {
  handleClick() {
    this.element.querySelector('button').style.color = 'red'; // Query again
  }
}
```

---

## 📞 Support

If widget doesn't work:
1. Check browser console for errors
2. Verify data attributes match JS selectors
3. Check if initializer function is registered
4. Test in isolation (add widget only, no others)
5. Check for conflicts with other widgets
6. Review widget JS file for syntax errors
