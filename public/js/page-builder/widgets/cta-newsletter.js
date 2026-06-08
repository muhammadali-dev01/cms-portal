/**
 * CtaNewsletter Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/cta-newsletter.js
 *
 * Edit ONLY this file to change cta-newsletter behavior.
 */

export class CtaNewsletterWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add cta-newsletter-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCtaNewsletter = function (element, settings) {
  return new CtaNewsletterWidget(element, settings);
};
