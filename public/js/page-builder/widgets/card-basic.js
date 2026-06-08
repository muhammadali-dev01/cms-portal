/**
 * CardBasic Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/card-basic.js
 *
 * Edit ONLY this file to change card-basic behavior.
 */

export class CardBasicWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add card-basic-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCardBasic = function (element, settings) {
  return new CardBasicWidget(element, settings);
};
