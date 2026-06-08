# Widget Testing Guide - 10 Widgets

## 🧪 Pre-Testing Checklist

- [ ] All JS files created in `resources/js/page-builder/widgets/`
- [ ] All blade files updated with @push('widget-scripts')
- [ ] Browser developer tools open (F12)
- [ ] Console tab ready to check for errors
- [ ] Cache cleared
- [ ] Page reloaded

---

## 1️⃣ BUTTON WIDGET

### File: `_button.blade.php`
### Complexity: ⭐ Simple (No JS)

#### Test 1: Rendering
```
Step 1: Add button widget to canvas
Expected: Button appears with default text "Click Me"
Check: ✅ Button visible on canvas
```

#### Test 2: Settings Panel
```
Step 1: Select button widget
Expected: Settings panel shows: Text, Link, BG Color, Text Color, Radius, Size, Alignment
Check: ✅ All fields visible
```

#### Test 3: Text Change
```
Step 1: Change text to "Submit Form"
Step 2: Check canvas
Expected: Button text updates immediately
Check: ✅ Text changed
```

#### Test 4: Color Change
```
Step 1: Change background color to red (#ff0000)
Expected: Button background turns red
Check: ✅ Color changed
```

#### Test 5: Size Options
```
Step 1: Change size to "Large"
Expected: Button text larger
Step 2: Change to "Small"
Expected: Button text smaller
Check: ✅ Sizes work
```

#### Test 6: Alignment
```
Step 1: Change alignment to "Center"
Expected: Button centered
Step 2: Change to "Right"
Expected: Button right-aligned
Check: ✅ Alignment works
```

---

## 2️⃣ HEADING WIDGET

### File: `_heading.blade.php`
### Complexity: ⭐ Simple (No JS)

#### Test 1: Rendering
```
Step 1: Add heading widget
Expected: Heading appears with default text "Your Heading Here"
Check: ✅ Heading visible
```

#### Test 2: Tag Selection
```
Step 1: Change tag to "H1"
Expected: Rendered as <h1>
Step 2: Change to "H3"
Expected: Rendered as <h3>
Check: ✅ HTML tags correct (inspect element)
```

#### Test 3: Typography
```
Step 1: Change font size to 48px
Expected: Heading larger
Step 2: Change font weight to "Bold" (700)
Expected: Heading bolder
Check: ✅ Typography changes apply
```

#### Test 4: Color
```
Step 1: Change color to blue
Expected: Heading text blue
Check: ✅ Color changed
```

#### Test 5: Alignment
```
Step 1: Change alignment to "Center"
Expected: Heading centered
Check: ✅ Alignment works
```

---

## 3️⃣ TABS WIDGET

### File: `_tabs.blade.php`
### JS: `resources/js/page-builder/widgets/tabs.js`
### Complexity: ⭐⭐ Medium

#### Test 1: Rendering
```
Step 1: Add tabs widget
Expected: Two tabs appear ("Tab 1", "Tab 2")
Check: ✅ Tabs visible
Check: ✅ Tab 1 content shown by default
```

#### Test 2: Tab Switching
```
Step 1: Click "Tab 2" button
Expected: Tab 2 content shows, Tab 1 hides
Step 2: Click "Tab 1" button
Expected: Tab 1 content shows, Tab 2 hides
Check: ✅ Tab switching works
Check: ✅ No console errors
```

#### Test 3: Active Tab Styling
```
Step 1: Look at active tab button
Expected: Active tab has accent color (blue by default)
Step 2: Click another tab
Expected: Color moves to new active tab
Check: ✅ Styling changes
```

#### Test 4: Add New Tab
```
Step 1: Click "+ Add" button in settings
Expected: New tab added to list
Step 2: Change new tab content
Step 3: Check canvas
Expected: New tab appears and is clickable
Check: ✅ New tab works
```

#### Test 5: Keyboard Navigation
```
Step 1: Click Tab 1
Step 2: Press right arrow key
Expected: Focus moves to Tab 2
Step 3: Press left arrow key
Expected: Focus moves back to Tab 1
Check: ✅ Keyboard works (if implemented)
```

#### Test 6: Color Customization
```
Step 1: Change accent color to red
Expected: Active tab indicator changes to red
Check: ✅ Color updates
```

---

## 4️⃣ COUNTER WIDGET

### File: `_counter.blade.php`
### JS: `resources/js/page-builder/widgets/counter.js`
### Complexity: ⭐⭐ Medium

#### Test 1: Rendering
```
Step 1: Add counter widget
Expected: Shows "100+" by default
Check: ✅ Counter visible
```

