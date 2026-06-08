/**
 * PricingTable Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/pricing-table.js
 *
 * Edit ONLY this file to change pricing-table behavior.
 */

export class PricingTableWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add pricing-table-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initPricingTable = function (element, settings) {
  return new PricingTableWidget(element, settings);
};
