/**
 * Testimonial Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/testimonial.js
 *
 * Edit ONLY this file to change testimonial behavior.
 */

export class TestimonialWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add testimonial-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initTestimonial = function (element, settings) {
  return new TestimonialWidget(element, settings);
};