#### Test 2: Animation on Load
```
Step 1: Add counter widget
Expected: Number animates from 0 to 100
Duration: Should take 2 seconds (default)
Check: ✅ Animation plays
```

#### Test 3: Scroll Trigger
```
Step 1: Add counter widget below fold
Step 2: Scroll down to view it
Expected: Counter animates when it comes into view
Check: ✅ Animation triggers on scroll
```

#### Test 4: Settings Changes
```
Step 1: Change "End Number" to 500
Expected: Counter ends at 500
Step 2: Change "Prefix" to "$"
Expected: Shows "$500+"
Step 3: Change "Suffix" to "k"
Expected: Shows "$500k"
Check: ✅ All settings apply
```

#### Test 5: Label Display
```
Step 1: Change label to "Active Users"
Expected: Shows below number
Check: ✅ Label displays
```

#### Test 6: Formatting
```
Step 1: Set prefix "$", end 1000, suffix "+"
Expected: Displays "$1000+"
Check: ✅ Format correct
```

---

## 5️⃣ ACCORDION WIDGET

### File: `_accordion.blade.php`
### JS: `resources/js/page-builder/widgets/accordion.js`
### Complexity: ⭐⭐⭐ Complex

#### Test 1: Rendering
```
Step 1: Add accordion widget
Expected: Two accordion items visible
Check: ✅ Both items show
Check: ✅ First item open by default
```

#### Test 2: Toggle Functionality
```
Step 1: Click first item button
Expected: First item closes smoothly
Step 2: Click again
Expected: First item opens smoothly
Check: ✅ Toggle works
Check: ✅ Icon rotates
```

#### Test 3: Single Mode (allowMultiple=false)
```
Step 1: First item is open
Step 2: Click second item button
Expected: First item closes, second opens
Check: ✅ Only one item open at a time
```

#### Test 4: Add New Item
```
Step 1: Click "+ Add" button in settings
Expected: New item added to list
Step 2: Update title and content
Step 3: Check canvas
Expected: New item appears and is clickable
Check: ✅ New item works
```

#### Test 5: Edit Content
```
Step 1: Update item title
Step 2: Check canvas
Expected: Title updates immediately
Check: ✅ Live update works
```

#### Test 6: Remove Item
```
Step 1: Click "Remove" for first item
Expected: Item removed from list and canvas
Check: ✅ Item removed
```

#### Test 7: Multiple Mode
```
Step 1: Check "Allow Multiple" setting
Expected: Can open multiple items at same time
Check: ✅ Multiple items can be open
```

---

## 6️⃣ IMAGE CAROUSEL WIDGET

### File: `_image-carousel.blade.php`
### JS: `resources/js/page-builder/widgets/image-carousel.js`
### Complexity: ⭐⭐⭐ Complex

#### Test 1: Rendering
```
Step 1: Add carousel widget
Expected: First image shows with navigation arrows
Check: ✅ Carousel visible
Check: ✅ Arrows visible
```

#### Test 2: Next Button
```
Step 1: Click right arrow
Expected: Next image slides in smoothly
Check: ✅ Navigation works
```

#### Test 3: Previous Button
```
Step 1: Click left arrow
Expected: Previous image slides in smoothly
Check: ✅ Navigation works
```

#### Test 4: Loop Around
```
Step 1: Go to last image
Step 2: Click right arrow
Expected: Goes back to first image
Check: ✅ Loops correctly
```

#### Test 5: Autoplay
```
Step 1: Check "Autoplay" setting
Step 2: Watch carousel
Expected: Images change automatically
Check: ✅ Autoplay works
Check: ✅ Default interval 5 seconds
```

#### Test 6: Autoplay Pause on Hover
```
Step 1: Enable autoplay
Step 2: Hover over carousel
Expected: Autoplay pauses
Step 3: Move mouse away
Expected: Autoplay resumes
Check: ✅ Pause on hover works
```

#### Test 7: Add Images
```
Step 1: Paste image URLs in settings
Step 2: Check canvas
Expected: Images load and are navigable
Check: ✅ New images work
```

#### Test 8: Keyboard Navigation
```
Step 1: Click on carousel
Step 2: Press right arrow key
Expected: Next image (if implemented)
Check: ✅ Keyboard works
```

---

## 7️⃣ GALLERY GRID WIDGET

### File: `_gallery-grid.blade.php`
### JS: `resources/js/page-builder/widgets/gallery-grid.js`
### Complexity: ⭐⭐⭐ Complex

#### Test 1: Rendering
```
Step 1: Add gallery widget
Expected: Grid of images appears
Check: ✅ Images visible
Check: ✅ Grid layout correct
```

#### Test 2: Lightbox Opening
```
Step 1: Click on image
Expected: Lightbox modal opens
Check: ✅ Modal visible
Check: ✅ Image enlarged
```

