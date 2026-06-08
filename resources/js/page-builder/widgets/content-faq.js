/**
 * ContentFaq Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/content-faq.js
 *
 * Edit ONLY this file to change content-faq behavior.
 */

export class ContentFaqWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add content-faq-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initContentFaq = function (element, settings) {
  return new ContentFaqWidget(element, settings);
};
