/**
 * Counter Animation Script
 * Animates numbers from 0 to target value with smooth counting effect
 */

class CounterAnimation {
    constructor() {
        this.counters = [];
        this.observer = null;
        this.init();
    }

    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setupCounters());
        } else {
            this.setupCounters();
        }
    }

    setupCounters() {
        // Find all counter elements
        const counterElements = document.querySelectorAll('.counter-number');
        
        if (counterElements.length === 0) {
            console.warn('No counter elements found with class "counter-number"');
            return;
        }

        // Setup intersection observer for scroll-triggered animation
        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Find the parent container to animate all counters in the same section
                    const counterSection = entry.target.closest('.tc');
                    if (counterSection) {
                        this.animateCounterSection(counterSection);
                        this.observer.unobserve(entry.target);
                    } else {
                        this.animateCounter(entry.target);
                        this.observer.unobserve(entry.target);
                    }
                }
            });
        }, {
            threshold: 0.5,
            rootMargin: '0px 0px -50px 0px'
        });

        // Observe each counter element
        counterElements.forEach(counter => {
            this.observer.observe(counter);
        });
    }

    animateCounterSection(section) {
        const counters = section.querySelectorAll('.counter-number');
        counters.forEach((counter, index) => {
            // Stagger the animations with a delay
            setTimeout(() => {
                this.animateCounter(counter);
            }, index * 200); // 200ms delay between each counter
        });
    }

    animateCounter(element) {
        const targetValue = parseInt(element.getAttribute('data-target'));
        const duration = parseInt(element.getAttribute('data-duration')) || 2000; // Default 2 seconds
        const startTime = performance.now();

        // Add animating class for visual effects
        element.classList.add('animating');

        const animate = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing function for smooth animation (ease-out)
            const easeOut = 1 - Math.pow(1 - progress, 3);
            const currentValue = Math.floor(targetValue * easeOut);
            
            element.textContent = this.formatNumber(currentValue);
            
            if (progress < 1) {
                requestAnimationFrame(animate);
            } else {
                element.textContent = this.formatNumber(targetValue);
                // Remove animating class after animation completes
                setTimeout(() => {
                    element.classList.remove('animating');
                }, 100);
            }
        };

        requestAnimationFrame(animate);
    }

    formatNumber(num) {
        // Add comma separators for large numbers
        return num.toLocaleString();
    }

    // Method to manually trigger animation (useful for testing)
    triggerAnimation() {
        const counterElements = document.querySelectorAll('.counter-number');
        counterElements.forEach(counter => {
            this.animateCounter(counter);
        });
    }
}

// Initialize counter animation when script loads
const counterAnimation = new CounterAnimation();

// Export for potential external use
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CounterAnimation;
}
