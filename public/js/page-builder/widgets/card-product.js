/**
 * CardProduct Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/card-product.js
 *
 * Edit ONLY this file to change card-product behavior.
 */

export class CardProductWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add card-product-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCardProduct = function (element, settings) {
  return new CardProductWidget(element, settings);
};
