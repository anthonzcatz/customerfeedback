# Counter Animation Feature

This feature adds smooth counting animations to the counter section of your website. Numbers animate from 0 to their target values with professional visual effects.

## Features

- **Smooth Counting Animation**: Numbers count up from 0 to target value
- **Scroll-Triggered**: Animation starts when the counter section comes into view
- **Staggered Animation**: Multiple counters animate with a slight delay for visual appeal
- **Responsive**: Works on all screen sizes
- **Customizable Duration**: Each counter can have its own animation duration
- **Visual Effects**: Includes scaling and color changes during animation
- **Performance Optimized**: Uses requestAnimationFrame for smooth 60fps animation

## Files Added/Modified

### New Files
- `src/counter_animation.js` - Main animation script
- `counter_demo.html` - Demo page for testing
- `COUNTER_ANIMATION_README.md` - This documentation

### Modified Files
- `structure/counter_start.php` - Updated to use animation classes and data attributes
- `style.css` - Added counter animation styles

## Implementation Details

### HTML Structure
The counter elements now use these attributes:
```html
<h2 class="counter-number" 
    data-target="1250" 
    data-duration="2000">0</h2>
```

- `counter-number` class: Required for the animation script to find the element
- `data-target`: The final number to count to
- `data-duration`: Animation duration in milliseconds (optional, defaults to 2000ms)

### CSS Classes
- `.counter-number`: Base styling for counter elements
- `.counter-number.animating`: Applied during animation for visual effects
- `.counterPulse`: Keyframe animation for scaling effect

### JavaScript API
The `CounterAnimation` class provides:
- `triggerAnimation()`: Manually trigger all counter animations
- Automatic scroll-triggered animation using Intersection Observer
- Staggered animation for multiple counters

## Usage

### Basic Implementation
1. Include the script in your page:
```html
<script src="src/counter_animation.js"></script>
```

2. Add the `counter-number` class to your counter elements:
```html
<span class="counter-number" data-target="1000">0</span>
```

### Advanced Configuration
```html
<!-- Custom duration (3 seconds) -->
<span class="counter-number" data-target="5000" data-duration="3000">0</span>

<!-- Multiple counters with staggered animation -->
<div class="counter-section">
    <span class="counter-number" data-target="100">0</span>
    <span class="counter-number" data-target="200">0</span>
    <span class="counter-number" data-target="300">0</span>
</div>
```

### Manual Trigger
```javascript
// Trigger animation manually
counterAnimation.triggerAnimation();
```

## Customization

### Animation Duration
Change the default duration by modifying the `data-duration` attribute or updating the default in the JavaScript:

```javascript
const duration = parseInt(element.getAttribute('data-duration')) || 2000; // Change 2000 to your preferred default
```

### Stagger Delay
Modify the stagger delay between multiple counters:

```javascript
setTimeout(() => {
    this.animateCounter(counter);
}, index * 200); // Change 200 to adjust delay
```

### Visual Effects
Customize the animation effects in CSS:

```css
.counter-number.animating {
    transform: scale(1.1); /* Increase scale for more dramatic effect */
    color: #ff6b6b; /* Change color during animation */
}
```

## Browser Support

- Modern browsers with ES6+ support
- Intersection Observer API support
- requestAnimationFrame support

## Performance Notes

- Uses `requestAnimationFrame` for smooth 60fps animation
- Intersection Observer for efficient scroll detection
- Automatic cleanup after animation completes
- Minimal DOM manipulation during animation

## Testing

Use the `counter_demo.html` file to test the animation:
1. Open `counter_demo.html` in a browser
2. Scroll to see the animation trigger
3. Use the "Trigger Animation Again" button to test manually

## Troubleshooting

### Animation Not Starting
1. Check that elements have the `counter-number` class
2. Verify the script is loaded: `src/counter_animation.js`
3. Check browser console for JavaScript errors

### Numbers Not Animating
1. Ensure `data-target` attribute contains a valid number
2. Check that the element is visible when scrolling
3. Verify Intersection Observer is supported in the browser

### Performance Issues
1. Reduce animation duration for faster completion
2. Decrease stagger delay between counters
3. Check for other JavaScript conflicts

## Future Enhancements

Potential improvements:
- Add different easing functions (bounce, elastic, etc.)
- Support for decimal numbers
- Progress bar integration
- Sound effects during animation
- Pause/resume functionality
- Different animation styles (fade, slide, etc.)
