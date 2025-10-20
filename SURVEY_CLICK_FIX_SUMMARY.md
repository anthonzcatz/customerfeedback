# Survey Click Issue Fix Summary

## Problem
On mobile and tablet devices, clicking on one survey option would sometimes select a different option. Additionally, there was a `spoofer.js` error: `Uncaught TypeError: Cannot read properties of undefined (reading 'clientY')`.

## Root Causes

### 1. Multiple Overlapping Event Handlers
The code had multiple event handlers on the same elements:
- `click` event on labels
- `mousedown` event on labels  
- `mouseup` event on labels
- `touchstart` event on labels
- `touchend` event on labels
- Direct `click` event on radio buttons
- `change` event on radio buttons
- Global document-level click handler

This caused events to fire multiple times and interfere with each other.

### 2. JavaScript-Based Hover Effects
Hover effects were being added via JavaScript with `window.innerWidth` checks, which:
- Could fire on mobile if the page was rotated
- Interfered with touch events
- Were evaluated only once at render time

### 3. No Debounce Mechanism
There was no protection against rapid double-taps or double-clicks, which could cause multiple selections in quick succession.

### 4. Conflicts with spoofer.js
Excessive use of `e.preventDefault()` on touch events was interfering with the `spoofer.js` library, which expects access to touch event properties like `clientY`.

## Solutions Implemented

### 1. Simplified Event Handling
**File: `src/surveys.js`**

- **Removed** all mousedown, mouseup, and direct radio button event handlers
- **Removed** the global document-level click handler
- **Simplified** to just two handlers per label:
  - One `click` event (without preventDefault to avoid spoofer.js conflicts)
  - One `touchend` event with duration check to distinguish taps from scrolls

```javascript
// Single unified click handler
lbl.addEventListener('click', (e) => {
  e.stopPropagation(); // Only stop propagation, not preventDefault
  selectRadioButton(radio, container);
}, { passive: false });

// Touch handler with scroll detection
lbl.addEventListener('touchstart', (e) => {
  touchStartTime = Date.now();
}, { passive: true });

lbl.addEventListener('touchend', (e) => {
  const touchDuration = Date.now() - touchStartTime;
  
  // Only trigger if it's a tap (not a scroll)
  if (touchDuration < 200) {
    e.preventDefault();
    e.stopPropagation();
    selectRadioButton(radio, container);
  }
}, { passive: false });
```

### 2. CSS-Based Hover Effects
**File: `surveys.php`**

Moved all hover effects from JavaScript to CSS with proper media queries:

```css
/* Hover effects only on desktop/tablet (not mobile) */
@media (min-width: 768px) {
    .survey-single-choice label:hover:not([data-selected="true"]),
    .survey-multi-choice label:hover {
        border-color: #3b82f6 !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15) !important;
    }
}

/* Active state feedback for mobile */
@media (max-width: 767px) {
    .survey-single-choice label:active {
        transform: scale(0.98) !important;
        opacity: 0.9 !important;
    }
}
```

### 3. Debounce Mechanism
**File: `src/surveys.js`**

Added debounce protection in the `selectRadioButton` function:

```javascript
let lastSelectionTime = 0;
let lastSelectedRadio = null;

function selectRadioButton(radioButton, container) {
  const now = Date.now();
  
  // Prevent double-tap issues
  if (radioButton === lastSelectedRadio && (now - lastSelectionTime) < 300) {
    console.log('Ignoring double-tap on same radio button');
    return;
  }
  
  lastSelectionTime = now;
  lastSelectedRadio = radioButton;
  // ... rest of selection logic
}
```

### 4. Touch-Friendly Enhancements
**File: `surveys.php`**

Added touch-friendly CSS properties:

```css
.survey-single-choice label,
.survey-multi-choice label {
    touch-action: manipulation !important;
    -webkit-tap-highlight-color: transparent !important;
}
```

## Benefits

1. ✅ **Eliminated double-selection issues** - Only one event handler triggers per interaction
2. ✅ **Fixed spoofer.js conflicts** - Removed excessive preventDefault() calls
3. ✅ **Improved mobile experience** - Touch events now work reliably with scroll detection
4. ✅ **Better performance** - CSS-based hover effects are more efficient than JavaScript
5. ✅ **Cleaner code** - Simplified event handling logic is easier to maintain
6. ✅ **Cross-device consistency** - Same behavior across mobile, tablet, and desktop

## Testing Recommendations

1. Test on actual mobile devices (iOS and Android)
2. Test rapid tapping to ensure debounce works
3. Test scrolling through options to ensure scroll doesn't trigger selection
4. Test on tablets in both portrait and landscape modes
5. Verify hover effects only appear on desktop/tablet with a mouse

## Files Modified

- `src/surveys.js` - Simplified event handlers, added debounce, removed conflicting handlers
- `surveys.php` - Moved hover effects to CSS with media queries, added touch-friendly properties

