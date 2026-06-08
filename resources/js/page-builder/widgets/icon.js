/**
 * Icon Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/icon.js
 *
 * Edit ONLY this file to change icon behavior.
 */

export class IconWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add icon-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initIcon = function (element, settings) {
  return new IconWidget(element, settings);
};
