/**
 * Counter Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/counter.js
 * 
 * Handles animated counter:
 * - Animate from start to end number
 * - Intersection observer for scroll trigger
 * - Custom easing function
 */

export class CounterWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.isAnimating = false;
    this.hasAnimated = false;
    this.init();
  }

  init() {
    this.numberElement = this.element.querySelector('[data-counter-number]');
    this.setupIntersectionObserver();
  }

  setupIntersectionObserver() {
    // Animate when element comes into view
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && !this.hasAnimated) {
          this.hasAnimated = true;
          this.animate();
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.5,
    });

    observer.observe(this.element);
  }

  animate() {
    if (this.isAnimating) return;
    this.isAnimating = true;

    const start = this.settings.start || 0;
    const end = this.settings.end || 100;
    const duration = this.settings.duration || 2000; // 2 seconds
    const startTime = Date.now();

    const animateStep = () => {
      const elapsed = Date.now() - startTime;
      const progress = Math.min(elapsed / duration, 1);

      // Easing function (ease-out-cubic)
      const easeProgress = 1 - Math.pow(1 - progress, 3);

      // Calculate current value
      const current = Math.floor(start + (end - start) * easeProgress);

      // Update display
      if (this.numberElement) {
        this.numberElement.textContent = `${this.settings.prefix || ''}${current}${this.settings.suffix || ''}`;
      }

      if (progress < 1) {
        requestAnimationFrame(animateStep);
      } else {
        // Final value
        if (this.numberElement) {
          this.numberElement.textContent = `${this.settings.prefix || ''}${end}${this.settings.suffix || ''}`;
        }
        this.isAnimating = false;
      }
    };

    animateStep();
  }

  /**
   * Reset animation
   */
  reset() {
    this.hasAnimated = false;
    this.isAnimating = false;
    this.setupIntersectionObserver();
  }

  /**
   * Update settings
   */
  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
    // Update number display
    if (this.numberElement) {
      this.numberElement.textContent = `${this.settings.prefix || ''}${this.settings.end || 100}${this.settings.suffix || ''}`;
    }
  }

  /**
   * Destroy widget
   */
  destroy() {
    if (this.observer) {
      this.observer.disconnect();
    }
  }
}

/**
 * Auto-initialize counter when used in builder
 */
window.initCounter = function(element, settings) {
  const counter = new CounterWidget(element, settings);
  element.dataset.counter = 'ready';
  return counter;
};
