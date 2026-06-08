/**
 * Pricing Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/pricing.js
 *
 * Edit ONLY this file to change pricing behavior.
 */

export class PricingWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add pricing-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initPricing = function (element, settings) {
  return new PricingWidget(element, settings);
};
