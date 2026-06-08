/**
 * CardTestimonial Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/card-testimonial.js
 *
 * Edit ONLY this file to change card-testimonial behavior.
 */

export class CardTestimonialWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add card-testimonial-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCardTestimonial = function (element, settings) {
  return new CardTestimonialWidget(element, settings);
};
