/**
 * Testimonials Grid Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/testimonials-grid.js
 * 
 * Handles testimonials display:
 * - Display grid of testimonials
 * - Hover effects
 * - Rating display
 */

export class TestimonialsGridWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    this.setupCards();
    this.attachEventListeners();
  }

  setupCards() {
    this.cards = this.element.querySelectorAll('[data-testimonial-card]');
  }

  attachEventListeners() {
    this.cards.forEach((card) => {
      // Hover effect
      card.addEventListener('mouseenter', () => {
        this.hoverCard(card);
      });

      card.addEventListener('mouseleave', () => {
        this.unhoverCard(card);
      });
    });
  }

  hoverCard(card) {
    card.style.transform = 'translateY(-8px)';
    card.style.boxShadow = '0 12px 24px rgba(0,0,0,0.15)';
    card.style.transition = 'all 0.3s ease';
  }

  unhoverCard(card) {
    card.style.transform = 'translateY(0)';
    card.style.boxShadow = '0 2px 12px rgba(0,0,0,0.06)';
  }

  /**
   * Get testimonials count
   */
  getCount() {
    return this.cards.length;
  }

  /**
   * Update settings
   */
  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }

  /**
   * Destroy widget
   */
  destroy() {
    this.cards.forEach((card) => {
      card.replaceWith(card.cloneNode(true));
    });
  }
}

/**
 * Auto-initialize testimonials grid when used in builder
 */
window.initTestimonialsGrid = function(element, settings) {
  const testimonials = new TestimonialsGridWidget(element, settings);
  element.dataset.testimonials = 'ready';
  return testimonials;
};
