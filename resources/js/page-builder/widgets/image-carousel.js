/**
 * Image Carousel Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/image-carousel.js
 * 
 * Handles all carousel functionality:
 * - Smooth scrolling
 * - Arrow button clicks
 * - Autoplay (optional)
 * - Responsive behavior
 */

export class ImageCarouselWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.currentIndex = 0;
    this.isAutoplayRunning = false;
    this.init();
  }

  init() {
    this.setupCarousel();
    this.attachEventListeners();
    if (this.settings.autoplay) {
      this.startAutoplay();
    }
  }

  setupCarousel() {
    this.track = this.element.querySelector('[data-carousel-track]');
    this.prevBtn = this.element.querySelector('[data-carousel-prev]');
    this.nextBtn = this.element.querySelector('[data-carousel-next]');
    this.images = this.element.querySelectorAll('[data-carousel-item]');
  }

  attachEventListeners() {
    if (this.prevBtn) {
      this.prevBtn.addEventListener('click', (e) => {
        e.preventDefault();
        this.prev();
      });
    }

    if (this.nextBtn) {
      this.nextBtn.addEventListener('click', (e) => {
        e.preventDefault();
        this.next();
      });
    }

    // Pause autoplay on hover
    this.element.addEventListener('mouseenter', () => {
      if (this.isAutoplayRunning) {
        this.stopAutoplay();
      }
    });

    this.element.addEventListener('mouseleave', () => {
      if (this.settings.autoplay && !this.isAutoplayRunning) {
        this.startAutoplay();
      }
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
      if (!this.isElementInViewport()) return;
      if (e.key === 'ArrowLeft') this.prev();
      if (e.key === 'ArrowRight') this.next();
    });
  }

  prev() {
    if (!this.track) return;
    this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
    this.scrollToIndex();
  }

  next() {
    if (!this.track) return;
    this.currentIndex = (this.currentIndex + 1) % this.images.length;
    this.scrollToIndex();
  }

  scrollToIndex() {
    if (!this.track) return;
    const scrollAmount = this.currentIndex * this.track.clientWidth;
    this.track.scrollTo({
      left: scrollAmount,
      behavior: 'smooth',
    });
  }

  startAutoplay() {
    if (this.isAutoplayRunning) return;
    this.isAutoplayRunning = true;

    this.autoplayInterval = setInterval(() => {
      this.next();
    }, this.settings.autoplayInterval || 5000);
  }

  stopAutoplay() {
    if (this.autoplayInterval) {
      clearInterval(this.autoplayInterval);
      this.isAutoplayRunning = false;
    }
  }

  isElementInViewport() {
    const rect = this.element.getBoundingClientRect();
    return (
      rect.top < window.innerHeight &&
      rect.bottom > 0
    );
  }

  /**
   * Go to specific slide
   */
  goToSlide(index) {
    if (index >= 0 && index < this.images.length) {
      this.currentIndex = index;
      this.scrollToIndex();
    }
  }

  /**
   * Get current index
   */
  getCurrentIndex() {
    return this.currentIndex;
  }

  /**
   * Update settings
   */
  update(newSettings) {
    const oldAutoplay = this.settings.autoplay;
    this.settings = { ...this.settings, ...newSettings };

    if (oldAutoplay && !this.settings.autoplay) {
      this.stopAutoplay();
    } else if (!oldAutoplay && this.settings.autoplay) {
      this.startAutoplay();
    }
  }

  /**
   * Destroy widget
   */
  destroy() {
    this.stopAutoplay();
    if (this.prevBtn) {
      this.prevBtn.replaceWith(this.prevBtn.cloneNode(true));
    }
    if (this.nextBtn) {
      this.nextBtn.replaceWith(this.nextBtn.cloneNode(true));
    }
  }
}

/**
 * Auto-initialize carousel when used in builder
 */
window.initImageCarousel = function(element, settings) {
  const carousel = new ImageCarouselWidget(element, settings);
  element.dataset.carousel = 'ready';
  return carousel;
};