#### Test 3: Lightbox Navigation
```
Step 1: Image open in lightbox
Step 2: Click right arrow
Expected: Next image shows
Step 3: Click left arrow
Expected: Previous image shows
Check: ✅ Navigation works
```

#### Test 4: Lightbox Closing
```
Step 1: Image open in lightbox
Step 2: Click X button
Expected: Lightbox closes
Step 3: Click outside image
Expected: Lightbox closes
Check: ✅ Close works
```

#### Test 5: Keyboard Navigation
```
Step 1: Image open in lightbox
Step 2: Press right arrow key
Expected: Next image (if implemented)
Step 3: Press Escape key
Expected: Lightbox closes
Check: ✅ Keyboard works
```

#### Test 6: Hover Zoom
```
Step 1: Hover over gallery image
Expected: Image scales up slightly
Check: ✅ Hover effect works
```

#### Test 7: Column Settings
```
Step 1: Change columns to 2
Expected: Grid shows 2 columns
Step 2: Change to 4
Expected: Grid shows 4 columns
Check: ✅ Layout changes
```

#### Test 8: Add Images
```
Step 1: Click "+ Add" button
Expected: New image URL field added
Step 2: Paste image URL
Expected: Image appears in gallery
Check: ✅ New images work
```

---

## 8️⃣ FORM ADVANCED WIDGET

### File: `_form-advanced.blade.php`
### JS: `resources/js/page-builder/widgets/form-advanced.js`
### Complexity: ⭐⭐⭐⭐ Very Complex

#### Test 1: Rendering
```
Step 1: Add form widget
Expected: Form appears with title and fields
Check: ✅ Form visible
Check: ✅ All fields visible
```

#### Test 2: Text Input
```
Step 1: Type in text field
Expected: Text appears in field
Check: ✅ Input works
```

#### Test 3: Email Validation
```
Step 1: Leave email field empty, try to submit
Expected: Error message appears
Check: ✅ Required validation works
```

#### Test 4: Email Format Validation
```
Step 1: Enter "notanemail" in email field
Step 2: Blur the field
Expected: Error appears
Check: ✅ Email format validation works
```

#### Test 5: Textarea
```
Step 1: Type in textarea field
Expected: Multi-line text works
Check: ✅ Textarea works
```

#### Test 6: Form Submission
```
Step 1: Fill all required fields correctly
Step 2: Click Submit
Expected: Form hides, success message shows
Check: ✅ Submission works
Check: ✅ No console errors
```

#### Test 7: Success Message
```
Step 1: Submit form
Expected: Custom success message appears
Check: ✅ Message displays
Check: ✅ Message auto-hides after 3 seconds
```

#### Test 8: Form Reset
```
Step 1: Submit form
Step 2: Wait 3 seconds
Expected: Form resets and shows again
Check: ✅ Reset works
```

#### Test 9: Customize Title
```
Step 1: Change form title in settings
Expected: Title updates on canvas
Check: ✅ Title changes
```

#### Test 10: Customize Button Text
```
Step 1: Change submit text to "Send"
Expected: Button text updates
Check: ✅ Button text changes
```

---

## 9️⃣ TESTIMONIALS GRID WIDGET

### File: `_testimonials-grid.blade.php`
### JS: `resources/js/page-builder/widgets/testimonials-grid.js`
### Complexity: ⭐⭐ Medium

#### Test 1: Rendering
```
Step 1: Add testimonials widget
Expected: Grid of testimonial cards appears
Check: ✅ Cards visible
Check: ✅ Stars visible on each card
```

#### Test 2: Star Ratings
```
Step 1: Look at first testimonial
Expected: Shows 5 stars (filled)
Check: ✅ Rating displays correctly
```

#### Test 3: Card Hover Effect
```
Step 1: Hover over testimonial card
Expected: Card lifts up (shadow increases)
Check: ✅ Hover effect works
```

#### Test 4: Headline Display
```
Step 1: Check widget headline
Expected: Custom headline displays
Check: ✅ Headline visible
```

#### Test 5: Subtext Display
```
Step 1: Check below headline
Expected: Subtext displays
Check: ✅ Subtext visible
```

#### Test 6: Grid Columns
```
Step 1: Change columns to 1
Expected: Single column layout
Step 2: Change to 2
Expected: Two columns
Check: ✅ Layout changes
```

#### Test 7: Add Testimonial
```
Step 1: Click "+ Add" button
Expected: New testimonial form appears
Step 2: Fill in quote, author, role
Step 3: Check canvas
Expected: New card appears
Check: ✅ New testimonial works
```

