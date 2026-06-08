/**
 * AlertBox Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/alert-box.js
 *
 * Edit ONLY this file to change alert-box behavior.
 */

export class AlertBoxWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add alert-box-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initAlertBox = function (element, settings) {
  return new AlertBoxWidget(element, settings);
};
