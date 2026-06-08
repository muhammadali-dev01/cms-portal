/**
 * Button Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/button.js
 *
 * Edit ONLY this file to change button behavior.
 */

export class ButtonWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add button-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initButton = function (element, settings) {
  return new ButtonWidget(element, settings);
};