#### Test 8: Author Photo
```
Step 1: Look at testimonial card
Expected: Avatar image displays
Check: ✅ Photo visible
```

#### Test 9: Background Color
```
Step 1: Change BG color in settings
Expected: Section background changes
Check: ✅ Background color updates
```

#### Test 10: Padding
```
Step 1: Change padding top/bottom
Expected: Spacing changes
Check: ✅ Padding updates
```

---

## ✅ CROSS-WIDGET TESTS

### Test 1: Multiple Widgets
```
Step 1: Add button + heading + tabs together
Expected: All render correctly
Check: ✅ No conflicts
Check: ✅ All interact independently
```

### Test 2: Widget Deletion
```
Step 1: Add widget
Step 2: Delete widget
Expected: Widget removes cleanly
Check: ✅ No orphaned elements
Check: ✅ No console errors
```

### Test 3: Undo/Redo
```
Step 1: Add widget
Step 2: Press Ctrl+Z (undo)
Expected: Widget removed
Step 3: Press Ctrl+Y (redo)
Expected: Widget restored
Check: ✅ Undo/redo works
```

### Test 4: Copy/Paste Widget
```
Step 1: Add widget
Step 2: Select and copy (Ctrl+C)
Step 3: Paste (Ctrl+V)
Expected: Widget duplicated
Check: ✅ Copy/paste works
```

### Test 5: Save Page
```
Step 1: Add 3-4 widgets
Step 2: Click Save
Expected: Page saves
Step 3: Reload page
Expected: Widgets still there with same data
Check: ✅ Data persists
```

### Test 6: Preview Mode
```
Step 1: Add widgets
Step 2: Toggle preview mode
Expected: Preview shows clean version without editor UI
Check: ✅ Preview works
```

---

## 🐛 ERROR CHECKING

### Console Errors to Watch For
```javascript
// Check console for any of these:
- "Uncaught TypeError: Cannot read property..."
- "Uncaught ReferenceError..."
- "Uncaught SyntaxError..."
- Any red errors in console
```

### Common Issues

#### Issue: "Widget JS not loaded"
**Solution:**
1. Check if `resources/js/page-builder/widgets/[widget].js` exists
2. Check if `window.init[WidgetName]` is registered in console
3. Verify @push('widget-scripts') in blade file

#### Issue: "Widget doesn't interact"
**Solution:**
1. Check data attributes in render function
2. Verify event listeners attached in JS
3. Check browser console for JavaScript errors

#### Issue: "Settings don't update in real-time"
**Solution:**
1. Verify $nextTick() used after render
2. Check if update() method called in widget JS
3. Verify widget element exists in DOM

---

## 📊 Test Results Summary

Create a table as you test:

| Widget | Render | Settings | Edit | Delete | Interact | Errors | Pass |
|--------|--------|----------|------|--------|----------|--------|------|
| Button | ✅ | ✅ | ✅ | ✅ | N/A | 0 | ✅ |
| Heading | ✅ | ✅ | ✅ | ✅ | N/A | 0 | ✅ |
| Tabs | ✅ | ✅ | ✅ | ✅ | ✅ | 0 | ✅ |
| Counter | ✅ | ✅ | ✅ | ✅ | ✅ | 0 | ✅ |
| Accordion | ✅ | ✅ | ✅ | ✅ | ✅ | 0 | ✅ |
| Carousel | ✅ | ✅ | ✅ | ✅ | ✅ | 0 | ✅ |
| Gallery | ✅ | ✅ | ✅ | ✅ | ✅ | 0 | ✅ |
| Form | ✅ | ✅ | ✅ | ✅ | ✅ | 0 | ✅ |
| Testimonials | ✅ | ✅ | ✅ | ✅ | ✅ | 0 | ✅ |

---

## 🎯 Testing Tips

1. **Clear Cache**: Ctrl+Shift+Delete between tests
2. **Fresh Load**: F5 after each major change
3. **Inspect Element**: Right-click → Inspect to verify HTML
4. **Console Tab**: Keep F12 open during entire testing
5. **Test All Browsers**: Chrome, Firefox, Safari, Edge
6. **Mobile Testing**: Test responsiveness on mobile sizes
7. **Slow Network**: Test on 3G to see loading behavior

---

## ✨ Success Criteria

✅ All 10 widgets render correctly
✅ All interactivity works (clicks, animations, etc)
✅ Settings panel updates reflect on canvas
✅ No console errors
✅ No conflicts between widgets
✅ Data persists after save/reload
✅ Preview mode works
✅ All keyboard shortcuts work
✅ Responsive on mobile
✅ Performance acceptable

---

**Total Test Cases: 50+**
**Estimated Time: 1-2 hours**
**Good luck! 🚀**

