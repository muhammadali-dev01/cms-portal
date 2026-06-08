/**
 * ContentQuote Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/content-quote.js
 *
 * Edit ONLY this file to change content-quote behavior.
 */

export class ContentQuoteWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add content-quote-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initContentQuote = function (element, settings) {
  return new ContentQuoteWidget(element, settings);
};
